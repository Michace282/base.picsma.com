<?php

namespace App\Jobs;

use App\Models\Painting;
use App\Models\Collection;
use App\Models\Author;
use App\Models\Log;
use App\Models\Tag;
use Illuminate\Support\Facades\Http; // Add this import
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use App\Services\OpenAIService;
use App\Services\PriceCalculationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Filament\Notifications\Notification;
use Intervention\Image\Drivers\Gd\Driver;
use GuzzleHttp\Client;



class ProcessPaintingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;
    protected $priceCalculationService;

    public function __construct(string $filePath)
    {
        $this->filePath = $filePath;
        $this->priceCalculationService = new PriceCalculationService;
    }

    public function searchImages($search)
    {
        $client = new Client();

    // Преобразуем имя для запроса
        $query = urlencode($search . ' self portrait site:commons.wikimedia.org');

        $googleUrl = "https://www.google.com/search?tbm=isch&q={$query}";
        $response = $client->request('GET', $googleUrl, [
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/90.0.4430.93 Safari/537.36'
            ]
        ]);

        $body = (string) $response->getBody();

        // Ищем первую картинку в результате
        if (preg_match('/https:\\/\\/upload\\.wikimedia\\.org\\/[^"\\s]+\\.(jpg|jpeg|png)/i', $body, $matches)) {
            return $matches[0];
        }
    }

