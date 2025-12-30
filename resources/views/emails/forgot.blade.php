@component('mail::message')

{{-- LOGO --}}
@if(!empty($setting->logo) && file_exists(public_path('upload/setting/'.$setting->logo)))
<p style="text-align:center;">
    <img src="{{ $message->embed(public_path('upload/setting/'.$setting->logo)) }}"
         style="max-width:120px;">
</p>
@endif

<h2 style="text-align:center;">
    {{ $setting->school_name }}
</h2>

<hr>

<p>Hello <strong>{{ $user->name }}</strong>,</p>

<p>We understand — these things happen.</p>

@component('mail::button', ['url' => url('reset/' . $user->remember_token)])
Reset Your Password
@endcomponent

<p>
If you experience any issues recovering your password, please contact us.
</p>

<hr>

{{-- FOOTER --}}
<p style="font-size:13px;color:#777;text-align:center;">
    {{ $setting->address }}<br>

    @if(!empty($setting->contact_phone))
        📞 {{ $setting->contact_phone }}<br>
    @endif

    @if(!empty($setting->contact_email))
        ✉ {{ $setting->contact_email }}
    @endif
</p>

Thanks,<br>
<strong>{{ $setting->school_name }}</strong>

@endcomponent
