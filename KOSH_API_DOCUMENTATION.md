# Kosh Group Finance Management System - API Documentation

## Overview

A comprehensive financial management system for Kosh groups (small informal lending groups) built with Laravel. Manages members, monthly gatherings, loans, repayments, and provides detailed financial reports.

## System Features

### ✅ Core Features Implemented

1. **Member Management** - Track 12 members with status and join dates
2. **Monthly Meetings** - Record attendance and automatically process contributions
3. **Group Fund** - Central wallet tracking all financial flows
4. **Loan Management** - Issue loans with monthly simple interest rates
5. **Repayment System** - Handle partial/full repayments with interest priority
6. **Transaction Logging** - Track all financial activities
7. **Reports & Analytics** - Member-wise, group-wise, and monthly reports

## Database Schema

### Tables

- `members` - Member information and status
- `meetings` - Monthly meeting records
- `attendances` - Meeting attendance tracking
- `loans` - Active and closed loans
- `repayments` - Repayment history
- `transactions` - All financial transactions
- `group_fund` - Group balance tracking

## API Endpoints

### Base URL

```
http://localhost/api
```

### 1. Member Management

#### Get all members

```
GET /api/members
Response: List of all members
```

#### Get active members only

```
GET /api/active-members
Response: List of active members
```

#### Create a new member

```
POST /api/members
Body: {
  "name": "John Doe",
  "join_date": "2024-04-18",
  "status": "active"
}
```

#### Get member details with stats

```
GET /api/members/{id}
Response: Member profile with:
- Total contributions
- Total fines
- Loans taken
- Interest paid
- Outstanding balance
- Active loans list
- Recent transactions
```

#### Get member statistics

```
GET /api/members/{id}/stats
Response: {
  "total_contribution": 3000,
  "total_fines": 40,
  "loans_taken": 5000,
  "interest_paid": 300,
  "outstanding_balance": 2000,
  "active_loans_count": 1
}
```

#### Update member

```
PUT /api/members/{id}
Body: {
  "name": "Updated Name",
  "status": "inactive"
}
```

#### Deactivate member

```
DELETE /api/members/{id}
```

---

### 2. Meeting Management

#### Get all meetings (past)

```
GET /api/meetings
Response: List of meetings with statistics
```

#### Create a new meeting

```
POST /api/meetings
Body: {
  "meeting_date": "2024-04-20"
}
```

#### Get meeting details

```
GET /api/meetings/{id}
Response: Meeting with attendance list and statistics
```

#### Get upcoming meetings

```
GET /api/upcoming-meetings
Response: Meetings scheduled for next 30 days
```

#### Record attendance for a meeting

```
POST /api/meetings/{id}/attendance
Body: {
  "attendances": [
    {"member_id": 1, "present": true},
    {"member_id": 2, "present": false},
    ...
  ]
}
```

**Note:** If a member is absent, they pay:

- Base contribution: Rs. 150
- Absence fine: Rs. 20
- **Total: Rs. 170**

#### Process contributions

```
POST /api/meetings/{id}/process-contributions
Response: Meeting summary with collections
```

After processing:

- Automatic group fund update
- Transaction records created
- Meeting totals calculated

---

### 3. Loan Management

#### Get all loans

```
GET /api/loans
Response: All active and closed loans
```

#### Issue a new loan

```
POST /api/loans
Body: {
  "member_id": 1,
  "principal": 5000,
  "rate_per_month": 5,
  "loan_date": "2024-04-18"
}
Errors:
- Insufficient group balance (rejected)
- Invalid member (404)
```

#### Get loan details

```
GET /api/loans/{id}
Response: Complete loan information including:
- Principal and remaining principal
- Monthly interest rate
- Accumulated interest
- Total payable amount
- Repayment history
- Days active
```

#### Get member's loans

```
GET /api/members/{memberId}/loans
Response: All loans (active and closed) for member
```

#### Get member's active loans only

```
GET /api/members/{memberId}/active-loans
Response: Only active loans with outstanding balance
```

#### Get group-wide loan report

```
GET /api/loans-report
Response: {
  "total_active_loans": 3,
  "total_closed_loans": 5,
  "total_active_principal": 15000,
  "total_accumulated_interest": 2250,
  "total_outstanding_amt": 17250,
  "total_loans_issued": 50000,
  "total_repayments_received": 35000
}
```

#### Update all loans' interest

```
POST /api/loans/update-interest
Response: All loans updated with current accumulated interest
```

---

### 4. Repayment Management

#### Get all repayments

```
GET /api/repayments
Response: All repayment records ordered by date
```

#### Process a repayment

```
POST /api/repayments
Body: {
  "loan_id": 1,
  "amount": 1000,
  "repayment_date": "2024-04-18"
}
```

**Repayment Priority:**

1. Interest is cleared first
2. Remaining amount goes to principal
3. Loan closes automatically when principal becomes zero

#### Get loan repayment history

```
GET /api/loans/{loanId}/repayments
Response: All repayments for the loan with status breakdown
```

#### Get repayment statistics

```
GET /api/repayments-stats
Response: {
  "total_repayments": 15,
  "total_amount_repaid": 28000,
  "total_interest_repaid": 3000,
  "total_principal_repaid": 25000,
  "average_repayment_amount": 1866.67
}
```

---

### 5. Reports & Analytics

#### Dashboard Summary

```
GET /api/reports/dashboard
Response: Quick overview with key metrics
```

