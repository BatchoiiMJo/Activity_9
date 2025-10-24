<x-mail::message>
# Hello MJo

This is a test email from Laravel, sent via SMTP.
If you’re reading this, your mail configuration is working perfectly!

<x-mail::button :url="'https://laravel.com'">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
