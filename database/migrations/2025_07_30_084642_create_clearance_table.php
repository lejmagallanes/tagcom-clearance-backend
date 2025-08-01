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
        Schema::create('clearance', function (Blueprint $table) {
            $table->id();
            $table->datetime('datetime');
            $table->string('name', 255);
            $table->integer('age');
            $table->string('sex')->default('Male');
            $table->decimal('amount', 15, 2)->default(0.00);
            $table->timestamps();
            $table->foreignId('created_by')
                ->nullable()
                ->constrained()
                ->references('id')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->foreignId('updated_by')
                ->nullable()
                ->constrained()
                ->references('id')
                ->on('users')
                ->onUpdate('cascade')
                ->onDelete('cascade');
            $table->boolean('is_active')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clearance');
    }
};
