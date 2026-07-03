<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Branch extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass Assignment
     */
    protected $fillable = [

        'company_id',

        'code',

        'name',

        'phone',

        'email',

        'address',

        'city',

        'province',

        'postal_code',

        'latitude',

        'longitude',

        'radius',

        'is_head_office',

        'is_active',

    ];

    /**
     * Attribute Casting
     */
    protected function casts(): array
    {
        return [

            'latitude' => 'float',

            'longitude' => 'float',

            'radius' => 'integer',

            'is_head_office' => 'boolean',

            'is_active' => 'boolean',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Branch belongs to Company
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Branch has many Employees
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}