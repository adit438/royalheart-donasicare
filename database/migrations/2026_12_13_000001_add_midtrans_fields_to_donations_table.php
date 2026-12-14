<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('midtrans_order_id')->nullable()->after('donation_code')->index();
            $table->string('midtrans_snap_token')->nullable()->after('payment_proof');
            $table->string('midtrans_transaction_id')->nullable()->after('midtrans_snap_token');
            $table->string('midtrans_transaction_status')->default('pending')->after('midtrans_transaction_id');
            $table->string('midtrans_payment_type')->nullable()->after('midtrans_transaction_status');
            $table->string('payment_channel')->nullable()->after('midtrans_payment_type');
            $table->string('va_number')->nullable()->after('payment_channel');
            $table->string('receipt_number')->nullable()->unique()->after('va_number');
            $table->timestamp('paid_at')->nullable()->after('receipt_number');
            $table->timestamp('receipt_sent_at')->nullable()->after('paid_at');
            $table->json('midtrans_payload')->nullable()->after('receipt_sent_at');
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropUnique(['receipt_number']);
            $table->dropIndex(['midtrans_order_id']);
            $table->dropColumn([
                'midtrans_order_id',
                'midtrans_snap_token',
                'midtrans_transaction_id',
                'midtrans_transaction_status',
                'midtrans_payment_type',
                'payment_channel',
                'va_number',
                'receipt_number',
                'paid_at',
                'receipt_sent_at',
                'midtrans_payload',
            ]);
        });
    }
};
