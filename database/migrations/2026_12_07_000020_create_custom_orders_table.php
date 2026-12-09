<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('event_type', 100);
            $table->string('product_type', 100);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('budget', 12, 2)->nullable();
            $table->date('event_date')->nullable()->index();
            $table->text('theme')->nullable();
            $table->text('description')->nullable();
            $table->decimal('offer_price', 12, 2)->nullable();
            $table->text('offer_note')->nullable();
            $table->string('status', 40)->default('menunggu_penawaran');
            $table->timestamp('offered_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_orders');
    }
};
