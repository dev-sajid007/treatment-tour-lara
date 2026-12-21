<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * Pivot table, laid out like the existing clinic_speciality table.
     */
    public function up(): void
    {
        $this->createIfMissing('clinic_category', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('clinic_id');
            $table->foreign('clinic_id')->references('id')->on('clinics')->onDelete('cascade');
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('clinic_category');
    }
};
