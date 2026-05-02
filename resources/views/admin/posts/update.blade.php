
@extends('admin.layouts.master')

@section('styles')

<link rel="stylesheet" href="https://unpkg.com/jodit@4.0.1/es2021/jodit.min.css" />
<script src="https://unpkg.com/jodit@4.0.1/es2021/jodit.min.js"></script>
<link rel="stylesheet" href="{{asset('admin_build/fonts/Inter/Inter-VariableFont_opsz,wght.ttf')}}">

@endsection

@section('content')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Posts</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Posts</a></li>
            <li class="breadcrumb-item active" aria-current="page">Create Post</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->
    <form method="post" id="postform" action="{{route('admin.post.save')}}" enctype="multipart/form-data">
        <div class="row">
            
                @csrf
                <input type="hidden" name="id" value="{{$post->id}}">
                <input type="hidden" name="action" id="action" value="0">
                <div class="col-md-12 col-xl-12">
                    @include('admin.layouts.components.alert')
                </div>
                <div class="col-md-8 col-xl-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Post @if($post->status == 0)
                                                            ( Draft )
                                                        @elseif ($post->status == 1)
                                                            ( Published )
                                                        @elseif ($post->status == 2)
                                                            ( Unpublished )
                                                        @endif</h4>
                        </div>
                        <div class="card-body">
                                <div class="">
                                    <div class="form-group">
                                        <label for="slug" class="form-label">Title <sup>*</sup></label>
                                        <input type="text" class="form-control" id="title" name="title" oninput="putslug(this);" placeholder="Enter title" value="{{$post->title}}" autocomplete="off">
                                    </div>

                                    <div class="form-group">
                                        <label for="slug" class="form-label">Intro/ Summary</label>
                                        <textarea class="form-control" id="body_text" name="body_text" placeholder="Enter intro/ Summary">{{ $post->body_text }}</textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <textarea class="col-md-12 form-control" rows="13" id="editor" name="body" placeholder="Enter body">{{$post->body}}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="slug" class="form-label">Slug <sup>*</sup></label>
                                        <input type="text" class="form-control" id="slug" name="slug" placeholder="Enter slug" autocomplete="off" value="{{$post->slug}}">
                                    </div>

                                    <label class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" name="is_press_release" id="is_press_release" value="1" {{ $post->is_press_release == 1 ? 'checked' : ''}}>
                                        <span class="custom-control-label">Is this Press Release
                                        </span>
                                    </label>

                                    <center>
                                        @if($post->status == 0)
                                            <button type="button" onclick="postformsave(0);" class="btn btn-primary mt-4 mb-0">Draft</button>
                                            <button type="button" onclick="postformsave(1);" class="btn btn-primary mt-4 mb-0">Publish</button>
                                        @elseif($post->status == 1)
                                            <button type="button" onclick="postformsave(1);" class="btn btn-primary mt-4 mb-0">Update</button>
                                            <button type="button" onclick="postformsave(2);" class="btn btn-primary mt-4 mb-0">Unpublish</button>
                                        @elseif($post->status == 2)
                                            <button type="button" onclick="postformsave(1);" class="btn btn-primary mt-4 mb-0">Publish</button>
                                        @endif
                                    </center>
                                
                                
                                </div>
                                
                            
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xl-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Tags & Categories</h4>
                        </div>
                        <div class="card-body">
                        
                                <div class="">
                                
                                    <div class="form-group">
                                        <label for="slug" class="form-label">Tags <sup>*</sup></label>
                                        <select multiple="multiple" class="multiselect" id="tags" name="tags[]">
                                            @foreach($tags as $tag)
                                              <option value="{{$tag->id}}" {{in_array($tag->id, $post->tags->pluck('tag_id')->toArray()) ? 'selected' : ''}}>{{$tag->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="slug" class="form-label">Category <sup>*</sup></label>
                                        <div class="border border-gray py-0" style="height:150px; overflow-y:scroll">
                                            @foreach($categories as $category)
                                                <div style="margin-left: {{$category['margin']}}px">
                                                    <input type="checkbox" name="categories[]"  value="{{$category['id']}}" {{in_array($category['id'], $post->categories->pluck('category_id')->toArray()) ? 'checked' : ''}}> {{$category['name']}}
                                                </div>
                                            @endforeach
                                        </div>
                                        <!--Vikash commented this block--->
                                        {{-- <div class="panel panel-default active">
                                            <div class="panel-heading " role="tab" id="headingOne">
                                                <h4 class="panel-title">
                                                    <a role="button" data-bs-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">

                                                        Select Categories
                                                    </a>
                                                </h4>
                                            </div>
                                            <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                                                <div class="panel-body">
                                                    @foreach($categories as $category)
                                                        <div style="margin-left: {{$category['margin']}}px">
                                                            <input type="checkbox" name="categories[]"  value="{{$category['id']}}" {{in_array($category['id'], $post->categories->pluck('category_id')->toArray()) ? 'checked' : ''}}> {{$category['name']}}
                                                        </div>
                                                    
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div> --}}
                                        <!--Vikash commented this block---->
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="slug" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" placeholder="Enter description">{{$post->description}}</textarea>
                                    </div>
                                    <?php
                                        $create_datetime = '';
                                        if(!is_null($post->create_datetime)){
                                            $date = explode(" ", $post->create_datetime);
                                            $time = explode(":", $date[1]);
                                            $create_datetime = $date[0].'T'.$time[0].':'.$time[1];
                                        }
                                    ?>
                                    <div class="form-group">
                                        <label for="slug" class="form-label">Datetime</label>
                                        <input type="datetime-local" class="form-control" id="datetime" name="create_datetime" value="{{$create_datetime}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="slug" class="form-label">Meta Keywords</label>
                                        <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" value="{{$post->meta_keywords}}">
                                    </div>
                                    <div class="form-group">
                                        <label for="slug" class="form-label">Meta Description (Snippet)</label>
                                        <textarea class="form-control" id="meta_description" name="meta_description">{{$post->meta_description}}</textarea>
                                    </div>
									<div class="form-group">
                                        <label for="slug" class="form-label">Post Created By</label>
                                        <select class="form-control" id="created_by" name="created_by">
                                            @foreach($users as $user)
                                              <option value="{{$user->id}}" {{$user->id == $post->created_by}}>{{$user->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="pdf" class="form-label">PDF Upload</label>
                                        <input type="file" class="form-control" id="pdf" name="pdf">
                                    </div>
                                    <div class="form-group">
                                        <label for="image" class="form-label">Featured Image</label>
                                        <input type="file" class="form-control" id="image" name="image">
                                    </div>
                                    <img id="preview-img" src="{{!is_null($post->image) ? asset('admin_build/upload/post/'.$post->image) : asset('admin_build/upload/image-not-found.jpg')}}" width="360">
                                </div>
                            
                        
                            
                        </div>
                    </div>
                </div>
            
        </div>
    </form>

@endsection

@section('scripts')

<!-- MULTI SELECT JS-->
<script src="{{asset('build/assets/plugins/multipleselect/multiple-select.js')}}"></script>
<script src="{{asset('build/assets/plugins/multipleselect/multi-select.js')}}"></script>

<!-- ACCORDION JS -->
<script src="{{asset('build/assets/plugins/accordion/accordion.min.js')}}"></script>
<script src="{{asset('build/assets/plugins/accordion/accordion.js')}}"></script>

<script>

function slugify(str) {
  return String(str)
    .normalize('NFKD') // split accented characters into their base characters and diacritical marks
    .replace(/[\u0300-\u036f]/g, '') // remove all the accents, which happen to be all in the \u03xx UNICODE block.
    .trim() // trim leading or trailing whitespace
    .toLowerCase() // convert to lowercase
    .replace(/[^a-z0-9 -]/g, '') // remove non-alphanumeric characters
    .replace(/\s+/g, '-') // replace spaces with hyphens
    .replace(/-+/g, '-'); // remove consecutive hyphens
}

function putslug(self){
    $("#slug").val(slugify(self.value));
}


function readURL(input) {
    
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#preview-img').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }else{
        $('#preview-img').attr('src', "{{asset('admin_build/upload/image-not-found.jpg')}}");
    }
}

function toLocalISOString(date) {
  const localDate = new Date(date - date.getTimezoneOffset() * 60000); 

  // Optionally remove second/millisecond if needed
  localDate.setSeconds(null);
  localDate.setMilliseconds(null);
  return localDate.toISOString().slice(0, -1);
}

window.addEventListener("load", () => {
    if(document.getElementById("datetime").value == ''){
        document.getElementById("datetime").value = toLocalISOString(new Date());
    }
});

$(document).ready(function(){
 $("#image").change(function(){
    readURL(this);
 });
});

function postformsave(action){
    $('#action').val(action);
    $('#postform').submit();

}

</script>



<script>
    const editor = Jodit.make('#editor', {
        //saveHeightInStorage: true,
        height: 'auto',
        //width: '100%',
        //minWidth: 1000,
        minHeight: 400,
        //maxWidth: 1600,
        maxHeight: 1200,
        uploader: {
            url: '{{ route('ckeditor.upload').'?_token='.csrf_token() }}'
        },
        controls: {
            font: {
                // Redefine font.list
                list: Jodit.atom({
                    'Inter': 'Inter',
                })
            }
        },
        style: {
            fontFamily: 'Inter'
        }
    });
</script>

@endsection
