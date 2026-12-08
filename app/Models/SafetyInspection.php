<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SafetyInspection extends Model
{
    protected $table = 'safety_inspections';

    /** الجدول يحتوي created_at فقط بدون updated_at. */
    const UPDATED_AT = null;

    protected $fillable = ['inspection_code', 'inspector_id', 'department_id', 'inspection_date', 'checklist_area', 'findings', 'score', 'status'];

    protected function casts(): array
    {
        return [
            'inspection_date' => 'date',
            'score' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
