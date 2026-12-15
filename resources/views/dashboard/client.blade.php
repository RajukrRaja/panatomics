<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Client Dashboard | YourAgency</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-900">

<div class="min-h-screen">

    <header class="bg-white border-b border-slate-200">

        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">

            <div>
                <h1 class="text-xl font-bold">
                    YourAgency
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Client Dashboard
                </p>
            </div>

            <div class="flex items-center gap-4">

                <div class="text-right">

                    <p class="text-sm font-semibold">
                        {{ $user->name }}
                    </p>

                    <p class="text-xs text-slate-500">
                        {{ $user->email }}
                    </p>

                </div>

                <div class="h-10 w-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-semibold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

            </div>

        </div>

    </header>


    <main class="max-w-7xl mx-auto px-6 py-10">

        <div class="mb-8">

            <h2 class="text-3xl font-bold">
                Welcome, {{ $user->name }}
            </h2>

            <p class="mt-2 text-slate-500">
                Manage your projects and work with our agency.
            </p>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white border border-slate-200 rounded-2xl p-6">

                <p class="text-sm text-slate-500">
                    Active Projects
                </p>

                <p class="text-3xl font-bold mt-3">
                    0
                </p>

            </div>


            <div class="bg-white border border-slate-200 rounded-2xl p-6">

                <p class="text-sm text-slate-500">
                    Pending Quotes
                </p>

                <p class="text-3xl font-bold mt-3">
                    0
                </p>

            </div>


            <div class="bg-white border border-slate-200 rounded-2xl p-6">

                <p class="text-sm text-slate-500">
                    Pending Payments
                </p>

                <p class="text-3xl font-bold mt-3">
                    ₹0
                </p>

            </div>

        </div>


        <div class="mt-8 bg-white border border-slate-200 rounded-2xl p-8">

            <h3 class="text-xl font-semibold">
                Your Projects
            </h3>

            <p class="text-slate-500 mt-2">
                Your agency projects will appear here.
            </p>

            <div class="mt-8 text-center py-10">

                <div class="mx-auto h-14 w-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl">
                    +
                </div>

                <p class="mt-4 font-medium">
                    No projects yet
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Once a project is created for you, it will appear here.
                </p>

            </div>

        </div>


        <div class="mt-6">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-medium text-white hover:bg-slate-800"
                >
                    Logout
                </button>

            </form>

        </div>

    </main>

</div>

</body>
</html>
