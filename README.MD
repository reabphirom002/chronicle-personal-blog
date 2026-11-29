# 📰 Chronicle — Modern Bilingual Publishing Platform & CMS

> A clean, responsive blogging platform and content management engine built with PHP PDO, featuring full dual-language content switching (Khmer / English), interactive discussions, and real-time search.

![PHP](https://img.shields.io/badge/Backend-PHP_PDO-6366F1?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL_InnoDB-00758F?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap 5](https://img.shields.io/badge/Frontend-Bootstrap_5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Architecture](https://img.shields.io/badge/Localization-Dynamic_Suffix-10B981?style=for-the-badge)
![License](https://img.shields.io/badge/License-MIT-slate?style=for-the-badge)

---

### 🖥️ Editorial Showcase

<p align="center">
 <img src="assets/personal-blog.png" alt="Chronicle Blog Showcase" width="100%" style="border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);" />

</p>

---

## ⚡ Dynamic Suffix Localization Architecture

Rather than maintaining separate duplicated translation tables, **Chronicle** implements an efficient column-suffix architecture. A single query dynamically binds to the active session language (`$lang_suffix = '_kh'` or `'_en'`) to render translated titles, bodies, and categories on the fly:

```text
               [ Reader Selects Language: KH / EN ]
                                 │
                                 ▼
                     Session Sets: $lang_suffix
                                 │
                                 ▼
    ┌────────────────────────────────────────────────────────┐
    │ SELECT title{$lang_suffix} AS title,                   │
    │        body{$lang_suffix}  AS body                     │
    │ FROM posts JOIN categories ...                         │
    └────────────────────────────┬───────────────────────────┘
                                 ▼
             [ Instant Dynamic Bilingual Page Render ]
```

---

## 🖋️ Core Capabilities

### 1. 📖 Reader Experience (Public Portal)

- **Responsive Article Grid:** Fluid multi-column cards with responsive image previews, category tags, and publishing timestamps.
- **Full Article Reader:** Clean, distraction-free reading experience with responsive banner headers and formatted typography.
- **Interactive Community Discussions:** Readers can post thoughts, feedback, and comments on any published article in real time.

### 2. 🗂️ Content Management System (Admin Panel)

- **Dual-Language Article Creator & Editor:** Dedicated forms allowing authors to write and update English and Khmer content side-by-side.
- **Category Taxonomy:** Organize articles by categories (Technology, Travel, Food, Health, Finance, Art & Culture) with cascading safety controls.
- **Instant Bilingual Search:** Real-time filtering capable of querying articles simultaneously across English and Khmer keywords.

### 3. 🛡️ Robust PDO Data Layer

- **Prepared Statements:** Strict parameterized queries throughout the application eliminating SQL injection vulnerabilities.
- **Relational Schema:** Foreign key cascades automatically cleaning up linked comments when parent posts or categories are removed.

---

## 🛠️ Technology Specification

| Domain                 | Technology                                                            |
| :--------------------- | :-------------------------------------------------------------------- |
| **Backend Engine**     | Native PHP 8.x using **PDO (PHP Data Objects)**                       |
| **Database**           | MySQL / MariaDB (InnoDB, `utf8mb4_unicode_ci` for full Khmer Unicode) |
| **Frontend Framework** | Bootstrap 5.3, Bootstrap Icons                                        |
| **Typography**         | Kantumruy Pro & Google Fonts                                          |
| **Local Environment**  | Apache Web Server (XAMPP)                                             |

---

## 📂 Directory Layout

```text
personal-blog/
├── admin/                  # Administrative management suite
│   ├── edit.php            # Dual-language article editor
│   └── index.php           # Post publisher, category CMS & search dashboard
├── assets/
│   ├── css/style.css       # Custom editorial styling
│   └── personal-blog.png     # Application showcase preview
├── includes/
│   ├── db.php              # PDO database connector
│   ├── header.php          # Navbar, language toggle & metadata
│   └── footer.php          # Footer template
├── lang/
│   ├── en.php              # English UI dictionary
│   └── kh.php              # Khmer UI dictionary
├── index.php               # Public homepage catalog & article grid
├── post.php                # Detailed article view & comment system
├── personal_blog_db.sql    # Complete database schema & 29 sample articles
└── README.md               # Documentation
```

---

## 🚀 Local Installation & Setup

1. **Deploy Repository:**

    ```bash
    git clone https://github.com/reabphirom002/chronicle-personal-blog.git personal-blog
    ```

    _(Ensure it resides in your web server's root, e.g. `htdocs/ResearchProject/personal-blog`)_

2. **Database Provisioning:**
    - Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
    - Create database **`personal_blog_db`** with collation **`utf8mb4_unicode_ci`**.
    - Import the **`personal_blog_db.sql`** file provided in the repository root.

3. **Verify Configuration:**
   Check `includes/db.php`:

    ```php
    $host = 'localhost';
    $db   = 'personal_blog_db';
    $user = 'root';
    $pass = '';
    ```

4. **Launch Application:**
    - **Reader Storefront:** `http://localhost/ResearchProject/personal-blog/`
    - **Admin Panel:** `http://localhost/ResearchProject/personal-blog/admin/`

---

## 📜 License

Distributed under the **MIT License**.

---

<div align="center">

**Developed by Reab Phirom**  
[![GitHub](https://img.shields.io/badge/GitHub-reabphirom002-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/reabphirom002)

</div>
