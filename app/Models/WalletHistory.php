<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletHistory extends Model
{
    use HasFactory ,Translatable;

    public $translatedAttributes = ['text'];

    protected $fillable = [
        'agent_id',
        'user_id',
        'amount'
    ];

    public function agent(){
        return $this->belongsTo(User::class , 'agent_id');
    }

    public function user(){
        return $this->belongsTo(User::class , 'user_id');
    }

}
