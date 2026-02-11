<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'receiver_id',
        'replacement_id',
        'message',
        'read_at'
    ];

    protected $hidden = ['updated_at'];
    protected $dates=['created_at'];

    public function sender(){
        return $this->belongsTo(User::class,'sender_id','id');
    }
    public function replacement(){
        return $this->belongsTo(Replacement::class,'replacement_id','id');
    }
    public function receiver(){
        return $this->belongsTo(User::class,'receiver_id','id');
    }

    public function image()
    {
        $this->load('hubFiles');
        return $this->hubFiles?->get_path();
    }

//    public function image()
//    {
//        $this->load('hubFiles');
//        return $this->hubFiles ? $this->hubFiles->get_path() : null;
//    }

    public function hubFiles()
    {
        return $this->morphOne(HubFile::class, 'morphable');
    }

    public function getCreatedAtAttribute(){
        return Carbon::parse($this->attributes['created_at'])->format('H:i');
    }


}
