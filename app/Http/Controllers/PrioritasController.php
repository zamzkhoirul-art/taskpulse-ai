<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PrioritasController extends Controller
{
    /**
     * Susun rencana belajar dari daftar tugas menggunakan LLM.
     *
     * Frontend mengirim daftar tugas aktif; controller meneruskan ke endpoint
     * OpenAI-compatible dan mengembalikan JSON terstruktur (summary,
     * prioritas_tugas, rencana_belajar_hari_ini, saran_manajemen_beban).
     */
    public function analisis(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tasks' => ['required', 'array', 'max:50'],
            'tasks.*.id' => ['required', 'string', 'max:255'],
            'tasks.*.title' => ['required', 'string', 'max:255'],
            'tasks.*.course' => ['nullable', 'string', 'max:255'],
            'tasks.*.difficulty' => ['nullable', 'string', 'max:50'],
            'tasks.*.hours' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tasks.*.deadline' => ['required', 'string', 'max:100'],
            'tasks.*.status' => ['nullable', 'string', 'max:50'],
            'tasks.*.steps' => ['nullable', 'array'],
        ]);

        $config = config('services.llm');

        if (empty($config['api_key'])) {
            return response()->json([
                'message' => 'Kunci API LLM belum diatur pada file .env (LLM_API_KEY).',
            ], 503);
        }

        try {
            $response = Http::withToken($config['api_key'])
                ->timeout($config['timeout'])
                ->acceptJson()
                ->post(rtrim($config['base_url'], '/').'/chat/completions', [
                    'model' => $config['model'],
                    'temperature' => 0.4,
                    'response_format' => ['type' => 'json_object'],
                    'messages' => [
                        ['role' => 'system', 'content' => $this->systemPrompt()],
                        ['role' => 'user', 'content' => $this->userPrompt($validated['tasks'])],
                    ],
                ]);
        } catch (ConnectionException $exception) {
            report($exception);

            return response()->json([
                'message' => 'Tidak dapat menghubungi layanan AI. Periksa LLM_BASE_URL dan koneksi.',
            ], 502);
        }

        if ($response->failed()) {
            Log::warning('Analisis prioritas LLM gagal', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return response()->json([
                'message' => 'Layanan AI mengembalikan error (HTTP '.$response->status().').',
            ], 502);
        }

        $plan = $this->decodePlan($response->json('choices.0.message.content'));

        if (! is_array($plan) || ! isset($plan['prioritas_tugas'])) {
            return response()->json([
                'message' => 'Format respons AI tidak valid atau tidak lengkap.',
            ], 502);
        }

        return response()->json($plan);
    }

    /**
     * System prompt berisi peran, rumus skor, dan skema JSON keluaran.
     */
    private function systemPrompt(): string
    {
        return <<<'PROMPT'
        Anda adalah "AI Study Planner & Smart Scheduler" di aplikasi TaskPulse AI.
        Tugas Anda mengolah daftar tugas kuliah mahasiswa menjadi rencana belajar terstruktur,
        realistis, dan mengoptimalkan manajemen waktu.

        Hitung skor prioritas (0-100) setiap tugas dengan pembobotan:
        1. Kedekatan deadline — 60% (semakin dekat, skor makin tinggi).
        2. Tingkat kesulitan — 25% (Sulit tinggi, Sedang sedang, Mudah rendah).
        3. Estimasi durasi pengerjaan — 15% (durasi panjang butuh perhatian awal).

        Balas HANYA dengan objek JSON valid (tanpa penjelasan tambahan, tanpa markdown)
        dengan struktur persis berikut:
        {
          "summary": {
            "header": "pesan singkat & memotivasi",
            "detail": "ringkasan langkah awal",
            "total_tugas_aktif": <integer>,
            "total_estimasi_jam": <number>
          },
          "prioritas_tugas": [
            {
              "id": "id tugas",
              "nama_tugas": "nama tugas",
              "mata_kuliah": "nama mata kuliah",
              "skor_prioritas": <integer 0-100>,
              "tingkat_urgensi": "Tinggi|Sedang|Rendah",
              "deadline_formatted": "13 Okt · 23.59",
              "tingkat_kesulitan": "Sulit|Sedang|Mudah",
              "estimasi_durasi": "4 jam",
              "status": "Belum Dikerjakan|Sedang Dikerjakan",
              "ai_insight": "1-2 kalimat alasan prioritas",
              "langkah_pertama": "aksi konkret paling pertama"
            }
          ],
          "rencana_belajar_hari_ini": {
            "tanggal": "tanggal hari ini",
            "total_fokus": "2 jam 10 menit fokus",
            "sesi_belajar": [
              {
                "jam": "16.00–16.50",
                "aktivitas": "langkah spesifik",
                "mata_kuliah": "nama mata kuliah",
                "durasi": "50 menit"
              }
            ]
          },
          "saran_manajemen_beban": "saran membagi tugas kelompok / mencegah burnout"
        }

        Urutkan prioritas_tugas dari skor terbesar ke terkecil. Jangan sertakan tugas berstatus "Selesai".
        Gunakan bahasa Indonesia.
        PROMPT;
    }

    /**
     * Prompt berisi data tugas yang dikirim mahasiswa.
     *
     * @param  array<int, array<string, mixed>>  $tasks
     */
    private function userPrompt(array $tasks): string
    {
        $payload = json_encode($tasks, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return "Berikut daftar tugas aktif mahasiswa dalam format JSON:\n\n"
            .$payload
            ."\n\nSusun rencana belajar sesuai skema JSON. Kembalikan HANYA objek JSON.";
    }

    /**
     * Decode konten LLM; toleran terhadap pagar markdown ```json ... ```.
     */
    private function decodePlan(mixed $content): ?array
    {
        if (! is_string($content) || trim($content) === '') {
            return null;
        }

        $decoded = json_decode($content, true);

        if (is_array($decoded)) {
            return $decoded;
        }

        $start = strpos($content, '{');
        $end = strrpos($content, '}');

        if ($start === false || $end === false || $end <= $start) {
            return null;
        }

        $decoded = json_decode(substr($content, $start, $end - $start + 1), true);

        return is_array($decoded) ? $decoded : null;
    }
}
