<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TagSeeder extends Seeder
{
    public function run()
    {
        $tags = [
            // Theme
            ['name' => 'Міста / Город', 'type' => 'theme'],
            ['name' => 'Море / Узбережжя', 'type' => 'theme'],
            ['name' => 'Гори / Природа', 'type' => 'theme'],
            ['name' => 'Квіти / Ботаніка', 'type' => 'theme'],
            ['name' => 'Абстракція', 'type' => 'theme'],
            ['name' => 'Тварини / Птахи', 'type' => 'theme'],
            ['name' => 'Пейзажі', 'type' => 'theme'],
            ['name' => 'Архітектура', 'type' => 'theme'],
            ['name' => 'Люди / Портрети', 'type' => 'theme'],
            ['name' => 'Чорно-біле', 'type' => 'theme'],
            ['name' => 'Сучасне мистецтво / Модерн', 'type' => 'theme'],
            ['name' => 'Класика / Старі майстри', 'type' => 'theme'],
            ['name' => 'Фентезі / Міфологія', 'type' => 'theme'],
            ['name' => 'Мінімалізм', 'type' => 'theme'],
            ['name' => 'Дитяче / Для дітей', 'type' => 'theme'],
            // Mood
            ['name' => 'Весна', 'type' => 'mood'],
            ['name' => 'Літо', 'type' => 'mood'],
            ['name' => 'Осінь', 'type' => 'mood'],
            ['name' => 'Зима', 'type' => 'mood'],
            ['name' => 'Романтика', 'type' => 'mood'],
            ['name' => 'Меланхолія', 'type' => 'mood'],
            ['name' => 'Натхнення / Мотивація', 'type' => 'mood'],
            // Placement
            ['name' => 'Для вітальні', 'type' => 'placement'],
            ['name' => 'Для кухні', 'type' => 'placement'],
            ['name' => 'Для офісу', 'type' => 'placement'],
            ['name' => 'Для дитячої кімнати', 'type' => 'placement'],
            ['name' => 'Для спальні', 'type' => 'placement'],
            ['name' => 'Для кав’ярні / ресторану', 'type' => 'placement'],
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate(
                ['name' => $tag['name'], 'type' => $tag['type']],
                ['slug' => Str::slug($tag['name'])]
            );
        }
    }
}