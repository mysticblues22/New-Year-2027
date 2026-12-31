MIDNIGHT 2027 — FRIENDS EDITION
================================

WHAT'S INCLUDED
- Shared password gate, before the countdown
- Name/nickname entry for each friend
- Personalised WIB countdown room
- Server-side unlock at 2027-01-01 00:00:00 Asia/Jakarta
- Celebration welcome and seven friendship questions
- Moving "No" button on the friendship renewal question
- Three mystery doors with a random roast / surprise
- Animated friendship meter up to 9999%
- Personalised friendship certificate and final surprise
- Private answer collection and admin dashboard

HOSTINGER DEPLOYMENT
1. Extract the ZIP.
2. Upload the CONTENTS of the midnight-2027 folder to public_html (or a subfolder).
3. Confirm PHP 8+ is enabled and HTTPS is active.
4. Change the shared access code in config.php:
   Generate a hash locally with:
   php -r "echo password_hash('YOUR_NEW_CODE', PASSWORD_DEFAULT), PHP_EOL;"
   Replace ACCESS_CODE_HASH with the generated hash.
5. Change ADMIN_KEY in config.php to a long random private value.
6. Visit the site and test the access flow.
7. Admin responses: https://your-domain.example/admin.php

DEFAULT ACCESS CODE
GALAXY-2027
Change it before sharing with friends.

PERSONALISATION
Each friend enters their own name/nickname after the shared code. The name is used in their countdown welcome and certificate. The saved response record includes their name.

RESPONSES
- Saved only after the friend completes the questions and mystery door.
- Stored in private-data/answers.jsonl.
- Admin dashboard reads those records.
- private-data/.htaccess denies direct web access on Apache/LiteSpeed.
- For stronger isolation, move private-data outside public_html and update save.php/admin.php paths.
- Delete the JSONL file when you no longer need the responses.

TIME AND LOCKING
- Server timezone is set to Asia/Jakarta.
- Server verifies unlock before rendering celebration/game markup and before accepting answer submissions.
- Browser clock is used only to animate countdown display; it cannot unlock the server-protected content.
- At unlock time, visitors on the waiting page reload and receive the celebration.

CUSTOMISING CONTENT
- Questions, roasts, surprises and interactive logic: assets/app.js
- Colours and visual design: assets/style.css
- Greeting copy and server flow: index.php

NOTES
- The first version uses a shared code, not separate individual invite codes.
- The name field is user-entered; no friend list needs to be maintained.
- There is no audio autoplay. Browsers block autoplay in many cases; a music toggle can be added as a user-initiated feature.
- The site requires HTTPS for safe use of session cookies.
