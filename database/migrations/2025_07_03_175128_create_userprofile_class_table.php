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
        Schema::create('userprofile_class', function (Blueprint $table) {
            $table->bigIncrements('UserprofileClassID'); // same as id('...') but explicitly big int
            $table->unsignedBigInteger('UserprofileID');
            $table->unsignedBigInteger('ClassID');
            $table->timestamps();

            // Foreign keys with proper constraints
            $table->foreign('UserprofileID')
                ->references('UserprofileID')
                ->on('user_profiles')
                ->onDelete('cascade');

            $table->foreign('ClassID')
                ->references('ClassID')
                ->on('classes')
                ->onDelete('cascade');

            // Optional: Prevent duplicate combinations
            $table->unique(['UserprofileID', 'ClassID']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('userprofile_class');
    }
};
