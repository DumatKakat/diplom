<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Task extends Model
{
    protected $fillable = [
        'chief_id',
        'employee_id',
        'name',
        'description',
        'deadline',
        'status',
        'departament_id',
    ];

    public function user() : HasOneThrough{
        return $this->HasOneThrough(User::class,Employee::class,'id','id','employee_id','user_id');
    }
}
