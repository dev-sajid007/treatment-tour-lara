<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * REVIEW: no active code reads or writes this table. The columns come from
     * Patient::$fillable and their types are assumptions.
     */
    public function up(): void
    {
        $this->createIfMissing('patients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->integer('age')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('occupation')->nullable();
            $table->string('primary_contact')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_relationship')->nullable();
            $table->string('emergency_contact_number')->nullable();
            $table->text('medical_conditions')->nullable();
            $table->text('surgeries')->nullable();
            $table->text('medications')->nullable();
            $table->text('allergies')->nullable();
            $table->text('current_health_issues')->nullable();
            $table->string('duration_of_issue')->nullable();
            $table->text('pain_description')->nullable();
            $table->text('additional_symptoms')->nullable();
            $table->string('report')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('patients');
    }
};
