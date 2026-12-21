<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    public function up(): void
    {
        $this->createIfMissing('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone_number', 20)->nullable();
            $table->string('present_address')->nullable();
            $table->string('services')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('contacts');
    }
};
