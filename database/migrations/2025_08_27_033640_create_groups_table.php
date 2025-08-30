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
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // judul group
            $table->text('description')->nullable(); // deskripsi group
            $table->string('image')->nullable(); // foto profil group
            $table->enum('category', ['Pemrograman', 'Design', 'Operating Sistem']); // kategori group
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};
