# Clinical Workflow Improvements Tracker

## Goal
Upgrade LifeTag to meet real clinical pediatric practice standards by integrating disconnected workflows into the unified visit form.

---

## Tasks

### ✅ PRIORITY 1: Integrate Vaccinations INTO Visit Form
**Status:** ✅ COMPLETED

**Changes Required:**
- [x] Add vaccinations section to visit create form (repeater for multiple vaccines)
- [x] Update VisitController to handle vaccination data (create vaccination records during visit)
- [x] Link vaccinations to visit_id for full context
- [x] Support inventory deduction for vaccines
- [x] Update visit show/timeline to display vaccines inline

**Implementation Details:**
- Created migration to add `visit_id` foreign key to `vaccinations` table
- Updated `Vaccination` model to include `visit_id` in fillable and added `visit()` relationship
- Updated `Visit` model to add `vaccinations()` hasMany relationship
- Modified `VisitController::create()` to pass common vaccines, administrators, and vaccine inventory
- Enhanced `VisitController::store()` to:
  * Validate vaccination array data
  * Create vaccination records linked to visit
  * Auto-calculate next due dates based on dose number
  * Auto-deduct from inventory and log movements
- Added dynamic vaccination form section with JavaScript
  * "Add Vaccine" button creates repeater entries
  * Auto-fills total doses and administration site based on vaccine selection
  * Links to inventory for auto-deduction
  * Tracks batch numbers, adverse reactions, notes
- Updated patient show page timeline to display vaccines inline with purple badges
- Updated `PatientController::show()` to eager load visits with vaccinations

**Benefits:**
- ✅ One form captures complete visit (vitals + growth + diagnosis + vaccines)
- ✅ Vaccination tied to visit context (not orphaned)
- ✅ Can administer multiple vaccines in one visit
- ✅ Auto-deduct from inventory with movement logging
- ✅ Next due date auto-calculated
- ✅ Inline display in timeline (no separate page needed)

---

### ✅ PRIORITY 2: Add Structured Prescriptions Section
**Status:** ✅ COMPLETED

**Changes Required:**
- [x] Create prescriptions table migration (visit_id, medication, dosage, frequency, duration, quantity)
- [x] Add prescriptions section to visit form (repeater for multiple medications)
- [x] Update VisitController to save prescription records
- [x] Link prescriptions to inventory for auto-deduction
- [x] Display prescriptions in visit timeline

**Implementation Details:**
- Prescriptions table already existed in database with comprehensive schema
- Updated `Prescription` model:
  * Updated fillable to match migration (medication_name, generic_name, form, strength, route, dosage, frequency, duration_days, timing, quantity, unit, refills, indication, warnings, start_date, end_date, is_active, inventory_item_id)
  * Added `visit()`, `prescriber()`, and `inventoryItem()` relationships
  * Updated casts for dates, booleans, and integers
- Updated `Visit` model to add `prescriptions()` hasMany relationship
- Modified `VisitController::create()` to pass medicine inventory
- Enhanced `VisitController::store()` to:
  * Validate prescription array data (medication info, dosage, frequency, duration, quantity, inventory link)
  * Create prescription records linked to visit
  * Auto-calculate end_date based on start_date + duration_days
  * Auto-deduct from inventory and log movements (by quantity, not just 1 unit)
- Added dynamic prescription form section with JavaScript
  * "Add Medication" button creates repeater entries
  * Comprehensive form fields: medication name, generic name, form (dropdown: tablet/syrup/etc), strength, dosage, frequency (dropdown: BID/TID/etc), duration, timing (dropdown: before meals/after/etc), quantity to dispense, unit
  * Links to medicine inventory for auto-deduction
  * Special instructions field
- Updated patient show page timeline to display prescriptions inline with pink badges (showing medication name, strength, duration)
- Updated `PatientController::show()` and `VisitController::show()` to eager load prescriptions

**Benefits:**
- ✅ Structured medication tracking (not just free-text in treatment plan)
- ✅ Parents see exact prescriptions with dosing details
- ✅ Auto-deduct from medicine inventory with movement logging
- ✅ Track dispensing history per patient
- ✅ Medication reconciliation possible
- ✅ Inline display in timeline (medication + strength + duration visible at a glance)
- ✅ Supports comprehensive dosing instructions (timing, route, special instructions)

---

### ✅ PRIORITY 3: Quick Follow-up Appointment Booking
**Status:** ✅ COMPLETED

