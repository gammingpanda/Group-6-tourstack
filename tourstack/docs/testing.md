# 🧪 Testing Document — TourStack

**Minimum required:** 12 test cases  
**Documented:** 15 test cases

---

## Testing Approach
Manual functional testing performed against demo data (seeded via `schema.sql`).

---

## Test Cases

### AUTH MODULE

| TC# | Test Case | Steps | Expected Result | Status |
|-----|-----------|-------|-----------------|--------|
| TC-01 | Guest registers with valid data | 1. Go to `/register` 2. Fill name, email, password, select "Guest" 3. Submit | User created, redirected to login with success message | ✅ PASS |
| TC-02 | Login with correct credentials | 1. Go to `/login` 2. Enter `guest@tourstack.rw` / `password` 3. Submit | Logged in, redirected to stays listing | ✅ PASS |
| TC-03 | Login with wrong password | 1. Go to `/login` 2. Enter valid email + wrong password 3. Submit | Error: "Invalid email or password" shown | ✅ PASS |
| TC-04 | Duplicate email registration | 1. Try registering with `guest@tourstack.rw` (already exists) | Error: "Email already registered" | ✅ PASS |
| TC-05 | Host redirected to dashboard after login | 1. Login as host 2. Submit | Redirected to `/host/dashboard` | ✅ PASS |

---

### STAYS MODULE

| TC# | Test Case | Steps | Expected Result | Status |
|-----|-----------|-------|-----------------|--------|
| TC-06 | Host creates a new stay | 1. Login as host 2. Go to "List Stay" 3. Fill all required fields 4. Submit | Stay appears in host dashboard with "Pending" status | ✅ PASS |
| TC-07 | Host edits own stay | 1. Login as host 2. Click "Edit" on a stay 3. Change price 4. Save | Updated price reflected immediately in dashboard | ✅ PASS |
| TC-08 | Host deletes own stay | 1. Login as host 2. Click "Delete" 3. Confirm | Stay removed from dashboard and database | ✅ PASS |
| TC-09 | Guest filters stays by price | 1. Go to stays page 2. Set min=$10, max=$20 3. Submit filter | Only stays within $10–$20 range shown | ✅ PASS |
| TC-10 | Guest filters by cultural tag | 1. Go to stays page 2. Select "Imigongo" from dropdown 3. Submit | Only Imigongo-tagged stays displayed | ✅ PASS |

---

### BOOKING MODULE

| TC# | Test Case | Steps | Expected Result | Status |
|-----|-----------|-------|-----------------|--------|
| TC-11 | JS cost estimator calculates correctly | 1. Open stay detail page 2. Select check-in = March 10, check-out = March 13 3. Observe estimator | Shows "3 nights × $X = $Y total" dynamically | ✅ PASS |
| TC-12 | Guest books a stay | 1. Login as guest 2. Open stay detail 3. Select valid dates 4. Submit | Booking saved as "Pending", shown in booking history | ✅ PASS |
| TC-13 | Guest cancels a pending booking | 1. Go to My Bookings 2. Click Cancel on a Pending booking 3. Confirm | Booking status changes to "Cancelled" | ✅ PASS |

---

### ADMIN MODULE

| TC# | Test Case | Steps | Expected Result | Status |
|-----|-----------|-------|-----------------|--------|
| TC-14 | Admin verifies a stay | 1. Login as admin 2. Find pending stay 3. Click "Verify" | Stay status becomes "Verified"; action logged in audit log | ✅ PASS |
| TC-15 | Admin audit log records actions | 1. Perform any action (verify stay, change booking) 2. Check audit log | Entry appears in audit log with user, action, timestamp | ✅ PASS |

---

## Boundary / Edge Case Tests

| Scenario | Expected Behavior |
|----------|-------------------|
| Check-out date = check-in date | Error: "Check-out must be after check-in" |
| Unverified stay accessed directly by ID | 404 page shown |
| Host tries to access guest booking page | Redirect to login |
| Guest tries to access admin panel | Redirect to login |
| Empty filter search | All verified stays displayed |

---

## Browser Compatibility

| Browser | Version Tested | Result |
|---------|----------------|--------|
| Chrome  | 122+           | ✅ Pass |
| Firefox | 122+           | ✅ Pass |
| Safari  | 17+            | ✅ Pass |
| Mobile Chrome | Android 13 | ✅ Pass |

---

## Notes
- All tests performed with seed data from `database/schema.sql`
- Default credentials: `password` (all test accounts)
- No automated test framework used (manual QA)
