@if(!empty($crumbs))
    <nav aria-label="Breadcrumb" class="border-b border-slate-800/40 bg-slate-950/40">
        <div class="max-w-7xl mx-auto px-6 py-3 text-sm text-slate-300">
            <ol class="flex flex-wrap items-center gap-2">
                @foreach ($crumbs as $index => $crumb)
                    <li class="flex items-center gap-2">
                        @if ($index > 0)
                            <span class="text-slate-500">/</span>
                        @endif
                        @if (!empty($crumb['url']))
                            <a href="{{ $crumb['url'] }}" class="hover:text-white transition">{{ $crumb['label'] }}</a>
                        @else
                            <span class="text-slate-200">{{ $crumb['label'] }}</span>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </nav>
@endif
