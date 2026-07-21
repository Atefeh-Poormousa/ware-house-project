<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->integer('parent_id')->nullable();
            $table->timestamps();
        });


        $parentId = DB::table('categories')->insert([
            'name' => 'Furniture',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $furnitureCategories = [
            'LivingRoom',
            'Bedroom',
            'DiningRoom',
            'Kitchen',
        ];

        foreach ($furnitureCategories as $category) {
            DB::table('categories')->insert([
                'name' => $category,
                'parent_id' => $parentId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
