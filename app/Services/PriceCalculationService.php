<?php 
namespace App\Services;

use App\Models\Painting;

class PriceCalculationService
{
    /**
     * Recalculate prices for all paintings
     */
    public function recalculateAllPrices(): void
    {
        Painting::chunk(100, function ($paintings) {
            foreach ($paintings as $painting) {
                $painting->calculatePrices();
            }
        });
    }

    /**
     * Update prices for a single painting
     */
    public function updatePaintingPrices(Painting $painting): void
    {
        $painting->calculatePrices();
    }
}
?>