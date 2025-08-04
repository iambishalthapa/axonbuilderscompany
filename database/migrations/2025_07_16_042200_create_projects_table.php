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
         Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('project_image');
        $table->string('feature_project_title');
        $table->string('feature_project_description', 100);
        $table->text('written_description');
        $table->enum('card_position', ['first', 'second', 'third', 'fourth']); // NEW FIELD
        $table->date('project_date');
        $table->string('address'); 
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
