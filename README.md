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

## Project Architecture

The application consists of two main services:

- Laravel and Livewire handle the user interface.
- Go and Gin handle task management through a REST API.

The two services communicate using HTTP requests.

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