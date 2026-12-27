<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email')->unique();
            $table->string('password'); $table->string('role'); $table->rememberToken(); $table->timestamps();
        });
        Schema::create('leads', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email'); $table->string('company');
            $table->string('source'); $table->string('status')->default('new');
            $table->foreignId('assigned_to')->constrained('users')->restrictOnDelete();
            $table->timestamps(); $table->index(['assigned_to', 'status']);
        });
        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id(); $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('type'); $table->text('message'); $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('lead_activities'); Schema::dropIfExists('leads'); Schema::dropIfExists('users');
    }
};
