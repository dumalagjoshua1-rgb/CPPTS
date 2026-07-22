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
        Schema::table('team_members', function (Blueprint $table) {
            $table->json('project_ids')->nullable()->after('project_id');
        });

        // Migrate existing data
        $members = DB::table('team_members')->whereNotNull('project_id')->get();
        foreach ($members as $member) {
            DB::table('team_members')->where('id', $member->id)->update([
                'project_ids' => json_encode([(string)$member->project_id])
            ]);
        }

        Schema::table('team_members', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropColumn('project_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->foreignId('project_id')->nullable()->after('project_ids')->constrained('projects')->onDelete('set null');
        });

        $members = DB::table('team_members')->whereNotNull('project_ids')->get();
        foreach ($members as $member) {
            $ids = json_decode($member->project_ids, true);
            if (!empty($ids)) {
                DB::table('team_members')->where('id', $member->id)->update([
                    'project_id' => $ids[0]
                ]);
            }
        }

        Schema::table('team_members', function (Blueprint $table) {
            $table->dropColumn('project_ids');
        });
    }
};
