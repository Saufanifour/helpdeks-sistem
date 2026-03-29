<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Department;

class Division extends Model
{
    protected $fillable = [
    'department_id',
    'name'
];

public function department()
{
    return $this->belongsTo(Department::class);
}

public function users()
{
    return $this->hasMany(User::class);
}

}
