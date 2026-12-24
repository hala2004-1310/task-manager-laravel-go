# Development Notes

## 1. Docker Challenges

### Docker Hub Connection Issue

One of the biggest challenges I faced was building the
Laravel Docker image. During the build process, Docker
failed to download some image layers from Docker Hub.

The following error appeared:

`lookup registry-1.docker.io: no such host`

After reading the error message, I identified that the
problem was related to network connectivity and DNS resolution.

I retried the Docker build after the connection recovered,
and the image was built successfully.

This experience taught me the importance of reading error
messages carefully before modifying the Dockerfile.

### Communication Between Containers

Another challenge was configuring Laravel to communicate
with the Go REST API inside Docker.

Initially, the application used localhost:9000 to access
the API. However, localhost inside a container refers to
the container itself.

I solved this by using the Docker Compose service name
and configuring the API URL through an environment variable.

`TASK_API_URL=http://api:9000`

I also configured a health check to ensure that the API
was ready before starting the Laravel service.

## 2. Git and GitHub Lessons

The most important lesson I learned was how to organize
development using feature branches and meaningful commits.

I created a separate branch called `feature/docker-setup`
to implement Docker-related changes without directly
modifying the main branch.

I divided the work into smaller commits, including:

- Adding the .dockerignore file.
- Containerizing the Go REST API.
- Containerizing the Laravel application.
- Configuring Docker Compose.
- Adding a PowerShell automation script.
- Implementing GitHub Actions.
- Updating the project documentation.

I also learned how to use git diff to inspect changes
and git restore to discard unintended modifications.

These practices made the development process easier
to track, review, and maintain.

## 3. Additional Learning

While working on this assignment, I learned how to:

- Build Docker images using multi-stage builds.
- Manage multiple containers using Docker Compose.
- Configure container health checks.
- Automate Docker commands using PowerShell.
- Run automated builds and tests using GitHub Actions.
- Keep sensitive environment variables out of GitHub.