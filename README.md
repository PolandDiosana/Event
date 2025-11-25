# 🎉 Events Registration System

A complete Events Registration System built with HTML, CSS, PHP, and MySQL for Capstone Project 2 Skills Test.

## 📁 Project Structure

```
Event/
├── index.php                          # Main navigation page
├── config/
│   └── db_connection.php             # Database connection file
├── modules/
│   ├── events_management.php         # Events Management (4 points)
│   ├── participants_management.php   # Participants Management (4 points)
│   ├── participant_registration.php  # Participant Registration (3 points)
│   └── events_registration_monitoring.php # Monitoring (9 points)
├── css/
│   └── style.css                     # Main stylesheet
├── sql/
│   └── database_setup.sql            # Database setup script
├── README.md                         # This file
└── STUDY_GUIDE.md                    # Study guide for memorization
```

## 🚀 Setup Instructions

### Step 1: Setup Database
1. Open **phpMyAdmin** (http://localhost/phpmyadmin)
2. Click on **Import** tab
3. Select `sql/database_setup.sql`
4. Click **Go** to import

**OR** manually run the SQL commands in phpMyAdmin SQL tab.

### Step 2: Configure Database Connection
1. Open `config/db_connection.php`
2. Verify these settings (default XAMPP):
   ```php
   $host = "localhost";
   $username = "root";
   $password = "";  // Empty for XAMPP
   $database = "events_registration_db";
   ```

### Step 3: Access the System
1. Open your browser
2. Navigate to: `http://localhost/Event/index.php`
3. You should see the main navigation page

## 📊 System Modules

### 1. Events Management (4 points)
- ✅ Add Event
- ✅ Search & Update Event
- ✅ Search & Delete Event
- ✅ View All Events

### 2. Participants Management (4 points)
- ✅ Add Participant
- ✅ Search & Update Participant
- ✅ Search & Delete Participant
- ✅ View All Participants

### 3. Participant Registration (3 points)
- ✅ Register Participant to Event
- ✅ Compute Registration Fee (with discount)
- ✅ View Registration Records (latest to oldest)

### 4. Events Registration Monitoring (9 points)
- ✅ Filter by Event Name
- ✅ Display: Event Name, Participant Full Name, Registration Date, Fee Paid
- ✅ Aggregate Functions: count(), sum(), total discounts calculation

## 🗄️ Database Tables

### Events Table
- `evCode` (PK) - Event Code
- `evName` - Event Name
- `evDate` - Event Date
- `evVenue` - Venue
- `evRFee` - Registration Fee

### Participants Table
- `partID` (PK) - Participant ID
- `evCode` (FK) - Event Code
- `partFName` - First Name
- `partLName` - Last Name
- `partDRate` - Discount Rate (%)

### Registration Table
- `regCode` (PK) - Registration Code
- `partID` (FK) - Participant ID
- `regDate` - Registration Date
- `regFPaid` - Fee Paid
- `regPMode` - Payment Mode (Card/Cash)

## 🔑 Key Formulas

### Registration Fee Calculation
```
regFPaid = evRFee - (evRFee × partDRate / 100)
```

### Total Discounts Calculation
```
Total Discounts = (count × evRFee) - sum(regFPaid)
```

## 📚 Study Guide

See `STUDY_GUIDE.md` for a complete memorization guide with:
- Database structure
- SQL queries for each module
- Key formulas
- Quick checklist
- Memorization tips

## 🛠️ Technologies Used

- **Frontend:** HTML5, CSS3
- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Server:** XAMPP (Apache + MySQL)

## 📝 Notes

- All forms include validation
- Foreign key relationships are properly set
- Records are displayed in user-friendly tables
- System includes sample data for testing
- Responsive design for different screen sizes

## 🎯 Total Points: 20

- Events Management: 4 points
- Participants Management: 4 points
- Participant Registration: 3 points
- Events Registration Monitoring: 9 points

---

**Good luck on your skills test! 🎉**

