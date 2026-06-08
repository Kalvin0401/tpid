<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::table('users', function (Blueprint $table) {

        if (!Schema::hasColumn('users', 'role')) {
            $table->string('role')
                  ->default('user')
                  ->after('password');
        }

        if (!Schema::hasColumn('users', 'kecamatan_id')) {
            $table->foreignId('kecamatan_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();
        }

    });
}

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['kecamatan_id']);
            $table->dropColumn('kecamatan_id');
            $table->dropColumn('role');
        });
    }
};
