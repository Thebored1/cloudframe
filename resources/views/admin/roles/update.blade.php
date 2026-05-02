
@extends('admin.layouts.master')

@section('styles')
<style>
    .form-table-container {
        height: 300px;
        overflow-y: scroll;
    }
    .form-label-table {
        margin-top: 20px;
        margin-bottom: 15px;
        font-size: 15px;
    }
    sub{
        color: grey;
    }
</style>


@endsection

@section('content')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Roles</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Roles</a></li>
            <li class="breadcrumb-item active" aria-current="page">Update Role</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Update role</h4>
                </div>
                <div class="card-body">
                    @include('admin.layouts.components.alert')
                    <form method="post" action="{{route('admin.role.save')}}">
                        @csrf
                        <input type="hidden" name="id" value="{{$role->id}}">
                        <div class="">
                            <div class="form-group">
                                <label for="rolename" class="form-label">Role Name</label>
                                <input type="text" class="form-control" id="rolename" name="rolename" placeholder="Enter role name" value="{{$role->name}}" autocomplete="rolename">
                            </div>
                           
                            <label class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" name="is_admin" id="is_admin" value="1" {{$role->is_admin == 1 ? 'checked' : ''}} onclick="isAdmin();">
                                    <span class="custom-control-label">Is this role will hold superuser privileges
                                    </span>
                            </label>

                            <div class="form-group">
                                <label for="rolename" class="form-label form-label-table">Permissions <sub>( Check permissions you want to assign this role.)</sub>

                                </label>
                               
                                <div class="table-responsive form-table-container">
                                    <table class="table card-table table-vcenter text-nowrap">
                                        <thead >
                                            <tr>
                                                <th><label><input type="checkbox" id="checkAll"> Check All</label></th>
                                                <th>Name</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($permissions as $permission)
                                              
                                                <tr>
                                                    <th scope="row">
                                                        <input type="checkbox" class="checkpermission" name="permissions[]" value="{{$permission->id}}"
                                                        {{in_array($permission->id, $role->permissions->pluck('id')->toArray()) ? 'checked' : ''}}
                                                        {{$role->is_admin == 1 ? 'disabled' : ''}}
                                                        >
                                                    </th>
                                                    <td>{{$permission->name}}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                        <button class="btn btn-primary mt-4 mb-0">Submit</button>
                    </form>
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

function isAdmin(){
    if($("#is_admin").is(":checked")){
       $(".checkpermission").prop("checked", true);
       $(".checkpermission").prop("disabled", true); 
       $("#checkAll").prop("checked", true);
       $("#checkAll").prop("disabled", true);
    }else{
        $(".checkpermission").prop("checked", false);
        $(".checkpermission").prop("disabled", false);
        $("#checkAll").prop("checked", false);
        $("#checkAll").prop("disabled", false);
    }
}

</script>
	
@endsection
