@php
    $location = $installation->location;
    $precisionLabels = [
        'exacte' => 'Exacte',
        'approximative' => 'Approximative',
        'a_verifier' => 'A verifier',
    ];
    $modeLabels = [
        'manuelle' => 'Manuelle',
        'openstreetmap' => 'OpenStreetMap',
        'import' => 'Import',
    ];
    $hasCoordinates = $location && $location->hasCoordinates();
    $initialLat = $hasCoordinates ? $location->latitude : 33.8869;
    $initialLng = $hasCoordinates ? $location->longitude : 9.5375;
@endphp

<div class="row g-4">
    <div class="col-lg-6">
        <div class="location-map-card">
            <div class="location-map-header">
                <div>
                    <h4 class="mb-1 text-primary"><i class="fa-solid fa-location-dot me-2"></i>Carte interactive</h4>
                    <p class="small text-muted mb-0">Cliquez sur la carte pour definir la position.</p>
                </div>
                @if($location)
                    <span class="badge bg-info text-dark">{{ $precisionLabels[$location->geo_precision] ?? $location->geo_precision }}</span>
                @else
                    <span class="badge bg-warning text-dark">Non renseignee</span>
                @endif
            </div>

            <div class="location-map-container">
                <div class="itinerary-toolbar mb-3">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="use-current-location-btn">
                        <i class="fa-solid fa-location-crosshairs me-2"></i>Utiliser ma position
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="track-current-location-btn">
                        <i class="fa-solid fa-satellite-dish me-2"></i>Suivi temps reel
                    </button>
                    <button type="button" class="btn btn-gmao-primary btn-sm" id="show-itinerary-btn">
                        <i class="fa-solid fa-route me-2"></i>Tracer l itineraire
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm" id="clear-itinerary-btn">
                        <i class="fa-solid fa-eraser me-2"></i>Effacer l itineraire
                    </button>
                </div>

                <div class="itinerary-status alert alert-light border small mb-3" id="itinerary-status">
                    Cliquez sur un bouton pour calculer l itineraire entre votre position et l installation.
                </div>

                <div id="installation-map" class="leaflet-map"></div>
                <div class="map-controls">
                    <div class="input-group">
                        <input type="text" id="address-search" class="form-control" placeholder="Rechercher une adresse...">
                        <button class="btn btn-primary" type="button" id="search-address-btn">
                            <i class="fa-solid fa-search"></i>
                        </button>
                    </div>
                    <div id="search-results" class="search-results-dropdown"></div>
                </div>
            </div>

            @if($location)
                <ul class="detail-list mt-3">
                    <li><span class="detail-label">Adresse</span><span class="detail-value">{{ $location->displayAddress() }}</span></li>
                    <li><span class="detail-label">Coordonnees</span><span class="detail-value">{{ $location->hasCoordinates() ? number_format($location->latitude, 7).', '.number_format($location->longitude, 7) : 'Non renseignees' }}</span></li>
                    <li><span class="detail-label">Contact site</span><span class="detail-value">{{ $location->contact_site ?? 'Non renseigne' }}</span></li>
                    <li><span class="detail-label">Mode saisie</span><span class="detail-value">{{ $modeLabels[$location->mode_saisie] ?? $location->mode_saisie }}</span></li>
                </ul>

                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="{{ $location->googleMapsSearchUrl() }}" target="_blank" rel="noopener" class="btn btn-gmao-secondary btn-sm">
                        <i class="fa-solid fa-map me-2"></i>Ouvrir Google Maps
                    </a>
                    <a href="{{ $location->googleMapsDirectionsUrl() }}" target="_blank" rel="noopener" class="btn btn-gmao-primary btn-sm">
                        <i class="fa-solid fa-route me-2"></i>Itineraire
                    </a>
                    <a href="https://www.openstreetmap.org/directions?to={{ $location->latitude }},{{ $location->longitude }}" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-compass me-2"></i>OSM Route
                    </a>
                </div>
            @else
                <div class="alert alert-info mt-3">
                    <i class="fa-solid fa-info-circle me-2"></i>
                    Cliquez sur la carte ou recherchez une adresse pour definir la localisation.
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-6">
        <div class="location-form-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h4 class="mb-1 text-primary"><i class="fa-solid fa-pen-to-square me-2"></i>Details localisation</h4>
                    <p class="small text-muted mb-0">Adresse, coordonnees et consignes utiles avant intervention.</p>
                </div>
                @if(!$canUpdateLocation)
                    <span class="badge bg-secondary">Lecture seule</span>
                @endif
            </div>

            @if($canUpdateLocation)
                <form action="{{ route('installations.location.update', $installation) }}" method="POST" id="location-form">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Adresse site / salle</label>
                        <input type="text" name="adresse_site" class="form-control @error('adresse_site') is-invalid @enderror" value="{{ old('adresse_site', $location?->adresse_site) }}" placeholder="Ex: Hopital, bloc, entree livraison">
                        @error('adresse_site')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Ville</label>
                            <input type="text" name="ville" class="form-control" value="{{ old('ville', $location?->ville) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pays</label>
                            <input type="text" name="pays" class="form-control" value="{{ old('pays', $location?->pays ?? 'Tunisie') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Latitude <small class="text-muted">(cliquez sur la carte)</small></label>
                            <input type="number" step="0.0000001" name="latitude" id="latitude-input" class="form-control @error('latitude') is-invalid @enderror" value="{{ old('latitude', $location?->latitude) }}">
                            @error('latitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Longitude <small class="text-muted">(cliquez sur la carte)</small></label>
                            <input type="number" step="0.0000001" name="longitude" id="longitude-input" class="form-control @error('longitude') is-invalid @enderror" value="{{ old('longitude', $location?->longitude) }}">
                            @error('longitude')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Precision geographique</label>
                            <select name="geo_precision" class="form-select">
                                @foreach($precisionLabels as $value => $label)
                                    <option value="{{ $value }}" @selected(old('geo_precision', $location?->geo_precision ?? 'a_verifier') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Mode de saisie</label>
                            <select name="mode_saisie" class="form-select">
                                @foreach($modeLabels as $value => $label)
                                    <option value="{{ $value }}" @selected(old('mode_saisie', $location?->mode_saisie ?? 'manuelle') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Contact site</label>
                            <input type="text" name="contact_site" class="form-control" value="{{ old('contact_site', $location?->contact_site) }}" placeholder="Nom / telephone / accueil">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">OSM Place ID</label>
                            <input type="text" name="google_place_id" class="form-control" value="{{ old('google_place_id', $location?->google_place_id) }}" placeholder="Optionnel">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes d acces</label>
                        <textarea name="notes_acces" class="form-control" rows="3" placeholder="Acces camion, entree technique, badge, quai, contraintes de livraison">{{ old('notes_acces', $location?->notes_acces) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary" id="clear-coords">
                            <i class="fa-solid fa-eraser me-2"></i>Effacer coordonnees
                        </button>
                        <button type="submit" class="btn btn-gmao-primary">
                            <i class="fa-solid fa-save me-2"></i>Enregistrer localisation
                        </button>
                    </div>
                </form>
            @else
                <div class="alert alert-info mb-0">
                    Les managers peuvent consulter la localisation et ouvrir l itineraire, mais la modification reste reservee aux roles admin et biomedical.
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const initialLat = {{ $initialLat }};
    const initialLng = {{ $initialLng }};
    const hasLocation = {{ $hasCoordinates ? 'true' : 'false' }};
    const routeEndpoint = @json(route('installations.location.route'));
    const map = L.map('installation-map').setView([initialLat, initialLng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(map);

    const itineraryStatus = document.getElementById('itinerary-status');
    const searchInput = document.getElementById('address-search');
    const searchBtn = document.getElementById('search-address-btn');
    const searchResults = document.getElementById('search-results');
    const localisationTabButton = document.getElementById('localisation-tab');

    let marker = null;
    let routeLayer = null;
    let currentLocationMarker = null;
    let currentLocationCircle = null;
    let currentWatchId = null;
    let currentOrigin = null;
    let destinationPoint = { lat: initialLat, lng: initialLng };

    function refreshMapSize() {
        window.requestAnimationFrame(() => {
            map.invalidateSize();
            if (hasLocation) {
                map.setView([initialLat, initialLng], 13);
            }
        });
    }

    function setItineraryStatus(message, type = 'info') {
        if (!itineraryStatus) {
            return;
        }

        itineraryStatus.className = `itinerary-status alert alert-${type} border small mb-3`;
        itineraryStatus.textContent = message;
    }

    function clearRouteLayer() {
        if (routeLayer) {
            map.removeLayer(routeLayer);
            routeLayer = null;
        }
    }

    function clearCurrentLocationMarker() {
        if (currentLocationMarker) {
            map.removeLayer(currentLocationMarker);
            currentLocationMarker = null;
        }

        if (currentLocationCircle) {
            map.removeLayer(currentLocationCircle);
            currentLocationCircle = null;
        }

        currentOrigin = null;
    }

    function syncDestinationPoint() {
        const latitudeValue = parseFloat(document.getElementById('latitude-input').value);
        const longitudeValue = parseFloat(document.getElementById('longitude-input').value);

        if (Number.isFinite(latitudeValue) && Number.isFinite(longitudeValue)) {
            destinationPoint = { lat: latitudeValue, lng: longitudeValue };
            return true;
        }

        return false;
    }

    function renderRouteSummary(distance, duration) {
        const distanceText = typeof distance === 'number' ? `${(distance / 1000).toFixed(1)} km` : 'distance indisponible';
        const durationText = typeof duration === 'number' ? `${Math.round(duration / 60)} min` : 'duree indisponible';
        setItineraryStatus(`Itineraire calcule: ${distanceText}, ${durationText}.`, 'success');
    }

    async function drawItinerary(origin) {
        if (!syncDestinationPoint()) {
            setItineraryStatus('Renseignez ou selectionnez une position de destination sur la carte.', 'warning');
            return;
        }

        clearRouteLayer();

        const url = new URL(routeEndpoint, window.location.origin);
        url.searchParams.set('origin_lat', origin.lat);
        url.searchParams.set('origin_lng', origin.lng);
        url.searchParams.set('destination_lat', destinationPoint.lat);
        url.searchParams.set('destination_lng', destinationPoint.lng);
        url.searchParams.set('profile', 'driving');

        setItineraryStatus('Calcul de l itineraire en cours...', 'info');

        const response = await fetch(url.toString());
        const data = await response.json();

        if (!response.ok || data.error) {
            throw new Error(data.error || 'Impossible de calculer l itineraire.');
        }

        routeLayer = L.geoJSON(data.geometry, {
            style: {
                color: '#1565C0',
                weight: 5,
                opacity: 0.9,
            },
        }).addTo(map);

        const bounds = routeLayer.getBounds();
        bounds.extend([origin.lat, origin.lng]);
        bounds.extend([destinationPoint.lat, destinationPoint.lng]);
        map.fitBounds(bounds.pad(0.2));

        renderRouteSummary(data.distance, data.duration);
    }

    function handleCurrentPosition(position, track = false) {
        const origin = {
            lat: position.coords.latitude,
            lng: position.coords.longitude,
        };

        currentOrigin = origin;

        if (!currentLocationMarker) {
            currentLocationMarker = L.marker([origin.lat, origin.lng], {
                title: 'Votre position',
            }).addTo(map);
        } else {
            currentLocationMarker.setLatLng([origin.lat, origin.lng]);
        }

        if (!currentLocationCircle) {
            currentLocationCircle = L.circle([origin.lat, origin.lng], {
                radius: Math.max(position.coords.accuracy || 25, 25),
                color: '#0D47A1',
                fillColor: '#1565C0',
                fillOpacity: 0.2,
            }).addTo(map);
        } else {
            currentLocationCircle.setLatLng([origin.lat, origin.lng]);
            currentLocationCircle.setRadius(Math.max(position.coords.accuracy || 25, 25));
        }

        currentLocationMarker.bindPopup('Votre position actuelle').openPopup();

        if (track) {
            setItineraryStatus('Suivi activé: la route se met à jour quand votre position change.', 'success');
        }

        drawItinerary(origin).catch(error => {
            console.log('Route error:', error);
            setItineraryStatus(error.message, 'danger');
        });
    }

    function requestCurrentPosition(track = false) {
        if (!navigator.geolocation) {
            setItineraryStatus('La geolocalisation n est pas prise en charge par ce navigateur.', 'warning');
            return;
        }

        setItineraryStatus('Demande de permission pour acceder a votre position...', 'info');

        navigator.geolocation.getCurrentPosition(
            position => handleCurrentPosition(position, track),
            error => {
                const messages = {
                    1: 'Permission refusee pour la geolocalisation.',
                    2: 'Position indisponible pour le moment.',
                    3: 'La demande de position a expire.',
                };

                setItineraryStatus(messages[error.code] || 'Impossible d obtenir votre position.', 'warning');
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0,
            }
        );
    }

    function toggleTracking() {
        if (currentWatchId) {
            navigator.geolocation.clearWatch(currentWatchId);
            currentWatchId = null;
            setItineraryStatus('Suivi temps reel desactive.', 'secondary');
            return;
        }

        if (!navigator.geolocation) {
            setItineraryStatus('La geolocalisation n est pas prise en charge par ce navigateur.', 'warning');
            return;
        }

        setItineraryStatus('Demande de permission pour le suivi temps reel...', 'info');

        currentWatchId = navigator.geolocation.watchPosition(
            position => handleCurrentPosition(position, true),
            error => {
                const messages = {
                    1: 'Permission refusee pour le suivi temps reel.',
                    2: 'Position indisponible pour le suivi.',
                    3: 'Le suivi de position a expire.',
                };

                setItineraryStatus(messages[error.code] || 'Impossible de suivre votre position.', 'warning');
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0,
            }
        );
    }

    if (hasLocation) {
        marker = L.marker([initialLat, initialLng]).addTo(map);
        marker.bindPopup('<strong>{{ $installation->nom }}</strong><br>{{ $location->displayAddress() }}').openPopup();
    }

    if (localisationTabButton) {
        localisationTabButton.addEventListener('shown.bs.tab', refreshMapSize);
    }

    window.addEventListener('resize', refreshMapSize);

    if (document.getElementById('localisation')?.classList.contains('show')) {
        refreshMapSize();
    }

    map.on('click', function(e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;

        document.getElementById('latitude-input').value = lat.toFixed(7);
        document.getElementById('longitude-input').value = lng.toFixed(7);

        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng]).addTo(map);
        }

        destinationPoint = { lat, lng };
        clearRouteLayer();

        marker.bindPopup('<strong>Position selectionnee</strong><br>Lat: ' + lat.toFixed(7) + '<br>Lng: ' + lng.toFixed(7)).openPopup();

        fetch(`{{ route('installations.location.reverse') }}?lat=${lat}&lon=${lng}`)
            .then(response => response.json())
            .then(data => {
                if (data.display_name) {
                    const addressParts = data.display_name.split(',');
                    if (addressParts.length >= 2) {
                        const form = document.getElementById('location-form');
                        const adresseInput = form.querySelector('input[name="adresse_site"]');
                        const villeInput = form.querySelector('input[name="ville"]');
                        const paysInput = form.querySelector('input[name="pays"]');

                        if (adresseInput && !adresseInput.value) {
                            adresseInput.value = addressParts[0].trim();
                        }
                        if (villeInput && !villeInput.value && addressParts[1]) {
                            villeInput.value = addressParts[1].trim();
                        }
                        if (paysInput && !paysInput.value && addressParts[addressParts.length - 1]) {
                            paysInput.value = addressParts[addressParts.length - 1].trim();
                        }
                    }
                }
            })
            .catch(error => console.log('Reverse geocoding error:', error));

        if (currentOrigin) {
            drawItinerary(currentOrigin).catch(error => {
                console.log('Route error:', error);
                setItineraryStatus(error.message, 'danger');
            });
        }
    });

    function searchAddress() {
        const query = searchInput.value.trim();
        if (!query) return;

        searchBtn.disabled = true;
        searchBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

        fetch(`{{ route('installations.location.search') }}?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    searchResults.innerHTML = `<div class="p-2 text-danger">${data.error}</div>`;
                    return;
                }

                searchResults.innerHTML = '';

                if (data.length === 0) {
                    searchResults.innerHTML = '<div class="p-2 text-muted">Aucun resultat trouve</div>';
                } else {
                    data.forEach(place => {
                        const div = document.createElement('div');
                        div.className = 'search-result-item';
                        div.innerHTML = `<strong>${place.display_name.split(',')[0]}</strong><br><small>${place.display_name}</small>`;
                        div.onclick = function() {
                            const lat = parseFloat(place.lat);
                            const lng = parseFloat(place.lon);

                            document.getElementById('latitude-input').value = lat.toFixed(7);
                            document.getElementById('longitude-input').value = lng.toFixed(7);

                            map.setView([lat, lng], 16);
                            if (marker) {
                                marker.setLatLng([lat, lng]);
                            } else {
                                marker = L.marker([lat, lng]).addTo(map);
                            }

                            destinationPoint = { lat, lng };
                            clearRouteLayer();
                            marker.bindPopup('<strong>' + place.display_name.split(',')[0] + '</strong>').openPopup();

                            const form = document.getElementById('location-form');
                            const addressParts = place.display_name.split(',');
                            const adresseInput = form.querySelector('input[name="adresse_site"]');
                            const villeInput = form.querySelector('input[name="ville"]');
                            const paysInput = form.querySelector('input[name="pays"]');

                            if (adresseInput) adresseInput.value = addressParts[0].trim();
                            if (villeInput && addressParts[1]) villeInput.value = addressParts[1].trim();
                            if (paysInput && addressParts[addressParts.length - 1]) paysInput.value = addressParts[addressParts.length - 1].trim();

                            searchResults.innerHTML = '';
                            searchInput.value = '';

                            if (currentOrigin) {
                                drawItinerary(currentOrigin).catch(error => {
                                    console.log('Route error:', error);
                                    setItineraryStatus(error.message, 'danger');
                                });
                            }
                        };
                        searchResults.appendChild(div);
                    });
                }
            })
            .catch(error => {
                console.log('Search error:', error);
                searchResults.innerHTML = '<div class="p-2 text-danger">Erreur lors de la recherche</div>';
            })
            .finally(() => {
                searchBtn.disabled = false;
                searchBtn.innerHTML = '<i class="fa-solid fa-search"></i>';
            });
    }

    searchBtn.addEventListener('click', searchAddress);
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            searchAddress();
        }
    });

    document.getElementById('clear-coords').addEventListener('click', function() {
        document.getElementById('latitude-input').value = '';
        document.getElementById('longitude-input').value = '';
        clearRouteLayer();
        if (marker) {
            map.removeLayer(marker);
            marker = null;
        }
    });

    document.getElementById('use-current-location-btn').addEventListener('click', function() {
        requestCurrentPosition(false);
    });

    document.getElementById('track-current-location-btn').addEventListener('click', function() {
        toggleTracking();
    });

    document.getElementById('show-itinerary-btn').addEventListener('click', function() {
        requestCurrentPosition(false);
    });

    document.getElementById('clear-itinerary-btn').addEventListener('click', function() {
        clearCurrentLocationMarker();
        clearRouteLayer();
        if (currentWatchId) {
            navigator.geolocation.clearWatch(currentWatchId);
            currentWatchId = null;
        }
        setItineraryStatus('Itineraire efface.', 'secondary');
    });
});
</script>

<style>
.itinerary-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.itinerary-status {
    margin-bottom: 0;
}

.leaflet-map {
    height: 400px;
    width: 100%;
    border-radius: 8px;
    border: 2px solid #e0e0e0;
}

.location-map-container {
    position: relative;
}

.map-controls {
    margin-top: 10px;
}

.search-results-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    max-height: 200px;
    overflow-y: auto;
    z-index: 1000;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.search-result-item {
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #eee;
}

.search-result-item:hover {
    background-color: #f8f9fa;
}

.search-result-item:last-child {
    border-bottom: none;
}
</style>
@endpush
