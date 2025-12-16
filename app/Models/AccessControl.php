<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessControl extends Model
{
    use HasFactory;

    protected $primaryKey = 'access_control_id';
    protected $guarded = [];

    protected $casts = [
        'permissions' => 'array',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }

    public function hasPermission($permission)
    {
        if ($this->role === 'System Administrator') {
            return true;
        }

        return in_array($permission, $this->permissions ?? []);
    }
}
