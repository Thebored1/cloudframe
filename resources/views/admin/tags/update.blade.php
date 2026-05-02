
@extends('admin.layouts.master')

@section('styles')

@endsection

@section('content')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Tags</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Tags</a></li>
            <li class="breadcrumb-item active" aria-current="page">Update Tag</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <div class="row">
        <div class="col-md-8 col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Update tag</h4>
                </div>
                <div class="card-body">
                    @include('admin.layouts.components.alert')
                    <form class="form-horizontal" method="post" action="{{route('admin.tag.save')}}">
                        @csrf
                        <input type="hidden" name="id" value="{{$tag->id}}">
                        <div class="">

                            <div class="row mb-4">
                                <label for="name" class="col-md-3 form-label">Name <sup>*</sup></label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $tag->name) }}" oninput="putslug(this);" placeholder="Enter name" autocomplete="off">
                                </div>
                            </div>
                           
                            <div class="row mb-4">
                                <label for="slug" class="col-md-3 form-label">Slug <sup>*</sup></label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="slug" name="slug" value="{{ old('name', $tag->slug) }}" placeholder="Enter slug" autocomplete="off">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="name" class="col-md-3 form-label">Description </label>
                                <div class="col-md-9">
                                    <textarea class="form-control" id="description" name="description" placeholder="Enter description">{{old('description', $tag->description)}}</textarea>
                                </div>
                            </div>

                            <div class="mb-0 mt-4 row justify-content-end">
                                <div class="col-md-9">
                                    <button class="btn btn-primary">Update</button>
                                </div>
                            </div>

                            
                        </div>
                        
                    </form>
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

</script>
	
@endsection
