<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReplacementStatus extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'replacement_id',
        'action_by'
    ];

    public function replacement(){
        return $this->belongsTo(Replacement::class,'replacement_id','id');
    }

    public function user(){
        return $this->belongsTo(User::class , 'action_by');
    }

    public function setCreatedAtAttribute($value)
    {
        $this->attributes['created_at'] = \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $value)->format('Y-m-d H:i:00');
    }

}
