# Sprach- und Hilfesystem

## Sprache

`Micro\OpenvpnWebadmin\Util\Lang` lädt `src/Lang/<locale>/lang.php`. Die vorhandenen Locale-Verzeichnisse werden dynamisch anhand ihres ISO-Codes erkannt. Die Anwendung startet die Session in `src/load.php`, liest anschließend `$_SESSION['lang']` und übergibt den Wert an `Lang::init()`. Bei einem Sprachwechsel speichert der Router den gewählten Code in der vorhandenen Session und initialisiert die Klasse neu. Die Sprachklasse enthält keine Cookie- oder Session-Verwaltung.

Sobald eine neue Sprachdatei in das System hinein kopiert wird und eine lang.php im Ordner existiert, wird diese im Webfrontend zur Auswahl gestellt. Orientiere dich am besten über die im System enthaltenen Sprachdateien für Deutsch, Französisch oder Englisch.

Derzeit existieren noch weitere Sprachen für das Webfrontend in:

* Spanisch
* Japanisch
* Polnisch
* Portugiesisch/Brasilianisch
* Russisch
* Türkisch
* Chinesisch
* Iranisch

Ich stelle sie euch gern zur Verfügung, würde mich aber über eine kleine Aufmerksamkeit freuen. [Spende](https://liberapay.com/Wutze/)

## Fehlende Schlüssel in den Übersetzungen

Fehlt ein Schlüssel in den Überstzungsdateien, wird kein Fehler angezeigt sondern der Schlüssel, dem keine Übersetzung zugewiesen worden ist. Falls also der Schlüssel `_WELCOME` der Naturgemäß "Welcome" beinhalten sollte, in der Sprachdatei fehlt, wird euch `_WELCOME` an Stelle der Übersetzung angezeigt. So bleibt das System - auch mit diesem Fehler - weiterhin benutzbar.

## Hilfetexte und Dokumentverweise

Das System kann noch mehr als nur Übersetzungen anzeigen. Es gibt durchaus Menschen, die eine erweiterte Hilfestellung benötigen. Hierfür gibt es in den Sprachdateien einen speziellen Code, der zu jeder angezeigten Übersetzung, innerhalb der Webseite, angezeigt werden kann. Im Moment gibt es einige zentrale Anleitungen bzw. Hilfetexte, ihr könnt aber auch eure eigenen definieren.

Im Sprachordner `/src/Lang/en_GB` zum Beispiel könnt ihr eure eigenen Definitionen in der Datei `lang.self.php` eintragen. Diese Datei wird von Updates nicht angefasst und bleibt eure eigene Anpassung des ganzen Systems. Am Beispiel des Schlüssels `_WELCOME` zeige ich euch, wie diese Hilfetexte auf der Webseite eingebunden werden können.

```php
'_WELCOME' => 'Willkommen [HELP_DOC/other/:TEXT]',
```

Alles was zwischen den eckigen Klammern steht ist hier der relevante Abschnitt, der eure Dokumentation aufruft.

* `[HELP_DOC  .... ]` => weist das Sprachsystem an eine Hilfeseite zu suchen. Diese Hilfeseite soll die BEISPIEL.md laden und zur Anzeige bringen. Also sucht das HELP_DOC System im Ordner
* `/doc/Lang/<die eingestallte Sprache>/other/BEISPIEL.md` und zeigt sie in einem Modal an. Da der Ordner `other` ein Systemordner ist, solltet ihr eure eigenen Dateien in einem anderen Ordner im selben Sprachverzeichnis anlegen. Der Ordner `self` wäre hier eine Idee, allein um zu dokumentieren, dass es sich um eigene Anpassungen handelt. Also würde euer Eintrag in der lang.self.php dann so aussehen:
* `'_WELCOME' => 'Willkommen [HELP_DOC/self/:BEISPIEL]'`
* Dieser Eintrag lädt dann eure bereitgestellte Datei aus: `/doc/Lang/<die eingestallte Sprache>/self/BEISPIEL.md`
* Systemordner sind: `/other|system/`, alle weiteren Ordner gehören nicht dazu und werden bei Updates nicht berührt

Die Bestandteile dürfen nur Buchstaben, Ziffern, Unterstriche und Bindestriche enthalten. `HELP_`-Schlüssel enthalten Beschriftungen und Meldungen für das Hilfemodal. Fehlende Markdown-Dateien werden als nicht verfügbar gemeldet, es wird hier keine Standard-Datei einer anderen Sprache verwendet.

## Fehlende Hilfetexte

Die System-Hilfetexte sollten theoretisch für Deutsch, Englisch und Französisch alle vorhanden sein. Sollte das nicht der Fall sein, wird automatisch auf den default Text zurückgegriffen. In dem Fall ist das im Moment noch die Deutsche Version. Kopiert ihr eine weitere Sprache ein, wird ganz sicher auf Deutsch zurückgegriffen, es sei denn ihr legt eine eigene Version unter `/doc/Lang/[xx_XX]/` an.

## Für Entwickler

Die Sprachfiles werden alle nach `/src/Lang` kopiert und benutzen als Ordnername den ISO-Code der jeweiligen Sprache, das Sprachfile selbst erhält immer den Dateinamen `lang.php`. Es ist darauf zu achten, dass die einzelnen Einträge *IMMER* mit der gleichen Zeilennummer erscheinen! Hast du keine Übersetzung für eine Variable innerhalb des Sprachtemplates gefunden, dann nutze Englisch als Vorlage dafür.

## Selbstgebeute Sprachfiles

Alle Änderungen die du in den Original Sprachfiles durchführst werden bei Updates automatisch überschrieben. Wenn du Änderungen durchführen möchstest, dann nutze eine weitere Datei als `lang.self.php` und füge sie in den gleichen Sprachordner ein wie das Original.

Die `lang.php` lädt, wenn vorhanden, automatisch deine `lang.self.php` und ersetzt die von dir ersetzten Schlüssel durch deine eigenen. ***Wichtig***: Die Keys müssen die gleichen sein, sie werden dann lediglich durch deine Inhalte ersetzt. Deine eigene Datei wird nicht vom System verändert oder bei Updates verändert oder gelöscht.
