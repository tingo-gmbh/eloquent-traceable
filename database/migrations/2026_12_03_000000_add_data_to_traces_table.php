<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (Schema::hasColumn('traces', 'data')) {
            return;
        }

        Schema::table('traces', function (Blueprint $table) {
            $table->json('data')->nullable()->after('creator_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('traces', function (Blueprint $table) {
            $table->dropColumn('data');
        });
    }
};
