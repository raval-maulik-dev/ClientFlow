<x-mail::message>
# You've been invited to {{ $tenantName }}

You've been invited to join **{{ $tenantName }}** on {{ config('app.name') }}.

Click the button below to accept your invitation and set up your account. This link expires in 7 days.

<x-mail::button :url="$acceptUrl">
Accept Invitation
</x-mail::button>

If you weren't expecting this invitation, you can ignore this email.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
