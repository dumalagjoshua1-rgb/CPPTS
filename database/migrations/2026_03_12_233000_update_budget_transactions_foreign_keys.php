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
        Schema::table('budget_transactions', function (Blueprint $table) {
            // Drop old foreign key
            $table->dropForeign(['task_id']);

            // Re-add with cascade
            $table->unsignedBigInteger('task_id')->nullable()->change();
            $table->foreign('task_id')->references('id')->on('tasks')->onDelete('cascade');

            $table->unsignedBigInteger('task_update_id')->nullable()->after('task_id');
            $table->foreign('task_update_id')->references('id')->on('task_updates')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('budget_transactions', function (Blueprint $table) {
            $table->dropForeign(['task_update_id']);
            $table->dropColumn('task_update_id');

            $table->dropForeign(['task_id']);
            $table->foreign('task_id')->references('id')->on('tasks')->onDelete('set null');
        });
    }

};
