
@extends('admin.layouts.master')

@section('styles')



@endsection

@section('content')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Tags</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Tags</a></li>
            <li class="breadcrumb-item active" aria-current="page">View Tags</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">List tags</h4>
                    <div class="card-options">
                        @if(auth()->user()->isAuthorized('create-tag'))
                            <a href="{{route('admin.tag.create')}}" class="btn btn-primary">+ Create New Tag</a>
                        @endif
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
                                    <th class="wd-15p border-bottom-0">Tag</th>
                                    <th class="wd-15p border-bottom-0">Slug</th>
                                    <th class="wd-15p border-bottom-0">Description</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tags as $tag)
                                    <tr>
									
									    <td>
                                            <div class="btn-list">

                                                @if(auth()->user()->isAuthorized('update-tag'))
                                                    <a href="{{route('admin.tag.update', $tag->id)}}" class="btn btn-sm btn-primary">
                                                    <span class="fe fe-edit"> </span>
                                                    </a>
                                                @endif

                                                @if(auth()->user()->isAuthorized('delete-tag'))
                                                    <a href="{{route('admin.tag.delete', $tag->id)}}" class="btn  btn-sm btn-danger" onclick="return confirm('Are you sure to delete?')">
                                                        <span class="fe fe-trash-2"> </span>
                                                    </a>
                                                @endif
                                               
                                            </div>
                                        </td>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$tag->name}}</td>
                                        <td>{{$tag->slug}}</td>
                                        <td>{{$tag->description}}</td>
                                        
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
