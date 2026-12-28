# Simple CRUD App

A lightweight CRUD playground built with PHP, MySQL, and a modern vanilla-JS interface. The refreshed UI ships with responsive cards, instant feedback, empty states, and one-click destructive actions so you can focus on validating ideas instead of wiring boilerplate.

## ✨ Features
- **Zero-build front end** – pure HTML/CSS/JS served directly by PHP for easy hosting anywhere.
- **Modern UI/UX** – hero header, form panel with validation, responsive table, loading states, and empty-state messaging.
- **Auto-refreshing list** – the table updates immediately after every change.
- **REST-style PHP endpoints** – `create`, `read`, `update`, and `delete` actions routed via query params.
- **Copy-ready starter** – includes `.gitignore`, setup docs, and SQL snippet to create the backing table.

## 🧰 Tech Stack
| Layer      | Tools |
|------------|-------|
| Front end  | HTML5, CSS (custom, responsive), vanilla JavaScript (fetch API) |
| Back end   | PHP 8+ with mysqli |
| Database   | MySQL / MariaDB |

## ✅ Prerequisites
- PHP 8.0+ with the `mysqli` extension enabled
- MySQL/MariaDB server
- Any HTTP server or `php -S` for local testing

## 🚀 Getting Started
1. **Clone & install**
   ```bash
   git clone https://github.com/<you>/crud-app-php.git
   cd crud-app-php
   ```
2. **Create the database**
   ```bash
   mysql -u root -p < schema.sql
   ```
3. **Configure credentials** if yours differ from the local defaults (`root`, no password) with the environment variables `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME`.
4. **Start a server**
   ```bash
   php -S localhost:8000
   ```
5. Visit `http://localhost:8000/index.html` and begin adding items.

## 🔌 API Endpoints
| Action  | Method | URL | Body |
|---------|--------|-----|------|
| Create  | POST   | `backend.php?action=create` | `name=New%20Item` |
| Read    | GET    | `backend.php?action=read`  | — |
| Update  | POST   | `backend.php?action=update` | `id=1&name=New%20Name` |
| Delete  | POST   | `backend.php?action=delete` | `id=1` |

Every response is JSON. Errors have a matching HTTP status and an `error` message.

## 🗂 Project Structure
```
├── backend.php   # PHP endpoints that talk to MySQL
├── schema.sql   # Database and table
├── index.html    # Markup + JS logic for the SPA-style UI
├── styles.css    # Glassmorphism-inspired theme & layout
├── README.md
└── .gitignore
```

## 🛠 Customization Tips
- Update color tokens or spacing scales inside `styles.css` to align with your brand.
- Extend `backend.php` with update actions or authentication as needed.
- Wrap fetch calls with your preferred state manager or swap in a framework when the project grows.

## 🧪 Troubleshooting
- **CORS/404 issues** – ensure you access files via PHP’s built-in server or a web server instead of double-clicking `index.html`.
- **Database connection errors** – verify credentials and confirm the database/table exist.
- **JSON parsing errors** – make sure PHP errors are not leaking into the JSON response; enable `display_errors=0` in production.

Happy building! 🎉
