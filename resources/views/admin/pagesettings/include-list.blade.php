  <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">List Pages with Categories</h4>
                </div>
                <div class="card-body">
                   
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap border-bottom" id="basic-datatable">
                            <thead>
                                <tr>
								    
									<th class="wd-20p border-bottom-0">Actions</th>
                                    <th class="wd-15p border-bottom-0">SN</th>
                                    <th class="wd-15p border-bottom-0">Page</th>
                                    <th class="wd-15p border-bottom-0">Categories</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pages as $page)
                                    <tr>
									   
									    <td>
                                            <div class="btn-list">

                                                {{-- @if(auth()->user()->isAuthorized('update-user')) --}}
                                                    <a href="{{route('admin.pagesetting.update', $page->id)}}" class="btn btn-sm btn-primary">
                                                        <span class="fe fe-edit"> </span>
                                                    </a>
                                                {{-- @endif --}}

                                                {{-- @if(auth()->user()->isAuthorized('delete-user')) --}}
                                                    <a href="{{route('admin.pagesetting.delete', $page->id)}}" class="btn  btn-sm btn-danger">
                                                        <span class="fe fe-trash-2"> </span>
                                                    </a>
                                                {{-- @endif --}}
                                               
                                            </div>
                                        </td>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$page->name}}</td>
                                        <td>
                                            @if(count($page->categories) > 0)
                                               @foreach($page->categories as $category)
                                               <span class="badge bg-secondary">{{$category->category->name}}</span> &nbsp;
                                               @endforeach
                                            @else
                                                No Categories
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