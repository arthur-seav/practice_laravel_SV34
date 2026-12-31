# Laravel Docker Development Environment

A reusable Docker Compose setup for local Laravel development. It runs PHP-FPM, Nginx and MySQL in containers, with an optional Node.js service for Vite. Drop it into a new or existing Laravel project and start coding without installing PHP, Composer, MySQL or Node on your machine.

| Service | Image | Purpose | Host port |
|---|---|---|---|
| `app` | Built from `Dockerfile` (`php:8.3-fpm`) | Runs PHP, `artisan` and `composer` | None (Nginx talks to it on 9000) |
| `nginx` | `nginx:alpine` | Web server, serves `public/` | `APP_PORT` (default `8000`) |
| `mysql` | `mysql:8.4` | Database | `127.0.0.1:FORWARD_DB_PORT` (default `3306`) |
| `node` | `node:22-alpine` | Vite dev server and `npm` commands (optional, `vite` profile) | `VITE_PORT` (default `5173`) |

## Files

```
Dockerfile                     PHP-FPM image with Composer and common extensions
docker-compose.yml             Service definitions
docker/nginx/default.conf      Nginx site config
docker/php/php.ini             Development PHP settings
docker/vite.config.example.js  vite.config.js with the server settings Docker needs
.dockerignore                  Files kept out of the build context
```

The PHP image includes `pdo_mysql`, `mbstring`, `zip`, `bcmath`, `intl`, `gd`, `opcache`, `exif`, `pcntl` and `redis`. Add or remove extensions in the `Dockerfile` to fit your project.

---

## 1. Requirements

- Docker Engine with the Compose plugin (`docker compose`), or Docker Desktop on macOS and Windows. See the [official install guide](https://docs.docker.com/engine/install/).
- On Linux, add your user to the `docker` group so you can run Docker without `sudo`, then log out and back in:

```bash
sudo usermod -aG docker $USER
docker compose version
```

---

## 2. Configuration

Every setting has a default, so the stack runs without any configuration. To override one, add it to the `.env` file in the project root. Docker Compose reads the same `.env` file Laravel uses.

| Variable | Default | Used for |
|---|---|---|
| `APP_PORT` | `8000` | Host port for the website |
| `FORWARD_DB_PORT` | `3306` | Host port for MySQL |
| `VITE_PORT` | `5173` | Host port for the Vite dev server |
| `DB_DATABASE` | `laravel` | Database created on first start |
| `DB_USERNAME` | `laravel` | Database user created on first start |
| `DB_PASSWORD` | `secret` | Password for that user |
| `DB_ROOT_PASSWORD` | `root` | MySQL root password |
| `UID` / `GID` | `1000` | User and group the `app` container runs as |

The default passwords are for local development only. Change them before using this setup anywhere else.

---

## 3. Start the containers

Copy these files into the project root (or an empty folder for a new project), then run:

```bash
docker compose up -d --build
docker compose ps
```

The first build takes a few minutes. When `app` and `nginx` are `Up` and `mysql` is `healthy`, the stack is ready.

---

## 4. New Laravel project

`composer create-project` refuses to install into a folder that already has files, so create the project in `/tmp` inside the container and copy it over. `cp -n` keeps the Docker files that are already there.

```bash
docker compose exec app composer create-project laravel/laravel /tmp/laravel
docker compose exec app sh -c 'cp -a -n /tmp/laravel/. /var/www/ && rm -rf /tmp/laravel'
```

Set up the database connection (see section 6), then run the migrations:

```bash
docker compose exec app php artisan migrate
```

Open http://localhost:8000 to see the Laravel welcome page.

---

## 5. Existing Laravel project

```bash
docker compose up -d --build
docker compose exec app composer install
cp .env.example .env          # if you don't have a .env yet
docker compose exec app php artisan key:generate
# update the database settings in .env (see section 6)
docker compose exec app php artisan migrate
```

---

## 6. Database settings in Laravel

Laravel runs inside the `app` container, so the database host is the service name `mysql`, not `127.0.0.1`. Inside a container, `127.0.0.1` points to the container itself.

```dotenv
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret
```

Recent Laravel versions default to `DB_CONNECTION=sqlite` with the other `DB_` lines commented out. Switch it to `mysql` and uncomment them.

`DB_PORT` stays `3306` even if you change `FORWARD_DB_PORT`, because containers talk to each other on MySQL's internal port.

---

## 7. Connect with a database client

Any MySQL client works, for example DBeaver, TablePlus, MySQL Workbench or the `mysql` CLI.

| Field | Value |
|---|---|
| Host | `127.0.0.1` |
| Port | `FORWARD_DB_PORT` (default `3306`) |
| Database | `DB_DATABASE` |
| Username | `DB_USERNAME` (or `root`) |
| Password | `DB_PASSWORD` (or `DB_ROOT_PASSWORD`) |

MySQL is bound to `127.0.0.1`, so only your own machine can reach it.

If your client reports `Public Key Retrieval is not allowed`, set the driver property `allowPublicKeyRetrieval` to `true`. MySQL 8.4 uses `caching_sha2_password`, and some clients need the server's public key on the first connection.

You can also open a MySQL shell without any client installed:

```bash
docker compose exec mysql mysql -u laravel -p laravel
```

---

## 8. Frontend: Node.js and Vite

The `node` service belongs to the `vite` profile, so a plain `docker compose up -d` doesn't start it. You only need it when working on the frontend, and it would fail anyway before a Laravel project with a `package.json` exists.

### 8.1 Update vite.config.js (once per project)

Vite has to listen on all interfaces inside the container, and the browser on your host has to reach it through `localhost`. Add this `server` block to your `vite.config.js` (a full example is in `docker/vite.config.example.js`):

```js
server: {
    host: '0.0.0.0',
    port: Number(process.env.VITE_PORT) || 5173,
    strictPort: true,
    origin: `http://localhost:${process.env.VITE_PORT || 5173}`,
    hmr: {
        host: 'localhost',
    },
    watch: {
        ignored: ['**/storage/framework/views/**'],
    },
},
```

### 8.2 Run the dev server

```bash
docker compose --profile vite up -d
docker compose logs -f node        # wait for "VITE ... ready"
```

The first start runs `npm install`, which takes a few minutes. Afterwards, CSS and JS load from `http://localhost:5173` with hot reload, and `public/hot` contains that URL.

