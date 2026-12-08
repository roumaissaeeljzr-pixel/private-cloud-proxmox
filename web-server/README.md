# Web Server — Apache & PHP

This directory documents the web-server part of the **Private Cloud Infrastructure** project.

## 1. Role

The web server receives HTTP requests and executes PHP code. PHP connects to a separate MySQL server using the MySQLi extension.

The two services run on independent Ubuntu virtual machines.

## 2. Environment

| Component | Details |
|---|---|
| Operating system | Ubuntu |
| Web server | Apache2 |
| Server-side language | PHP |
| Database extension | MySQLi (`php-mysql`) |
| HTTP port | TCP 80 |
| Final web VM IP | `192.168.237.11` |
| Final database VM IP | `192.168.237.12` |

During initial preparation, the IP addresses were `192.168.199.129` (web) and `192.168.199.130` (database). They changed after integration into Proxmox VE.

## 3. Installation

Run these commands on the web VM:

```bash
sudo apt update
sudo apt install apache2 php libapache2-mod-php php-mysql -y
sudo systemctl enable --now apache2
```

Verify the installation:

```bash
sudo systemctl status apache2
php -v
php -m | grep mysqli
```

Apache serves website files from:

```text
/var/www/html/
```

Test Apache by opening:

`http://192.168.237.11`

## 4. PHP–MySQL Connection

The project used a PHP file named `test.php` to verify the connection to the remote database.

Create it:

```bash
sudo nano /var/www/html/test.php
```

Example code:

```php
<?php
$conn = new mysqli(
    "192.168.237.12",
    "webuser",
    "YOUR_DATABASE_PASSWORD",
    "cloud_project"
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "SUCCESS! Apache PHP is connected to the remote MySQL server!";
?>
```

Replace `YOUR_DATABASE_PASSWORD` with the actual password configured on the database VM. **Never commit the real password to GitHub.**

Open:

`http://192.168.237.11/test.php`

A success message confirms that Apache received the request, PHP executed, and MySQLi established an authenticated connection to the remote database.

## 5. Network Tests

From the web VM, check connectivity to the database:

```bash
ping -c 4 192.168.237.12
nc -zv -w 5 192.168.237.12 3306
```

The second command checks whether the MySQL TCP port is reachable.

## 6. Proxmox Integration

After integration into Proxmox VE:

- The web VM used `192.168.237.11`.
- The database VM used `192.168.237.12`.
- The database IP in `test.php` was updated.
- The MySQL application account was updated to allow connections from `192.168.237.11`.
- The PHP–MySQL connection was tested again successfully.

## 7. Security

- Never commit database passwords or secrets.
- Restrict MySQL access to the web VM.
- Do not expose port `3306` to the entire network.
- Remove or restrict access to `test.php` after testing.

## 8. Folder Structure

```text
web-server/
├── README.md
└── php/
    └── test.php
```

No separate custom Apache configuration file is included because the project did not provide one.