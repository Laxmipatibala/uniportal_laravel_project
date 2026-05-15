<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users', 'unique_id')) {
                $table->string('unique_id')->unique()->after('id');
            }

            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user')->after('unique_id');
            }

            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('pending')->after('role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn(['unique_id', 'role', 'status']);
        });
    }
};