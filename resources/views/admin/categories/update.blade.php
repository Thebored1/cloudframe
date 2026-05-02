
@extends('admin.layouts.master')

@section('styles')

@endsection

@section('content')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Categories</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Categories</a></li>
            <li class="breadcrumb-item active" aria-current="page">Update Category</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <div class="row">
        <div class="col-md-8 col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Update category</h4>
                </div>
                <div class="card-body">
                    @include('admin.layouts.components.alert')
                    <form class="form-horizontal" method="post" action="{{route('admin.category.save')}}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{$category->id}}">
                        <div class="">

                            <div class="row mb-4">
                                <label for="name" class="col-md-3 form-label">Name <sup>*</sup></label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="name" name="name" oninput="putslug(this);" placeholder="Enter name" value="{{old('name', $category->name)}}" autocomplete="off">
                                </div>
                            </div>
                           
                            <div class="row mb-4">
                                <label for="slug" class="col-md-3 form-label">Slug <sup>*</sup></label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="slug" name="slug" value="{{old('name', $category->slug)}}" placeholder="Enter slug" autocomplete="off">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="parent_category" class="col-md-3 form-label">Parent Category <sup>*</sup></label>
                                <div class="col-md-9">
                                    <select class="form-control" id="parent_category" name="parent_category">
                                        <option value="">Choose ...</option>
                                        @foreach($categories as $pcategory)
                                            <option value="{{$pcategory->id}}" {{$pcategory->id == old('parent_category', $category->parent_category_id) ? 'selected' : ''}}>{{$pcategory->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="name" class="col-md-3 form-label">Description </label>
                                <div class="col-md-9">
                                    <textarea class="form-control" id="description" name="description" placeholder="Enter description">{{old('description', $category->description)}}</textarea>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="name" class="col-md-3 form-label">Image </label>
                                <div class="col-md-9">
                                    <input type="file" class="form-control" id="image" name="image">
                                
                                </div>
                            </div>

                            <div class="mb-0 mt-4 row justify-content-end">
                                <div class="col-md-9">
                                    <button class="btn btn-primary">Submit</button>
                                </div>
                            </div>

                            
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Image preview</h4>
                </div>
                <div class="card-body">
                    <img id="preview-img" src="{{!is_null($category->image) ? asset('admin_build/upload/category/'.$category->image) : asset('admin_build/upload/image-not-found.jpg')}}" width="360">
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')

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

$(document).ready(function(){
 $("#image").change(function(){
    readURL(this);
});
});
</script>
	
@endsection
