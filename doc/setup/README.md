# Overview

[🇩🇪 German documentation](README_DE.md)

[🇬🇧 English documentation](README.md)

[🇫🇷 French documentation](README_FR.md)

## Installation

### System requirements

Developed and tested on **Debian 13**. A bare-bones operating system with `wget` is sufficient. The installation script automatically installs all required libraries, depending on the selected setup configuration.

The setup requires a **configured MariaDB database**, which can be hosted locally or remotely. If needed, and if you select the appropriate option during installation, the setup can also install a local database.

## Setup

Run the setup as `root`:

```bash
bash <(wget -qO- 'https://github.com/Wutze/OpenVPN-WebAdmin/raw/refs/heads/main/setup.sh')
```

The setup is available in German, English and French. Follow the questions and instructions. The OpenVPN-WebAdmin frontend is installed first.

You can choose between several options, which should hopefully be self-explanatory.

Enable the optional dark system layout with `'layout_theme' => 'orbit'` in `config/config.php`. Without this setting, or with `classic`, the existing layout remains unchanged. The login theme is selected separately using `loginpath`.

During setup, you can enable or disable the automatic version check. If enabled, the TXT record of the configured host (default: `ovpn.361-grad.eu`) is checked. A notification appears only if the record contains a newer valid version in `X.Y.Z` format. The result, including DNS errors, is cached in `storage/cache/` for 12 hours; there are no downloads or automatic updates. The option and DNS host can be changed in `config/config.php` using `update_check` and `update_check_dns_host`.

The installed version is determined from the highest version key in `storage/updates/setup-status.json`. If the file is missing or invalid, no update notification is displayed.

Once setup has completed successfully and the web server has been configured, you can log in using the credentials you entered earlier.

At the very end, the setup refers you to `firewall-install.sh`. I recommend using it, as it automatically configures routing and interfaces. Of course, you can also do this manually; the choice is yours. One small note: `firewall.conf` will probably need to be adjusted to match your network interfaces.

![OpenVPN-WebAdmin Setup](../img/setup-demo.gif)

### Setting up OpenVPN and RSA keys

Next, run the following script:

```bash
/opt/openvpn-webadmin-src/server/installation/openvpn-setup-easyrsa.sh
```

The setup ensures that Easy-RSA and the OpenVPN server are installed. As no keys have been generated yet, the setup asks for some details required to issue the certificates. The script then takes a few minutes, as generating the `dh.pem` file in particular can take some time.

Once completed successfully, you will have a working OpenVPN configuration. However, connections to the server will not yet be possible. You must first create users and generate their keys.

### Creating users

After creating new users, you must run the `openvpn-setup-easyrsa.sh` script again to issue their certificates.

```bash
/opt/openvpn-webadmin-src/server/installation/openvpn-setup-easyrsa.sh
```

You can choose either to renew the server certificate or to generate certificates for the users. The required data is retrieved from the database and stored securely.

## Important

**After setup and installation of the OpenVPN server, it is recommended that you reboot the entire system. Only after the reboot can you be sure that connections to the server will work.**

## System update

You can run a system update at any time using the following script:

```bash
cd /opt/openvpn-webadmin-src
git pull
/opt/openvpn-webadmin-src/server/installation/update.sh
```

Your local repository at `/opt/openvpn-webadmin-src/` should then be up to date. Your website is subsequently updated from this repository. Your configuration files are not changed. Your own `style.css` and other customisations are also preserved.

Setup saves installation paths in `/etc/ovpn/ovpn.conf`. The update reads this file and creates it after a successful update if missing; an existing file is preserved. Older files without an OpenVPN scripts path use the default path.

If a migration fails, the update stops. Before trying again, check the database and status file: in particular, MySQL/MariaDB DDL statements may already have been executed if a SQL file fails partway through or its status cannot be saved. Migration files should therefore be repeatable wherever possible. Downgrades are not supported.

It's your system – customise it however you like. ;)

No additional files are deleted. Only modified system files are replaced with the latest versions without prompting you.

## Android client – Important!

Connection problems may occur when setting up the OpenVPN client on Android. Configure the client as shown in the image.

![Image](../img/de.blinkt.openvpn.png)
