# 🚀 Démarrage rapide

## Installation en 5 minutes

### 1. Installer les dépendances
```bash
composer install
```

### 2. Configurer la base de données
Modifiez `.env` :
```env
DATABASE_URL="mysql://root:password@127.0.0.1:3306/helpdesk_universitaire?serverVersion=8.0.32&charset=utf8mb4"
```

### 3. Créer la base de données et les tables
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### 4. Créer les utilisateurs de test
```bash
php bin/console app:create-users
```

### 5. Lancer le serveur
```bash
php -S localhost:8000 -t public
```

### 6. Se connecter
Allez sur http://localhost:8000 et connectez-vous avec :

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Étudiant | student@univ.fr | student123 |
| Technicien | technician@univ.fr | technician123 |
| Admin | admin@univ.fr | admin123 |
| Manager | manager@univ.fr | manager123 |

## ✅ C'est prêt !

Vous pouvez maintenant :
- Vous connecter avec un étudiant et créer des tickets
- Vous connecter avec un technicien pour les traiter
- Vous connecter avec un admin pour assigner les tickets
- Vous connecter avec un manager pour voir les statistiques et exporter

Pour plus de détails, consultez le fichier `README.md` ou `INSTALLATION.md`.

