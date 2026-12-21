<?php
namespace App\Http\Controllers;
use App\Actions\ChangeUserRole;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\EmailAutomation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
class GoogleAuthController extends Controller
{
 public function redirect(Request $request): RedirectResponse {
  abort_unless(filled(config('services.google.client_id')) && filled(config('services.google.client_secret')), 503, 'Google sign-in is not configured yet.');
  $state=Str::random(64); $verifier=Str::random(96);
  $request->session()->put(['google_oauth_state'=>$state,'google_oauth_verifier'=>$verifier]);
  return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
   'client_id'=>config('services.google.client_id'),'redirect_uri'=>config('services.google.redirect'),
   'response_type'=>'code','scope'=>'openid email profile','state'=>$state,
   'code_challenge'=>rtrim(strtr(base64_encode(hash('sha256',$verifier,true)),'+/','-_'),'='),'code_challenge_method'=>'S256',
   'prompt'=>'select_account','access_type'=>'online',
  ]));
 }
 public function callback(Request $request): RedirectResponse {
  $state=$request->session()->pull('google_oauth_state'); $verifier=$request->session()->pull('google_oauth_verifier');
  abort_unless(is_string($state) && hash_equals($state,(string)$request->query('state')) && $request->filled('code'),419);
  $token=Http::asForm()->acceptJson()->post('https://oauth2.googleapis.com/token',[
   'client_id'=>config('services.google.client_id'),'client_secret'=>config('services.google.client_secret'),
   'code'=>$request->query('code'),'grant_type'=>'authorization_code','redirect_uri'=>config('services.google.redirect'),'code_verifier'=>$verifier,
  ]);
  abort_unless($token->successful() && filled($token->json('access_token')),502,'Google sign-in failed.');
  $profile=Http::withToken($token->json('access_token'))->acceptJson()->get('https://openidconnect.googleapis.com/v1/userinfo');
  abort_unless($profile->successful(),502,'Google profile could not be read.');
  $googleId=(string)$profile->json('sub'); $email=Str::lower(trim((string)$profile->json('email')));
  abort_unless($googleId!=='' && filter_var($email,FILTER_VALIDATE_EMAIL) && $profile->json('email_verified')===true,422,'Google email is not verified.');
  $user=DB::transaction(function() use($googleId,$email,$profile){
   $linked=User::query()->where('google_id',$googleId)->lockForUpdate()->first();
   $byEmail=User::query()->where('email',$email)->lockForUpdate()->first();
   abort_if($linked && $byEmail && $linked->isNot($byEmail),409,'Google account is linked to another user.');
   $user=$linked ?: $byEmail; $created=false;
   if(!$user){$user=User::create(['name'=>$profile->json('name') ?: Str::before($email,'@'),'email'=>$email,'password'=>Str::random(64),'role'=>UserRole::Member->value,'applied_at'=>now()]);$created=true;}
   abort_if($user->status===User::STATUS_SUSPENDED,403,'Account suspended.');
   $user->forceFill(['google_id'=>$googleId,'email_verified_at'=>$user->email_verified_at ?? now()])->save();
   if($email===ChangeUserRole::SUPER_ADMIN_EMAIL){ChangeUserRole::ensureSoleSuperAdmin();$user->refresh();}
   if($created){app(EmailAutomation::class)->welcome($user);}
   return $user;
  });
  Auth::login($user,true); $request->session()->regenerate();
  return redirect()->intended(route('dashboard'));
 }
}
