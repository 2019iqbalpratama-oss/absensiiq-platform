<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('branches', function (Blueprint $table) {

        $table->id();

        $table->foreignId('company_id')
            ->constrained()
            ->cascadeOnUpdate()
            ->cascadeOnDelete();

        $table->string('code',20);

        $table->string('name');

        $table->string('phone')->nullable();

        $table->string('email')->nullable();

        $table->text('address')->nullable();

        $table->string('city')->nullable();

        $table->string('province')->nullable();

        $table->string('postal_code',20)->nullable();

        $table->decimal('latitude',10,7)->nullable();

        $table->decimal('longitude',10,7)->nullable();

        $table->integer('radius')->default(100);

        $table->boolean('is_head_office')->default(false);

        $table->boolean('is_active')->default(true);

        $table->timestamps();

        $table->softDeletes();

        $table->unique([
            'company_id',
            'code'
        ]);

    });
}
};
