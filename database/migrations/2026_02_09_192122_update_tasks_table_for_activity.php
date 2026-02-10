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
        Schema::table('tasks', function (Blueprint $table) {
            $table->string('item_no')->nullable();
            $table->decimal('qty', 15, 2)->nullable();
            $table->string('unit')->nullable();
            $table->decimal('amount', 15, 2)->nullable();
            $table->date('assigned_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['item_no', 'qty', 'unit', 'amount', 'assigned_date']);
        });
    }
};
