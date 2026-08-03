# National Youth Service Corps (NYSC) — Orientation Camp Management Information System (MIS) & Public Portal
### A Unified Web-Based Camp Administration & Corps Member Clearance Portal
**B.Sc. / HND Final Year Computer Science & Information Technology Project**

---

## 1. Project Overview

The **National Youth Service Corps (NYSC) Orientation Camp Management Information System (MIS)** is a comprehensive, web-based software application designed to automate and digitize the administrative operations of an NYSC Orientation Camp (modeled after the **Yakubu Gowon NYSC Camp, Dutse / Federal Capital Territory Camp**).

This project was specifically upgraded and updated to resolve the historical problems of manual camp registration, paper-based clearance verification, platoon sorting bottlenecks, and opaque relocation request processing.

```
+-------------------------------------------------------------------------+
|                  NYSC CAMP MIS & PORTAL ARCHITECTURE                    |
+-------------------------------------------------------------------------+
|                                                                         |
|  [ Public Portal / Landing Page ] <====> [ Clearance Verification ]     |
|         (nysc-portal/index.php)            (clearance_check.php)        |
|                    ||                                                   |
|                    || (Authentication / Session Control)                |
|                    \/                                                   |
|       [ Camp MIS Officer Login ] (nysc-portal/mis/index.php)            |
|                    ||                                                   |
|    +---------------+-----------------+------------------+               |
|    |               |                 |                  |               |
|    \/              \/                \/                 \/              |
| [Platoons &   [3-Point Camp     [SAED Vocations    [Redeployment/   |
|  CDA Module]   Clearance Mod]    Module]            Relocation Req] |
|                                                                         |
+-------------------------------------------------------------------------+
```

---

## 2. Key Modules & Features

### A. Public Portal (`nysc-portal/index.php`)
* **Live Orientation Camp Statistics**: Dynamically queries the database to display real-time counts of Registered PCMs, Fully Cleared PCMs, Active Platoons, and SAED Vocations.
* **Orientation Camp Timetable**: Complete mobilization and camp drill timetable for the current Batch.
* **NYSC Heritage & Anthem**: Includes standard administrative structures, Director-General mandate, and the full two-stanza NYSC Anthem.

### B. Public Clearance & Platoon Verification (`nysc-portal/clearance_check.php`)
* Enables Prospective Corps Members (PCMs) or camp officials to enter a **State Code** (e.g., `NYSC/FC/2026/00101`) or **Call-Up Number** (e.g., `NYSC/2026/894101`).
* Generates a printable **Digital Camp Clearance & Platoon Assignment Slip** showing:
  * Bio-data, Institution Attended, and Course of Study
  * Assigned Platoon & Platoon Officer
  * SAED Vocation Track & Lead Instructor
  * 3-Point Clearance Verification Checklist
  * Place of Primary Assignment (PPA)

### C. Camp MIS Admin & Officer Dashboard (`nysc-portal/mis/`)
1. **All Corps Members Directory (`dashboard/index.php`)**:
   * Complete CRUD management for PCMs, filtered by Service Status (`Active PCM` vs `Ex-Corper`).
   * Color-coded Clearance badges (`Cleared`, `Pending`, `In Progress`).
2. **3-Point Camp Clearance Module (`dashboard/camp_clearance.php`)**:
   * Digitally tracks the 3 mandatory camp checkpoints:
     1. Call-Up Letter & Statement of Result Verification
     2. Medical Fitness Certificate Verification
     3. Biometric Camp Registration & Kit Issuance
   * One-click individual toggling or **"Verify All"** quick action.
3. **Platoon & CDA Management Module (`dashboard/platoon_manage.php`)**:
   * Manages all 10 camp platoons (`Platoon 1` to `Platoon 10`) with assigned Platoon Officers, Community Development Service (CDA) groups, and parade ground locations.
   * Features a quick PCM Platoon Reassignment tool.
4. **SAED Vocations Module (`dashboard/saed_module.php`)**:
   * Tracks 6 core Skill Acquisition and Entrepreneurship Development vocations (ICT & Software, Agro-Allied, Food Processing, Fashion, Renewable Energy, and Photography).
   * Displays enrolled PCM capacity and permits quick enrollment/reassignment.
5. **Redeployment / Relocation Request Module (`dashboard/relocation_req.php`)**:
   * Manages corps member requests for relocation across three statutory categories: **Medical Grounds**, **Marital Grounds**, and **Security Grounds**.
   * Admin one-click **Approve** or **Reject** actions with automated administrative remark logging.
6. **Printable Bio-Data & Camp Deployment Sheet (`dashboard/retrievedata.php`)**:
   * Printable official deployment sheet formatted with NYSC emblems and full bio-data.

