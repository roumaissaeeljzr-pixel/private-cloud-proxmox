#!/bin/bash

set -e

echo "Creating groups..."

for group in cloudusers cloudadmins cloudprojects
do
    if ! getent group "$group" > /dev/null
    then
        sudo groupadd "$group"
    fi
done

echo "Creating users..."

for user in cloudadmin employe1 employe2
do
    if ! id "$user" > /dev/null 2>&1
    then
        sudo useradd -M -s /usr/sbin/nologin "$user"
    fi
done

echo "Assigning groups..."

sudo usermod -aG cloudusers,cloudadmins,cloudprojects cloudadmin
sudo usermod -aG cloudusers,cloudprojects employe1
sudo usermod -aG cloudusers employe2

echo "Creating Samba accounts..."

sudo smbpasswd -a cloudadmin
sudo smbpasswd -a employe1
sudo smbpasswd -a employe2

sudo smbpasswd -e cloudadmin
sudo smbpasswd -e employe1
sudo smbpasswd -e employe2

echo "Verifying users..."

id cloudadmin
id employe1
id employe2

sudo pdbedit -L

echo "User configuration completed."