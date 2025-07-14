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
        Schema::table('clients', function (Blueprint $table) {
            $table->enum('type', ['individual', 'company'])->default('individual')->after('phone');
            $table->string('company')->nullable()->after('type');
            $table->string('city')->nullable()->after('address');
            $table->string('postal_code')->nullable()->after('city');
            $table->string('country')->nullable()->after('postal_code');
            $table->string('tax_number')->nullable()->after('country');
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active')->after('tax_number');
            $table->decimal('credit_limit', 10, 2)->nullable()->after('status');
            $table->integer('payment_terms')->nullable()->after('credit_limit');
            $table->enum('preferred_contact', ['email', 'phone', 'sms'])->nullable()->after('payment_terms');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'type',
                'company',
                'city',
                'postal_code',
                'country',
                'tax_number',
                'status',
                'credit_limit',
                'payment_terms',
                'preferred_contact'
            ]);
        });
    }
};
