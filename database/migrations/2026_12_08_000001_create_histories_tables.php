<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('customer_id')->constrained('users');
            $table->string('type', 30);
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('occurred_at');
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['customer_id', 'occurred_at']);
            $table->index(['type', 'occurred_at']);
            $table->index('occurred_at');
            $table->index('title');
            $table->index('product_id');
            $table->index('service_id');
            $table->index('created_by');
        });

        Schema::create('history_questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('history_id')->constrained()->cascadeOnDelete();
            $table->text('question');
            $table->text('answer');
            $table->timestamps();

            $table->index('history_id');
        });

        Schema::create('history_files', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('history_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('name');
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size');
            $table->timestamps();

            $table->index('history_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('history_files');
        Schema::dropIfExists('history_questions');
        Schema::dropIfExists('histories');
    }
};
