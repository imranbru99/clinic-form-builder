<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0316_supply', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code');
            $table->unsignedInteger('lead_days')->default(0);
            $table->date('next_delivery')->nullable();
            $table->unsignedInteger('min_order')->default(0);
            $table->date('contract_until')->nullable();
            $table->boolean('quality_ok')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0316_supply');
    }
};
