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
        Schema::create('sap_item_products', function (Blueprint $table) {
            $table->id();
            $table->string('ItemCode')->nullable();
            $table->string('ItemName')->nullable();
            $table->string('FrgnName')->nullable();
            $table->integer('ItmsGrpCod')->nullable();
            $table->string('SUom')->nullable();
            $table->string('IUom')->nullable();
            $table->string('VatGourpSa')->nullable();
            $table->string('InvntItem')->nullable();
            $table->float('OnHand')->nullable();
            $table->float('IsCommited')->nullable();
            $table->float('OnOrder')->nullable();
            $table->string('DfltWH')->nullable();
            $table->string('CardCode')->nullable();
            $table->string('BuyUnitMsr')->nullable();
            $table->float('NumInBuy')->nullable();
            $table->float('LstEvlPric')->nullable();
            $table->string('SalUnitMsr')->nullable();
            $table->float('NumInSale')->nullable();
            $table->float('Consig')->nullable();
            $table->float('LastPurPrc')->nullable();
            $table->integer('FirmCode')->nullable();
            $table->string('VatGroupPu')->nullable();
            $table->float('AvgPrice')->nullable();
            $table->integer('DocEntry')->nullable();
            $table->float('StockValue')->nullable();
            $table->integer('PriceUnit')->nullable();
            $table->string('InvntryUom')->nullable();
            $table->integer('Series')->nullable();
            $table->string('U_SOL_KODLAM')->nullable();
            $table->timestamp('CreateDate_SAP')->nullable();
            $table->timestamp('UpdateDate_SAP')->nullable();
            $table->string('frozenFor')->nullable();
            $table->string('WhsCode')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sap_item_products');
    }
};