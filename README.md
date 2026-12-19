# OpenVPN-WebAdmin

## Release 2.1.x

**All good things take time!**

I hope you like it as much as I do. I have spent over two years working on this release. Arriving a year later than announced, here is the new, completely rewritten version of **OpenVPN-WebAdmin**.

### A web-based administration interface for OpenVPN servers

OpenVPN-WebAdmin is an open-source PHP application for managing and administering an OpenVPN server through a web browser. The project provides a clear and user-friendly administration interface for handling recurring administrative tasks without having to perform every step directly from the command line.

The application is aimed particularly at self-hosted infrastructures, private networks and smaller environments where administrators want to retain full control over their OpenVPN installation.

[System-Preview](https://ovpnwa.361-grad.eu/)

Admin Login: admin|admin
User Login: test|test

---

### Update information: Version 2.0.x to 2.1.0

Due to changes to the update procedures, please follow these steps once to update

```bash
cd /opt/openvpn-webadmin-src
git pull
./openvpn-webadmin-src/server/installation/update.sh
```

Then follow the instructions. In future, the script will automatically update the update script as well.

---

## Setup documentation

[🇩🇪 German documentation](doc/setup/README_DE.md)

[🇬🇧 English documentation](doc/setup/README.md)

[🇫🇷 French documentation](doc/setup/README_FR.md)

## Screenshots

![Login preview](doc/img/login_2.png)

![Administration overview](doc/img/overview.png)

![User management](doc/img/useradmin.png)

## Project goals

OpenVPN-WebAdmin is based on a few fundamental principles:

- **Self-hosted:** The application runs on your own infrastructure.
- **Multilingual:** The system has been designed for multilingual operation from the outset. Add a new language – that's it.
- **Help:** A dedicated help page can be created for each context entry and each page. These can also be multilingual. Create a new one – that's it.
- **Privacy:** No external services or CDNs are required to serve the frontend.
- **Independence:** Neither a Docker environment nor cloud-based infrastructure is required.
- **For developers:** A dedicated, searchable system allows you to explore the included PHP scripts by their functions and classes.

### System requirements

Developed and tested on **Debian 13**. A bare-bones operating system is sufficient. The installation script automatically installs all required libraries, depending on the selected setup configuration.

## Features

### Web-based administration

OpenVPN-WebAdmin provides a browser-based interface for administrative tasks. The user interface is based on AdminLTE 4.

The admin dashboard shows the connection count and received, sent and total traffic for the current database month in GB (1 GB = 1024³ bytes). Connections are assigned by their start time; traffic is updated by the disconnect script when a connection ends, so ongoing connections do not have up-to-date traffic values.

### User and client management

Users are managed centrally through the database. Each user is assigned their own OpenVPN client identity. The username is used as the Common Name (CN) of the corresponding client certificate. A fixed VPN IP address can be assigned to each user. The assignment is handled by the OpenVPN connection scripts. When a connection is established, the assigned address is retrieved from the database and made available to OpenVPN. This provides transparent and centrally managed IP address allocation, rather than relying solely on dynamically assigned client addresses.

### OpenVPN integration

OpenVPN-WebAdmin has its own connection and disconnection scripts for logging user activity. These scripts communicate with the application database and process the corresponding connection events. The web application and the OpenVPN server remain separate components. The web application does not require unrestricted root privileges for regular user administration.

**Exception:** After new users have been created, a script must be executed on the server. It is used to create and manage certificates and their private keys. This deliberately remains outside the web application, preventing sensitive cryptographic key material from being directly controlled by the web interface.

## Security aspects

Security is an essential part of the project architecture. The fundamental principles include:

**Separation of responsibilities**

The PHP application, database and OpenVPN service have clearly separated responsibilities. The web application does not require unrestricted system privileges for regular administration.

**External certificate management**

Private keys and certificates are not created or managed by the web application. Their creation and deployment remain separate administrative tasks.

**Controlled file permissions**

Application files, configuration files and OpenVPN integration scripts are installed with defined ownership and permissions.

**Local frontend dependencies**

The application does not rely on external CDN providers or their delivery services.

**Controlled installation**

The installer explicitly collects and checks the required configuration parameters before the actual installation begins. Security also depends on the correct configuration of the underlying Linux system, database, web server and OpenVPN service.

## Licence

OpenVPN-WebAdmin is released under the terms of the **GNU Affero General Public License Version 3.0 (AGPL-3.0)**.

The full licence text can be found in the file [LICENSE.md](LICENSE.md).

## Project

**GitHub repository:** [Wutze/OpenVPN-WebAdmin](https://github.com/Wutze/OpenVPN-WebAdmin)

Bug reports, suggestions for improvement and contributions to further development are welcome via the project's issue tracker.

---

*OpenVPN-WebAdmin – Managing your own OpenVPN infrastructure. Under your own control.*
