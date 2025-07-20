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
        Schema::create('userprofile_subject', function (Blueprint $table) {
            $table->id('UserprofileSubjectID');
            $table->unsignedBigInteger('UserprofileID');
            $table->unsignedBigInteger('SubjectID');
            $table->timestamps();

            $table->foreign('UserprofileID')->references('UserprofileID')->on('user_profiles')->onDelete('cascade');
            $table->foreign('SubjectID')->references('SubjectID')->on('subjects')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('userprofile_subject');
    }
};
