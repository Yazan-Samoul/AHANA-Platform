<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;

class Customer extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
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

    public function SpecialCourses()
    {
        return $this->hasMany(CustomerSpecialCourse::class, 'cus_id');
    }
    public function CustomerCourses()
    {
        return $this->hasMany(CustomerCourse::class, 'cus_id');
    }
    public function CustomerUpdates()
    {
        return $this->hasMany(CustomerUpdate::class, 'cus_id');
    }
    public function CustomerDiets()
    {
        return $this->hasMany(CustomerDiet::class, 'cus_id');
    }
    public function Course($id)
    {
        return $this->CustomerCourses()->where('course_id', $id)->first();
    }

    public function getWeightUpdatesAttribute()
    {
        $weightUpdates = CustomerUpdate::where('cus_id', $this->id)
            ->where('date', '>=', Carbon::now()->subMonths(12))
            ->selectRaw('
        AVG(weight) as avg_weight,
        DATE_FORMAT(date, "%Y-%m") as month
        ')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()->toJson();

        return $weightUpdates;
    }
}
