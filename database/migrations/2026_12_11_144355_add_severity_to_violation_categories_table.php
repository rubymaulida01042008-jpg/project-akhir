<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom severity sudah tersedia.
    }

    public function down(): void
    {
        // Tidak perlu menghapus kolom severity.
    }
};