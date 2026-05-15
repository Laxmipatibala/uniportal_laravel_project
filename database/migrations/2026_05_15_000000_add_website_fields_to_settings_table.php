<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'site_name')) {
                $table->string('site_name')->nullable()->after('maintenance_mode');
            }
            if (!Schema::hasColumn('settings', 'contact_email')) {
                $table->string('contact_email')->nullable()->after('site_name');
            }
            if (!Schema::hasColumn('settings', 'university_name')) {
                $table->string('university_name')->nullable()->after('contact_email');
            }
            if (!Schema::hasColumn('settings', 'time_zone')) {
                $table->string('time_zone')->nullable()->after('university_name');
            }
            if (!Schema::hasColumn('settings', 'site_description')) {
                $table->longText('site_description')->nullable()->after('time_zone');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['site_name', 'contact_email', 'university_name', 'time_zone', 'site_description']);
        });
    }
};