#### Group Summary Report

```
GET /api/reports/group-summary
Response: {
  "group_fund_balance": 8000,
  "member_count": 12,
  "loan_statistics": {...},
  "repayment_statistics": {...}
}
```

#### Monthly Report

```
GET /api/reports/monthly?year=2024&month=4
Response: {
  "month": "April",
  "year": 2024,
  "transactions": {
    "contributions": 1800,
    "fines": 40,
    "loans_issued": 5000,
    "repayments": 2000,
    "interest": 150
  }
}
```

#### Member-wise Report

```
GET /api/reports/member-wise
Response: Array of members with their statistics
- Total contribution
- Total fines
- Loans taken
- Interest paid
- Outstanding balance
```

#### Individual Member Report

```
GET /api/reports/members/{memberId}
Response: Detailed member profile with all transactions and loans
```

#### All Transactions Report

```
GET /api/reports/transactions?limit=100
Response: List of all financial transactions
```

#### Transactions by Type

```
GET /api/reports/transactions-by-type?type=loan_issued
Types: contribution, absent_fine, loan_issued, interest_added, repayment
Response: Filtered transactions with total amount
```

---

### 6. Group Fund

#### Get Current Balance

```
GET /api/group-fund/balance
Response: {
  "balance": 8000,
  "formatted": "Rs. 8,000.00"
}
```

---

## Financial Rules

### Constants

- **Fixed Group Size:** 12 members
- **Monthly Contribution:** Rs. 150 (paid by all members)
- **Absent Fine:** Rs. 20 (paid by absent members)
- **Interest Calculation:** Simple interest only
- **Interest Formula:** `Interest = (Principal × Rate × Time) / 100`

### Contribution Rules

- All members (present and absent) pay Rs. 150 base contribution
- Absent members additionally pay Rs. 20 fine
- Total for absent member: Rs. 170

### Loan Rules

- Loan issued only if group fund has sufficient balance
- Multiple loans per member allowed
- No fixed repayment deadline
- Simple interest only (no compound interest)

### Repayment Priority

1. Interest is cleared first
2. Remaining amount reduces principal
3. Loan closes when principal = 0

---

## Error Handling

All API responses follow this format:

### Success Response

```json
{
  "success": true,
  "message": "Optional message",
  "data": {...}
}
```

### Error Response

```json
{
    "success": false,
    "message": "Error description"
}
```

### Common HTTP Status Codes

- `200` - Success
- `201` - Created
- `400` - Bad Request
- `404` - Not Found
- `422` - Unprocessable Entity
- `500` - Server Error

---

## Quick Start Guide

### 1. Setup

```bash
# Install dependencies
composer install

# Run migrations
php artisan migrate

# Seed initial members
php artisan db:seed --class=MemberSeeder
```

### 2. Create First Meeting

```bash
POST /api/meetings
{
  "meeting_date": "2024-04-20"
}
```

### 3. Record Attendance

```bash
POST /api/meetings/1/attendance
{
  "attendances": [
    {"member_id": 1, "present": true},
    {"member_id": 2, "present": true},
    {"member_id": 3, "present": false},
    ...
  ]
}
```

### 4. Process Contributions

```bash
POST /api/meetings/1/process-contributions
```

### 5. Issue Loan

```bash
POST /api/loans
{
  "member_id": 1,
  "principal": 5000,
  "rate_per_month": 5
}
```

### 6. Process Repayment

```bash
POST /api/repayments
{
  "loan_id": 1,
  "amount": 1500
}
```

### 7. View Reports

```bash
GET /api/reports/dashboard
GET /api/reports/group-summary
GET /api/reports/member-wise
```

---

## Database Initial Data

### 12 Member Seeded Sample Data

Members are automatically seeded with join dates from Jan-Apr 2024:

- Raj Kumar
- Priya Sharma
- Amit Patel
- Neha Singh
- Vikram Gupta
- Anjali Verma
- Suresh Kumar
- Deepa Rao
- Arjun Nair
- Maya Desai
- Rohit Bhatt
- Sonia Kapoor

---

## Services Architecture

### Service Layer Classes

1. **MemberService** - Member operations and statistics
2. **MeetingService** - Meeting and attendance management
3. **LoanService** - Loan issuance and tracking
4. **RepaymentService** - Repayment processing
5. **TransactionService** - Transaction logging and reporting
6. **GroupFundService** - Group balance management

---

## Testing the API

### Using cURL

```bash
# Get all members
curl -X GET http://localhost/api/members

# Create meeting
curl -X POST http://localhost/api/meetings \
  -H "Content-Type: application/json" \
  -d '{"meeting_date":"2024-04-20"}'

# Get dashboard
curl -X GET http://localhost/api/reports/dashboard
```

### Using Postman

1. Import the provided Postman collection
2. Set base URL to `http://localhost`
3. Test each endpoint

---

## Performance Considerations

- Meetings processing updates are transactional
- Loan interest calculations are cached when calculated
- Large reports use pagination (limit: 500 max)
- Database indexes on foreign keys and frequently queried fields

---

## Future Enhancements

1. Mobile/web interface dashboard
2. Notification system for meetings and dues
3. Export to Excel/PDF reports
4. Role-based access control
5. Email notifications
6. SMS reminders
7. Payment gateway integration
8. Advanced analytics and forecasting

---

## Support

For issues or questions, please contact the system administrator.

**System Version:** 1.0  
**Last Updated:** April 2026
