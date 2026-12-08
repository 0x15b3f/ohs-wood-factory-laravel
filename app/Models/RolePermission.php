<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $table = 'role_permissions';

    public $timestamps = false;

    protected $fillable = ['role', 'permission_code', 'is_allowed'];

    protected function casts(): array
    {
        return ['is_allowed' => 'boolean'];
    }

    public static function allowed(string $role, string $permission): bool
    {
        return (bool) static::query()
            ->where('role', $role)
            ->where('permission_code', $permission)
            ->value('is_allowed');
    }
}
