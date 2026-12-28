<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consulting_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('hours');
            $table->unsignedInteger('price');
            $table->string('name');
            $table->string('email');
            $table->string('website')->nullable();
            $table->text('topic');
            $table->string('ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consulting_requests');
    }
};
