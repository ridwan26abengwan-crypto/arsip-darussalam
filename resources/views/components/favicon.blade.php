@php
    $favLogo = \Illuminate\Support\Facades\Schema::hasTable('settings')
        ? \App\Models\Setting::getValue('app_logo')
        : null;
@endphp
@if($favLogo)
    <link rel="icon" type="image/png" href="{{ asset('storage/' . $favLogo) }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/' . $favLogo) }}">
@elseif(file_exists(public_path('images/logo.png')))
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
@endif