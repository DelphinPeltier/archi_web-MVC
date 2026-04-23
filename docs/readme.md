# AgentFlow - Plateforme de gestion d'Agents IA

AgentFlow est une application web en PHP (architecture MVC) permettant de gérer et d'exécuter des modèles d'intelligence artificielle.

---

## 1. Versions et Prérequis

Pour fonctionner correctement, ce projet nécessite l'environnement suivant :

- **Système d'exploitation :** Debian 12 (ou toute distribution basée sur Debian)
- **Serveur Web :** Apache 2.4.66 ou supérieur
- **Langage :** PHP 8.2 ou supérieur
- **Base de données :** MariaDB 10.11+ ou MySQL 8.0+
- **Extensions PHP indispensables :**
  - `php-mysql` (connexion à la base via PDO)

---

## 2. Installation des paquets

Mettez à jour votre système et installez les services nécessaires :

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install apache2 php libapache2-mod-php php-mysql mariadb-server -y
```

Activez les services au démarrage :

```bash
sudo systemctl enable apache2
sudo systemctl enable mariadb
```

---

## 3. Configuration Apache (VirtualHost)

### A. Import du dossier

```bash
cd /var/www/html/
sudo unzip /home/documents/archi_web-projet-final.zip
```

### B. Activer le module Rewrite

```bash
sudo a2enmod rewrite
```

### C. Créer le VirtualHost

Créez le fichier :

```bash
sudo nano /etc/apache2/sites-available/agentflow.conf
```

Ajoutez la configuration suivante :

```apache
<VirtualHost *:80>
    ServerName agentflow.local
    ServerAlias www.agentflow.local

    DocumentRoot /var/www/html/archi_web-projet-final/public

    <Directory /var/www/html/archi_web-projet-final/public>
        AllowOverride All
        Require all granted
        Options -Indexes +FollowSymLinks
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/agentflow_error.log
    CustomLog ${APACHE_LOG_DIR}/agentflow_access.log combined
</VirtualHost>
```

### D. Activer le site

```bash
sudo a2dissite 000-default.conf
sudo a2ensite agentflow.conf
sudo systemctl restart apache2
```

---

## 4. Permissions et Droits d'accès

Apache utilise l'utilisateur `www-data`. Assurez-vous qu'il possède les droits sur le projet :

```bash
# Définir le propriétaire
sudo chown -R www-data:www-data /var/www/html/archi_web-projet-final

# Permissions dossiers et fichiers
sudo find /var/www/html/archi_web-projet-final -type d -exec chmod 755 {} \;
sudo find /var/www/html/archi_web-projet-final -type f -exec chmod 644 {} \;
```

---

## 5. Configuration de l'application

### A. Base de données

Connectez-vous à MariaDB puis exécutez :

```sql
CREATE DATABASE agentflow;
CREATE USER 'agentuser'@'localhost'ou '%' IDENTIFIED BY 'votre_mot_de_passe';
GRANT ALL PRIVILEGES ON agentflow.* TO 'agentuser'@'localhost'ou '%'(si connexion exterieur);
FLUSH PRIVILEGES;
```

Importer ensuite le fichier `docs/agentflow.sql`
