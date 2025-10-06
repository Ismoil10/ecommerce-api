<?php

namespace Database\Seeders;

use App\Models\Value;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ValueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Value::create([
            'attribute_id' => 1,
            'name' => json_encode([
                'uz' => 'Oq',
                'ru' => 'Белый',
            ])
        ]);

        Value::create([
            'attribute_id' => 1,
            'name' => json_encode([
                'uz' => 'Jigarrang',
                'ru' => 'Коричневый',
            ])
        ]);

        Value::create([
            'attribute_id' => 1,
            'name' => json_encode([
                'uz' => 'Shampan',
                'ru' => 'Шампанское',
            ])
        ]);

        Value::create([
            'attribute_id' => 2,
            'name' => json_encode([
                'uz' => 'LSDP',
                'ru' => 'ЛДСП',
            ])
        ]);

        Value::create([
            'attribute_id' => 2,
            'name' => json_encode([
                'uz' => 'MDF',
                'ru' => 'МДФ',
            ])
        ]);
    }
}
