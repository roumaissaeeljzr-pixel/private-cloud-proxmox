#!/bin/bash

set -e

echo "Configuring directory ownership..."

sudo chown root:cloudusers /srv/samba/commun
sudo chown root:cloudadmins /srv/samba/administration
sudo chown root:cloudprojects /srv/samba/projets

echo "Configuring permissions..."

sudo chmod 2770 /srv/samba/commun
sudo chmod 2770 /srv/samba/administration
sudo chmod 2770 /srv/samba/projets

echo "Verifying permissions..."

ls -ld /srv/samba/*

echo "Permissions configured successfully."