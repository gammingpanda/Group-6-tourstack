# 🗺️ Page Map — TourStack

## URL Structure
All routes use: `public/index.php?page=X&action=Y`

---

## Public Pages (No login required)

| Page | URL | Description |
|------|-----|-------------|
| Home | `?page=home` | Landing page with hero, features, cultural tags |
| Browse Stays | `?page=stays` | Listings with search/filter |
| Stay Detail | `?page=stays&action=show&id=N` | Single stay + booking form |
| Login | `?page=login` | Login form |
| Register | `?page=register` | Registration form |

---

## Guest Pages (Role: guest)

| Page | URL | Description |
|------|-----|-------------|
| My Bookings | `?page=bookings&action=history` | Booking history |
| Book Stay (POST) | `?page=bookings&action=store` | Submit booking |
| Cancel Booking | `?page=bookings&action=cancel&id=N` | Cancel pending booking |

---

## Host Pages (Role: host)

| Page | URL | Description |
|------|-----|-------------|
| Host Dashboard | `?page=host&action=dashboard` | Stats + listings + bookings |
| Create Stay | `?page=stays&action=create` | New stay form |
| Store Stay (POST) | `?page=stays&action=store` | Submit new stay |
| Edit Stay | `?page=stays&action=edit&id=N` | Edit stay form |
| Update Stay (POST) | `?page=stays&action=update` | Save stay edits |
| Delete Stay | `?page=stays&action=delete&id=N` | Delete stay |

---

## Admin Pages (Role: admin)

| Page | URL | Description |
|------|-----|-------------|
| Admin Dashboard | `?page=admin` | Stays overview + audit log |
| Verify Stay | `?page=admin&action=verify&id=N` | Verify a stay |
| Unverify Stay | `?page=admin&action=unverify&id=N` | Unverify a stay |
| All Bookings | `?page=admin&action=bookings` | View/manage bookings |
| All Users | `?page=admin&action=users` | View registered users |

---

## Sitemap (Tree View)

```
/ (Home)
├── /stays (Browse)
│   └── /stays/show/:id (Detail + Book)
├── /login
├── /register
├── /logout
├── [HOST]
│   ├── /host/dashboard
│   ├── /stays/create
│   ├── /stays/edit/:id
│   └── /stays/delete/:id
├── [GUEST]
│   ├── /bookings/history
│   └── /bookings/cancel/:id
└── [ADMIN]
    ├── /admin (Dashboard)
    ├── /admin/verify/:id
    ├── /admin/unverify/:id
    ├── /admin/bookings
    └── /admin/users
```
