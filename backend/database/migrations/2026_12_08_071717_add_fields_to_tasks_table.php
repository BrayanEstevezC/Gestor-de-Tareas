
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agregar columnas a la tabla tasks.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {

            $table->string('title', 150);

            $table->text('description')->nullable();

            $table->enum('priority', ['low', 'medium', 'high'])
                ->default('medium');

            $table->date('due_date')->nullable();

            $table->enum('status', ['pending', 'completed'])
                ->default('pending');

            // Índices para optimizar consultas
            $table->index('status');
            $table->index('priority');
            $table->index('due_date');

        });
    }

    /**
     * Eliminar las columnas agregadas.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {

            $table->dropIndex(['status']);
            $table->dropIndex(['priority']);
            $table->dropIndex(['due_date']);

            $table->dropColumn([
                'title',
                'description',
                'priority',
                'due_date',
                'status',
            ]);

        });
    }
};
