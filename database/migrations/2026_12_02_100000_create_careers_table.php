<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('careers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('organization')->nullable();
            $table->string('job_type')->nullable();
            $table->string('location')->nullable();
            $table->string('salary')->nullable();
            $table->string('age_requirement')->nullable();
            $table->longText('about')->nullable();
            $table->text('responsibilities')->nullable();
            $table->text('qualifications')->nullable();
            $table->text('offers')->nullable();
            $table->string('apply_email')->nullable();
            $table->string('apply_subject')->nullable();
            $table->date('deadline')->nullable();
            $table->string('image')->nullable();
            $table->boolean('status')->default(1);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('careers');
    }
};
