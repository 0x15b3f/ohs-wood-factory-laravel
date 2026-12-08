<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentActionLog extends Model
{
    protected $table = 'incident_action_logs';

    public $timestamps = false;

    protected $fillable = ['incident_id', 'action_type', 'action_description', 'performed_by', 'performed_at'];

    protected function casts(): array
    {
        return ['performed_at' => 'datetime'];
    }

    public function incident(): BelongsTo
    {
        return $this->belongsTo(Incident::class);
    }
}
