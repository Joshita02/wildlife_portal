# Wildlife Awareness & Protection Portal
## Technical Documentation

**Version:** 1.0 | **Stack:** PHP · MySQL · HTML5 · CSS3 · JavaScript | **Environment:** XAMPP (Apache + MySQL)

---

## 1. System Architecture Diagram

```mermaid
graph TB
    subgraph CLIENT["🌐 Client Layer (Browser)"]
        UI["HTML5 / CSS3 / Vanilla JS"]
    end

    subgraph WEB["⚙️ Web Server Layer (Apache / XAMPP)"]
        direction TB
        PUB["Public Pages<br/>index · species · gallery<br/>laws · tips · report · track · contact"]
        ADMIN["Admin Panel<br/>dashboard · reports · gallery_manage · feedback"]
        INC["Shared Includes<br/>header.php · footer.php"]
        CONF["config/db.php<br/>PDO Singleton · Helpers · Auth Guard"]
    end

    subgraph DB["🗄️ Database Layer (MySQL)"]
        direction LR
        TBL_WR["wildlife_reports"]
        TBL_U["users"]
        TBL_G["gallery"]
        TBL_S["species"]
        TBL_F["feedback"]
    end

    subgraph FS["📁 File System"]
        UPL["uploads/  (user images)"]
        IMG["images/  (gallery images)"]
        CSS["css/ · js/"]
    end

    UI -->|"HTTP Request"| PUB
    UI -->|"HTTP Request (session protected)"| ADMIN
    PUB --> CONF
    ADMIN --> CONF
    CONF -->|"PDO Prepared Statements"| DB
    PUB -->|"move_uploaded_file()"| FS
    ADMIN -->|"manage files"| FS
    INC --> PUB
    INC --> ADMIN
```

---

## 2. Database ER Diagram

```mermaid
erDiagram
    users {
        int id PK
        varchar username UK
        varchar password
        varchar email
        enum role
        timestamp created_at
    }

    wildlife_reports {
        int id PK
        varchar report_id UK
        varchar name
        varchar email
        varchar phone
        varchar location
        enum issue_type
        enum priority
        text description
        varchar image_path
        enum status
        timestamp created_at
        timestamp updated_at
    }

    gallery {
        int id PK
        varchar animal_name
        varchar image_path
        text description
        varchar category
        int added_by FK
        timestamp created_at
    }

    species {
        int id PK
        varchar name
        varchar latin_name
        text description
        varchar habitat
        varchar population
        varchar conservation_status
        varchar image_path
        timestamp created_at
    }

    feedback {
        int id PK
        varchar name
        varchar email
        text message
        tinyint is_read
        timestamp created_at
    }

    users ||--o{ gallery : "adds"
    users ||--o{ wildlife_reports : "manages"
```

### Table Purposes

| Table | Purpose | Key Columns |
|---|---|---|
| `users` | Admin accounts | `username`, `password` (bcrypt), `role` |
| `wildlife_reports` | All incident submissions | `report_id` (WRP+year+4d), `status`, `priority` |
| `gallery` | Wildlife photo gallery | `image_path`, `category`, `added_by` |
| `species` | Species info cards | `conservation_status`, `habitat`, `population` |
| `feedback` | Public contact messages | `is_read` flag for admin inbox |

---

## 3. Data Flow Diagrams

### Level 0 — Context Diagram

```mermaid
graph LR
    PUB(["👥 Public User"])
    ADM(["🔐 Administrator"])
    SYS(["🌿 WildGuard Portal"])
    DB[("🗄️ Database")]

    PUB -->|"Submit report / track / contact"| SYS
    PUB -->|"Browse species, gallery, tips"| SYS
    SYS -->|"Report ID / Status updates"| PUB
    ADM -->|"Login / Manage reports / Upload gallery"| SYS
    SYS -->|"Dashboard stats / Reports list"| ADM
    SYS <-->|"Read / Write"| DB
```

---

### Level 1 — Expanded DFD

