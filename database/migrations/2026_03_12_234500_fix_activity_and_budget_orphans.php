<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Cleanup existing orphaned data first
        // Delete tasks that lost their phase (orphans from deleted phases)
        DB::table('tasks')->whereNull('phase_id')->delete();

        // Delete budget transactions that were auto-created for tasks that are now gone
        // These are identified by having NULL task_id and being in the 'Activity Execution' category
        DB::table('budget_transactions')
            ->whereNull('task_id')
            ->where('category', 'Activity Execution')
            ->delete();

        // 2. Enforce cascading delete for phase_id on tasks table
        Schema::table('tasks', function (Blueprint $table) {
            // Drop old foreign key
            $table->dropForeign(['phase_id']);

            // Re-add with cascade
            $table->unsignedBigInteger('phase_id')->nullable()->change();
            $table->foreign('phase_id')->references('id')->on('phases')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['phase_id']);
            $table->foreign('phase_id')->references('id')->on('phases')->onDelete('set null');
        });
    }
};
