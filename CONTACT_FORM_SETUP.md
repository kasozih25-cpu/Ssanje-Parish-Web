# Contact form setup

The form posts to `api/contact.php`, which is included in the Vite build from `public/api/contact.php`. Deploy the contents of `dist` to a web host that runs PHP; Vite's development server and static-only hosts do not execute PHP.

The endpoint uses PHP's `mail()` function. Configure the hosting provider's outgoing mail service and, if required, set `CONTACT_FROM_EMAIL` to a verified email address on the hosted domain. The submitted email is used as `Reply-To`; submissions are sent to `inlugesera@gmail.com` and `kasozih25@mru.ac.ug`. Check the host's mail logs and spam folders when verifying delivery.