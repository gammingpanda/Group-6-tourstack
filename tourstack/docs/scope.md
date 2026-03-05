# 📦 Scope & Non-Functional Requirements — TourStack

## Project Scope

### In Scope
| Feature | Description |
|---------|-------------|
| Authentication | Login, Register, Logout for 3 roles |
| Stay CRUD | Host can create, read, update, delete listings |
| Booking Workflow | Guest books → Pending → Confirmed / Cancelled |
| Search & Filter | By price range and cultural tag |
| JS Cost Estimator | Real-time nights × price calculation |
| Guest History | Guest views all bookings with statuses |
| Host Dashboard | Stats: stays, pending, revenue |
| Admin Panel | Verify/unverify stays, view all bookings, user list |
| Audit Log | Log of key platform actions |
| Responsive UI | Mobile + Desktop layouts |
| MVC Architecture | PHP MVC with clean routing |
| MySQL Database | With prepared statements |

### Out of Scope
- Real-time messaging (WebSocket / chat)
- Payment gateway (Stripe / MTN Mobile Money)
- Email notifications (SMTP)
- File/image upload (photo URL used instead)
- Map/geo features
- Review and rating system
- Multi-language support (Kinyarwanda / English)
- REST API

---

## Non-Functional Requirements

### Performance
- Page load time should be under 3 seconds on standard connection
- Database queries should use indexed foreign keys for fast lookup
- Images are loaded from external URLs (no server-side upload processing)

### Security
- All user inputs are sanitized using `htmlspecialchars()` and `trim()`
- All database writes use MySQLi prepared statements to prevent SQL injection
- Passwords are hashed using `password_hash()` with `PASSWORD_BCRYPT`
- Role-based access control enforced on every protected route
- Sessions are used for state management (no JWT in this version)

### Usability
- All key actions require no more than 3 clicks
- Flash messages confirm every successful action and every error
- Forms show validation errors clearly
- Mobile responsive down to 320px screen width

### Reliability
- Database schema includes appropriate foreign keys with ON DELETE CASCADE
- Invalid routes return a 404 page gracefully
- Booking cancellation only allowed for "Pending" status (business rule enforced)

### Maintainability
- MVC folder structure separates concerns clearly
- Reusable header/footer partials
- CSS uses variables for all theme colors
- Comments in all PHP controllers and models

### Accessibility
- Semantic HTML5 elements (`nav`, `main`, `footer`, `section`)
- Labels associated with all form inputs
- Color contrast meets WCAG AA standard
- Interactive elements keyboard-navigable
