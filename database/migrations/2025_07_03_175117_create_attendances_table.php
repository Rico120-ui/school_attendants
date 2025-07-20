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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id('AttendanceID');
            $table->string('Code', 10);
            $table->unsignedBigInteger('StudentID'); // FK
            $table->dateTime('Datetime');
            $table->string('Status', 10);
            $table->string('Reason', 255)->nullable();
            $table->timestamps();
            $table->foreign('StudentID')->references('UserprofileID')->on('user_profiles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
