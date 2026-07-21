<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#0a0a0b">
        <meta
            name="description"
            content="MyBusiness designs and engineers distinctive websites, software platforms, and digital systems for ambitious organizations."
        >

        <meta property="og:type" content="website">
        <meta property="og:title" content="MyBusiness — Digital products people remember">
        <meta
            property="og:description"
            content="Strategy, design, and engineering for category-defining websites and software."
        >

        <title>MyBusiness — Digital products people remember</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.ts'])
    </head>
    <body>
        <div id="app" data-contact-endpoint="{{ route('contact.store') }}"></div>
    </body>
</html>
