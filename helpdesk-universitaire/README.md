# Mini HelpDesk Universitaire

Application Symfony complète de gestion de tickets de support avec 4 rôles d'utilisateurs : Étudiant, Technicien, Admin et Manager.

## 🚀 Installation

### Prérequis
- PHP 8.2 ou supérieur
- Composer
- MySQL/MariaDB ou PostgreSQL
- Symfony CLI (optionnel)

### Étapes d'installation

1. **Installer les dépendances**
   ```bash
   composer install
   ```

2. **Configurer la base de données**
   
   Modifiez le fichier `.env` pour configurer votre connexion à la base de données :
   ```env
   DATABASE_URL="mysql://root:password@127.0.0.1:3306/helpdesk_universitaire?serverVersion=8.0.32&charset=utf8mb4"
   ```

3. **Créer la base de données**
   ```bash
   php bin/console doctrine:database:create
   ```

4. **Exécuter les migrations**
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

5. **Créer les utilisateurs de test**
   ```bash
   php bin/console app:create-users
   ```

   Cela créera 4 utilisateurs :
   - **Étudiant** : student@univ.fr / student123
   - **Technicien** : technician@univ.fr / technician123
   - **Admin** : admin@univ.fr / admin123
   - **Manager** : manager@univ.fr / manager123

6. **Lancer le serveur de développement**
   ```bash
   symfony server:start
   ```
   
   Ou avec PHP intégré :
   ```bash
   php -S localhost:8000 -t public
   ```

7. **Accéder à l'application**
   
   Ouvrez votre navigateur sur : http://localhost:8000

## 📋 Fonctionnalités par rôle

### 👨‍🎓 Étudiant
- Créer un ticket (titre + description)
- Voir ses propres tickets avec leur statut (open, in_progress, resolved)
- Lire les réponses (sans pouvoir répondre ou changer le statut)

### 🔧 Technicien
- Voir les tickets assignés ou non assignés
- Prendre en charge un ticket
- Répondre à un ticket
- Changer le statut : open → in_progress → resolved

### 👨‍💼 Admin
- Voir tous les tickets
- Assigner un ticket à un technicien
- Répondre à un ticket
- Changer le statut

### 📊 Manager
- Voir tous les tickets
- Filtrer par étudiant / technicien
- Générer un rapport ou exporter les tickets en CSV
- Ne peut pas répondre aux tickets

## 🗂️ Structure du projet

```
helpdesk-universitaire/
├── config/              # Configuration Symfony
│   ├── packages/        # Configuration des bundles
│   └── routes.yaml      # Configuration des routes
├── migrations/          # Migrations Doctrine
├── public/              # Point d'entrée public
├── src/
│   ├── Command/         # Commandes console
│   ├── Controller/      # Contrôleurs
│   ├── Entity/          # Entités Doctrine
│   ├── Form/            # Formulaires Symfony
│   └── Repository/      # Repositories Doctrine
└── templates/           # Templates Twig
    ├── admin/
    ├── manager/
    ├── security/
    ├── student/
    └── technician/
```

## 🗄️ Entités

### User
- Représente les utilisateurs du système
- Rôles : ROLE_STUDENT, ROLE_TECHNICIAN, ROLE_ADMIN, ROLE_MANAGER
- Relations : tickets créés, tickets assignés (pour techniciens), réponses

### Ticket
- Représente un ticket de support
- Statuts : open, in_progress, resolved
- Relations : étudiant créateur, technicien assigné, réponses

### Reply
- Représente une réponse à un ticket
- Relations : ticket, auteur (technicien ou admin)

## 🔐 Sécurité

L'application utilise Symfony Security Bundle avec :
- Authentification par formulaire
- Contrôle d'accès basé sur les rôles
- Hiérarchie des rôles :
  - ROLE_MANAGER hérite de ROLE_ADMIN
  - ROLE_ADMIN hérite de ROLE_TECHNICIAN et ROLE_STUDENT
  - ROLE_TECHNICIAN hérite de ROLE_STUDENT

## 📝 Workflow des tickets

1. **Création** : L'étudiant crée un ticket avec le statut "open"
2. **Assignation** : L'admin assigne le ticket à un technicien (ou le technicien le prend en charge)
3. **Traitement** : Le statut passe à "in_progress"
4. **Résolution** : Le technicien ou l'admin change le statut à "resolved"
5. **Réponses** : Les techniciens et admins peuvent répondre à tout moment

## 🛠️ Commandes utiles

```bash
# Créer les utilisateurs de test
php bin/console app:create-users

# Créer une nouvelle migration
php bin/console make:migration

# Exécuter les migrations
php bin/console doctrine:migrations:migrate

# Vider le cache
php bin/console cache:clear

# Lister les routes
php bin/console debug:router
```

## 📦 Technologies utilisées

- **Symfony 6.4** : Framework PHP
- **Doctrine ORM** : Mapping objet-relationnel
- **Twig** : Moteur de templates
- **Bootstrap 5** : Framework CSS
- **MySQL/PostgreSQL** : Base de données

## 📄 Licence

MIT

## 👥 Support

Pour toute question ou problème, veuillez créer un ticket dans l'application !

