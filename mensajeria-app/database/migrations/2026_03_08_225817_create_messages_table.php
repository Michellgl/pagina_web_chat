<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            // Quién envía el mensaje
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            // Quién lo recibe
            $table->foreignId('receiver_id')->constrained('users')->onDelete('cascade');
            // El texto del mensaje
            $table->text('body');
            // Estado para las palomitas azules (0 = entregado, 1 = leído)
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};