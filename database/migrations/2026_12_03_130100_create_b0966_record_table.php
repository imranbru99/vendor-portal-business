<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0966_record', function (Blueprint $table) {
            $table->id();
            $table->string('job_title');
            $table->dateTime('booked_for')->nullable();
            $table->date('due_on')->nullable();
            $table->string('reference_code');
            $table->unsignedInteger('quantity_count')->default(0);
            $table->text('condition_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0966_record');
    }
};
