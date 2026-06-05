<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flood_reports', function (Blueprint $table) {
            $table->id();
            $table->string('reporter_name');
            $table->string('location');
            $table->integer('water_level'); // in cm
            $table->text('description')->nullable();
            $table->string('status')->default('Pending'); // Pending, Verified, Resolved
            $table->timestamps();
        });

        Schema::create('community_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->string('status')->default('Aktif'); // Persiapan, Aktif, Selesai
            $table->integer('volunteers_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_tasks');
        Schema::dropIfExists('flood_reports');
    }
};