// Пример использования


    public function handle()
    {
        if (!Storage::disk('public')->exists($this->filePath)) {
            Log::create([
                'action' => 'error',
                'details' => ['path' => $this->filePath, 'message' => 'File not found']
            ]);
            return;
        }

        $fullPath = Storage::disk('public')->path($this->filePath);
        $fileName = basename($this->filePath);

        try {
            $hash = hash_file('sha1', $fullPath);
            if (Painting::where('hash', $hash)->exists()) {
                Log::create([
                    'action' => 'warning',
                    'details' => ['path' => $this->filePath, 'message' => "Duplicate painting: {$fileName}"]
                ]);
                return;
            }
        } catch (\Exception $e) {
            Log::create([
                'action' => 'error',
                'details' => [
                    'path' => $this->filePath,
                    'message' => 'Failed to compute hash',
                    'error' => $e->getMessage()
                ]
            ]);
            Notification::make()->title('Error')->body('Failed to compute hash.')->info()->send();
            return;
        }

        $manager = new ImageManager(new Driver());
        $image = $manager->read($fullPath);
        $quality = $image->width() >= 2000 ? 'high' : 'low';

        // Масштабирование превью с сохранением пропорций
        $targetWidth = 1200;
        $preview = $image->scale(width: $targetWidth); // Используем scale для сохранения пропорций
        $previewPath = 'paintings/preview/' . $fileName;
        Storage::disk('public')->put($previewPath, $preview->encode());

        $orientation = $image->width() > $image->height() ? 'horizontal' : ($image->width() < $image->height() ? 'vertical' : 'square');

        $openAiService = new OpenAIService();
        $data = $openAiService->generatePaintingData($fullPath);

        $whiteLabel = ($data['year'] ?? now()->year) <= now()->year - 50;
        if ($data['year'] == 'UNKNOWN') {
            $data['year'] = now()->year;
        }

        if ($data['width_cm'] == 'UNKNOWN') {
            $data['width_cm'] = 0;
        }

        if ($data['height_cm'] == 'UNKNOWN') {
            $data['height_cm'] = 0;
        }

        $client = new Client();
        $authorData = $data['author'] ?? [];
        $photoPath = null;

        $portraitUrl = $this->searchImages($authorData['name']);
        $customUserAgent = 'FindPortraitBot/1.0 (https://gptonline.ai/) Contact: admin@gptonline.ai';

        try {
            $response = $client->request('GET', $portraitUrl, [
                'headers' => ['User-Agent' => $customUserAgent]
            ]);
            $fileName = 'authors/' . Str::slug($authorData['name']) . '.jpg';
            Storage::disk('public')->put($fileName, (string) $response->getBody());
            $photoPath = $fileName;
        } catch (\Exception $e) {
            Log::create([
                'action' => 'warning',
                'details' => [
                    'path' => $portraitUrl,
                    'message' => "Failed to download author photo: {$portraitUrl}",
                    'error' => $e->getMessage()
                ]
            ]);
        }

        $author = null;
        if ($authorData['name'] !== 'UNKNOWN') {
            $author = Author::firstOrCreate(
                ['name' => $authorData['name'] ?? 'UNKNOWN'],
                [
                    'birth_year' => $authorData['birth_year'] ?? 'UNKNOWN',
                    'death_year' => $authorData['death_year'] ?? 'UNKNOWN',
                    'biography' => $authorData['biography'] ?? 'UNKNOWN',
                    'photo' => $photoPath,
                ]
            );
        }

        $painting = Painting::create([
            'title_en' => $data['title_en'] ?? 'UNKNOWN',
            'title_de' => $data['title_de'] ?? 'UNKNOWN',
            'title_ua' => $data['title_ua'] ?? 'UNKNOWN',
            'author_id' => $author->id ?? 0,
            'year' => $data['year'] ?? null,
            'style' => $data['style'] ?? null,
            'description_en' => $data['description_en'] ?? '',
            'description_de' => $data['description_de'] ?? '',
            'description_ua' => $data['description_ua'] ?? '',
            'facts_en' => $data['facts_en'] ?? [],
            'facts_de' => $data['facts_de'] ?? [],
            'facts_ua' => $data['facts_ua'] ?? [],
            'color_palette' => $data['color_palette'] ?? [],
            'orientation' => $orientation,
            'width_cm' => $data['width_cm'] ?? null,
            'height_cm' => $data['height_cm'] ?? null,
            'original_size_text' => $data['original_size_text'] ?? 'UNKNOWN',
            'resolution' => $image->width() . 'x' . $image->height(),
            'quality' => $quality,
            'white_label' => $whiteLabel,
            'status' => $quality === 'high' ? 'published' : 'draft',
            'file_path_original' => $this->filePath,
            'file_path_preview' => $previewPath,
            'hash' => $hash,
        ]);

        // Привязка тегов
        if (!empty($data['suggested_tags'])) {
            foreach ($data['suggested_tags'] as $type => $tags) {
                foreach ($tags as $tagName) {
                    $tag = Tag::firstOrCreate(
                        [
                            'name' => $tagName,
                            'type' => $type,
                        ],
                        [
                            'slug' => Str::slug($tagName),
                        ]
                    );
                    $painting->tags()->attach($tag->id);
                }
            }
        }

        // Привязка к коллекциям
        if (!empty($data['suggested_collections'])) {
            foreach ($data['suggested_collections'] as $collectionData) {
                $photoPath = null;
                $portraitUrl = $this->searchImages($collectionData['title']);
                try {
                    $response = $client->request('GET', $portraitUrl, [
                        'headers' => ['User-Agent' => $customUserAgent]
                    ]);
                    $fileName = 'collection/' . Str::slug($collectionData['title']) . '.jpg';
                    Storage::disk('public')->put($fileName, (string) $response->getBody());
                    $photoPath = $fileName;
                } catch (\Exception $e) {
                    Log::create([
                        'action' => 'warning',
                        'details' => [
                            'path' => $portraitUrl,
                            'message' => "Failed to download collection photo: {$portraitUrl}",
                            'error' => $e->getMessage()
                        ]
                    ]);
                }

                $collection = Collection::firstOrCreate(
                    ['title' => $collectionData['title']],
                    ['description' => $collectionData['description'], 'preview' => $photoPath]
                );
                $painting->collections()->attach($collection->id);
            }
        }

        $this->priceCalculationService->updatePaintingPrices($painting);

        $processedPath = 'paintings/processed/' . $fileName;
        if (Storage::disk('public')->move($this->filePath, $processedPath)) {
            $painting->update(['file_path_original' => $processedPath]);
            Log::create([
                'action' => 'info',
                'details' => [
                    'from' => $this->filePath,
                    'to' => $processedPath,
                    'message' => 'File moved'
                ]
            ]);
        } else {
            Notification::make()
                ->title('Error')
                ->body('Failed to move file.')
                ->info()
                ->send();
            Log::create([
                'action' => 'error',
                'details' => [
                    'from' => $this->filePath,
                    'to' => $processedPath,
                    'message' => 'Failed to move file'
                ]
            ]);
        }

        Notification::make()
            ->title('Success')
            ->body('Painting processed successfully.')
            ->success()
            ->send();

        Log::create([
            'action' => 'info',
            'details' => [
                'id' => $painting->id,
                'path' => $this->filePath,
                'message' => 'Painting processed successfully'
            ]
        ]);
    }
}