#!/bin/bash

echo "🚀 Test de l'Application IBAM - Réclamations"
echo "============================================="

# Vérifier que Laravel fonctionne
echo "📋 Vérification de Laravel..."
php artisan --version

# Vérifier la base de données
echo "🗄️ Vérification de la base de données..."
php artisan migrate:status

# Vérifier les utilisateurs créés
echo "👥 Vérification des utilisateurs..."
php artisan tinker --execute="
echo 'Utilisateurs créés:';
App\Models\User::all(['name', 'email', 'type'])->each(function(\$user) {
    echo \$user->name . ' (' . \$user->email . ') - ' . \$user->type;
});
"

# Vérifier les filières et matières
echo "📚 Vérification des filières et matières..."
php artisan tinker --execute="
echo 'Filières:';
App\Models\Filiere::with('matieres')->get()->each(function(\$filiere) {
    echo \$filiere->nom . ' (' . \$filiere->code . ') - ' . \$filiere->matieres->count() . ' matières';
});
"

# Lancer le serveur
echo "🌐 Lancement du serveur de développement..."
echo "L'application sera accessible sur http://localhost:8000"
echo ""
echo "Comptes de test :"
echo "- Étudiant: etudiant@ibam.edu / password"
echo "- Enseignant: enseignant@ibam.edu / password"
echo "- Scolarité: scolarite@ibam.edu / password"
echo "- Directeur Académique: da@ibam.edu / password"
echo ""

php artisan serve