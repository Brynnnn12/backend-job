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
        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')->constrained()->cascadeOnDelete();

            $table->string('title')->index(); // Judul (e.g. Backend Engineer)

            $table->enum('job_type', [
                'Full-time',
                'Part-time',
                'Contract',
                'Internship',
                'Freelance'
            ]);

            // 2. Lokasi & Remote
            $table->string('location')->index(); // Lokasi Penempatan (e.g. Surabaya)
            $table->boolean('is_remote')->default(false)->index(); // Checkbox Remote

            // 3. Gaji & Privasi
            $table->bigInteger('salary_min')->nullable();
            $table->bigInteger('salary_max')->nullable();
            $table->boolean('is_salary_visible')->default(false); // Checkbox Tampilkan Gaji

            // 4. Kualifikasi
            $table->string('min_experience'); // e.g. "1-3 Tahun" (String dropdown)
            $table->integer('quota')->default(1); // Jumlah orang dicari

            // 5. Detail & Meta
            $table->text('description'); // Rich Text Editor content
            $table->date('expired_at');  // Batas lamar

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};
