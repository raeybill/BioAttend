<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::dropIfExists('students'); // <- add this line to force delete
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('matric_number')->unique();
            $table->string('department');
            $table->string('level');
            $table->text('fingerprint_data'); // store fingerprint template or hash
            $table->timestamps();
        });

    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
