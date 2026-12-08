#!/bin/bash

ERRORS=0

check_access() {
    USER="$1"
    DIRECTORY="$2"
    EXPECTED="$3"

    if sudo -u "$USER" test -r "$DIRECTORY" &&
       sudo -u "$USER" test -w "$DIRECTORY" &&
       sudo -u "$USER" test -x "$DIRECTORY"; then
        RESULT="allowed"
    else
        RESULT="denied"
    fi

    if [ "$RESULT" = "$EXPECTED" ]; then
        echo "[PASS] $USER -> $DIRECTORY : $RESULT"
    else
        echo "[FAIL] $USER -> $DIRECTORY : $RESULT"
        ERRORS=$((ERRORS + 1))
    fi
}

check_access cloudadmin /srv/samba/commun allowed
check_access cloudadmin /srv/samba/administration allowed
check_access cloudadmin /srv/samba/projets allowed

check_access employe1 /srv/samba/commun allowed
check_access employe1 /srv/samba/administration denied
check_access employe1 /srv/samba/projets allowed

check_access employe2 /srv/samba/commun allowed
check_access employe2 /srv/samba/administration denied
check_access employe2 /srv/samba/projets denied

echo "Failed tests: $ERRORS"

exit "$ERRORS"
