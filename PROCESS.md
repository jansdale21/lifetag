# LifeTag Pediatric EMR - Complete Workflow Guide

## 📋 **How the System Works: Real-World Scenario**

### **Scenario: Maria brings her 3-year-old son, Juan, to the clinic**

---

## **PHASE 1: BEFORE THE VISIT (Optional - Appointment Booking)**

### **Option A: Parent Books Online**
1. **Parent logs into parent portal** (`localhost:8000/parent/login`)
   - Uses their credentials
   
2. **Books appointment**
   - Goes to "Book Appointment" 
   - Selects which child (if they have multiple)
   - Chooses date & time
   - Selects appointment type (checkup, sick visit, immunization, follow-up)
   - Adds reason/notes
   - Submits

3. **Status: "Pending"**
   - Appointment awaits admin approval

### **Option B: Walk-in (No Appointment)**
- Parent just shows up at clinic
- Admin creates appointment on the spot

---

## **PHASE 2: AT THE CLINIC - CHECK-IN**

### **Step 1: NFC Tag Scan (Kiosk Mode)**
Maria arrives at clinic with Juan:

1. **Kiosk at reception** shows QR code scanner
2. **Admin taps Juan's NFC wristband** on the kiosk device
3. **System instantly identifies**: 
   - Patient: Juan Martinez, 3 years old
   - Parent: Maria Martinez
   - Medical Record #: 001234
   - Last visit: September 15, 2025

4. **Kiosk displays**:
   - Welcome message
   - Today's appointment details
   - Check-in confirmation

### **Step 2: Admin Confirms/Creates Appointment**
Admin in the back office:

1. **Opens admin panel** (`localhost:8000/admin`)
2. **Goes to Appointments**
3. **Two scenarios**:
   
   **If appointment was pre-booked online:**
   - Finds Maria's pending appointment
   - Changes status from "Pending" → "Confirmed"
   - Updates any details if needed
   
   **If walk-in (no appointment):**
   - Clicks "New Appointment"
   - Selects patient (Juan)
   - Sets today's date & time
   - Chooses type (e.g., "sick-visit")
   - Sets status to "Confirmed"
   - Saves

---

## **PHASE 3: WAITING ROOM**

**Status: "Confirmed"**
- Appointment shows in today's schedule
- Juan and Maria wait to be called
- Admin can see all today's appointments in queue

---

## **PHASE 4: IN THE CONSULTATION ROOM**

### **Step 1: Admin Opens Patient Record**
1. Admin goes to **Patients** list
2. Searches or clicks on **Juan Martinez**
3. **Patient detail page opens** showing:
   - Basic info (name, age, DOB)
   - Recent visits history
   - Buttons: New Visit, Visit History, Growth Charts, **Vaccinations**, **Prescriptions**

### **Step 2: Doctor Examines Juan**
Maria explains: *"Juan has had a fever for 2 days, cough, and runny nose"*

Doctor examines Juan:
- Takes temperature: 38.5°C
- Listens to chest: clear
- Checks throat: red and swollen

### **Step 3: Admin Records Visit**
Admin clicks **"New Visit"** button:

**Simple form appears with only essentials:**

1. **Visit Information**
   - Visit Date: Today (auto-filled)
   - Visit Type: Sick Visit

2. **Clinical Notes** (SOAP format simplified):
   - **Chief Complaint**: "Fever for 2 days, up to 38.5°C, with cough and runny nose"
   - **Examination Findings**: "Temp: 38.5°C, HR: 110 bpm, Throat: red and swollen, Lungs: clear"
   - **Diagnosis**: "Viral upper respiratory infection"
   - **Treatment Plan**: "Paracetamol for fever, increase fluids, return if not improving in 3 days"
   - **Additional Notes**: (optional)

3. **Clicks "Save Visit Record"**

✅ **Visit is now saved in Juan's medical history**

---

## **PHASE 5: PRESCRIPTIONS** (If Needed)

Doctor prescribes medication for Juan's fever:

### **Admin Creates Prescription**
1. From Juan's patient page, clicks **"💊 Prescriptions"** button
2. Clicks **"+ New Prescription"**

**Prescription form with template:**

3. **Selects template**: "Fever - Paracetamol (Child)" from dropdown
   - Auto-fills: medication name, dosage, frequency, instructions

4. **Reviews/adjusts**:
   - Medication: Paracetamol ✓
   - Dosage: 10-15mg/kg/dose ✓
   - Frequency: Every 4-6 hours as needed ✓
   - Duration: 3 days ✓
   - Quantity: 1 bottle
   - Instructions: Auto-filled with safety warnings ✓

5. **Prescribed date**: Today (auto-filled)
6. **Prescribed by**: Dr. Santos (automatically set to logged-in admin/pediatrician)

7. **Clicks "Save Prescription"**

### **Print Prescription**
8. System shows prescription details
9. Admin clicks **"🖨️ Print"** button
10. **Professional prescription** prints out:
    - Clinic header
    - Patient info
    - ℞ symbol with medication details
    - Doctor signature line
    - Date

✅ **Maria receives printed prescription to buy medicine**

---

## **PHASE 6: VACCINATIONS** (If It's Immunization Visit)

If Juan is due for vaccines:

### **Admin Records Vaccination**
1. From Juan's patient page, clicks **"💉 Vaccinations"** button
2. Clicks **"+ Record New Vaccination"**

**Vaccination form:**

3. **Selects vaccine**: "MMR" from common vaccines dropdown
   - Auto-fills: Total doses (2), Site (Left Arm)

