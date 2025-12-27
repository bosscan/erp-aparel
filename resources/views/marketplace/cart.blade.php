<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - Bosscan Labs</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=JetBrains+Mono:wght@400&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-black text-gray-300 min-h-screen flex flex-col">

    <nav class="w-full py-6 px-8 flex justify-between items-center border-b border-zinc-900 bg-black/90 sticky top-0 z-50">
        <a href="{{ route('marketplace') }}" class="text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-white transition">
            &larr; Continue Shopping
        </a>
        <h1 class="text-xl font-black text-white uppercase tracking-tighter">CART<span class="text-zinc-600">.SYSTEM</span></h1>
        <div class="w-20"></div>
    </nav>

    <div class="max-w-4xl mx-auto w-full py-12 px-4">
        
        @if($cartItems->count() > 0)
            <div class="bg-zinc-900 border border-zinc-800 p-6 md:p-8">
                <h2 class="text-2xl font-black text-white uppercase mb-8 tracking-tight">Order Summary</h2>

                <div class="space-y-6">
                    @foreach($cartItems as $item)
                    <div class="flex items-center justify-between border-b border-zinc-800 pb-6 last:border-0 last:pb-0">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-zinc-950 border border-zinc-800 flex items-center justify-center shrink-0">
                                @if($item->product->image)
                                    <img src="{{ $item->product->image }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-xs font-mono text-zinc-700">IMG</span>
                                @endif
                            </div>
                            <div>
                                <h3 class="text-white font-bold uppercase text-sm">{{ $item->product->name }}</h3>
                                <p class="text-xs text-zinc-500 font-mono mt-1">
                                    {{ $item->product->manufacture_type }} | Qty: <span class="text-white">{{ $item->quantity }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-white font-mono text-sm mb-2">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                            <form action="{{ route('cart.delete', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[10px] text-red-500 hover:text-red-400 uppercase tracking-wider font-bold">[REMOVE]</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="border-t-2 border-dashed border-zinc-800 mt-8 pt-8">
                    <div class="flex justify-between items-center mb-8">
                        <span class="text-zinc-500 uppercase tracking-widest text-xs">Total Payable</span>
                        <span class="text-3xl font-black text-white font-mono">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <button class="w-full bg-white text-black h-14 font-black uppercase tracking-widest hover:bg-zinc-300 transition-colors">
                        Process To Checkout
                    </button>
                </div>
            </div>
        @else
            <div class="text-center py-20 border border-zinc-800 border-dashed rounded-lg">
                <h3 class="text-2xl font-black text-zinc-700 uppercase mb-4">Cart is Empty</h3>
                <a href="{{ route('marketplace') }}" class="inline-block bg-zinc-900 text-white px-8 py-3 text-xs font-bold uppercase tracking-widest hover:bg-zinc-800 border border-zinc-700">
                    Browse Products
                </a>
            </div>
        @endif
    </div>
</body>
</html>
