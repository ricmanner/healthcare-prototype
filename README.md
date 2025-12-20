# Mölndals Vårdcentral - Healthcare System

A Swedish healthcare management system developed as a university course project. Features patient booking, prescription management, and practitioner views with role-based access control.

## Features

**Patients:** Register, book appointments, view prescriptions, manage bookings

**Healthcare Staff:** View patient records, manage schedules, access health declarations

## Quick Start

**Prerequisites:** PHP 7.4 or higher

```bash
git clone https://github.com/ricmanner/healthcare-prototype.git
cd healthcare-prototype
php -S localhost:8000
```

Open `http://localhost:8000` in your browser

## Demo Accounts

**Patients:**
- `199001011234` - Anna Andersson
- `198506155678` - Erik Eriksson
- `199508209101` - Maria Svensson

**Healthcare Staff:**
- `197503121111` - Dr. Lars Larsson (Doctor)
- `198205252222` - Sofia Nilsson (Nurse)
- `198809103333` - Johan Johansson (Counselor)

## Technical Stack

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Data:** JSON file storage (converted from original MySQL)
- **Features:** Session-based authentication, role-based access control, Swedish localization

## About

Group project for university course demonstrating full-stack web development with PHP and healthcare system workflows. Originally built with MySQL database and REST API integration to an ERP system. Converted to JSON storage for easy demonstration.
