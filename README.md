# Gamescole - Gamified Educational Platform

Welcome to Gamescole! This project is a Symfony-based platform designed to transform educational exercises into interactive mini-games for both children and adults.

## 🚀 Quick Start with Docker

This project is fully containerized with Docker. The only prerequisite is to have `Docker` and `docker-compose` installed on your system.

### 1. Build and Run the Application

To get the application running, navigate to the project root and run:

```bash
docker-compose up -d --build
```

This command will build the PHP image, download the Nginx and PostgreSQL images, and start all the services in the background.

The application will be available at [http://localhost](http://localhost).

### 2. Initial Setup

The first time you launch the application, you need to set up the database and load the sample data. Run the following commands:

**a) Apply Database Migrations:**
This creates the database schema based on the application's entities.

```bash
docker-compose exec php php bin/console doctrine:migrations:migrate
```

**b) Load Data Fixtures:**
This populates the database with sample users, activities, and badges to get you started.

```bash
docker-compose exec php php bin/console doctrine:fixtures:load
```

You can now log in with the default user:
- **Email:** `test.user@gamescole.com`
- **Password:** `password`

### 3. Running Commands

To run any Symfony `bin/console` command, prefix it with `docker-compose exec php`. For example, to clear the cache:

```bash
docker-compose exec php php bin/console cache:clear
```

### 4. Generating AI Questions

The application includes a command to generate new questions using a (mocked) AI service. To generate 5 new questions for the activity with ID 1, run:

```bash
docker-compose exec php php bin/console app:generate-questions 1 5
```

## Production Deployment Note

The current Docker setup is optimized for **development**. It uses volumes to mount the source code, allowing for hot-reloading of changes.

For a **production** environment, you should:
1.  Modify `docker-compose.yml` to not use host-mounted volumes for code.
2.  Create a production-ready Dockerfile that copies the code into the image and runs `composer install --no-dev --optimize-autoloader`.
3.  Set `APP_ENV=prod` in `docker-compose.yml`.
4.  Manage your `APP_SECRET` and `DATABASE_URL` securely, for example using Docker secrets or a `.env.prod.local` file.
