<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('product_orders', 'payout_mode')) {
                $table->string('payout_mode', 50)->nullable()->after('gateway_type');
            }

            if (!Schema::hasColumn('product_orders', 'payout_status')) {
                $table->string('payout_status', 50)->nullable()->after('payout_mode');
            }

            if (!Schema::hasColumn('product_orders', 'payout_hold_until')) {
                $table->timestamp('payout_hold_until')->nullable()->after('payout_status');
            }

            if (!Schema::hasColumn('product_orders', 'payout_paid_at')) {
                $table->timestamp('payout_paid_at')->nullable()->after('payout_hold_until');
            }

            if (!Schema::hasColumn('product_orders', 'payout_request_id')) {
                $table->unsignedBigInteger('payout_request_id')->nullable()->after('payout_paid_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_orders', function (Blueprint $table) {
            $columns = [
                'payout_mode',
                'payout_status',
                'payout_hold_until',
                'payout_paid_at',
                'payout_request_id',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('product_orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};