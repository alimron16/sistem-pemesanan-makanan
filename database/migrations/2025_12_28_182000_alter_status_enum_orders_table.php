<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah enum status orders, tambahkan 'dikirim' dan 'settled'
        DB::statement("ALTER TABLE orders MODIFY status ENUM('draft','unpaid','paid','dikirim','settled','cancelled','completed') DEFAULT 'draft'");
    }

    public function down(): void
    {
        // Kembalikan enum status orders ke semula
        DB::statement("ALTER TABLE orders MODIFY status ENUM('draft','unpaid','paid','cancelled','completed') DEFAULT 'draft'");
    }
};
