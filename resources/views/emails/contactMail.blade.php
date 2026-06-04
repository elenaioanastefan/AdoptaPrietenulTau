<?php
@component('mail::message')
# Mesaj Nou de Contact

**Nume:** {{ $details['name'] }}<br>
**Email:** {{ $details['email'] }}<br>
**Mesaj:**<br>
{{ $details['message'] }}

Mulțumim,<br>
{{ config('app.name') }}
@endcomponent
