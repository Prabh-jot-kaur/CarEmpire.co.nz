<x-mail::message>
# New Inquiry Received

You have a new inquiry from the website.

**Customer Details:**
- **Name:** {{ $inquiry->name }}
- **Phone:** {{ $inquiry->phone }}
- **Email:** {{ $inquiry->email ?? 'Not provided' }}

@if($inquiry->car_make || $inquiry->car_model)
**Vehicle Details:**
- **Make:** {{ $inquiry->car_make }}
- **Model:** {{ $inquiry->car_model }}
- **Year:** {{ $inquiry->car_year }}
- **Condition:** {{ $inquiry->car_condition }}
@endif

@if($inquiry->message)
**Message:**
{{ $inquiry->message }}
@endif

**Form Type:** {{ ucfirst($inquiry->type ?? 'General Inquiry') }}

<x-mail::button :url="url('/admin')">
View in Dashboard
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
