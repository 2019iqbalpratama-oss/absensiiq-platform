<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass Assignment
     */
    protected $fillable = [

        'company_id',

        'code',

        'name',

        'description',

        'is_active',
    ];

    /**
     * Attribute Casting
     */
    protected function casts(): array
    {
        return [

            'is_active' => 'boolean',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Department belongs to Company
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Department has many Positions
     */
    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    /**
     * Department has many Employees
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}