@props(['title', 'description', 'icon'])

<div class="bg-[#12141d] border border-gray-800 p-8 rounded-2xl hover:border-indigo-500 transition-all group">
    <div class="w-12 h-12 bg-indigo-500/10 rounded-lg flex items-center justify-center mb-6 group-hover:bg-indigo-500/20 transition">
        <span class="text-indigo-500 text-2xl">{{ $icon }}</span>
    </div>
    <h3 class="text-xl font-bold text-white mb-3">{{ $title }}</h3>
    <p class="text-gray-400 text-sm leading-relaxed">{{ $description }}</p>
</div>