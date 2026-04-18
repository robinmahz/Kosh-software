Kosh Group Finance Management System

1. Overview

The system is designed to manage financial activities of a small group (“Kosh”) consisting of 12 members. The group meets monthly, contributes fixed savings, issues loans internally, and tracks repayments with simple interest.

The goal is to eliminate manual bookkeeping errors and provide clear, transparent tracking of all transactions.

2. Core Features
   2.1 Member Management
   Maintain list of all 12 members
   Each member should have:
   Unique ID
   Name
   Join date
   Status (active/inactive)
   2.2 Monthly Gathering & Contributions
   Record monthly meeting
   For each meeting:
   Date
   Attendance of all members
   Automatically:
   Add Rs. 150 contribution per present member
   Add Rs. 20 absent fine for absent members
   Rules:
   Contribution is mandatory for ALL members (both present and absent)
   Absent members: pay base contribution (Rs. 150) + absence fine (Rs. 20) = Rs. 170 total
   Present members: pay Rs. 150 contribution only
   2.3 Wallet / Group Fund
   Maintain total group balance
   Balance updates from:
   Contributions
   Absence fines
   Loan repayments
   Balance decreases when:
   Loans are issued
   2.4 Loan Management
   Loan Creation
   Any member can request a loan
   Record:
   Member ID
   Principal amount
   Monthly interest rate (%)
   Loan start date
   Rules:
   Loan is given from group fund
   No fixed repayment deadline
   2.5 Interest Calculation
   Rules:
   Interest is simple interest
   Calculated monthly
   Formula:
   Interest = Principal × Rate × Time
   NO compound interest
   Interest is calculated only on principal
   Not on previously accumulated interest
   Behavior:
   Interest accumulates every month until repayment
   System should track:
   Total interest due
   Total payable amount
   2.6 Repayment System
   Member can repay:
   Partial amount OR
   Full amount anytime
   Repayment Priority:
   Interest is cleared first
   Remaining goes to principal
   After repayment:
   Update:
   Remaining principal
   Remaining interest
   If principal = 0 → Loan closed
   2.7 Transaction Logging

Every financial action must be recorded:

Types of transactions:
Contribution
Absent fine
Loan issued
Interest added
Repayment
Each transaction should include:
Transaction ID
Date
Member (if applicable)
Type
Amount
Description
2.8 Reports & Insights
Member-wise:
Total contribution
Total fines
Loan taken
Interest paid
Outstanding balance
Group-wise:
Total fund balance
Active loans
Total interest earned
Monthly report:
Contributions collected
Fines collected
Loans issued
Repayments received

3. Constraints & Rules
   Fixed group size: 12 members
   Monthly contribution: Rs. 150
   Absent fine: Rs. 20
   Interest type: Simple only
   No loan duration limit
   No interest on interest

4. Edge Cases
   Member repays partially multiple times
   Member misses multiple meetings
   Loan spans many months
   Multiple loans per member: YES, allowed. A member can have multiple active loans simultaneously
   Insufficient group balance for loan: Loan request is REJECTED

5. Optional Features (Future Enhancements)
   Mobile/web app interface
   Notifications for meetings or dues
   Export to Excel/PDF
   Role-based access (admin/treasurer)
   Dashboard with charts

6. Suggested Tech Approach (Optional)

Since you’re already using Laravel + MySQL:

Backend: Laravel (API or full app)
Database: MySQL
Admin UI: FilamentPHP (perfect for this use case)
Tables:
members
meetings
attendances
transactions
loans
repayments
