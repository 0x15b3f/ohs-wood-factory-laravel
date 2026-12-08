<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLES = ['worker', 'safety_officer', 'supervisor', 'admin'];

    public const ROLE_LABELS = [
        'worker' => 'عامل',
        'safety_officer' => 'مسؤول السلامة',
        'supervisor' => 'مشرف ميداني',
        'admin' => 'الإدارة',
    ];

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'password_hash',
        'department_id',
        'job_title',
        'role',
        'status',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * عمود كلمة المرور في تصميم قاعدة البيانات اسمه password_hash.
     */
    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLE_LABELS[$this->role] ?? $this->role;
    }

    /**
     * السطر الثاني في رأس الصفحات: المسمى الوظيفي، وإن لم يوجد فاسم الدور.
     */
    public function getDisplayTitleAttribute(): string
    {
        return $this->job_title ?: $this->role_label;
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function reportedIncidents(): HasMany
    {
        return $this->hasMany(Incident::class, 'reported_by');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }
}
