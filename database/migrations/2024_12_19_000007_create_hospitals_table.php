<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * Partner sign-up saves only a name and a status, so the rest is nullable.
     * city_id points at states (Hospital::state_city). established and no_of_beds
     * are strings because HospitalController::store saves '' in them. The capitals in
     * Speciality, Infrastructure and Facility match how the code reads them.
     */
    public function up(): void
    {
        $this->createIfMissing('hospitals', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('set null');
            $table->unsignedBigInteger('city_id')->nullable();
            $table->foreign('city_id')->references('id')->on('states')->onDelete('set null');
            $table->string('image')->nullable();
            $table->string('established')->nullable();
            $table->string('no_of_beds')->nullable();
            $table->string('speciality_type')->nullable();
            $table->mediumText('Speciality')->nullable();
            $table->mediumText('Infrastructure')->nullable();
            $table->mediumText('Facility')->nullable();
            $table->string('phone_number', 17)->nullable();
            $table->string('website')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->nullable(); // Pending, Approved, Cancel
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('hospitals');
    }
};
