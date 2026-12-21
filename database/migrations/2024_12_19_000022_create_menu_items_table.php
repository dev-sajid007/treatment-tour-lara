<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * The application never deletes menus or menu items, so there is no evidence
     * for a delete rule and both foreign keys keep the database default (restrict).
     */
    public function up(): void
    {
        $this->createIfMissing('menu_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('menu_id');
            $table->foreign('menu_id')->references('id')->on('menus');
            $table->unsignedBigInteger('parent')->nullable();
            $table->foreign('parent')->references('id')->on('menu_items');
            $table->string('name');
            $table->string('slug');
            $table->string('type')->nullable();
            $table->string('url')->nullable();
            $table->string('icon')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->integer('levels')->nullable();
            $table->integer('sort')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('menu_items');
    }
};
