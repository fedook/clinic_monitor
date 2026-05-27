<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'user_id', 'specialization', 'license_number',
        'phone', 'bio', 'is_available',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class); 
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true); 
    }
}