<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="{{ asset('css/store.css') }}" rel="stylesheet">
    </head>
    <body>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <h1 class="display-4 fw-bold">Welcome to {{ config('app.name') }}</h1>
                    <p class="lead text-muted">Your e-commerce store is ready.</p>
                    <hr class="my-4">
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg px-4">Visit Store</a>
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg px-4">Login</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg px-4">Register</a>
                        @else
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-lg px-4">Admin Panel</a>
                            @endif
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
