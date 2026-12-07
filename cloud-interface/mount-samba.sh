#!/usr/bin/env bash

set -euo pipefail

sudo apt install -y cifs-utils

sudo mkdir -p /mnt/cloud-share

if ! mountpoint -q /mnt/cloud-share; then
    sudo mount -t cifs //192.168.237.13/Commun /mnt/cloud-share \
        -o credentials=/root/.smb-cloud,uid=www-data,gid=www-data,file_mode=0660,dir_mode=0770,vers=3.0,nosuid,nodev,noexec
fi

findmnt -t cifs /mnt/cloud-share

sudo -u www-data mkdir -p /mnt/cloud-share/demo-web

sudo -u www-data test -w /mnt/cloud-share/demo-web

echo "Stockage cloud accessible."