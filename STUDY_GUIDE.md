# 📚 Events Registration System - Study Guide

## 🎯 Quick Memorization Guide for Skills Test

### 📊 **TOTAL SCORE: 20 POINTS**

---

## 🗄️ **DATABASE STRUCTURE (3 TABLES)**

### **1. EVENTS TABLE**
```
evCode (PK)    → int      → Event's Code
evName          → text     → Event's Name
evDate          → date     → Event's Date
evVenue         → text     → Event's Venue
evRFee          → decimal  → Event's Registration Fee
```

### **2. PARTICIPANTS TABLE**
```
partID (PK)    → int      → Participant's ID Number
evCode (FK)    → int      → Participant's Event Code
partFName      → text     → Participant's First Name
partLName      → text     → Participant's Last Name
partDRate      → decimal  → Participant's Discount Rate
```

### **3. REGISTRATION TABLE**
```
regCode (PK)   → int      → Registration Code
partID (FK)    → int      → Participant's ID Number
regDate        → date     → Registration Date
regFPaid       → decimal  → Registration Fee Paid (evRFee - partDRate)
regPMode       → text     → Registration Payment Mode (Card or Cash)
```

---

## 📋 **MODULE BREAKDOWN**

### **MODULE 1: Events Management (4 points)**
**Weight: 4 points (1 point each)**

1. ✅ **Add Event** - INSERT INTO events
2. ✅ **Search & Update Event** - SELECT + UPDATE events WHERE evCode
3. ✅ **Search & Delete Event** - DELETE FROM events WHERE evCode
4. ✅ **View Events** - SELECT * FROM events

**Key SQL:**
```sql
-- Add
INSERT INTO events (evName, evDate, evVenue, evRFee) VALUES (...);

-- Update
UPDATE events SET evName=..., evDate=..., evVenue=..., evRFee=... WHERE evCode=...;

-- Delete
DELETE FROM events WHERE evCode=...;

-- View
SELECT * FROM events ORDER BY evCode;
```

---

### **MODULE 2: Participants Management (4 points)**
**Weight: 4 points (1 point each)**

1. ✅ **Add Participant** - INSERT INTO participants
2. ✅ **Search & Update Participant** - SELECT + UPDATE participants WHERE partID
3. ✅ **Search & Delete Participant** - DELETE FROM participants WHERE partID
4. ✅ **View Participants** - SELECT * FROM participants

**Key SQL:**
```sql
-- Add
INSERT INTO participants (evCode, partFName, partLName, partDRate) VALUES (...);

-- Update
UPDATE participants SET evCode=..., partFName=..., partLName=..., partDRate=... WHERE partID=...;

-- Delete
DELETE FROM participants WHERE partID=...;

-- View (with JOIN to show event name)
SELECT p.*, e.evName FROM participants p LEFT JOIN events e ON p.evCode = e.evCode;
```

---

### **MODULE 3: Participant Registration (3 points)**
**Weight: 3 points (1 point each)**

1. ✅ **Register Participant** - INSERT INTO registration
2. ✅ **Compute Fee** - Calculate: `evRFee - (evRFee × partDRate / 100)`
3. ✅ **View Registrations** - SELECT * FROM registration ORDER BY regDate DESC

**Key Formula:**
```
regFPaid = evRFee - (evRFee × partDRate / 100)
```

**Key SQL:**
```sql
-- Register (calculate fee first)
SELECT p.*, e.evRFee FROM participants p JOIN events e ON p.evCode = e.evCode WHERE p.partID = ...;
-- Then calculate: regFPaid = evRFee - (evRFee * partDRate / 100)
INSERT INTO registration (partID, regDate, regFPaid, regPMode) VALUES (...);

-- View (latest to oldest)
SELECT r.*, p.partFName, p.partLName, e.evName 
FROM registration r
JOIN participants p ON r.partID = p.partID
JOIN events e ON p.evCode = e.evCode
ORDER BY r.regDate DESC, r.regCode DESC;
```

---

