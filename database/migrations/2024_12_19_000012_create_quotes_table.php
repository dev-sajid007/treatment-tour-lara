<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    public function up(): void
    {
        $this->createIfMissing('quotes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('clinic_id');
            $table->foreign('clinic_id')->references('id')->on('clinics')->onDelete('cascade');
            $table->string('name');
            $table->string('procedure');
            $table->decimal('price', 10, 2);
            $table->string('duration');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('quotes');
    }
};
