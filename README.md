# Hotel Ease Reservation & Analytics System

A complete Hotel Management System developed using **PHP** and **MongoDB**. The system allows customers to book rooms online and enables hotel staff to manage reservations, rooms, staff members, payments, and analytics through an administrative dashboard.

---

## Project Overview

Hotel Ease is a responsive web application designed to automate hotel operations including reservation management, guest billing, room inventory control, and staff management.

The project was migrated from a traditional SQL database to **MongoDB**, providing a flexible and scalable NoSQL solution.

### Technology Stack

**Frontend**

* HTML5
* CSS3
* JavaScript
* Bootstrap 5
* SweetAlert
* Chart.js
* Morris.js

**Backend**

* PHP 8.2+
* Composer
* MongoDB PHP Library

**Database**

* MongoDB (HotelEaseDB)

---

## Features

### Customer Features

* User Registration
* User Login
* Online Room Booking
* Room Availability Viewing
* Reservation Requests

### Admin Features

* Staff Login
* Dashboard Analytics
* Booking Management
* Room Inventory Management
* Staff Management
* Payment Tracking
* Invoice Generation
* Excel Data Export

---

## Database Collections

### signup

Stores customer accounts.

### emp_login

Stores administrator login credentials.

### room

Stores hotel room information and pricing.

### staff

Stores employee details and roles.

### roombook

Stores customer booking records.

### payment

Stores billing and invoice information.

---

## Project Structure

```text
Hotel-Ease/
│
├── admin/
│   ├── admin.php
│   ├── dashboard.php
│   ├── roombook.php
│   ├── payment.php
│   ├── room.php
│   ├── staff.php
│   └── ...
│
├── config.php
├── index.php
├── home.php
├── logout.php
├── migrate.php
│
├── composer.json
├── composer.lock
└── README.md
```

---

## Functional Requirements

* User Authentication
* Room Booking System
* Vacancy Tracking
* Reservation Management
* Dynamic Billing
* Invoice Generation
* Dashboard Analytics
* Room & Staff Management
* Excel Report Export

---

## Non-Functional Requirements

* Secure Session Management
* Data Integrity
* Fast Query Execution
* MongoDB Aggregation Support
* Scalability
* High Availability
* Responsive User Interface
* Local Deployment Support

---

## Installation

### Clone Repository

```bash
git clone https://github.com/yourusername/Hotel-Ease-Reservation-System.git
```

### Install Dependencies

```bash
composer install
```

### Start MongoDB

Ensure MongoDB is running locally:

```bash
mongod
```

### Configure Database

Update MongoDB connection settings inside:

```php
config.php
```

### Run Application

Place the project inside:

```text
xampp/htdocs/
```

Then open:

```text
http://localhost/Hotel-Ease
```

---

## Dashboard Analytics

The system uses MongoDB Aggregation Pipelines to generate:

* Room Occupancy Statistics
* Revenue Reports
* Booking Trends
* Room Type Distribution

---

## Future Improvements

* Online Payment Gateway Integration
* MongoDB Atlas Deployment
* Email Notifications
* Mobile Application
* AI-Based Room Recommendations
* Advanced Analytics Dashboard

---

## Developed For

Advanced Database Systems (NoSQL) Project

Institute of Space Technology (IST)
