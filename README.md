# Data Acquisition Engine

This project was created as a submission for the Backend Developer Technical Challenge.
Backend API built with Laravel to extract website metadata, domain information, and company location by integrating multiple external services.

---

## Features

This project consists of four main endpoints:

- Website Metadata Extractor
- Domain Intelligence (RDAP)
- Company Location Finder (OpenStreetMap Nominatim)
- Company Information Integration

---

## Tech Stack

- PHP 8.x
- Laravel 12
- Laravel HTTP Client
- DOMDocument
- RDAP API
- OpenStreetMap Nominatim API

---

## Installation

Clone the repository

```bash
git clone https://github.com/nairraaa/data-acquisition-engine.git
```

Move into the project directory

```bash
cd data-acquisition-engine
```

Install dependencies

```bash
composer install
```

Copy environment file

```bash
cp .env.example .env
```

Generate application key

```bash
php artisan key:generate
```

Run the server

```bash
php artisan serve
```

The application will run at:

```
http://127.0.0.1:8000
```

---

## API Endpoints

### Website Metadata

```
POST /api/extract/website
```

Request

```json
{
    "url": "https://paper.id"
}
```

---

### Domain Intelligence

```
POST /api/extract/domain
```

Request

```json
{
    "domain": "paper.id"
}
```

---

### Company Location

```
POST /api/extract/location
```

Request

```json
{
    "company": "PT Telkom Indonesia"
}
```

---

### Company Information

```
GET /api/company-information
```

Example

```
/api/company-information?url=https://paper.id&domain=paper.id&company=PT%20Telkom%20Indonesia
```

---

## Project Structure

```
app
 ├── Http
 │    └── Controllers
 ├── Services
 │    ├── WebsiteService.php
 │    ├── DomainService.php
 │    └── LocationService.php

routes
 └── api.php
```

---

## APIs Used

### Website Metadata

The application fetches HTML from the provided URL and extracts metadata using DOMDocument.

### Domain Intelligence

Uses RDAP API.

```
https://rdap.org/domain/{domain}
```

### Company Location

Uses OpenStreetMap Nominatim API.

```
https://nominatim.openstreetmap.org/search
```

---

## Sample Response

The integrated endpoint returns:

```json
{
    "website": {},
    "domain": {},
    "location": {}
}
```

---

## Notes

This project was developed as part of a Backend Developer technical challenge.

The application follows a simple Service Layer architecture where each service is responsible for handling a single responsibility, making the code easier to maintain and extend.
