# Affacturage — Plateforme de financement de factures

Affacturage est une plateforme SaaS complète développée avec **PHP 8.4** et **Laravel 13** qui permet aux entreprises (PME, TPE) de déposer leurs factures sur une plateforme centralisée afin d'obtenir un financement rapide par l'intermédiaire de banques affiliées.

## Acteurs et rôles

La plateforme repose sur quatre acteurs principaux :

- **Administrateur** — Supervise toute la plateforme : utilisateurs, validations, commissions, quotas, conformité.
- **Banques affiliées** — Analysent les factures, les acquièrent, les transmettent au débiteur et procèdent au paiement.
- **Sociétés débitrices** — Valident ou rejettent les créances dans la limite de leur quota.
- **Entreprises clientes** — Déposent les factures et suivent leur traitement en temps réel.

Chaque acteur peut créer ses propres utilisateurs internes avec des rôles et permissions adaptés.

## Fonctionnalités

- **Inscription & validation** avec workflow complet, KYC obligatoire à la première connexion.
- **Workflow de factures** sur 8 statuts traçables : brouillon → déposée → acquise → envoyée au débiteur → validée → payée (avec rejet & annulation possibles).
- **Calcul automatique des commissions** selon le délai jusqu'à l'échéance (table de taux complète de 5 à 180+ jours).
- **Répartition des commissions** entre banque (50%), assurance (20%), administration (30%) et taxes (10% TAF).
- **Gestion des quotas** par société débitrice (consommation à la validation, restitution sur rejet/annulation après validation).
- **Demandes d'augmentation de quota** soumises à l'administration.
- **Notifications applicatives** à chaque étape clé.
- **Messagerie interne** contextualisée, ouverte uniquement sur relation active.
- **Tableaux de bord dédiés** par acteur avec indicateurs et alertes.
- **Audit & traçabilité complète** : historique des statuts, mouvements de quota, journal des actions sensibles.
- **Multi-organisation** avec cloisonnement strict des données.
- **Multilingue** (FR/EN).

## Stack technique

- PHP 8.4 / Laravel 13
- Tailwind CSS (via CDN) + Alpine.js
- SQLite (dev) — compatible MySQL/PostgreSQL en prod
- Spatie Laravel Permission pour les rôles/permissions
- Laravel Sanctum pour l'API future

## Installation

```bash
git clone <repo> affacturage
cd affacturage

composer install
cp .env.example .env
php artisan key:generate

# Créer la base SQLite
touch database/database.sqlite

# Lancer les migrations et seeders (données de démonstration)
php artisan migrate:fresh --seed

# Lien symbolique pour les fichiers publics
php artisan storage:link

# Démarrer le serveur
php artisan serve
```

L'application est accessible sur `http://localhost:8000`.

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|------|-------|-------------|
| Administrateur | `admin@affacturage.app` | `password` |
| Banque (SGB) | `admin@sgb.bank` | `password` |
| Société débitrice (CIE) | `admin@cie.test` | `password` |
| Client | `admin@clidemo.test` | `password` |

D'autres comptes sont disponibles (BICICI, NSIA, Ecobank, BTP Ivoire, Tech Africa, etc.).

## Structure du projet

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/         # Pilotage global, banques, débiteurs, factures, commissions
│   │   ├── Bank/          # Analyse, acquisition, paiement
│   │   ├── Debtor/        # Validation, quotas
│   │   ├── Client/        # Dépôt et suivi des factures
│   │   ├── Auth/          # Authentification / Inscription
│   │   └── ...            # KYC, Notifications, Messagerie
│   └── Middleware/        # Contrôle de session, type de compte, KYC obligatoire
├── Models/                # 18 modèles métier (Bank, ClientCompany, DebtorCompany, Invoice, etc.)
└── Services/              # Logique métier centralisée
    ├── CommissionCalculator.php
    ├── QuotaManager.php
    ├── InvoiceWorkflow.php
    ├── NotificationService.php
    └── AuditLogger.php

database/
├── migrations/            # Schéma complet (15+ tables)
└── seeders/               # RolesAndPermissionsSeeder, CommissionRatesSeeder, DemoDataSeeder

resources/views/
├── layouts/               # Layout principal + sidebar/topbar
├── components/            # stat-card, status-badge, money, invoice-detail
├── admin/ bank/ debtor/ client/   # Vues par acteur
└── auth/ kyc/ messages/ notifications/
```

## Workflow d'une facture

1. **Brouillon** — Le client crée la facture (montant, échéance, débiteur, document).
2. **Déposée** — La facture est transmise à la banque pour analyse.
3. **Acquise** — La banque accepte la prise en charge.
4. **Envoyée au débiteur** — La banque transmet pour validation.
5. **Validée** — Le débiteur confirme la créance (consommation du quota).
6. **Payée** — La banque déclenche le paiement au client.

Des statuts **Rejetée** ou **Annulée** sont également possibles à différentes étapes, avec restitution automatique du quota si nécessaire.

## Calcul des commissions

Pour une facture de **5 000 000 XOF** avec un délai de **65 jours** :

- Taux applicable : 3,25 %
- Commission totale : 162 500 XOF
- Répartition :
  - Banque (50 %) : 81 250 XOF
  - Assurance (20 %) : 32 500 XOF
  - Administration (30 %) : 48 750 XOF
- Taxe (10 %) : 16 250 XOF
- **Net client : 4 821 250 XOF**

L'administration peut modifier la grille des taux et la répartition depuis l'interface.

## Sécurité

- Mots de passe hashés (bcrypt).
- Protection CSRF sur toutes les requêtes mutables.
- Soft-delete sur les entités sensibles.
- Cloisonnement strict des données par organisation.
- Middleware `account` pour vérifier le type de compte.
- Middleware `active` pour vérifier le statut + KYC obligatoire à la première connexion.
- Audit log de toutes les actions sensibles.

## Licence

Propriété privée — © 2026 Affacturage.
