# Shared Household Bill Tracker (Laravel + MySQL)

A role-aware shared expense and monthly settlement web application built with **Laravel** and **MySQL** for flatmates and a House Lead. It tracks monthly household bills, enforces strict ownership rules on bill modifications, breaks down spending by category, and calculates fair equal splits with clear settlement transfers.

## Key Features

- **Role-Based Access & Ownership Security:**
  - **Flatmates** can add bills and edit or delete **only their own** entries (`expense.user_id === auth()->id()`), with server-side `403` protection against cross-user access.
  - **House Lead (Admin)** has transparent read-only oversight of household bills and settlements without silently editing or deleting flatmate entries.
- **Monthly Settlement Calculation:**
  - Computes **Total Monthly Spend**, **Active Flatmates**, **Fair Share per Flatmate** (`Total Spend ÷ Flatmate Count`), and each member's **Net Balance** (`Paid − Fair Share`).
  - Suggests clear **Who Pays Whom** settlement transfers with visible math.
- **Category Breakdown & Month Filter:**
  - Tracks spending across categories (`Rent`, `Electricity`, `Gas`, `Internet`, `Groceries`, `Water`, `Other`) with percentage bars and month-by-month filtering.
- **Trust & Accountability:**
  - Clear audit rules so every entry remains tied to the flatmate who logged it.

## Tech Stack

- **Backend:** PHP, Laravel, Eloquent ORM, MySQL
- **Frontend:** Blade Templates, Tailwind CSS

## Local Setup & Installation

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/soomroshayan/flatmate-bill-tracker.git](https://github.com/soomroshayan/flatmate-bill-tracker.git)
   cd flatmate-bill-tracker
