# ENIAD — Private Cloud Infrastructure

Mini-projet Cloud Computing — Année universitaire 2026–2027

## Contexte

Ce projet porte sur la conception et le déploiement d'une infrastructure cloud privée permettant d'héberger et d'administrer plusieurs services informatiques sur un environnement virtualisé.

## Problématique

Comment mettre en place une infrastructure cloud privée fonctionnelle, centralisée et sécurisée, malgré les ressources matérielles limitées d'un ordinateur personnel ?

## Objectifs

- Déployer une plateforme de virtualisation avec Proxmox VE.
- Configurer le réseau et les espaces de stockage.
- Déployer et interconnecter plusieurs machines virtuelles.
- Mettre en place des services Web, MySQL et Samba.
- Gérer les utilisateurs, les permissions et les sauvegardes.
- Valider l'infrastructure à travers une application web de démonstration.

## Solution proposée

L'infrastructure repose sur VMware Workstation et Proxmox VE, avec trois machines virtuelles assurant des services complémentaires.

## Architecture

| Machine | Adresse IP | Service |
|---|---|---|
| Proxmox VE | 192.168.237.10 | Hyperviseur |
| VM-Web (101) | 192.168.237.11 | Apache et PHP |
| VM-Database (102) | 192.168.237.12 | MySQL |
| VM-Storage (103) | 192.168.237.13 | Samba |

## Technologies utilisées

VMware Workstation, Oracle VirtualBox, Proxmox VE, Ubuntu, Apache2, PHP, MySQL, Samba, CIFS, SSH et UFW.

## Organisation du dépôt

- `infrastructure/` : configuration et administration de Proxmox.
- `web-database/` : déploiement des services Apache, PHP et MySQL.
- `storage-security/` : configuration du stockage Samba et sécurisation.
- `cloud-interface/` : application web de démonstration.
- `docs/` : documentation et rapport du projet.

## Installation

L'installation nécessite un ordinateur supportant la virtualisation matérielle, VMware Workstation, Proxmox VE et les systèmes Ubuntu des trois serveurs.

Les fichiers README des différents modules détaillent les configurations et les étapes de déploiement.

## Exécution

1. Démarrer Proxmox VE.
2. Démarrer VM-Storage, VM-Database et VM-Web.
3. Vérifier les services Samba, MySQL et Apache.
4. Monter le partage Samba sur VM-Web.
5. Accéder à l'application depuis un navigateur sur le réseau privé.

Interface d'administration : https://192.168.237.10:8006

Application de démonstration : http://192.168.237.11/cloud/

Ces adresses sont accessibles depuis l'environnement réseau privé configuré, et non directement depuis Internet.

## Tests et validation

- Communication entre les machines virtuelles.
- Connexion Apache–PHP–MySQL.
- Ajout et suppression d'utilisateurs dans MySQL.
- Importation et téléchargement de fichiers sur Samba.
- Vérification des permissions.
- Snapshots, sauvegardes et restauration.
- Supervision des ressources de l'infrastructure.

## Limites

Cette infrastructure est destinée à un environnement pédagogique. Elle ne dispose pas encore de haute disponibilité, de redondance physique ni d'authentification applicative complète.

## Répartition du travail

- **DABA Siham** : infrastructure Proxmox, réseau, stockage, sauvegarde, intégration finale et application de démonstration.
- **El Garai Khalil** : serveur Web et base de données.
- **El Jazzar Noussaiba** : serveur de partage de fichiers et sécurisation.

## Établissement et encadrement

École Nationale de l'Intelligence Artificielle & du Digital — Berkane (ENIAD)

Cycle ingénieur — Intelligence Artificielle

Encadrant : Mohamed FARTITCHOU