<?php

require_once __DIR__.'/support/ReconstructedMigration.php';

return new class extends ReconstructedMigration
{
    /**
     * The live site's home page texts for these fields are longer than 255
     * characters (up to 309), so the live database must already store them in
     * wider columns. A database where they are still VARCHAR(255) is changed to
     * TEXT; one where they are already wider is left alone.
     */
    private const COLUMNS = ['top_description', 'about_description', 'why_choose_des'];

    public function up(): void
    {
        $this->widenToTextIfVarchar('home_settings', self::COLUMNS);
    }

    public function down(): void
    {
        $this->narrowWidenedColumns('home_settings', self::COLUMNS, 255);
    }
};
