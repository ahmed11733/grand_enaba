<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    //types payment ,replacement
    use HasFactory,Translatable;

    protected $table = 'notifications';

    protected $hidden = [
        'updated_at','translations','user_id','read_at'

    ];

    /**
     * Translated attributes.
     *
     * @var array
     */
    public $translatedAttributes =  ['title','description'];

    /**
     * Fillable fields.
     *
     * @var array
     */
    protected $fillable = [
        'type',
        'user_id',
        'target_id',
        'read_at',
        'all_users',
        'all_agents'
    ];
    protected $dates=[
        'created_at'
    ];


    public function user(){
        return $this->belongsTo(User::class,'user_id','id');
    }
    public function getCreatedAtAttribute($value)
    {
        return Carbon::parse($value)->locale(app()->getLocale())->translatedFormat('H:i ,d M Y');
    }

}
