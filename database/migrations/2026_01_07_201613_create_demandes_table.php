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
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_demande')->unique();
            $table->string('objet');
            $table->text('motif');
            $table->text('justification');
            $table->enum('statut', [
                'brouillon',
                'deposee',
                'en_verification',
                'recevable',
                'non_recevable',
                'imputee_enseignant',
                'traitee_enseignant',
                'validee',
                'non_validee',
                'note_corrigee',
                'terminee'
            ])->default('brouillon');
            $table->foreignId('etudiant_id')->constrained('etudiants')->onDelete('cascade');
            $table->foreignId('matiere_id')->constrained('matieres')->onDelete('cascade');
            $table->foreignId('enseignant_id')->nullable()->constrained('enseignants')->onDelete('set null');
            $table->decimal('ancienne_note', 4, 2)->nullable();
            $table->decimal('nouvelle_note', 4, 2)->nullable();
            $table->text('commentaire_scolarite')->nullable();
            $table->text('commentaire_enseignant')->nullable();
            $table->text('commentaire_da')->nullable();
            $table->timestamp('date_depot')->nullable();
            $table->timestamp('date_traitement')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
