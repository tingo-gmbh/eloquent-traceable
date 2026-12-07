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
        if (Schema::hasIndex('traces', ['traceable_type', 'traceable_id'])) {
            return;
        }

        Schema::table('traces', function (Blueprint $table) {
            $table->index(['traceable_type', 'traceable_id']);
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
            $table->dropIndex(['traceable_type', 'traceable_id']);
        });
    }
};
