<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * clinic_id, name, email and image are nullable because they are missing from
     * Doctor::$fillable, so Doctor::create() silently leaves them out.
     *
     * REVIEW: from specialization to consultation_type, the only evidence is
     * Doctor::$fillable. Those column types are assumptions.
     */
    public function up(): void
    {
        $this->createIfMissing('doctors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('clinic_id')->nullable();
            $table->foreign('clinic_id')->references('id')->on('clinics')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('image')->nullable();
            $table->string('specialization')->nullable();
            $table->string('medical_license_number')->nullable();
            $table->text('certifications')->nullable();
            $table->string('clinic_name')->nullable();
            $table->decimal('consultation_fee', 10, 2)->nullable();
            $table->text('available_countries')->nullable();
            $table->text('treatment_provided')->nullable();
            $table->text('conditions_treated')->nullable();
            $table->text('procedures_performed')->nullable();
            $table->text('available_days')->nullable();
            $table->text('available_time_slots')->nullable();
            $table->text('clinic_address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('consultation_type')->nullable();
            $table->integer('experience_years')->nullable();
            $table->text('spoken_languages')->nullable();
            $table->text('associations')->nullable();
            $table->text('education')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('doctors');
    }
};
