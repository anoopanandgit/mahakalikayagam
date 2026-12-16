MAHAKALIKA YAGAM 2027 — HOMAM BOOKING / RAZORPAY SETUP
======================================================

WHAT HAS BEEN ADDED
- Each of the eight items in Section 04 now has a "ബുക്ക് ചെയ്യാം" link.
- A dedicated booking page is available for each homam.
- Razorpay order creation and server-side payment signature + captured-payment verification.
- A webhook endpoint to catch captured payments if the devotee closes the checkout before returning.
- A printable devotee receipt showing booking ID, homam, amount paid, devotee details, payment ID and date.
- A temple-authority dashboard showing paid/pending bookings and totals.

IMPORTANT: LIVE PAYMENTS ARE NOT ENABLED YET
The homam fees, Razorpay credentials and hosting database credentials were not supplied.
No fee has been guessed. All eight fees are set to 0 in booking/config.php, so checkout is disabled until each amount is entered.
Never put Razorpay Key Secret in JavaScript or share it in public.

INSTALL ON CPANEL
1. Upload and extract the website ZIP into public_html, preserving all folders.
2. Ensure the hosting supports PHP 8.x, PDO MySQL, cURL, OpenSSL and mbstring.
3. Create a MySQL database and database user in cPanel. Grant the user ALL PRIVILEGES to the database.
4. Open phpMyAdmin, select the database and import booking/schema.sql.
5. Edit booking/config.php:
   - db_host, db_name, db_user, db_pass
   - razorpay_key_id and razorpay_key_secret from the Razorpay dashboard
   - replace razorpay_webhook_secret with a long random secret
   - change admin_password to a strong unique password
   - set each homam amount in whole INR rupees (e.g. 2500 means ₹2,500)
6. In Razorpay Dashboard, configure a webhook URL:
   https://YOUR-DOMAIN/booking/webhook.php
   Subscribe to payment.captured and use the same webhook secret as config.php.
7. Test with Razorpay Test Mode first. Confirm successful payment, failed payment, receipt, dashboard and webhook behaviour.
8. After testing, switch to live Razorpay keys and complete the required Razorpay account activation/KYC.

PAGES
- Booking: /booking/book.php?homam=ashtalakshmi (or the other homam slug)
- Temple admin: /booking/admin.php
- Receipt: /booking/receipt.php?code=BOOKING-CODE
- SQL schema: /booking/schema.sql

HOMAM SLUGS / FEES TO CONFIGURE
- ashtalakshmi — അഷ്ടലക്ഷ്മി ഹോമം
- kalyana-parvathi-swayamvara — കല്യാണ പാർവതി സ്വയംവര ഹോമം
- dhanakarshana — ധനാകർഷണ ഹോമം
- kubera — കുബേര ഹോമം
- karyasiddhi — കാര്യസിദ്ധി പൂജ
- maha-ganapathi — മഹാഗണപതി ഹോമം
- mrityunjaya — മൃത്യുഞ്ജയ ഹവനം
- dhanvantari — ധന്വന്തരി ഹോമം

SECURITY / OPERATIONS
- Payments are marked PAID only after server-side Razorpay verification or a valid signed webhook.
- Admin dashboard is password-protected. Change the placeholder password before deployment.
- Back up the database regularly and restrict access to cPanel/phpMyAdmin.
- Configure HTTPS before accepting live payments.
- The system currently records bookings and provides an admin view; it does not send email/SMS notifications.
- Refunds, cancellation policy, seva eligibility/availability and final ritual schedule should be confirmed and published by temple authorities before opening live bookings.
