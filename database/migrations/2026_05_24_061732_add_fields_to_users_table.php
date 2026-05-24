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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 50)->unique()->nullable;
            $table->enum('jeniskelamin', ['Laki-laki', 'Perempuan'])->nullable;
            $table->text('alamat')->nullable;
            $table->string('notelepon', 20)->nullable;
            $table->enum('role', ['Masyarakat', 'Petugas', 'Admin'])->default('Masyarakat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nik',
                'jeniskelamin',
                'alamat',
                'notelepon',
                'role'
            ]);
        });
    }
};
