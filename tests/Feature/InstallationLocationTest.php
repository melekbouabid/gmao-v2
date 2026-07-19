<?php

namespace Tests\Feature;

use App\Models\Installation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class InstallationLocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_biomedical_can_save_installation_location(): void
    {
        $user = User::factory()->biomedical()->create();
        $installation = Installation::factory()->create([
            'type_profil' => Installation::TYPE_IRM,
        ]);

        $response = $this
            ->actingAs($user)
            ->put(route('installations.location.update', $installation), $this->locationPayload());

        $response
            ->assertRedirect(route('installations.show', $installation))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('installation_locations', [
            'installation_id' => $installation->id,
            'adresse_site' => 'Hopital Charles Nicolle - Salle IRM',
            'ville' => 'Tunis',
            'pays' => 'Tunisie',
            'geo_precision' => 'exacte',
            'mode_saisie' => 'manuelle',
        ]);

        $location = $installation->fresh('location')->location;

        $this->assertTrue($location->hasCoordinates());
        $this->assertStringContainsString('maps/dir', $location->googleMapsDirectionsUrl());
    }

    public function test_manager_cannot_modify_installation_location(): void
    {
        $manager = User::factory()->manager()->create();
        $installation = Installation::factory()->create([
            'type_profil' => Installation::TYPE_IRM,
        ]);

        $response = $this
            ->actingAs($manager)
            ->put(route('installations.location.update', $installation), $this->locationPayload());

        $response->assertForbidden();
        $this->assertDatabaseMissing('installation_locations', [
            'installation_id' => $installation->id,
        ]);
    }

    public function test_location_requires_address_or_full_coordinate_pair(): void
    {
        $user = User::factory()->biomedical()->create();
        $installation = Installation::factory()->create([
            'type_profil' => Installation::TYPE_IRM,
        ]);

        $response = $this
            ->actingAs($user)
            ->from(route('installations.show', $installation))
            ->put(route('installations.location.update', $installation), [
                'latitude' => '36.8000000',
                'geo_precision' => 'exacte',
                'mode_saisie' => 'manuelle',
            ]);

        $response
            ->assertRedirect(route('installations.show', $installation))
            ->assertSessionHasErrors('latitude');
    }

    public function test_installation_show_displays_location_tab_and_route_actions(): void
    {
        $user = User::factory()->manager()->create();
        $installation = Installation::factory()->create([
            'type_profil' => Installation::TYPE_IRM,
            'nom' => 'Salle IRM localisation',
        ]);
        $installation->location()->create($this->locationPayload());

        $response = $this
            ->actingAs($user)
            ->get(route('installations.show', $installation));

        $response
            ->assertOk()
            ->assertSee('Localisation', false)
            ->assertSee('Hopital Charles Nicolle - Salle IRM', false)
            ->assertSee('Itineraire', false)
            ->assertSee('Lecture seule', false);
    }

    public function test_route_returns_graceful_error_when_router_service_is_unreachable(): void
    {
        Http::fake(function () {
            throw new ConnectionException('Connection timed out');
        });

        $response = $this->getJson(route('installations.location.route', [
            'origin_lat' => 36.8,
            'origin_lng' => 10.18,
            'destination_lat' => 36.85,
            'destination_lng' => 10.2,
        ]));

        $response
            ->assertStatus(502)
            ->assertJson(['error' => 'Impossible de calculer l itineraire pour le moment.']);
    }

    public function test_search_returns_graceful_error_when_geocoder_is_unreachable(): void
    {
        Http::fake(function () {
            throw new ConnectionException('Connection timed out');
        });

        $response = $this->getJson(route('installations.location.search', ['q' => 'Tunis']));

        $response
            ->assertStatus(502)
            ->assertJson(['error' => 'Impossible de rechercher cette adresse pour le moment.']);
    }

    private function locationPayload(array $overrides = []): array
    {
        return array_merge([
            'adresse_site' => 'Hopital Charles Nicolle - Salle IRM',
            'ville' => 'Tunis',
            'pays' => 'Tunisie',
            'latitude' => '36.8000000',
            'longitude' => '10.1800000',
            'google_place_id' => null,
            'geo_precision' => 'exacte',
            'mode_saisie' => 'manuelle',
            'contact_site' => 'Accueil technique',
            'notes_acces' => 'Entrer par acces livraison puis suivre le bloc imagerie.',
        ], $overrides);
    }
}
