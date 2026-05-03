<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function register_creates_user_and_returns_same_contract_as_login(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Novo Usuário',
            'email' => 'novo@example.com',
            'password' => 'senhaSegura8',
            'password_confirmation' => 'senhaSegura8',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.user.name', 'Novo Usuário')
            ->assertJsonPath('data.user.email', 'novo@example.com')
            ->assertJsonStructure([
                'data' => [
                    'user' => ['id', 'name', 'email', 'email_verified_at'],
                    'token',
                ],
            ]);

        $this->assertNotEmpty($response->json('data.token'));

        $user = User::query()->where('email', 'novo@example.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue(Hash::check('senhaSegura8', $user->password));
    }

    #[Test]
    public function register_requires_name_email_password_and_confirmation(): void
    {
        $response = $this->postJson('/api/register', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    #[Test]
    public function register_rejects_invalid_email(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'X',
            'email' => 'nao-e-email',
            'password' => 'senhaSegura8',
            'password_confirmation' => 'senhaSegura8',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }

    #[Test]
    public function register_rejects_when_password_confirmation_does_not_match(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'X',
            'email' => 'x@example.com',
            'password' => 'senhaSegura8',
            'password_confirmation' => 'outraSenha8',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['password']);
    }

    #[Test]
    public function register_rejects_password_shorter_than_default_minimum(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'X',
            'email' => 'curta@example.com',
            'password' => 'short1',
            'password_confirmation' => 'short1',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['password']);
    }

    #[Test]
    public function register_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existente@example.com']);

        $response = $this->postJson('/api/register', [
            'name' => 'Outro',
            'email' => 'existente@example.com',
            'password' => 'senhaSegura8',
            'password_confirmation' => 'senhaSegura8',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);
    }
}
