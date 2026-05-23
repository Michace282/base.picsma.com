<?php

namespace App\Services;


class OpenAIService
{
   public function generatePaintingData($file)
    {
        $image = base64_encode(file_get_contents($file));

        $client = \OpenAI::client(env('OPENAI_API_KEY'));

        $response = $client->chat()->create([
            'model' => 'gpt-4o',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'text',
                            'text' => 'Analyze this painting and provide the following in JSON format:
                            {
                                "title_en": "English title or UNKNOWN",
                                "title_de": "German title or UNKNOWN",
                                "title_ua": "Ukrainian title or UNKNOWN",
                                "author": {
                                    "name": "Author name or UNKNOWN",
                                    "birth_year": "Birth year or UNKNOWN",
                                    "death_year": "Death year or UNKNOWN",
                                    "biography": "Brief biography (50-100 words) or UNKNOWN"
                                },
                                "year": "Year of creation or UNKNOWN, format integer (example: 1948)",
                                "style": "Art style or UNKNOWN",
                                "description_en": "Description in English (50-100 words) or UNKNOWN",
                                "description_de": "Description in German (50-100 words) or UNKNOWN",
                                "description_ua": "Description in Ukrainian (50-100 words) or UNKNOWN",
                                "facts_en": ["Interesting fact 1", "Interesting fact 2"] or [],
                                "facts_de": ["Interesting fact 1", "Interesting fact 2"] or [],
                                "facts_ua": ["Interesting fact 1", "Interesting fact 2"] or [],
                                "color_palette": ["color1", "color2", "color3"],
                                "width_cm": "Width in cm or UNKNOWN",
                                "height_cm": "Height in cm or UNKNOWN",
                                "original_size_text": "Original size description or UNKNOWN",
                                "suggested_tags": {
                                    "theme": ["suggested theme 1", "suggested theme 2"],
                                    "mood": ["suggested mood 1", "suggested mood 2"],
                                    "placement": ["suggested placement 1", "suggested placement 2"]
                                },
                                "suggested_collections": [
                                    {
                                        "title": "collection title",
                                        "description": "Brief description (50-100 words)"
                                    }
                                ]
                            }'
                        ],
                        ['type' => 'image_url', 'image_url' => ['url' => "data:image/jpeg;base64,{$image}"]],
                    ],
                ],
            ],
        ]);

        $cleanedContent = preg_replace('/^```json\s*|\s*```$/m', '', $response->choices[0]->message->content);
        return json_decode($cleanedContent, true);
    }
}