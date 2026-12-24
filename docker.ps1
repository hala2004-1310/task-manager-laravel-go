param (
    [Parameter(Mandatory = $true)]
    [ValidateSet("build", "up", "stop", "down", "status", "logs")]
    [string]$Command
)

# Run Docker Compose from the project directory
Push-Location $PSScriptRoot

try {
    switch ($Command) {
        "build" {
            Write-Host "Building Docker images..." -ForegroundColor Cyan
            docker compose build
        }

        "up" {
            Write-Host "Starting services..." -ForegroundColor Green
            docker compose up -d
        }

        "stop" {
            Write-Host "Stopping services..." -ForegroundColor Yellow
            docker compose stop
        }

        "down" {
            Write-Host "Removing containers and network..." -ForegroundColor Yellow
            docker compose down
        }

        "status" {
            Write-Host "Checking services status..." -ForegroundColor Cyan
            docker compose ps
        }

        "logs" {
            Write-Host "Displaying service logs..." -ForegroundColor Cyan
            docker compose logs --tail=100
        }
    }

    exit $LASTEXITCODE
}
finally {
    Pop-Location
}
