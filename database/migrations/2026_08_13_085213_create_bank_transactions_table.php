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
        Schema::create('bank_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_no')->nullable();
            $table->date('date');
            
            // Kis bank account ka transaction hai (HBL, UBL etc.)
            $table->foreignId('bank_account_id')->constrained('accounts')->onDelete('cascade');
            
            // Dusri party kaun hai (Customer ya Supplier)
            $table->foreignId('account_id')->constrained('accounts')->onDelete('cascade');
            
            $table->enum('type', ['deposit', 'withdrawal']); // Deposit = Aaya, Withdrawal = Gaya
            $table->decimal('amount', 15, 2);
            $table->string('cheque_no')->nullable(); // Bank book ke liye zaroori
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_transactions');
    }
};
