<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    public function up(): void
    {
        $added = $this->addColumnsIfMissing('doctor_profiles', [
            'category_id' => fn (Blueprint $table) => $table->unsignedBigInteger('category_id')->nullable(),
        ]);

        if ($added !== []) {
            Schema::table('doctor_profiles', function (Blueprint $table) {
                $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        $this->dropColumnsIfReconstructed('doctor_profiles', ['category_id'], ['category_id']);
    }
};
