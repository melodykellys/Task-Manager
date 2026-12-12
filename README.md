# Laravel Task Manager Application

A clean, everyday web application designed to help users organize their work, track what still needs attention, and celebrate finished tasks without clutter or friction.

---

## What This Project Does (Overview)

Managing daily tasks shouldn't feel complicated. This Task Manager gives users a single, straightforward workspace to capture to-dos, see what is pending versus completed at a glance, update plans as priorities change, and safely remove tasks they no longer need.

### Everyday User Experience & Key Features
* **Create Tasks Effortlessly:** Add a task with a clear title, an optional description for extra context, and an initial status (`Pending` or `Completed`). Friendly validation messages guide the user immediately if a required field is missed.
* **Clear Visual Task List:** View all tasks in one organized table showing the task title, creation date, and current status—with distinct visual cues (color badges and muted/strikethrough styling for completed items) so unfinished work stands out immediately.
* **One-Click Progress Updates:** Toggle any task between `Pending` and `Completed` directly from the main list without extra page loads or tedious steps.
* **Flexible Editing:** Open any existing task to refine its title, update notes in the description, or change its status.
* **Safe Deletion with Confirmation:** Clicking delete opens a confirmation prompt displaying the task's title before removing it, protecting users from accidental clicks.
* **Quick Search & Filtering:** Find specific tasks quickly by searching keywords in the title or filtering the list by status (`All`, `Pending`, or `Completed`), paired with clean pagination as the list grows.

---

## Design & Product Approach

* **Clarity First:** The interface uses familiar **Bootstrap 4** components so buttons, status badges, alerts, and modals feel intuitive right away—whether the user is creating their first task or managing dozens.
* **Preventing Mistakes Early:** Both forms validate user input before saving and display clear, human-readable error feedback, while destructive actions require explicit confirmation via a modal dialog.
* **Maintainable Structure:** Behind the scenes, the application follows Laravel's standard MVC structure (`TaskController`, Eloquent `Task` model, database migrations, and Blade templates) so new features can be added cleanly without tangling UI and business logic.

---

## Assumptions Made

* **Single-User Local Flow:** Because login/authentication was not part of the brief, the application opens directly to the task workspace for immediate usability.
* **Zero-Config Local Database:** SQLite is configured as the default database so anyone reviewing the project locally can run it right away without setting up a separate database server, though MySQL or PostgreSQL can be swapped in easily via `.env`.
* **No External Asset Build Required:** Bootstrap 4 is loaded via CDN so the interface renders reliably out of the box after installing PHP dependencies.

---

## Local Setup Instructions

Follow these steps to run the application on your local machine:

1. **Clone the repository**
   ```bash
   git clone https://github.com/melodykellys/Task-Manager
   cd laravel-task-manager

```

2. **Install PHP dependencies**
```bash
composer install

```


3. **Set up the environment file and application key**
```bash
cp .env.example .env
php artisan key:generate

```


4. **Prepare the SQLite database**
Ensure `DB_CONNECTION=sqlite` is set in `.env` and create the local database file if it does not already exist:
```bash
touch database/database.sqlite

```


5. **Run database migrations**
```bash
php artisan migrate

```


6. **Start the local development server**
```bash
php artisan serve

```


Open `http://127.0.0.1:8000` in your browser to use the Task Manager.

---

## Bonus Features Implemented

* **Search & Status Filtering:** Filter tasks in real time by title keyword, status (`Pending` / `Completed`), or both.
* **Pagination:** Clean Bootstrap 4 pagination keeps long task lists fast and easy to scan.
