# 📁 Structure du projet

## Vue d'ensemble

```
helpdesk-universitaire/
├── bin/
│   └── console                    # Console Symfony
├── config/
│   ├── bundles.php                # Configuration des bundles
│   ├── packages/
│   │   ├── cache.yaml            # Configuration du cache
│   │   ├── doctrine.yaml         # Configuration Doctrine ORM
│   │   ├── doctrine_migrations.yaml
│   │   ├── form.yaml             # Configuration des formulaires
│   │   ├── framework.yaml        # Configuration Symfony Framework
│   │   ├── security.yaml         # Configuration sécurité
│   │   └── twig.yaml             # Configuration Twig
│   ├── preload.php
│   ├── routes.yaml               # Configuration des routes
│   ├── routes/
│   │   ├── framework.yaml
│   │   └── security.yaml
│   └── services.yaml             # Configuration des services
├── migrations/
│   └── Version20240101000001.php # Migration initiale
├── public/
│   ├── index.php                 # Point d'entrée public
│   └── .htaccess                 # Configuration Apache
├── src/
│   ├── Command/
│   │   └── CreateUsersCommand.php # Commande pour créer les utilisateurs
│   ├── Controller/
│   │   ├── AdminController.php   # Contrôleur Admin
│   │   ├── MainController.php    # Contrôleur principal (redirection)
│   │   ├── ManagerController.php # Contrôleur Manager
│   │   ├── SecurityController.php # Contrôleur sécurité (login/logout)
│   │   ├── StudentController.php # Contrôleur Étudiant
│   │   └── TechnicianController.php # Contrôleur Technicien
│   ├── Entity/
│   │   ├── Reply.php             # Entité Réponse
│   │   ├── Ticket.php            # Entité Ticket
│   │   └── User.php              # Entité Utilisateur
│   ├── Form/
│   │   ├── AssignTicketType.php  # Formulaire d'assignation
│   │   ├── ReplyType.php         # Formulaire de réponse
│   │   └── TicketType.php        # Formulaire de ticket
│   ├── Kernel.php                # Kernel Symfony
│   └── Repository/
│       ├── ReplyRepository.php
│       ├── TicketRepository.php
│       └── UserRepository.php
├── templates/
│   ├── admin/
│   │   ├── index.html.twig       # Liste des tickets (Admin)
│   │   └── show.html.twig        # Détail d'un ticket (Admin)
│   ├── base.html.twig            # Template de base
│   ├── main/
│   │   └── index.html.twig       # Page d'accueil
│   ├── manager/
│   │   ├── index.html.twig       # Tableau de bord (Manager)
│   │   └── show.html.twig        # Détail d'un ticket (Manager)
│   ├── security/
│   │   └── login.html.twig       # Page de connexion
│   ├── student/
│   │   ├── index.html.twig       # Mes tickets (Étudiant)
│   │   ├── new.html.twig         # Nouveau ticket (Étudiant)
│   │   └── show.html.twig        # Détail d'un ticket (Étudiant)
│   └── technician/
│       ├── index.html.twig       # Tickets (Technicien)
│       └── show.html.twig        # Détail d'un ticket (Technicien)
├── .env                           # Variables d'environnement
├── .gitignore                     # Fichiers ignorés par Git
├── composer.json                  # Dépendances Composer
├── INSTALLATION.md                # Guide d'installation détaillé
├── PROJECT_STRUCTURE.md           # Ce fichier
├── QUICK_START.md                 # Démarrage rapide
├── README.md                      # Documentation principale
└── symfony.lock                   # Verrou Symfony Flex
```

## Description des composants principaux

### Entités (src/Entity/)

- **User** : Utilisateurs du système avec 4 rôles possibles
- **Ticket** : Tickets de support avec statuts (open, in_progress, resolved)
- **Reply** : Réponses aux tickets

### Contrôleurs (src/Controller/)

- **StudentController** : Gestion des tickets pour les étudiants
- **TechnicianController** : Gestion des tickets pour les techniciens
- **AdminController** : Administration complète des tickets
- **ManagerController** : Visualisation et export des tickets
- **SecurityController** : Authentification
- **MainController** : Redirection selon le rôle

### Formulaires (src/Form/)

- **TicketType** : Création/édition de tickets
- **ReplyType** : Ajout de réponses
- **AssignTicketType** : Assignation de tickets à un technicien

### Templates (templates/)

Organisés par rôle et fonctionnalité, utilisant Twig et Bootstrap 5.

## Routes principales

| Route | Description | Rôle requis |
|-------|-------------|-------------|
| `/` | Page d'accueil / redirection | Tous |
| `/login` | Connexion | Public |
| `/logout` | Déconnexion | Tous |
| `/student` | Mes tickets | ROLE_STUDENT |
| `/student/ticket/new` | Nouveau ticket | ROLE_STUDENT |
| `/technician` | Tickets | ROLE_TECHNICIAN |
| `/admin` | Tous les tickets | ROLE_ADMIN |
| `/manager` | Tableau de bord | ROLE_MANAGER |
| `/manager/export` | Export CSV | ROLE_MANAGER |

## Base de données

### Tables

1. **user** : Utilisateurs
2. **ticket** : Tickets
3. **reply** : Réponses

### Relations

- User → Tickets (1-N) : Étudiant créateur
- User → Tickets (1-N) : Technicien assigné
- Ticket → Replies (1-N)
- User → Replies (1-N) : Auteur

