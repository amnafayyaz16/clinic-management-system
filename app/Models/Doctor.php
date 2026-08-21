<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Appointment;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'specialization',
        'phone',
        'email',
        'address',
    ];

    /**
     * Doctor has many appointments
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}