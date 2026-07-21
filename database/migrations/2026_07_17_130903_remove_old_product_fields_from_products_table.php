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
            if (Schema::hasColumn('products', 'email')) {
                $table->dropColumn('email');
            }

            if (Schema::hasColumn('products', 'subject')) {
                $table->dropColumn('subject');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'email')) {
                $table->string('email', 191)->nullable()->after('price');
            }

            if (!Schema::hasColumn('products', 'subject')) {
                $table->string('subject', 191)->nullable()->after('email');
            }
        });
    }
};
