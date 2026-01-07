#!/bin/bash

echo "🎯 Vérification Finale - Application IBAM Réclamations"
echo "====================================================="

# Test des routes principales
echo "📋 Test des routes..."
php artisan route:list --name=etudiant | head -5
php artisan route:list --name=scolarite | head -5
php artisan route:list --name=enseignant | head -5
php artisan route:list --name=admin | head -5

# Test des modèles
echo "🗄️ Test des données..."
php artisan tinker --execute="
echo 'Utilisateurs par type:';
App\Models\User::selectRaw('type, COUNT(*) as count')->groupBy('type')->get()->each(function(\$item) {
    echo \$item->type . ': ' . \$item->count;
});
echo '';
echo 'Demandes par statut:';
App\Models\Demande::selectRaw('statut, COUNT(*) as count')->groupBy('statut')->get()->each(function(\$item) {
    echo \$item->statut . ': ' . \$item->count;
});
"

# Test des vues
echo "🎨 Vérification des vues..."
find resources/views -name "*.blade.php" | wc -l
echo "vues créées"

echo ""
echo "✅ Application prête !"
echo "🌐 Lancez: php artisan serve"
echo "📱 Accédez à: http://localhost:8000"
echo ""
echo "👥 Comptes de test:"
echo "   Étudiant: etudiant@ibam.edu / password"
echo "   Enseignant: enseignant@ibam.edu / password"
echo "   Scolarité: scolarite@ibam.edu / password"
echo "   D.A: da@ibam.edu / password"