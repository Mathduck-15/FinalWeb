<?php


namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;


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
        'phone',
        'role',
        'profile_picture',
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

    public function assignedAppointments()
    {
        return $this->hasMany(Appointment::class, 'assigned_technician_id');
    }

    public function workerProfile()
    {
        return $this->hasOne(WorkerProfile::class);
    }



    /**
     * Get the profile picture URL
     */
    public function getProfilePictureUrlAttribute()
    {
        if ($this->profile_picture) {
            $fullPath = storage_path('app/public/' . $this->profile_picture);
            if (file_exists($fullPath)) {
                return asset('storage/' . $this->profile_picture);
            }
        }
        
        // Return default avatar
        return asset('images/default-avatar.png');
    }


    /**
     * Get the profile picture path for storage
     */
    public function getProfilePicturePathAttribute()
    {
        // This method now just returns the stored path (which is already the full path relative to storage)
        return $this->profile_picture;
    }
}
