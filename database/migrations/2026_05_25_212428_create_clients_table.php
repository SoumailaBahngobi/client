<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('nom');
            $table->string('email')->unique();
            $table->string('telephone');
            $table->text('adresse_facturation');
            $table->string('ville_facturation');
            $table->string('code_postal_facturation');
            $table->string('pays_facturation');
            $table->text('adresse_livraison')->nullable();
            $table->string('ville_livraison')->nullable();
            $table->string('code_postal_livraison')->nullable();
            $table->string('pays_livraison')->nullable();
            $table->string('numero_ifu')->nullable();
            $table->string('numero_tva')->nullable();
            $table->string('devise')->default('XOF');
            $table->integer('delai_paiement')->default(30);
            $table->string('mode_paiement_prefere')->nullable();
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
        Schema::dropIfExists('clients');
    }
}
