<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Create Task table
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title')->comment('Заголовок');
            $table->text('description')->nullable()->comment('Описание');
            $table->enum('status', ['planned', 'in_progress', 'done'])
                ->default('planned')->comment('Статус');
            $table->date('due_date')->nullable()->comment('Дата завершения');
            $table->foreignId('user_id')->comment('Исполнитель')->constrained()->cascadeOnDelete();
            $table->text('attachment')->nullable()->comment('Вложение');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
