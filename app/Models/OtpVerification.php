<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class OtpVerification extends Model
{
    use HasFactory;

    protected $table = 'otp_verifications';

    protected $fillable = [
        'mobile',
        'otp',
        'expires_at',
        'attempts',
        'is_verified'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_verified' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Check if OTP is expired
    |--------------------------------------------------------------------------
    */
    public function isExpired()
    {
        return Carbon::now()->greaterThan($this->expires_at);
    }

    /*
    |--------------------------------------------------------------------------
    | Check if max attempts exceeded (5 attempts)
    |--------------------------------------------------------------------------
    */
    public function isBlocked()
    {
        return $this->attempts >= 5;
    }

    /*
    |--------------------------------------------------------------------------
    | Increment attempts safely
    |--------------------------------------------------------------------------
    */
    public function incrementAttempts()
    {
        $this->increment('attempts');
    }

    /*
    |--------------------------------------------------------------------------
    | Mark as verified
    |--------------------------------------------------------------------------
    */
    public function markVerified()
    {
        $this->update([
            'is_verified' => true
        ]);
    }
}