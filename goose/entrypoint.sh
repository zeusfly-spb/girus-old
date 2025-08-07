#!/bin/bash

DB_STRING="$MYSQL_USER:$MYSQL_PASSWORD@tcp($MYSQL_HOST)/$MYSQL_DATABASE?parseTime=true"

if [[ $GOOSE_COMMAND = "create" ]]; then
  goose create "$MIGRATION_NAME" sql
elif [[ $GOOSE_COMMAND = "redo" ]]; then
  goose mysql "$DB_STRING" redo
elif [[ $GOOSE_COMMAND = "status" ]]; then
  goose mysql "$DB_STRING" status
elif [[ $GOOSE_COMMAND = "down" ]]; then
  goose mysql "$DB_STRING" down
else
  goose mysql "$DB_STRING" up
fi
