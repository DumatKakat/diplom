<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Departament extends Model
{
    protected $fillable = [
        'chief_id',
        'name',
    ];
    function chief():HasOne{
        return $this->hasOne(Chief::class);
    }

    function employees():HasMany{
        return $this->hasMany(Employee::class);
    }

    public function user() : HasOneThrough{
        return $this->HasOneThrough(User::class,Chief::class,'id','id','chief_id','user_id');
    }
    
    public function tasks() : HasMany{
        return $this->hasMany(Task::class);
    }
}
