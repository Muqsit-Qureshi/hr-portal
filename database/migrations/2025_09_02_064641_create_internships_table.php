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
       Schema::create('internships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hr_id')->constrained('hr')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('duration')->nullable(); 
            $table->string('location')->nullable();
            $table->string('stipend')->nullable();
            $table->date('deadline')->nullable();
            $table->string('skills_required')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internships');
    }
};
