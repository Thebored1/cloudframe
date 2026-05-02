
@extends('admin.layouts.master')

@section('styles')



@endsection

@section('content')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Users</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Users</a></li>
            <li class="breadcrumb-item active" aria-current="page">View Users</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">List users</h4>
                </div>
                <div class="card-body">
                    @include('admin.layouts.components.alert')
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap border-bottom" id="basic-datatable">
                            <thead>
                                <tr>
								    
									<th class="wd-20p border-bottom-0">Actions</th>
                                    <th class="wd-15p border-bottom-0">SN</th>
                                    <th class="wd-15p border-bottom-0">Name</th>
                                    <th class="wd-15p border-bottom-0">Email</th>
                                    <th class="wd-15p border-bottom-0">Role</th>
                                    <th class="wd-15p border-bottom-0">Username</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr>
									   
									    <td>
                                            <div class="btn-list">

                                                @if(auth()->user()->isAuthorized('update-user'))
                                                    <a href="{{route('admin.user.update', $user->id)}}" class="btn btn-sm btn-primary">
                                                        <span class="fe fe-edit"> </span>
                                                    </a>
                                                @endif

                                                @if(auth()->user()->isAuthorized('delete-user'))
                                                    <a href="{{route('admin.user.destroy', $user->id)}}" class="btn  btn-sm btn-danger">
                                                        <span class="fe fe-trash-2"> </span>
                                                    </a>
                                                @endif
                                               
                                            </div>
                                        </td>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$user->name}}</td>
                                        <td>{{$user->email}}</td>
                                        <td>{{$user->role->name}}</td>
                                        <td>{{$user->username}}</td>
                                        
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
