<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusFieldsToVoyagesTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('voyages', function (Blueprint $table) {
            $table->string('status_doc')->default('published')->after('status');
            $table->boolean('status_div')->default(false)->after('status_doc');
            $table->string('status_voyage')->default('initial')->after('status_div');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('voyages', function (Blueprint $table) {
            $table->dropColumn(['status_doc', 'status_div', 'status_voyage']);
        });
    }
}
