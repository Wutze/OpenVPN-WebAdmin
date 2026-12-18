# Système de langues et d'aide

## Langue

`Micro\OpenvpnWebadmin\Util\Lang` charge `src/Lang/<locale>/lang.php`. Les répertoires de langues disponibles sont détectés dynamiquement à partir de leur code ISO. L'application démarre la session dans `src/load.php`, lit ensuite `$_SESSION['lang']` et transmet la valeur à `Lang::init()`. Lors d'un changement de langue, le routeur enregistre le code choisi dans la session existante et réinitialise la classe. La classe de gestion des langues ne gère ni les cookies ni les sessions.

Dès qu'un nouveau répertoire de langue contenant un fichier `lang.php` est copié dans le système, cette langue peut être sélectionnée dans l'interface web. Pour vous guider, vous pouvez vous inspirer des fichiers de langue allemands, français ou anglais fournis avec le système.

Des langues supplémentaires sont actuellement disponibles pour l'interface web :

* Espagnol
* Japonais
* Polonais
* Portugais brésilien
* Russe
* Turc
* Chinois
* Persan

Je les mets volontiers à votre disposition, mais une petite contribution serait appréciée. [Faire un don](https://liberapay.com/Wutze/)

## Textes d'aide et références aux documents

Le système ne se limite pas à l'affichage de traductions. Certaines personnes ont besoin d'une aide supplémentaire. Pour cela, les fichiers de langue contiennent un marqueur spécial qui peut être associé à chaque traduction affichée sur le site. Quelques guides et textes d'aide centraux sont actuellement disponibles, mais vous pouvez aussi définir les vôtres.

Par exemple, dans le répertoire de langue `/src/Lang/en_GB`, vous pouvez ajouter vos propres définitions au fichier `lang.self.php`. Les mises à jour ne touchent pas à ce fichier : il reste votre personnalisation du système. L'exemple de la clé `_WELCOME` ci-dessous montre comment associer ces textes d'aide au site.

```php
'_WELCOME' => 'Bienvenue [HELP_DOC/other/:TEXT]',
```

Tout ce qui se trouve entre les crochets constitue la partie qui ouvre votre documentation.

* `[HELP_DOC  .... ]` indique au système de langues de rechercher une page d'aide. Dans cet exemple, cette page doit charger et afficher `BEISPIEL.md`. Le système HELP_DOC recherche donc :
* `/doc/Lang/<la langue sélectionnée>/other/BEISPIEL.md` et l'affiche dans une fenêtre modale. Le répertoire `other` étant un répertoire système, placez vos propres fichiers dans un autre répertoire du même dossier de langue. Le répertoire `self` est une possibilité pour indiquer qu'il s'agit de vos personnalisations. L'entrée dans `lang.self.php` se présenterait alors ainsi :
* `'_WELCOME' => 'Bienvenue [HELP_DOC/self/:BEISPIEL]'`
* Cette entrée charge votre fichier depuis `/doc/Lang/<la langue sélectionnée>/self/BEISPIEL.md`.
* Les répertoires système sont `/other|system/` ; tous les autres répertoires ne sont pas des répertoires système et ne sont pas touchés par les mises à jour.

Les éléments ne peuvent contenir que des lettres, des chiffres, des traits de soulignement et des tirets. Les clés `HELP_` contiennent les libellés et les messages destinés à la fenêtre d'aide. Les fichiers Markdown manquants sont signalés comme indisponibles ; aucun fichier par défaut d'une autre langue n'est utilisé.

## Pour les développeurs

Tous les fichiers de langue sont copiés dans `/src/Lang`. Le nom du répertoire correspond au code ISO de la langue concernée et le fichier de langue lui-même porte toujours le nom `lang.php`. Veillez à ce que les différentes entrées apparaissent **TOUJOURS** au même numéro de ligne ! Si vous ne trouvez pas de traduction pour une variable du modèle de langue, utilisez l'anglais comme référence.

## Fichiers de langue personnalisés

Toutes les modifications apportées aux fichiers de langue d'origine sont automatiquement écrasées lors des mises à jour. Pour effectuer vos propres modifications, utilisez un fichier distinct nommé `lang.self.php` et placez-le dans le même répertoire de langue que le fichier d'origine.

S'il existe, le fichier `lang.php` charge automatiquement votre fichier `lang.self.php` et remplace les clés que vous avez choisies par vos propres valeurs. ***Important*** : les clés doivent être identiques ; seul leur contenu est remplacé. Votre propre fichier n'est ni modifié ni supprimé par le système ou lors des mises à jour.
