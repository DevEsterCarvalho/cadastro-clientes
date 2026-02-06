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
        Schema::create('demands', function (Blueprint $table) {
            $table->id();
             // relacionamento com clients
            $table->foreignId('client_id')
            ->constrained('clients')
            ->cascadeOnDelete();

            //demais campos
            $table->string('title');
            $table->string('priority');
            $table->string('sector');
            $table->string('responsible');
            $table->string('tester');
            $table->text('detailed_description');

            $table->text('attachments')->nullable();

            $table->boolean('charged')->default(false);

            $table->integer('estimated_time');
            $table->integer('spent_time')->default(0);

           $table->enum('status', [//conforme os status que foi solicitado e jã estã criado no frontend
    'Backlog',
    'Autorização',
    'Fila',
    'Em desenvolvimento',
    'Teste',
    'Deploy',
    'Concluído'
            ])->default('Backlog');

            $table->boolean('returned')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demands');
    }
};
