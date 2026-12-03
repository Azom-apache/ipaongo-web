<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenders', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('tender_no')->nullable();
            $table->string('category')->nullable();
            $table->string('procurement_method')->nullable();
            $table->string('organization')->nullable();
            $table->string('project_name')->nullable();
            $table->string('location')->nullable();
            $table->longText('description')->nullable();
            $table->text('eligibility')->nullable();
            $table->text('required_documents')->nullable();
            $table->string('estimated_value')->nullable();
            $table->string('tender_security')->nullable();
            $table->string('document_price')->nullable();
            $table->date('publish_date')->nullable();
            $table->dateTime('pre_bid_meeting')->nullable();
            $table->dateTime('submission_deadline')->nullable();
            $table->dateTime('opening_date')->nullable();
            $table->text('submission_address')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('document')->nullable();
            $table->boolean('status')->default(1);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenders');
    }
};
