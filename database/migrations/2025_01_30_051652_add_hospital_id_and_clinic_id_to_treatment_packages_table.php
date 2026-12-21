<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * Used by TreatmentPackageController to filter packages by owner. No foreign
     * keys, because the TreatmentPackage model defines no relationship for either.
     */
    public function up(): void
    {
        $this->addColumnsIfMissing('treatment_packages', [
            'hospital_id' => fn (Blueprint $table) => $table->unsignedBigInteger('hospital_id')->nullable()->index(),
            'clinic_id'   => fn (Blueprint $table) => $table->unsignedBigInteger('clinic_id')->nullable()->index(),
        ]);
    }

    public function down(): void
    {
        $this->dropColumnsIfReconstructed('treatment_packages', ['hospital_id', 'clinic_id']);
    }
};
