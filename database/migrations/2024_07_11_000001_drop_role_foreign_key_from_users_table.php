<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        // This migration should run after the migration that adds the role_id column
        // To avoid errors, check if the role_id column exists before dropping foreign key
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role_id')) {
            $foreignKeys = DB::select(DB::raw('SHOW INDEX FROM users WHERE Key_name = "users_role_id_foreign"'));
            if (count($foreignKeys) > 0) {
                Schema::table('users', function (Blueprint $table) {
                    $table->dropForeign(['role_id']);
                });
            }
        }
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
        });
    }
};
