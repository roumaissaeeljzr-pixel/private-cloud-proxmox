#!/bin/bash
set -e

SOURCE="/backup/samba/"
DESTINATION="/srv/samba/"

if [ ! -d "$SOURCE" ]; then
    echo "Backup directory not found!"
    exit 1
fi

echo "Restoration preview:"
sudo rsync -avn "$SOURCE" "$DESTINATION"

read -r -p "Confirm restoration (y/n): " CONFIRM

if [ "$CONFIRM" = "y" ]; then
    sudo rsync -av "$SOURCE" "$DESTINATION"
    echo "Restoration completed successfully."
else
    echo "Restoration cancelled."
fi
