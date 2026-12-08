<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Incident extends Model
{
    /** حالات البلاغ المعتمدة في سيناريو الدورة. */
    public const STATUSES = [
        'new',
        'received',
        'inspecting',
        'action_in_progress',
        'awaiting_maintenance',
        'awaiting_verification',
        'closed',
    ];

    public const STATUS_LABELS = [
        'new' => 'جديد',
        'received' => 'تم الاستلام',
        'inspecting' => 'جارٍ المعاينة',
        'action_in_progress' => 'جارٍ اتخاذ الإجراء',
        'awaiting_maintenance' => 'بانتظار الصيانة',
        'awaiting_verification' => 'بانتظار التحقق',
        'closed' => 'مغلق',
    ];

    public const SEVERITIES = ['low', 'medium', 'high', 'critical'];

    protected $fillable = [
        'incident_code',
        'reported_by',
        'incident_type',
        'zone',
        'specific_location',
        'incident_datetime',
        'reported_at',
        'severity',
        'description',
        'has_casualties',
        'injured_person_name',
        'injury_nature',
        'immediate_actions',
        'status',
        'assigned_officer',
        'assigned_supervisor',
        'response_at',
        'response_minutes',
        'accepted_at',
        'inspected_at',
        'action_started_at',
        'maintenance_referred_at',
        'verification_requested_at',
        'closed_at',
        'closure_note',
    ];

    protected function casts(): array
    {
        return [
            'incident_datetime' => 'datetime',
            'reported_at' => 'datetime',
            'response_at' => 'datetime',
            'accepted_at' => 'datetime',
            'inspected_at' => 'datetime',
            'action_started_at' => 'datetime',
            'maintenance_referred_at' => 'datetime',
            'verification_requested_at' => 'datetime',
            'closed_at' => 'datetime',
            'has_casualties' => 'boolean',
            'response_minutes' => 'decimal:2',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_officer');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_supervisor');
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(IncidentStatusHistory::class);
    }

    public function actionLogs(): HasMany
    {
        return $this->hasMany(IncidentActionLog::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(IncidentAttachment::class);
    }

    public function correctiveActions(): HasMany
    {
        return $this->hasMany(CorrectiveAction::class);
    }
}
