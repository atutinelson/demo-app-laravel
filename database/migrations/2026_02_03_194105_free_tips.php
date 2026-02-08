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
        Schema::create("free_tips", function (Blueprint $table) {
            $table->id();
            $table->date("date");
            $table->string("time");
            $table->string("league");
            $table->string("fixture");
            $table->string("tips");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("free_tips");
    }
};
