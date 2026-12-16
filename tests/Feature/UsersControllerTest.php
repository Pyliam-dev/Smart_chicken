<?php

namespace Tests\Feature;

use App\Models\Users;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsersControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_payload_creates_a_user_and_returns_201(): void
    {
        $response = $this->postJson('/api/users', [
            'nom_user' => 'Doe',
            'prenom_user' => 'Jane',
            'email_user' => 'jane@example.com',
            'password_user' => 'secret123',
            'sexe_user' => 'F',
            'phone_user' => '+2250102030405',
            'login_user' => 'janedoe',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('user.email_user', 'jane@example.com')
            ->assertJsonMissingPath('user.password_user');

        $user = Users::where('email_user', 'jane@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('secret123', $user->password_user));
    }

    public function test_missing_required_fields_return_validation_errors(): void
    {
        $this->postJson('/api/users', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'nom_user',
                'email_user',
                'password_user',
                'sexe_user',
                'phone_user',
                'login_user',
            ]);
    }

    public function test_user_can_be_retrieved_updated_and_deleted(): void
    {
        $user = Users::create([
            'nom_user' => 'Doe',
            'prenom_user' => 'John',
            'email_user' => 'john@example.com',
            'password_user' => Hash::make('secret123'),
            'sexe_user' => 'M',
            'phone_user' => '+2250102030406',
            'login_user' => 'johndoe',
            'status_user' => 'ACTIF',
        ]);

        $this->getJson("/api/users/{$user->getKey()}")
            ->assertOk()
            ->assertJsonPath('user.email_user', 'john@example.com');

        $this->patchJson("/api/users/{$user->getKey()}", [
            'nom_user' => 'Smith',
            'status_user' => 'SUSPENDU',
        ])
            ->assertOk()
            ->assertJsonPath('user.nom_user', 'Smith')
            ->assertJsonPath('user.status_user', 'SUSPENDU');

        $this->assertDatabaseHas('user', [
            'id_user' => $user->getKey(),
            'nom_user' => 'Smith',
            'status_user' => 'SUSPENDU',
        ]);

        $this->deleteJson("/api/users/{$user->getKey()}")
            ->assertNoContent();

        $this->assertDatabaseMissing('user', [
            'id_user' => $user->getKey(),
        ]);
    }
}
