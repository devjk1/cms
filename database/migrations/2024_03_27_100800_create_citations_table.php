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
        Schema::create('citations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained();
            $table->foreignId('source_id')->constrained();
            $table->unsignedTinyInteger('position');
            $table->string('chapter_title')->nullable();
            $table->string('chapter')->nullable();
            $table->string('section')->nullable();
            $table->string('pp')->nullable();
            $table->string('standard_number')->nullable();
            $table->string('opener')->nullable();
            $table->string('closer')->nullable();
            $table->string('accessed_date')->nullable();
            $table->string('accessed_url')->nullable();
            $table->string('archived_url')->nullable();
            $table->string('accessed_medium')->nullable();
            $table->string('html_element_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citations');
    }
};
