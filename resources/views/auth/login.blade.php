<x-layouts.app title="Login">
    <h1>Log In</h1>
    <form action="{{ route('login') }}" method="POST">
        @csrf

        <x-form-input type="email" name="email" label="Email" :value="old('email')" required />
        <x-form-input type="password" name="password" label="Password" required />

        <button type="submit" class="btn">Log In</button>
        <a href="{{ route('register') }}">Don't have an account?</a>
    </form>
</x-layouts.app>