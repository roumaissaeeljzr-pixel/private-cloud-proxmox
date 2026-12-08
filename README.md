Web Server and Database
This section documents the work completed by Khalil El Garai for the Private Cloud Infrastructure mini-project.
1. Scope of Work
My responsibility was to deploy and configure two independent Ubuntu virtual machines:
- Web Server: Apache2, PHP, and MySQLi.
- Database Server: MySQL Server.
The objective was to make the PHP application hosted on the web server connect to a MySQL database hosted on a separate machine. Both services were first tested in VMware Workstation and then integrated into the Proxmox VE private cloud.
2. Architecture
The application uses the following communication flow:
User's Browser
      |
      | HTTP – TCP 80
      v
Web VM – Apache2 + PHP
      |
      | MySQLi – TCP 3306
      v
Database VM – MySQL
Final integrated network configuration
Component	VM ID	Final IP address	Main service / port
Web Server	101	192.168.237.11	Apache / HTTP – TCP 80
Database Server	102	192.168.237.12	MySQL – TCP 3306


Both virtual machines are connected to the Proxmox bridge vmbr0 on the private network 192.168.237.0/24.
Important: During the initial preparation in VMware Workstation, the web and database IP addresses were 192.168.199.129 and 192.168.199.130. The addresses in the table above are the final addresses after integration into Proxmox.

3. Web Server Setup
The web server runs Ubuntu with Apache2 and PHP.
Install Apache, PHP, and MySQLi
sudo apt update
sudo apt install apache2 php libapache2-mod-php php-mysql -y
Enable and start Apache:
sudo systemctl enable --now apache2
sudo systemctl status apache2
Check PHP and the MySQLi extension:
php -v
php -m | grep mysqli
Apache receives HTTP requests, PHP executes the server-side code, and MySQLi allows PHP to communicate with the remote MySQL server.
4. Database Server Setup
MySQL Server is installed on the second Ubuntu virtual machine.
Install and start MySQL
sudo apt update
sudo apt install mysql-server -y
sudo systemctl enable --now mysql
sudo systemctl status mysql
mysql --version
Create the application database and user
The application uses a database named cloud_project and a dedicated account named webuser.

The following SQL illustrates the initial preparation configuration. Replace the password placeholder with a strong secret when configuring the server; never commit the real password to Git.
CREATE DATABASE cloud_project;

CREATE USER 'webuser'@'192.168.199.129'
IDENTIFIED BY '<YOUR_PASSWORD>';

GRANT ALL PRIVILEGES ON cloud_project.*
TO 'webuser'@'192.168.199.129';

FLUSH PRIVILEGES;
The users table was present in the database and used for a test query. The report does not include the table's creation script.
Allow remote MySQL connections
The MySQL configuration used:
bind-address = 0.0.0.0
This makes MySQL listen on IPv4 interfaces. The MySQL service was then restarted:
sudo systemctl restart mysql
MySQL uses TCP port 3306. Listening on all interfaces should be accompanied by firewall rules that restrict access to the web server.
5. PHP–MySQL Connection Test
A PHP test file named test.php was placed in Apache's web directory:

/var/www/html/test.php

Example connection code:
<?php
$conn = new mysqli(
    "192.168.199.130",
    "webuser",
    "<YOUR_PASSWORD>",
    "cloud_project"
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "SUCCESS! Apache PHP is connected to the remote MySQL server!";
?>
For the initial VMware test, the browser accessed:
http://192.168.199.129/test.php
A successful message confirmed that Apache served the page, PHP executed, and MySQLi established an authenticated connection to the remote database.
Network connectivity test
From the web server:
nc -zv 192.168.199.130 3306
This checks whether the MySQL TCP port is reachable. It does not, by itself, prove that SQL authentication works; the PHP connection test validates the authenticated application connection.
6. Integration into Proxmox VE
After the two virtual machines were imported into Proxmox, their network configuration changed to the final private network.
Final IP addresses
- Web VM: 192.168.237.11
- Database VM: 192.168.237.12
The PHP file still referenced the old database address, so its MySQL host was changed to:
"192.168.237.12"
The MySQL account was also updated to authorize the new web server IP. The existing account, privileges, and password were retained; the database was not recreated.

Run these SQL commands on the database server:
SHOW GRANTS FOR 'webuser'@'192.168.199.129';

RENAME USER 'webuser'@'192.168.199.129'
TO 'webuser'@'192.168.237.11';

SHOW GRANTS FOR 'webuser'@'192.168.237.11';
Final integration tests
From the web VM:
ping -c 4 192.168.237.12
nc -zv -w 5 192.168.237.12 3306
The database and table were also checked:
USE cloud_project;
SHOW TABLES;
The PHP test was repeated using the final database IP. The successful result confirmed an authenticated PHP-to-MySQL connection in the integrated private cloud.
7. Results
The following tasks were completed:
- Installed and configured Apache2 and PHP.
- Verified that the PHP MySQLi extension was available.
- Installed and started MySQL Server on a separate VM.
- Created the cloud_project database and the dedicated webuser account.
- Verified TCP connectivity between the web and database VMs.
- Tested an authenticated PHP–MySQL connection.
- Integrated both VMs into Proxmox and updated the IP configuration.
- Updated the MySQL account host restriction to the final web VM address.
- Repeated the connection test after integration.
8. Security Notes and Improvements
The project report identifies the following improvements:
- Restrict inbound MySQL access to the web VM (192.168.237.11) instead of leaving port 3306 broadly reachable.
- Enable and verify firewall filtering on the database VM.
- Rotate the application database password after integration.
- Keep credentials outside the PHP source code and never commit them to the repository.
- In a production setup, grant the application account only the SQL privileges it actually needs.