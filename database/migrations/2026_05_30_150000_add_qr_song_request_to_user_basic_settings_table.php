<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_basic_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('user_basic_settings', 'qr_song_request')) {
                $table->tinyInteger('qr_song_request')->default(1)->after('qr_call_waiter');
            }
        });
    }

    public function down(): void
    {
        Schema::table('user_basic_settings', function (Blueprint $table) {
            if (Schema::hasColumn('user_basic_settings', 'qr_song_request')) {
                $table->dropColumn('qr_song_request');
            }
        });
    }
};