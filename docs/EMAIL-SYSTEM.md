# LivePetal Intern email system

## Addresses
- From: `hello@livepetalintern.com.ng` (LivePetal Intern)
- Reply-to/support: `support@livepetalintern.com.ng`
- Also configured: `info@`, `peace@`, `careers@livepetalintern.com.ng`

Set production SMTP in server `.env` only (never commit passwords):
`MAIL_MAILER=smtp`, host/port/username/password from cPanel, `MAIL_FROM_ADDRESS`, `MAIL_REPLY_TO_ADDRESS`.
Verify MX, SPF, DKIM and DMARC at the DNS host before sending. Keep `QUEUE_CONNECTION=database`
and run the queue worker + scheduler cron; otherwise queued mail/digests will not move.

## Templates
Premium forest/emerald/lime/gold/rose layout in `resources/views/emails/`:
welcome, verify-email, reset-password, course-enrolled, course-progress,
quiz-result, certificate, supervisor-approval, weekly-digest, newsletter.
All include support reply guidance; newsletter includes unsubscribe + List-Unsubscribe headers.

## Automations
`App\Services\EmailAutomation` queues deduped mail via `email_automation_logs`.
Triggers: registration welcome, supervisor approval, course enrolment,
25/50/75/100% progress, quiz result, certificate issued, Monday 07:00 Africa/Lagos weekly digest.
Optional categories respect `email_preferences`; verification/reset/approval always send.

## Newsletter
Footer subscribe form, token unsubscribe page, admin `/admin/newsletter`
draft → queue send. `SendNewsletterCampaign` sends only to subscribed readers,
records per-reader deliveries and campaign counts. No campaign sends until an
admin explicitly queues a draft.

## Production checklist (Peace-only steps, 2026-12-24 audit)
DNS checked 2026-12-24: MX, SPF, DKIM (`default._domainkey`) and DMARC
(`p=none`, reports to hello@) are all published. Remaining server steps:
1. In cPanel > Email Accounts, confirm hello/support/info/peace/careers@
   exist and set a strong password for **hello@** (the SMTP login).
2. Server `.env` only (never chat/git): `MAIL_MAILER=smtp`,
   `MAIL_HOST=mail.livepetalintern.com.ng`, `MAIL_PORT=465`,
   `MAIL_SCHEME=smtps` (or port 587 + `MAIL_SCHEME=smtp` if 465 fails),
   `MAIL_USERNAME=hello@livepetalintern.com.ng`, `MAIL_PASSWORD=<hello@ password>`,
   `MAIL_FROM_ADDRESS=hello@livepetalintern.com.ng`,
   `MAIL_REPLY_TO_ADDRESS=support@livepetalintern.com.ng`.
   The From address must match the SMTP login or cPanel may reject/spam-flag it.
3. Clear config cache after editing `.env`, then send a real test:
   register a fresh account (verification mail is sent synchronously) and
   check inbox + spam, and that the headers show DKIM/SPF/DMARC pass.
4. Queue + scheduler: queued automations/newsletter/digests need BOTH
   crons in cPanel > Cron Jobs (adjust the app path):
   `* * * * * cd ~/livepeta && php artisan schedule:run >> /dev/null 2>&1`
   `* * * * * cd ~/livepeta && php artisan queue:work --stop-when-empty --tries=3 >> /dev/null 2>&1`
   If the WAF blocks creating crons, ask the host to whitelist the Cron Jobs
   page or add them; until then set `QUEUE_CONNECTION=sync` so mail sends
   inline instead of silently piling up in the `jobs` table.
5. After 1-2 weeks of clean DMARC reports, raise DMARC `p=none` to
   `p=quarantine`, then `p=reject`.
