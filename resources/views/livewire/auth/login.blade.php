@extends('layouts.app')

@section('content')
    <h1>Página Principal</h1>
    <!-- El resto del contenido de tu página aquí -->

    <form wire:submit.prevent="submit">
        <div>
            <label for="email">Email</label>
            <input type="email" wire:model="email" id="email" required>
            @error('email')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" wire:model="password" id="password" required>
            @error('password')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit">Login</button>
        @error('auth')
            <span class="error">{{ $message }}</span>
        @enderror

        @if (session()->has('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
    </form>
@endsection
