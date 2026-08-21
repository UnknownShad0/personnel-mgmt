# Personnel Management System
### Signal Regiment, Philippine Army

A web-based Personnel Management System built with **Laravel** and **PostgreSQL**, designed to manage soldier records for the Signal Regiment, Philippine Army.

---

## What This System Does

This system allows authorized users (e.g., administrative staff) to log in and manage the list of soldiers assigned to the Signal Regiment. You can add new soldiers, view their details, update their information, and remove records when needed.

---

## Pages and What They Do

### Login Page
The first page you see. Only users with a registered account can enter the system. Enter your email and password to access the dashboard.

### Dashboard
The overview page after logging in. It shows:
- **Total Personnel** — how many soldier records are in the system
- **Active** — how many soldiers currently have an Active status
- **Personnel per Unit** — a table showing how many soldiers belong to each company or unit
- **Status Breakdown** — a count of soldiers per status (Active, AWOL, Retired, etc.)
- **Unit Breakdown Report** — a detailed table showing each unit's count broken down by every status

### Personnel List
Shows all soldier records in a table. You can:
- Search by name, serial number, or rank
- Filter by unit or status
- Click a soldier's name to view their full record
- Edit or delete a record directly from the list

### Add Personnel
A form to create a new soldier record. You fill in the serial number, rank, name, unit, and status.

### Edit Personnel
The same form as Add, but pre-filled with an existing soldier's data. Make changes and save to update the record.

### Personnel Record (View)
A read-only page showing all the details of a single soldier. From here you can go to Edit or go back to the list.

---

## Modules

| Module | Description |
|---|---|
| Authentication | Login and logout. Controls who can access the system. |
| Personnel | The main module. Full CRUD (Create, Read, Update, Delete) for soldier records. |
| Dashboard | Summary and statistics pulled from the personnel data. |

---

## Fields Explained

| Field | What It Means |
|---|---|
| Serial Number | A unique identification number assigned to every soldier in the Philippine Army. Format: `0-000001`. |
| Rank | The soldier's military rank (e.g., PVT, CPL, SGT, LT). See abbreviations below. |
| First Name | Soldier's given name. |
| Last Name | Soldier's family name. |
| Unit | The specific company or sub-unit the soldier is assigned to within the Signal Regiment. |
| Status | The soldier's current duty status. See statuses below. |

---

## Status Values

| Status | Meaning |
|---|---|
| Active | The soldier is currently on duty and assigned to the unit. |
| AWOL | Absent Without Official Leave — the soldier left without permission and has not returned. |
| Retired | The soldier has completed their service and has formally retired from the military. |
| Discharged | The soldier has been separated from service (can be honorable or otherwise). |
| KIA | Killed In Action — the soldier died while in the line of duty. |

---

## Rank Abbreviations

| Abbreviation | Full Rank |
|---|---|
| PVT | Private |
| PFC | Private First Class |
| CPL | Corporal |
| SGT | Sergeant |
| SSGT | Staff Sergeant |
| TSGT | Technical Sergeant |
| MSGT | Master Sergeant |
| FSGT | First Sergeant |
| 2LT | Second Lieutenant |
| 1LT | First Lieutenant |
| CPT | Captain |
| MAJ | Major |
| LTCOL | Lieutenant Colonel |
| COL | Colonel |

Enlisted ranks (PVT to FSGT) are the non-commissioned soldiers. Officer ranks (2LT and above) are the commissioned officers who lead them.

---

## About the Signal Regiment

The **Signal Regiment** is a unit of the **Philippine Army** responsible for communications — setting up and maintaining radio, telephone, and data networks for military operations. The regiment is divided into several companies:

- **HHC** (Headquarters and Headquarters Company) — the command and administrative center
- **Alpha, Bravo, Charlie, Delta Company** — the line companies that carry out signal operations
- **Support Company** — provides logistical and technical support to the regiment

---

## Tech Stack

- **Backend:** PHP / Laravel
- **Database:** PostgreSQL
- **Frontend:** Blade Templates
- **Color Palette:** Navy blue `#1A2B4A` / Steel gray `#6B7280` / White `#FFFFFF`

---

## Getting Started

### Prerequisites

- PHP >= 8.2
- Composer
- PostgreSQL
- Node.js & npm

### Installation

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd personnel-mgmt
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install
   ```

3. Copy the environment file and configure your database:
   ```bash
   cp .env.example .env
   ```

   Update `.env` with your PostgreSQL credentials:
   ```
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=personnel_mgmt
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

4. Generate the application key and run migrations:
   ```bash
   php artisan key:generate
   php artisan migrate
   ```

5. (Optional) Seed the database with sample data:
   ```bash
   php artisan db:seed
   ```
   This creates a default admin account (`admin@example.com` / `password`) and 60 sample soldier records.

6. Start the development server:
   ```bash
   php artisan serve
   ```

---

## License

This project is developed as a trade test for the Computer Programmer position at Signal Regiment, Philippine Army.



  Test the factory withEmployee state:
  
  $emp = App\Models\Employee::skip(5)->first(); 
  // grab one with no user yet
  $user = App\Models\User::factory()->withEmployee($emp)->create();
  $user->employee; // → the linked Employee
  $emp->fresh()->user; // → the linked User



    
  Live Data Questions
  
  These pull from your actual PostgreSQL database in real time:
  
  - "How many total personnel are in the system?"
  - "How many soldiers are currently active?"
  - "How many soldiers are in Alpha Company?"
  - "Which unit has the most personnel?"
  - "How many soldiers are AWOL?"
  - "How many soldiers are KIA?"
  - "Give me a breakdown of all units and their count."
  - "How many retired soldiers are there?"
  - "What is the status breakdown of Bravo Company?"
  
  ────────────────────────────────────────────────────────────────────────────────────────────────────────────────────
  
  System Knowledge Questions
  
  These are answered from the built-in knowledge in the system prompt:
  
  - "What does AWOL mean?"
  - "What does KIA mean?"
  - "What is the Signal Regiment?"
  - "What units are part of the Signal Regiment?"
  - "What is HHC?"
  - "What is the difference between enlisted and officer ranks?"
  - "What rank is above SGT?"
  - "What does SSGT stand for?"
  - "What is the serial number format?"
  
  ────────────────────────────────────────────────────────────────────────────────────────────────────────────────────
  
  How-To / Navigation Questions
  
  - "How do I add a new soldier?"
  - "How do I edit a soldier's record?"
  - "How do I delete a record?"
  - "How do I search for a soldier?"
  - "How do I filter by unit?"
  - "Where can I see the status breakdown?"
  - "How do I log out?"
  
  ────────────────────────────────────────────────────────────────────────────────────────────────────────────────────
  
  What It Cannot Answer
  
  - Specific soldier details by name (it only has aggregate counts, not individual records)
  - Questions outside the system (weather, general knowledge, etc.) — well, it can, but it's not its purpose