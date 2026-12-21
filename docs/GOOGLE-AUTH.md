# Google sign-in setup

Free giving-back platform; Google is only an identity provider.

1. In Google Cloud Console, configure OAuth consent screen (External), app name **LivePetal Intern**, support email `hello@livepetalintern.com.ng`, authorised domain `livepetalintern.com.ng`.
2. Create OAuth client type **Web application**.
3. Authorised JavaScript origin: `https://livepetalintern.com.ng`
4. Authorised redirect URI (exact): `https://livepetalintern.com.ng/auth/google/callback`
5. Put values only in server `.env` (names only here): `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, `GOOGLE_REDIRECT_URI=https://livepetalintern.com.ng/auth/google/callback`.
6. Run migration, clear config cache, test Continue with Google on login/register.

Linking: verified Google email links to existing account; new email creates Member. `peaceemmieinnovations@gmail.com` becomes sole super admin and other super admins are demoted. Never commit client secret.
