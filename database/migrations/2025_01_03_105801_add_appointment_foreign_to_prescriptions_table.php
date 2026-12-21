<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * create_prescriptions_table runs before create_patient_appointments_table, so
     * this foreign key has to be added afterwards. A database that already has one
     * keeps it. The name differs from Laravel's default so that down() can never
     * drop a foreign key that was there before.
     */
    private const FOREIGN_KEY = 'prescriptions_appointment_id_reconstructed_foreign';

    public function up(): void
    {
        if ($this->hasForeignKeyOn('prescriptions', 'appointment_id')) {
            return;
        }

        Schema::table('prescriptions', function (Blueprint $table) {
            $table->foreign('appointment_id', self::FOREIGN_KEY)
                ->references('id')->on('patient_appointments')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        if ($this->hasForeignKeyNamed('prescriptions', self::FOREIGN_KEY)) {
            Schema::table('prescriptions', function (Blueprint $table) {
                $table->dropForeign(self::FOREIGN_KEY);
            });
        }
    }
};
