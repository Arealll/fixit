<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('service_orders')) {
            Schema::create('service_orders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('device_type');
                $table->string('brand_model');
                $table->text('complaint');
                $table->text('diagnosis')->nullable();
                $table->enum('status', ['menunggu', 'diagnosa', 'dikerjakan', 'selesai', 'diambil'])->default('menunggu');
                $table->decimal('estimated_cost', 10, 2)->nullable();
                $table->decimal('final_cost', 10, 2)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
