<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // 1. Naye Columns Add karein
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->decimal('debit_amount', 15, 2)->default(0)->after('account_id');
            $table->decimal('credit_amount', 15, 2)->default(0)->after('debit_amount');
        });

        // 2. Purana Data Naye Columns Mein Transfer karein (Bina data loss kiye)
        // Deposit (Paise aana) -> Debit Amount
        \DB::table('bank_transactions')->where('type', 'deposit')->update([
            'debit_amount' => \DB::raw('amount')
        ]);

        // Withdrawal (Paise jana) -> Credit Amount
        \DB::table('bank_transactions')->where('type', 'withdrawal')->update([
            'credit_amount' => \DB::raw('amount')
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_transactions', function (Blueprint $table) {
            //
        });
    }
};
