<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('client', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('particulier'); // particulier ou entreprise
            $table->string('nom');
            $table->string('email')->unique();
            $table->string('telephone')->nullable();
            $table->string('adresse_facturation');
            $table->string('ville_facturation');
            $table->string('code_postal_facturation')->nullable();
            $table->string('pays_facturation');
            $table->string('adresse_livraison')->nullable();
            $table->string('ville_livraison')->nullable();
            $table->string('code_postal_livraison')->nullable();
            $table->string('pays_livraison')->nullable();
            $table->string('numero_ifu')->nullable();
            $table->string('numero_tva')->nullable();
            $table->string('devise', 3)->default('XOF'); // ex: XOF, EUR, USD
            $table->integer('delai_paiement')->default(0); // en jours (0 = immédiat)
            $table->string('mode_paiement_prefere')->nullable(); // virement, carte, espèces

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
        Schema::dropIfExists('client');
    }
}
