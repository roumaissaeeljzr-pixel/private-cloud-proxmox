# Private Cloud - Storage and Security

## Author

Noussaiba El Jazzar

## Project

Private cloud infrastructure using Proxmox VE.

## Environment

- Ubuntu 22.04.5 LTS
- Oracle VirtualBox
- 4 GB RAM
- 2 virtual CPUs
- 25 GB virtual disk

## Technologies

- Samba: file sharing
- Linux users and groups: access control
- UFW: network security
- Rsync: backup and restoration
- Cron: backup automation

## Shared directories

| User | Commun | Projets | Administration |
|---|---|---|---|
| cloudadmin | Yes | Yes | Yes |
| employe1 | Yes | Yes | No |
| employe2 | Yes | No | No |

## Repository structure

- samba/: Samba installation and configuration
- access-control/: users, groups and permissions
- firewall/: UFW configuration
- backup/: backup, restoration and cron scheduling
- tests/: automated Linux permission tests
- screenshots/: optional validation screenshots

## Network configuration

- NAT interface: enp0s3
- Host-only interface: enp0s8
- Private network: 192.168.56.0/24
- Server IP: 192.168.56.101
- SMB port: TCP 445

Network settings must be adapted after Proxmox import.

## Backup strategy

- Source: /srv/samba/
- Destination: /backup/samba/
- Daily backup: 23:00
- Log file: /var/log/samba-backup.log

The backup is stored locally and does not replace
an independent external backup.

## Validation

- Samba access from Windows: validated
- User permissions: validated
- Firewall connectivity: validated
- Automated backup: validated
- File restoration and SHA-256 verification: validated
- Proxmox integration: pending validation

The repository scripts must be tested before deployment
on a new Ubuntu server.

## Security

Passwords and virtual machine images are not included
in this repository.
