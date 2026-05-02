
@extends('admin.layouts.master')

@section('styles')



@endsection

@section('content')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Posts</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Posts</a></li>
            <li class="breadcrumb-item active" aria-current="page">View Posts</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">List posts</h4>
                    <div class="card-options">
                        <a href="{{route('admin.post.create')}}" class="btn btn-primary">+ Create New Post</a>
                    </div>
                </div>
                <div class="card-body">
                    @include('admin.layouts.components.alert')
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap border-bottom" id="basic-datatable">
                            <thead>
                                <tr>
                                    <th class="wd-20p border-bottom-0">Actions</th>
                                    <th class="wd-15p border-bottom-0">SN</th>
                                    <th class="wd-15p border-bottom-0">Title</th>
                                    <th class="wd-15p border-bottom-0">Slug</th>
                                    <th class="wd-15p border-bottom-0">Tags</th>
                                    <th class="wd-15p border-bottom-0">Categories</th>
                                   <th class="wd-15p border-bottom-0">Description</th>
                                   {{-- <th class="wd-15p border-bottom-0">Meta Keywords</th>
                                   <th class="wd-15p border-bottom-0">Meta Description</th> --}}
                                    <th class="wd-15p border-bottom-0">Image</th>
                                    <th class="wd-15p border-bottom-0">Created By</th>
                                    <th class="wd-15p border-bottom-0">Status</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($posts as $post)
                                    <tr>
                                        <td>
                                            <div class="btn-list">

                                                
                                                    @if(auth()->user()->isAuthorized(['create-post', 'update-post']))
                                                        @if($post->status == 0)
                                                        <a href="{{route('admin.post.update', $post->id)}}" class="btn btn-sm btn-info">
                                                            Publish
                                                        </a>
                                                        @endif
                                                    @endif

                                                    @if(auth()->user()->isAuthorized(['create-post', 'update-post']))
                                                        @if($post->status == 1)
                                                        <a href="{{route('admin.post.update', $post->id)}}" class="btn btn-sm btn-info">
                                                            Unpublish
                                                        </a>
                                                        @endif
                                                    @endif
                                                    
                                                    @if(auth()->user()->isAuthorized('update-post'))
                                                        <a href="{{route('admin.post.update', $post->id)}}" class="btn btn-sm btn-primary">
                                                            <span class="fe fe-edit"> </span> Edit
                                                        </a>
                                                    @endif

                                                <a href="{{route('admin.post.delete', $post->id)}}" class="btn  btn-sm btn-danger" onclick="return confirm('Are you sure to delete?')">
                                                    <span class="fe fe-trash-2"> </span> Delete
                                                </a>

                                                <a href="{{route('post.show', $post->slug)}}" target="_blank" class="btn  btn-sm btn-secondary" ><span class="fe fe-eye"> </span> Preview
                                                </a>

                                               
                                            </div>
                                        </td>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$post->title}}</td>
                                        <td>{{$post->slug}}</td>
                                        <td>
                                            @if(count($post->tags) > 0)
                                               @foreach($post->tags as $tag)
                                                  {{!is_null($tag) ? $tag->tag->name : ''}},
                                               @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if(count($post->categories) > 0)
                                               @foreach($post->categories as $category)
                                                  {{!is_null($category) ? $category->category->name : ''}},
                                               @endforeach
                                            @endif
                                        </td>
                                        <td>{{$post->description}}</td>
                                        {{-- <td>{{$post->meta_keywords}}</td>
                                        <td>{{$post->meta_description}}</td> --}}
                                        <td style="width:80px;">
                                            <img src="{{!is_null($post->image) ? asset('admin_build/upload/post/'.$post->image) : asset('admin_build/upload/image-not-found.jpg')}}" height="60">
                                        </td>
                                        <td>
                                            {{$post->created_by_user->name}}
                                        </td>
                                        <td>
                                            @if($post->status == 0)
                                                <b>Draft</b> 
                                            @elseif ($post->status == 1)
                                                <b>Published</b>
                                            @elseif ($post->status == 2)
                                                <b>Unpublished</b>
                                            @endif
                                        </td>
                                        
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
      
    </div>

@endsection

@section('scripts')

<script>



</script>
	
@endsection
