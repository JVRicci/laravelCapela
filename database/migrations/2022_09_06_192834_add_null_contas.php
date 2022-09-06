<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contas', function (Blueprint $table) {

            $table->string('descricao')->nullable()->change();
            $table->string('valor')->nullable()->change();
            $table->string('categoria')->nullable()->change();
            $table->string('fornecedor')->nullable()->change();
            $table->string('vencimento')->nullable()->change();
            $table->string('responsavel')->nullable()->change();
            $table->date('pagamento')->nullable()->change();
            $table->string('formaPagamento')->nullable()->change();
            $table->string('estado')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contas', function (Blueprint $table) {
            //
        });
    }
};
