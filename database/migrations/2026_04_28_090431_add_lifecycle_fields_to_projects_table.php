<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('contract_id')->nullable();
            $table->integer('fiscal_year')->nullable();
        });

        // Seed existing projects with a fiscal year based on start date or current year
        DB::statement('UPDATE projects SET fiscal_year = YEAR(start_date) WHERE start_date IS NOT NULL');
        DB::statement('UPDATE projects SET fiscal_year = YEAR(CURRENT_DATE) WHERE fiscal_year IS NULL');

        Schema::table('projects', function (Blueprint $table) {
            $table->integer('fiscal_year')->nullable(false)->change();
            $table->unique(['workspace_id', 'name', 'fiscal_year'], 'projects_workspace_name_year_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique('projects_workspace_name_year_unique');
            $table->dropColumn('contract_id');
            $table->dropColumn('fiscal_year');
        });
    }
};
