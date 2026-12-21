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
