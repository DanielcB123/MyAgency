<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('company')->nullable();
            $table->string('phone')->nullable();
            $table->string('project_type')->nullable()->index();
            $table->string('budget_range')->nullable()->index();
            $table->string('timeline')->nullable()->index();
            $table->string('preferred_contact')->nullable()->index();
            $table->string('status')->default('new')->index();
            $table->string('source')->nullable();
            $table->string('reference_url')->nullable();
            $table->longText('message')->nullable();
            $table->foreignId('assigned_to')->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_inquiries');
    }
};
