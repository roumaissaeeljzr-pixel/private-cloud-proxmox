# Database Server — MySQL

This directory documents the database-server part of the **Private Cloud Infrastructure** project.

## 1. Role

The database server stores application data and allows the web server to access it remotely.

MySQL runs on a separate Ubuntu virtual machine from Apache and PHP.

## 2. Environment

| Component | Details |
|---|---|
| Operating system | Ubuntu |
| Database management system | MySQL Server |
| Database name | `cloud_project` |
| Application user | `webuser` |
| MySQL port | TCP 3306 |
| Final database VM IP | `192.168.237.12` |
| Final web VM IP | `192.168.237.11` |

During initial preparation, the database VM used `192.168.199.130` and the web VM used `192.168.199.129`.

## 3. MySQL Installation

Run these commands on the database VM:

```bash
sudo apt update
sudo apt install mysql-server -y
sudo systemctl enable --now mysql
```

Check the service:

```bash
mysql --version
sudo systemctl status mysql
```

## 4. Remote Access Configuration

The database must accept connections from the separate web VM.

In the MySQL server configuration, the following setting was used:

```ini
bind-address = 0.0.0.0
```

This allows MySQL to listen on all IPv4 interfaces. It does not, by itself, authorize every client to log in.

Restart MySQL after changing the setting:

```bash
sudo systemctl restart mysql
```

## 5. Database and Application User

The project used the database `cloud_project` and an application account named `webuser`.

During initial preparation, the web VM address was `192.168.199.129`. The following SQL commands were used:

```sql
CREATE DATABASE cloud_project;

CREATE USER 'webuser'@'192.168.199.129'
IDENTIFIED BY 'YOUR_DATABASE_PASSWORD';

GRANT ALL PRIVILEGES ON cloud_project.*
TO 'webuser'@'192.168.199.129';

FLUSH PRIVILEGES;
```

Replace `YOUR_DATABASE_PASSWORD` with your actual password. Never publish the real password in the repository.

**Note:** The project report confirms that the `users` table was present, but does not provide its creation script. Therefore, this repository does not include a database schema file.

## 6. Proxmox Integration

After importing the VMs into Proxmox VE, the final network addresses changed:

- Database VM: `192.168.237.12`
- Web VM: `192.168.237.11`

The existing MySQL account was updated to authorize the new web-server IP:

```sql
SHOW GRANTS FOR 'webuser'@'192.168.199.129';

RENAME USER 'webuser'@'192.168.199.129'
TO 'webuser'@'192.168.237.11';

SHOW GRANTS FOR 'webuser'@'192.168.237.11';
```

The existing database and table were preserved; they were not recreated during integration.

## 7. Connectivity Tests

From the web VM, test the connection to the database:

```bash
ping -c 4 192.168.237.12
nc -zv -w 5 192.168.237.12 3306
```

To check the database and its tables from the MySQL console:

```sql
USE cloud_project;
SHOW TABLES;
```

The PHP–MySQL connection was also tested successfully from the web VM.

## 8. Security Recommendations

- Use a strong database password.
- Never commit passwords or credentials to GitHub.
- Restrict MySQL access to the web VM only.
- Configure firewall rules to limit access to TCP port `3306`.
- Rotate the application password.

During the final connectivity check, the MySQL firewall was inactive. Restricting access to the web VM remains a recommended improvement.

## 9. Repository Contents

```text
database/
└── README.md
```

This folder contains the database documentation. No separate SQL schema or custom MySQL configuration file is included.