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
        Schema::create('positions', function (Blueprint $table) {

            $table->id();

            // Department Relationship
            $table->foreignId('department_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Position Information
            $table->string('code', 20);
            $table->string('name');

            /*
             * Level
             * 1 = Staff
             * 2 = Senior Staff
             * 3 = Supervisor
             * 4 = Assistant Manager
             * 5 = Manager
             * 6 = General Manager
             * 7 = Director
             */
            $table->unsignedTinyInteger('level')->default(1);

            $table->text('description')->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            // One department cannot have duplicate position codes
            $table->unique(['department_id', 'code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};