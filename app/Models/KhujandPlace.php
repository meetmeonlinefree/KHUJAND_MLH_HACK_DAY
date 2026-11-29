<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KhujandPlace extends Model
{
    use HasFactory;

    protected $table = 'khujand_places';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'illustration_key',
        'description',
        'age_range',
        'address',
        'phone',
        'schedule',
        'website',
        'source_url',
        'logo_url',
        'logo_domain',
        'verification_note',
    ];

    /**
     * Extract clickable tel: href when a real phone number is present.
     */
    public function phoneHref(): ?string
    {
        if (!$this->phone) {
            return null;
        }

        if (preg_match('/\+?\d[\d\s\-\(\)]{6,}/', $this->phone, $matches)) {
            $clean = preg_replace('/[^\d\+]/', '', $matches[0]);
            if (strlen(preg_replace('/\D/', '', $clean)) >= 7) {
                return 'tel:' . $clean;
            }
        }

        return null;
    }

    /**
     * Generate a clean Google Maps link for this Khujand location.
     */
    public function mapUrl(): string
    {
        $query = trim($this->name . ', ' . $this->address);
        if (!str_contains(mb_strtolower($query), 'худжанд') && !str_contains(mb_strtolower($query), 'khujand')) {
            $query .= ', Худжанд, Таджикистан';
        } else {
            $query .= ', Таджикистан';
        }

        return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($query);
    }

    /**
     * Return favicon/logo URL if domain or explicit logo_url is provided.
     */
    public function resolvedLogoUrl(): ?string
    {
        if ($this->logo_url) {
            return $this->logo_url;
        }

        if ($this->logo_domain) {
            return 'https://www.google.com/s2/favicons?domain=' . rawurlencode($this->logo_domain) . '&sz=128';
        }

        return null;
    }

    /**
     * Two-letter monogram for guaranteed fallback when logo fails to load.
     */
    public function initials(): string
    {
        $cleaned = preg_replace('/[«»"\'\(\)]/u', ' ', $this->name) ?? $this->name;
        $words = preg_split('/\s+/u', trim($cleaned)) ?: [];

        $skip = ['образовательный', 'центр', 'школа', 'международная', 'современный', 'гуманитарный', 'компьютерный', 'интеллектуально-образовательный', 'детская', 'крытый', 'стадион', 'бассейн'];
        $meaningful = array_values(array_filter($words, function (string $w) use ($skip): bool {
            return mb_strlen($w) > 1 && !in_array(mb_strtolower($w), $skip, true);
        }));

        $source = !empty($meaningful) ? $meaningful : $words;

        if (count($source) >= 2) {
            return mb_strtoupper(mb_substr($source[0], 0, 1) . mb_substr($source[1], 0, 1));
        }

        return mb_strtoupper(mb_substr($source[0] ?? 'ХД', 0, 2));
    }

    /**
     * Clean array representation for frontend catalog and Gemini result hydration.
     */
    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'category' => $this->category,
            'illustration_key' => $this->illustration_key,
            'description' => $this->description,
            'age_range' => $this->age_range,
            'address' => $this->address,
            'map_url' => $this->mapUrl(),
            'phone' => $this->phone,
            'phone_href' => $this->phoneHref(),
            'schedule' => $this->schedule,
            'website' => $this->website,
            'source_url' => $this->source_url ?: $this->website,
            'logo_url' => $this->resolvedLogoUrl(),
            'logo_domain' => $this->logo_domain,
            'initials' => $this->initials(),
            'verification_note' => $this->verification_note,
        ];
    }
}
