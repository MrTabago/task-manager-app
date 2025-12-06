# Quick Setup Guide

This is a simplified guide if you just want to get the app running quickly without reading through everything.

## What You Need

- XAMPP installed (for PHP and MySQL)
- Node.js installed
- That's it

## Setup Steps

### Step 1: Database

1. Start XAMPP and make sure MySQL is running (green light)
2. Open http://localhost/phpmyadmin in your browser
3. Click "New" to create a database
4. Name it `task_manager` and click Create
5. Click on the database you just created
6. Go to Import tab
7. Click Choose File and select `database/schema.sql` from this project
8. Click Go at the bottom

Done! Your database is ready.

### Step 2: Backend

1. Copy this entire project folder to `C:\xampp\htdocs\`
   So you should have: `C:\xampp\htdocs\task-manager-php\`

2. Open a terminal/command prompt

3. Navigate to the backend folder:
   ```
   cd C:\xampp\htdocs\task-manager-php\backend
   ```

4. Start the PHP server:
   ```
   C:\xampp\php\php.exe -S localhost:8000
   ```

Keep this terminal window open! The backend is now running on port 8000.

### Step 3: Frontend

1. Open a NEW terminal window (keep the other one running)

2. Navigate to the frontend folder:
   ```
   cd C:\xampp\htdocs\task-manager-php\frontend
   ```

3. Install the dependencies (first time only):
   ```
   npm install
   ```
   This might take a minute or two.

4. Start the React app:
   ```
   npm start
   ```

Your browser should automatically open to http://localhost:3000

## Testing It Works

1. You should see a login page
2. Click "Sign up here" at the bottom
3. Create an account with any email/password
4. After signup, you should see the dashboard
5. Try creating a task using the sidebar menu
6. That's it! If this worked, everything is set up correctly.

## If Something Goes Wrong

**"Can't connect to database"**
- Check that MySQL is running in XAMPP (it should have a green indicator)
- Make sure you created the database named exactly `task_manager`

**"404 Not Found" when trying to use the app**
- Make sure the PHP server is still running (check that terminal window)
- Try accessing http://localhost:8000 directly - you should see a JSON response

**Frontend won't start or shows errors**
- Try deleting the `node_modules` folder and running `npm install` again
- Make sure you're in the frontend folder when running npm commands

**Tasks not showing up**
- Open browser DevTools (F12) and check the Console tab for errors
- Check the Network tab to see if API calls are succeeding

**"Call to undefined function PDO"**
- You're probably using the wrong PHP installation
- Make sure to use the full path: `C:\xampp\php\php.exe` not just `php`

## Quick Reference

**Start Backend:**
```bash
cd C:\xampp\htdocs\task-manager-php\backend
C:\xampp\php\php.exe -S localhost:8000
```

**Start Frontend:**
```bash
cd C:\xampp\htdocs\task-manager-php\frontend
npm start
```

**Database Name:** task_manager  
**Database User:** root  
**Database Password:** (empty)

## File You Might Need to Edit

If things aren't working, check this file:

**Backend database config:**  
`backend/config/database.php`

Make sure these match your setup:
```php
private $host = "localhost";
private $db_name = "task_manager";
private $username = "root";
private $password = ""; // Usually blank for XAMPP
```

That's it! Once both servers are running, you're good to go.
