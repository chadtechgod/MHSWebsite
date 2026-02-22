# Millersburg Historical Society Website

A PHP web application for the Millersburg Historical Society in Millersburg, PA, designed to preserve and share historical documents and photographs.

## Features

- **Photo Gallery** — Browse and search historical photographs with filtering by category and year
- **Document Archive** — Access and download historical documents with advanced search capabilities
- **Admin Authentication** — Secure login system to protect upload functionality
- **Single Upload** — Upload individual photos or documents with detailed metadata
- **Batch Upload** — Upload multiple photos or documents at once
- **Responsive Design** — Mobile-friendly interface that works on all devices
- **Search & Filter** — Filter by category, year, and keywords

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: SQLite (via PHP PDO)
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **File Storage**: Local filesystem

No frameworks, no Composer, no dependencies — works on any standard PHP shared host.

## Hosting

This app is designed to run on any cheap shared hosting provider (Hostinger, Namecheap, etc.) for ~$3–5/month. No server configuration required — just upload the files and it works.

## Installation

### Shared Hosting (Recommended)

1. Download or clone this repository
2. Upload the contents to your host's `public_html/` folder via cPanel File Manager or FTP
3. Set these folders to writable (chmod 755):
   - `database/`
   - `uploads/`
   - `uploads/photos/`
   - `uploads/documents/`
4. Visit your site — the database is created automatically on the first request
5. Log in with the default admin credentials and change your password

### Local Development

Requires PHP 7.4+ with PDO SQLite enabled.

```bash
# Clone the repo
git clone https://github.com/chadtechgod/MHSWebsite.git
cd MHSWebsite

# Start PHP's built-in server
php -S localhost:8000
```

Then open `http://localhost:8000` in your browser.

## Project Structure

```
MHSWebsite/
├── index.php                   # Home page
├── gallery.php                 # Photo gallery
├── documents.php               # Documents archive
├── about.php                   # About page
├── login.php                   # Admin login
├── logout.php                  # Logout
├── upload.php                  # Upload page (requires login)
├── upload_photo.php            # Single photo upload handler
├── upload_photo_batch.php      # Batch photo upload handler
├── upload_document.php         # Single document upload handler
├── upload_document_batch.php   # Batch document upload handler
├── 404.php                     # Custom 404 page
├── .htaccess                   # Apache config, security rules
│
├── includes/
│   ├── config.php              # App configuration constants
│   ├── db.php                  # Database connection and initialization
│   ├── auth.php                # Login protection (require_login)
│   ├── flash.php               # Flash message helpers
│   ├── helpers.php             # Utility functions
│   ├── header.php              # Page header and navigation
│   └── footer.php              # Page footer and scripts
│
├── static/
│   ├── css/style.css           # Main stylesheet
│   └── js/
│       ├── main.js             # General scripts
│       ├── gallery.js          # Gallery lightbox and filtering
│       ├── documents.js        # Document filtering
│       └── upload.js           # Upload form handling
│
├── uploads/                    # User-uploaded files (not tracked by git)
│   ├── photos/
│   └── documents/
│
└── database/                   # SQLite database (not tracked by git)
    └── historical_society.db
```

## Admin Usage

### Login

Navigate to `/login.php` and enter your credentials.

**Default credentials:**
- Username: `admin`
- Password: `admin123`

> **Important:** Change the default password before going live.

### Uploading Content

Once logged in, go to the Upload page. Four upload modes are available:

- **Single Photo** — Upload one photo with full metadata
- **Batch Photos** — Upload multiple photos with shared metadata
- **Single Document** — Upload one document with full metadata
- **Batch Documents** — Upload multiple documents with shared metadata

### Accepted File Types

| Type | Formats | Max Size |
|------|---------|----------|
| Photos | JPG, PNG, GIF | 20MB |
| Documents | PDF, DOC, DOCX, TXT, JPG, PNG | 20MB |

## Configuration

All configuration is in [includes/config.php](includes/config.php):

```php
define('DB_PATH',    __DIR__ . '/../database/historical_society.db');
define('UPLOAD_DIR', __DIR__ . '/../uploads');
define('MAX_FILE_SIZE', 20 * 1024 * 1024); // 20MB
define('SITE_NAME', 'Millersburg Historical Society');
```

## Security

- Passwords are hashed with PHP's `password_hash()` (bcrypt)
- File uploads are validated by extension and size
- PHP execution is blocked inside the `uploads/` directory via `.htaccess`
- Direct access to `includes/` and `database/` folders is blocked
- Session IDs are regenerated on login to prevent session fixation

## Contact

**Millersburg Historical Society**
- Email: info@millersburghistory.org
- Location: Millersburg, PA
