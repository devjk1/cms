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
        Schema::create('sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('source_type_id')->constrained();
            $table->foreignId('publisher_id')->nullable()->constrained();
            $table->foreignId('location_id')->nullable()->constrained();
            $table->foreignId('conference_id')->nullable()->constrained();
            $table->foreignId('journal_id')->nullable()->constrained();
            $table->string('name');
            $table->string('published_date')->nullable();
            $table->string('conference_date')->nullable();
            $table->string('volume')->nullable();
            $table->string('volume_title')->nullable();
            $table->string('series')->nullable();
            $table->string('series_title')->nullable();
            $table->string('edition')->nullable();
            $table->string('doi')->nullable();
            $table->string('paper_number')->nullable();
            $table->string('patent_number')->nullable();
            $table->string('article_number')->nullable();
            $table->string('report_number')->nullable();
            $table->string('arxiv_number')->nullable();
            $table->string('translator')->nullable();
            $table->string('language')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sources');
    }
};
