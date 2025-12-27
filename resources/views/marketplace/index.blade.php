<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bosscan Custom Labs</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=JetBrains+Mono:wght@400&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .hide-scroll::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="bg-black text-gray-300 min-h-screen selection:bg-white selection:text-black">

    <nav class="fixed w-full z-50 top-0 bg-black/80 backdrop-blur-md border-b border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex-shrink-0">
                    <h1 class="text-2xl font-black text-white tracking-tighter uppercase">Bosscan<span class="text-zinc-600">.Labs</span></h1>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="#" class="text-white px-3 py-2 rounded-md text-sm font-medium tracking-widest uppercase hover:text-gray-400 transition">Market</a>
                        <a href="{{ route('login') }}" class="text-zinc-500 px-3 py-2 rounded-md text-sm font-medium tracking-widest uppercase hover:text-white transition">Admin Login</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="relative pt-32 pb-12 sm:pt-40 sm:pb-16 bg-black overflow-hidden">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
            <h1 class="text-5xl md:text-8xl font-black text-white tracking-tighter mb-4 uppercase">
                Define Your <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-zinc-200 to-zinc-600">Identity.</span>
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-xl text-zinc-500 font-light">
                Premium Custom Manufacturing Ecosystem.
            </p>
        </div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-white opacity-[0.03] rounded-full blur-[100px] pointer-events-none"></div>
    </div>

    <div x-data="{ 
        activeCategory: 'all',
        setActive(cat) { this.activeCategory = cat }
    }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">

        <div class="flex overflow-x-auto gap-4 pb-8 mb-4 hide-scroll justify-start md:justify-center border-b border-zinc-800">
            <button @click="setActive('all')" :class="activeCategory === 'all' ? 'bg-white text-black' : 'bg-zinc-900 text-zinc-400 hover:bg-zinc-800'" class="px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest transition-all duration-300 whitespace-nowrap border border-zinc-800">All Systems</button>
            <button @click="setActive('apparel')" :class="activeCategory === 'apparel' ? 'bg-white text-black' : 'bg-zinc-900 text-zinc-400 hover:bg-zinc-800'" class="px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest transition-all duration-300 whitespace-nowrap border border-zinc-800">Apparel Custom</button>
            <button @click="setActive('bag')" :class="activeCategory === 'bag' ? 'bg-white text-black' : 'bg-zinc-900 text-zinc-400 hover:bg-zinc-800'" class="px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest transition-all duration-300 whitespace-nowrap border border-zinc-800">Bags & Carry</button>
            <button @click="setActive('footwear')" :class="activeCategory === 'footwear' ? 'bg-white text-black' : 'bg-zinc-900 text-zinc-400 hover:bg-zinc-800'" class="px-6 py-2 rounded-full text-xs font-bold uppercase tracking-widest transition-all duration-300 whitespace-nowrap border border-zinc-800">Footwear</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($products as $product)
            <a href="{{ route('product.show', $product->id) }}" 
                 x-show="activeCategory === 'all' || activeCategory === '{{ $product->category }}'"
                 class="group relative bg-zinc-900 border border-zinc-800 overflow-hidden hover:border-zinc-600 transition-colors duration-500 block">
                
                <div class="absolute top-4 left-4 z-10 flex gap-2">
                    @if($product->order_type == 'ready_stock')
                        <span class="bg-white text-black text-[10px] font-bold px-2 py-1 uppercase tracking-wider">Ready Stock</span>
                    @else
                        <span class="bg-zinc-800 text-white border border-zinc-600 text-[10px] font-bold px-2 py-1 uppercase tracking-wider">Pre Order</span>
                    @endif
                </div>

                <div class="h-64 bg-zinc-950 flex items-center justify-center relative group-hover:bg-zinc-900 transition-colors">
                    @if($product->image)
                        <img src="{{ $product->image }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity">
                    @else
                        <div class="text-center">
                            <h3 class="text-4xl font-black text-zinc-800 group-hover:text-zinc-700 transition-colors uppercase">{{ substr($product->category, 0, 3) }}</h3>
                            <p class="text-xs font-mono text-zinc-600 mt-2">NO_IMG_DATA</p>
                        </div>
                    @endif
                    <div class="absolute bottom-0 right-0 bg-black border-t border-l border-zinc-800 px-3 py-2">
                        <p class="text-[10px] font-mono text-zinc-400 uppercase">MFG: <span class="text-white">{{ $product->manufacture_type }}</span></p>
                    </div>
                </div>

                <div class="p-6">
                    <h3 class="text-lg font-bold text-white uppercase tracking-wide group-hover:text-zinc-300 transition-colors">{{ $product->name }}</h3>
                    <p class="text-zinc-500 text-xs mb-6 line-clamp-2 h-8 leading-4">{{ $product->description }}</p>
                    <div class="flex items-center justify-between border-t border-zinc-800 pt-4 mt-4">
                        <span class="text-lg font-mono text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <div class="bg-white text-black w-8 h-8 flex items-center justify-center rounded-full hover:bg-zinc-300 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</body>
</html>
