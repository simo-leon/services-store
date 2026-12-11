<?php

namespace Simo\Services\Support;

class Installation
{
    /**
     * The labels of the installation customizable option, in every locale
     * the store uses. The option is created by SeedTestDataCommand with
     * these exact labels; matching on the stored labels is what ties a
     * cart item to the installation choice without an extra query.
     */
    protected const array LABELS = ['تركيب', 'installation'];

    /**
     * Whether any of the given cart (or order) items has the installation
     * option selected. The selected customizable options are stored on
     * the item's `additional` data as `formatted_customizable_options`,
     * each entry carrying its per-locale labels and its price labels.
     * Items without that data (plain API-created items, for example)
     * count as having no installation.
     */
    public static function hasInstallation(iterable $items): bool
    {
        foreach ($items as $item) {
            $additional = $item->additional ?? [];

            if (! is_array($additional)) {
                $additional = json_decode((string) $additional, true) ?? [];
            }

            foreach ($additional['formatted_customizable_options'] ?? [] as $option) {
                $labels = array_merge(
                    array_values((array) ($option['label'] ?? [])),
                    array_column((array) ($option['prices'] ?? []), 'label')
                );

                foreach ($labels as $label) {
                    if (in_array(mb_strtolower(trim((string) $label)), self::LABELS, true)) {
                        return true;
                    }
                }
            }
        }

        return false;
    }
}