### 8.3 Stop the dev server

```bash
docker compose --profile vite stop node
```

Stopping Vite removes `public/hot`, and Laravel switches back to the built files in `public/build`. If the container was killed and `public/hot` is left behind, pages will try to load assets from a Vite server that no longer exists. Delete it with `rm public/hot`.

### 8.4 One-off commands

```bash
docker compose run --rm node npm run build
docker compose run --rm node npm install <package>
```

### 8.5 Change the Vite port

Set `VITE_PORT=5174` (or another free port) in `.env`, then recreate the container:

```bash
docker compose --profile vite up -d --force-recreate node
```

---

## 9. Common commands

```bash
# artisan
docker compose exec app php artisan migrate
docker compose exec app php artisan make:model Post -m
docker compose exec app php artisan tinker

# composer
docker compose exec app composer require <package>

# shell inside the app container
docker compose exec app bash

# logs (Ctrl+C to exit)
docker compose logs -f
docker compose logs -f app

# rebuild after changing the Dockerfile
docker compose up -d --build

# stop and remove the containers (database data is kept)
docker compose --profile vite down

# stop and delete the database too (all data is lost)
docker compose --profile vite down -v
```

Include `--profile vite` when stopping the stack. Without it, `docker compose down` skips the `node` service, which keeps running and blocks removal of the network.

---

## 10. Troubleshooting

### Port already in use

Find what is using the port, for example `sudo ss -ltnp | grep 3306` on Linux. Then pick another port in `.env` (`APP_PORT`, `FORWARD_DB_PORT` or `VITE_PORT`) and run `docker compose up -d` again. When running several projects at once, give each one its own ports and change the `name:` at the top of `docker-compose.yml` so their containers and volumes don't collide.

### Permission denied on storage/ or bootstrap/cache

The `app` container runs as a user whose UID and GID default to `1000`, which matches the first user on most Linux systems. If `id -u` or `id -g` returns something else, set `UID` and `GID` in `.env` and rebuild:

```bash
docker compose build --no-cache app
docker compose up -d
```

If writes still fail, run `chmod -R ug+rwX storage bootstrap/cache`.

### SELinux (Fedora, RHEL and similar)

The bind mounts use the `:z` label so containers can read and write the project folder under SELinux. If you still get `Permission denied`, check `sudo ausearch -m avc -ts recent` and make sure the `:z` suffixes are still in `docker-compose.yml`. Don't disable SELinux. On systems without SELinux, `:z` is ignored.

### MySQL credentials changed but the connection fails

`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` and `DB_ROOT_PASSWORD` only take effect the first time the MySQL volume is created. In development, the simplest fix is `docker compose down -v` followed by `docker compose up -d`, which wipes the database.

### Podman

`podman compose` mostly works, but rootless Podman maps container UIDs to a different range on the host. Files the container writes may then not belong to your user, so the UID/GID alignment above doesn't help. You can try `userns_mode: "keep-id"`, but Docker Engine is the more predictable choice for this setup.

---

## 11. Development vs. production

During development the project folder is bind-mounted into the container (`./:/var/www`), so edits on your machine show up immediately and Git keeps working as usual. Copying the code into the image with `COPY` is for production builds, where you want a fixed, self-contained image. This setup is for local development only. It enables `display_errors` and uses default passwords, so don't deploy it as is.
