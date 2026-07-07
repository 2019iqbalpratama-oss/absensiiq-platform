<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {

            $table->id();

            $table->foreignId('employee_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('attendance_date');

            $table->dateTime('check_in')->nullable();

            $table->dateTime('check_out')->nullable();

            $table->decimal('confidence',5,4)->nullable();

            $table->string('photo')->nullable();

            $table->string('device')->nullable();

            $table->enum('status',[
                'present',
                'late',
                'absent'
            ])->default('present');

            $table->timestamps();

            $table->unique([
                'employee_id',
                'attendance_date'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};