<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ERP Apparel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Font tambahan agar lebih elegan */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-black text-gray-300 h-screen flex items-center justify-center">

    <div class="w-full max-w-sm p-8 bg-zinc-900 border border-zinc-800 rounded-lg shadow-2xl">
        
        <div class="text-center mb-10">
            <h1 class="text-3xl font-light text-white tracking-[0.2em] uppercase">BOSSCAN</h1>
            <p class="text-xs text-zinc-500 mt-2 tracking-widest uppercase">Apparel Management System</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf <div class="mb-6">
                <label class="block text-zinc-500 text-[10px] uppercase tracking-wider mb-2 font-bold">Email Address</label>
                <input type="email" name="email" required 
                    class="w-full bg-black border-b border-zinc-700 text-white py-3 px-2 focus:outline-none focus:border-white transition-colors placeholder-zinc-700"
                    placeholder="nama@email.com">
            </div>

            <div class="mb-10">
                <label class="block text-zinc-500 text-[10px] uppercase tracking-wider mb-2 font-bold">Password</label>
                <input type="password" name="password" required 
                    class="w-full bg-black border-b border-zinc-700 text-white py-3 px-2 focus:outline-none focus:border-white transition-colors placeholder-zinc-700"
                    placeholder="••••••••">
            </div>

            <button type="submit" 
                class="w-full bg-white text-black font-bold py-4 rounded hover:bg-gray-200 transition-all duration-300 uppercase tracking-widest text-xs shadow-[0_0_15px_rgba(255,255,255,0.1)] hover:shadow-[0_0_25px_rgba(255,255,255,0.3)]">
                Masuk Sistem
            </button>

            <div class="mt-8 text-center">
                <p class="text-[10px] text-zinc-700">
                    &copy; {{ date('Y') }} Bosscan Apparel. <br>Secure Access Only.
                </p>
            </div>
        </form>
    </div>

</body>
</html>
