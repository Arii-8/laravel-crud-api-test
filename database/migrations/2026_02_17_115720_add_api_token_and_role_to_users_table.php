<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // run migration
    public function up(): void
    {
        // menambah kolom api_token dan menambah kolom role dengan membuat migration baru
        Schema::table('users', function (Blueprint $table) {
            // menambah kolom api_token
            $table->string('api_token', 80)->nullable()->unique()->after('password');

            // menambah kolom role
            $table->string('role')->default('user')->after('api_token');
        });
    }

    // rollback migration
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // rollback kolom api_token & kolom role
            $table->dropColumn(['api_token', 'role']);
        });
    }
};
