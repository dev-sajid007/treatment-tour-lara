<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    public function up(): void
    {
        $this->createIfMissing('reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('clinic_id');
            $table->foreign('clinic_id')->references('id')->on('clinics')->onDelete('cascade');
            $table->string('name');
            $table->date('date');
            $table->text('review');
            $table->unsignedTinyInteger('rating'); // 1 to 5
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('reviews');
    }
};
