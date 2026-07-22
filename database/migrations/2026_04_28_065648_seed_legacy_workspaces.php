<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // For each user that owns projects, create a legacy workspace
        $usersWithProjects = DB::table('projects')->select('user_id')->distinct()->get();
        
        foreach ($usersWithProjects as $user) {
            $workspaceId = DB::table('workspaces')->insertGetId([
                'user_id' => $user->user_id,
                'name' => 'Legacy Workspace',
                'type' => 'Municipal Engineering Office',
                'location' => 'N/A',
                'is_verified' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            DB::table('projects')
                ->where('user_id', $user->user_id)
                ->update(['workspace_id' => $workspaceId]);
        }
    }

    public function down(): void
    {
        //
    }
};
