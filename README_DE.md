# OpenVPN-WebAdmin

## Release 2.1.x

**Was lange währt, wird gut!**

Ich hoffe, es gefällt euch ebenso wie mir. Über zwei Jahre habe ich an dieser Neuveröffentlichung gearbeitet. Ein Jahr später als angekündigt kommt nun die neue, vollständig neu geschriebene Version von **OpenVPN-WebAdmin**.

### Eine webbasierte Administrationsoberfläche für OpenVPN-Server

OpenVPN-WebAdmin ist eine Open-Source-PHP-Anwendung zur Verwaltung und Administration eines OpenVPN-Servers über einen Webbrowser. Das Projekt bietet eine übersichtliche und benutzerfreundliche Administrationsoberfläche, mit der sich wiederkehrende Verwaltungsaufgaben erledigen lassen, ohne dafür jeden Arbeitsschritt direkt auf der Kommandozeile ausführen zu müssen.

Die Anwendung richtet sich insbesondere an selbst betriebene Infrastrukturen, private Netzwerke und kleinere Umgebungen, in denen Administratoren die vollständige Kontrolle über ihre OpenVPN-Installation behalten möchten.

[System-Preview](https://ovpnwa.361-grad.eu/)

Admin Login: admin|admin
User Login: test|test

---

### Update Info Version 2.0.x zu 2.1.0

Wegen Änderungen der Update-Routinen einmalig diesen Weg zum Update machen

```bash
cd /opt/openvpn-webadmin-src
git pull
./openvpn-webadmin-src/server/installation/update.sh
```

Danach den Anweisungen folgen. In Zukunft updatet das Script selbsttätig auch das update-Script.

---

## Setup-Dokumentation

[🇩🇪 Dokumentation Deutsch](doc/setup/README_DE.md)

[🇬🇧 Documentation English](doc/setup/README.md)

[🇫🇷 Documentation Français](doc/setup/README_FR.md)

## Screenshots

![Login-Vorschau](doc/img/login_2.png)

![Administrationsübersicht](doc/img/overview.png)

![Benutzerverwaltung](doc/img/useradmin.png)

## Projektziele

OpenVPN-WebAdmin basiert auf einigen grundlegenden Prinzipien:

- **Selbst gehostet:** Die Anwendung wird auf der eigenen Infrastruktur betrieben.
- **Mehrsprachigkeit:** Das System ist von Anfang an auf den mehrsprachigen Betrieb ausgelegt. Neue Sprache hinzufügen - fertig.
- **Hilfestellungen:** Zu jedem Kontexteintrag und jeder Seite kann eine eigene Hilfeseite erstellt werden. Auch diese können mehrsprachig sein. Neu anlegen - fertig.
- **Datenschutz:** Für die Bereitstellung des Frontends werden keine externen Dienste oder CDNs benötigt.
- **Unabhängigkeit:** Es wird weder eine Docker-Umgebung noch eine cloudbasierte Infrastruktur vorausgesetzt.
- **Für Entwickler:** Es gibt ein eigenes, durchsuchbares System, um die enthaltenen PHP-Skripte nach ihren Funktionen und Klassen zu durchsuchen.

### Systemvoraussetzungen

Getestet und entwickelt unter **Debian 13**. Ein "nacktes" Betriebssystem genügt. Das Installationsskript installiert automatisch alle notwendigen Bibliotheken, abhängig von der gewählten Setup-Konfiguration.

## Funktionen

### Webbasierte Administration

OpenVPN-WebAdmin stellt eine browserbasierte Oberfläche für administrative Aufgaben bereit. Die Benutzeroberfläche basiert auf AdminLTE 4

Das Admin-Dashboard zeigt die Anzahl der Verbindungen und den empfangenen, gesendeten und gesamten Traffic des aktuellen Datenbankmonats in GB (1 GB = 1024³ Bytes). Maßgeblich ist der Verbindungsbeginn, die Traffic-Werte werden vom Trennungsskript beim Verbindungsende aktualisiert und sind für laufende Verbindungen daher nicht aktuell.

### Benutzer- und Clientverwaltung

Die Benutzer werden zentral über die Datenbank verwaltet. Jedem Benutzer wird eine eigene OpenVPN-Client-Identität zugeordnet. Der Benutzername wird dabei als Common Name (CN) des entsprechenden Client-Zertifikats verwendet. Jedem Benutzer kann eine feste VPN-IP-Adresse zugewiesen werden. Die Zuordnung erfolgt über die OpenVPN-Verbindungsskripte. Beim Verbindungsaufbau wird die zugewiesene Adresse aus der Datenbank abgerufen und OpenVPN zur Verfügung gestellt. Dadurch entsteht eine nachvollziehbare und zentral verwaltete IP-Adressvergabe, anstatt ausschließlich auf dynamisch zugewiesene Client-Adressen zurückzugreifen.

### Integration in OpenVPN

OpenVPN-WebAdmin besitzt eigene Verbindungs- und Trennungsskripte zur Protokollierung der Benutzeraktivitäten. Diese Skripte kommunizieren mit der Anwendungsdatenbank und verarbeiten die zugehörigen Verbindungsereignisse. Die Webanwendung und der OpenVPN-Server bleiben eigenständige Komponenten. Für die reguläre Benutzerverwaltung benötigt die Webanwendung keine uneingeschränkten Root-Rechte.

**Ausnahme:** Nachdem neue Benutzer angelegt werden, muss ein Skript auf dem Server ausgeführt werden. Dieses dient der Erstellung und Verwaltung von Zertifikaten und deren privaten Schlüsseln. Das bleibt bewusst außerhalb der Webanwendung. Dadurch wird vermieden, dass sensibles kryptografisches Schlüsselmaterial unmittelbar der Weboberfläche unterliegt.

## Sicherheitsaspekte

Sicherheit ist ein wesentlicher Bestandteil der Projektarchitektur. Zu den grundlegenden Prinzipien gehören:

**Trennung der Zuständigkeiten**

PHP-Anwendung, Datenbank und OpenVPN-Dienst haben klar voneinander getrennte Aufgaben. Die Webanwendung benötigt für die reguläre Administration keine uneingeschränkten Systemrechte.

**Externe Zertifikatsverwaltung**

Private Schlüssel und Zertifikate werden nicht durch die Webanwendung erstellt oder verwaltet. Ihre Erstellung und Bereitstellung bleiben separate administrative Aufgaben.

**Kontrollierte Dateiberechtigungen**

Anwendungsdateien, Konfigurationsdateien und OpenVPN-Integrationsskripte werden mit definierten Eigentümern und Berechtigungen installiert.

**Lokale Frontend-Abhängigkeiten**

Die Anwendung ist nicht auf externe CDN-Anbieter oder deren Bereitstellungsdienste angewiesen.

**Kontrollierte Installation**

Das Installationsprogramm erfasst und überprüft die erforderlichen Konfigurationsparameter ausdrücklich, bevor die eigentliche Installation beginnt. Die Sicherheit hängt darüber hinaus von der korrekten Konfiguration des zugrunde liegenden Linux-Systems, der Datenbank, des Webservers und des OpenVPN-Dienstes ab.

## Lizenz

OpenVPN-WebAdmin wird unter den Bedingungen der **GNU Affero General Public License Version 3.0 (AGPL-3.0)** veröffentlicht.

Der vollständige Lizenztext befindet sich in der Datei [LICENSE.md](LICENSE.md).

## Projekt

**GitHub-Repository:** [Wutze/OpenVPN-WebAdmin](https://github.com/Wutze/OpenVPN-WebAdmin)

Fehlerberichte, Verbesserungsvorschläge und Beiträge zur Weiterentwicklung sind über den Issue-Tracker des Projekts willkommen.

---

*OpenVPN-WebAdmin - Die Verwaltung deiner eigenen OpenVPN-Infrastruktur. Unter deiner eigenen Kontrolle.*