#!/bin/bash
set -e

INTERFACE="${1:-enp0s8}"
NETWORK="${2:-192.168.56.0/24}"

sudo apt install -y ufw

sudo ufw default deny incoming
sudo ufw default allow outgoing

sudo ufw allow in on "$INTERFACE" from "$NETWORK" to any port 445 proto tcp

sudo ufw --force enable
sudo ufw status verbose
