<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('basic_extendeds', function (Blueprint $table) {
            $table->string('planetwa_test_number', 30)->nullable()->after('planetwa_expiry_minutes');
            $table->boolean('planetwa_notify_order')->default(true)->after('planetwa_test_number');
            $table->boolean('planetwa_notify_register')->default(false)->after('planetwa_notify_order');
            $table->boolean('planetwa_notify_password_reset')->default(false)->after('planetwa_notify_register');
        });
    }

    public function down(): void
    {
        Schema::table('basic_extendeds', function (Blueprint $table) {
            $table->dropColumn([
                'planetwa_test_number',
                'planetwa_notify_order',
                'planetwa_notify_register',
                'planetwa_notify_password_reset',
            ]);
        });
    }
};