```mermaid
graph TB
    U(["👤 Public User"])
    A(["🔐 Admin"])

    subgraph P1["Process 1: Wildlife Report"]
        P1A["1.1 Validate Input"]
        P1B["1.2 Validate Upload"]
        P1C["1.3 Generate Report ID"]
        P1D["1.4 Save to DB"]
    end

    subgraph P2["Process 2: Report Tracking"]
        P2A["2.1 Validate ID Format"]
        P2B["2.2 Lookup in DB"]
        P2C["2.3 Render Timeline"]
    end

    subgraph P3["Process 3: Admin Auth"]
        P3A["3.1 Verify Credentials"]
        P3B["3.2 Session Guard"]
        P3C["3.3 Brute-Force Counter"]
    end

    subgraph P4["Process 4: Admin Dashboard"]
        P4A["4.1 Aggregation Query"]
        P4B["4.2 Recent Reports"]
        P4C["4.3 Issue Breakdown"]
    end

    subgraph P5["Process 5: Content Browse"]
        P5A["5.1 Species Query"]
        P5B["5.2 Gallery Query"]
        P5C["5.3 Seed Data Read"]
    end

    subgraph P6["Process 6: Feedback"]
        P6A["6.1 Validate Message"]
        P6B["6.2 Store Feedback"]
        P6C["6.3 Admin Read/Delete"]
    end

    DS1[("wildlife_reports")]
    DS2[("gallery")]
    DS3[("species")]
    DS4[("feedback")]
    FS[("File System<br/>uploads/ images/")]

    U --> P1A --> P1B --> P1C --> P1D --> DS1
    P1B --> FS
    U --> P2A --> P2B --> DS1
    P2B --> P2C --> U
    A --> P3A --> P3B
    P3A --> P3C
    P3B --> P4A --> DS1
    P4A --> P4B --> DS1
    P4A --> P4C
    A --> P4A
    U --> P5A --> DS3
    U --> P5B --> DS2
    U --> P6A --> P6B --> DS4
    A --> P6C --> DS4
    A --> DS2
```

---

## 4. Module Explanation

### 4.1 Public Modules

