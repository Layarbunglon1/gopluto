<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_basic_extras', function (Blueprint $table) {
            $table->string('pos_tax_type', 20)->default('fixed')->after('push_notification_icon');
            $table->decimal('pos_tax_value', 11, 2)->default(0)->after('pos_tax_type');
            $table->string('pos_invoice_prefix', 50)->default('POS')->after('pos_tax_value');
            $table->text('pos_invoice_footer')->nullable()->after('pos_invoice_prefix');
        });
    }

    public function down(): void
    {
        Schema::table('user_basic_extras', function (Blueprint $table) {
            $table->dropColumn([
                'pos_tax_type',
                'pos_tax_value',
                'pos_invoice_prefix',
                'pos_invoice_footer',
            ]);
        });
    }
};