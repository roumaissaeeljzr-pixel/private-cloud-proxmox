#!/usr/bin/env bash

set -euo pipefail

pveum acl modify /vms/101 \
    --users web-khalil@pve \
    --roles PVEVMUser

pveum acl modify /vms/102 \
    --users web-khalil@pve \
    --roles PVEVMUser

pveum acl modify /vms/103 \
    --users storage-noussaiba@pve \
    --roles PVEVMUser

pveum acl list