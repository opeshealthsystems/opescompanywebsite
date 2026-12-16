<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_applications', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 120);
            $table->string('email', 150);
            $table->string('phone', 30);
            $table->string('city', 80)->nullable();
            $table->string('country', 60)->nullable();
            $table->string('profession', 20);
            $table->string('stage', 20);
            $table->string('institution', 160)->nullable();
            $table->string('licence_number', 80)->nullable();
            $table->date('preferred_start_date')->nullable();
            $table->text('motivation');
            $table->string('cv_path');
            $table->boolean('consent')->default(false);
            $table->string('locale', 5)->default('en');
            $table->string('status', 20)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_applications');
    }
};
