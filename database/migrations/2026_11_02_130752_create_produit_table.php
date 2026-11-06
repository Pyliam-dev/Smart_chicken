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
        Schema::create('produit', function (Blueprint $table) {
            $table->increments("id_produit");
            $table->string("label_produit",50)->unique();
            $table->string("description_produit",50);
            $table->enum("type_produit", ["OEUF", "POULET", "NUTRITION", "DECHET"])->default("POULET");
            $table->string("quantite_produit",40);
            $table->string("prix_produit",50);
            $table->unsignedInteger("id_user");
            $table->unsignedInteger("id_bloc");
            $table->foreign("id_user")->references("id_user")->on("user")->onDelete("cascade");
            $table->foreign("id_bloc")->references("id_bloc")->on("bloc")->onDelete("cascade");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produit');
    }
};
