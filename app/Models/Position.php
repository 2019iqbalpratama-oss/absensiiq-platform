<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Position extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass Assignment
     */
    protected $fillable = [

        'department_id',

        'code',

        'name',

        'level',

        'description',

        'is_active',
    ];

    /**
     * Attribute Casting
     */
    protected function casts(): array
    {
        return [

            'level' => 'integer',

            'is_active' => 'boolean',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Position belongs to Department
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Position has many Employees
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}