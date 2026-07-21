<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('tenant')->create('dashboard_metrics', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 80)->unique();
            $table->string('label', 120);
            $table->decimal('value', 14, 2);
            $table->string('format', 24)->default('number');
            $table->decimal('trend_percent', 8, 2)->nullable();
            $table->string('period', 80);
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::connection('tenant')->create('dashboard_activities', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 64)->index();
            $table->string('title', 180);
            $table->string('description', 500)->nullable();
            $table->timestamp('occurred_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('dashboard_activities');
        Schema::connection('tenant')->dropIfExists('dashboard_metrics');
    }
};
