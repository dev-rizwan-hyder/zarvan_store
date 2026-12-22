<x-layout title="Sign in">
    <div class="container">
        <div class="auth-wrap">
            <h1>Sign in</h1>
            <p class="sub">Access your orders and check out faster.</p>

            @if($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" autocomplete="email" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                </div>
                <button class="btn btn-primary w-100 py-3" type="submit">Sign in</button>
            </form>

            <p class="switch">New here? <a href="{{ route('register') }}" class="link-underline">Create an account</a></p>
        </div>
    </div>
</x-layout>
