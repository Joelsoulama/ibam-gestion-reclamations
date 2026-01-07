# Documentation Technique - Application IBAM Réclamations

## 🏗️ Architecture Technique

### Structure MVC Laravel
```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/AuthController.php          # Authentification
│   │   ├── DashboardController.php          # Dashboards par rôle
│   │   ├── Etudiant/DemandeController.php   # CRUD demandes étudiants
│   │   ├── Scolarite/DemandeController.php  # Gestion scolarité
│   │   ├── Enseignant/DemandeController.php # Traitement enseignants
│   │   └── Admin/DemandeController.php      # Administration D.A
│   ├── Middleware/
│   │   └── CheckUserType.php               # Vérification type utilisateur
│   └── Policies/
│       └── DemandePolicy.php               # Autorisations
├── Models/
│   ├── User.php                            # Utilisateurs + rôles
│   ├── Etudiant.php                        # Profils étudiants
│   ├── Enseignant.php                      # Profils enseignants
│   ├── Filiere.php                         # Filières d'étude
│   ├── Matiere.php                         # Matières par filière
│   ├── Demande.php                         # Demandes de réclamation
│   └── HistoriqueDemande.php               # Traçabilité
```

### Base de Données (SQLite)
```sql
-- Utilisateurs avec types et rôles
users (id, name, email, password, type, telephone, is_active)

-- Profils métier
etudiants (id, user_id, numero_etudiant, prenom, nom, niveau, filiere_id, annee_academique)
enseignants (id, user_id, numero_enseignant, prenom, nom, grade, specialite)

-- Données académiques
filieres (id, nom, code, description, is_active)
matieres (id, nom, code, filiere_id, coefficient, is_active)

-- Workflow des demandes
demandes (id, numero_demande, objet, motif, justification, statut, etudiant_id, matiere_id, enseignant_id, ancienne_note, nouvelle_note, commentaires...)
historique_demandes (id, demande_id, user_id, action, statut_precedent, nouveau_statut, commentaire)

-- Permissions Spatie
roles, permissions, model_has_roles, model_has_permissions, role_has_permissions
```

## 🔄 Workflow Métier Implémenté

### États des Demandes
1. **brouillon** → Création par l'étudiant
2. **deposee** → Dépôt à la scolarité
3. **en_verification** → Vérification scolarité
4. **recevable** / **non_recevable** → Décision scolarité
5. **imputee_enseignant** → Assignation par D.A
6. **traitee_enseignant** → Traitement enseignant
7. **validee** / **non_validee** → Décision enseignant
8. **note_corrigee** → Correction par scolarité
9. **terminee** → Processus finalisé

### Transitions Autorisées
```php
// Étudiant
brouillon → deposee (via deposer())

// Scolarité  
deposee → en_verification → recevable|non_recevable
validee → note_corrigee → terminee

// Directeur Académique
recevable → imputee_enseignant (via imputer())

// Enseignant
imputee_enseignant → traitee_enseignant → validee|non_validee
```

## 🔐 Système d'Autorisation

### Rôles Spatie Permission
- **etudiant** : CRUD ses demandes, consultation
- **enseignant** : Traitement demandes imputées
- **scolarite** : Vérification, correction notes
- **directeur_academique** : Accès complet, gestion

### Policies Laravel
```php
DemandePolicy:
- view() : Propriétaire ou acteur concerné
- update() : Étudiant propriétaire si modifiable
- traiter() : Enseignant assigné
- verifier() : Scolarité
- imputer() : Directeur Académique
```

### Middleware Personnalisé
```php
CheckUserType : Vérifie type utilisateur + compte actif
```

## 🎯 Fonctionnalités Clés

### Étudiant
- ✅ Dashboard avec statistiques personnelles
- ✅ CRUD demandes (création, modification, consultation)
- ✅ Dépôt des demandes (transition brouillon → deposee)
- ✅ Suivi temps réel du statut
- ✅ Historique complet des actions

### Scolarité
- ✅ Dashboard avec demandes en attente
- ✅ Vérification recevabilité
- ✅ Rejet avec commentaires
- ✅ Transmission au D.A
- ✅ Correction des notes validées
- ✅ Information finale à l'étudiant

### Enseignant
- ✅ Dashboard avec demandes assignées
- ✅ Consultation détaillée des demandes
- ✅ Traitement : validation/rejet + commentaires
- ✅ Proposition nouvelle note si validée

### Directeur Académique
- ✅ Vue d'ensemble complète du système
- ✅ Imputation aux enseignants
- ✅ Statistiques globales
- ✅ Gestion des utilisateurs (à compléter)

## 🛠️ Technologies & Packages

### Core Laravel 11
- **Eloquent ORM** : Relations, scopes, mutators
- **Blade Templates** : Vues avec héritage
- **Middleware** : Authentification + autorisation
- **Policies** : Contrôle d'accès granulaire
- **Migrations** : Versioning base de données
- **Seeders** : Données de test

### Packages Externes
- **Spatie Laravel Permission** : Gestion rôles/permissions
- **Bootstrap 5** : Framework CSS responsive
- **Font Awesome** : Icônes

### Base de Données
- **SQLite** : Base légère pour développement
- **Relations Eloquent** : hasMany, belongsTo, avec contraintes
- **Soft Deletes** : Non implémenté (pas requis)

## 🚀 Déploiement & Configuration

### Prérequis Serveur
```bash
PHP >= 8.2
Extensions : sqlite3, mbstring, openssl, tokenizer, xml, ctype, json
Composer
```

### Installation Production
```bash
# Clone et dépendances
git clone [repo] && cd reclama
composer install --optimize-autoloader --no-dev

# Configuration
cp .env.example .env
php artisan key:generate

# Base de données
php artisan migrate --force
php artisan db:seed --force

# Optimisations
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Sécurité
- ✅ CSRF Protection activé
- ✅ Validation des entrées
- ✅ Autorisation par policies
- ✅ Hashage des mots de passe
- ✅ Sessions sécurisées
- ⚠️ HTTPS recommandé en production

## 📊 Monitoring & Logs

### Logs Laravel
```bash
storage/logs/laravel.log  # Erreurs application
```

### Métriques Importantes
- Nombre de demandes par statut
- Temps de traitement moyen
- Taux de validation/rejet
- Activité par utilisateur

## 🔧 Maintenance

### Commandes Utiles
```bash
# Reset complet
php artisan migrate:fresh --seed

# Cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Debug
php artisan route:list
php artisan tinker
```

### Sauvegarde
```bash
# Base SQLite
cp database/database.sqlite backup/database_$(date +%Y%m%d).sqlite

# Fichiers uploads (si implémenté)
tar -czf backup/storage_$(date +%Y%m%d).tar.gz storage/app/public
```

## 🎯 Roadmap Technique

### Phase 2 - Améliorations
- [ ] API REST pour mobile
- [ ] Notifications temps réel (WebSockets)
- [ ] Upload de pièces jointes
- [ ] Export PDF des demandes
- [ ] Rapports avancés avec graphiques
- [ ] Tests automatisés (PHPUnit)
- [ ] CI/CD Pipeline

### Phase 3 - Évolutions
- [ ] Multi-établissement
- [ ] Workflow configurable
- [ ] Intégration LDAP/SSO
- [ ] Application mobile
- [ ] Analytics avancées