<?php

use Illuminate\Database\Schema\Blueprint;

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * Every column is nullable because SettingsController inserts an empty row
     * first (firstOrCreate([])) and fills it afterwards.
     */
    public function up(): void
    {
        $this->createIfMissing('settings', function (Blueprint $table) {
            $table->id();
            $table->string('website_name')->nullable();
            $table->string('business_email')->nullable();
            $table->string('business_phone', 20)->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('attend_delay')->nullable();
            $table->string('currency')->nullable();
            $table->string('cut_persent')->nullable();
            $table->text('address')->nullable();
            $table->string('company_foundation_year')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        $this->dropIfReconstructed('settings');
    }
};
