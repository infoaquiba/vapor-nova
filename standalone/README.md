# Vapor Nova — site web indépendant

Version autonome de l'interface Vapor Nova. Elle n'utilise pas Nextcloud et pilote un démon Aria2 existant via JSON-RPC.

## Inclus dans cette première version

- Connexion par identifiant et mot de passe haché.
- Dashboard responsive, actualisé périodiquement.
- Liste des tâches actives, en attente et terminées.
- Ajout de liens HTTP(S) et magnet.
- Pause, reprise et retrait des tâches.
- Secret RPC conservé côté serveur; session et protection CSRF.

La recherche de torrents, l'envoi de fichiers .torrent et yt-dlp ne sont pas encore implémentés dans cette première livraison.

## Prérequis

Debian, Apache 2.4, PHP 8.1+, extensions PHP cURL et JSON, et Aria2 déjà lancé avec JSON-RPC sur une adresse locale.

## 1. Vérifier la configuration Aria2

Le service Aria2 doit avoir JSON-RPC activé et écouter uniquement en local. Exemple de paramètres (à adapter à la configuration existante):

    enable-rpc=true
    rpc-listen-all=false
    rpc-listen-port=6800
    rpc-secret=REMPLACE_PAR_UN_SECRET_LONG_ET_ALEATOIRE

Ne publie jamais le port 6800 sur Internet. Si Aria2 est déjà configuré autrement, garde ses paramètres et indique l'URL RPC et le secret corrects dans la configuration Vapor Nova.

## 2. Installer le site

Exemple dans /var/www/vapor-nova:

    sudo apt update
    sudo apt install -y apache2 php libapache2-mod-php php-curl php-json
    sudo mkdir -p /var/www/vapor-nova
    sudo cp -a standalone/public/. /var/www/vapor-nova/
    sudo mkdir -p /etc/vapor-nova
    sudo install -m 0640 -o root -g www-data standalone/config.example.php /etc/vapor-nova/config.php

Génère un hash de mot de passe:

    php -r "echo password_hash('UN_MOT_DE_PASSE_LONG', PASSWORD_DEFAULT), PHP_EOL;"

Édite /etc/vapor-nova/config.php, choisis un identifiant, colle le hash et renseigne le secret RPC exact. Le compte Apache doit pouvoir lire le fichier, mais pas le modifier.

    sudo chown root:www-data /etc/vapor-nova/config.php
    sudo chmod 640 /etc/vapor-nova/config.php
    sudo chown -R root:root /var/www/vapor-nova
    sudo find /var/www/vapor-nova -type d -exec chmod 755 {} \\;
    sudo find /var/www/vapor-nova -type f -exec chmod 644 {} \\;

## 3. Apache

Crée un VirtualHost dédié, avec un sous-domaine et HTTPS de préférence:

    <VirtualHost *:80>
        ServerName vapor.example.com
        DocumentRoot /var/www/vapor-nova
        <Directory /var/www/vapor-nova>
            Options -Indexes
            AllowOverride None
            Require all granted
        </Directory>
        ErrorLog ${APACHE_LOG_DIR}/vapor-nova-error.log
        CustomLog ${APACHE_LOG_DIR}/vapor-nova-access.log combined
    </VirtualHost>

Active le site et vérifie Apache:

    sudo a2ensite vapor-nova.conf
    sudo apachectl configtest
    sudo systemctl reload apache2

Active HTTPS avec ton outil de certificats habituel (par exemple Certbot). N'expose pas le site publiquement sans HTTPS.

## 4. Tester

- Connecte-toi au site.
- Ajoute un lien HTTP(S) de test.
- Vérifie la progression et essaie pause, reprise et retrait.
- Si Aria2 est inaccessible, vérifie le service, le port local, le secret RPC et les journaux Apache.

## Sécurité et limites

- Le secret RPC n'est jamais envoyé au navigateur.
- Le port RPC Aria2 doit rester inaccessible depuis Internet.
- Utilise HTTPS, un mot de passe unique et un pare-feu strict.
- Fais une sauvegarde de la configuration Aria2 avant de la modifier.
