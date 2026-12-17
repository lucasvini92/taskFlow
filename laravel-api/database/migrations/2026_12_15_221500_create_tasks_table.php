<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category');
            $table->timestamps();
        });

        $now = now();

        DB::table('tasks')->insert([
            [
                'title' => 'Estudar interfaces',
                'category' => 'pessoal',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Revisar a API de tarefas',
                'category' => 'trabalho',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
