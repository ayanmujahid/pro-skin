<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shared_cart_items', function (Blueprint $table) {
            $table->string('status')->default('active')->after('quantity');
            $table->boolean('is_paid')->default(false)->after('status');
            $table->foreignId('order_id')->nullable()->after('is_paid')->constrained('orders')->nullOnDelete();
            $table->string('payment_intent_id')->nullable()->after('order_id');
            $table->timestamp('paid_at')->nullable()->after('payment_intent_id');
        });

        DB::table('shared_cart_items')
            ->join('shared_carts', 'shared_carts.id', '=', 'shared_cart_items.shared_cart_id')
            ->where('shared_carts.is_paid', true)
            ->update([
                'shared_cart_items.status' => 'paid',
                'shared_cart_items.is_paid' => true,
                'shared_cart_items.paid_at' => DB::raw('shared_carts.paid_at'),
            ]);
    }

    public function down(): void
    {
        Schema::table('shared_cart_items', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropColumn([
                'status',
                'is_paid',
                'order_id',
                'payment_intent_id',
                'paid_at',
            ]);
        });
    }
};
