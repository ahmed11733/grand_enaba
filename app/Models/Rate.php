<?php

namespace App\Models;

use App\Helpers\Constant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agent_id',
        'replacement_id',
        'rate'
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->where('account_type', Constant::ACCOUNT_TYPE['User']);;
    }

    public function agent()
    {
        return $this->belongsTo(User::class)->where('account_type', Constant::ACCOUNT_TYPE['Agent']);;
    }

}
