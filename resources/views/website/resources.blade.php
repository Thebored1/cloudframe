@extends('website.layouts.main')

@section('title', 'Resources | CloudFrame')
@section('meta_description', 'CloudFrame resources, articles, case studies, videos, eBooks, and news about mainframe modernization.')
@section('canonical', 'https://CloudFrame.com/resources')

@section('css')
<style>
    @font-face {
        font-family: 'Apercu';
        font-style: italic;
        font-weight: 200;
        font-display: swap;
        src: url('{{ asset('website/assets_26.04.2025/fonts/Apercu/Apercu-LightItalic.woff2') }}') format('woff2');
    }

    @font-face {
        font-family: 'Apercu';
        font-style: normal;
        font-weight: 200;
        font-display: swap;
        src: url('{{ asset('website/assets_26.04.2025/fonts/Apercu/Apercu-Light.woff2') }}') format('woff2');
    }

    @font-face {
        font-family: 'Apercu';
        font-style: normal;
        font-weight: 400;
        font-display: swap;
        src: url('{{ asset('website/assets_26.04.2025/fonts/Apercu/Apercu-Regular.woff2') }}') format('woff2');
    }

    @font-face {
        font-family: 'Apercu';
        font-style: italic;
        font-weight: 400;
        font-display: swap;
        src: url('{{ asset('website/assets_26.04.2025/fonts/Apercu/Apercu-RegularItalic.woff2') }}') format('woff2');
    }

    @font-face {
        font-family: 'Apercu';
        font-style: normal;
        font-weight: 500;
        font-display: swap;
        src: url('{{ asset('website/assets_26.04.2025/fonts/Apercu/Apercu-Medium.woff2') }}') format('woff2');
    }

    @font-face {
        font-family: 'Apercu';
        font-style: italic;
        font-weight: 500;
        font-display: swap;
        src: url('{{ asset('website/assets_26.04.2025/fonts/Apercu/Apercu-MediumItalic.woff2') }}') format('woff2');
    }

    @font-face {
        font-family: 'Apercu-Mono';
        font-style: normal;
        font-weight: 400;
        font-display: swap;
        src: url('{{ asset('website/assets_26.04.2025/fonts/Apercu/Apercu-Mono.woff2') }}') format('woff2');
    }

    .resources-page {
        background: #050505;
        color: #d1d5db;
        font-family: 'Apercu', sans-serif;
    }

    .resources-hero {
        background: linear-gradient(to bottom, #0a0a0a, #000000);
        border-bottom: 1px solid #1f2937;
        font-family: 'Apercu', sans-serif;
    }

    .resources-filter-bar {
        background: rgba(10, 10, 10, 0.95);
        border-bottom: 1px solid #1f2937;
        backdrop-filter: blur(4px);
    }

    .resources-hero h1 {
        font-size: 3.75rem;
        line-height: 1;
        letter-spacing: -0.025em;
        font-weight: 700;
        font-family: 'Apercu', sans-serif;
    }

    .resources-hero p {
        font-size: 1.2rem;
        line-height: 1.75rem;
        font-weight: 400;
        font-family: 'Apercu', sans-serif;
    }

    .resources-hero .eyebrow {
        font-family: 'Apercu', sans-serif;
        font-weight: 400;
    }

    .resource-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: fit-content;
        white-space: nowrap;
        flex-shrink: 0;
        cursor: pointer;
        padding: 0.625rem 1.5rem;
        font-size: 0.875rem;
        line-height: 1.25rem;
        font-weight: 600;
        letter-spacing: 0.025em;
        transition: all 150ms ease;
        border-radius: 9999px;
        border: 1px solid #374151;
        background: transparent;
        color: #9ca3af;
    }

    .resource-pill.is-active {
        background: #0066ff;
        color: #fff;
        border-color: transparent;
        box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.25), 0 4px 6px -4px rgba(59, 130, 246, 0.25);
    }

    .resource-pill:not(.is-active):hover {
        border-color: #0066ff;
        color: #0066ff;
    }

    .resource-card {
        border: 1px solid #262626;
        background: #0f0f0f;
        border-radius: 1rem;
        overflow: hidden;
        transition: border-color 220ms ease, transform 220ms ease, box-shadow 220ms ease;
        box-shadow: 0 0 0 1px rgba(0, 102, 255, 0.02);
    }

    .resource-card:hover {
        border-color: #0066ff;
        box-shadow: 0 0 0 1px rgba(0, 102, 255, 0.22), 0 18px 40px rgba(0, 102, 255, 0.12);
        transform: translateY(-1px);
    }

    .resource-card .thumb {
        height: 12.75rem;
        background: #000;
        position: relative;
        overflow: hidden;
    }

    .resource-card .thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        opacity: 0.86;
        transition: transform 500ms ease, opacity 220ms ease;
    }

    .resource-card:hover .thumb img {
        transform: scale(1.06);
        opacity: 1;
    }

    .resource-card .thumb::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 15, 15, 0.35) 0%, rgba(15, 15, 15, 0) 45%);
        opacity: 0.85;
        pointer-events: none;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: fit-content;
        padding: 0.25rem 0.5rem;
        border-radius: 0.5rem;
        border: 1px solid rgba(0, 102, 255, 0.35);
        background: rgba(0, 102, 255, 0.08);
        color: #0066ff;
        font-size: 0.75rem;
        line-height: 1rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.16em;
    }

    .resource-card .card-body {
        padding: 1.75rem 1.5rem 1.5rem;
    }

    .resource-card .card-title {
        color: #0066ff;
        font-size: 1.625rem;
        line-height: 1.2;
        font-weight: 700;
        letter-spacing: -0.015em;
    }

    .resource-card .card-summary {
        color: #9ca3af;
        font-size: 1rem;
        line-height: 1.75rem;
    }

    .resource-card .card-divider {
        height: 1px;
        width: 100%;
        background: #1f2937;
        margin: 1.25rem 0 1rem;
    }

    .resource-card .card-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
        color: #94a3b8;
        font-size: 0.875rem;
        line-height: 1.25rem;
    }

    .resource-card .card-meta .author {
        color: #e5e7eb;
        font-weight: 700;
    }

    .resource-card .card-meta .dot {
        width: 4px;
        height: 4px;
        border-radius: 9999px;
        background: #475569;
    }

    .clamp-2,
    .clamp-3 {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .clamp-2 {
        -webkit-line-clamp: 2;
    }

    .clamp-3 {
        -webkit-line-clamp: 3;
    }
</style>
@endsection

@section('content')
@php
    $tabs = [
        ['key' => 'all', 'label' => 'All'],
        ['key' => 'articles', 'label' => 'Articles'],
        ['key' => 'case-studies', 'label' => 'Case Studies'],
        ['key' => 'videos', 'label' => 'Videos'],
        ['key' => 'ebooks', 'label' => 'eBooks'],
        ['key' => 'news-press', 'label' => 'News & Press'],
    ];

    $cards = [
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Why modernization projects fail and how to make it a success', 'summary' => 'Discover the key pitfalls that cause modernization initiatives to fail and learn proven strategies to ensure success in your transformation journey.', 'meta' => 'Venkat Pillay', 'time' => 'Mar 15, 26', 'read' => '8 min read', 'img' => 'https://images.unsplash.com/photo-1726607424623-6d9fee974241?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkaWdpdGFsJTIwdHJhbnNmb3JtYXRpb24lMjBidXNpbmVzc3xlbnwxfHx8fDE3NzU3ODEwNTh8MA&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Why modernization is hard - series 1', 'summary' => 'The first installment exploring the fundamental challenges organizations face when embarking on mainframe modernization efforts.', 'meta' => 'Hans Otharsson', 'time' => 'Feb 28, 26', 'read' => '6 min read', 'img' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtYWluZnJhbWUlMjBjb21wdXRlciUyMHRlY2hub2xvZ3l8ZW58MXx8fHwxNzc1ODMyOTI0fDA&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Why modernization is hard - series 2', 'summary' => 'Understanding the technical debt and legacy systems that make modernization a complex undertaking.', 'meta' => 'Hans Otharsson', 'time' => 'Mar 5, 26', 'read' => '7 min read', 'img' => 'https://images.unsplash.com/flagged/photo-1579274216947-86eaa4b00475?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkYXRhJTIwY2VudGVyJTIwc2VydmVyc3xlbnwxfHx8fDE3NzU3NDk1MzZ8MA&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Why modernization is hard - series 3', 'summary' => 'Examining organizational resistance and cultural barriers to modernization success.', 'meta' => 'Hans Otharsson', 'time' => 'Mar 12, 26', 'read' => '6 min read', 'img' => 'https://images.unsplash.com/photo-1728933102332-a4f1a281a621?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx0ZWFtJTIwY29sbGFib3JhdGlvbiUyMHRlY2hub2xvZ3l8ZW58MXx8fHwxNzc1NzUzNzYyfDA&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Why modernization is hard - series 4', 'summary' => 'The role of skills gaps and knowledge transfer in modernization challenges.', 'meta' => 'Hans Otharsson', 'time' => 'Mar 19, 26', 'read' => '7 min read', 'img' => 'https://images.unsplash.com/photo-1531498860502-7c67cf02f657?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzb2Z0d2FyZSUyMGRldmVsb3BtZW50JTIwY29kaW5nfGVufDF8fHx8MTc3NTc2MjgwOHww&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Why modernization is hard - series 5', 'summary' => 'Budget constraints and ROI considerations in mainframe modernization projects.', 'meta' => 'Hans Otharsson', 'time' => 'Mar 26, 26', 'read' => '6 min read', 'img' => 'https://images.unsplash.com/photo-1573757056004-065ad36e2cf4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxidXNpbmVzcyUyMGlubm92YXRpb24lMjB0ZWNobm9sb2d5fGVufDF8fHx8MTc3NTgwNzQwNHww&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Why modernization is hard - series 6', 'summary' => 'Risk management and mitigation strategies for large-scale transformation initiatives.', 'meta' => 'Hans Otharsson', 'time' => 'Apr 2, 26', 'read' => '8 min read', 'img' => 'https://images.unsplash.com/photo-1762163516269-3c143e04175c?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxlbnRlcnByaXNlJTIwdGVjaG5vbG9neSUyMGluZnJhc3RydWN0dXJlfGVufDF8fHx8MTc3NTgzMjkyNXww&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Why modernization is hard - series 7', 'summary' => 'Integration challenges when moving from legacy to modern architectures.', 'meta' => 'Hans Otharsson', 'time' => 'Apr 9, 26', 'read' => '7 min read', 'img' => 'https://images.unsplash.com/photo-1638135459157-195c5672a179?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb2Rlcm4lMjBhcmNoaXRlY3R1cmUlMjB0ZWNobm9sb2d5fGVufDF8fHx8MTc3NTgzMjg0N3ww&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Why modernization is hard - series 8', 'summary' => 'Data migration complexities and ensuring data integrity throughout transformation.', 'meta' => 'Hans Otharsson', 'time' => 'Apr 16, 26', 'read' => '9 min read', 'img' => 'https://images.unsplash.com/photo-1518818608552-195ed130cdf4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjb2RlJTIwbWlncmF0aW9uJTIwdGVjaG5vbG9neXxlbnwxfHx8fDE3NzU4MzI5MzZ8MA&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Why modernization is hard - series 9', 'summary' => 'Long-term maintenance and sustainability of modernized systems.', 'meta' => 'Hans Otharsson', 'time' => 'Apr 23, 26', 'read' => '6 min read', 'img' => 'https://images.unsplash.com/photo-1667984390538-3dea7a3fe33d?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjbG91ZCUyMGNvbXB1dGluZyUyMHRlY2hub2xvZ3l8ZW58MXx8fHwxNzc1ODA2OTE5fDA&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Modernization challenges - Db2 syntaxes', 'summary' => 'A deep dive into the specific syntax challenges when modernizing Db2 database systems.', 'meta' => 'Venkat Pillay', 'time' => 'Jan 20, 26', 'read' => '10 min read', 'img' => 'https://images.unsplash.com/photo-1631864032962-950ceb71ba9a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkYXRhYmFzZSUyMG5ldHdvcmslMjB0ZWNobm9sb2d5fGVufDF8fHx8MTc3NTgzMjkyNnww&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'The role of mainframe data in a hybrid cloud environment', 'summary' => 'How mainframe data integrates with modern hybrid cloud architectures.', 'meta' => 'Venkat Pillay', 'time' => 'Feb 10, 26', 'read' => '8 min read', 'img' => 'https://images.unsplash.com/photo-1667984390527-850f63192709?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxoeWJyaWQlMjBjbG91ZCUyMGluZnJhc3RydWN0dXJlfGVufDF8fHx8MTc3NTgzMjkyN3ww&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'Rethinking the five Rs: a story of modernization, pirates, and maybe a parrot', 'summary' => 'A creative take on the five Rs of cloud migration through an entertaining narrative.', 'meta' => 'Venkat Pillay', 'time' => 'Dec 15, 25', 'read' => '5 min read', 'img' => 'https://images.unsplash.com/photo-1667984390538-3dea7a3fe33d?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjbG91ZCUyMGNvbXB1dGluZyUyMHRlY2hub2xvZ3l8ZW58MXx8fHx8fDE3NzU4MDY5MTl8MA&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'The great modernization challenge', 'summary' => 'An overview of the biggest obstacles facing enterprises in their digital transformation.', 'meta' => 'Venkat Pillay', 'time' => 'Jan 8, 26', 'read' => '7 min read', 'img' => 'https://images.unsplash.com/photo-1726607424623-6d9fee974241?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkaWdpdGFsJTIwdHJhbnNmb3JtYXRpb24lMjBidXNpbmVzc3xlbnwxfHx8fDE3NzU3ODEwNTh8MA&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'The human side of modernization: overcoming resistance to change', 'summary' => 'Strategies for managing organizational change and getting buy-in from stakeholders.', 'meta' => 'Venkat Pillay', 'time' => 'Nov 22, 25', 'read' => '9 min read', 'img' => 'https://images.unsplash.com/photo-1728933102332-a4f1a281a621?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx0ZWFtJTIwY29sbGFib3JhdGlvbiUyMHRlY2hub2xvZ3l8ZW58MXx8fHwxNzc1NzUzNzYyfDA&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => "The siren's call of greenfield rewrites", 'summary' => 'Why starting from scratch is tempting but often not the best modernization approach.', 'meta' => 'Venkat Pillay', 'time' => 'Oct 30, 25', 'read' => '6 min read', 'img' => 'https://images.unsplash.com/photo-1531498860502-7c67cf02f657?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzb2Z0d2FyZSUyMGRldmVsb3BtZW50JTIwY29kaW5nfGVufDF8fHx8MTc3NTc2MjgwOHww&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Article', 'category' => 'articles', 'title' => 'The technical challenges to mainframe modernization', 'summary' => 'Breaking down the complex technical hurdles in mainframe transformation projects.', 'meta' => 'Venkat Pillay', 'time' => 'Sep 18, 25', 'read' => '11 min read', 'img' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtYWluZnJhbWUlMjBjb21wdXRlciUyMHRlY2hub2xvZ3l8ZW58MXx8fHx8fDE3NzU4MzI5MjR8MA&ixlib=rb-4.1.0&q=80&w=1080'],
        ['badge' => 'Case Study', 'category' => 'case-studies', 'title' => 'Global bank finds a self-funding approach to mainframe modernization with GFT and CloudFrame', 'summary' => 'Learn how a major financial institution used cost savings to fund their entire modernization initiative.', 'meta' => 'CloudFrame Team', 'time' => 'Feb 5, 26', 'read' => '12 min read', 'img' => 'https://images.unsplash.com/photo-1627924657731-3f9af38e09fd?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxiYW5raW5nJTIwdGVjaG5vbG9neSUyMGRpZ2l0YWx8ZW58MXx8fHwxNzc1NzQ3ODAwfDA&ixlib=rb-4.1.0&q=80&w=1080'],
    ];
@endphp

<div class="resources-page">
    <section class="resources-hero">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="mb-4">
                <span class="eyebrow text-[#0066FF] text-sm tracking-wider uppercase">CLOUDFRAME</span><span class="eyebrow text-gray-500 text-sm"> | Resources</span>
            </div>
            <h1 class="text-white mb-6 tracking-tight font-bold">
                Resources &amp; <span class="text-[#0066FF]">Insights</span>
            </h1>
            <p class="text-gray-400 max-w-3xl leading-relaxed">
                Explore our collection of articles, case studies, videos, eBooks, and news about mainframe modernization
            </p>
        </div>
    </section>

    <section class="resources-filter-bar sticky top-16 z-40 bg-opacity-95">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-wrap gap-3">
                @foreach($tabs as $tab)
                    <button type="button" class="resource-pill {{ $loop->first ? 'is-active' : '' }}" data-filter="{{ $tab['key'] }}">
                        {{ strtoupper($tab['label']) }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div id="resources-empty-state" class="hidden rounded-2xl border border-dashed border-slate-700 bg-[#0f0f0f] px-6 py-16 text-center text-slate-400">
            No resources found for this category.
        </div>
        <div id="resources-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($cards as $card)
                <article class="resource-card group" data-category="{{ $card['category'] }}">
                    <div class="thumb">
                        <img src="{{ $card['img'] }}" alt="{{ $card['title'] }}">
                    </div>
                    <div class="card-body">
                        <span class="badge mb-6">{{ $card['badge'] }}</span>
                        <h3 class="card-title mb-4 transition-colors line-clamp-2">
                            {{ $card['title'] }}
                        </h3>
                        <p class="card-summary line-clamp-3">
                            {{ $card['summary'] }}
                        </p>
                        <div class="card-divider"></div>
                        <div class="card-meta">
                            <span class="author">{{ $card['meta'] }}</span>
                            <span class="dot"></span>
                            <span>{{ $card['time'] }}</span>
                            <span class="dot"></span>
                            <span>{{ $card['read'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const pills = Array.from(document.querySelectorAll('.resource-pill[data-filter]'));
        const cards = Array.from(document.querySelectorAll('.resource-card[data-category]'));
        const emptyState = document.getElementById('resources-empty-state');
        const grid = document.getElementById('resources-grid');

        const applyFilter = (filter) => {
            let visibleCount = 0;

            pills.forEach((pill) => {
                const active = pill.dataset.filter === filter;
                pill.classList.toggle('is-active', active);
                pill.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            cards.forEach((card) => {
                const match = filter === 'all' || card.dataset.category === filter;
                card.classList.toggle('hidden', !match);
                if (match) {
                    visibleCount += 1;
                }
            });

            if (grid && emptyState) {
                grid.classList.toggle('hidden', visibleCount === 0);
                emptyState.classList.toggle('hidden', visibleCount !== 0);
            }
        };

        pills.forEach((pill) => {
            pill.addEventListener('click', () => applyFilter(pill.dataset.filter));
        });

        applyFilter('all');
    });
</script>
@endsection
