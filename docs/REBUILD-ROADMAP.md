# LivePetal Intern rebuild roadmap

Implemented in the rebuild PR: premium public site, founding cohort
showcase, approval provisioning, admin manage, sole super admin,
certificate verify/download, portfolio privacy, verified-edit reset,
six-month plan, course quizzes, presentation slides, honest stats,
reference-only seeding.

Still to do, in order:

1. Rotate the published `APP_KEY` on the server and purge it from Git
   history in a coordinated rewrite. Rotate the cPanel password.
2. Upload `public/videos/founding-cohort.mp4` (compressed, 1.4 MB) with
   the deploy bundle; binary files cannot go through the snapshot push.
3. Confirm founding cohort names/roles beyond Peace and Goodnews, with
   consent, in `config/founding.php`.
4. Seed quiz questions per course in Admin → Manage, then publish.
5. Written LivePetal permission for name/logo/photos/certificates.
6. Free giving-back model only: no monetization/payment suggestion;
   organisation decides any future charging itself.
7. Community chat/DM only after moderation tooling.
8. Deploy: backup, migrate, seed reference data, build assets, verify
   home/courses/community/stories/products/hire/login/register and logs.
9. Hand backend operation to named LivePetal organisation admins
   (see HANDOVER.md); Peace remains sole super admin.
