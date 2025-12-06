# Task Manager Application

A full-stack task management web app built with React, PHP, and MySQL. Users can sign up, create tasks, mark them as complete, and delete them. Each user only sees their own tasks.

## What It Does

This is a personal task manager where you can keep track of things you need to do. After signing up, you get a dashboard showing your task statistics, and you can create, view, complete, and delete tasks. It's pretty straightforward but covers all the basics you'd want in a task manager.

## Tech Stack

**Frontend:**
- React.js for the UI
- Axios for API calls
- CSS for styling

**Backend:**
- PHP for the server-side logic
- PDO for database operations
- REST API architecture

**Database:**
- MySQL for data storage
- Two tables: users and tasks
- Foreign key relationship between them

## Features

- User signup and login
- Dashboard with task statistics (total, pending, completed, completion rate)
- Create new tasks with title and description
- View all your tasks in a list
- Mark tasks as complete
- Delete tasks
- User isolation - you can only see your own tasks

## Project Structure

```
task-manager-php/
├── backend/
│   ├── config/
│   │   └── database.php          # Database connection
│   ├── controllers/
│   │   ├── AuthController.php    # Handles signup/login
│   │   └── TaskController.php    # Handles task operations
│   ├── models/
│   │   ├── User.php              # User database operations
│   │   └── Task.php              # Task database operations
│   ├── index.php                 # Main entry point
│   └── .htaccess                 # URL rewriting
├── frontend/
│   ├── src/
│   │   ├── components/
│   │   │   ├── Dashboard.js      # Dashboard with stats
│   │   │   ├── Login.js          # Login form
│   │   │   ├── Signup.js         # Signup form
│   │   │   ├── TaskForm.js       # Create task form
│   │   │   └── TaskList.js       # View/manage tasks
│   │   ├── App.js                # Main component
│   │   ├── App.css               # Styles
│   │   └── index.js              # Entry point
│   └── package.json
└── database/
    └── schema.sql                # Database structure
```

## Database Setup

First, you need to create the database and tables. I've included a schema.sql file that has everything.

1. Open phpMyAdmin (usually at http://localhost/phpmyadmin)
2. Create a new database called `task_manager`
3. Click on the database
4. Go to the Import tab
5. Choose the `database/schema.sql` file
6. Click Go

Or if you prefer the command line:

```bash
mysql -u root -p
CREATE DATABASE task_manager;
USE task_manager;
SOURCE database/schema.sql;
```

The database has two tables:
- **users** - stores user accounts (id, name, email, password)
- **tasks** - stores tasks (id, title, description, isCompleted, userId, timestamps)

The important part is that tasks.userId is a foreign key that references users.id, and it's set to CASCADE on delete. This means when you delete a user, all their tasks get deleted automatically.

## Installation

### Prerequisites

You need these installed:
- XAMPP (includes PHP and MySQL) or equivalent
- Node.js and npm
- A code editor (VS Code is good)

### Backend Setup

1. Copy the backend folder to your XAMPP htdocs directory:
   ```
   C:\xampp\htdocs\task-manager-php\backend\
   ```

2. Update the database config if needed. Open `backend/config/database.php` and check these lines:
   ```php
   private $host = "localhost";
   private $db_name = "task_manager";
   private $username = "root";
   private $password = "";  // Usually empty for XAMPP
   ```

3. Make sure XAMPP MySQL is running

4. Start the PHP server. Open a terminal in the backend folder and run:
   ```bash
   C:\xampp\php\php.exe -S localhost:8000
   ```
   
   Note: Use the full path to XAMPP's PHP, not just `php`, because you might have a different PHP version installed elsewhere that doesn't have the MySQL extension enabled.

The backend should now be running at http://localhost:8000

### Frontend Setup

1. Navigate to the frontend folder:
   ```bash
   cd task-manager-php/frontend
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Make sure the API URL is correct. Open `frontend/src/components/Dashboard.js` (or any component) and verify:
   ```javascript
   const API_URL = 'http://localhost:8000';
   ```

4. Start the React development server:
   ```bash
   npm start
   ```

The frontend should open automatically at http://localhost:3000

## How to Use

1. Open http://localhost:3000 in your browser
2. Click "Sign up here" to create an account
3. Fill in your name, email, and password (minimum 6 characters)
4. After signup, you'll be logged in automatically
5. You'll see the dashboard with your task statistics
6. Click "Create Task" in the sidebar to add a new task
7. Fill in the title (required) and description (optional)
8. Your new task will appear in the "My Tasks" view
9. Click the checkmark button to mark a task as complete
10. Click the trash button to delete a task

## API Endpoints

The backend provides these endpoints:

**Authentication:**
- `POST /auth/signup` - Create a new user account
- `POST /auth/login` - Login with email and password

**Tasks:**
- `POST /tasks` - Create a new task (requires user-id header)
- `GET /tasks` - Get all tasks for the logged-in user (requires user-id header)
- `PATCH /tasks/:id/complete` - Mark a task as complete (requires user-id header)
- `DELETE /tasks/:id` - Delete a task (requires user-id header)

All task endpoints require the `user-id` header to identify which user is making the request. This is how we implement user isolation.

## Security Features

- **Prepared Statements** - All database queries use PDO prepared statements with bound parameters, which prevents SQL injection attacks
- **Input Validation** - Email format and password length are validated
- **User Isolation** - All task queries filter by userId, so users can only access their own data
- **Ownership Verification** - Before completing or deleting a task, the backend checks that it belongs to the requesting user

## Common Issues

**Backend returns 404:**
- Make sure you're using the correct URL (http://localhost:8000)
- Check that the PHP server is actually running
- If using Apache instead, the URL might be http://localhost/task-manager-php/backend

**Database connection failed:**
- Verify MySQL is running in XAMPP
- Check the credentials in `backend/config/database.php`
- Make sure the database `task_manager` exists

**PDO driver not found:**
- This usually means you're using the wrong PHP installation
- Use the full path to XAMPP's PHP: `C:\xampp\php\php.exe -S localhost:8000`
- Or enable the extension in your php.ini: uncomment `extension=pdo_mysql`

**CORS errors:**
- The backend should already have CORS headers configured
- Make sure both frontend and backend are running
- Check browser console for specific error messages

**Tasks not showing:**
- Check that you're logged in (userId should be set)
- Open browser DevTools → Network tab → check API responses
- Verify the backend is returning data

## What I Learned

Building this project helped me understand:
- How to structure a full-stack application
- Working with RESTful APIs
- Database relationships and foreign keys
- The importance of user isolation and security
- React state management and component communication
- How to use PDO for safe database operations

The foreign key with CASCADE delete was particularly interesting - it automatically maintains data integrity by removing orphaned records.

## Future Improvements

If I had more time, I'd add:
- Password hashing (currently using plain text for simplicity)
- Task categories or tags
- Due dates and reminders
- Task priority levels
- Search and filter functionality
- Ability to edit tasks
- Better error messages
- Unit tests

## Notes

- Passwords are stored in plain text for this demo. In a real application, you'd want to hash them with bcrypt or similar.
- The user-id is passed in headers for authentication. A production app would use JWT tokens or sessions instead.
- Error handling could be more comprehensive.
- The UI is fairly basic but functional.

## License

This is a student project for educational purposes.

---

Feel free to use this code as a reference or starting point for your own projects. If you have questions or find issues, let me know.
