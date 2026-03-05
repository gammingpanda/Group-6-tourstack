# 📖 User Stories — TourStack

Minimum required: **8 user stories** with acceptance criteria.
This document contains **12 user stories**.

---

## US-01: Host Registration
**As a** home-stay host,  
**I want to** create an account with the "Host" role,  
**So that** I can list my property on TourStack.

**Acceptance Criteria:**
- [ ] Registration form requires: name, email, password, role selection
- [ ] Email must be unique in the system
- [ ] Password must be at least 6 characters
- [ ] "Admin" role cannot be self-registered
- [ ] On success, user is redirected to login page with a success message

---

## US-02: Host Creates a Stay Listing
**As a** host,  
**I want to** create a home-stay listing with details and a cultural tag,  
**So that** guests can discover and book my property.

**Acceptance Criteria:**
- [ ] Form requires: title, description, location, price/night, max guests
- [ ] Cultural tag is selectable: Imigongo / volcanic stone / traditional / none
- [ ] New listings are submitted with status "Pending" (not yet visible to guests)
- [ ] Host sees the listing in their dashboard immediately after submission

---

## US-03: Host Edits / Deletes a Listing
**As a** host,  
**I want to** edit or delete my stay listings,  
**So that** I can keep my information up to date.

**Acceptance Criteria:**
- [ ] Host can edit title, description, location, price, cultural tag
- [ ] Host can only edit/delete their own listings (not others')
- [ ] Deletion requires confirmation prompt
- [ ] After deletion, listing no longer appears in host dashboard

---

## US-04: Guest Browses and Filters Stays
**As a** guest,  
**I want to** search and filter available stays by price and cultural tag,  
**So that** I can find a stay that fits my preferences and budget.

**Acceptance Criteria:**
- [ ] Stays list page shows only "verified" stays
- [ ] Filter by: min price, max price, cultural tag
- [ ] Filters apply without full page reload is not required — GET form submission acceptable
- [ ] Empty results show a helpful "no stays found" message with clear filter option

---

## US-05: Guest Views Stay Detail
**As a** guest,  
**I want to** view the full details of a stay,  
**So that** I can decide whether to book it.

**Acceptance Criteria:**
- [ ] Detail page shows: title, description, location, host name, price, max guests, cultural tag
- [ ] Detail page shows a booking form if user is logged in as guest
- [ ] Non-logged-in users see a "login to book" prompt

---

## US-06: Guest Books a Stay (JS Cost Estimator)
**As a** guest,  
**I want to** select check-in and check-out dates and see my total cost before submitting,  
**So that** I know exactly what I'm paying.

**Acceptance Criteria:**
- [ ] Booking form requires: check-in date, check-out date
- [ ] JS estimator updates in real time: nights × price = total shown on screen
- [ ] Check-out must be after check-in (validated client-side and server-side)
- [ ] Submitted booking appears in guest's booking history with "Pending" status
- [ ] A success message confirms booking submission

---

## US-07: Guest Cancels a Pending Booking
**As a** guest,  
**I want to** cancel a pending booking,  
**So that** I can change my plans without contacting the host.

**Acceptance Criteria:**
- [ ] Cancel button is only visible for "Pending" bookings
- [ ] Cancellation requires confirmation
- [ ] After cancellation, status changes to "Cancelled" immediately
- [ ] Guest cannot cancel "Confirmed" or "Cancelled" bookings

---

## US-08: Guest Views Booking History
**As a** guest,  
**I want to** see all my past and current bookings in one place,  
**So that** I can track my travel plans.

**Acceptance Criteria:**
- [ ] Booking history shows: stay title, location, check-in/out, nights, host name, total, status
- [ ] Bookings are sorted by date (newest first)
- [ ] Status badge clearly shows Pending / Confirmed / Cancelled

---

## US-09: Host Views Dashboard Stats
**As a** host,  
**I want to** see my dashboard with key stats about my listings and bookings,  
**So that** I can understand my hosting performance.

**Acceptance Criteria:**
- [ ] Dashboard shows: total stays, verified stays, pending booking requests, estimated revenue
- [ ] All incoming booking requests are listed with guest name, dates, total, and status
- [ ] Stats update dynamically from the database

---

## US-10: Admin Verifies a Stay
**As an** admin,  
**I want to** verify or unverify stay listings submitted by hosts,  
**So that** only quality stays are shown to guests.

**Acceptance Criteria:**
- [ ] Admin dashboard lists all stays with their current status
- [ ] Admin can click "Verify" to change status to "verified"
- [ ] Admin can click "Unverify" to remove a verified stay from public listing
- [ ] Action is logged in the audit log with timestamp and admin name

---

## US-11: Admin Views Audit Log
**As an** admin,  
**I want to** see a log of all important system actions,  
**So that** I can monitor platform activity and detect abuse.

**Acceptance Criteria:**
- [ ] Audit log shows: timestamp, user name, action description, affected entity
- [ ] Log is ordered by most recent first
- [ ] Log captures: logins, stay creation/edit/delete, booking status changes, verify/unverify

---

## US-12: Admin Manages All Bookings
**As an** admin,  
**I want to** view and update the status of any booking,  
**So that** I can resolve disputes or assist in booking management.

**Acceptance Criteria:**
- [ ] Admin bookings view shows all platform bookings with guest, host, stay, dates, total, status
- [ ] Admin can confirm or cancel any booking
- [ ] Status change is recorded in audit log
