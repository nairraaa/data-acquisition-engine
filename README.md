# Data Acquisition Engine

This project was developed as a submission for a Backend Developer Technical Challenge.

The application is built using Laravel and provides several REST APIs to extract website metadata, retrieve domain information, search company locations, and combine all collected information into a single endpoint.

---

## Features

This project consists of four main features:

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

Run the application

```bash
php artisan serve
```

The application will be available at:

```
http://127.0.0.1:8000
```

---

## API Endpoints

### 1. Website Metadata

**Endpoint**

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

### 2. Domain Intelligence

**Endpoint**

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

### 3. Company Location

**Endpoint**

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

### 4. Company Information Integration

**Endpoint**

```
GET /api/company-information
```

Example

```
/api/company-information?url=https://paper.id&domain=paper.id&company=PT%20Telkom%20Indonesia
```

This endpoint combines the outputs from the Website, Domain, and Location services into a single JSON response.

---

## Project Structure

```
app
├── Http
│   └── Controllers
│       ├── WebsiteController.php
│       ├── DomainController.php
│       ├── LocationController.php
│       └── CompanyInformationController.php
│
├── Services
│   ├── WebsiteService.php
│   ├── DomainService.php
│   └── LocationService.php
│
routes
└── api.php
```

---

## Architecture Overview

This project follows a simple **Service Layer Architecture**.

```
Client
   │
   ▼
Controller
   │
   ▼
Service
   │
   ▼
External API / Website
```

Each controller only handles incoming requests, while the business logic is placed inside its corresponding service class. This makes the code easier to maintain and extend.

---

## External APIs Used

### Website Metadata

The application fetches HTML from the provided URL and extracts metadata using **DOMDocument**.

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

## Output Screenshots

### Challenge 1 - Website Metadata

![Website Metadata](docs/challenge-1-website.png)

### Challenge 2 - Domain Intelligence

![Domain Intelligence](docs/challenge-2-domain.png)

### Challenge 3 - Company Location

![Company Location](docs/challenge-3-location.png)

### Challenge 4 - Company Information Integration

![Company Information](docs/challenge-4-company-information.png)

---

## Assumptions

- The provided website URL is publicly accessible.
- The domain exists and supports RDAP lookup.
- Company names can be searched using OpenStreetMap Nominatim.
- The integrated endpoint assumes each service returns a successful response.

---

## Challenges

During development, several challenges were encountered:

- Parsing metadata from websites with different HTML structures.
- Retrieving domain information using the RDAP service.
- Selecting the most relevant company location from OpenStreetMap Nominatim.
- Integrating the outputs of multiple services into a single endpoint while keeping the code modular and maintainable.

---

## Notes

This project was developed as part of a Backend Developer technical challenge.

AI was used as a productivity tool during development. However, the implementation, application flow, architecture, and source code have been reviewed and understood to ensure they can be explained during the technical review session.