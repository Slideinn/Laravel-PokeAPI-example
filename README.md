# Pokemon API Service

A professional, highly scalable RESTful API service for managing Pokemon data with integration to PokeAPI, featuring banned Pokemon registry, authorization, custom Pokemon management, and advanced caching strategies.

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Getting Started](#getting-started)
  - [Prerequisites](#prerequisites)
  - [Installation](#installation)
  - [Configuration](#configuration)
- [API Documentation](#api-documentation)
  - [Authentication](#authentication)
  - [Endpoints](#endpoints)
    - [Banned Pokemon](#banned-pokemon)
    - [Pokemon Info](#pokemon-info)
    - [Custom Pokemon](#custom-pokemon)
- [Architecture](#architecture)
- [Usage](#usage)
- [Testing](#testing)

## Overview

This Laravel-based API service provides a comprehensive solution for managing Pokemon data with the following capabilities:

- **Banned Pokemon Registry**: Manage a list of banned Pokemon that should not be returned in API responses
- **Pokemon Information Retrieval**: Fetch Pokemon data from PokeAPI with intelligent caching
- **Custom Pokemon Management**: Create and manage custom Pokemon that don't exist in PokeAPI
- **Advanced Caching**: Multi-layer caching strategy using Redis for optimal performance
- **Professional Architecture**: Built with design patterns (Repository, DTO, Strategy) for scalability and maintainability

## Features

- RESTful API design following best practices
- Professional PokeAPI wrapper with retry logic and circuit breaker pattern
- Redis-based caching with automatic TTL management
- Request validation and error handling
- Rate limiting support
- Comprehensive API documentation

## Getting Started

### Prerequisites

- Docker and Docker Compose installed
- Git (for cloning the repository)

### Installation

1. **Clone the repository:**
```bash
git clone git@github.com:Slideinn/Laravel-PokeAPI-example.git
cd laravel-pokeapi-example
```

2. **Copy environment file:**
```bash
cp .env.example .env
```

3. **Configure environment variables:**
Edit the `.env` file and set:
- `SUPER_SECRET_KEY`: Secret key for API authentication
- `POKEAPI_BASE_URL`: PokeAPI base URL (default: https://pokeapi.co/api/v2)
- Database credentials (if different from defaults)
- Redis configuration (if different from defaults)

4. **Start Docker services:**
```bash
docker compose -f compose.dev.yaml up -d
```

5. **Install dependencies:**
```bash
docker compose -f compose.dev.yaml exec workspace bash
composer install
npm install
npm run build
```

6. **Run migrations:**
```bash
docker compose -f compose.dev.yaml exec workspace php artisan migrate
```

7. **Generate application key:**
```bash
docker compose -f compose.dev.yaml exec workspace php artisan key:generate
```

### Configuration

Key environment variables in `.env`:

```env
SUPER_SECRET_KEY=your-secret-key-here-change-in-production
POKEAPI_BASE_URL=https://pokeapi.co/api/v2
DB_CONNECTION=mysql
DB_HOST=mysql
DB_DATABASE=app
DB_USERNAME=laravel
DB_PASSWORD=secret
REDIS_HOST=redis
REDIS_PORT=6379
```

## API Documentation

### Authentication

Protected endpoints (`/banned` and `/custom`) require authentication via the `X-SUPER-SECRET-KEY` header:

```bash
curl -H "X-SUPER-SECRET-KEY: your-secret-key" http://localhost/api/banned
```

**Error Response (401 Unauthorized):**
```json
{
  "message": "Invalid authentication credentials.",
  "error": "The provided secret key is invalid."
}
```

### Endpoints

#### Banned Pokemon

##### List All Banned Pokemon

**GET** `/api/banned`

**Headers:**
- `X-SUPER-SECRET-KEY`: Required

**Query Parameters:**
- `per_page` (optional): Number of items per page (default: 15)

**Response (200 OK):**
```json
{
  "data": [
    {
      "id": 1,
      "name": "pikachu",
      "created_at": "2025-11-24T22:00:00+00:00"
    }
  ],
  "current_page": 1,
  "per_page": 15,
  "total": 1
}
```

**Example:**
```bash
curl -H "X-SUPER-SECRET-KEY: your-secret-key" \
  http://localhost/api/banned?per_page=20
```

##### Add Pokemon to Banned List

**POST** `/api/banned`

**Headers:**
- `X-SUPER-SECRET-KEY`: Required
- `Content-Type: application/json`

**Request Body:**
```json
{
  "name": "pikachu"
}
```

**Response (201 Created):**
```json
{
  "message": "Pokemon has been added to the banned list.",
  "data": {
    "id": 1,
    "name": "pikachu",
    "created_at": "2025-11-24T22:00:00+00:00"
  }
}
```

**Example:**
```bash
curl -X POST \
  -H "X-SUPER-SECRET-KEY: your-secret-key" \
  -H "Content-Type: application/json" \
  -d '{"name":"pikachu"}' \
  http://localhost/api/banned
```

**Error Response (422 Validation Error):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["Pokemon name can only contain letters, numbers, hyphens, and underscores."]
  }
}
```

##### Remove Pokemon from Banned List

**DELETE** `/api/banned/{name}`

**Headers:**
- `X-SUPER-SECRET-KEY`: Required

**Response (200 OK):**
```json
{
  "message": "Pokemon has been removed from the banned list."
}
```

**Error Response (404 Not Found):**
```json
{
  "message": "Pokemon not found in banned list."
}
```

**Example:**
```bash
curl -X DELETE \
  -H "X-SUPER-SECRET-KEY: your-secret-key" \
  http://localhost/api/banned/pikachu
```

#### Pokemon Info

##### Get Pokemon Information

**POST** `/api/info`

**Headers:**
- `Content-Type: application/json`

**Request Body:**
```json
{
  "names": ["pikachu", "charizard", "blastoise"]
}
```

**Response (200 OK):**
```json
{
  "pokemons": [
    {
      "id": 25,
      "name": "pikachu",
      "base_experience": 112,
      "height": 4,
      "weight": 60,
      "abilities": [
        {
          "name": "static",
          "is_hidden": false,
          "slot": 1
        }
      ],
      "types": [
        {
          "name": "electric",
          "slot": 1
        }
      ],
      "stats": [...],
      "sprites": {...},
      "moves": [...],
      "is_custom": false
    }
  ],
  "not_found": ["invalid-pokemon"],
  "meta": {
    "total_requested": 3,
    "total_found": 2
  }
}
```

**Example:**
```bash
curl -X POST \
  -H "Content-Type: application/json" \
  -d '{"names":["pikachu","charizard"]}' \
  http://localhost/api/info
```

**Validation Rules:**
- `names`: Required, array, max 100 items
- `names.*`: Required, string, max 255 characters, alphanumeric with hyphens and underscores

**Error Response (422 Validation Error):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "names": ["Maximum 100 Pokemon names allowed per request."]
  }
}
```

#### Custom Pokemon

##### List All Custom Pokemon

**GET** `/api/custom`

**Headers:**
- `X-SUPER-SECRET-KEY`: Required

**Query Parameters:**
- `per_page` (optional): Number of items per page (default: 15)

**Response (200 OK):**
```json
{
  "data": [
    {
      "id": 1,
      "name": "custom-pokemon",
      "data": {
        "type": "fire",
        "abilities": ["flame-thrower"]
      },
      "created_at": "2025-11-24T22:00:00+00:00",
      "updated_at": "2025-11-24T22:00:00+00:00"
    }
  ],
  "current_page": 1,
  "per_page": 15,
  "total": 1
}
```

**Example:**
```bash
curl -H "X-SUPER-SECRET-KEY: your-secret-key" \
  http://localhost/api/custom
```

##### Create Custom Pokemon

**POST** `/api/custom`

**Headers:**
- `X-SUPER-SECRET-KEY`: Required
- `Content-Type: application/json`

**Request Body:**
```json
{
  "name": "custom-pokemon",
  "data": {
    "type": "fire",
    "abilities": ["flame-thrower"],
    "stats": {
      "hp": 100,
      "attack": 80
    }
  }
}
```

**Response (201 Created):**
```json
{
  "message": "Custom Pokemon created successfully.",
  "data": {
    "id": 1,
    "name": "custom-pokemon",
    "data": {
      "type": "fire",
      "abilities": ["flame-thrower"],
      "stats": {
        "hp": 100,
        "attack": 80
      }
    },
    "created_at": "2025-11-24T22:00:00+00:00",
    "updated_at": "2025-11-24T22:00:00+00:00"
  }
}
```

**Example:**
```bash
curl -X POST \
  -H "X-SUPER-SECRET-KEY: your-secret-key" \
  -H "Content-Type: application/json" \
  -d '{"name":"custom-pokemon","data":{"type":"fire"}}' \
  http://localhost/api/custom
```

**Validation Rules:**
- `name`: Required, string, unique (cannot exist in custom Pokemon or PokeAPI)
- `data`: Required, array

##### Get Custom Pokemon by ID

**GET** `/api/custom/{id}`

**Headers:**
- `X-SUPER-SECRET-KEY`: Required

**Response (200 OK):**
```json
{
  "id": 1,
  "name": "custom-pokemon",
  "data": {...},
  "created_at": "2025-11-24T22:00:00+00:00",
  "updated_at": "2025-11-24T22:00:00+00:00"
}
```

**Error Response (404 Not Found):**
```json
{
  "message": "Custom Pokemon not found."
}
```

##### Update Custom Pokemon

**PUT** `/api/custom/{id}`

**Headers:**
- `X-SUPER-SECRET-KEY`: Required
- `Content-Type: application/json`

**Request Body:**
```json
{
  "name": "updated-name",
  "data": {
    "type": "water"
  }
}
```

**Response (200 OK):**
```json
{
  "message": "Custom Pokemon updated successfully.",
  "data": {
    "id": 1,
    "name": "updated-name",
    "data": {...},
    "updated_at": "2025-11-24T22:30:00+00:00"
  }
}
```

##### Delete Custom Pokemon

**DELETE** `/api/custom/{id}`

**Headers:**
- `X-SUPER-SECRET-KEY`: Required

**Response (200 OK):**
```json
{
  "message": "Custom Pokemon deleted successfully."
}
```

## Architecture

### Design Patterns

- **Repository Pattern**: Abstract data access layer for testability
- **DTO Pattern**: Type-safe data transfer objects
- **Service Layer**: Business logic separation
- **Strategy Pattern**: Data retrieval strategy (Cache -> API -> Save)
- **Adapter Pattern**: PokeAPI wrapper with interface abstraction

### Key Components

- **PokeAPI Wrapper**: Professional wrapper with retry logic, circuit breaker, and error handling
- **Cache Repository**: Redis-based caching with TTL management
- **Data Retrieval Strategy**: Intelligent cache-first data retrieval
- **Validation Service**: Checks Pokemon existence in both custom and PokeAPI sources

## Usage

### Cache Management

**Clear all Pokemon cache:**
```bash
docker compose -f compose.dev.yaml exec workspace php artisan pokemon:cache:clear
```

**Clear cache for specific Pokemon:**
```bash
docker compose -f compose.dev.yaml exec workspace php artisan pokemon:cache:clear pikachu
```

**Warm cache for popular Pokemon:**
```bash
docker compose -f compose.dev.yaml exec workspace php artisan pokemon:cache:warm
```

**Warm cache for specific Pokemon:**
```bash
docker compose -f compose.dev.yaml exec workspace php artisan pokemon:cache:warm --pokemon=pikachu --pokemon=charizard
```

### Scheduled Tasks

Cache is automatically cleared daily at 12:00 UTC+1 (11:00 UTC) via Laravel's task scheduler.

## Testing

Run tests:
```bash
docker compose -f compose.dev.yaml exec workspace php artisan test
```

## Technical Details

- **Framework**: Laravel 12
- **PHP Version**: 8.2+
- **Database**: MySQL 8.0
- **Cache**: Redis
- **HTTP Client**: Laravel HTTP Client with connection pooling

## License

MIT License
