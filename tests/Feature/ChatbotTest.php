<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        return [
            'messages' => [
                ['role' => 'user', 'content' => 'Tugas mana yang harus kukerjakan dulu?'],
            ],
            'context' => '- Laporan Normalisasi Basis Data (Basis Data) · deadline besok',
        ];
    }

    public function test_guest_cannot_chat(): void
    {
        $this->postJson(route('chatbot.balas'), $this->validPayload())
            ->assertUnauthorized();
    }

    public function test_messages_field_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('chatbot.balas'), [])
            ->assertStatus(422)
            ->assertJsonValidationErrors('messages');
    }

    public function test_returns_service_unavailable_when_api_key_missing(): void
    {
        config()->set('services.llm.api_key', null);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('chatbot.balas'), $this->validPayload())
            ->assertStatus(503);
    }

    public function test_returns_reply_from_llm(): void
    {
        config()->set('services.llm.api_key', 'test-key');
        config()->set('services.llm.base_url', 'https://llm.test/v1');
        config()->set('services.llm.model', 'test-model');

        Http::fake([
            'llm.test/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Kerjakan Laporan Normalisasi Basis Data dulu.']],
                ],
            ], 200),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson(route('chatbot.balas'), $this->validPayload());

        $response->assertOk();
        $response->assertJsonPath('balasan', 'Kerjakan Laporan Normalisasi Basis Data dulu.');

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/chat/completions')
                && $request['model'] === 'test-model'
                && $request['messages'][0]['role'] === 'system';
        });
    }

    public function test_returns_bad_gateway_when_llm_returns_empty_content(): void
    {
        config()->set('services.llm.api_key', 'test-key');

        Http::fake([
            '*' => Http::response([
                'choices' => [['message' => ['content' => '']]],
            ], 200),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('chatbot.balas'), $this->validPayload())
            ->assertStatus(502);
    }
}
