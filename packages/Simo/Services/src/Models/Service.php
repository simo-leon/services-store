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
     * Photo per service code (package asset path). Salon/MDF/design use
     * real Saad work photos; other pillars use semantic action photos (industrial
     * panel/cables, maintenance diagnostic, pool, well) so every
     * image matches its label and no page repeats one image.
     */
    public const IMAGE_MAP = [
        'ELEC-DIAG' => 'products/tool-2.jpg',
        'ELEC-PANNE' => 'products/tool-4.jpg',
        'ELEC-PRISE' => 'products/switch-1.jpg',
        'ELEC-POINT' => 'products/switch-2.jpg',
        'ELEC-SPOT' => 'products/accessory-3.jpg',
        'ELEC-LUSTRE' => 'products/chandelier-1.jpg',
        'ELEC-RUBAN' => 'products/lighting-1.jpg',
        'ELEC-TABLEAU-ORG' => 'semantic/maintenance-panel.jpg',
        'ELEC-TABLEAU-NEUF' => 'semantic/industrie-panel.jpg',
        'ELEC-DIFF' => 'semantic/maintenance-diagnostic.jpg',
        'ELEC-DOMOT' => 'products/switch-3.jpg',
        'MDF-TV' => 'saad/mdf-tv.jpg',
        'MDF-HAB' => 'saad/mdf-habillage.jpg',
        'MDF-PLACARD' => 'saad/mdf-placard.jpg',
        'MDF-DRESSING' => 'saad/mdf-dressing.jpg',
        'MDF-BIBLIO' => 'saad/mdf-biblio.jpg',
        'MDF-ENTREE' => 'saad/mdf-entree.jpg',
        'MDF-BUREAU' => 'saad/mdf-bureau-new.jpg',
        'MDF-TABLE' => 'saad/mdf-table-new.jpg',
        'MDF-REPAR' => 'saad/mdf-reparation-new.jpg',
        'PACK-ESSENTIEL' => 'saad/salon-essentiel.jpg',
        'PACK-CONFORT' => 'saad/salon-confort.jpg',
        'PACK-PREMIUM' => 'saad/salon-premium.jpg',
        'CLIM-INSTALL' => 'semantic/clim-install.jpg',
        'CLIM-ENTRET' => 'products/ac-2.jpg',
        'CLIM-DEPANN' => 'products/ac-3.jpg',
        'IND-INSTALL' => 'semantic/industrie-worker.jpg',
        'IND-TABLEAU' => 'semantic/industrie-panel.jpg',
        'IND-CABLAGE' => 'semantic/industrie-cables.jpg',
        'MAINT-CONTRAT' => 'semantic/maintenance-checklist.jpg',
        'MAINT-PREVENT' => 'semantic/maintenance-diagnostic.jpg',
        'MAINT-URGENT' => 'semantic/maintenance-panel.jpg',
        'PISC-CONSTR' => 'semantic/piscine-pool.jpg',
        'PISC-NETTOY' => 'semantic/piscine-terrace.jpg',
        'PISC-POMPE' => 'products/pump-3.jpg',
        'PUITS-REPAR' => 'semantic/puits-well.jpg',
        'PUITS-POMPE' => 'semantic/puits-pump.jpg',
        'DESIGN-MAISON' => 'saad/design-maison-new.jpg',
    ];


    /** Homepage hologram photo per pillar (distinct from pillar/catalogue cards). */
    public const HOLOGRAM_IMAGES = [
        'electricite' => 'semantic/electricite-install.jpg',
        'mdf' => 'saad/mdf-tv.jpg',
        'salon' => 'saad/hologram-salon-new.jpg',
        'climatisation' => 'semantic/clim-install.jpg',
        'design' => 'hero.jpg',
        'industrie' => 'semantic/industrie-cables.jpg',
        'maintenance' => 'semantic/maintenance-diagnostic.jpg',
        'piscines' => 'semantic/piscine-pool.jpg',
    ];

    /** Catalogue card photo per pillar (distinct from pillar/hologram cards). */
    public const CATALOGUE_IMAGES = [
        'electricite' => 'products/accessory-4.jpg',
        'mdf' => 'saad/catalogue-mdf.jpg',
        'salon' => 'saad/salon-essentiel.jpg',
        'climatisation' => 'products/ac-1.jpg',
        'design' => 'saad/catalogue-design.jpg',
        'industrie' => 'semantic/industrie-worker.jpg',
        'maintenance' => 'semantic/maintenance-checklist.jpg',
        'piscines' => 'semantic/piscine-terrace.jpg',
        'puits' => 'semantic/puits-pump.jpg',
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
            return asset('vendor/simo-services/images/'.$this->image).'?v=20261223b';
        }

        if (isset(self::IMAGE_MAP[$this->code])) {
            return asset('vendor/simo-services/images/'.self::IMAGE_MAP[$this->code]).'?v=20261223b';
        }

        return asset('vendor/simo-services/images/'.$this->category.'.jpg?v=20261223b');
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
