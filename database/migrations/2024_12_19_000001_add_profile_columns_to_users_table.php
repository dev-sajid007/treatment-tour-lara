<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * clinic_id has no foreign key: clinics.user_id points back at users, so
     * constraining both would be circular, and users.hospital_id has none either.
     */
    public function up(): void
    {
        $this->addColumnsIfMissing('users', [
            'clinic_id'       => fn (Blueprint $table) => $table->unsignedBigInteger('clinic_id')->nullable(),
            'serial'          => fn (Blueprint $table) => $table->string('serial')->nullable(),
            'user_type'       => fn (Blueprint $table) => $table->string('user_type')->nullable(),
            'phone'           => fn (Blueprint $table) => $table->string('phone', 15)->nullable(),
            'date_of_birth'   => fn (Blueprint $table) => $table->date('date_of_birth')->nullable(),
            'profile_image'   => fn (Blueprint $table) => $table->string('profile_image')->nullable(),
            'profile_picture' => fn (Blueprint $table) => $table->string('profile_picture')->nullable(),
        ]);
    }

    public function down(): void
    {
        $this->dropColumnsIfReconstructed('users', ['clinic_id', 'serial', 'user_type', 'phone', 'date_of_birth', 'profile_image', 'profile_picture']);
    }
};
