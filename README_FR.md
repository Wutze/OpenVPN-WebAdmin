# OpenVPN-WebAdmin

## Version 2.1.x

**Tout vient à point à qui sait attendre !**

J'espère que cette nouvelle version vous plaira autant qu'à moi. J'ai consacré plus de deux ans à son développement. Avec un an de retard sur la date annoncée, voici enfin la nouvelle version entièrement réécrite d'**OpenVPN-WebAdmin**.

### Une interface d'administration web pour les serveurs OpenVPN

OpenVPN-WebAdmin est une application PHP open source permettant de gérer et d'administrer un serveur OpenVPN via un navigateur web. Le projet propose une interface d'administration claire et conviviale qui permet d'effectuer les tâches administratives récurrentes sans devoir réaliser chaque étape directement en ligne de commande.

L'application s'adresse notamment aux infrastructures auto-hébergées, aux réseaux privés et aux environnements de petite taille dans lesquels les administrateurs souhaitent conserver le contrôle total de leur installation OpenVPN.

[Aperçu du système](https://ovpnwa.361-grad.eu/)

Connexion administrateur : admin|admin
Connexion utilisateur : test|test

---

### Informations sur la mise à jour de la version 2.0.x vers la version 2.1.0

En raison de modifications apportées aux routines de mise à jour, veuillez suivre cette procédure unique pour effectuer la mise à jour

```bash
cd /opt/openvpn-webadmin-src
git pull
./openvpn-webadmin-src/server/installation/update.sh
```

Suivez ensuite les instructions. À l'avenir, le script mettra automatiquement à jour le script de mise à jour.

---

## Documentation du setup

[🇩🇪 Documentation allemande](doc/setup/README_DE.md)

[🇬🇧 Documentation anglaise](doc/setup/README.md)

[🇫🇷 Documentation française](doc/setup/README_FR.md)

## Captures d'écran

![Aperçu de la connexion](doc/img/login_2.png)

![Vue d'ensemble de l'administration](doc/img/overview.png)

![Gestion des utilisateurs](doc/img/useradmin.png)

## Objectifs du projet

OpenVPN-WebAdmin repose sur quelques principes fondamentaux :

- **Auto-hébergé :** L'application fonctionne sur votre propre infrastructure.
- **Multilingue :** Le système est conçu dès le départ pour fonctionner en plusieurs langues. Ajoutez une langue et le tour est joué.
- **Aide :** Une page d'aide dédiée peut être créée pour chaque élément contextuel et chaque page. Ces pages peuvent également être multilingues. Créez-en une et le tour est joué.
- **Protection des données :** Aucun service externe ni CDN n'est nécessaire pour fournir l'interface.
- **Indépendance :** Aucun environnement Docker ni infrastructure cloud n'est requis.
- **Pour les développeurs :** Un système de recherche dédié permet d'explorer les scripts PHP inclus selon leurs fonctions et leurs classes.

### Configuration requise

Développé et testé sous **Debian 13**. Un système d'exploitation minimal suffit. Le script d'installation installe automatiquement toutes les bibliothèques nécessaires, en fonction de la configuration choisie.

## Fonctionnalités

### Administration web

OpenVPN-WebAdmin propose une interface web permettant d'effectuer les tâches administratives. L'interface utilisateur repose sur AdminLTE 4.

Le tableau de bord administrateur affiche le nombre de connexions et le trafic reçu, envoyé et total du mois courant de la base de données en Go (1 Go = 1024³ octets). Les connexions sont attribuées selon leur heure de début ; le script de déconnexion actualise le trafic à la fin de la connexion, les valeurs des connexions en cours ne sont donc pas à jour.

### Gestion des utilisateurs et des clients

Les utilisateurs sont gérés de manière centralisée dans la base de données. Chaque utilisateur dispose de sa propre identité OpenVPN client. Le nom d'utilisateur est utilisé comme Common Name (CN) du certificat client correspondant. Une adresse IP VPN fixe peut être attribuée à chaque utilisateur. L'attribution est gérée par les scripts de connexion OpenVPN. Lors de l'établissement de la connexion, l'adresse attribuée est récupérée dans la base de données et mise à disposition d'OpenVPN. Cela permet une attribution des adresses IP centralisée et transparente, plutôt que de dépendre uniquement d'adresses attribuées dynamiquement aux clients.

### Intégration à OpenVPN

OpenVPN-WebAdmin dispose de ses propres scripts de connexion et de déconnexion pour enregistrer les activités des utilisateurs. Ces scripts communiquent avec la base de données de l'application et traitent les événements de connexion correspondants. L'application web et le serveur OpenVPN restent des composants indépendants. Pour la gestion courante des utilisateurs, l'application web n'a pas besoin de droits root illimités.

**Exception :** Après la création de nouveaux utilisateurs, un script doit être exécuté sur le serveur. Celui-ci sert à créer et à gérer les certificats ainsi que leurs clés privées. Cette opération reste volontairement en dehors de l'application web. Cela permet d'éviter que des éléments cryptographiques sensibles soient directement sous le contrôle de l'interface web.

## Aspects de sécurité

La sécurité est un élément essentiel de l'architecture du projet. Les principes fondamentaux comprennent :

**Séparation des responsabilités**

L'application PHP, la base de données et le service OpenVPN ont des responsabilités clairement distinctes. L'application web n'a pas besoin de droits système illimités pour l'administration courante.

**Gestion externe des certificats**

Les clés privées et les certificats ne sont ni créés ni gérés par l'application web. Leur création et leur mise à disposition restent des tâches administratives distinctes.

**Permissions contrôlées sur les fichiers**

Les fichiers de l'application, les fichiers de configuration et les scripts d'intégration OpenVPN sont installés avec des propriétaires et des permissions définis.

**Dépendances frontend locales**

L'application ne dépend pas de fournisseurs CDN externes ni de leurs services de distribution.

**Installation contrôlée**

Le programme d'installation recueille et vérifie explicitement les paramètres de configuration nécessaires avant de commencer l'installation proprement dite. La sécurité dépend également de la configuration correcte du système Linux sous-jacent, de la base de données, du serveur web et du service OpenVPN.

## Licence

OpenVPN-WebAdmin est publié sous les termes de la **GNU Affero General Public License Version 3.0 (AGPL-3.0)**.

Le texte complet de la licence se trouve dans le fichier [LICENSE.md](LICENSE.md).

## Projet

**Dépôt GitHub :** [Wutze/OpenVPN-WebAdmin](https://github.com/Wutze/OpenVPN-WebAdmin)

Les rapports de bugs, les suggestions d'amélioration et les contributions au développement sont les bienvenus via le gestionnaire d'issues du projet.

---

*OpenVPN-WebAdmin – L'administration de votre propre infrastructure OpenVPN. Sous votre propre contrôle.*
