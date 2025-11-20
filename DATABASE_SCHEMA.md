# 📊 LifeTag Database Schema

## Overview
This document describes the database schema for the LifeTag Medical Records System.

**Database Type:** MySQL  
**Character Set:** utf8mb4_unicode_ci  
**Engine:** InnoDB  
**Laravel Version:** 12.28.1

---

## Table of Contents
1. [Users & Authentication](#users--authentication)
2. [Patients](#patients)
3. [Appointments](#appointments)
4. [Medical Records](#medical-records)
5. [NFC Tags](#nfc-tags)
6. [Notifications](#notifications)
7. [Audit Logs](#audit-logs)
8. [Support Tickets](#support-tickets)
9. [Relationships](#relationships)

---

## Users & Authentication

### `users`
**Purpose:** Store user accounts (admins, parents)

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| name | varchar(255) | NOT NULL | Full name |
| email | varchar(255) | NOT NULL, UNIQUE | Email address |
| email_verified_at | timestamp | NULLABLE | Email verification timestamp |
| password | varchar(255) | NOT NULL | Hashed password |
| role | enum | NOT NULL | 'admin', 'parent' |
| is_active | boolean | DEFAULT 1 | Account status |
| failed_login_attempts | int | DEFAULT 0 | Failed login counter |
| locked_until | timestamp | NULLABLE | Account lock expiration |
| last_login_at | timestamp | NULLABLE | Last successful login |
| remember_token | varchar(100) | NULLABLE | Remember me token |
| deleted_at | timestamp | NULLABLE | Soft delete timestamp |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE KEY (email)
- INDEX (role)
- INDEX (deleted_at)

---

### `personal_access_tokens`
**Purpose:** Laravel Sanctum API tokens

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| tokenable_type | varchar(255) | NOT NULL | Polymorphic type |
| tokenable_id | bigint unsigned | NOT NULL | User ID |
| name | varchar(255) | NOT NULL | Token name |
| token | varchar(64) | NOT NULL, UNIQUE | Hashed token |
| abilities | text | NULLABLE | Token abilities |
| last_used_at | timestamp | NULLABLE | Last usage timestamp |
| expires_at | timestamp | NULLABLE | Expiration timestamp |
| created_at | timestamp | | |
| updated_at | timestamp | | |

---

## Patients

### `patients`
**Purpose:** Store patient information

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| first_name | varchar(255) | NOT NULL | First name |
| last_name | varchar(255) | NOT NULL | Last name |
| date_of_birth | date | NOT NULL | Birth date |
| gender | enum | NOT NULL | 'male', 'female', 'other' |
| blood_type | enum | NULLABLE | 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-' |
| contact_number | varchar(20) | NULLABLE | Phone number |
| email | varchar(255) | NULLABLE | Email address |
| address | text | NULLABLE | Full address |
| emergency_contact_name | varchar(255) | NULLABLE | Emergency contact |
| emergency_contact_number | varchar(20) | NULLABLE | Emergency phone |
| allergies | text | NULLABLE | Known allergies |
| medical_conditions | text | NULLABLE | Existing conditions |
| verification_status | enum | DEFAULT 'pending' | 'pending', 'verified', 'rejected' |
| verification_method | varchar(50) | NULLABLE | Verification method used |
| verified_at | timestamp | NULLABLE | Verification timestamp |
| verified_by | bigint unsigned | NULLABLE, FK | Admin who verified |
| deleted_at | timestamp | NULLABLE | Soft delete timestamp |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (verification_status)
- INDEX (deleted_at)
- FOREIGN KEY (verified_by) REFERENCES users(id)

---

### `patient_parent_links`
**Purpose:** Link patients to parent/guardian accounts

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| patient_id | bigint unsigned | NOT NULL, FK | Patient reference |
| parent_user_id | bigint unsigned | NOT NULL, FK | Parent user reference |
| relationship | varchar(50) | NOT NULL | 'parent', 'guardian', etc. |
| is_primary | boolean | DEFAULT 0 | Primary guardian flag |
| verification_status | enum | DEFAULT 'pending' | 'pending', 'verified', 'rejected' |
| verified_at | timestamp | NULLABLE | Verification timestamp |
| verified_by | bigint unsigned | NULLABLE, FK | Admin who verified |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (patient_id)
- INDEX (parent_user_id)
- FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
- FOREIGN KEY (parent_user_id) REFERENCES users(id) ON DELETE CASCADE
- FOREIGN KEY (verified_by) REFERENCES users(id)

---

## Appointments

### `appointments`
**Purpose:** Manage patient appointments

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| patient_id | bigint unsigned | NOT NULL, FK | Patient reference |
| parent_user_id | bigint unsigned | NULLABLE, FK | Parent who requested |
| appointment_date | datetime | NOT NULL | Appointment datetime |
| status | enum | DEFAULT 'pending' | 'pending', 'approved', 'completed', 'cancelled' |
| reason | text | NOT NULL | Appointment reason |
| notes | text | NULLABLE | Additional notes |
| cancellation_reason | text | NULLABLE | Cancellation reason |
| deleted_at | timestamp | NULLABLE | Soft delete timestamp |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (patient_id)
- INDEX (parent_user_id)
- INDEX (appointment_date)
- INDEX (status)
- INDEX (deleted_at)
- FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
- FOREIGN KEY (parent_user_id) REFERENCES users(id) ON DELETE SET NULL

---

## Medical Records

### `medical_records`
**Purpose:** Store patient medical records

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| patient_id | bigint unsigned | NOT NULL, FK | Patient reference |
| appointment_id | bigint unsigned | NULLABLE, FK | Related appointment |
| record_type | enum | NOT NULL | 'consultation', 'other' |
| notes | text | NOT NULL | Medical notes |
| created_by | bigint unsigned | NOT NULL, FK | Admin who created |
| deleted_at | timestamp | NULLABLE | Soft delete timestamp |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (patient_id)
- INDEX (appointment_id)
- INDEX (record_type)
- INDEX (deleted_at)
- FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
- FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
- FOREIGN KEY (created_by) REFERENCES users(id)

---

### `vaccinations`
**Purpose:** Track patient vaccination records

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| patient_id | bigint unsigned | NOT NULL, FK | Patient reference |
| appointment_id | bigint unsigned | NULLABLE, FK | Related appointment |
| vaccine_name | varchar(255) | NOT NULL | Vaccine name |
| vaccine_type | varchar(100) | NULLABLE | Vaccine type |
| manufacturer | varchar(255) | NULLABLE | Manufacturer |
| batch_number | varchar(100) | NULLABLE | Batch/lot number |
| dose_number | int | NULLABLE | Dose number in series |
| administration_date | date | NOT NULL | Date administered |
| site | varchar(100) | NULLABLE | Injection site |
| route | varchar(100) | NULLABLE | Administration route |
| administered_by | varchar(255) | NULLABLE | Who administered |
| next_dose_due | date | NULLABLE | Next dose date |
| notes | text | NULLABLE | Additional notes |
| created_by | bigint unsigned | NOT NULL, FK | Admin who created |
| deleted_at | timestamp | NULLABLE | Soft delete timestamp |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (patient_id)
- INDEX (appointment_id)
- INDEX (administration_date)
- INDEX (deleted_at)
- FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
- FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
- FOREIGN KEY (created_by) REFERENCES users(id)

---

### `prescriptions`
**Purpose:** Store medication prescriptions

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| patient_id | bigint unsigned | NOT NULL, FK | Patient reference |
| appointment_id | bigint unsigned | NULLABLE, FK | Related appointment |
| medication_name | varchar(255) | NOT NULL | Medication name |
| dosage | varchar(100) | NOT NULL | Dosage |
| frequency | varchar(100) | NOT NULL | Frequency |
| duration | varchar(100) | NULLABLE | Duration |
| quantity | int | NULLABLE | Quantity prescribed |
| instructions | text | NULLABLE | Special instructions |
| prescribed_date | date | NOT NULL | Prescription date |
| prescribed_by | varchar(255) | NULLABLE | Prescribing doctor |
| notes | text | NULLABLE | Additional notes |
| created_by | bigint unsigned | NOT NULL, FK | Admin who created |
| deleted_at | timestamp | NULLABLE | Soft delete timestamp |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (patient_id)
- INDEX (appointment_id)
- INDEX (prescribed_date)
- INDEX (deleted_at)
- FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
- FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
- FOREIGN KEY (created_by) REFERENCES users(id)

---

### `diagnoses`
**Purpose:** Track patient diagnoses

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| patient_id | bigint unsigned | NOT NULL, FK | Patient reference |
| appointment_id | bigint unsigned | NULLABLE, FK | Related appointment |
| diagnosis_code | varchar(50) | NULLABLE | ICD code |
| diagnosis_name | varchar(255) | NOT NULL | Diagnosis name |
| severity | enum | NULLABLE | 'mild', 'moderate', 'severe' |
| status | enum | DEFAULT 'active' | 'active', 'resolved', 'chronic' |
| diagnosed_date | date | NOT NULL | Diagnosis date |
| diagnosed_by | varchar(255) | NULLABLE | Diagnosing doctor |
| notes | text | NULLABLE | Additional notes |
| created_by | bigint unsigned | NOT NULL, FK | Admin who created |
| deleted_at | timestamp | NULLABLE | Soft delete timestamp |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (patient_id)
- INDEX (appointment_id)
- INDEX (status)
- INDEX (deleted_at)
- FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
- FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE
- FOREIGN KEY (created_by) REFERENCES users(id)

---

## NFC Tags

### `nfc_tags`
**Purpose:** Manage NFC tag assignments

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| tag_uid | varchar(255) | NOT NULL, UNIQUE | NFC tag UID |
| patient_id | bigint unsigned | NULLABLE, FK, UNIQUE | Assigned patient |
| is_active | boolean | DEFAULT 1 | Tag status |
| last_scanned_at | timestamp | NULLABLE | Last scan timestamp |
| last_scanned_by | varchar(255) | NULLABLE | Who scanned |
| notes | text | NULLABLE | Additional notes |
| deleted_at | timestamp | NULLABLE | Soft delete timestamp |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- UNIQUE KEY (tag_uid)
- UNIQUE KEY (patient_id)
- INDEX (is_active)
- INDEX (deleted_at)
- FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL

---

## Notifications

### `notifications`
**Purpose:** Store user notifications

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| user_id | bigint unsigned | NOT NULL, FK | User reference |
| type | varchar(255) | NOT NULL | Notification type |
| title | varchar(255) | NOT NULL | Notification title |
| message | text | NOT NULL | Notification message |
| related_type | varchar(255) | NULLABLE | Related model type |
| related_id | bigint unsigned | NULLABLE | Related model ID |
| is_read | boolean | DEFAULT 0 | Read status |
| read_at | timestamp | NULLABLE | Read timestamp |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (user_id)
- INDEX (is_read)
- INDEX (created_at)
- FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE

---

## Audit Logs

### `audit_logs`
**Purpose:** Track all system actions for security

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| user_id | bigint unsigned | NULLABLE, FK | User who performed action |
| action | varchar(255) | NOT NULL | Action performed |
| auditable_type | varchar(255) | NOT NULL | Model type |
| auditable_id | bigint unsigned | NOT NULL | Model ID |
| old_values | json | NULLABLE | Before values |
| new_values | json | NULLABLE | After values |
| ip_address | varchar(45) | NULLABLE | User IP address |
| user_agent | text | NULLABLE | Browser info |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (user_id)
- INDEX (auditable_type, auditable_id)
- INDEX (action)
- INDEX (created_at)
- FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL

---

## Support Tickets

### `tickets`
**Purpose:** Manage support tickets

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| user_id | bigint unsigned | NOT NULL, FK | User who created |
| appointment_id | bigint unsigned | NULLABLE, FK | Related appointment |
| title | varchar(255) | NOT NULL | Ticket title |
| description | text | NOT NULL | Ticket description |
| status | enum | DEFAULT 'open' | 'open', 'in_progress', 'resolved', 'closed' |
| priority | enum | DEFAULT 'medium' | 'low', 'medium', 'high', 'urgent' |
| assigned_to | bigint unsigned | NULLABLE, FK | Assigned admin |
| resolved_at | timestamp | NULLABLE | Resolution timestamp |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (user_id)
- INDEX (appointment_id)
- INDEX (status)
- INDEX (priority)
- INDEX (assigned_to)
- FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
- FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
- FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL

---

### `ticket_replies`
**Purpose:** Store ticket conversation replies

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| ticket_id | bigint unsigned | NOT NULL, FK | Ticket reference |
| user_id | bigint unsigned | NOT NULL, FK | Reply author |
| message | text | NOT NULL | Reply message |
| is_internal | boolean | DEFAULT 0 | Internal note flag |
| created_at | timestamp | | |
| updated_at | timestamp | | |

**Indexes:**
- PRIMARY KEY (id)
- INDEX (ticket_id)
- INDEX (user_id)
- INDEX (created_at)
- FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE
- FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE

---

## System Tables

### `cache`
**Purpose:** Laravel cache storage

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| key | varchar(255) | PK | Cache key |
| value | mediumtext | NOT NULL | Cached value |
| expiration | int | NOT NULL | Expiration timestamp |

---

### `cache_locks`
**Purpose:** Laravel cache locking

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| key | varchar(255) | PK | Lock key |
| owner | varchar(255) | NOT NULL | Lock owner |
| expiration | int | NOT NULL | Lock expiration |

---

### `jobs`
**Purpose:** Laravel queue jobs

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| queue | varchar(255) | NOT NULL | Queue name |
| payload | longtext | NOT NULL | Job payload |
| attempts | tinyint unsigned | NOT NULL | Attempt count |
| reserved_at | int unsigned | NULLABLE | Reserved timestamp |
| available_at | int unsigned | NOT NULL | Available timestamp |
| created_at | int unsigned | NOT NULL | Creation timestamp |

---

### `job_batches`
**Purpose:** Laravel batch jobs

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | varchar(255) | PK | Batch ID |
| name | varchar(255) | NOT NULL | Batch name |
| total_jobs | int | NOT NULL | Total jobs count |
| pending_jobs | int | NOT NULL | Pending jobs count |
| failed_jobs | int | NOT NULL | Failed jobs count |
| failed_job_ids | longtext | NOT NULL | Failed job IDs |
| options | mediumtext | NULLABLE | Batch options |
| cancelled_at | int | NULLABLE | Cancellation timestamp |
| created_at | int | NOT NULL | Creation timestamp |
| finished_at | int | NULLABLE | Completion timestamp |

---

### `failed_jobs`
**Purpose:** Failed queue jobs

| Column | Type | Attributes | Description |
|--------|------|------------|-------------|
| id | bigint unsigned | PK, AI | Primary key |
| uuid | varchar(255) | UNIQUE | Job UUID |
| connection | text | NOT NULL | Connection name |
| queue | text | NOT NULL | Queue name |
| payload | longtext | NOT NULL | Job payload |
| exception | longtext | NOT NULL | Exception details |
| failed_at | timestamp | DEFAULT CURRENT_TIMESTAMP | Failure timestamp |

---

## Relationships

### User Relationships
- **User** → **Patient** (many-to-many via patient_parent_links)
- **User** → **Appointment** (one-to-many, parent who requested)
- **User** → **Notification** (one-to-many)
- **User** → **Ticket** (one-to-many)
- **User** → **Ticket** (one-to-many, assigned tickets)
- **User** → **AuditLog** (one-to-many)

### Patient Relationships
- **Patient** → **User** (many-to-many via patient_parent_links)
- **Patient** → **NfcTag** (one-to-one)
- **Patient** → **Appointment** (one-to-many)
- **Patient** → **MedicalRecord** (one-to-many)
- **Patient** → **Vaccination** (one-to-many)
- **Patient** → **Prescription** (one-to-many)
- **Patient** → **Diagnosis** (one-to-many)

### Appointment Relationships
- **Appointment** → **Patient** (many-to-one)
- **Appointment** → **User** (many-to-one, parent)
- **Appointment** → **MedicalRecord** (one-to-many)
- **Appointment** → **Vaccination** (one-to-many)
- **Appointment** → **Prescription** (one-to-many)
- **Appointment** → **Diagnosis** (one-to-many)
- **Appointment** → **Ticket** (one-to-many)

### Ticket Relationships
- **Ticket** → **User** (many-to-one, creator)
- **Ticket** → **User** (many-to-one, assigned admin)
- **Ticket** → **Appointment** (many-to-one)
- **Ticket** → **TicketReply** (one-to-many)

---

## Notes

### Soft Deletes
The following tables use soft deletes (deleted_at column):
- users
- patients
- appointments
- medical_records
- vaccinations
- prescriptions
- diagnoses
- nfc_tags

### Cascading Deletes
When a patient is deleted:
- All appointments cascade delete
- All medical records cascade delete
- All vaccinations cascade delete
- All prescriptions cascade delete
- All diagnoses cascade delete
- Patient-parent links cascade delete
- NFC tag assignment is set to NULL

### Enums
- **User Role:** admin, parent
- **Patient Gender:** male, female, other
- **Blood Type:** A+, A-, B+, B-, AB+, AB-, O+, O-
- **Verification Status:** pending, verified, rejected
- **Appointment Status:** pending, approved, completed, cancelled
- **Record Type:** consultation, other
- **Diagnosis Severity:** mild, moderate, severe
- **Diagnosis Status:** active, resolved, chronic
- **Ticket Status:** open, in_progress, resolved, closed
- **Ticket Priority:** low, medium, high, urgent

---

**Last Updated:** October 31, 2025  
**Schema Version:** 1.0  
**Total Tables:** 21