**Changes Required:**
- [x] Add follow-up checkbox and fields to visit form
- [x] Update VisitController to create appointment if checkbox selected
- [x] Link appointment to visit (source_visit_id)
- [x] Display follow-up status in visit timeline

**Implementation Details:**
- Created migration to add `source_visit_id` foreign key to `appointments` table
- Updated `Appointment` model to add `source_visit_id` to fillable and added `sourceVisit()` relationship
- Updated `Visit` model to add `followUpAppointment()` hasMany relationship
- Enhanced `VisitController::store()` to:
  * Validate follow-up appointment data (schedule_followup checkbox, followup_date, followup_time, followup_reason)
  * Create appointment linked to visit via source_visit_id
  * Auto-approve follow-up appointments (status: 'approved')
  * Add note indicating origin visit
- Added follow-up appointment section to visit form
  * Checkbox to enable follow-up scheduling
  * Conditional fields (date, time, reason) shown only when checked
  * Quick schedule buttons: "1 Week", "1 Month", "3 Months" for fast date selection
  * JavaScript toggle to show/hide fields
  * Auto-calculates dates based on visit date + days
  * Attractive gradient background (teal/cyan) to make it visually distinct

**Benefits:**
- ✅ One-click appointment creation during visit (no separate navigation needed)
- ✅ Appointments tied to source visit (referral tracking enabled)
- ✅ Quick date selection buttons reduce data entry time
- ✅ Auto-approved appointments (no pending status for follow-ups)
- ✅ Won't forget to schedule (prompted during visit recording)
- ✅ Full context preserved (which visit triggered the follow-up)
- ✅ Automatic appointment reminders will work (if configured)

---

### ✅ PRIORITY 4: Context-Aware Validation
**Status:** ✅ Completed

**Changes Required:**
- [x] Add JavaScript validation for visit type context
- [x] Warn if sick visit without temperature
- [x] Warn if infant checkup without growth measurements
- [x] Warn if vaccination visit without vaccines
- [x] Add soft warnings (not blocking, just alerts)
- [x] Implement real-time validation (non-blocking feedback)
- [x] Add confirmation dialog before submission with warnings

**Implementation Details:**
- **Form Submit Validation:** validateVisitForm() runs on submit, checks visit type, shows warnings, requires confirmation if issues found
- **Visit-Type Specific Rules:**
  - Sick visit: Warns if temperature missing, if "fever" in complaint without temp, if no diagnosis
  - Checkup: Warns if infant (<2 years) missing weight/height, if young child (<5 years) missing weight
  - Vaccination: Warns if no vaccines recorded
- **Symptom-Based Rules:**
  - Respiratory complaints: Warns if no respiratory rate or oxygen saturation
  - Medications prescribed: Warns if no diagnosis documented
- **Real-Time Warnings:** Non-blocking suggestions appear as user fills form (triggered on field blur and visit type change)
- **UX:** Yellow warning theme (not error red), clear message "These are warnings, not errors", smooth scroll to alerts, confirmation dialog before submission if warnings exist

**Benefits:**
- ✅ Reduces missing critical data
- ✅ Context-aware prompts (visit type determines what's expected)
- ✅ Improves documentation quality
- ✅ Flexible workflow (warnings don't block, just advise)
- ✅ Real-time feedback (see suggestions as you work)
- ✅ Clinical best practices enforced softly
- Maintains flexibility (warnings, not errors)

---

### ⏳ PRIORITY 5: Chief Complaint & Diagnosis Templates (Future)
**Status:** 🔲 Not Started (Lower Priority)

**Changes Required:**
- [ ] Create chief complaints enum/table with common pediatric complaints
- [ ] Create diagnosis templates table with ICD-10 codes
- [ ] Add dropdowns with autocomplete (keep free-text option)
- [ ] Enable reporting/analytics by diagnosis code

**Benefits:**
- Consistent documentation
- Pattern analysis (e.g., flu cases this month)
- Insurance billing support
- Clinical decision support

---

## Progress Summary
- **Completed:** 4/5 (Priority 1: Vaccinations ✅, Priority 2: Prescriptions ✅, Priority 3: Follow-up Appointments ✅, Priority 4: Context-Aware Validation ✅)
- **In Progress:** 0/5
- **Not Started:** 1/5 (Priority 5: Templates - Low Priority)
- **Overall:** 80%

**System Grade:** A (Clinical standard achieved - only missing optional templates feature)

---

## Notes
- All changes maintain backward compatibility
- Existing visit records unaffected
- Keep flexibility (optional fields, free-text alternatives)
- Follow Laravel 12 conventions
- Run Pint formatting after each change
- Test each priority before moving to next
