@component('mail::message')

{{-- LOGO --}}
@if(!empty($setting->logo) && file_exists(public_path('upload/setting/'.$setting->logo)))
<p style="text-align:center;">
    <img src="{{ $message->embed(public_path('upload/setting/'.$setting->logo)) }}"
         style="max-width:120px;">
</p>
@endif

<h2 style="text-align:center;">{{ $setting->school_name }}</h2>

<hr>

<h3>✅ Issue Resolved</h3>

Hello {{ $contact->name }},

Your reported issue has been **successfully resolved**.

**Class:** {{ $contact->class_name ?? 'N/A' }}

---

### 📝 Your Message
{{ $contact->message }}

<hr>

<p style="font-size:13px;color:#777;text-align:center;">
    {{ $setting->address }}<br>
    {{ $setting->contact_phone ?? '' }}<br>
    {{ $setting->contact_email ?? '' }}
</p>

Thanks,<br>
{{ $setting->school_name }}

@endcomponent
