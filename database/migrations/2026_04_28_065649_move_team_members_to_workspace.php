<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->foreignId('workspace_id')->nullable()->after('project_id')->constrained('workspaces')->onDelete('cascade');
        });

        // Migrate data: team_member -> project -> workspace
        $teamMembers = DB::table('team_members')->get();
        foreach ($teamMembers as $tm) {
            $project = DB::table('projects')->where('id', $tm->project_id)->first();
            if ($project && $project->workspace_id) {
                // Update workspace_id
                // Also update permissions to include create_project by default for backwards compatibility
                $permissions = json_decode($tm->permissions, true) ?? [];
                if (!in_array('create_project', $permissions)) {
                    $permissions[] = 'create_project';
                }
                
                DB::table('team_members')
                    ->where('id', $tm->id)
                    ->update([
                        'workspace_id' => $project->workspace_id,
                        'permissions' => json_encode($permissions)
                    ]);
            }
        }
        
        // Remove duplicates where the same user is added to multiple projects in the same workspace
        // This is tricky, we'll keep the highest role/permissions or just the oldest one.
        // For simplicity, we can keep the one with the most permissions.
        $duplicates = DB::table('team_members')
            ->select('workspace_id', 'user_id', DB::raw('COUNT(*) as count'))
            ->whereNotNull('workspace_id')
            ->groupBy('workspace_id', 'user_id')
            ->having('count', '>', 1)
            ->get();
            
        foreach ($duplicates as $dup) {
            $records = DB::table('team_members')
                ->where('workspace_id', $dup->workspace_id)
                ->where('user_id', $dup->user_id)
                ->orderBy('id', 'asc')
                ->get();
                
            // Keep first, merge permissions? For now just keep the first one.
            $first = $records->first();
            
            DB::table('team_members')
                ->where('workspace_id', $dup->workspace_id)
                ->where('user_id', $dup->user_id)
                ->where('id', '!=', $first->id)
                ->delete();
        }

        Schema::table('team_members', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropColumn('project_id');
            // make workspace_id not nullable if possible
        });
    }

    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->foreignId('project_id')->nullable()->constrained('projects')->onDelete('cascade');
            $table->dropForeign(['workspace_id']);
            $table->dropColumn('workspace_id');
        });
    }
};
