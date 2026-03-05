# 🖼️ Wireframes — TourStack

This folder contains wireframe descriptions for all key pages.
For visual wireframes, see: `wireframes/` (Figma exports or hand-drawn scans)

---

## Desktop Wireframes

### 1. Home Page
```
+--[NAVBAR: Logo | Browse | Login | Register]--+
|                                               |
|  [HERO LEFT]              [HERO RIGHT]        |
|  Badge: 🌋 Musanze        [Card: Imigongo]    |
|  H1: Find Your Perfect    [Card: Volcanic]    |
|      Home-Stay                                |
|  Subtext: skip the lodges...                  |
|  [Browse Stays] [Become a Host]               |
|                                               |
+--[FEATURES: 4-column strip]------------------+
|  🤝 Direct   🏺 Cultural   ✅ Verified   💰  |
+-----------------------------------------------+
|  H2: Explore by Culture                       |
|  [Imigongo] [Volcanic Stone] [Traditional]    |
+--[CTA: Dark Terracotta Banner]--------------+
|  Ready to host? [Register as Host]            |
+--[FOOTER]------------------------------------+
```

### 2. Browse Stays
```
+--[NAVBAR]------------------------------------+
+--[PAGE HEADER: Browse Home-Stays]------------+
+--[FILTER BAR: Min$ | Max$ | Tag | Search]----+
|                                               |
|  [CARD] [CARD] [CARD]                        |
|  [CARD] [CARD] [CARD]                        |
|                                               |
+--[FOOTER]------------------------------------+
```

### 3. Stay Detail + Booking Panel
```
+--[NAVBAR]------------------------------------+
|                                               |
|  [← Back]                                    |
|                                               |
|  [PHOTO - full width, tag overlay]           |
|                                    [STICKY   |
|  H1: Stay Title                    BOOKING   |
|  📍 Location                       PANEL]    |
|  Hosted by Name                    $25/night |
|  [Badges: Guests | Verified | Tag] [Form]    |
|  About this Stay...                [Estimator]|
|                                    [Book Btn] |
+--[FOOTER]------------------------------------+
```

### 4. Host Dashboard
```
+--[NAVBAR]------------------------------------+
|  Host Dashboard                 [+ List Stay] |
+--[STATS: 4 cards]----------------------------+
|  🏠 Total   ✅ Verified   ⏳ Pending   💰 Rev|
+--[MY LISTINGS TABLE]-------------------------+
|  Title | Location | Price | Tag | Status | Edit/Del |
+--[INCOMING BOOKINGS TABLE]------------------+
|  Stay | Guest | Dates | Nights | Total | Status |
+--[FOOTER]------------------------------------+
```

### 5. Admin Dashboard
```
+--[NAVBAR]------------------------------------+
|  Admin Dashboard        [Stays|Bookings|Users]|
+--[STATS: 6 cards]----------------------------+
+--[STAYS TABLE with Verify/Unverify buttons]--+
+--[AUDIT LOG TABLE]---------------------------+
+--[FOOTER]------------------------------------+
```

---

## Mobile Wireframes (≤640px)

- Navbar collapses to hamburger menu ☰
- Hero is single column (visual cards hidden)
- Features strip becomes 2×2 grid
- Stay cards stack to 1 column
- Detail page: booking panel below main content (not sticky)
- Dashboard stats: 2×2 grid
- Tables scroll horizontally
