# Politique de Sécurité - Plateforme IBAM
## Système de Gestion des Réclamations

**Version :** 1.0  
**Date :** Janvier 2026  
**Classification :** Confidentiel IBAM

---

## 🎯 Objectifs de Sécurité

### Mission
Protéger les données académiques sensibles, garantir l'intégrité du processus de réclamation et assurer la confidentialité des informations étudiants/enseignants.

### Principes Fondamentaux
- **Confidentialité** - Accès restreint aux données autorisées
- **Intégrité** - Protection contre la modification non autorisée
- **Disponibilité** - Service accessible aux utilisateurs légitimes
- **Traçabilité** - Audit complet des actions utilisateurs

---

## 🔐 Authentification & Contrôle d'Accès

### Système d'Authentification
- **Mécanisme** : Laravel Auth avec sessions sécurisées
- **Stockage mots de passe** : Hash bcrypt (12 rounds minimum)
- **Sessions** : Stockage base de données, expiration 120 minutes
- **Protection** : CSRF tokens sur tous les formulaires

### Politique des Mots de Passe
```
Exigences minimales :
- Longueur : 8 caractères minimum
- Complexité : Lettres, chiffres recommandés
- Expiration : 90 jours (production)
- Historique : 5 derniers mots de passe interdits
- Tentatives : 5 échecs = verrouillage 15 minutes
```

### Gestion des Sessions
- **Durée de vie** : 2 heures d'inactivité
- **Régénération** : À chaque connexion
- **Invalidation** : Déconnexion automatique
- **Stockage** : Base de données chiffrée

---

## 👥 Contrôle d'Accès Basé sur les Rôles (RBAC)

### Matrice des Permissions

| Ressource | Étudiant | Enseignant | Scolarité | Directeur Académique |
|-----------|----------|------------|-----------|---------------------|
| **Demandes Personnelles** | CRUD | Lecture | Lecture | Lecture |
| **Demandes Imputées** | - | CRUD | - | Lecture |
| **Toutes Demandes** | - | - | Lecture/Modification | CRUD |
| **Utilisateurs** | - | - | - | CRUD |
| **Statistiques** | Personnelles | Personnelles | Globales | Complètes |
| **Configuration** | - | - | - | CRUD |

### Règles d'Autorisation
- **Étudiant** : Accès uniquement à ses propres demandes
- **Enseignant** : Traitement des demandes qui lui sont imputées
- **Scolarité** : Gestion du workflow, correction des notes
- **Directeur Académique** : Accès administrateur complet

### Implémentation Technique
```php
// Middleware de vérification
CheckUserType::class

// Policies Laravel
DemandePolicy::class
- view() : Contrôle lecture
- update() : Contrôle modification
- traiter() : Contrôle traitement
```

---

## 🛡️ Protection des Données

### Classification des Données

#### **Données Hautement Sensibles**
- Mots de passe (hashés)
- Notes académiques
- Commentaires d'évaluation
- Informations personnelles étudiants

#### **Données Sensibles**
- Demandes de réclamation
- Historique des actions
- Correspondances internes

#### **Données Publiques**
- Noms des filières
- Codes matières
- Statuts génériques

### Chiffrement
- **En transit** : HTTPS/TLS 1.3 obligatoire
- **Au repos** : Base de données avec chiffrement
- **Sessions** : Chiffrement Laravel natif
- **Cookies** : Secure, HttpOnly, SameSite

### Anonymisation
- **Logs** : Pas d'informations personnelles
- **Erreurs** : Messages génériques en production
- **Audit** : Identifiants utilisateurs uniquement

---

## 🔍 Validation & Sanitisation

### Validation des Entrées
```php
// Règles de validation strictes
'email' => 'required|email|max:255'
'motif' => 'required|string|max:1000'
'note' => 'numeric|min:0|max:20'
'statut' => 'in:brouillon,deposee,recevable'
```

### Protection XSS
- **Échappement automatique** : Blade templates
- **Validation HTML** : Pas de balises autorisées
- **CSP Headers** : Content Security Policy

### Protection Injection SQL
- **Eloquent ORM** : Requêtes préparées automatiques
- **Paramètres liés** : Pas de concaténation SQL
- **Validation types** : Contrôle strict des données

---

## 📊 Audit & Traçabilité

### Journalisation des Événements

#### **Événements Critiques** (Niveau CRITICAL)
- Connexions administrateur
- Modifications de permissions
- Accès aux données sensibles
- Tentatives d'intrusion

#### **Événements Importants** (Niveau WARNING)
- Échecs de connexion répétés
- Modifications de données
- Actions privilégiées

#### **Événements Normaux** (Niveau INFO)
- Connexions utilisateurs
- Actions CRUD standard
- Workflow des demandes

### Historique Automatique
```php
// Traçabilité complète
HistoriqueDemande::create([
    'demande_id' => $demande->id,
    'user_id' => $user->id,
    'action' => 'Changement de statut',
    'statut_precedent' => $ancienStatut,
    'nouveau_statut' => $nouveauStatut,
    'commentaire' => $commentaire,
    'created_at' => now()
]);
```

### Rétention des Logs
- **Durée** : 2 ans minimum
- **Archivage** : Compression après 6 mois
- **Accès** : Administrateurs uniquement
- **Intégrité** : Checksums de vérification

---

## 🚨 Gestion des Incidents

### Classification des Incidents

#### **Critique** (P1)
- Compromission de données
- Accès non autorisé administrateur
- Indisponibilité totale du service

