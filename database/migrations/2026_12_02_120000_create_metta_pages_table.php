<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metta_pages', function (Blueprint $table) {
            $table->id();
            $table->string('page_title');
            $table->date('offered_on')->nullable();
            $table->string('included_who');
            $table->unsignedInteger('minutes')->default(0);
            $table->boolean('private')->default(false);
            $table->string('tradition');
            $table->text('words')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metta_pages');
    }
};
