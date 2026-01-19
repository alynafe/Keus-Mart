<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('jenis', ['hutang', 'piutang']);
            $table->string('nama_orang');
            $table->decimal('jumlah', 15, 2);
            $table->date('jatuh_tempo')->nullable();
            $table->string('keterangan')->nullable();
            $table->boolean('status_lunas')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debts');
    }
};
