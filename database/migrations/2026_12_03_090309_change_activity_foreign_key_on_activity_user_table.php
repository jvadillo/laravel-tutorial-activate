<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Al borrar una actividad deben borrarse también sus inscripciones.
 * Con restrictOnDelete(), MySQL impediría borrar cualquier actividad con inscritos.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('activity_user', function (Blueprint $table) {
            $table->dropForeign(['activity_id']);
            $table->foreign('activity_id')->references('id')->on('activities')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activity_user', function (Blueprint $table) {
            $table->dropForeign(['activity_id']);
            $table->foreign('activity_id')->references('id')->on('activities')->restrictOnDelete();
        });
    }
};
