<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyProcedure extends Model
{
    protected $table = 'safety_procedures';

    protected $fillable = ['procedure_code', 'problem_type', 'procedure_title', 'procedure_steps', 'is_active', 'version_no', 'created_by', 'updated_by'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'version_no' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
