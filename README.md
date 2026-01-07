# Application de Dématérialisation des Réclamations - IBAM

## 📋 Description

Application web Laravel pour la gestion des demandes de réclamations de notes à l'IBAM (Institut). L'application respecte strictement le processus métier défini et permet aux étudiants de déposer des réclamations qui sont ensuite traitées par la scolarité, le directeur académique et les enseignants.

## 🏗️ Architecture

### Acteurs du Système
- **Étudiant** : Crée et dépose des demandes de réclamation
- **Scolarité** : Vérifie la recevabilité des demandes
- **Directeur Académique** : Impute les demandes aux enseignants
- **Enseignant** : Traite les demandes qui lui sont imputées

### Workflow Métier
1. L'étudiant rédige et dépose sa demande
2. La scolarité vérifie la recevabilité
3. Si recevable → transmission au D.A
4. Le D.A impute la demande à l'enseignant concerné
5. L'enseignant traite la demande (valide/rejette)
6. Retour vers la scolarité pour correction de note si validée
7. Information de l'étudiant sur le résultat

## 🛠️ Technologies Utilisées

- **Framework** : Laravel 11
- **Base de données** : SQLite (par défaut)
- **Authentification** : Laravel Auth + Spatie Permission
- **Frontend** : Bootstrap 5 + Font Awesome
- **Gestion des rôles** : Spatie Laravel Permission

## 📦 Installation

### Prérequis
- PHP 8.2+
- Composer
- Node.js (optionnel)

### Étapes d'installation

1. **Cloner le projet** (si applicable)
```bash
git clone [url-du-repo]
cd reclama
```

2. **Installer les dépendances**
```bash
composer install
```

3. **Configuration de l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Base de données**
```bash
php artisan migrate:fresh --seed
```

5. **Lancer le serveur**
```bash
php artisan serve
```

L'application sera accessible sur `http://localhost:8000`

## 👥 Comptes de Test

| Rôle | Email | Mot de passe | Description |
|------|-------|--------------|-------------|
| Étudiant | etudiant@ibam.edu | password | Jean Kouassi - L3 Informatique |
| Enseignant | enseignant@ibam.edu | password | Prof. Martin Dupont |
| Scolarité | scolarite@ibam.edu | password | Service Scolarité |
| Directeur Académique | da@ibam.edu | password | Administrateur système |

## 🗄️ Structure de la Base de Données

### Tables Principales
- `users` : Utilisateurs du système
- `etudiants` : Profils étudiants
- `enseignants` : Profils enseignants
- `filieres` : Filières d'étude
- `matieres` : Matières par filière
- `demandes` : Demandes de réclamation
- `historique_demandes` : Historique des actions

### Statuts des Demandes
- `brouillon` : En cours de rédaction
- `deposee` : Déposée à la scolarité
- `en_verification` : En cours de vérification
- `recevable` : Acceptée par la scolarité
- `non_recevable` : Rejetée par la scolarité
- `imputee_enseignant` : Imputée à l'enseignant
- `traitee_enseignant` : Traitée par l'enseignant
- `validee` : Validée par l'enseignant
- `non_validee` : Rejetée par l'enseignant
- `note_corrigee` : Note corrigée
- `terminee` : Processus terminé

## 🔐 Système d'Autorisation

### Rôles et Permissions
- **Étudiant** : Créer, modifier, déposer et consulter ses demandes
- **Scolarité** : Vérifier, rejeter, transmettre les demandes et corriger les notes
- **Enseignant** : Traiter les demandes qui lui sont imputées
- **Directeur Académique** : Accès complet, gestion des utilisateurs, statistiques

### Middleware
- `CheckUserType` : Vérifie le type d'utilisateur pour l'accès aux routes

## 📁 Structure du Code

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/AuthController.php
│   │   ├── DashboardController.php
│   │   ├── Etudiant/DemandeController.php
│   │   ├── Scolarite/DemandeController.php
│   │   ├── Enseignant/DemandeController.php
│   │   └── Admin/DemandeController.php
│   ├── Middleware/CheckUserType.php
│   └── Policies/DemandePolicy.php
├── Models/
│   ├── User.php
│   ├── Etudiant.php
│   ├── Enseignant.php
│   ├── Filiere.php
│   ├── Matiere.php
│   ├── Demande.php
│   └── HistoriqueDemande.php
```

## 🎯 Fonctionnalités Implémentées

### ✅ Étudiant
- [x] Authentification
- [x] Dashboard avec statistiques
- [x] Création de demandes
- [x] Modification des demandes (brouillon uniquement)
- [x] Dépôt des demandes
- [x] Consultation de l'historique

### ✅ Scolarité
- [x] Dashboard avec demandes en attente
- [x] Vérification des demandes
- [x] Rejet des demandes non recevables
- [x] Transmission au D.A

### ✅ Enseignant
- [x] Dashboard avec demandes imputées
- [x] Traitement des demandes
- [x] Validation/Rejet avec commentaires

### ✅ Directeur Académique
- [x] Vue d'ensemble du système
- [x] Imputation aux enseignants
- [x] Gestion des utilisateurs
- [x] Statistiques globales

## 🚀 Fonctionnalités à Développer

### 📋 Phase 2
- [ ] Interface complète pour la scolarité
- [ ] Interface complète pour les enseignants
- [ ] Interface complète pour le D.A
- [ ] Système de notifications
- [ ] Export des données
- [ ] Rapports avancés
- [ ] API REST

### 🎨 Améliorations UI/UX
- [ ] Interface responsive optimisée
- [ ] Thème sombre
- [ ] Notifications en temps réel
- [ ] Graphiques et tableaux de bord avancés

## 🔧 Commandes Utiles

```bash
# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Créer un nouvel utilisateur
php artisan tinker
>>> User::factory()->create(['email' => 'test@example.com'])

# Voir les routes
php artisan route:list
```

## 📝 Notes de Développement

- L'application utilise SQLite par défaut pour simplifier le déploiement
- Les seeders créent des données de test complètes
- Le système de permissions est basé sur Spatie Laravel Permission
- L'historique des actions est automatiquement enregistré
- Les vues utilisent Bootstrap 5 pour un design moderne et responsive

## 🤝 Contribution

Pour contribuer au projet :
1. Fork le repository
2. Créer une branche feature
3. Commiter les changements
4. Pousser vers la branche
5. Créer une Pull Request

## 📄 Licence

Ce projet est développé pour l'IBAM dans le cadre de la dématérialisation des processus académiques.