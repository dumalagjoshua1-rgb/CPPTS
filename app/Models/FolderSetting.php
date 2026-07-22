<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FolderSetting extends Model
{
    protected $fillable = [
        'project_id',
        'folder_name',
        'is_locked'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