---

## 3. Technology Stack & Architecture

* **Frontend**: HTML5, CSS3, Bootstrap 2/3 Responsive Grid, FontAwesome 4 Icons, jQuery, and qTip Tooltip library.
* **Backend**: PHP 7/8 (MySQLi procedural and object-oriented APIs, prepared statements, and AJAX endpoints).
* **Database**: MySQL relational schema (`nysc_camp_mis.sql`) featuring 6 normalized tables (`users`, `corps_members`, `platoons`, `saed_skills`, `relocation_requests`, `camp_notices`) and an abstraction view (`sharp_emp`) for legacy code compatibility.

---

## 4. Installation & Setup Guide (XAMPP / WAMP / Linux Apache)

### Step 1: Clone or Copy the Repository
Place the `nysc-portal` directory into your local web server root directory:
* For **XAMPP** (Windows/Linux/Mac): `C:\xampp\htdocs\nysc-project\nysc-portal\`
* For **WAMP** (Windows): `C:\wamp64\www\nysc-project\nysc-portal\`
* For **Linux Apache**: `/var/www/html/nysc-project/nysc-portal/`

### Step 2: Create MySQL Database
1. Launch **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Create a new database named **`nysc_camp_mis`** (collation: `utf8mb4_general_ci`).
   *(Note: The system connection script `inc/db_connect.php` will automatically connect to `nysc_camp_mis` and falls back gracefully to `sharp_db` if you use an existing database).*

### Step 3: Import SQL Database Dump
1. In phpMyAdmin, select the `nysc_camp_mis` database and click **Import**.
2. Choose the SQL file located at:
   `nysc-portal/db/nysc_camp_mis.sql`
   *(Also available at `nysc-portal/mis/database file/nysc_camp_mis.sql`)*.
3. Click **Go** to import all tables and pre-populated sample data.

### Step 4: Access the Application in Your Web Browser
* **Public NYSC Portal Landing Page**:
  [http://localhost/nysc-project/nysc-portal/](http://localhost/nysc-project/nysc-portal/)
* **Camp Clearance & Platoon Verification Portal**:
  [http://localhost/nysc-project/nysc-portal/clearance_check.php](http://localhost/nysc-project/nysc-portal/clearance_check.php)
* **Camp MIS Officer Login (Admin Dashboard)**:
  [http://localhost/nysc-project/nysc-portal/mis/index.php](http://localhost/nysc-project/nysc-portal/mis/index.php)

---

## 5. Demo Evaluation Credentials

Use the following credentials to test and grade the application:

### A. Camp MIS Login Credentials
| Username | Password | Access Level | Description |
| :--- | :--- | :--- | :--- |
| `admin` | `admin123` | **Admin** | Full Camp Directorate & Admin access |
| `admins` | `admin123` | **Admin** | Legacy secondary Admin access |
| `platoon_officer1` | `admin123` | **Officer** | Platoon / Camp Officer access |

### B. Sample Corps Members for Clearance Check (`clearance_check.php`)
| State Code | Call-Up Number | Name | Platoon | Status |
| :--- | :--- | :--- | :--- | :--- |
| `NYSC/FC/2026/00101` | `NYSC/2026/894101` | **Ibrahim Abubakar Sadiq** | Platoon 1 (Vanguard) | **Cleared** |
| `NYSC/FC/2026/00102` | `NYSC/2026/894102` | **Okafor Chidinma Grace** | Platoon 2 (Strikers) | **Cleared** |
| `NYSC/FC/2026/00103` | `NYSC/2026/894103` | **Adeleke Tunde Ezekiel** | Platoon 3 (Defenders) | **Pending** |
| `NYSC/FC/2026/00104` | `NYSC/2026/894104` | **Suleiman Zainab Amina** | Platoon 4 (Warriors) | **Cleared** |
| `NYSC/FC/2026/00105` | `NYSC/2026/894105` | **Eze Emmanuel Chuka** | Platoon 5 (Eagles) | **Cleared** |

---

## 6. Project Documentation & Academic Report
A complete **Final Year Project Report (Chapters 1 to 5)** formatted to academic standards is provided in Markdown in:
* `FINAL_YEAR_PROJECT_REPORT.md` (root directory)
* `nysc-portal/FINAL_YEAR_PROJECT_REPORT.md`

This document includes:
* Abstract, Background, Problem Statement, Aim & Objectives
* Literature Review on NYSC Camp MIS & e-Governance
* System Analysis, Requirements, Use Cases, and Entity-Relationship (ER) Schema
* Implementation, Database Dictionary, and Deployment Testing Guide
* Summary, Conclusion, and Recommendations for future work
