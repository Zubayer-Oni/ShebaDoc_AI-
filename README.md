# ShebaDoc AI — Smart Telemedicine & Multi-Role Healthcare Platform

ShebaDoc AI is a full-stack **Laravel 12** telemedicine and appointment management platform featuring **AI-assisted symptom triage**, **instant browser video consultations**, and **role-based portals** for **Patients**, **Doctors**, and **System Administrators**.

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Key Features by Role](#key-features-by-role)
3. [How It Works (Architecture & Flow)](#how-it-works-architecture--flow)
4. [Tech Stack & Technical Details](#tech-stack--technical-details)
5. [Database Schema](#database-schema)
6. [Installation & Running Locally](#installation--running-locally)
7. [Demo Login Credentials (All Roles)](#demo-login-credentials-all-roles)
8. [Security & Quality Assurance](#security--quality-assurance)
9. [Running Automated Tests](#running-automated-tests)

---

## Project Overview

Patients often struggle to know *which* medical specialist to book when experiencing symptoms. ShebaDoc AI bridges that gap with a streamlined, three-portal healthcare ecosystem:

- **Smart AI Specialty Suggester:** Patients describe their symptoms in plain English; the platform uses **Google Gemini AI** (with a deterministic **Smart Clinical Triage** keyword fallback if no API key is configured) to recommend one of **9 clinical departments** and generate a pre-consultation preparation checklist.
- **Conflict-Free Telemedicine Booking:** Patients can book a specific specialist or auto-assign an available doctor, with real-time double-booking prevention and automatic **Jitsi Meet** virtual consultation room links.
- **Role-Based Portals:** Dedicated dashboards and workflows for **Patients**, **Doctors**, and **Admins** protected by custom `role` middleware (`RoleMiddleware`).

---

## Key Features by Role

### 1. Patient Portal (`/dashboard`)
- **AI Health Assistant (`/ai-assistant`):** Analyze symptoms to get a recommended specialty, reasoning, and a personalized **Visit Prep Checklist & Doctor Questions**.
- **Inline Booking Triage (`/appointments/create`):** Trigger AI specialty suggestion directly inside the booking form; automatically selects the specialty and filters the available doctor dropdown.
- **Telemedicine Consultations (`/appointments`):** View upcoming/past appointments, join secure **Jitsi Meet** video rooms when confirmed, view physician diagnosis/prescription notes, or cancel pending/confirmed bookings.
- **Medical Profile (`/patient-profile`):** Manage personal demographics (name, date of birth, auto-calculated age, gender, phone, address) synchronized with the user account.
- **Doctor Directory (`/doctors`):** Browse and filter verified specialists across 9 departments by name, qualification, or specialty.

### 2. Doctor Portal (`/doctor/dashboard`)
- **Practice Overview:** Real-time metrics for today's schedule, upcoming visits, total completed consultations, and estimated earnings.
- **One-Click Availability Toggle:** Switch between *Accepting Patients* and *Unavailable* (`PATCH /doctor/availability`).
- **Consultation Queue (`/doctor/appointments`):** Filter appointments by status (`All`, `Pending`, `Confirmed`, `Completed`, `Rejected`).
- **Status Transitions & Clinical Notes:** Confirm, reject, or mark consultations as completed via one-click queue buttons or the consultation record page (`/doctor/appointments/{id}`), and save prescription/clinical advice directly to the patient's record.

### 3. Admin Portal (`/admin/dashboard`)
- **System Operations Center:** Platform-wide KPIs covering total/active doctors, registered patients, total/confirmed/completed consultations, and department distribution.
- **Physician CRUD Management (`/admin/doctors`):** Onboard new doctors (automatically provisions both `users` login credentials and `doctors` profile), edit credentials/fees, toggle availability, or remove physicians.
- **Centralized Appointment Audit (`/admin/appointments`):** Filter and monitor all consultations across every specialty and status.

---

## How It Works (Architecture & Flow)

```mermaid
flowchart LR
    P["Patient"] -->|"1. Describes Symptoms"| AI["AiTriageService\n(Gemini API + Local Fallback)"]
    AI -->|"2. Recommends Specialty\n& Visit Prep"| BK["AppointmentController\n(Slot Conflict & Availability Check)"]
    BK -->|"3. Generates Jitsi Room\n& Saves Booking"| DB[("SQLite Database")]
    DB -->|"4. Appears in Queue"| DR["Doctor Portal\n(Confirm / Reject / Complete + Notes)"]
    AD["Admin Portal"] -->|"Manages Doctors\n& Audits Platform"| DB
```

### AI Triage & Fallback Design
Implemented in [`app/Services/AiTriageService.php`](app/Services/AiTriageService.php):
- **Primary Mode (Gemini API):** When `GEMINI_API_KEY` is set in `.env`, requests are sent to Google's Generative Language API (`gemini-2.5-flash` by default) requesting strict JSON output constrained to the 9 supported specialties.
- **Fallback Mode (Offline / No API Key):** If `GEMINI_API_KEY` is empty or the external API is unreachable, `AiTriageService` seamlessly falls back to a weighted clinical keyword matcher (`Smart Clinical Triage`) so all booking and testing workflows remain 100% functional.

### 9 Supported Clinical Specialties
`General Medicine` · `Cardiology` · `Dermatology` · `Neurology` · `Pediatrics` · `Orthopedics` · `ENT` · `Mental Health` · `Gynecology`

---

## Tech Stack & Technical Details

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | Laravel 12 (`^12.0`), PHP `^8.2` |
| **Authentication & RBAC** | Laravel Breeze + custom `RoleMiddleware` (`patient`, `doctor`, `admin`) |
| **Database** | SQLite (via Laravel Eloquent ORM & Schema Migrations) |
| **Frontend & Styling** | Blade Templates, Tailwind CSS (`^3.1`), `@tailwindcss/forms`, Alpine.js (`^3.4`), Inter Font |
| **Build Tooling** | Vite (`^7.0`), `laravel-vite-plugin` |
| **AI Integration** | Google Gemini REST API (`Http::timeout(10)`) + Local Clinical Triage Fallback |
| **Telemedicine Video** | Browser-based Jitsi Meet rooms (`https://meet.jit.si/shebadoc-...`) |
| **Testing** | PHPUnit (`^11.5`) with `RefreshDatabase` |

### Key Project Structure
```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/ (AdminDashboardController, AdminDoctorController, AdminAppointmentController)
│   │   ├── Doctor/ (DoctorDashboardController, DoctorAppointmentController)
│   │   ├── AiAssistantController.php
│   │   ├── AppointmentController.php
│   │   ├── DashboardController.php
│   │   ├── DoctorController.php
│   │   └── PatientProfileController.php
│   └── Middleware/
│       └── RoleMiddleware.php
├── Models/ (User, Doctor, Patient, Appointment)
└── Services/
    └── AiTriageService.php
database/
├── migrations/
└── seeders/ (DatabaseSeeder, DoctorSeeder)
resources/views/
├── admin/
├── ai-assistant/
├── appointments/
├── doctor/
├── doctors/
├── layouts/
└── patient-profile/
routes/web.php
tests/Feature/
├── AiTriageAndTelemedicineTest.php
└── MultiRoleAccessTest.php
```

---

## Database Schema

- **`users`**: `id`, `name`, `email`, `role` (`patient` | `doctor` | `admin`), `password`, `email_verified_at`
- **`patients`**: `id`, `user_id` (FK → `users`), `name`, `age`, `gender`, `phone`, `date_of_birth`, `address`
- **`doctors`**: `id`, `user_id` (FK → `users`), `name`, `specialty`, `qualification`, `experience_years`, `consultation_fee`, `bio`, `phone`, `is_available`
- **`appointments`**: `id`, `user_id` (FK → `users`), `doctor_id` (FK → `doctors`), `specialty`, `doctor_name`, `appointment_date`, `appointment_time`, `symptoms`, `ai_triage_note`, `consultation_notes`, `status` (`pending` | `confirmed` | `rejected` | `completed` | `cancelled`), `meeting_link`

---

## Installation & Running Locally

### Prerequisites
- **PHP >= 8.2** & **Composer**
- **Node.js & npm**

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/Zubayer-Oni/ShebaDoc_AI-.git
   cd ShebaDoc_AI-
   ```

2. **Install backend & frontend dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment & database**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Ensure `database/database.sqlite` exists (create an empty file if needed), then migrate and seed:
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```

4. *(Optional)* **Enable Live Gemini AI**  
   Add your Google Gemini API key to `.env`:
   ```env
   GEMINI_API_KEY=your_gemini_api_key_here
   GEMINI_MODEL=gemini-2.5-flash
   ```

5. **Build frontend assets & start the server**
   ```bash
   npm run build
   php artisan serve
   ```
   Visit **http://127.0.0.1:8000** in your browser.

---

## Demo Login Credentials (All Roles)

All seeded accounts share the password **`password123`**. Logging in automatically redirects you to the portal for your role (also saved in [`LOGIN_CREDENTIALS.txt`](LOGIN_CREDENTIALS.txt)).

### Admin & Patient Accounts

| Role | Name | Email | Password | Portal Route |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | System Administrator | `admin@shebadoc.com` | `password123` | `/admin/dashboard` |
| **Patient** | Rahim Chowdhury | `patient@shebadoc.com` | `password123` | `/dashboard` |

### Doctor Accounts (All 9 Clinical Departments)

| Specialty / Department | Doctor Name | Email | Password | Fee | Portal Route |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Cardiology (Primary Demo)** | Dr. Anisur Rahman | `doctor@shebadoc.com` | `password123` | ৳800 | `/doctor/dashboard` |
| **General Medicine** | Dr. Ahad Islam | `ahad@shebadoc.com` | `password123` | ৳500 | `/doctor/dashboard` |
| **Dermatology** | Dr. Minhaz Ahmed | `minhaz@shebadoc.com` | `password123` | ৳600 | `/doctor/dashboard` |
| **Neurology** | Dr. Hafiz Karim | `hafiz@shebadoc.com` | `password123` | ৳1000 | `/doctor/dashboard` |
| **Pediatrics** | Dr. Zubaida Hasan | `zubaida@shebadoc.com` | `password123` | ৳700 | `/doctor/dashboard` |
| **Orthopedics** | Dr. Tariqul Alam | `tariqul@shebadoc.com` | `password123` | ৳800 | `/doctor/dashboard` |
| **ENT** | Dr. Nasreen Sultana | `nasreen@shebadoc.com` | `password123` | ৳650 | `/doctor/dashboard` |
| **Mental Health** | Dr. Farhana Yasmin | `farhana@shebadoc.com` | `password123` | ৳750 | `/doctor/dashboard` |
| **Gynecology** | Dr. Shireen Parveen | `shireen@shebadoc.com` | `password123` | ৳900 | `/doctor/dashboard` |

---

## Security & Quality Assurance

- **Role-Based Access Control:** Protected `/doctor/*` and `/admin/*` route groups via `role:doctor` and `role:admin` middleware (`403 Forbidden` on unauthorized access), plus ownership checks ensuring doctors can only modify their own assigned appointments.
- **Booking & Clinical Integrity:** Prevents double-booking slot conflicts, blocks booking unavailable doctors, prevents physicians from booking themselves, and restricts consultation completion exclusively to doctors/admins.
- **Rate Limiting:** AI triage endpoints (`/ai/suggest-specialty`, `/ai/visit-prep`) are throttled at `30 requests/minute`.
- **XSS & CSRF Protection:** All forms include CSRF tokens and Blade auto-escaping (`{{ ... }}`).

---

## Running Automated Tests

```bash
php artisan test
```

The test suite includes **40 passing tests (137 assertions)** covering:
- Multi-role access control (`MultiRoleAccessTest`)
- Doctor appointment status transitions (`confirmed`, `rejected`, `completed`)
- AI specialty triage & telemedicine link generation (`AiTriageAndTelemedicineTest`)
- Double-booking conflict prevention, unavailable doctor rejection, and profile synchronization
- Laravel Breeze authentication and profile management suites
