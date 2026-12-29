<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PrioritasAnalisisTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        return [
            'tasks' => [[
                'id' => 'normalisasi-basis-data',
                'title' => 'Laporan Normalisasi Basis Data',
                'course' => 'Basis Data',
                'difficulty' => 'Sulit',
                'hours' => 4,
                'deadline' => now()->addDay()->toIso8601String(),
                'status' => 'Sedang Dikerjakan',
                'steps' => [['title' => 'Identifikasi entitas', 'minutes' => 40, 'done' => false]],
            ]],
        ];
    }

    public function test_guest_cannot_analyse_priorities(): void
    {
        $this->postJson(route('prioritas.analisis'), $this->validPayload())
            ->assertUnauthorized();
    }

    public function test_tasks_field_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('prioritas.analisis'), [])
            ->assertStatus(422)
            ->assertJsonValidationErrors('tasks');
    }

    public function test_returns_service_unavailable_when_api_key_missing(): void
    {
        config()->set('services.llm.api_key', null);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('prioritas.analisis'), $this->validPayload())
            ->assertStatus(503);
    }

    public function test_returns_plan_from_llm(): void
    {
        config()->set('services.llm.api_key', 'test-key');
        config()->set('services.llm.base_url', 'https://llm.test/v1');
        config()->set('services.llm.model', 'test-model');

        Http::fake([
            'llm.test/*' => Http::response([
                'choices' => [[
                    'message' => ['content' => json_encode([
                        'summary' => [
                            'header' => 'Fokus pada 1 tugas.',
                            'detail' => 'Mulai dari Basis Data.',
                            'total_tugas_aktif' => 1,
                            'total_estimasi_jam' => 4,
                        ],
                        'prioritas_tugas' => [[
                            'id' => 'normalisasi-basis-data',
                            'nama_tugas' => 'Laporan Normalisasi Basis Data',
                            'skor_prioritas' => 96,
                            'tingkat_urgensi' => 'Tinggi',
                        ]],
                        'rencana_belajar_hari_ini' => [
                            'tanggal' => 'Senin',
                            'total_fokus' => '50 menit fokus',
                            'sesi_belajar' => [],
                        ],
                        'saran_manajemen_beban' => 'Cicil tugas.',
                    ])],
                ]],
            ], 200),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('prioritas.analisis'), $this->validPayload());

        $response->assertOk();
        $response->assertJsonPath('summary.total_tugas_aktif', 1);
        $response->assertJsonPath('prioritas_tugas.0.skor_prioritas', 96);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/chat/completions')
                && $request['model'] === 'test-model';
        });
    }

    public function test_returns_bad_gateway_when_llm_returns_invalid_json(): void
    {
        config()->set('services.llm.api_key', 'test-key');

        Http::fake([
            '*' => Http::response([
                'choices' => [['message' => ['content' => 'bukan json sama sekali']]],
            ], 200),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('prioritas.analisis'), $this->validPayload())
            ->assertStatus(502);
    }

    public function test_returns_bad_gateway_when_llm_errors(): void
    {
        config()->set('services.llm.api_key', 'test-key');

        Http::fake(['*' => Http::response(['error' => 'boom'], 500)]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('prioritas.analisis'), $this->validPayload())
            ->assertStatus(502);
    }
}
