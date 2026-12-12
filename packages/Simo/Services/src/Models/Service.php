<?php

namespace Simo\Services\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'simo_services';

    protected $fillable = [
        'code',
        'category',
        'slug',
        'image',
        'price_from',
        'unit',
        'sort_order',
        'is_active',
        'name',
        'description',
        'note',
    ];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'note' => 'array',
        'price_from' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public const CATEGORIES = [
        'electricite' => 'Électricité',
        'mdf' => 'Menuiserie MDF',
        'salon' => 'Aménagement salon',
        'climatisation' => 'Climatisation',
        'design' => 'Design maison complète',
        'industrie' => 'Électricité industrielle',
        'maintenance' => 'Maintenance',
        'piscines' => 'Piscines',
        'puits' => 'Puits',
    ];

    public const CATEGORY_SLUGS = [
        'electricite' => 'electricite',
        'mdf' => 'menuiserie-mdf',
        'salon' => 'amenagement-salon',
        'climatisation' => 'climatisation',
        'design' => 'conception-maison',
        'industrie' => 'electricite-industrielle',
        'maintenance' => 'maintenance',
        'piscines' => 'piscines',
        'puits' => 'puits',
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

    public function descriptionFor(?string $locale = null): string
    {
        return $this->text('description', $locale);
    }

    public function noteFor(?string $locale = null): string
    {
        return $this->text('note', $locale);
    }

    /**
     * "à partir de X DH" label, localized.
     *
     * The formatted number is wrapped in Unicode bidi isolates
     * (U+2066 LEFT-TO-RIGHT ISOLATE … U+2069 POP DIRECTIONAL ISOLATE)
     * so a space-separated thousands group ("2 200") always reads
     * left-to-right inside Arabic RTL text instead of flipping to
     * "200 2". Text-level isolation is used (not <bdi>) because the
     * label is also rendered inside an <option> in the reservation form.
     */
    public function priceLabel(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();

        if (! $this->price_from) {
            return __('simo-services::app.shop.services.price_on_quote', [], $locale);
        }

        $label = __('simo-services::app.shop.services.from_price', [
            'price' => "\u{2066}".number_format($this->price_from, 0, ',', ' ')."\u{2069}",
        ], $locale);

        $unit = $this->unit
            ? __('simo-services::app.shop.services.unit_'.$this->unit, [], $locale)
            : '';

        return $unit !== '' ? $label.' '.$unit : $label;
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'service_id');
    }

    /**
     * Published package image for this service, falling back to the
     * image of its category when the service has no own image.
     */
    public function imageUrl(): string
    {
        if ($this->image) {
            return asset('vendor/simo-services/images/'.$this->image);
        }

        return asset('vendor/simo-services/images/'.$this->category.'.jpg');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeOfCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
