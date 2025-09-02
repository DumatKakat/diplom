<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Chief extends Model
{
    protected $fillable = [
        'user_id',
        'INN',
        'post',
    ];
    function departament():HasOne{
        return $this->HasOne(Departament::class,'chief_id');
    }
    function user():BelongsTo{
        return $this->BelongsTo(User::class,'user_id');
    }
}
