<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstallationLocation extends Model
{
    use HasFactory;

    public const PRECISION_EXACTE = 'exacte';
    public const PRECISION_APPROXIMATIVE = 'approximative';
    public const PRECISION_A_VERIFIER = 'a_verifier';

    public const MODE_MANUELLE = 'manuelle';
    public const MODE_OPENSTREETMAP = 'openstreetmap';
    public const MODE_IMPORT = 'import';

    protected $fillable = [
        'installation_id',
        'adresse_site',
        'ville',
        'pays',
        'latitude',
        'longitude',
        'google_place_id',
        'geo_precision',
        'mode_saisie',
        'contact_site',
        'notes_acces',
        'last_geocoded_at',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'last_geocoded_at' => 'datetime',
    ];

    public static function precisions(): array
    {
        return [
            self::PRECISION_EXACTE,
            self::PRECISION_APPROXIMATIVE,
            self::PRECISION_A_VERIFIER,
        ];
    }

    public static function modesSaisie(): array
    {
        return [
            self::MODE_MANUELLE,
            self::MODE_OPENSTREETMAP,
            self::MODE_IMPORT,
        ];
    }

    public function installation(): BelongsTo
    {
        return $this->belongsTo(Installation::class);
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function displayAddress(): string
    {
        $parts = array_filter([
            $this->adresse_site,
            $this->ville,
            $this->pays,
        ]);

        return $parts === [] ? 'Adresse non renseignee' : implode(', ', $parts);
    }

    public function destinationQuery(): string
    {
        if ($this->hasCoordinates()) {
            return $this->latitude.','.$this->longitude;
        }

        return $this->displayAddress();
    }

    public function googleMapsSearchUrl(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($this->destinationQuery());
    }

    public function googleMapsDirectionsUrl(): string
    {
        return 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode($this->destinationQuery());
    }
}
