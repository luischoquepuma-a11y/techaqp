<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->index();
        });

        $featuredProductId = DB::table('products')
            ->whereNotNull('image')
            ->latest('created_at')
            ->value('id')
            ?? DB::table('products')->latest('created_at')->value('id');

        if ($featuredProductId) {
            DB::table('products')
                ->where('id', $featuredProductId)
                ->update(['is_featured' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['is_featured']);
            $table->dropColumn('is_featured');
        });
    }
};
