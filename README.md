# Hal Shayne — Property Sale Website

A clean, mobile-responsive property listing website with a PHP-protected document dataroom. Designed for deployment on Namecheap Stellar shared hosting (PHP 8.x).

Live site: [www.halshayne.com](http://www.halshayne.com)

---

## File Structure

```
halshayne/
├── index.html                  # Main property page
├── assets/
│   ├── css/
│   │   └── style.css           # Full site stylesheet (responsive)
│   ├── js/
│   │   └── gallery.js          # Vanilla JS lightbox gallery
│   ├── photos/                 # Property images (photo-01.jpg … photo-N.jpg)
│   └── video/
│       └── property.mp4        # Self-hosted property tour video
└── dataroom/
    ├── index.php               # Login page
    ├── auth.php                # Session authentication handler
    ├── dashboard.php           # Protected document listing
    ├── download.php            # Secure file download (session-gated)
    ├── logout.php              # Destroys session
    ├── .htaccess               # Blocks directory listing
    └── docs/
        ├── .htaccess           # Blocks ALL direct web access to docs
        └── *.pdf / *.*         # Drop documents here
```

---

## Features

- **Photo gallery** — responsive grid with fullscreen lightbox, keyboard navigation, and touch swipe support
- **Self-hosted video** — HTML5 `<video>` player with poster image
- **Secure dataroom** — PHP session-based login, HMAC-SHA256 password verification, timing-safe comparison, 2-hour session timeout
- **Document security** — files in `docs/` are blocked from direct URL access via `.htaccess`; all downloads go through `download.php` which enforces the session check
- **Mobile-first** — fully responsive at all screen sizes

---

## Adding Content

### Photos
Name files `photo-01.jpg`, `photo-02.jpg`, etc. and upload to `assets/photos/`.
Update the `<img>` tags in `index.html` if you have more or fewer than 10 photos.

### Video
Upload your video file as `assets/video/property.mp4`.

### Dataroom documents
Drop PDF (or any) files into `dataroom/docs/`. The dashboard auto-scans the folder — no code changes needed.

---

## Deployment (Namecheap Stellar via FTP)

1. Connect to FTP using your Namecheap cPanel FTP credentials
2. Upload the entire contents of this folder to `public_html/`
3. Verify `dataroom/docs/` directory permissions are set to `750`
4. Browse to `www.halshayne.com` to confirm the site is live

---

## Dataroom Password

The dataroom login password is managed in `dataroom/auth.php`.

To change the password:
1. Compute a new HMAC-SHA256 hash:
   ```php
   echo hash_hmac('sha256', 'YOUR_NEW_PASSWORD', 'hs_dr_salt_8f3k2p');
   ```
   Or in Python:
   ```python
   import hmac, hashlib
   print(hmac.new(b'hs_dr_salt_8f3k2p', b'YOUR_NEW_PASSWORD', hashlib.sha256).hexdigest())
   ```
2. Replace the `DATAROOM_HASH` constant in `auth.php` with the new hash.

---

## Customising Property Details

Edit `index.html` to update:
- Property address and asking price (header)
- Bedroom / bathroom / sqft / acres stats (stats bar)
- Description text and feature bullet points
- Contact email address (description aside and footer)
