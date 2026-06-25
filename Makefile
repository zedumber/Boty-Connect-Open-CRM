SHELL := /bin/bash

.PHONY: setup up down logs test build

setup:
	test -f .env || cp .env.example .env
	test -f backend/.env || cp backend/.env.example backend/.env
	test -f frontend/.env || cp frontend/.env.example frontend/.env
	docker compose build
	grep -q '^APP_KEY=base64:' backend/.env || docker compose run --rm backend php artisan key:generate
	docker compose up -d

up:
	docker compose up -d

down:
	docker compose down

logs:
	docker compose logs -f

test:
	docker compose run --rm backend php artisan test

build:
	docker compose build
