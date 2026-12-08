#!/bin/bash

SOURCE="/srv/samba/"
DESTINATION="/backup/samba/"
LOG="/var/log/samba-backup.log"

umask 077
mkdir -p "$DESTINATION"
chown root:root /backup
chmod 700 /backup

echo "===== Backup: $(date) =====" >> "$LOG"

if rsync -av "$SOURCE" "$DESTINATION" >> "$LOG" 2>&1
then
    echo "Backup successful" >> "$LOG"
else
    echo "Backup failed" >> "$LOG"
    exit 1
fi

echo "=========================" >> "$LOG"
