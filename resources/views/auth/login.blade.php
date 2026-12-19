<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Patrozen</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
    </style>
<meta name="robots" content="noindex,nofollow"><link rel="stylesheet" href="{{ asset('css/site-resilience.css') }}?v=2">
</head>

<body class="min-h-screen bg-white text-slate-900">

<div class="min-h-screen flex">

    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-slate-50 p-12 border-r border-slate-200">

        <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-100 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-blue-100 rounded-full blur-3xl"></div>

        <div class="relative z-10 flex flex-col justify-between w-full">

            <div>

                <div class="text-2xl font-bold tracking-tight text-slate-900">
                    Patrozen
                </div>

                <div class="mt-24 max-w-xl">

                    <p class="text-sm uppercase tracking-[0.3em] font-semibold text-indigo-600">
                        Digital Innovation
                    </p>

                    <h1 class="mt-5 text-5xl font-bold leading-tight text-slate-900">
                        We build digital products that move businesses forward.
                    </h1>

                    <p class="mt-6 text-lg text-slate-600 leading-relaxed">
                        AI solutions, custom software, websites and digital experiences
                        designed to help ambitious businesses grow.
                    </p>

                </div>

                <div class="mt-12 grid grid-cols-3 gap-4 max-w-lg">

                    <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm">
                        <p class="text-2xl font-bold text-slate-900">
                            50+
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Projects
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm">
                        <p class="text-2xl font-bold text-slate-900">
                            30+
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Clients
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm">
                        <p class="text-2xl font-bold text-slate-900">
                            5+
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Years
                        </p>
                    </div>

                </div>

            </div>

            <div class="text-sm text-slate-500">
                © {{ date('Y') }} Patrozen. All rights reserved.
            </div>

        </div>

    </div>


    <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12">

        <div class="w-full max-w-md">

            <div class="mb-10 lg:hidden">

                <div class="text-2xl font-bold text-slate-900">
                    Patrozen
                </div>

            </div>


            <div class="mb-8">

                <h2 class="text-3xl font-bold text-slate-900">
                    Welcome back
                </h2>

                <p class="mt-2 text-slate-500">
                    Sign in to continue to your account.
                </p>

            </div>


            @if ($errors->any())

                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">

                    @foreach ($errors->all() as $error)

                        <p class="text-sm text-red-600">
                            {{ $error }}
                        </p>

                    @endforeach

                </div>

            @endif


            <form method="POST" action="{{ url('/login') }}" class="space-y-5">

                @csrf


                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Email address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="you@example.com"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                    >

                </div>


                <div>

                    <div class="mb-2 flex items-center justify-between">

                        <label class="block text-sm font-medium text-slate-700">
                            Password
                        </label>

                        <a
                            href="#"
                            class="text-sm text-indigo-600 hover:text-indigo-700"
                        >
                            Forgot password?
                        </a>

                    </div>

                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                    >

                </div>


                <div class="flex items-center gap-2">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                    >

                    <label class="text-sm text-slate-500">
                        Remember me
                    </label>

                </div>


                <button
                    type="submit"
                    class="w-full rounded-xl bg-indigo-600 px-4 py-3.5 font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/20"
                >
                    Sign in
                </button>

            </form>


            <div class="mt-8 text-center text-sm text-slate-500">

                Don't have an account?

                <a
                    href="{{ route('register') }}"
                    class="font-semibold text-indigo-600 hover:text-indigo-700"
                >
                    Create account
                </a>

            </div>

        </div>

    </div>

</div>

<footer class="auth-policy-links"><a href="{{ route('privacy') }}">Privacy policy</a> · <a href="{{ route('terms') }}">Terms and conditions</a></footer></body>
</html>
