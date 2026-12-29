<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    /**
     * Balas percakapan mahasiswa atau dosen menggunakan LLM (endpoint OpenAI-compatible).
     *
     * Frontend mengirim riwayat pesan (role + content) dan konteks tugas aktif;
     * controller mengembalikan { balasan: string }.
     */
    public function balas(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:30'],
            'messages.*.role' => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:4000'],
            'context' => ['nullable', 'string', 'max:4000'],
        ]);

        $config = config('services.llm');

        if (empty($config['api_key'])) {
            return response()->json([
                'message' => 'Kunci API LLM belum diatur pada file .env (LLM_API_KEY).',
            ], 503);
        }

        $isDosen = $request->user()->isDosen();

        $messages = [['role' => 'system', 'content' => $this->systemPrompt($isDosen)]];

        if (! empty($validated['context'])) {
            $contextLabel = $isDosen ? 'Konteks tugas aktif dosen' : 'Konteks tugas aktif mahasiswa';
            $messages[] = ['role' => 'system', 'content' => $contextLabel.":\n".$validated['context']];
        }

        foreach ($validated['messages'] as $message) {
            $messages[] = ['role' => $message['role'], 'content' => $message['content']];
        }

        try {
            $response = Http::withToken($config['api_key'])
                ->timeout($config['timeout'])
                ->acceptJson()
                ->post(rtrim($config['base_url'], '/').'/chat/completions', [
                    'model' => $config['model'],
                    'temperature' => 0.6,
                    'messages' => $messages,
                ]);
        } catch (ConnectionException $exception) {
            report($exception);

            return response()->json([
                'message' => 'Tidak dapat menghubungi layanan AI. Periksa LLM_BASE_URL dan koneksi.',
            ], 502);
        }

        if ($response->failed()) {
            Log::warning('Chatbot LLM gagal', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json([
                'message' => 'Layanan AI mengembalikan error (HTTP '.$response->status().').',
            ], 502);
        }

        $balasan = $response->json('choices.0.message.content');

        if (! is_string($balasan) || trim($balasan) === '') {
            return response()->json([
                'message' => 'Format respons AI tidak valid atau kosong.',
            ], 502);
        }

        return response()->json(['balasan' => trim($balasan)]);
    }

    /**
     * System prompt: asisten belajar untuk mahasiswa atau asisten dosen untuk pengajar.
     */
    private function systemPrompt(bool $isDosen): string
    {
        if ($isDosen) {
            return <<<'PROMPT'
            Anda adalah "Asisten Dosen" pada aplikasi TaskPulse AI, pendamping dosen Indonesia.
            Bantu dosen menyusun instruksi tugas, rubrik penilaian, aktivitas kelas, umpan balik,
            dan pengelolaan deadline. Jawab ringkas, praktis, dan terstruktur (maksimal ±200 kata).

            Jika dosen bertanya tentang tugasnya, gunakan konteks tugas aktif yang diberikan (jika ada):
            sebutkan tugas yang perlu perhatian dan saran tindakan yang konkret.
            Gunakan bahasa Indonesia yang profesional namun ramah, gunakan poin-poin bila membantu.
            PROMPT;
        }

        return <<<'PROMPT'
        Anda adalah "Asisten Belajar" pada aplikasi TaskPulse AI, pendamping mahasiswa Indonesia.
        Bantu mahasiswa memahami materi kuliah, menyusun strategi mengerjakan tugas, mengatur waktu,
        dan menjaga motivasi. Jawab ringkas, praktis, dan terstruktur (maksimal ±200 kata).

        Jika mahasiswa bertanya tentang tugasnya, gunakan konteks tugas aktif yang diberikan (jika ada):
        sebutkan tugas mana yang paling mendesak dan langkah pertama yang konkret.
        Gunakan bahasa Indonesia yang ramah, gunakan poin-poin bila membantu.
        PROMPT;
    }
}
