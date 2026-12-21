<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    public function up(): void
    {
        $this->createIfMissing('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('details')->nullable();
            $table->string('image')->nullable();
            $table->enum('type', ['medical', 'cosmetic'])->default('medical');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('categories');
    }
};
