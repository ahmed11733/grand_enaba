<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable , HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'account_type',
        'name',
        'email',
        'password',
        'country_code',
        'phone',
        'date_of_birth',
        'latitude',
        'longitude',
        'notifications_count',
        'replacements_count',
        'distance',
        'verified',
        'status',
        'rate_count',
        'avg_rate',
        'wallet',
        'mobile_language',
        'referral_code',
        'referred_by',
        'free_umrah',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function image()
    {
        $this->load('hubFiles');
        return count($this->hubFiles)>0&&$this->hubFiles[0]?$this->hubFiles[0]->get_path():'';
    }

    public function personal_card_image()
    {
        $this->load('hubFiles');
        return count($this->hubFiles)>1&&$this->hubFiles[1]?$this->hubFiles[1]->get_path():'';
    }


    public function educational_degree_image()
    {
        $this->load('hubFiles');
        return count($this->hubFiles)>2&&$this->hubFiles[2]?$this->hubFiles[2]->get_path():'';
    }


    public function hubFiles()
    {
        return $this->morphMany(HubFile::class, 'morphable');
    }

    public function scopeCheckUserExist($query, $phone)
    {
        return $query->where(['phone' => $phone]);  // ->where('deleted_at',null);
    }


    public function rate()
    {
        return $this->hasMany(Rate::class , 'agent_id' , 'id');
    }

    public function agentReplacements(){
        return $this->hasMany(Replacement::class, 'agent_id');
    }

    public function userReplacements(){
        return $this->hasMany(Replacement::class, 'user_id');
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }
}
