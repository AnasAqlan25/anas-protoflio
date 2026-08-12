<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('resume_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resume_template_id')->nullable()->constrained('resume_templates')->nullOnDelete();
            $table->string('title')->nullable();
            $table->boolean('published')->default(false);
            $table->json('content')->nullable(); // actual filled data
            $table->string('profile_image')->nullable();
            $table->string('resume_pdf')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('resume_entries');
    }
};
