<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * MedicineController requires both, but they are nullable here so that this can
     * also be added to a table that already has rows.
     */
    public function up(): void
    {
        $this->addColumnsIfMissing('medicines', [
            'trade_name' => fn (Blueprint $table) => $table->string('trade_name')->nullable(),
            'dosage'     => fn (Blueprint $table) => $table->string('dosage', 20)->nullable(),
        ]);
    }

    public function down(): void
    {
        $this->dropColumnsIfReconstructed('medicines', ['trade_name', 'dosage']);
    }
};
