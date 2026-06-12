
# DDD Restaurant Menu — Symfony Microservice

This repository contains a Domain-Driven Design (DDD) implementation of a restaurant menu and ordering microservice built with Symfony (PHP). It demonstrates a clear separation between Domain, Application, Infrastructure, and UI layers and includes containerization and deployment manifests so the project can be run locally or in Kubernetes.

## Elevator summary

A maintainable, production-oriented Symfony microservice that models menu items, orders and payments as rich domain concepts. The codebase uses DDD principles and CQRS-style organization to separate command handling and read models. It includes Doctrine migrations, unit tests, Docker Compose for local development, and Kubernetes manifests for cluster deployment.

## Key features

- Domain-driven design with explicit Domain, Application, Infrastructure and UI layers
- CQRS-style read models and separate command/query folders
- Doctrine ORM and migration scripts for database schema management
- PHPUnit tests (unit-level) and configuration for quality checks
- Dockerized PHP and Nginx images with a Compose file for local development
- Kubernetes manifests (in `k8s/`) for production-like deployments (Services, Deployments, PVCs, Secrets)
- MySQL and Redis integration via manifests and configuration

## Technologies

- Language: PHP (Symfony framework)
- ORM: Doctrine
- Containers: Docker, Docker Compose
- Orchestration: Kubernetes (manifests included)
- Database: MySQL
- Cache / broker: Redis
- Testing: PHPUnit

## Project structure (high level)

- `symfony/` — application code and configuration
	- `src/Domain/` — domain entities, value objects and domain services
	- `src/Application/` — application services, commands and queries
	- `src/Infrastructure/` — repositories, providers, read-model implementations
	- `src/UI/` — REST controllers and presentation logic
	- `migrations/` — Doctrine migration classes
- `php/`, `nginx/` — Dockerfiles for building containers
- `compose.yml` — Docker Compose setup for local development (MySQL + Redis + PHP + Nginx)
- `k8s/` — Kubernetes manifests (deployments, services, configmaps, PVCs, secrets)

## How to run (development)

1. Ensure Docker and Docker Compose are installed.
2. From the repository root, start services with Docker Compose:

```bash
docker compose up --build
```

3. The PHP application will be available through the Nginx container exposed by the Compose file (see `compose.yml`).

Note: The exact ports and environment variables are defined in `compose.yml` and the Dockerfiles in `php/` and `nginx/`.

## How to run (Kubernetes)

1. Prepare a Kubernetes cluster (minikube, kind, or cloud provider).
2. Apply the manifests in the `k8s/` directory in the following order to ensure required resources are created:

```bash
kubectl apply -f k8s/namespace.yaml
kubectl apply -f k8s/mysql-secret.recipe.yaml
kubectl apply -f k8s/mysql-pvc.yaml
kubectl apply -f k8s/mysql-statefulset.yaml
kubectl apply -f k8s/mysql-service.yaml
kubectl apply -f k8s/redis.yaml
kubectl apply -f k8s/redis-service.yaml
kubectl apply -f k8s/configmap.yaml
kubectl apply -f k8s/deployment.yaml
kubectl apply -f k8s/service.yaml
kubectl apply -f k8s/ingress.yaml
```

Adjust secrets and configuration to match your environment before applying manifests.

## Database migrations

Database schema changes are managed with Doctrine migrations located in `symfony/migrations/`. To run migrations (inside the PHP container or local Symfony environment), run:

```bash
php bin/console doctrine:migrations:migrate
```

Ensure database connection parameters are configured (environment variables or `.env` files) before running migrations.

## Tests

Run unit tests with PHPUnit. From the project root or inside the PHP container:

```bash
./vendor/bin/phpunit
```

## Try it / Test the application

You can test the running application at the following placeholder link (replace with the actual URL when available):

[Link to the public application](https://cykfood.com/menu/343605164013256704)

Alternatively, run the application locally using Docker Compose (see the "How to run (development)" section) and open the app in your browser using the host and port configured in `compose.yml`.

## Frontend note

The frontend for this project was created entirely using generative artificial intelligence (AI). UI code and assets were generated with AI-assisted tools and then integrated into the repository.


## For reviewers / how to evaluate the project

- Look for clear separation between Domain, Application, Infrastructure and UI layers.
- Check domain models for expressive value objects and invariants (e.g., `Order`, `Payment`, `Buyer`).
- Review migration classes to understand schema evolution and domain persistence decisions.
- Inspect `src/Application` for command and query handlers that demonstrate application logic and orchestration.
- Review `k8s/` manifests and Dockerfiles to confirm containerization and deployment practices.

## Paste-ready resume bullets

- DDD-based Symfony restaurant ordering microservice with Doctrine migrations, CQRS-style read models, PHPUnit tests, Docker Compose, and Kubernetes manifests.
- Implemented domain modeling for orders, payments and menu items with layered architecture (Domain/Application/Infrastructure/UI) and containerized deployments.

## Assumptions

- The project targets a modern PHP/Symfony stack (PHP 7.4+ / PHP 8.x and Symfony 4.4+ or 5+ layout inferred from configuration). Update versions in composer.json or Dockerfiles if needed.



