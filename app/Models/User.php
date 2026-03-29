<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Department;
use App\Models\Division;
use App\Models\Report;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'status',
        'department_id',
        'division_id',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // User milik department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // User milik division
    public function division()
    {
        return $this->belongsTo(Division::class);
    }

    // Customer: laporan yang dia buat
    public function reports()
    {
        return $this->hasMany(Report::class, 'user_id');
    }

    // Staff: laporan yang dia tangani
    public function assignedReports()
    {
        return $this->hasMany(Report::class, 'assigned_to');
    }
}