
@extends('admin.layouts.master')

@section('styles')



@endsection

@section('content')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Roles</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Roles</a></li>
            <li class="breadcrumb-item active" aria-current="page">View Roles</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">List roles</h4>
                </div>
                <div class="card-body">
                    @include('admin.layouts.components.alert')
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap border-bottom" id="basic-datatable">
                            <thead>
                                <tr>
								    <th class="wd-20p border-bottom-0">Actions</th>
                                    <th class="wd-15p border-bottom-0">SN</th>
                                    <th class="wd-15p border-bottom-0">Role Name</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($roles as $role)
                                    <tr>
									    <td>
                                            <div class="btn-list">

                                                @if(auth()->user()->isAuthorized('update-role'))
                                                    <a href="{{route('admin.role.update', $role->id)}}" class="btn btn-sm btn-primary">
                                                        <span class="fe fe-edit"> </span>
                                                    </a>
                                                @endif

                                                @if(auth()->user()->isAuthorized('delete-role'))
                                                    <a href="{{route('admin.role.delete', $role->id)}}" class="btn  btn-sm btn-danger" onclick="return confirm('Are you sure to delete?')">
                                                        <span class="fe fe-trash-2"> </span>
                                                    </a>
                                                @endif
                                               
                                            </div>
                                        </td>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$role->name}}</td>
                                        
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

$(document).ready(function() {
    $("#checkAll").click(function(){
        $('.checkpermission').not(this).prop('checked', this.checked);
    });
});

</script>
	
@endsection
