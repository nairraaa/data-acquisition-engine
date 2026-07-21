# Data Acquisition Engine

This project was developed as a submission for a Backend Developer Technical Challenge.

The application is built using Laravel and provides several REST APIs to extract website metadata, retrieve domain information, search company locations, and combine all collected information into a single endpoint.

---

## Project Overview

Data Acquisition Engine is a backend application designed to collect and integrate information from multiple external sources.

The system processes input data through several independent services:
- Website metadata extraction
- Domain intelligence lookup
- Company location search
- Combined company information retrieval

The application uses a service-based architecture to separate business logic from HTTP request handling, making the system easier to maintain and extend.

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