4. **Fills details**:
   - Manufacturer: Sanofi
   - Batch number: AB-12345
   - Dose number: 1 of 2
   - Date given: Today
   - Next due date: (calculates automatically)
   - Administration site: Left Arm (pre-filled)
   - Administered by: Dr. Santos
   - Adverse reactions: None
   - Notes: (optional)

5. **Clicks "Update Vaccination Record"**

✅ **Vaccination recorded in immunization history**

---

## **PHASE 7: GROWTH TRACKING** (For Checkups)

If it's a well-child visit:

### **Admin Records Growth Data**
1. From Juan's patient page, clicks **"Growth Charts"** button
2. Doctor measures Juan:
   - Weight: 14.5 kg
   - Height: 95 cm
   - Head circumference: 49 cm

3. Admin enters measurements
4. **System automatically**:
   - Calculates percentiles using WHO standards
   - Plots on growth charts
   - Shows if Juan is growing normally

✅ **Growth tracked over time with visual charts**

---

## **PHASE 8: PAYMENT & CHECKOUT**

1. Admin updates appointment status:
   - "Confirmed" → **"Completed"**

2. Admin processes payment (if integrated)
   - Records payment amount
   - Generates receipt

3. **Maria receives**:
   - Printed prescription (if any)
   - Receipt
   - Next appointment reminder (if scheduled)

---

## **PHASE 9: AFTER THE VISIT**

### **Parent Portal Access**
Maria can log into parent portal anytime:

1. **Views Juan's records**:
   - All past visits with dates
   - Diagnoses and treatments
   - Growth charts and percentiles
   - Vaccination history with next due dates
   - Upcoming appointments

2. **Books next appointment** (if needed)

3. **Views all her children** (if she has multiple)

---

## **📊 SYSTEM SUMMARY - What Gets Tracked:**

### **For Each Patient:**
✅ **Personal Info**: Name, DOB, gender, blood type, allergies, parents  
✅ **Visit Records**: Every consultation with SOAP notes  
✅ **Prescriptions**: All medications prescribed  
✅ **Vaccinations**: Complete immunization history  
✅ **Growth Data**: Weight, height, head circumference over time  
✅ **Appointments**: Past and upcoming  
✅ **Medical Records**: Attachments, lab results (if uploaded)

### **For Parents:**
✅ Can view all children's records  
✅ Can book appointments online  
✅ Can view prescriptions and vaccination schedules  
✅ Linked via NFC tags for quick check-in

---

## **🔑 KEY FEATURES THAT MAKE IT EASY:**

1. **NFC Wristband**: Instant patient identification - no typing names
2. **Templates**: Pre-filled prescriptions and visit types - saves time
3. **Auto-calculations**: Growth percentiles, next vaccine due dates
4. **Simple Forms**: Only essential fields - no overwhelming inputs
5. **Print-ready**: Professional prescriptions with one click
6. **Parent Access**: Parents can track everything from home
7. **Complete History**: Everything in one place - no lost records

---

## **🏥 TYPICAL WORKFLOW IN 5 MINUTES:**

| Time | Action |
|------|--------|
| **0:00** | NFC scan at kiosk (5 seconds) |
| **0:05** | Admin confirms appointment (10 seconds) |
| **0:15** | Doctor examines patient (3 minutes) |
| **3:15** | Admin records visit (1 minute) |
| **4:15** | Admin creates prescription with template (30 seconds) |
| **4:45** | Print prescription (5 seconds) |
| **4:50** | Update appointment to completed (10 seconds) |

**Total: Under 5 minutes of admin work** ✨

---

## **👥 USER ROLES**

### **Admin/Pediatrician**
- Full access to all patient records
- Create and manage appointments
- Record visits with SOAP notes
- Issue prescriptions
- Record vaccinations
- Track growth and development
- View analytics and reports

### **Parent**
- View own children's records only
- Book appointments
- View visit history
- See prescriptions and vaccination schedules
- Check growth charts
- Update contact information

---

## **🔒 SECURITY & PRIVACY**

- Each user has separate login credentials
- Parents can only see their own children's data
- NFC tags are encrypted and unique
- All medical data is stored securely
- Audit logs track who accessed what and when
- HIPAA-compliant data handling

---

## **📱 TECHNICAL STACK**

- **Backend**: Laravel 12 (PHP 8.2)
- **Frontend**: Blade templates with Tailwind CSS
- **Database**: MySQL with full schema
- **NFC Integration**: WebNFC API for kiosk mode
- **Charts**: Chart.js for growth visualization
- **Standards**: WHO growth charts, Philippine DOH immunization schedule

---

## **🚀 QUICK START GUIDE**

### **For Clinic Staff:**
1. Log in to admin panel
2. Register new patients with parent information
3. Issue NFC wristbands to patients
4. Accept/confirm appointments
5. Record visits during consultations
6. Issue prescriptions and record vaccinations as needed

### **For Parents:**
1. Receive login credentials from clinic
2. Log in to parent portal
3. Book appointments for your children
4. View medical records anytime
5. Keep NFC wristband/card for quick check-ins

---

## **💡 BEST PRACTICES**

1. **Always record visits immediately** after consultation while details are fresh
2. **Use templates** for common prescriptions to save time
3. **Record vaccinations with batch numbers** for safety tracking
4. **Update growth data** at every well-child visit
5. **Complete appointments** by updating status after checkout
6. **Review patient history** before each visit for context

---

## **📞 SUPPORT**

For technical issues or questions about the system, refer to:
- `README.md` - Installation and setup guide
- `DATABASE_SCHEMA.md` - Database structure reference
- `PROJECT_ROADMAP.md` - Future features and development plans

---

**Last Updated**: November 16, 2025  
**Version**: 1.0  
**System**: LifeTag Pediatric EMR
