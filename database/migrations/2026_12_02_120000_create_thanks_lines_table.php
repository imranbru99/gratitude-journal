<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('thanks_lines', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->string('one');
            $table->string('two');
            $table->string('three');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thanks_lines');
    }
};
