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
            $table->decimal('weight', 5, 2)->default(0)->after('amount');
            $table->decimal('cumulative_accomplished_qty', 10, 2)->default(0)->after('weight');
            $table->decimal('cumulative_actual_amount', 15, 2)->default(0)->after('cumulative_accomplished_qty');
            $table->date('last_update_date')->nullable()->after('cumulative_actual_amount');
            $table->string('approved_by')->nullable()->after('last_update_date');
        });

        Schema::create('task_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Who made the update
            $table->decimal('accomplished_qty', 10, 2)->default(0);
            $table->decimal('actual_amount', 15, 2)->default(0);
            $table->decimal('progress_added_percent', 5, 2)->default(0);
            $table->string('proof_image_path')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_updates');

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn([
                'weight',
                'cumulative_accomplished_qty',
                'cumulative_actual_amount',
                'last_update_date',
                'approved_by'
            ]);
        });
    }
};
