<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Bosscan Labs</title>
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
            &larr; Back to Market
        </a>
        <h1 class="text-xl font-black text-white uppercase tracking-tighter">Bosscan<span class="text-zinc-600">.Labs</span></h1>
        
        <a href="{{ route('cart.index') }}" class="text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-white transition">
            Cart System
        </a>
    </nav>

    <div class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6">
        <div class="max-w-6xl w-full grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            
            <div class="relative w-full aspect-square bg-zinc-900 border border-zinc-800 flex items-center justify-center overflow-hidden group">
                @if($product->image)
                    <img src="{{ $product->image }}" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition-opacity duration-500">
                @else
                    <div class="text-center">
                        <h3 class="text-6xl md:text-8xl font-black text-zinc-800 uppercase select-none">{{ substr($product->category, 0, 3) }}</h3>
                        <p class="text-xs font-mono text-zinc-700 mt-4">NO_VISUAL_DATA</p>
                    </div>
                @endif
                <div class="absolute top-6 left-6">
                    <span class="bg-white text-black px-3 py-1 text-[10px] font-bold uppercase tracking-widest">{{ $product->category }}</span>
                </div>
            </div>

            <div class="space-y-8">
                <div>
                    <h2 class="text-xs font-mono text-zinc-500 uppercase mb-2">Manufacturing Type: {{ $product->manufacture_type }}</h2>
                    <h1 class="text-4xl md:text-6xl font-black text-white uppercase tracking-tight leading-none mb-4">{{ $product->name }}</h1>
                    <div class="flex items-center gap-4">
                        <span class="px-3 py-1 border border-zinc-700 text-zinc-400 text-xs uppercase font-bold rounded-full">
                            {{ $product->order_type == 'ready_stock' ? 'Ready Stock' : 'Pre-Order System' }}
                        </span>
                        <span class="text-zinc-500 text-xs">&mdash; ID: SKU-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </div>

                <div class="border-t border-zinc-900 pt-8">
                    <p class="text-zinc-400 font-light leading-relaxed">{{ $product->description }}</p>
                </div>

                <div class="border-t border-zinc-900 pt-8">
                    <p class="text-sm text-zinc-500 mb-2 uppercase tracking-widest">Estimated Price</p>
                    <p class="text-4xl font-mono text-white mb-8">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                    <div class="flex gap-4">
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full h-14 bg-white text-black font-bold uppercase tracking-widest hover:bg-zinc-300 transition-all flex items-center justify-center gap-2">
                                <span>Add to Cart</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </button>
                        </form>
                    </div>
                    <p class="text-[10px] text-zinc-600 mt-4 text-center uppercase">Secured Transaction by Bosscan System</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
