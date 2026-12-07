<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Creates the traces table on a fresh install, or brings a table created by
 * an older version of the package (2023_01_09_080439_create_traces_table)
 * up to date.
 */
return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (! Schema::hasTable('traces')) {
            Schema::create('traces', function (Blueprint $table) {
                $table->id();
                $table->timestamps();

                $table->unsignedBigInteger('traceable_id');
                $table->string('traceable_type');

                $table->string('title', 100);
                $table->string('description', 255);
                $table->string('creator_email', 100);
                $table->string('creator_name', 100);
                $table->json('data')->nullable();

                $table->index(['traceable_type', 'traceable_id']);
            });

            return;
        }

        if (! Schema::hasColumn('traces', 'data')) {
            Schema::table('traces', function (Blueprint $table) {
                $table->json('data')->nullable()->after('creator_name');
            });
        }

        if (! Schema::hasIndex('traces', ['traceable_type', 'traceable_id'])) {
            Schema::table('traces', function (Blueprint $table) {
                $table->index(['traceable_type', 'traceable_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * The table is only dropped if this migration created it. On an upgraded
     * install the table holds existing traces and is left in place.
     *
     * @return void
     */
    public function down(): void
    {
        if ($this->upgradedOlderInstall()) {
            return;
        }

        Schema::dropIfExists('traces');
    }

    /**
     * @return bool
     */
    private function upgradedOlderInstall(): bool
    {
        $repository = app('migrator')->getRepository();

        return $repository->repositoryExists()
            && in_array('2023_01_09_080439_create_traces_table', $repository->getRan(), true);
    }
};
