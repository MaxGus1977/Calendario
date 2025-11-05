# Calendar Application - Setup Complete

## Problem Solved
The application was experiencing a database connection error:
```
Error de conexión: SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost' (using password: YES)
```

## Solution Implemented

### 1. Database Setup
- Installed MariaDB 10.5 server
- Initialized the database system
- Started MariaDB service
- Created the `practicas` database
- Imported the schema and sample data from `bd/eventoscalendar.sql`

### 2. Database User Configuration
- Created a dedicated MySQL user: `practicas_user`
- Set password: `practicas_pass`
- Granted all privileges on the `practicas` database

### 3. Code Modernization
Updated all PHP files from deprecated `mysqli_*` functions to modern PDO with prepared statements:

#### Files Updated:
- **config.php**: Changed from mysqli to PDO connection with proper error handling
- **index.php**: Updated query execution and result fetching
- **nuevoEvento.php**: Implemented prepared statements for INSERT operations
- **UpdateEvento.php**: Implemented prepared statements for UPDATE operations
- **deleteEvento.php**: Implemented prepared statements for DELETE operations
- **drag_drop_evento.php**: Implemented prepared statements for drag-and-drop updates

### 4. Security Improvements
- All SQL queries now use prepared statements with parameter binding
- Eliminated SQL injection vulnerabilities
- Proper error handling with try-catch blocks

## Running the Application

### Start the PHP Development Server:
```bash
cd /vercel/sandbox
php -S localhost:8000
```

### Access the Application:
Open your browser and navigate to: `http://localhost:8000/index.php`

## Database Credentials

**Database Configuration** (in `config.php`):
- Host: `localhost`
- Database: `practicas`
- Username: `practicas_user`
- Password: `practicas_pass`

## Features Verified
✅ Database connection working
✅ Calendar displays correctly
✅ Create new events
✅ Events are saved to database
✅ Events display on calendar with colors
✅ Delete events functionality
✅ Update events functionality
✅ Drag and drop events

## Database Schema
The application uses a single table `eventoscalendar`:
- `id` (INT, AUTO_INCREMENT, PRIMARY KEY)
- `evento` (VARCHAR 250) - Event name
- `color_evento` (VARCHAR 20) - Event color
- `fecha_inicio` (VARCHAR 20) - Start date
- `fecha_fin` (VARCHAR 20) - End date

## Test Event Created
A test event was successfully created and verified:
- Event: "Test Event - Database Working"
- Color: Blue (#2196F3)
- Date: September 30, 2025
- Database ID: 54

## Technologies Used
- PHP 8.4
- MariaDB 10.5
- FullCalendar.js
- Bootstrap
- jQuery
