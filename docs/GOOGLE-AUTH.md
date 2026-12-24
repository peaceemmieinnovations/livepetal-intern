# Google sign-in setup

Free giving-back platform; Google is only an identity provider.

1. In Google Cloud Console, configure OAuth consent screen (External), app name **LivePetal Intern**, support email `hello@livepetalintern.com.ng`, authorised domain `livepetalintern.com.ng`.
2. Create OAuth client type **Web application**.
3. Authorised JavaScript origin: `https://livepetalintern.com.ng`
4. Authorised redirect URI (exact): `https://livepetalintern.com.ng/auth/google/callback`
5. Put values only in server `.env` (names only here): `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI=https://livepetalintern.com.ng/auth/google/callback`.
6. Run migration, clear config cache, test Continue with Google on login/register.

Linking: verified Google email links to existing account; new email creates Member. `peaceemmieinnovations@gmail.com` becomes sole super admin and other super admins are demoted. Never commit client secret.

## Testing vs published (Peace-only steps, 2026-12-24 audit)
While the consent screen is in **Testing**, only listed test users can sign
in (max 100) and refresh tokens expire after 7 days. Either:
- keep Testing and add each cohort member under Google Cloud Console >
  APIs & Services > OAuth consent screen > Test users, or
- click **Publish app** (scopes are only openid/email/profile, so no Google
  verification review is normally required) so any student can sign in.
Also confirm: authorised domain `livepetalintern.com.ng`, support email
hello@, privacy policy URL `https://livepetalintern.com.ng/privacy`, terms
URL `https://livepetalintern.com.ng/terms`, redirect URI exactly
`https://livepetalintern.com.ng/auth/google/callback`.
