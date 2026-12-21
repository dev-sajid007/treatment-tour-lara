<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    public function up(): void
    {
        $this->createIfMissing('states', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('country_id');
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade');
            $table->string('name');
            $table->text('details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('states');
    }
};
