<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique()->nullable(); // CORREÇÃO: Adicionado para o UserSeeder
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('photo')->nullable(); // Campo presente no $fillable do seu Model
            $table->text('address')->nullable(); // Campo presente no $fillable do seu Model
            $table->string('phone_number')->nullable(); // Campo presente no $fillable do seu Model
            $table->enum('role', ['admin', 'vendor', 'user'])->default('user'); // CORREÇÃO: Adicionado para o UserSeeder
            $table->tinyInteger('status')->default(0); // CORREÇÃO: Adicionado para o UserSeeder
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
