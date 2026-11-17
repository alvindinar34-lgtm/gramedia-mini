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
        Schema::table('subscription_package_users', function (Blueprint $table) {
            // Mengubah kolom expired_date agar boleh kosong (nullable)
            // Pastikan Anda menyesuaikan tipe data (dateTime, date, atau timestamp) 
            // dengan tipe data asli yang ada di database Anda saat ini.
            $table->dateTime('expired_date')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_package_users', function (Blueprint $table) {
            // Mengembalikan ke kondisi semula (tidak boleh null) jika migrasi di-rollback
            $table->dateTime('expired_date')->nullable(false)->change();
        });
    }
};

?>