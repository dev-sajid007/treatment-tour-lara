<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    public function up(): void
    {
        $this->createIfMissing('notes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->unsignedBigInteger('author_id')->index(); // users.id; the Note model defines no relationship
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('notes');
    }
};
