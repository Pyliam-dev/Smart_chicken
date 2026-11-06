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
        Schema::create('commande', function (Blueprint $table) {
            $table->increments("id_commande");
            $table->dateTime("date_commande");
            $table->enum("statut_commande", ["EN COURS", "LIVREE", "ANNULEE"])->default("EN COURS");
            $table->Decimal("total_commande", 10, 2);
            $table->unsignedInteger("id_user");
            $table->foreign("id_user")->references("id_user")->on("user")->onDelete("cascade");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commande');
    }
};
