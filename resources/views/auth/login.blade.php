<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ERP Apparel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-sm bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-indigo-600 p-8 text-center">
            <h1 class="text-3xl font-bold text-white tracking-wide">ERP LOGIN</h1>
            <p class="text-indigo-200 mt-2 text-sm">Masuk untuk mengelola produksi</p>
        </div>

        <div class="p-8">
            <form action="/login" method="POST">
                @csrf @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="mb-5">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Email Address</label>
                    <input type="email" name="email" 
                        class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-300 focus:border-indigo-500 focus:bg-white focus:outline-none transition duration-200"
                        placeholder="admin@erp.com" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Password</label>
                    <input type="password" name="password" 
                        class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-gray-300 focus:border-indigo-500 focus:bg-white focus:outline-none transition duration-200"
                        placeholder="••••••••" required>
                </div>

                <button type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-lg transition duration-300 shadow-lg transform hover:-translate-y-1">
                    MASUK SEKARANG
                </button>
            </form>
        </div>
        
        <div class="bg-gray-50 py-4 text-center border-t border-gray-100">
            <p class="text-xs text-gray-500">&copy; 2025 ERP Apparel System</p>
        </div>
    </div>

</body>
</html>
