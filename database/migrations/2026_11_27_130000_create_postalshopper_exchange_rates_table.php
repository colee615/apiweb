<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postalshopper_exchange_rates', function (Blueprint $table): void {
            $table->id();
            $table->decimal('buy_rate', 12, 6);
            $table->decimal('sell_rate', 12, 6);
            $table->string('source_url', 2048);
            $table->timestamp('fetched_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postalshopper_exchange_rates');
    }
};
