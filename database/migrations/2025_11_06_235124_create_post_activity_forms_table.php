<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('post_activity_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('title')->default('Post-Event Feedback Form');
            $table->text('description')->nullable();
            $table->json('questions'); // Store questions as JSON
            $table->boolean('is_required')->default(true);
            $table->timestamps();
        });

        Schema::create('post_activity_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->json('responses'); // Store answers as JSON
            $table->timestamp('submitted_at');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('post_activity_responses');
        Schema::dropIfExists('post_activity_forms');
    }
};