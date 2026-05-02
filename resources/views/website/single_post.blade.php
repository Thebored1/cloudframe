@extends('website.layouts.main')
{{-- @section('headercolor', 'text-black-600') --}}

@section('css')
    <style>
        #content{
            word-wrap: break-word;
        }
        #content h2{
            font-size: 18px;
            font-weight: 700;
        }
        #content h3{
            font-size: 16px;
            font-weight: 700;
        }
        #content h4{
            font-size: 14px;
            font-weight: 700;
        }
        #content p{
            font-size: 14px;
            font-weight: 400;
            text-align: justify;
        }
    </style>
@endsection

@section('content')
<div class="relative font-[Poppins] bg-gray-100">
    <!-- Only for spacing and bg color -->
    <div class="bg-black pt-16 lg:pt-36"></div>

    <div class="px-3 lg:px-28 py-6 lg:py-12 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="main lg:col-span-2">
            <!-- Post START -->
            <section class="lg:border lg:border-[#CDCDCD] px-6 lg:px-8 py-1 lg:py-4 text-darkBlue bg-white">
                <div class="container">
                    @foreach($tags as $tag)
                    <span class="focus:bg-normalBlue focus:text-lightBlue focus:font-bold text-xs bg-lightBlue text-darkBlue px-5 py-2 rounded-full mt-2">{{$tag->name}}</span>
                    @endforeach
                </div>
                <!-- Content START -->
                <h1 class="text-xl lg:text-3xl font-medium mt-8 lg:mt-4 font-inter">{{$post->title}}</h1>
                <div id="content" class="prose mt-4 font-inter">
                    {!! $post->body !!}
                </div>
                <!-- Content END -->
                <div class="social-icons flex text-base uppercase justify-end leading-none mt-12 mb-4">
                    <span class="self-end">Share:</span>
                    <a href="https://twitter.com/intent/tweet?url={{urlencode(route('singlePost', $post->slug))}}&text={{$post->title}}" target="_blank">
                        <img src="{{ asset('website/assets/social-icon-x.svg') }}" alt="social icon" class="mr-6 lg:ml-6 lg:mr-0 w-[24px] h-[24px]" />
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?url={{urlencode(route('singlePost', $post->slug))}}&title={{$post->title}}" target="_blank">
                        <img src="{{ asset('website/assets/social-icon-linkedin.svg') }}" alt="social icon" class="mr-6 lg:ml-6 lg:mr-0 w-[24px] h-[24px]" />
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{urlencode(route('singlePost', $post->slug))}}" target="_blank">
                        <img src="{{ asset('website/assets/social-icon-facebook.svg') }}" alt="social icon" class="mr-6 lg:ml-6 lg:mr-0 w-[24px] h-[24px]" />
                    </a>
                </div>
            </section>
            <!-- Post END -->
    
            <!-- Pagination START-->
            <section class="pagination">
                <div class="flex items-center justify-between space-x-12 lg:text-base mt-16">
                    <div class="text-left">
                        @if($pre_post)
                            <a href="{{route('singlePost', $pre_post->slug)}}">
                                <div class="text-darkBlue font-extralight uppercase text-sm">Prev post</div>
                                <span class="text-blue-500 font-medium text-xs">{{$pre_post->title}}</span>
                            </a>
                        @endif
                    </div>
                    <div class="text-right">
                        @if($next_post)
                            <a href="{{route('singlePost', $next_post->slug)}}">
                                <div class="text-darkBlue font-extralight uppercase text-sm">Next post</div>
                                <span class="text-blue-500 font-medium text-xs">{{$next_post->title}}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </section>
            <!-- Pagination END-->

            <!-- Author START-->
            <section class="author border border-[#CDCDCD] p-5 lg:p-11 mt-16 font-inter">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 lg:gap-10 items-center">
                    @if($post->created_by_user)
                        <img class="w-full justify-self-center" src="{{asset('admin_build/upload/user/'.$post->created_by_user->image)}}" alt="{{$post->created_by_user->name}}">
                        <div class="lg:p-2 lg:col-span-2">
                            <h6 class="text-2xl lg:text-3xl uppercase text-[#1D2122]">{{$post->created_by_user->name}}</h6>
                            <span class="text-sm italic text-[#3E3E3E] opacity-60">{{$post->created_by_user->designation}}</span>
                            <p class="text-sm text-[#3E3E3E] mt-4 text-justify">{{$post->created_by_user->about}}</p>
                        </div>
                    @endif
                </div>
            </section>
            <!-- Author END-->
    
            <!-- Related post START-->
            <section class="mt-16 font-inter">
                <h4 class="text-xl lg:text-3xl text-darkBlue">Related Posts</h4>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mt-5">
                    @foreach($related_posts as $category_related_post)
                        <div class="flex flex-col bg-white">
                            <img class="object-cover object-center min-h-[200px] max-h-[200px]" src="{{asset('admin_build/upload/post/'.$category_related_post->image)}}" alt="{{$category_related_post->slug}}">
                            <h3 class="text-xl lg:text-2xl font-medium text-black mt-2 p-4">{{$category_related_post->title}}</h3>
                            <p class="text-sm font-light text-black h-full px-4">{{Str::limit($category_related_post->body_text, 200, ' ...')}}</p>
                            <div class="flex items-center justify-between font-light mt-5 p-4">
                                <a href="{{route('singlePost', $category_related_post->slug)}}" class="text-sm text-blue-500">Read More</a>
                                <span class="text-xs text-black">{{date("M d, Y", strtotime($category_related_post->create_datetime))}}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
            <!-- Related post END-->
        </div>

        <div class="right-sidebar text-darkBlue">
            <!-- Recent Articles START-->
            <section class="recent-articles bg-lightBlue p-7">
                <h5 class="text-xl font-bold leading-none uppercase">Recent Articles</h5>
                <ul class="text-xs font-light">
                    @foreach($recent_posts as $recent_post)
                      <li class="my-5"><a href="{{route('singlePost', $recent_post->slug)}}">{{$recent_post->title}}</a></li>
                    @endforeach
                </ul>
            </section>
            <!-- Recent Articles END-->

            <!-- Categories START-->
            <section class="categories bg-lightBlue p-7 mt-3">
                <h5 class="text-xl font-bold leading-none uppercase">Categories</h5>
                <ul class="text-xs font-light mt-5">
                    @forelse($categories as $category)
                        <li class="mt-5 {{in_array($category->id, $post_categories->pluck('id')->toArray()) ? 'active' : ''}}">
                            <a href="{{route('resources')}}?category={{$category->name}}">
                                <svg class="inline-block" width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M4.08398 9.91667L9.91732 4.08333M9.91732 4.08333H4.08398M9.91732 4.08333V9.91667" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                {{$category->name}}
                            </a>
                        </li>
					@empty
					
                    <li class="my-5">No Categories</li>
                
                    @endforelse
                </ul>
            </section>
            <!-- Categories END-->

            <!-- Popular Tags START-->
            <section class="popular-tags bg-lightBlue p-7 mt-3">
                <h5 class="text-xl font-bold leading-none uppercase">Popular Tags</h5>
                <div class="container mt-3">
                    @forelse($popular_tags as $popular_tag)
                        <span class="inline-block focus:bg-normalBlue focus:text-lightBlue focus:font-bold text-sm bg-white text-darkBlue px-5 py-2 rounded-full mt-2">{{$popular_tag->name}}</span>
                    @empty
						<li class="my-5">No Tags</li>
					@endforelse
                </div>
            </section>
            <!-- Popular Tags END-->

            <!-- Comments START-->
            {{-- <section class="comments bg-lightBlue rounded-lg p-7 mt-3">
                <h5 class="text-xl font-bold leading-none uppercase">Comments</h5>
                <ul class="text-xs font-light">
                    <li class="my-5">No Comments</li>
                </ul>
            </section> --}}
            <!-- Comments END-->
        </div>
    </div>
</div>
@endsection
