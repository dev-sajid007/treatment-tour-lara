<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Admin switch for the email verification step after login.
     * Off by default: users go straight to their dashboard after a password login.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('settings', 'email_verification_enabled')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->boolean('email_verification_enabled')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('settings', 'email_verification_enabled')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('email_verification_enabled');
            });
        }
    }
};
