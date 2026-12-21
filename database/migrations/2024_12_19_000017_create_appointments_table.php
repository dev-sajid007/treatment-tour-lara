<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * doctor_id deliberately has no foreign key. APIAppointmentController stores a
     * doctors.id in it, but PayPalService stores a users.id, so a constraint would
     * make bookings fail after the payment was taken.
     *
     * clinic_id, name and email are nullable because PayPalService does not set them.
     */
    public function up(): void
    {
        $this->createIfMissing('appointments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('clinic_id')->nullable();
            $table->foreign('clinic_id')->references('id')->on('clinics')->onDelete('cascade');
            $table->unsignedBigInteger('doctor_id')->index();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('address')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('appointments');
    }
};
