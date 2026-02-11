<?php

namespace App\Models;

use App\Helpers\Constant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Replacement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agent_id',
        'name',
        'date',
        'price'

    ];

    public function user()
    {
        return $this->belongsTo(User::class)->where('account_type', Constant::ACCOUNT_TYPE['User']);;
    }

    public function agent()
    {
        return $this->belongsTo(User::class)->where('account_type', Constant::ACCOUNT_TYPE['Agent']);;
    }

    public function replacementStatuses()
    {
        return $this->hasMany(ReplacementStatus::class, 'replacement_id');
    }

    public function status(){
        return $this->hasOne(ReplacementStatus::class)->orderBy('updated_at' , 'desc');
//
//        return $this->replacementStatuses()
//            ->orderBy('updated_at' , 'desc');

    }



    public function rate(){
        return $this->hasOne(Rate::class);
    }

}
