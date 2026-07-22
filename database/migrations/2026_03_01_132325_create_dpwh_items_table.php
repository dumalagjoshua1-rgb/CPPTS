<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dpwh_items', function (Blueprint $table) {
            $table->id();
            $table->string('volume')->nullable()->index();
            $table->string('division')->nullable()->index();
            $table->string('part')->nullable()->index();
            $table->string('sub_part')->nullable()->index();
            $table->string('item_no')->nullable()->index();
            $table->string('item_title')->nullable();
            $table->string('pay_item_no')->nullable()->index();
            $table->text('description')->nullable();
            $table->string('unit')->nullable();
            $table->text('remarks')->nullable();
            $table->json('raw_data')->nullable(); // Store the original row data for safety
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dpwh_items');
    }
};
