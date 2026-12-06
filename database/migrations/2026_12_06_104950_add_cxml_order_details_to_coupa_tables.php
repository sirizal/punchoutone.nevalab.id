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
        Schema::table('coupa_orders', function (Blueprint $table) {
            $table->foreignId('punchout_connection_id')
                ->nullable()
                ->after('id')
                ->constrained()
                ->nullOnDelete();
            $table->unsignedSmallInteger('payment_terms_days')->nullable();
            $table->decimal('shipping_amount', 15, 2)->nullable();
            $table->string('end_user_name')->nullable();
            $table->string('end_user_email')->nullable();
            $table->json('header_extrinsics')->nullable();
            $table->string('customer_reference')->nullable();

            $table->unique(['punchout_connection_id', 'order_id']);
        });

        Schema::table('coupa_order_lines', function (Blueprint $table) {
            $table->date('requested_delivery_date')->nullable();
            $table->string('line_type', 30)->nullable();
            $table->string('external_reference')->nullable();
            $table->json('distribution')->nullable();
            $table->decimal('charge_amount', 15, 2)->nullable();
            $table->string('manufacturer_part_id')->nullable();
            $table->string('manufacturer_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coupa_order_lines', function (Blueprint $table) {
            $table->dropColumn([
                'requested_delivery_date',
                'line_type',
                'external_reference',
                'distribution',
                'charge_amount',
                'manufacturer_part_id',
                'manufacturer_name',
            ]);
        });

        Schema::table('coupa_orders', function (Blueprint $table) {
            $table->dropUnique(['punchout_connection_id', 'order_id']);
            $table->dropConstrainedForeignId('punchout_connection_id');
            $table->dropColumn([
                'payment_terms_days',
                'shipping_amount',
                'end_user_name',
                'end_user_email',
                'header_extrinsics',
                'customer_reference',
            ]);
        });
    }
};
