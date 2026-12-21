<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * Written by APIs\ZoomController. No foreign keys, because the values are stored
     * straight from the request, unvalidated, after the Zoom meeting was created.
     */
    public function up(): void
    {
        $this->addColumnsIfMissing('meetings', [
            'patient_id'     => fn (Blueprint $table) => $table->unsignedBigInteger('patient_id')->nullable()->index(),
            'appointment_id' => fn (Blueprint $table) => $table->unsignedBigInteger('appointment_id')->nullable()->index(),
            'password'       => fn (Blueprint $table) => $table->string('password')->nullable(),
        ]);
    }

    public function down(): void
    {
        $this->dropColumnsIfReconstructed('meetings', ['patient_id', 'appointment_id', 'password']);
    }
};
