<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Painting extends Model
{
    protected $fillable = [
        'title_en', 'title_de', 'title_ua', 'author_id', 'year', 'style',
        'description_en', 'description_de', 'description_ua',
        'facts_en', 'facts_de', 'facts_ua', 'color_palette', 'orientation',
        'width_cm', 'height_cm', 'original_size_text', 'resolution', 'quality',
        'white_label', 'status', 'file_path_original', 'file_path_preview',
        'price_print_uah', 'price_print_usd', 'price_print_eur',
        'price_gallery_uah', 'price_gallery_usd', 'price_gallery_eur', 'hash',
    ];

    protected $casts = [
        'color_palette' => 'array',
        'facts_en' => 'array',
        'facts_de' => 'array',
        'facts_ua' => 'array',
    ];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function collections()
    {
        return $this->belongsToMany(Collection::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'painting_tag');
    }

    public function getAreaAttribute(): float
    {
        if ($this->width_cm === null || $this->height_cm === null) {
            return 0;
        }
        return ($this->width_cm * $this->height_cm) / 10000;
    }

    public function calculatePrices(): void
    {
        $area = $this->area;
        $countryPrices = CountryPrice::all();

        foreach ($countryPrices as $countryPrice) {
            $currency = strtolower($countryPrice->currency);
            $printPrice = $area * $countryPrice->print_cost * $countryPrice->markup;
            $galleryPrice = $area * $countryPrice->stretch_cost * $countryPrice->markup;

            $this->{"price_print_{$currency}"} = round($printPrice ?? 0, 2);
            $this->{"price_gallery_{$currency}"} = round($galleryPrice ?? 0, 2);
        }

        parent::save();
    }

    public function save(array $options = [])
    {
        $this->calculatePrices();
        parent::save($options);
    }
}