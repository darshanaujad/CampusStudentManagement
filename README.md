# Campus Student Management

A small campus application demonstrating REST API principles with PHP, JavaScript, HTML, CSS and JSON.

## Requirements
- XAMPP with Apache and PHP
- Web browser
- Git (optional for version control)

## Run locally
1. Copy the `CampusApplication` folder into `C:/xampp/htdocs/`.
2. Start Apache in the XAMPP Control Panel.
3. Open `http://localhost/CampusApplication/` in your browser.
4. Add, view, refresh and delete student records.

Do not open `index.html` directly using `file://`. The application must run through Apache so PHP endpoints can execute.

## API
Base URL: `http://localhost/CampusApplication/api/students.php`

| Method | Endpoint | Purpose |
|---|---|---|
| GET | `/api/students.php` | List all students |
| POST | `/api/students.php` | Create a student |
| DELETE | `/api/students.php?id=1` | Delete a student |

### POST request JSON
```json
{
  "name": "Aarav Patil",
  "email": "aarav@example.com",
  "course": "MCA"
}
```

### Example response
```json
{
  "success": true,
  "message": "Student created successfully.",
  "data": {
    "id": 3,
    "name": "Aarav Patil",
    "email": "aarav@example.com",
    "course": "MCA"
  }
}
```

## Git workflow
```bash
git init
git add .
git commit -m "Initial campus application"
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/CampusApplication.git
git push -u origin main
```

For new work, create a feature branch:
```bash
git checkout -b feature/student-search
# make and test changes
git add .
git commit -m "Add student search"
git push -u origin feature/student-search
```
Open a Pull Request on GitHub, review it, then merge into `main`.

## Deployment plan
1. Test locally using XAMPP.
2. Choose a PHP-compatible hosting provider with Apache/PHP support.
3. Upload the project files using the host's supported deployment method.
4. Ensure the `data` directory is writable by the PHP process, while preventing public access to it in production.
5. Configure HTTPS and verify the API endpoints.
6. Test adding, listing and deleting records after deployment.
7. Keep a backup of the JSON data file.

## Limitations and production improvements
This JSON-file implementation is for a classroom demonstration and small local test. For multiple users or production use, replace JSON-file storage with MySQL, add authentication and authorization, use server-side access controls, validate all input, protect against CSRF where cookie authentication is used, and keep secrets outside the public web root.
