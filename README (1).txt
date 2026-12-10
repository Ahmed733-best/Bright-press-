BRIGHTPRESS — RENDER DEPLOYMENT (PHP + POSTGRESQL)
==================================================

This version is adapted for Render Docker hosting and a PostgreSQL database.

1) Create a free PostgreSQL project at https://neon.com/ (or use another PostgreSQL provider).
2) In the provider's SQL editor, run the complete contents of db.sql once.
3) Copy its PostgreSQL connection string (DATABASE_URL). Keep it private.
4) Upload the CONTENTS of this folder to the root of your GitHub repository. Do not upload config.php or credentials.
5) In Render, choose New > Web Service, connect your GitHub repository, and select Docker as runtime.
6) Choose the Free instance for testing. Render detects the Dockerfile automatically.
7) In Render Environment, add:
   DATABASE_URL = your private PostgreSQL connection string
   SITE_NAME = BrightPress
   SITE_TAGLINE = Stories, ideas and useful knowledge
   BASE_URL = https://YOUR-SERVICE.onrender.com
   ADSENSE_CLIENT = (optional publisher ID)
   ADSENSE_SLOT = (optional ad slot ID)
8) Deploy. After it is live, visit https://YOUR-SERVICE.onrender.com/setup_admin.php once.
9) Create a strong admin username and password (12+ characters). Then remove setup_admin.php from GitHub and commit the deletion; redeploy.
10) Sign in at /admin/login.php.

IMPORTANT FREE-TIER LIMITATIONS
- Render free web services sleep after 15 minutes idle and can take about a minute to wake.
- Render free services have an ephemeral filesystem. This version uses image URLs for cover images rather than local file uploads, so uploaded cover files are not lost.
- Keep the database connection string secret. Never commit it to GitHub.
- Neon Free currently has monthly compute and storage limits; check its current plan limits. Render Free Postgres expires after 30 days, so this guide uses an external PostgreSQL provider instead.
- Free hosting is for testing/early projects, not guaranteed production uptime.

ADSENSE
Adding the publisher ID and ad slot only inserts ad code; it does not guarantee AdSense approval or ads serving. Add About, Contact, Privacy Policy and Disclaimer pages, publish original helpful content, and complete Google's site review.
