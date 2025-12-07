COMPOSE=--file docker-compose.yml  # Теперь в корне
ENV=--env-file .env

# Определяем команду docker compose
DOCKER_COMPOSE=docker compose

init: prepare-env build up composer-install migrate

prepare-env:
	cp .env.example .env

build:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) build --no-cache

composer-install:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) exec php bash -c "composer install --no-interaction --prefer-dist --optimize-autoloader"

up:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) up -d

down:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) down --remove-orphans

stop:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) stop

start:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) start

restart:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) restart

ps:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) ps

logs:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) logs -f

logs-php:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) logs -f php

logs-nginx:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) logs -f nginx

logs-db:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) logs -f db

shell-php:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) exec php bash

shell-frontend:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) exec frontend bash

shell-db:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) exec db bash

shell-nginx:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) exec nginx sh

migrate:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) exec php bash -c "php artisan migrate"

migrate-down:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) exec php bash -c "php artisan migrate:rollback --step=$(step)"

seed:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) exec php bash -c "php artisan db:seed"

key:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) exec php bash -c "php artisan key:generate"

optimize:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) exec php bash -c "php artisan optimize"

fresh:
	$(DOCKER_COMPOSE) $(COMPOSE) $(ENV) exec php bash -c "php artisan migrate:fresh --seed"
