<!--  ==========
    Date: 20 Aug, 2025
    Ref: Vibha
    Changes: Create a new page for videos
-->
@extends('website.layouts.main')

@section('title', 'Mainframe Modernization Videos & Insights | CloudFrame')
@section('meta_description', 'Watch CloudFrame videos on mainframe modernization, COBOL transformation, and legacy application modernization—insights, strategies, and expert perspectives.')
@section('canonical', 'https://CloudFrame.com/videos')
@section('schema')
    @if(isset($videos) && $videos->count())
        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "ItemList",
                "itemListElement": [
                    @foreach($videos as $index => $video)
                        {
                            "@type": "ListItem",
                            "position": {{ $index + 1 }},
                            "item": {
                                "@type": "VideoObject",
                                "name": "CloudFrame mainframe modernization video",
                                "description": "CloudFrame mainframe modernization video",
                                "contentUrl": "{{ $video->url }}",
                                "embedUrl": "{{ $video->url }}"
                            }
                        }@if(!$loop->last),@endif
                    @endforeach
                ]
            }
        </script>
    @endif
@endsection

@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Videos']
        ]
    ])
@endsection

@section('content')
<div class="relative text-[#d9d9d9] pt-20 lg:pt-36">
    <section class="font-[Manrope]">
        <video class="absolute top-0 left-0 w-full object-cover z-0" autoplay="" muted="" loop="" playsinline="" id="myvideo">
            <source src="https://staging.CloudFrame.com/website/assets/Scrolling Code.mp4" type="video/mp4">
        </video>
        <div class="relative text-center text-darkblue">
            <h1 class="font-medium text-white text-[1.5rem] md:text-[3.5rem] uppercase">Mainframe Modernization Videos</h1>
            <div class="mt-3 mb-5">
            </div>
        </div>
    </section>

    <section class="relative bg-[#eff3f8] px-4 md:px-10 lg:px-32 pt-3 pb-16 font-[Poppins]">
        <div id="loader" class="absolute top-0 left-0 flex flex-col items-center justify-center p-4 h-full w-full bg-white">
            <div class="w-12 h-12 border-4 border-blue-500 border-dashed rounded-full animate-spin"></div>
        </div>
        <a href="https://www.youtube.com/@CloudFrame1523?sub_confirmation=1" target="_blank" style="display: inline-block" class="mb-4">
            <div style="display: flex; align-items: center; background-color: #FF0000; color: white; padding: 8px 15px; border-radius: 50px; font-family: Arial, sans-serif; font-size: 14px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="white" style="margin-right: 8px;">
                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z" />
                </svg>
                Subscribe
            </div>
        </a>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-8 lg:gap-12" id="video-container">
            @forelse($videos as $video)
                <iframe src="{{$video->url}}" style="width: 100%" allowfullscreen></iframe>
            @empty
            @endforelse
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-gray-100 pt-20 pb-10 text-black">
        <div class="text-center p-4 max-w-3xl mx-auto">
            <h2 class="text-3xl md:text-5xl font-bold mb-8">Schedule a Call</h2>
            <p class="text-base md:text-base leading-relaxed font-[poppins] text-left">
                CloudFrame frees mainframe applications from COBOL, giving customers automated, low-risk, low-cost ways to transform those applications into fully supportable cloud-native Java.
            </p>
    
            <button class="mt-14 px-10 py-2 mb-10 border border-gray-800 rounded-full  font-[poppins] hover:bg-black hover:text-white transition">
                <!--  ==========
                    Date: 17 Sep, 2025
                    Ref: Elango
                    Changes: Change link from mac boyle to jonathan morris
                    Og: <a href="https://calendly.com/CloudFrame-introduction-mac-boyle/30min">
                        <p class="px-10">Schedule a Call</p>
                    </a>
                -->
                <a href="https://calendly.com/jonathan-morris-CloudFrame/30min">
                    <p class="px-10">Schedule a Call</p>
                </a>
            </button>
        </div>
    </section>
    @include('website.layouts.includes.internal-links', [
        'links' => [
            ['label' => 'Resources', 'url' => route('resources')],
            ['label' => 'Partners', 'url' => route('partners')],
            ['label' => 'CodeNavigator', 'url' => route('codeNavigatorDetail')],
            ['label' => 'Atlas', 'url' => route('atlas')]
        ]
    ])
</div>
@endsection

@section('js')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const channelId = "UC8DihHhZ3yYCuL9L7K6kqFg"; // YouTube Channel ID
            const rssUrl = `https://www.youtube.com/feeds/videos.xml?channel_id=${channelId}`;
            const proxyUrl = `https://api.allorigins.win/raw?url=${encodeURIComponent(rssUrl)}`; // Bypass CORS Instead of corsproxy.io, you can try a different public CORS proxy like: https://api.allorigins.win/raw?url= or https://thingproxy.freeboard.io/fetch/

            fetch(proxyUrl)
            .then(response => response.text())
            .then(str => new window.DOMParser().parseFromString(str, "text/xml"))
            .then(data => {
                const entries = data.querySelectorAll("entry");
                const videoContainer = document.getElementById("video-container");
                videoContainer.innerHTML = ""; // Clear loading text

                // Loop through the newest 10 videos
                for (let i = 0; i < Math.min(entries.length, 10); i++) {
                    const videoId = entries[i].querySelector("yt\\:videoId, videoId").textContent;

                    // Create an iframe to embed the video
                    const iframe = document.createElement("iframe");
                    iframe.src = `https://www.youtube.com/embed/${videoId}`;
                    iframe.allowFullscreen = true;
                    iframe.style.width = "100%";

                    videoContainer.appendChild(iframe);
                }
                // document.getElementById('loader').style.display= "none";
            })
            .catch(error => {
                console.error("Error fetching YouTube RSS feed:", error);
                // document.getElementById("video-container").innerHTML = "Failed to load videos.";
                // document.getElementById("loader").innerHTML = `<h4 class="text-black text-2xl">Failed to load resources.</h4><h6 class="text-black text-center">This could be due to slow internet connection or browser cache. Clear the page cache and refresh the page.</h6>`;
            });
        });

        window.onload = function() {
            document.getElementById('loader').style.display= "none";
        };
    </script>
@endsection
