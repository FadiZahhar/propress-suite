.PHONY: validate lint test package docker-up docker-down bootstrap

validate:
	python3 scripts/validate.py

lint:
	find themes plugins tests -type f -name '*.php' -print0 | xargs -0 -n1 php -l

test:
	bash scripts/test.sh

package:
	bash scripts/package.sh

docker-up:
	docker compose up -d --build

docker-down:
	docker compose down

bootstrap:
	bash scripts/bootstrap.sh
