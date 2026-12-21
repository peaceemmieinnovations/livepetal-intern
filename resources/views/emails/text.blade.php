{{ $subjectLine ?? 'LivePetal Intern' }}

{{ $intro ?? 'Learn it. Build it. Prove it.' }}
@if(!empty($actionUrl))
{{ $actionLabel ?? 'Open LivePetal Intern' }}: {{ $actionUrl }}
@endif
Questions: {{ config('mail.reply_to.address') }}
@if(!empty($unsubscribeUrl))Unsubscribe: {{ $unsubscribeUrl }}@endif
