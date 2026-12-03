<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->dateTime('invoice_date');
            $table->dateTime('due_date')->nullable();
            $table->string('sales_order_no')->nullable();
            $table->string('delivery_note_no')->nullable();
            $table->unsignedBigInteger('customer_id');
            $table->decimal('overall_discount');
            $table->decimal('grand_total');
            $table->integer('status')->default(0); // 0 => active 1=> converted 2 => expired
            $table->integer('rate_option'); // 0 => Tax Exclusive, 1 => Tax Inclusive 
            $table->integer('discount_option'); // 0 => Flat Rate, 1 => Percentage 
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('currency_id');
            $table->unsignedBigInteger('payment_term_id')->nullable();
            $table->text('client_notes')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales_invoices');
    }
}
