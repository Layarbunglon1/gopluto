<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('basic_extendeds', function (Blueprint $table) {
            $table->boolean('planetwa_enabled')->default(false)->after('testimonial_img');
            $table->string('planetwa_base_url')->nullable()->after('planetwa_enabled');
            $table->string('planetwa_user_email')->nullable()->after('planetwa_base_url');
            $table->string('planetwa_user_password')->nullable()->after('planetwa_user_email');
            $table->text('planetwa_api_key')->nullable()->after('planetwa_user_password');
            $table->string('planetwa_sender_number', 30)->nullable()->after('planetwa_api_key');
            $table->string('planetwa_app_name')->nullable()->after('planetwa_sender_number');
            $table->unsignedInteger('planetwa_expiry_minutes')->default(5)->after('planetwa_app_name');
        });
    }

    public function down(): void
    {
        Schema::table('basic_extendeds', function (Blueprint $table) {
            $table->dropColumn([
                'planetwa_enabled',
                'planetwa_base_url',
                'planetwa_user_email',
                'planetwa_user_password',
                'planetwa_api_key',
                'planetwa_sender_number',
                'planetwa_app_name',
                'planetwa_expiry_minutes',
            ]);
        });
    }
};