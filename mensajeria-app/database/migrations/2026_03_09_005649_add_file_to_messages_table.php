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
        Schema::table('messages', function (Blueprint $table) {
            // Agregamos las columnas para los archivos
            $table->string('file_path')->nullable(); // La ruta del archivo en el servidor
            $table->string('file_type')->nullable(); // Si es 'image', 'video' o 'document'
            $table->string('file_name')->nullable(); // El nombre original del archivo (ej. reporte.pdf)
            $table->foreignId('group_id')->nullable()->constrained()->cascadeOnDelete();
            // Hacemos que el cuerpo del mensaje sea opcional
            $table->string('body', 1000)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // Si revertimos, borramos las columnas
            $table->dropColumn(['file_path', 'file_type', 'file_name']);
            
            // Volvemos a hacer el texto obligatorio
            $table->string('body', 1000)->nullable(false)->change();
        });
    }
};