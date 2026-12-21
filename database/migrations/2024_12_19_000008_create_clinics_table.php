<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * Partner sign-up saves only a name and a status, so the rest is nullable.
     * user_id has no foreign key: users.clinic_id points back at clinics.
     */
    public function up(): void
    {
        $this->createIfMissing('clinics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('name');
            $table->string('email')->nullable();
            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->string('main_image')->nullable();
            $table->longText('gallery_images')->nullable(); // JSON
            $table->text('map_embed_code')->nullable();
            $table->unsignedBigInteger('country_id')->nullable();
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('set null');
            $table->unsignedBigInteger('state_id')->nullable();
            $table->foreign('state_id')->references('id')->on('states')->onDelete('set null');
            $table->string('status')->nullable(); // Pending
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('clinics');
    }
};
