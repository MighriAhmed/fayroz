# Guide d'installation détaillé

## Étape par étape

### 1. Installation des dépendances

```bash
composer install
```

### 2. Configuration de l'environnement

Copiez le fichier `.env` (s'il n'existe pas) et modifiez la ligne DATABASE_URL :

```env
DATABASE_URL="mysql://root:VOTRE_MOT_DE_PASSE@127.0.0.1:3306/helpdesk_universitaire?serverVersion=8.0.32&charset=utf8mb4"
```

**Pour PostgreSQL :**
```env
DATABASE_URL="postgresql://postgres:VOTRE_MOT_DE_PASSE@127.0.0.1:5432/helpdesk_universitaire?serverVersion=15&charset=utf8"
```

**Pour SQLite (développement uniquement) :**
```env
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"
```

### 3. Création de la base de données

```bash
php bin/console doctrine:database:create
```

### 4. Exécution des migrations

```bash
php bin/console doctrine:migrations:migrate
```

Confirmez avec `yes` si demandé.

### 5. Création des utilisateurs de test

```bash
php bin/console app:create-users
```

Cela créera 4 utilisateurs :
- **Étudiant** : student@univ.fr / student123
- **Technicien** : technician@univ.fr / technician123  
- **Admin** : admin@univ.fr / admin123
- **Manager** : manager@univ.fr / manager123

### 6. Lancer le serveur

**Avec Symfony CLI (recommandé) :**
```bash
symfony server:start
```

**Ou avec PHP intégré :**
```bash
php -S localhost:8000 -t public
```

### 7. Accéder à l'application

Ouvrez votre navigateur sur : http://localhost:8000

Vous serez redirigé vers la page de connexion. Connectez-vous avec l'un des comptes créés ci-dessus.

## Dépannage

### Erreur de connexion à la base de données

Vérifiez que :
- MySQL/PostgreSQL est démarré
- Les identifiants dans `.env` sont corrects
- La base de données existe (ou exécutez `doctrine:database:create`)

### Erreur de permissions

Sur Linux/Mac, assurez-vous que les répertoires `var/` et `public/` sont accessibles en écriture :

```bash
chmod -R 777 var/
```

### Vider le cache

```bash
php bin/console cache:clear
```

### Réinitialiser la base de données

```bash
php bin/console doctrine:database:drop --force
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console app:create-users
```

## Structure des rôles

L'application utilise une hiérarchie de rôles :

- **ROLE_STUDENT** : Accès de base (étudiant)
- **ROLE_TECHNICIAN** : Hérite de ROLE_STUDENT (technicien)
- **ROLE_ADMIN** : Hérite de ROLE_TECHNICIAN et ROLE_STUDENT (administrateur)
- **ROLE_MANAGER** : Hérite de tous les rôles précédents (manager)

## Prochaines étapes

Une fois l'installation terminée, vous pouvez :
1. Vous connecter avec un compte étudiant et créer des tickets
2. Vous connecter avec un compte technicien pour voir et traiter les tickets
3. Vous connecter avec un compte admin pour assigner les tickets
4. Vous connecter avec un compte manager pour voir les statistiques et exporter les données

## Support

Pour toute question, consultez le fichier README.md ou créez un ticket dans l'application !

