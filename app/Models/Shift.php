<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Shift extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass Assignment
     */
    protected $fillable = [

        'company_id',

        'code',

        'name',

        'start_time',

        'end_time',

        'break_start',

        'break_end',

        'late_tolerance',

        'is_night_shift',

        'is_active',
    ];

    /**
     * Attribute Casting
     */
    protected function casts(): array
    {
        return [

            'start_time' => 'datetime:H:i',

            'end_time' => 'datetime:H:i',

            'break_start' => 'datetime:H:i',

            'break_end' => 'datetime:H:i',

            'late_tolerance' => 'integer',

            'is_night_shift' => 'boolean',

            'is_active' => 'boolean',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Shift belongs to Company
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Shift has many Employees
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}