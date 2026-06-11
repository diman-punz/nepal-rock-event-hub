<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('organizer_id');
            $table->unsignedBigInteger('venue_id');
            $table->dateTime('event_date');
            $table->time('event_time');
            $table->string('poster_image')->nullable();
            $table->string('banner_image')->nullable();
            $table->integer('ticket_available')->default(0);
            $table->integer('ticket_sold')->default(0);
            $table->enum('status', ['draft', 'published', 'cancelled', 'completed'])->default('draft');
            $table->softDeletes();
            $table->timestamps();

            $table->index('organizer_id');
            $table->index('venue_id');
            $table->index('category_id');
            $table->index('event_date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
