<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('institution');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('institution');
            $table->string('major');
            $table->string('student_number', 30);
            $table->string('phone', 20);
            $table->string('type', 50);
            $table->date('start_date');
            $table->date('end_date');
            // draf, diperiksa, wawancara, diterima, ditolak
            $table->string('status', 20)->default('draf');
            $table->timestamp('submitted_at')->nullable();
            $table->dateTime('interview_at')->nullable();
            $table->string('interview_place')->nullable();
            $table->string('interview_note')->nullable();
            // hadir, jadwal_ulang
            $table->string('interview_response', 20)->nullable();
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->cascadeOnDelete();
            $table->string('kind', 20);
            $table->string('filename');
            $table->string('mime', 100);
            $table->unsignedInteger('size');
            $table->longText('content'); // base64
            $table->timestamps();
            $table->unique(['registration_id', 'kind']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('users');
    }
};
