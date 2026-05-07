<section class="py-10 border-t border-slate-800/50">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-sm uppercase tracking-[0.2em] text-slate-400 mb-4">Explore</div>
        <div class="flex flex-wrap gap-4 text-sm">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" class="px-4 py-2 rounded-full border border-slate-700 text-slate-200 hover:text-white hover:border-slate-500 transition">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>
    </div>
</section>
