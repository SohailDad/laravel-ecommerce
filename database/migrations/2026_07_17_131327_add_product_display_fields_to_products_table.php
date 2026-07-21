<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'category')) {
                $table->string('category', 191)->nullable()->after('name');
            }

            if (!Schema::hasColumn('products', 'old_price')) {
                $table->decimal('old_price', 10, 2)->nullable()->after('price');
            }

            if (!Schema::hasColumn('products', 'rating')) {
                $table->integer('rating')->nullable()->after('old_price');
            }

            if (!Schema::hasColumn('products', 'badge')) {
                $table->string('badge', 191)->nullable()->after('rating');
            }

            if (!Schema::hasColumn('products', 'hover_image_url')) {
                $table->string('hover_image_url', 255)->nullable()->after('image_url');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'category')) {
                $table->dropColumn('category');
            }

            if (Schema::hasColumn('products', 'old_price')) {
                $table->dropColumn('old_price');
            }

            if (Schema::hasColumn('products', 'rating')) {
                $table->dropColumn('rating');
            }

            if (Schema::hasColumn('products', 'badge')) {
                $table->dropColumn('badge');
            }

            if (Schema::hasColumn('products', 'hover_image_url')) {
                $table->dropColumn('hover_image_url');
            }
        });
    }
};
