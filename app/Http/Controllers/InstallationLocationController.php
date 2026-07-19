<?php

namespace App\Http\Controllers;

use App\Models\Installation;
use App\Models\InstallationLocation;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class InstallationLocationController extends Controller
{
    public function route(Request $request): JsonResponse
    {
        $validated = Validator::make($request->all(), [
            'origin_lat' => 'required|numeric|between:-90,90',
            'origin_lng' => 'required|numeric|between:-180,180',
            'destination_lat' => 'required|numeric|between:-90,90',
            'destination_lng' => 'required|numeric|between:-180,180',
            'profile' => 'nullable|in:driving,walking,cycling',
        ])->validate();

        $profile = $validated['profile'] ?? 'driving';
        $coordinates = implode(';', [
            $validated['origin_lng'].','.$validated['origin_lat'],
            $validated['destination_lng'].','.$validated['destination_lat'],
        ]);

        try {
            $response = Http::withHeaders([
                'User-Agent' => config('app.name', 'GMAO Philips').' / route-planner',
                'Accept' => 'application/json',
            ])
                ->timeout(10)
                ->retry(2, 250)
                ->get("https://router.project-osrm.org/route/v1/{$profile}/{$coordinates}", [
                    'overview' => 'full',
                    'geometries' => 'geojson',
                    'steps' => 'true',
                    'alternatives' => 'false',
                ]);
        } catch (ConnectionException $e) {
            return $this->externalServiceUnavailable('route-planner', $e, 'Impossible de calculer l itineraire pour le moment.');
        }

        if (! $response->successful()) {
            return response()->json([
                'error' => 'Impossible de calculer l itineraire pour le moment.',
            ], 502);
        }

        $payload = $response->json();

        if (empty($payload['routes'][0])) {
            return response()->json([
                'error' => 'Aucun itineraire trouve entre ces points.',
            ], 404);
        }

        $route = $payload['routes'][0];

        return response()->json([
            'distance' => $route['distance'] ?? null,
            'duration' => $route['duration'] ?? null,
            'geometry' => $route['geometry'] ?? null,
            'legs' => $route['legs'] ?? [],
            'waypoints' => $payload['waypoints'] ?? [],
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));

        if ($query === '') {
            return response()->json([]);
        }

        try {
            $response = Http::withHeaders([
                'User-Agent' => config('app.name', 'GMAO Philips').' / geocoding-search',
                'Accept' => 'application/json',
            ])
                ->timeout(10)
                ->retry(2, 250)
                ->get('https://nominatim.openstreetmap.org/search', [
                    'format' => 'json',
                    'q' => $query,
                    'limit' => 5,
                ]);
        } catch (ConnectionException $e) {
            return $this->externalServiceUnavailable('geocoding-search', $e, 'Impossible de rechercher cette adresse pour le moment.');
        }

        if (! $response->successful()) {
            return response()->json([
                'error' => 'Impossible de rechercher cette adresse pour le moment.',
            ], 502);
        }

        return response()->json($response->json());
    }

    public function reverse(Request $request): JsonResponse
    {
        $validated = Validator::make($request->all(), [
            'lat' => 'required|numeric|between:-90,90',
            'lon' => 'required|numeric|between:-180,180',
        ])->validate();

        try {
            $response = Http::withHeaders([
                'User-Agent' => config('app.name', 'GMAO Philips').' / geocoding-reverse',
                'Accept' => 'application/json',
            ])
                ->timeout(10)
                ->retry(2, 250)
                ->get('https://nominatim.openstreetmap.org/reverse', [
                    'format' => 'json',
                    'lat' => $validated['lat'],
                    'lon' => $validated['lon'],
                ]);
        } catch (ConnectionException $e) {
            return $this->externalServiceUnavailable('geocoding-reverse', $e, 'Impossible de recuperer l adresse correspondante.');
        }

        if (! $response->successful()) {
            return response()->json([
                'error' => 'Impossible de recuperer l adresse correspondante.',
            ], 502);
        }

        return response()->json($response->json());
    }

    private function externalServiceUnavailable(string $service, ConnectionException $exception, string $message): JsonResponse
    {
        Log::warning('External location service unreachable.', [
            'service' => $service,
            'message' => $exception->getMessage(),
        ]);

        return response()->json(['error' => $message], 502);
    }

    public function update(Request $request, Installation $installation): RedirectResponse
    {
        $this->authorizeInstallation('update', $installation);

        $validator = Validator::make($request->all(), [
            'adresse_site' => 'nullable|string|max:255',
            'ville' => 'nullable|string|max:255',
            'pays' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'google_place_id' => 'nullable|string|max:255',
            'geo_precision' => 'required|in:'.implode(',', InstallationLocation::precisions()),
            'mode_saisie' => 'required|in:'.implode(',', InstallationLocation::modesSaisie()),
            'contact_site' => 'nullable|string|max:255',
            'notes_acces' => 'nullable|string',
        ]);

        $validator->after(function ($validator) use ($request) {
            $hasAddress = filled($request->input('adresse_site'))
                || filled($request->input('ville'))
                || filled($request->input('pays'));
            $hasLatitude = filled($request->input('latitude'));
            $hasLongitude = filled($request->input('longitude'));

            if (! $hasAddress && ! $hasLatitude && ! $hasLongitude) {
                $validator->errors()->add('adresse_site', 'Renseigner une adresse ou des coordonnees.');
            }

            if ($hasLatitude xor $hasLongitude) {
                $validator->errors()->add('latitude', 'Latitude et longitude doivent etre renseignees ensemble.');
            }
        });

        $validated = $validator->validate();
        $validated['last_geocoded_at'] = $validated['mode_saisie'] === InstallationLocation::MODE_OPENSTREETMAP
            ? now()
            : $installation->location?->last_geocoded_at;

        $installation->location()->updateOrCreate(
            ['installation_id' => $installation->id],
            $validated
        );

        return redirect()
            ->route('installations.show', $installation)
            ->with('success', 'Localisation de l installation mise a jour.');
    }
}
