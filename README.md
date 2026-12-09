# 🏷️ TitipKabar

A lightweight, privacy-first lost-and-found web application powered by QR tags. Instead of printing personal phone numbers or social media handles directly onto valuables—exposing owners to spam or doxxing—users generate a unique 6-character QR code tag to attach to everyday items like tumblers, helmets, laptops, or bags.

When a good Samaritan finds a lost item and scans the QR sticker, they are directed to a reporting page showing the owner's custom note (plus an emergency banner if the item is marked as **LOST**). Finders submit the item's drop-off location and their contact info without ever seeing the owner's private details.

---

## ✨ Key Features

- **Privacy-First QR Tags:** Generates unique 6-character alphanumeric item codes (`e.g., A9F21C`) linked to a secure reporting page without exposing the owner's phone number.
- **Cut-Ready Printable Stickers (`stiker.php`):** Built-in `@media print` card layout with cutting guides, ready to save as PDF or print and laminate with clear packing tape for waterproof durability.
- **PIN-Protected Owner Dashboard (`pantau.php`):**
  - Toggle item status live between **SAFE (`AMAN`)** and **LOST (`HILANG`)**.
  - Update custom instructions/reward notes anytime without reprinting the QR sticker.
  - Review incoming finder reports with timestamps.
- **Built-in Security & Anti-Spam (`security.php`):**
  - **PIN Brute-Force Protection:** Rate-limits failed PIN attempts per IP and tag ID (locks for 15 minutes after 5 failed tries) and prevents tag enumeration.
  - **Report Spam Protection:** Combines IP-based rate limiting and hidden honeypot fields to block automated form spam.
- **Lightweight Stack:** Zero heavy frameworks—built with vanilla PHP (PDO), MySQL, and a Neobrutalist / Bento Pop UI.

---

## 🛠️ Tech Stack

- **Backend:** PHP 8.x (PDO with prepared statements)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (Neobrutalist UI), Vanilla JavaScript (`Fetch API`)
- **QR Generation:** QRServer API (`api.qrserver.com`)

---

## 📂 Project Structure

```text
titipkabar/
├── .env                # Database credentials (ignored by Git)
├── .gitattributes      # Enforces LF line endings
├── .gitignore          # Excludes .env and .ratelimit/
├── api.php             # JSON API endpoints (create tag, submit report, update tag)
├── db.php              # Lightweight .env loader & PDO database connection
├── index.php           # Main page to generate new QR tags
├── lapor.php           # Public finder page accessed via QR scan
├── pantau.php          # PIN-protected owner dashboard
├── security.php        # IP rate-limiter & anti-spam helper
└── stiker.php          # Print-ready QR sticker generator
