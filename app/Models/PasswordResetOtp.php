<?php
// app/Models/PasswordResetOtp.php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PasswordResetOtp extends Model
{
	protected $casts = [
    'used' => 'boolean',
    'expires_at' => 'datetime',
];

	    protected $table = 'password_resets_otp';
    protected $fillable = ['phone', 'otp', 'expires_at'];
    
    public $timestamps = true;

    protected $dates = ['expires_at'];

}


