<?php

use App\Models\ProductCategory;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        ProductCategory::firstOrCreate(
            ['slug' => 'coffrets-noel'],
            [
                'parent_id' => null,
                'name' => 'Coffrets Noël',
                'description' => 'Notre sélection de coffrets beauté pour offrir à Noël.',
                'meta_title' => 'Coffrets de Noël — Institut Corps à Coeur',
                'meta_description' => 'Découvrez nos coffrets beauté de Noël : soins visage, corps et parfums, préparés avec soin pour offrir.',
                'sort_order' => 0,
            ]
        );

        cache()->forget('header_navigation');
    }

    public function down(): void
    {
        ProductCategory::where('slug', 'coffrets-noel')
            ->whereDoesntHave('products')
            ->delete();

        cache()->forget('header_navigation');
    }
};
