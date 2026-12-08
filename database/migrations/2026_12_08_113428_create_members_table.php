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
    Schema::create('members', function (Blueprint $table) {
        $table->id();
        $table->foreignId('trainer_id')
              ->constrained('trainers')
              ->cascadeOnDelete();

        $table->string('name');
        $table->string('email')->unique();
        $table->string('phone', 20);
        $table->enum('gender', ['male', 'female']);
        $table->date('birth_date');
        $table->text('address')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