| Module | File | Description |
|---|---|---|
| **Homepage** | [index.php](file:///c:/Users/manib/code/wildlife_website/index.php) | Hero section, campaign cards, gallery preview, news ticker, CTA. Reads `wildlife_reports` count and `gallery` for preview. |
| **Species Info** | [species.php](file:///c:/Users/manib/code/wildlife_website/species.php) | Reads `species` table; renders searchable cards with conservation status, habitat, population. JS-powered live search. |
| **Gallery** | [gallery.php](file:///c:/Users/manib/code/wildlife_website/gallery.php) | Reads `gallery` table; CSS grid with hover overlays. JS-powered search + category filter. |
| **Wildlife Laws** | [laws.php](file:///c:/Users/manib/code/wildlife_website/laws.php) | Static content + dynamic penalty table. Educates on WPA 1972, CITES, Forest Act. |
| **Safety Tips** | [tips.php](file:///c:/Users/manib/code/wildlife_website/tips.php) | Filterable card grid with emergency contacts. JS-powered category filter. |
| **Report Form** | [report.php](file:///c:/Users/manib/code/wildlife_website/report.php) | CSRF-protected multi-field form with priority indicators. File upload zone. Client-side + server-side validation. |
| **Submit Handler** | [submit_report.php](file:///c:/Users/manib/code/wildlife_website/submit_report.php) | POST-only. CSRF check → validation → MIME upload validation → DB insert → success page with DB timestamp. |
| **Track Report** | [track.php](file:///c:/Users/manib/code/wildlife_website/track.php) | GET/POST dual mode. Format regex guard → DB lookup → status timeline renderer. |
| **Contact** | [contact.php](file:///c:/Users/manib/code/wildlife_website/contact.php) | Feedback form with server-side validation → inserts to `feedback` table. |
| **Login** | [login.php](file:///c:/Users/manib/code/wildlife_website/login.php) | Brute-force protected (5 attempts). bcrypt `password_verify()`. Session regeneration on success. |

### 4.2 Admin Modules

| Module | File | Description |
|---|---|---|
| **Dashboard** | [admin/dashboard.php](file:///c:/Users/manib/code/wildlife_website/admin/dashboard.php) | Single aggregation query for 5 KPIs. Recent reports table (7 cols). Issue breakdown progress bars. Feedback inbox preview. |
| **Reports Manager** | [admin/reports.php](file:///c:/Users/manib/code/wildlife_website/admin/reports.php) | Filter/search by status + priority + type + keyword. Inline modal for status updates. All queries use prepared statements. |
| **Gallery Manager** | [admin/gallery_manage.php](file:///c:/Users/manib/code/wildlife_website/admin/gallery_manage.php) | Image upload (MIME + size + error validated). Delete with file system cleanup. Grid display. |
| **Feedback Inbox** | [admin/feedback.php](file:///c:/Users/manib/code/wildlife_website/admin/feedback.php) | Auto-marks read on view. Reply via `mailto:`. Delete with confirmation. |
| **Shared Header** | [admin/includes/admin_header.php](file:///c:/Users/manib/code/wildlife_website/admin/includes/admin_header.php) | Sidebar navigation, topbar, avatar. Calls [requireAdmin()](file:///c:/Users/manib/code/wildlife_website/config/db.php#58-66). |

---

## 5. Page Navigation Flow

```mermaid
graph TD
    HOME["🏠 index.php<br/>(Homepage)"]

    HOME --> SPECIES["🐯 species.php"]
    HOME --> GALLERY["📷 gallery.php"]
    HOME --> LAWS["⚖️ laws.php"]
    HOME --> TIPS["💡 tips.php"]
    HOME --> REPORT["🚨 report.php"]
    HOME --> CONTACT["📬 contact.php"]
    HOME --> LOGIN["🔐 login.php"]

    REPORT -->|"POST"| SUBMIT["submit_report.php"]
    SUBMIT -->|"Success"| TRACK
    SUBMIT -->|"Errors → redirect"| REPORT
    HOME --> TRACK["🔍 track.php"]

    LOGIN -->|"Valid session"| DASH["📊 admin/dashboard.php"]
    LOGIN -->|"Fail (≤5 attempts)"| LOGIN

    DASH --> RPTS["📋 admin/reports.php"]
    DASH --> GAL["📷 admin/gallery_manage.php"]
    DASH --> FB["💬 admin/feedback.php"]

    RPTS -->|"POST: update status"| RPTS
    GAL -->|"POST: add image"| GAL
    GAL -->|"GET: delete"| GAL
    FB -->|"GET: delete"| FB

    DASH -->|"Logout"| LOGOUT["admin/logout.php"]
    LOGOUT --> LOGIN
```

---

## 6. API / Data Interaction Explanation

The project uses **PHP server-side rendering** — there is no REST API. All data interaction happens through HTTP form submission and PDO prepared statements.

### Request Lifecycle

```
Browser → Apache → PHP Page
    → include config/db.php (singleton PDO)
    → sanitize inputs (trim / filter_var / in_array whitelist)
    → validate CSRF token (on mutating forms)
    → execute prepared statement
    → render HTML response
```

### Data Interaction Map

| Trigger | Method | Handler | DB Operation |
|---|---|---|---|
| Submit report form | POST | [submit_report.php](file:///c:/Users/manib/code/wildlife_website/submit_report.php) | `INSERT INTO wildlife_reports` |
| Track report | GET/POST | [track.php](file:///c:/Users/manib/code/wildlife_website/track.php) | `SELECT WHERE report_id = ?` |
| Contact form | POST | [contact.php](file:///c:/Users/manib/code/wildlife_website/contact.php) | `INSERT INTO feedback` |
| Admin login | POST | [login.php](file:///c:/Users/manib/code/wildlife_website/login.php) | `SELECT id,username,password,role WHERE username = ?` |
| Update report status | POST | [admin/reports.php](file:///c:/Users/manib/code/wildlife_website/admin/reports.php) | `UPDATE wildlife_reports SET status=? WHERE id=?` |
| Upload gallery image | POST | [admin/gallery_manage.php](file:///c:/Users/manib/code/wildlife_website/admin/gallery_manage.php) | `INSERT INTO gallery` + `move_uploaded_file()` |
| Delete gallery image | GET | [admin/gallery_manage.php](file:///c:/Users/manib/code/wildlife_website/admin/gallery_manage.php) | `DELETE FROM gallery WHERE id=?` + `unlink()` |
| Delete feedback | GET | [admin/feedback.php](file:///c:/Users/manib/code/wildlife_website/admin/feedback.php) | `DELETE FROM feedback WHERE id=?` |
| Dashboard stats | — | [admin/dashboard.php](file:///c:/Users/manib/code/wildlife_website/admin/dashboard.php) | Single `SELECT SUM(…) GROUP` aggregation |

### File Upload Flow

```
User selects file
  → PHP checks $_FILES['image']['error'] === UPLOAD_ERR_OK
  → Validate extension (whitelist: jpg, jpeg, png)
  → Validate MIME via mime_content_type() (must match whitelist)
  → Check size ≤ 5MB
  → Generate name: rpt_ + bin2hex(random_bytes(16)) + .ext
  → move_uploaded_file() to /uploads/ (report) or /images/ (gallery)
  → Store relative path in DB
```

---

## 7. Security Features Overview

| Feature | Implementation | Where |
|---|---|---|
| **SQL Injection Prevention** | PDO prepared statements with `?` placeholders on every query | All PHP files |
| **XSS Prevention** | [h()](file:///c:/Users/manib/code/wildlife_website/config/db.php#46-50) wrapper: `htmlspecialchars($str, ENT_QUOTES, 'UTF-8')` on every output | All PHP files |
| **CSRF Protection** | `bin2hex(random_bytes(32))` token in session; `hash_equals()` verification | [report.php](file:///c:/Users/manib/code/wildlife_website/report.php) + [submit_report.php](file:///c:/Users/manib/code/wildlife_website/submit_report.php) |
| **Session Security** | `session_regenerate_id(true)` on login; session destroyed on logout | [login.php](file:///c:/Users/manib/code/wildlife_website/login.php), [logout.php](file:///c:/Users/manib/code/wildlife_website/logout.php) |
| **Authentication Guard** | [requireAdmin()](file:///c:/Users/manib/code/wildlife_website/config/db.php#58-66) called at the top of every admin page | All `admin/*.php` |
| **Brute-Force Protection** | Session-based attempt counter; locked after 5 failures | [login.php](file:///c:/Users/manib/code/wildlife_website/login.php) |
| **Password Hashing** | bcrypt via `password_hash()` + `password_verify()` | [login.php](file:///c:/Users/manib/code/wildlife_website/login.php), [setup_admin.php](file:///c:/Users/manib/code/wildlife_website/setup_admin.php) |
| **Upload Security** | Extension whitelist + MIME validation + size cap + random filename | [submit_report.php](file:///c:/Users/manib/code/wildlife_website/submit_report.php), [admin/gallery_manage.php](file:///c:/Users/manib/code/wildlife_website/admin/gallery_manage.php) |
| **PHP Execution Block** | [.htaccess](file:///c:/Users/manib/code/wildlife_website/uploads/.htaccess) in `/uploads/` denies execution of `.php` files | `uploads/.htaccess` |
| **Directory Listing Block** | `Options -Indexes` in `.htaccess` | `uploads/.htaccess` |
| **Error Concealment** | DB exceptions logged via `error_log()`; generic message shown to users | `config/db.php` |
| **Input Whitelist Validation** | `in_array()` checks on `issue_type`, `priority`, `status` — no free-form enums | `submit_report.php`, `admin/reports.php` |
| **Report ID Format Guard** | Regex `^WRP\d{8}$` prevents enumeration on track form | `track.php` |

---

## 8. Future Improvements

### 🔒 Security
| Priority | Improvement |
|---|---|
| High | Move DB credentials to `.env` file (use `vlucas/phpdotenv`) |
| High | Add CSRF tokens to admin status-update forms |
| Medium | Implement `Content-Security-Policy` header |
| Medium | Add `X-Frame-Options: DENY` and `X-Content-Type-Options: nosniff` headers |
| Low | IP-based rate limiting with `$_SERVER['REMOTE_ADDR']` for the track form |

### 📈 Features
| Priority | Feature |
|---|---|
| High | **Email notifications** — send confirmation email to reporter with PHP `mail()` or PHPMailer |
| High | **Pagination** on `admin/reports.php` (currently loads all rows) |
| Medium | **Report status history log** — separate table to track every status change with timestamp + admin id |
| Medium | **Map integration** — embed Leaflet.js map to pin reported locations |
| Medium | **Export to CSV/PDF** — admin can export reports for authorities |
| Low | **Anonymous reporting** — allow public reports without email |
| Low | **Multi-language support** — Hindi, regional languages |

### 🏗️ Architecture
| Priority | Improvement |
|---|---|
| Medium | **MVC separation** — move queries into a `Model/` layer, templates into `views/` |
| Medium | **Autoloader** — use Composer PSR-4 autoload instead of `require_once` chains |
| Low | **Caching** — cache species/gallery with `APCu` or flat-file cache for static content |
| Low | **REST API layer** — expose `/api/reports`, `/api/species` endpoints for future mobile app |

### 🎨 UI / UX
| Priority | Improvement |
|---|---|
| Medium | Progressive loading / skeleton screens for gallery |
| Medium | Full-text search across all content |
| Low | Dark/light mode toggle |
| Low | PWA support (Service Worker + Web App Manifest) for offline access |

---

*Document generated: 11 March 2026 | WildGuard Wildlife Portal v1.0*
