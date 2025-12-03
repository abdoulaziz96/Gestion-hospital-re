<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id(); // id_patient
            $table->string('nom');
            $table->string('prenom')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable()->unique();
            $table->integer('age')->nullable();
            $table->foreignId('salle_id')->nullable()->constrained('salles')->nullOnDelete();
            // ne pas stocker id_dossier ici ; on lira les dossiers liés via relation
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('patients');
    }
};
