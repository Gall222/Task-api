DOCKER_FOLDER_PATH=docker
COMPOSE=--file ${DOCKER_FOLDER_PATH}/docker-compose.yml
ENV=--env-file .env

init: prepare-env build up composer-install migrate

prepare-env:
	cp .env.example .env

build:
	docker-compose $(COMPOSE) $(ENV) build

composer-install:
	docker-compose $(COMPOSE) $(ENV) exec php bash -c "composer install --prefer-dist"

up:
	docker-compose $(COMPOSE) $(ENV) up -d

down:
	docker-compose $(COMPOSE) $(ENV) down

stop:
	docker-compose $(COMPOSE) $(ENV) stop

start:
	docker-compose $(COMPOSE) $(ENV) start

restart:
	docker-compose $(COMPOSE) $(ENV) restart

ps:
	docker-compose $(COMPOSE) $(ENV) ps

logs:
	docker-compose $(COMPOSE) $(ENV) logs

shell-php:
	docker-compose $(COMPOSE) $(ENV) exec php bash

shell-front:
	docker-compose $(COMPOSE) $(ENV) exec frontent bash

shell-db:
	docker-compose $(COMPOSE) $(ENV) exec db bash

shell-nginx:
	docker-compose $(COMPOSE) $(ENV) exec nginx bash

migrate:
	docker-compose $(COMPOSE) $(ENV) exec php bash -c "php artisan migrate"

migrate-down:
	docker-compose $(COMPOSE) $(ENV) exec php bash -c "php artisan migrate:rollback --step=$(step)"

seed:
	docker-compose $(COMPOSE) $(ENV) exec php bash -c "php artisan db:seed"
