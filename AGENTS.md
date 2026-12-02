# AGENTS.md

Instructions for AI agents working on this project.

## Fundamental rule: never run PHP/Composer on the host machine

Everything goes through the `builder` container, via Castor:

```bash
castor builder -- bin/console cache:clear    # one-off command
castor builder -- bin/console app:post-gif   # one-off command
```

Host prerequisites only: Docker, Bash, Castor.

## Essential commands

```bash
castor start                                 # build + install + up
castor stop                                  # stop the stack
castor logs [--service=service]              # logs (frontend, router, ...)
castor app:install                           # composer install + qa:install
```

Docker:

```bash
castor docker:build [--service=service]
castor docker:up [--service=service]
```

## Castor contexts

The context changes how tasks are executed (`APP_ENV`, compose files, etc.):

```bash
castor --context=test ...                    # APP_ENV=test
castor --context=ci ...                      # like test, tuned for CI
castor --context=prod ...                    # production images on a dedicated local stack (docker-compose.prod.yml)
```

Without option, the `default` context applies. PHPUnit forces `APP_ENV=test` by itself
(`phpunit.dist.xml`).

## Stack

- Symfony at the root of the repository (docroot = `public`), no database
- nginx + php-fpm (service `frontend`), Traefik router, HTTPS on `<root_domain>` (see `castor.php`)
- No Node.js: the application has no frontend build
- Production ships as two images (`php` and `nginx`), built from the "Production stages" of
  `infrastructure/docker/services/php/Dockerfile` and pushed by `.github/workflows/build-push.yml`.
  php-fpm and nginx configuration (`services/php/php/`, `services/php/nginx/`) is shared with
  the dev `frontend` container

## QA — before considering a task done

Tools run inside the builder.

```bash
castor qa                                    # everything: cs + phpstan + twig-cs + phpunit
castor qa:cs [--dry-run]                     # PHP-CS-Fixer (.php-cs-fixer.php)
castor qa:phpstan [-b] [--fix]               # PHPStan level 9 (phpstan.neon)
castor qa:twig-cs                            # Twig-CS-Fixer
castor qa:phpunit                            # PHPUnit
```

After any PHP/Twig code change: `castor qa:cs --dry-run`,
`castor qa:phpstan`, then `castor qa:phpunit`.

## Conventions

1. **Never invoke `docker compose` by hand**: use the `docker_compose()` /
   `docker_compose_run()` functions from `.castor/docker.php` to write new tasks.
2. **Never hardcode ports or project names**: git worktree support automatically
   isolates project/volumes/ports. Use `variable('project_name')` etc.
3. New recurring task? Make it a Castor task (`castor.php` or `.castor/*.php`),
   not a shell script.
4. QA tool dependencies live in `tools/<tool>/composer.json`
   (not in the root `composer.json`).
