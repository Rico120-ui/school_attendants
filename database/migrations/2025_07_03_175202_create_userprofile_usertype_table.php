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
        Schema::create('userprofile_usertype', function (Blueprint $table) {
            $table->id('UsertypeUserprofileID');
            $table->unsignedBigInteger('UsertypeID');
            $table->unsignedBigInteger('UserprofileID');
            $table->timestamps();

            $table->foreign('UsertypeID')->references('UsertypeID')->on('user_types')->onDelete('cascade');
            $table->foreign('UserprofileID')->references('UserprofileID')->on('user_profiles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('userprofile_usertype');
    }
};
