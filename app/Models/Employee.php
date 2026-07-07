<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        // Organization
        'company_id',
        'department_id',
        'position_id',
        'shift_id',

        // Identity
        'employee_code',
        'full_name',
        'nickname',
        'gender',
        'birth_place',
        'birth_date',

        // Contact
        'email',
        'phone',
        'address',

        // Employment
        'join_date',
        'employment_status',
        'employment_type',

        // Face Recognition
        'face_registered',
        'photo',

        // Status
        'is_active',
    ];

    /*
    |--------------------------------------------------------------------------
    | Attribute Casting
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [

            'birth_date' => 'date',

            'join_date' => 'date',

            'face_registered' => 'boolean',

            'is_active' => 'boolean',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Attendance Relationship
    |--------------------------------------------------------------------------
    */

    public function attendances()
    {
        return $this->hasMany(
            Attendance::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Future Relationships
    |--------------------------------------------------------------------------
    */

    // public function user()
    // {
    //     return $this->hasOne(User::class);
    // }

    // public function faceProfile()
    // {
    //     return $this->hasOne(FaceProfile::class);
    // }

}