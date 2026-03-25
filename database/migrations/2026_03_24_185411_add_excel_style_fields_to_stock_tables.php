<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_ins', function (Blueprint $table) {
            $table->string('received_by')->nullable()->after('source');
        });

        Schema::table('stock_outs', function (Blueprint $table) {
            $table->string('received_by')->nullable()->after('date');
        });

        Schema::table('stock_in_items', function (Blueprint $table) {
            $table->integer('item_number')->nullable()->after('item_id');
            $table->string('item_description')->nullable()->after('item_number');
            $table->string('unit_of_measure')->nullable()->after('item_description');
            $table->decimal('quantity_of_measure', 10, 2)->nullable()->after('unit_of_measure');
            $table->decimal('quantity_ordered', 10, 2)->nullable()->after('quantity_of_measure');
            $table->decimal('total', 12, 2)->nullable()->after('quantity_ordered');
            $table->text('notes')->nullable()->after('total');
        });

        Schema::table('stock_out_items', function (Blueprint $table) {
            $table->integer('item_number')->nullable()->after('item_id');
            $table->string('item_description')->nullable()->after('item_number');
            $table->string('unit_of_measure')->nullable()->after('item_description');
            $table->decimal('quantity_of_measure', 10, 2)->nullable()->after('unit_of_measure');
            $table->decimal('quantity_ordered', 10, 2)->nullable()->after('quantity_of_measure');
            $table->decimal('total', 12, 2)->nullable()->after('quantity_ordered');
            $table->text('notes')->nullable()->after('total');
        });
    }

    public function down(): void
    {
        Schema::table('stock_ins', function (Blueprint $table) {
            $table->dropColumn('received_by');
        });

        Schema::table('stock_outs', function (Blueprint $table) {
            $table->dropColumn('received_by');
        });

        Schema::table('stock_in_items', function (Blueprint $table) {
            $table->dropColumn([
                'item_number',
                'item_description',
                'unit_of_measure',
                'quantity_of_measure',
                'quantity_ordered',
                'total',
                'notes',
            ]);
        });

        Schema::table('stock_out_items', function (Blueprint $table) {
            $table->dropColumn([
                'item_number',
                'item_description',
                'unit_of_measure',
                'quantity_of_measure',
                'quantity_ordered',
                'total',
                'notes',
            ]);
        });
    }
};