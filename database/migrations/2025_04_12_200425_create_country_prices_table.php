<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('country_prices', function (Blueprint $table) {
            $table->id();
            $table->string('country');
            $table->enum('currency', ['UAH', 'USD', 'EUR']);
            $table->float('print_cost');
            $table->float('stretch_cost');
            $table->float('markup');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('country_prices');
    }
};