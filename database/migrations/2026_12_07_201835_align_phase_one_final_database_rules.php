
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Kapasitas NULL berarti tanpa batas.
        Schema::table('daily_capacities', function (Blueprint $table) {
            $table->unsignedInteger('capacity_max')
                ->nullable()
                ->default(null)
                ->change();
        });

        // 2. Batas voucher per pelanggan.
        // Default 1, sedangkan NULL berarti tanpa batas.
        Schema::table('vouchers', function (Blueprint $table) {
            $table->unsignedInteger('per_customer_limit')
                ->nullable()
                ->default(1)
                ->change();
        });

        // 3. Tambahkan metode pembayaran dan batas waktu pembayaran.
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('payment_method', [
                'bank_transfer',
                'e_wallet',
                'cod',
            ])->after('dp_percentage');

            $table->timestamp('payment_due_at')
                ->nullable()
                ->after('payment_method');

            $table->index(
                ['status', 'payment_due_at'],
                'orders_status_payment_due_at_index'
            );
        });

        // 4. Tambahkan jejak pelepasan voucher.
        Schema::table('voucher_usages', function (Blueprint $table) {
            $table->timestamp('released_at')
                ->nullable()
                ->after('used_at');

            $table->index(
                ['voucher_id', 'customer_id', 'released_at'],
                'voucher_usages_active_customer_index'
            );
        });
    }

    public function down(): void
    {
        // Kembalikan struktur orders.
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_status_payment_due_at_index');
            $table->dropColumn(['payment_due_at', 'payment_method']);
        });

        // Kembalikan struktur voucher_usages.
        Schema::table('voucher_usages', function (Blueprint $table) {
            $table->dropIndex('voucher_usages_active_customer_index');
            $table->dropColumn('released_at');
        });

        // Kembalikan NULL menjadi 0 karena struktur sebelumnya
        // tidak mengizinkan capacity_max bernilai NULL.
        DB::table('daily_capacities')
            ->whereNull('capacity_max')
            ->update(['capacity_max' => 0]);

        Schema::table('daily_capacities', function (Blueprint $table) {
            $table->unsignedInteger('capacity_max')
                ->default(0)
                ->nullable(false)
                ->change();
        });

        // Kembalikan default voucher ke kondisi sebelumnya.
        Schema::table('vouchers', function (Blueprint $table) {
            $table->unsignedInteger('per_customer_limit')
                ->nullable()
                ->default(null)
                ->change();
        });
    }
};
