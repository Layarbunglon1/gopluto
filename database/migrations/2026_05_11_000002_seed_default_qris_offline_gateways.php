<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        if (!DB::table('offline_gateways')->whereRaw('LOWER(name) = ?', ['qris'])->exists()) {
            $serialNumber = (int) DB::table('offline_gateways')->max('serial_number');

            DB::table('offline_gateways')->insert([
                'name' => 'QRIS',
                'short_description' => 'Pembayaran manual melalui scan QRIS.',
                'instructions' => 'Silakan scan QRIS yang tersedia lalu unggah bukti pembayaran.',
                'status' => 1,
                'serial_number' => $serialNumber + 1,
                'is_receipt' => 1,
                'receipt' => null,
                'bank_name' => null,
                'account_number' => null,
                'account_name' => null,
                'qris_image' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $userIds = DB::table('user_offline_gateways')
            ->select('user_id')
            ->distinct()
            ->pluck('user_id');

        foreach ($userIds as $userId) {
            $hasQris = DB::table('user_offline_gateways')
                ->where('user_id', $userId)
                ->whereRaw('LOWER(name) = ?', ['qris'])
                ->exists();

            if ($hasQris) {
                continue;
            }

            $serialNumber = (int) DB::table('user_offline_gateways')
                ->where('user_id', $userId)
                ->max('serial_number');

            DB::table('user_offline_gateways')->insert([
                'user_id' => $userId,
                'name' => 'QRIS',
                'short_description' => 'Pembayaran manual melalui scan QRIS.',
                'instructions' => 'Silakan scan QRIS yang tersedia lalu unggah bukti pembayaran.',
                'status' => 1,
                'serial_number' => $serialNumber + 1,
                'is_receipt' => 1,
                'receipt' => null,
                'bank_name' => null,
                'account_number' => null,
                'account_name' => null,
                'qris_image' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('offline_gateways')
            ->where('name', 'QRIS')
            ->where('short_description', 'Pembayaran manual melalui scan QRIS.')
            ->delete();

        DB::table('user_offline_gateways')
            ->where('name', 'QRIS')
            ->where('short_description', 'Pembayaran manual melalui scan QRIS.')
            ->delete();
    }
};