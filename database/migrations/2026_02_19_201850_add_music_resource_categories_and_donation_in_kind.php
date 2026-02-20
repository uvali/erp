<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * [L1] Adauga categorii resurse specifice muzicii clasice
     * [L2] Adauga tipul de contributie "Donatie in natura"
     */
    public function up(): void
    {
        // [L1] Categorii resurse muzica clasica
        $resourceCategories = [
            [
                'name' => 'Instrumente muzicale',
                'slug' => 'instrumente-muzicale',
                'description' => 'Instrumente muzicale (pian, vioara, violoncel, etc.)',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Sali de repetitie',
                'slug' => 'sali-de-repetitie',
                'description' => 'Sali de repetitie si spatii pentru evenimente muzicale',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Partituri si materiale muzicale',
                'slug' => 'partituri-materiale-muzicale',
                'description' => 'Partituri, carti de muzica si alte materiale educationale muzicale',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($resourceCategories as $category) {
            DB::table('resource_categories')->updateOrInsert(
                ['slug' => $category['slug']],
                $category
            );
        }

        // [L2] Tip contributie "Donatie in natura"
        DB::table('contribution_types')->updateOrInsert(
            ['slug' => 'donatie-in-natura'],
            [
                'name' => 'Donatie in natura',
                'slug' => 'donatie-in-natura',
                'category' => 'non_financial',
                'description' => 'Donatie de bunuri materiale (instrumente, echipamente, etc.)',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('resource_categories')->whereIn('slug', [
            'instrumente-muzicale',
            'sali-de-repetitie',
            'partituri-materiale-muzicale',
        ])->delete();

        DB::table('contribution_types')->where('slug', 'donatie-in-natura')->delete();
    }
};