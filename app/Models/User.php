<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_picture',
        'age',
        'gender',
        'phone',
        'specialty',
        'experience',
        'address',
        'bio',
        'blood_type',
        'height',
        'weight',
        'emergency_contact_name',
        'emergency_contact_phone',
        'allergies',
        'medical_conditions',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships for appointments as patient
    public function appointments(): HasMany
    {
        return $this->hasMany(\App\Models\Appointment::class, 'patient_id');
    }

    // Relationships for appointments as doctor
    public function doctorAppointments(): HasMany
    {
        return $this->hasMany(\App\Models\Appointment::class, 'doctor_id');
    }

    // Relationships for prescriptions as patient
    public function prescriptions(): HasMany
    {
        return $this->hasMany(\App\Models\Prescription::class, 'patient_id');
    }

    // Relationships for prescriptions as doctor
    public function doctorPrescriptions(): HasMany
    {
        return $this->hasMany(\App\Models\Prescription::class, 'doctor_id');
    }
}
