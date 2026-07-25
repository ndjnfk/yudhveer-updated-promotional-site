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
        Schema::table('keywords', function (Blueprint $table) {
            // Keywords are now text points shown as a list — not images.
            $table->string('text')->nullable()->after('id');
        });

        if (Schema::hasColumn('keywords', 'image')) {
            Schema::table('keywords', function (Blueprint $table) {
                $table->dropColumn('image');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('keywords', function (Blueprint $table) {
            $table->string('image')->nullable();
            $table->dropColumn('text');
        });
    }
};
