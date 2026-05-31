<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_offline_gateways', function (Blueprint $table) {
            $table->string('bank_name', 150)->nullable()->after('instructions');
            $table->string('account_number', 100)->nullable()->after('bank_name');
            $table->string('account_name', 150)->nullable()->after('account_number');
            $table->string('qris_image', 255)->nullable()->after('account_name');
        });

        Schema::table('offline_gateways', function (Blueprint $table) {
            $table->string('bank_name', 150)->nullable()->after('instructions');
            $table->string('account_number', 100)->nullable()->after('bank_name');
            $table->string('account_name', 150)->nullable()->after('account_number');
            $table->string('qris_image', 255)->nullable()->after('account_name');
        });
    }

    public function down(): void
    {
        Schema::table('user_offline_gateways', function (Blueprint $table) {
            $table->dropColumn(['bank_name', 'account_number', 'account_name', 'qris_image']);
        });

        Schema::table('offline_gateways', function (Blueprint $table) {
            $table->dropColumn(['bank_name', 'account_number', 'account_name', 'qris_image']);
        });
    }
};