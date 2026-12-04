.PHONY: up down stop ps logs shell artisan composer tinker migrate

up:
	docker compose up -d --remove-orphans

down:
	docker compose down

stop:
	docker compose stop

ps:
	docker compose ps

logs:
	docker compose logs -f

shell:
	docker compose exec app bash

tinker:
	docker compose exec app php artisan tinker

migrate:
	docker compose exec app php artisan migrate

artisan:
	docker compose exec app php artisan $(cmd)

composer:
	docker compose exec app composer $(cmd)
