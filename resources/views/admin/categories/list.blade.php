
@extends('admin.layouts.master')

@section('styles')



@endsection

@section('content')

    <!-- PAGE-HEADER -->
    <div class="page-header">
        <h1 class="page-title">Categories</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Categories</a></li>
            <li class="breadcrumb-item active" aria-current="page">View Categories</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">List categories</h4>
					
					@if(auth()->user()->isAuthorized('create-category'))
						<div class="card-options">
							<a href="{{route('admin.category.create')}}" class="btn btn-primary">+ Create New Category</a>
						</div>
					@endif
                </div>
                <div class="card-body">
                    @include('admin.layouts.components.alert')
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap border-bottom" id="basic-datatable">
                            <thead>
                                <tr>
								    <th class="wd-20p border-bottom-0">Actions</th>
                                    <th class="wd-15p border-bottom-0">SN</th>
                                    <th class="wd-15p border-bottom-0">Category</th>
                                    <th class="wd-15p border-bottom-0">Slug</th>
                                    <th class="wd-15p border-bottom-0">Parent Category</th>
                                    <th class="wd-15p border-bottom-0">Description</th>
                                    <th class="wd-15p border-bottom-0">Image</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $category)
                                    <tr>
									    <td>
                                            <div class="btn-list">
											
                                                @if(auth()->user()->isAuthorized('update-category'))
													<a href="{{route('admin.category.update', $category->id)}}" class="btn btn-sm btn-primary">
														<span class="fe fe-edit"> </span>
													</a>
												@endif
												
												@if(auth()->user()->isAuthorized('delete-category'))
													<a href="{{route('admin.category.delete', $category->id)}}" class="btn  btn-sm btn-danger" onclick="return confirm('Are you sure to delete?')">
														<span class="fe fe-trash-2"> </span>
													</a>
                                                @endif
												
                                            </div>
                                        </td>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$category->name}}</td>
                                        <td>{{$category->slug}}</td>
                                        <td>{{!is_null($category->parent_category) ? $category->parent_category->name : ''}}</td>
                                        <td>{{$category->description}}</td>
                                        <td>
                                            <img src="{{!is_null($category->image) ? asset('admin_build/upload/category/'.$category->image) : asset('admin_build/upload/image-not-found.jpg')}}" height="60">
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
