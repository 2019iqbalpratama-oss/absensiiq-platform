<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Organization
            |--------------------------------------------------------------------------
            */

            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('department_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('position_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('shift_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Employee Identity
            |--------------------------------------------------------------------------
            */

            // Example: EMP000001
            $table->string('employee_code', 20)->unique();

            $table->string('full_name');

            $table->string('nickname')->nullable();

            $table->enum('gender', [
                'male',
                'female',
            ]);

            $table->string('birth_place')->nullable();

            $table->date('birth_date')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Contact Information
            |--------------------------------------------------------------------------
            */

            $table->string('email')->nullable()->unique();

            $table->string('phone', 30)->nullable();

            $table->text('address')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Employment
            |--------------------------------------------------------------------------
            */

            $table->date('join_date');

            $table->enum('employment_status', [
                'probation',
                'permanent',
                'contract',
                'intern',
            ])->default('probation');

            $table->enum('employment_type', [
                'full_time',
                'part_time',
                'freelance',
            ])->default('full_time');

            /*
            |--------------------------------------------------------------------------
            | Face Recognition
            |--------------------------------------------------------------------------
            */

            $table->boolean('face_registered')->default(false);

            $table->string('photo')->nullable();

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->softDeletes();

            /*
            |--------------------------------------------------------------------------
            | Index
            |--------------------------------------------------------------------------
            */

            $table->index('company_id');
            $table->index('department_id');
            $table->index('position_id');
            $table->index('shift_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};