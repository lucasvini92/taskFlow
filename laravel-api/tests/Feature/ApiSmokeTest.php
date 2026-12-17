<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_register_and_receive_a_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Lucas Teofilo',
            'email' => 'lucas@taskflow.test',
            'password' => 'senha12345',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('user.email', 'lucas@taskflow.test')
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']]);
    }

    public function test_authenticated_user_can_create_and_list_tasks(): void
    {
        $user = User::factory()->create([
            'email' => 'owner@taskflow.test',
            'password' => 'senha12345',
        ]);

        $create = $this->actingAs($user, 'sanctum')->postJson('/api/tasks', [
            'title' => 'Estudar Sanctum',
            'category' => 'trabalho',
        ]);

        $create
            ->assertCreated()
            ->assertJsonPath('description', '[trabalho] Estudar Sanctum');

        $this->getJson('/api/tasks')
            ->assertOk()
            ->assertJsonFragment(['[trabalho] Estudar Sanctum']);
    }

    public function test_guest_cannot_create_tasks(): void
    {
        $this->postJson('/api/tasks', [
            'title' => 'Sem token',
            'category' => 'pessoal',
        ])->assertUnauthorized();
    }
}
