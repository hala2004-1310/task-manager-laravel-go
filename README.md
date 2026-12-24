# Task Manager

## Overview

Task Manager is a full-stack web application that allows users
to create, view, complete, and delete tasks through an interactive
web interface.

The application combines Laravel and Livewire for the user
interface with a RESTful API built using Go and the Gin framework.

## Features

- Create new tasks.
- View all available tasks.
- Mark tasks as completed or incomplete.
- Delete tasks.
- Update the task list dynamically using Livewire.

## Tech Stack

- Laravel 13
- PHP 8.3
- Livewire 4
- Go (Golang)
- Gin Framework
- Blade Templates
- REST API
- Apache HTTP Server
- Docker
- Docker Compose
- GitHub Actions (CI)
- PowerShell

## Prerequisites

Make sure the following tools are installed:

- Git
- Docker Engine or Docker Desktop
- Docker Compose v2
- PowerShell (for the Windows setup instructions and automation script)

Verify the installation:

```powershell
git --version
docker --version
docker compose version
```

PHP, Composer, and Go do not need to be installed locally.
The required application dependencies are installed during the Docker build.

## Installation

### 1. Clone the repository

```powershell
git clone https://github.com/hala2004-1310/task-manager-laravel-go.git
cd task-manager-laravel-go
```

Until the Docker changes are merged into main, switch to the Docker branch:

```powershell
git switch feature/docker-setup
```

### 2. Configure the environment

For a fresh installation, create the environment file:

```powershell
Copy-Item .env.example .env
```

Generate a secure Laravel application key using Docker:

```powershell
$key = docker run --rm php:8.3-cli php -r 'echo base64_encode(random_bytes(32));'
if ($LASTEXITCODE -ne 0 -or !$key) { throw "Key generation failed" }
(Get-Content .env) -replace '^APP_KEY=.*$', "APP_KEY=base64:$key" | Set-Content .env -Encoding ascii
```

Keep the `.env` file private and never commit it to GitHub.
Generate the application key only during the initial setup.

### 3. Validate Docker Compose

```powershell
docker compose config --quiet
```

### 4. Build Docker images

```powershell
docker compose build
```

### 5. Start the application

```powershell
docker compose up -d
```

Alternatively, build and start both services with one command:

```powershell
docker compose up -d --build
```

### 6. Verify running containers

```powershell
docker compose ps
```

The API service should become healthy, and the web service
should be running.

## Access the Application

Open the following URL in your browser:

[http://127.0.0.1:8080](http://127.0.0.1:8080)

## Docker Architecture

```text
Browser
   |
   | http://127.0.0.1:8080
   v
Laravel + Livewire (web)
   |
   | http://api:9000
   v
Go REST API (api)
   |
   v
In-memory Task Storage
```

Docker Compose manages both services on a shared Docker network.

The Laravel container communicates with the Go API using
the service name `api`.

## Ports

| Service | Container Port | Host Port | Access |
|---------|----------------|-----------|--------|
| Laravel Web | 80 | 8080 | Local browser |
| Go REST API | 9000 | Not published | Internal Docker network |

The Go API is accessible internally through `http://api:9000`.

## Environment Variables

The following variables are used by the Laravel container.

| Variable | Value | Purpose |
|----------|-------|---------|
| APP_ENV | local | Application environment |
| APP_DEBUG | false | Disable debug output |
| APP_KEY | Generated locally | Laravel encryption key |
| APP_URL | http://127.0.0.1:8080 | Application URL |
| TASK_API_URL | http://api:9000 | Internal Go API URL |
| SESSION_DRIVER | file | File-based sessions |
| CACHE_STORE | file | File-based cache |
| QUEUE_CONNECTION | sync | Synchronous queue processing |

Docker Compose provides these settings to the web container
and reads `APP_KEY` from the environment.

## Testing the Application

### Manual Testing

1. Open http://127.0.0.1:8080.
2. Verify that the existing tasks are displayed.
3. Enter a task title with at least three characters.
4. Enter an optional description.
5. Click **Add task to the list**.
6. Verify that the new task appears.
7. Mark the task as completed.
8. Verify that the task title is crossed out.
9. Mark it as incomplete again.
10. Delete the test task and verify that it disappears.

These steps test all four API operations.

| Operation | HTTP Method | Expected Result |
|-----------|-------------|-----------------|
| View tasks | GET | Tasks are displayed |
| Create task | POST | A new task appears |
| Update task | PUT | Completion status changes |
| Delete task | DELETE | The task disappears |

## Health Check

The Go API includes a Docker Compose health check that
periodically checks the `/tasks` endpoint.

The Laravel service waits until the API becomes healthy
before starting.

Check the service status using:

```powershell
docker compose ps
```

## Multi-Stage Docker Build

The Go API uses a multi-stage Docker build.

- The builder stage compiles the Go application.
- The runtime stage contains the compiled executable and
  the required runtime dependencies.
- The application runs as a non-root user.

This approach reduces the final image size and excludes
unnecessary build tools from the runtime image.

## PowerShell Automation Script

The project includes a `docker.ps1` script to simplify
Docker Compose operations.

Run the following commands from the project root:

| Command | Description |
|---------|-------------|
| `.\docker.ps1 build` | Build Docker images |
| `.\docker.ps1 up` | Start services |
| `.\docker.ps1 stop` | Stop services |
| `.\docker.ps1 down` | Remove containers and network |
| `.\docker.ps1 status` | Display service status |
| `.\docker.ps1 logs` | Show the latest 100 log lines per service |

If PowerShell blocks local script execution, the following
command allows local scripts for the current session:

```powershell
Set-ExecutionPolicy -Scope Process -ExecutionPolicy RemoteSigned
```

## Continuous Integration

GitHub Actions automatically runs the Docker Build and Test
workflow on pushes to `main` and `feature/docker-setup`,
and on pull requests targeting `main`.

The workflow performs the following steps:

- Checks out the repository.
- Generates a temporary application key.
- Validates the Docker Compose configuration.
- Builds the Laravel and Go Docker images.
- Starts both services.
- Checks running containers.
- Tests the Laravel web application.
- Verifies communication with the Go API.
- Runs Laravel automated tests.
- Displays service logs if a failure occurs.
- Removes the test containers and network.

Workflow file: `.github/workflows/ci.yml`

[View GitHub Actions](https://github.com/hala2004-1310/task-manager-laravel-go/actions)

## Logs and Troubleshooting

Display logs for all services:

```powershell
docker compose logs
```

Display Laravel logs:

```powershell
docker compose logs web
```

Display Go API logs:

```powershell
docker compose logs api
```

## Stop and Cleanup

Stop the running containers:

```powershell
docker compose stop
```

Start the stopped containers again:

```powershell
docker compose start
```

Stop and remove the containers and Docker network:

```powershell
docker compose down
```

Remove the containers, network, and service images:

```powershell
docker compose down --rmi all
```

Task data is stored in memory and resets whenever the
Go API process restarts.



## API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /tasks | Retrieve all tasks |
| POST | /tasks | Create a new task |
| PUT | /tasks/{id} | Update a task |
| DELETE | /tasks/{id} | Delete a task |

## Data Storage

Tasks are currently stored in memory and are reset when
the Go service restarts.

## Attribution

This project is built using the Laravel framework,
Livewire, and the Gin web framework for Go.