#### **Majeur** (P2)
- Tentatives d'intrusion détectées
- Dysfonctionnement authentification
- Perte de données partielles

#### **Mineur** (P3)
- Erreurs applicatives
- Performance dégradée
- Problèmes d'interface

### Procédure de Réponse
1. **Détection** : Monitoring automatique + signalement
2. **Évaluation** : Classification et impact
3. **Containment** : Isolation de la menace
4. **Investigation** : Analyse forensique
5. **Récupération** : Restauration du service
6. **Post-incident** : Rapport et améliorations

### Contacts d'Urgence
- **Administrateur Système** : admin@ibam.edu
- **Responsable Sécurité** : security@ibam.edu
- **Direction IT** : it-director@ibam.edu

---

## 🔒 Sécurité Infrastructure

### Serveur Web
```nginx
# Configuration Nginx sécurisée
server {
    listen 443 ssl http2;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers ECDHE-RSA-AES256-GCM-SHA512:DHE-RSA-AES256-GCM-SHA512;
    
    # Headers de sécurité
    add_header X-Frame-Options DENY;
    add_header X-Content-Type-Options nosniff;
    add_header X-XSS-Protection "1; mode=block";
    add_header Strict-Transport-Security "max-age=31536000";
}
```

### Base de Données
- **Accès** : Utilisateur dédié avec privilèges minimaux
- **Réseau** : Connexions locales uniquement
- **Sauvegarde** : Chiffrement des backups
- **Monitoring** : Surveillance des requêtes suspectes

### Système d'Exploitation
- **Mises à jour** : Patches de sécurité automatiques
- **Firewall** : Ports 80/443 uniquement ouverts
- **Antivirus** : Scan temps réel activé
- **Monitoring** : Surveillance des processus

---

## 📋 Conformité & Réglementation

### Réglementation Applicable
- **RGPD** : Protection des données personnelles
- **Loi Informatique et Libertés** : Traitement des données
- **Réglementation IBAM** : Politiques internes

### Droits des Utilisateurs
- **Accès** : Consultation de ses données personnelles
- **Rectification** : Correction des informations erronées
- **Suppression** : Effacement après fin d'études
- **Portabilité** : Export des données personnelles

### Conservation des Données
- **Données étudiants** : 5 ans après fin d'études
- **Réclamations** : 3 ans après résolution
- **Logs système** : 2 ans
- **Données anonymisées** : Conservation illimitée

---

## 🔄 Procédures Opérationnelles

### Sauvegarde & Récupération
```bash
# Sauvegarde quotidienne automatique
0 2 * * * /usr/local/bin/backup-ibam.sh

# Rétention : 30 jours local, 1 an distant
# Test de restauration : Mensuel
# RTO : 4 heures maximum
# RPO : 24 heures maximum
```

### Mise à Jour Sécurisée
1. **Test** : Environnement de développement
2. **Validation** : Tests de sécurité
3. **Déploiement** : Fenêtre de maintenance
4. **Vérification** : Contrôles post-déploiement

### Gestion des Accès
- **Provisioning** : Création automatique via RH
- **Modification** : Workflow d'approbation
- **Déprovisioning** : Désactivation immédiate
- **Revue** : Audit trimestriel des accès

---

## 📈 Monitoring & Alertes

### Métriques de Sécurité
- **Tentatives de connexion** : Échecs par utilisateur/IP
- **Actions privilégiées** : Modifications critiques
- **Performance** : Temps de réponse anormaux
- **Erreurs** : Taux d'erreur par endpoint

### Alertes Automatiques
```yaml
# Configuration alertes
failed_logins:
  threshold: 5 attempts
  window: 15 minutes
  action: block_ip

privilege_escalation:
  threshold: 1 attempt
  action: immediate_alert

data_access:
  threshold: 100 records/hour
  action: security_review
```

### Tableaux de Bord
- **Sécurité** : Incidents, tentatives, accès
- **Performance** : Disponibilité, temps de réponse
- **Utilisation** : Connexions, actions, données

---

## 🎓 Formation & Sensibilisation

### Formation Obligatoire
- **Utilisateurs** : Bonnes pratiques sécurité (annuelle)
- **Administrateurs** : Sécurité avancée (semestrielle)
- **Développeurs** : Secure coding (continue)

### Sensibilisation
- **Phishing** : Campagnes de simulation
- **Mots de passe** : Politique et outils
- **Incidents** : Procédures de signalement

---

## ✅ Plan de Continuité

### Scénarios de Crise
1. **Panne matérielle** : Basculement serveur de secours
2. **Cyberattaque** : Isolation et restauration
3. **Corruption données** : Restauration depuis sauvegarde
4. **Indisponibilité prolongée** : Site de secours

### Tests de Continuité
- **Fréquence** : Trimestrielle
- **Scénarios** : Rotation des cas de test
- **Documentation** : Mise à jour des procédures
- **Formation** : Équipes d'intervention

---

## 📞 Contacts & Responsabilités

### Équipe Sécurité
- **RSSI** : Responsable Sécurité des SI
- **Administrateur** : Gestion technique quotidienne
- **DPO** : Délégué à la Protection des Données

### Escalade des Incidents
1. **Niveau 1** : Support technique (0-2h)
2. **Niveau 2** : Administrateur système (2-8h)
3. **Niveau 3** : RSSI + Direction (8h+)

---

**Document approuvé par :**
- Direction des Systèmes d'Information IBAM
- Responsable Sécurité des Systèmes d'Information
- Direction Générale IBAM

**Prochaine révision :** Janvier 2027