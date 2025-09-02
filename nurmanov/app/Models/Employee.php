<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'post',
        'INN',
        'departament_id',
    ];

    function user():BelongsTo{
        return $this->BelongsTo(User::class,'user_id');
    }

    function departament():HasOne{
        return $this->hasOne(Departament::class,'id','departament_id');
    }

    public function courses() : HasMany{
        return $this->hasMany(Course::class);
    }

    public function tasks() : HasMany{
        return $this->hasMany(Task::class);
    }
}
