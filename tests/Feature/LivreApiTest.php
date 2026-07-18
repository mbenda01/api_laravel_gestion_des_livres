<?php

namespace Tests\Feature;

use App\Models\Livre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LivreApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_liste_des_livres_sans_auth_est_refusee(): void
    {
        $this->getJson('/api/livres')
            ->assertStatus(401);
    }

    public function test_liste_des_livres_avec_auth(): void
    {
        $user = User::factory()->create();
        Livre::factory(3)->create();

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/livres')
            ->assertStatus(200)
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_creation_dun_livre(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/livres', [
                'titre' => 'Test Livre',
                'auteur' => 'Auteur Test',
                'prix' => 12.99,
            ])
            ->assertStatus(201)
            ->assertJsonFragment(['titre' => 'Test Livre']);
    }

    public function test_creation_dun_livre_avec_champs_manquants(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/livres', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['titre', 'prix']);
    }

    public function test_suppression_dun_livre(): void
    {
        $user = User::factory()->create();
        $livre = Livre::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->deleteJson('/api/livres/'.$livre->id)
            ->assertStatus(200);

        $this->assertDatabaseMissing('livres', ['id' => $livre->id]);
    }
}
