<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 20)->unique();
            $table->uuid('form_token')->unique();

            $table->string('name', 100);
            $table->string('phone', 12);
            $table->string('whatsapp', 12)->nullable();
            $table->string('email')->nullable();
            $table->string('city', 80);
            $table->string('area', 150);
            $table->string('address');
            $table->string('landmark', 150)->nullable();
            $table->text('notes')->nullable();

            // Whole rupees, as they were when the order was placed.
            $table->unsignedTinyInteger('quantity');
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('delivery_charge');
            $table->unsignedInteger('total');

            $table->string('status', 20)->index();
            $table->string('cancel_reason', 20)->nullable();
            $table->foreignId('duplicate_of_id')->nullable()->constrained('orders')->nullOnDelete();

            $table->string('courier_name', 100)->nullable();
            $table->string('tracking_number', 100)->nullable();
            $table->timestamp('printed_at')->nullable();
            $table->timestamp('purchase_tracked_at')->nullable();
            $table->timestamps();

            $table->index(['phone', 'created_at']);
            $table->index('created_at');
        });

        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('from_status', 20)->nullable();
            $table->string('to_status', 20);
            $table->string('cancel_reason', 20)->nullable();
            $table->timestamp('created_at');
        });

        Schema::create('order_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->string('value')->nullable();
            $table->timestamps();
        });

        Schema::create('sequences', function (Blueprint $table) {
            $table->string('name', 50)->primary();
            $table->unsignedBigInteger('value');
        });

        // The first order becomes BK-10001.
        DB::table('sequences')->insert(['name' => 'orders', 'value' => 10000]);
    }

    public function down(): void
    {
        Schema::dropIfExists('sequences');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('order_notes');
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('orders');
    }
};
