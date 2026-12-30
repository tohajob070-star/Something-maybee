@extends('layouts.app')

@section('title', 'Вход в систему')

@section('content')
    <div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-lg border border-slate-100">

        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Вход в систему</h1>
            <p class="text-sm text-slate-500 mt-1">Авторизация пользователя</p>
        </div>

        {{-- Итог 2: ошибка ввода --}}
        @if (request()->query('authError') == 1)
            <div class="bg-red-50 text-red-600 border border-red-200 rounded-lg p-3 mb-4 text-sm">
                Неверный email или пароль. Попробуйте ещё раз.
            </div>
        @endif

        {{-- Метод 1 — Аутентификация --}}
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                    Email
                </label>
                <input type="email" id="email" name="email" required placeholder="you@example.com"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                    Пароль
                </label>
                <input type="password" id="password" name="password" required placeholder="••••••••"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
            </div>

            <button type="submit"
                class="w-full bg-indigo-600 text-white font-semibold py-2.5 rounded-lg hover:bg-indigo-700 transition">
                Войти
            </button>
            <button type="submit" <a href="{{ route('register') }}"
                class="w-full bg-indigo-600 text-white font-semibold py-2.5 rounded-lg hover:bg-indigo-700 transition"></a>
                Зарегистрироваться
            </button>
        </form>

    </div>
@endsection
