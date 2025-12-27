<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden md:max-w-2xl p-8">
        <h1 class="text-2xl font-bold text-blue-600 mb-4">{{ config('app.name') }}</h1>
        <p class="text-gray-500 mb-6">Selamat datang di sistem manajemen produksi.</p>
        
        <div class="border-t pt-4">
            <h2 class="text-lg font-semibold mb-2">Daftar Admin Aktif:</h2>
            <ul class="list-disc ml-5">
                @foreach(App\Models\User::all() as $user)
                    <li class="text-gray-700">{{ $user->name }} ({{ $user->email }})</li>
                @endforeach
            </ul>
        </div>
    </div>
</body>
</html>
