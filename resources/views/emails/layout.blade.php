<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $subjectLine ?? 'LivePetal Intern' }}</title></head>
<body style="margin:0;background:#07130d;font-family:Arial,Helvetica,sans-serif;color:#f7f3e8">
<div style="display:none;max-height:0;overflow:hidden;opacity:0">{{ $preheader ?? 'Learn it. Build it. Prove it.' }}</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:radial-gradient(circle at 85% 0,#14532d 0,#07130d 42%);padding:28px 12px"><tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#0c1f15;border:1px solid rgba(190,242,100,.22);border-radius:28px;overflow:hidden;box-shadow:0 24px 70px rgba(0,0,0,.35)">
<tr><td style="padding:26px 32px 8px"><a href="{{ config('app.url') }}" style="color:#fff;text-decoration:none;font-size:20px;font-weight:800"><span style="display:inline-block;background:#059669;color:#fff;border-radius:12px;padding:8px 11px;margin-right:8px">✿</span>LivePetal <span style="color:#bef264">Intern</span></a>
<div style="float:right;color:#fbbf24;font-size:11px;font-weight:800;letter-spacing:.16em;text-transform:uppercase">{{ $eyebrow ?? 'Learn · Build · Prove' }}</div></td></tr>
<tr><td style="padding:18px 32px 30px">@yield('content')</td></tr>
<tr><td style="padding:22px 32px;background:#08170f;color:#a7b8ad;font-size:12px;line-height:1.7;border-top:1px solid rgba(255,255,255,.08)">
<strong style="color:#f7f3e8">LivePetal Intern</strong> · Courses, quizzes, six-month plans and honest SIWES records.<br>
Questions? Reply to this email or write <a href="mailto:{{ config('mail.reply_to.address') }}" style="color:#bef264">{{ config('mail.reply_to.address') }}</a>.<br>
@if(!empty($unsubscribeUrl))<a href="{{ $unsubscribeUrl }}" style="color:#fda4af">Unsubscribe from these emails</a> · @endif
<a href="{{ config('app.url') }}" style="color:#bef264">livepetalintern.com.ng</a>
</td></tr></table>
<p style="color:#718579;font-size:11px;margin:16px 0 0">Initiated by the founding LivePetal IT cohort · Built with PEl</p>
</td></tr></table></body></html>
