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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('title')->index();
            $table->longText('details');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('init_dept_id');
            $table->foreign('init_dept_id')->references('id')->on('departments');
            $table->unsignedBigInteger('prev_dept_id');
            $table->foreign('prev_dept_id')->references('id')->on('departments')->nuallable();
            $table->unsignedBigInteger('curr_dept_id');
            $table->foreign('curr_dept_id')->references('id')->on('departments')->nuallable();
            $table->unsignedBigInteger('prev_admin_id');
            $table->foreign('prev_admin_id')->references('id')->on('users')->nuallable();
            $table->unsignedBigInteger('curr_admin_id');
            $table->foreign('curr_admin_id')->references('id')->on('users');
            $table->enum('state', ['canceled','postponed','done']);
            $table->enum('archieve', ['yes', 'no']);
            $table->unsignedBigInteger('reply_id');
            $table->foreign('reply_id')->references('id')->on('reply');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
