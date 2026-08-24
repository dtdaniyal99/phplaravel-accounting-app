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
        Schema::table('bank_transactions', function (Blueprint $table) {
            // Purane amount aur type columns ko delete kar rahe hain
            $table->dropColumn(['amount', 'type']);
        });
    }

    public function down()
    {
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0);
            $table->enum('type', ['deposit', 'withdrawal'])->default('deposit');
        });
    }
};
