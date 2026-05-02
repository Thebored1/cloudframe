
@extends('admin.layouts.master')

@section('styles')

@endsection

@section('content')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Users</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Users</a></li>
            <li class="breadcrumb-item active" aria-current="page">Update User</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <div class="row">
        <div class="col-md-8 col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Update user</h4>
                </div>
                <div class="card-body">
                    @include('admin.layouts.components.alert')
                    <form class="form-horizontal" method="post" action="{{route('admin.user.save')}}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{$user->id}}">
                        <div class="">

                            
                            <div class="row mb-4">
                                <label for="name" class="col-md-3 form-label">Name <sup>*</sup></label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="name" name="name" value="{{old('name', $user->name)}}" placeholder="Enter name" autocomplete="off">
                                </div>
                            </div>
                           
                            <div class="row mb-4">
                                <label for="email" class="col-md-3 form-label">Email <sup>*</sup></label>
                                <div class="col-md-9">
                                    <input type="email" class="form-control" id="email" name="email" value="{{old('email', $user->email)}}" placeholder="Enter email" autocomplete="off">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="role" class="col-md-3 form-label">Role <sup>*</sup></label>
                                <div class="col-md-9">
                                    <select class="form-control" id="role" name="role">
                                        <option value=""> Choose ...</option>
                                        @foreach($roles as $role)
                                            <option value="{{$role->id}}" {{ $role->id == old('role', $user->role_id) ? 'selected' : ''}}>{{$role->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="designation" class="col-md-3 form-label">Designation </label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" id="designation" name="designation" value="{{old('designation', $user->designation)}}" placeholder="Enter designation" autocomplete="off">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <label for="designation" class="col-md-3 form-label">About </label>
                                <div class="col-md-9">
                                    <textarea class="form-control" id="about" name="about" placeholder="About user">{{old('about', $user->about)}}</textarea>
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
                    <img id="preview-img" src="{{!is_null($user->image) ? asset('admin_build/upload/user/'.$user->image) : asset('admin_build/upload/image-not-found.jpg')}}" width="360">
                </div>
            </div>
        </div>
      
    </div>

@endsection

@section('scripts')

<script>

$(document).ready(function() {
    $("#checkAll").click(function(){
        $('.checkpermission').not(this).prop('checked', this.checked);
    });
});

function readURL(input) {
    
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('#preview-img').attr('src', e.target.result);
        }

        reader.readAsDataURL(input.files[0]);
    }else{
        $('#preview-img').attr('src', "{{asset('/upload/image-not-found.jpg')}}");
    }
}

$(document).ready(function(){
 $("#image").change(function(){
    readURL(this);
});
});

</script>
	
@endsection
