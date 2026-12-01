<x-layouts.app title="Register">
    <h1>Register</h1>
    <form action="{{ route('register') }}" method="POST">
        @csrf

        <x-form-input type="text" name="name" label="Name" :value="old('name')" required />
        <x-form-input type="email" name="email" label="Email" :value="old('email')" required />
        <x-form-input type="password" name="password" label="Password" required />
        <x-form-input type="password" name="password_confirmation" label="Confirm Password" required />

        <button type="submit" class="btn">Register</button>
        <a href="{{ route('login') }}">Already have an account?</a>
    </form>
</x-layouts.app>