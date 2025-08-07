ifneq (,$(wildcard ./.env))
    include .env
endif

############## MAIN PART
### Docker
DOCKER 		  ?= docker compose --project-name ${APP_NAME}
DOCKER_UP     ?= ${DOCKER} ${COMPOSE_FILE} up -d
DOCKER_EXEC   ?= ${DOCKER} ${COMPOSE_FILE} exec
COMPOSE       ?= docker-compose.yml

COMPOSE_FILE = -f ${COMPOSE}

### APP
APP_NAME            ?= girus
MYSQL_ROOT_PASSWORD ?= secret

### GOOSE
GOOSE_RUN 	?= docker run --rm --network=girus_girus -a stderr -a stdout -e MYSQL_USER=${MYSQL_USER} -e MYSQL_DATABASE=${MYSQL_DATABASE} -e MYSQL_HOST="girus_mysql-5.7_1" -e MYSQL_PASSWORD=${MYSQL_PASSWORD} -e GOOSE_COMMAND=
GOOSE_BUILD ?= $$(docker build --file=./goose/Dockerfile . -q)

### ========================= BUILD
build:
	make stop && make clean && make start && make init-db

rebuild:
	make stop && make clean-all && make start && make init-db

wait-mysql:
	@echo "Wait for MySQL..."
	docker exec -i ${APP_NAME}_mysql-5.7_1 sh -c 'until mysql -uroot -p${MYSQL_ROOT_PASSWORD} -e "\q" > /dev/null 2>&1; do echo -n "."; sleep 1; done'
	@echo "MySQL are ready"

init-db:
	make wait-mysql
	docker exec -i ${APP_NAME}_mysql-5.7_1 sh -c 'mysql -uroot -p${MYSQL_ROOT_PASSWORD} < /dump/users.sql'
	docker exec -i ${APP_NAME}_mysql-5.7_1 sh -c 'mysql -uroot -p${MYSQL_ROOT_PASSWORD} -e "drop database if exists ${MYSQL_DATABASE}; create database ${MYSQL_DATABASE}"'
	docker exec -i ${APP_NAME}_mysql-5.7_1 sh -c 'zcat /dump/getinruss2.sql.zip | mysql -uroot -p${MYSQL_ROOT_PASSWORD} --database=${MYSQL_DATABASE} --default-character-set=utf8'
	make migrations

migrations:
	docker exec -i ${APP_NAME}_mysql-5.7_1 sh -c 'for f in `ls /migrations/*|sort -V`; do echo $$f; mysql -uroot -p${MYSQL_ROOT_PASSWORD} --database=${MYSQL_DATABASE} --default-character-set=utf8 < $$f; wait; done;'

### ========================= EXEC
run:
	${DOCKER_UP}

start:
	make run

stop:
	${DOCKER} down

restart:
	make stop && make start

clean-db:
	sudo rm -rf mysql-5.7/data/*
	sudo rm -rf mysql-5.7/logs/*

clean-nginx:
	sudo rm -rf nginx/logs/*

clean-projects:
	sudo rm -rf projects/logs/*
	sudo rm -rf projects/tmp/*

clean:
	make clean-db && make clean-nginx && make clean-projects

clean-all:
	${DOCKER} down --rmi all && make clean

reset_db:
	make stop && make clean-db && make start && make init-db


### ========================= GOOSE
goose_status:
	@ ${GOOSE_RUN}status ${GOOSE_BUILD}

goose_up:
	@ ${GOOSE_RUN}up ${GOOSE_BUILD}

goose_redo:
	@ ${GOOSE_RUN}redo ${GOOSE_BUILD}

goose_down:
	@ ${GOOSE_RUN}down ${GOOSE_BUILD}

goose_create:
	@read -p "Enter migration name:" migname; \
	${GOOSE_RUN}create -v $$(pwd)/goose/migrations:/migrations -e MIGRATION_NAME=$$migname ${GOOSE_BUILD}


### ========================= APP
sh:
	${DOCKER_EXEC} php-7.1 sh

db:
	docker exec -it ${APP_NAME}_mysql-5.7_1 mysql -uroot -p${MYSQL_ROOT_PASSWORD} --default-character-set=utf8 ${MYSQL_DATABASE}

reindex:
	docker exec -i ${APP_NAME}_sphinx_1 sh -c 'touch /var/run/reload/reload.flag'

sphinx-logs:
	docker logs -f ${APP_NAME}_sphinx_1
