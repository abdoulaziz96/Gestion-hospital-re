<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
       Schema::create('dossiers', function (Blueprint $table) {
    $table->id();

    $table->unsignedBigInteger('patient_id');
    $table->unsignedBigInteger('medecin_id');
    $table->unsignedBigInteger('consultation_id')->nullable(); // obligatoire si set null

    $table->text('consultation')->nullable();
    $table->text('prescription')->nullable();
    $table->text('examen')->nullable();
    $table->text('traitement')->nullable();

     $table->enum('etat', ['ouvert', 'fermé', 'en_cours', 'archivé'])
                  ->default('ouvert');
                  
            $table->json('resultats_examens')->nullable();
            $table->text('observations')->nullable();

    $table->timestamps();

    // Foreign keys
    $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
    $table->foreign('medecin_id')->references('id')->on('medecins')->onDelete('cascade');
    $table->foreign('consultation_id')->references('id')->on('consultations')->onDelete('set null');
});

    }

    public function down()
    {
           Schema::table('dossiers', function (Blueprint $table) {
            $table->dropColumn(['etat', 'resultats_examens']);
        });
    }
};
