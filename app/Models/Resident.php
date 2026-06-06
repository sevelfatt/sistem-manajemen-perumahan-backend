<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name', 'ktp_photo', 'status', 'phone_number', 'is_married'
    ];

    public function houses()
    {
        return $this->hasMany(House::class, 'current_resident_id');
    }

    public function histories()
    {
        return $this->hasMany(HouseHistory::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