### **MODULE 4: Events Registration Monitoring (9 points)**
**Weight: 9 points**

1. ✅ **Filter by Event Name** (1 point)
2. ✅ **Display Columns** (4 points):
   - Event's Name [h]
   - Participant's Full Name
   - Registration Date
   - Registration Fee Paid
3. ✅ **Aggregate Functions** (4 points):
   - `count()` for # of records (1 point)
   - `sum()` for Total Registration Fees Paid (1 point)
   - `(count × evRFee) - sum` for Total Discounts (2 points)

**Key SQL:**
```sql
-- Filter and Display
SELECT 
    e.evName AS 'Event Name',
    CONCAT(p.partFName, ' ', p.partLName) AS 'Participant Full Name',
    r.regDate AS 'Registration Date',
    r.regFPaid AS 'Registration Fee Paid'
FROM registration r
JOIN participants p ON r.partID = p.partID
JOIN events e ON p.evCode = e.evCode
WHERE e.evName = '...'
ORDER BY r.regDate DESC;

-- Aggregates
SELECT 
    COUNT(*) AS record_count,
    SUM(r.regFPaid) AS total_fees_paid,
    e.evRFee
FROM registration r
JOIN participants p ON r.partID = p.partID
JOIN events e ON p.evCode = e.evCode
WHERE e.evName = '...';

-- Total Discounts Formula
total_discounts = (record_count × evRFee) - total_fees_paid
```

---

## 🔑 **KEY FORMULAS TO MEMORIZE**

### **1. Registration Fee Calculation**
```
regFPaid = evRFee - (evRFee × partDRate / 100)
```
**Example:** If evRFee = 500, partDRate = 10%
- Discount = 500 × 10 / 100 = 50
- regFPaid = 500 - 50 = 450

### **2. Total Discounts Calculation**
```
Total Discounts = (count × evRFee) - sum(regFPaid)
```
**Example:** If 3 registrations, evRFee = 500, total paid = 1350
- Total Discounts = (3 × 500) - 1350 = 1500 - 1350 = 150

---

## 📝 **PHP PATTERNS TO REMEMBER**

### **Database Connection**
```php
require_once '../config/db_connection.php';
// $conn is available after this
```

### **Form Handling Pattern**
```php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action == 'add') {
            // INSERT query
        }
        if ($action == 'update') {
            // UPDATE query
        }
        if ($action == 'delete') {
            // DELETE query
        }
    }
}
```

### **Query Execution**
```php
$sql = "SELECT * FROM table WHERE condition";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
```

---

## 🎯 **QUICK CHECKLIST**

Before submitting, verify:

- [ ] All 4 modules are accessible
- [ ] Events Management: Add, Update, Delete, View work
- [ ] Participants Management: Add, Update, Delete, View work
- [ ] Registration: Register, Calculate Fee, View Records work
- [ ] Monitoring: Filter works, displays 4 columns, shows 3 aggregates
- [ ] Database has all 3 tables with correct structure
- [ ] Foreign keys are properly set
- [ ] All forms validate required fields
- [ ] Registration fee calculation is correct
- [ ] Monitoring shows latest to oldest records

---

## 💡 **MEMORIZATION TIPS**

1. **Remember the 3 tables:** Events, Participants, Registration
2. **Remember the 4 modules:** Events (4pts), Participants (4pts), Registration (3pts), Monitoring (9pts)
3. **Key formula:** regFPaid = evRFee - discount
4. **Monitoring aggregates:** count(), sum(), (count×fee)-sum
5. **Always use JOINs** when displaying related data
6. **Order by DESC** for latest records first

---

## 🚀 **SETUP INSTRUCTIONS**

1. **Import Database:**
   - Open phpMyAdmin
   - Import `sql/database_setup.sql`
   - Or run the SQL commands manually

2. **Configure Connection:**
   - Check `config/db_connection.php`
   - Default XAMPP: username="root", password=""

3. **Access System:**
   - Open `http://localhost/Event/index.php`
   - Navigate through modules

---

**Good luck on your skills test! 🎉**

