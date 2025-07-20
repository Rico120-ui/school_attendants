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
       Schema::create('user_profiles', function (Blueprint $table) {
                    // Primary Key
            $table->id('UserprofileID'); // Auto-incrementing bigint
            
            // User Details
            $table->string('username')->nullable(); // Added missing username field
            $table->string('first_name', 50); // Fixed length
            $table->string('last_name', 50);  // Fixed length
            
            // Personal Information
            $table->string('gender', 10)->nullable();
            $table->date('dob')->nullable();
            
            // Relationships
            $table->unsignedBigInteger('AddressID')->nullable();
            $table->foreign('AddressID')->references('AddressID')->on('addresses');
            $table->unsignedBigInteger('UsertypeID')->nullable();
            $table->unsignedBigInteger('ClassID')->nullable();
            $table->unsignedBigInteger('SubjectID')->nullable();
            
            // Contact Information
            $table->string('email', 50)->unique();
            $table->string('phone', 20)->nullable();
            
            // Academic Information
            $table->string('session', 50)->nullable();
            $table->integer('Attendance_ID_int')->nullable();
            
            // Authentication
            $table->string('password');
            
            // Media
            $table->string('photo', 255)->nullable();
            
            // Timestamps
            $table->timestamps();
            
            // Foreign Key Constraints
            $table->foreign('UsertypeID')->references('UsertypeID')->on('user_types')->onDelete('set null');
            $table->foreign('ClassID')->references('ClassID')->on('classes')->onDelete('set null');
            $table->foreign('SubjectID')->references('SubjectID')->on('subjects')->onDelete('set null');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
