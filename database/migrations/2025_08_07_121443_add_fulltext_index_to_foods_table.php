<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            // Tambahkan FULLTEXT index ke kolom 'name' dan 'description'
            $table->fulltext(['name', 'description']);
        });
    }

    public function down(): void
    {
        Schema::table('foods', function (Blueprint $table) {
            // Hapus FULLTEXT index jika rollback
            $table->dropIndex(['name', 'description']);
        });
    }
};