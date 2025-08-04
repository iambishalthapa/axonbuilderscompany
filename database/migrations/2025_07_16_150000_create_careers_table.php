<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('type', ['full-time', 'part-time', 'intern']);
            $table->string('location');
            $table->date('expiry_date');
            $table->text('minimum_qualifications');
            $table->longText('description');
            $table->longText('responsibilities');
            $table->longText('others')->nullable(); // FIXED: Make 'others' nullable
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('careers');
    }
};
