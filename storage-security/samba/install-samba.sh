#!/bin/bash

set -e

echo "Updating packages..."
sudo apt update

echo "Installing Samba..."
sudo apt install samba -y

echo "Creating shared directories..."
sudo mkdir -p /srv/samba/{commun,administration,projets}

echo "Backing up Samba configuration..."
sudo cp -n /etc/samba/smb.conf /etc/samba/smb.conf.bak

echo "Enabling Samba service..."
sudo systemctl enable --now smbd

echo "Samba installation completed successfully."

samba --version