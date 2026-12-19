# Aperçu

[🇩🇪 German documentation](README_DE.md)

[🇬🇧 English documentation](README.md)

[🇫🇷 French documentation](README_FR.md)

## Installation

### Configuration requise

Développé et testé sous **Debian 13**. Un système d'exploitation minimal disposant de `wget` suffit. Le script d'installation installe automatiquement toutes les bibliothèques nécessaires, en fonction de la configuration choisie.

L'installation nécessite une **base de données MariaDB configurée**, hébergée localement ou sur un serveur distant. Si nécessaire et si tu choisis l'option correspondante pendant l'installation, le script peut aussi installer une base de données locale.

## Configuration initiale

Lance le script d'installation en tant que `root` :

```bash
bash <(wget -qO- 'https://github.com/Wutze/OpenVPN-WebAdmin/raw/refs/heads/main/setup.sh')
```

Le programme d'installation est disponible en allemand, en anglais et en français. Suis les questions et les instructions. L'interface OpenVPN-WebAdmin est installée en premier.

Tu peux choisir parmi plusieurs options, qui devraient être suffisamment explicites.

Active le thème sombre facultatif avec `'layout_theme' => 'orbit'` dans `config/config.php`. Sans ce réglage, ou avec `classic`, le thème actuel reste inchangé. Le thème de connexion est choisi séparément avec `loginpath`.

Lors de l'installation, tu peux activer ou désactiver la vérification automatique des versions. Si elle est activée, l'enregistrement TXT de l'hôte configuré (par défaut : `ovpn.361-grad.eu`) est vérifié. Une notification n'apparaît que si l'enregistrement contient une version valide plus récente au format `X.Y.Z`. Le résultat, y compris les erreurs DNS, est mis en cache dans `storage/cache/` pendant 12 heures ; aucun téléchargement ni aucune mise à jour automatique n'est effectué. L'option et l'hôte DNS peuvent être modifiés dans `config/config.php` au moyen de `update_check` et `update_check_dns_host`.

La version installée est déterminée à partir de la clé de version la plus élevée dans `storage/updates/setup-status.json`. Si le fichier est absent ou invalide, aucune notification de mise à jour n'est affichée.

Une fois l'installation terminée avec succès et le serveur web configuré, tu peux te connecter avec les identifiants saisis précédemment.

À la toute fin, le programme d'installation renvoie vers `firewall-install.sh`. Je te recommande de l'utiliser, car il configure automatiquement le routage et les interfaces réseau. Tu peux bien entendu le faire manuellement : c'est toi qui décides. Petite remarque : il faudra probablement adapter `firewall.conf` à tes interfaces réseau.

![Installation d'OpenVPN-WebAdmin](../img/setup-demo.gif)

### Configuration d'OpenVPN et des clés RSA

Exécute ensuite le script suivant :

```bash
/opt/openvpn-webadmin-src/server/installation/openvpn-setup-easyrsa.sh
```

Le programme d'installation vérifie qu'Easy-RSA et le serveur OpenVPN sont installés. Comme aucune clé n'a encore été générée, il te demande certaines informations nécessaires à la délivrance des certificats. Le script prend ensuite quelques minutes, car la création du fichier `dh.pem`, notamment, nécessite un certain temps.

Une fois l'opération terminée, tu disposeras d'une configuration OpenVPN fonctionnelle. Toutefois, les connexions au serveur ne seront pas encore possibles. Tu dois d'abord créer des utilisateurs et générer leurs clés.

### Création des utilisateurs

Après avoir créé de nouveaux utilisateurs, tu dois relancer le script `openvpn-setup-easyrsa.sh` afin de délivrer leurs certificats.

```bash
/opt/openvpn-webadmin-src/server/installation/openvpn-setup-easyrsa.sh
```

Tu peux choisir soit de renouveler le certificat du serveur, soit de générer les certificats des utilisateurs. Les données nécessaires sont récupérées depuis la base de données et stockées de manière sécurisée.

## Important

**Après la configuration et l'installation du serveur OpenVPN, il est recommandé de redémarrer l'ensemble du système. Ce n'est qu'après ce redémarrage que tu peux être sûr que les connexions au serveur fonctionneront.**

## Mise à jour du système

Tu peux effectuer une mise à jour du système à tout moment à l'aide du script suivant :

```bash
cd /opt/openvpn-webadmin-src
git pull
/opt/openvpn-webadmin-src/server/installation/update.sh
```

Ton dépôt local situé dans `/opt/openvpn-webadmin-src/` devrait alors être à jour. Ton site web est ensuite mis à jour à partir de ce dépôt. Tes configurations ne sont pas modifiées. Ton propre `style.css` ainsi que tes autres personnalisations sont également conservés.

Le programme d'installation enregistre les chemins dans `/etc/ovpn/ovpn.conf`. La mise à jour lit ce fichier et le crée après une mise à jour réussie s'il est absent ; un fichier existant reste inchangé. Pour les anciens fichiers sans chemin des scripts OpenVPN, le chemin par défaut est utilisé.

En cas d'échec d'une migration, la mise à jour s'arrête. Avant de réessayer, vérifie la base de données et le fichier de statut : en particulier, les instructions DDL MySQL/MariaDB peuvent déjà avoir été exécutées si un fichier SQL échoue partiellement ou si son statut ne peut pas être enregistré. Les fichiers de migration devraient donc pouvoir être relancés autant que possible. Les retours à une version antérieure ne sont pas pris en charge.

C'est ton système : modifie-le comme tu le souhaites. ;)

Aucun fichier supplémentaire n'est supprimé. Seuls les fichiers système modifiés sont remplacés sans confirmation par leur version actuelle.

## Client Android – Important !

Des problèmes de connexion peuvent survenir lors de la configuration du client OpenVPN sur Android. Configure le client comme indiqué sur l'image.

![Image](../img/de.blinkt.openvpn.png)
