# Semarang Food Explorer

## Description

Semarang Food Explorer is a web-based application developed using CodeIgniter 4. The application helps users discover culinary destinations in Semarang, explore locations through an interactive map, submit new places, and share reviews.

---

## Features

- User Authentication (Admin & Contributor)
- Interactive Map using Leaflet.js
- Search Culinary Places
- Add New Place
- Edit & Delete Place (Admin)
- Pending Place Approval
- Customer Reviews
- Favorites
- About Page

---

## Technologies

- CodeIgniter 4
- PHP 8
- MySQL / MariaDB
- Bootstrap 5
- Leaflet.js
- OpenStreetMap (Nominatim API)
- Fonnte WhatsApp API

---

## Installation

Clone this repository

```bash
git clone https://github.com/USERNAME/semarang-food-explorer.git
```

Open project

```bash
cd semarang-food-explorer
```

Install dependency

```bash
composer install
```

Copy environment file

```bash
cp .env.example .env
```

Configure database inside `.env`

```ini
database.default.hostname = localhost
database.default.database = kuliner_db
database.default.username = root
database.default.password =
```

Run migration and seeder

```bash
php spark migrate --seed
```

Start server

```bash
php spark serve
```

---

## Demo Account

### Admin

Email

```
admin@gmail.com
```

Password

```
admin123
```

### Contributor

Email

```
user@gmail.com
```

Password

```
user123
```

---

## Project Structure

```
app/
├── Controllers
├── Models
├── Views
├── Database
│   ├── Migrations
│   └── Seeds

public/

writable/
```

---

## Screenshots

### Homepage

*(Insert Screenshot)*

### Detail Place

*(Insert Screenshot)*

### Add Place

*(Insert Screenshot)*

### Pending Places

*(Insert Screenshot)*

### Dashboard Admin

*(Insert Screenshot)*

### About

*(Insert Screenshot)*

---

## Author

Final Project - Semarang Food Explorer

Universitas Dian Nuswantoro