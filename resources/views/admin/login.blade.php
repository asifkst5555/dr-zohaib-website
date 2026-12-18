<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Log in · Website admin</title>
    @fonts
    @vite(['resources/css/admin.css'])
</head>
<body class="grid min-h-screen place-items-center bg-cream px-4 font-sans">
<main class="w-full max-w-sm">
    <div class="mb-6 flex items-center gap-3">
        <span class="grid h-11 w-11 place-items-center rounded-xl bg-ink font-serif text-xl italic text-white">Z</span>
        <div><h1 class="font-serif text-xl text-ink">Website admin</h1><p class="text-sm text-gray-500">Dr. Zohaib Nadeem Sial</p></div>
    </div>
    <form method="POST" action="{{ route('login.attempt') }}" class="a-card space-y-4">
        @csrf
        <x-admin.input name="email" type="email" label="Email" required autocomplete="username" autofocus />
        <x-admin.input name="password" type="password" label="Password" required autocomplete="current-password" />
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="h-4 w-4"> Keep me signed in</label>
        <button class="a-btn w-full justify-center">Log in</button>
    </form>
</main>
</body>
</html>
