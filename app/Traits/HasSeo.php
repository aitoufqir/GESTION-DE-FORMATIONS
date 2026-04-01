<?php

namespace App\Traits;

trait HasSeo
{
    public function seoTitleForLocale(string $locale): string
    {
        $title = $locale === 'fr' ? ($this->seo_title_fr ?? '') : ($this->seo_title_en ?? '');
        if (!empty($title)) {
            return $title;
        }

        return $locale === 'fr' ? ($this->title_fr ?? '') : ($this->title_en ?? '');
    }

    public function metaDescriptionForLocale(string $locale): string
    {
        return $locale === 'fr'
            ? ($this->meta_description_fr ?? '')
            : ($this->meta_description_en ?? '');
    }
}
