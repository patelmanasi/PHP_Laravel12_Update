<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('update_histories', function (Blueprint $table) {

            $table->id();

            $table->string('old_version');

            $table->string('new_version');

            $table->string('status');

            $table->integer('duration')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('update_histories');
    }
};

