<?php

namespace Simo\Services\Models;

use Illuminate\Database\Eloquent\Model;

class CityPage extends Model
{
    protected $table = 'simo_city_pages';

    protected $fillable = [
        'slug',
        'name',
        'travel_fee_min',
        'travel_fee_max',
        'delay',
        'districts',
        'intro',
        'note',
        'is_active',
    ];

    protected $casts = [
        'name' => 'array',
        'delay' => 'array',
        'districts' => 'array',
        'intro' => 'array',
        'note' => 'array',
        'travel_fee_min' => 'integer',
        'travel_fee_max' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Translated text with fallback: requested locale → fr → en → first value.
     */
    public function text(string $field, ?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();

        $values = $this->{$field} ?? [];

        if (! is_array($values)) {
            return (string) $values;
        }

        return $values[$locale]
            ?? $values['fr']
            ?? $values['en']
            ?? $values['ar']
            ?? (string) reset($values);
    }

    public function nameFor(?string $locale = null): string
    {
        return $this->text('name', $locale);
    }

    /**
     * Districts for the current locale (falls back to fr).
     */
    public function districtsFor(?string $locale = null): array
    {
        $locale = $locale ?: app()->getLocale();

        $districts = $this->districts ?? [];

        return $districts[$locale] ?? $districts['fr'] ?? [];
    }

    /**
     * "150–200 DH" travel fee label.
     */
    public function travelFeeLabel(?string $locale = null): string
    {
        if ($this->travel_fee_min === 0 && $this->travel_fee_max === 0) {
            return __('simo-services::app.shop.cities.travel_free', [], $locale ?: app()->getLocale());
        }

        if ($this->travel_fee_min === $this->travel_fee_max) {
            return $this->travel_fee_min.' DH';
        }

        return $this->travel_fee_min.'–'.$this->travel_fee_max.' DH';
    }
}
