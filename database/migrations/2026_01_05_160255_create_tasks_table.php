<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title', 50);
            $table->string('description', 150)->nullable();
            $table->boolean('is_completed')->default(false);
            //assigned_by es el usuario que asigna la tarea
            $table->foreignId('assigned_by')->constrained("users")->onDelete('cascade');
            //assigned_to es el usuario a quien se le asigno la tarea
            $table->foreignId('assigned_to')->constrained("users")->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
