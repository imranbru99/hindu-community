<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('satsang_nights', function (Blueprint $table) {
            $table->id();
            $table->string('circle_name');
            $table->string('text_name');
            $table->string('host_name');
            $table->date('next_on')->nullable();
            $table->unsignedInteger('seats')->default(0);
            $table->boolean('bhajan')->default(false);
            $table->text('topic')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('satsang_nights');
    }
};
