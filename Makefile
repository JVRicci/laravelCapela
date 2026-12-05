.PHONY: up down stop ps logs shell node-shell artisan composer npm npx build tinker migrate seed fresh setup

up:
	docker compose up -d --remove-orphans

down:
	docker compose down

stop:
	docker compose stop

ps:
	docker compose ps

logs:
	docker compose logs -f $(svc)

shell:
	docker compose exec app bash

node-shell:
	docker compose exec node sh

tinker:
	docker compose exec app php artisan tinker

migrate:
	docker compose exec app php artisan migrate

seed:
	docker compose exec app php artisan db:seed

fresh:
	docker compose exec app php artisan migrate:fresh --seed

artisan:
	docker compose exec app php artisan $(cmd)

composer:
	docker compose exec app composer $(cmd)

npm:
	docker compose exec node npm $(cmd)

npx:
	docker compose exec node npx $(cmd)

build:
	docker compose exec node npm run build

setup:
	@test -f .env || cp .env.example .env
	docker compose up -d --build --remove-orphans
	docker compose exec app composer install
	docker compose exec app sh -c 'grep -q "^APP_KEY=.\+" .env || php artisan key:generate'
	docker compose exec app sh -c '[ -L public/storage ] || php artisan storage:link'
	docker compose exec app php artisan migrate --seed