# Wildlife Awareness & Protection Portal — Walkthrough

## What Was Built

A **complete full-stack web application** for XAMPP using **PHP + MySQL + HTML + CSS + JavaScript** — no frameworks.

---

## Project Structure (generated)

```
wildlife_website/
├── config/db.php              ← PDO connection + helper functions
├── css/style.css              ← Full dark-green design system (916 lines)
├── css/admin.css              ← Admin panel styles
├── js/main.js                 ← Nav, search, animations, file preview
├── includes/header.php        ← Shared nav header
├── includes/footer.php        ← Shared footer
├── index.php                  ← Homepage
├── species.php                ← Species cards (searchable)
├── gallery.php                ← Gallery + JS search & category filter
├── laws.php                   ← Laws + penalty table
├── tips.php                   ← Safety tips (filterable)
├── report.php                 ← Incident report form
├── submit_report.php          ← Form handler (validates + saves to DB)
├── track.php                  ← Report tracking with timeline
├── contact.php                ← Contact + feedback form
├── login.php                  ← Admin login (session auth)
├── logout.php                 ← Session destroy
├── setup_admin.php            ← One-time: sets correct bcrypt hash
├── generate_placeholder.php   ← One-time: creates placeholder images
├── database.sql               ← Full schema + seed data
├── uploads/.htaccess          ← Blocks PHP execution in uploads
├── admin/
│   ├── dashboard.php          ← Stats, recent reports, feedback preview
│   ├── reports.php            ← Filter/search + inline status modals
│   ├── update_status.php      ← POST handler for status updates
│   ├── gallery_manage.php     ← Add/delete gallery images
│   ├── feedback.php           ← Read/delete feedback messages
│   └── logout.php
└── README.md                  ← Setup instructions
```

---

## Setup (Quick Reference)

1. Copy `wildlife_website/` → `C:\xampp\htdocs\wildlife_website\`
2. Start XAMPP (Apache + MySQL)
3. phpMyAdmin → Create DB `wildlife_portal` → Import [database.sql](file:///c:/Users/manib/code/wildlife_website/database.sql)
4. Visit `http://localhost/wildlife_website/setup_admin.php` (sets bcrypt hash for admin123)
5. Visit `http://localhost/wildlife_website/generate_placeholder.php` (creates animal images)
6. Go to `http://localhost/wildlife_website/`

**Admin:** `http://localhost/wildlife_website/login.php` → `admin` / `admin123`

---

## All 10 Modules Implemented

| Module | Page | Status |
|--------|------|--------|
| Admin Authentication | [login.php](file:///c:/Users/manib/code/wildlife_website/login.php), [logout.php](file:///c:/Users/manib/code/wildlife_website/logout.php) | ✅ |
| Homepage | [index.php](file:///c:/Users/manib/code/wildlife_website/index.php) | ✅ |
| Wildlife Issue Reporting | [report.php](file:///c:/Users/manib/code/wildlife_website/report.php), [submit_report.php](file:///c:/Users/manib/code/wildlife_website/submit_report.php) | ✅ |
| Report Tracking | [track.php](file:///c:/Users/manib/code/wildlife_website/track.php) | ✅ |
| Wildlife Gallery | [gallery.php](file:///c:/Users/manib/code/wildlife_website/gallery.php) | ✅ |
| Species Information | [species.php](file:///c:/Users/manib/code/wildlife_website/species.php) | ✅ |
| Wildlife Laws | [laws.php](file:///c:/Users/manib/code/wildlife_website/laws.php) | ✅ |
| Safety Tips | [tips.php](file:///c:/Users/manib/code/wildlife_website/tips.php) | ✅ |
| Contact & Feedback | [contact.php](file:///c:/Users/manib/code/wildlife_website/contact.php) | ✅ |
| Admin Dashboard | [admin/dashboard.php](file:///c:/Users/manib/code/wildlife_website/admin/dashboard.php), [reports.php](file:///c:/Users/manib/code/wildlife_website/admin/reports.php), etc. | ✅ |
