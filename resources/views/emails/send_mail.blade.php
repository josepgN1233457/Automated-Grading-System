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

<p>Hello {{ $user->name }},</p>

{!! $user->send_message !!}

{{-- EVENT IMAGE --}}
@if($eventImagePath && file_exists($eventImagePath))
<p style="margin-top:20px;text-align:center;">
    <img src="{{ $message->embed($eventImagePath) }}"
         style="max-width:100%;border-radius:10px;">
</p>
@endif

{{-- TABLE IMAGE --}}
@if($tableImagePath && file_exists($tableImagePath))
<p style="margin-top:15px;text-align:center;">
    <img src="{{ $message->embed($tableImagePath) }}"
         style="max-width:160px;border-radius:6px;">
</p>
@endif

<hr>

<p style="font-size:13px;color:#777;text-align:center;">
    {{ $setting->address }}
</p>

Thanks,<br>
{{ $setting->school_name }}

@endcomponent
