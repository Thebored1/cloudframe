
@extends('admin.layouts.master')

@section('styles')
<style>
    .form-table-container {
        height: 285px;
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
        <h1 class="page-title">Page setting</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Pages</a></li>
            <li class="breadcrumb-item active" aria-current="page">Page Setting</li>
        </ol>
    </div>
    <!-- PAGE-HEADER END -->

    <div class="row">
        <div class="col-md-12 col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Set page with category</h4>
                </div>
                <div class="card-body">
                    @include('admin.layouts.components.alert')
                    <form method="post" action="{{route('admin.pagesetting.save')}}">
                        @csrf
                        <input type="hidden" name="id" value="">
                        <div class="">
                            <div class="form-group">
                                <label for="rolename" class="form-label">Pages</label>
                                <select class="form-control" id="page" name="page">
                                    <option value="">Choose ...</option>
                                    @foreach($pages as $page)
                                        <option value="{{$page->id}}" {{$page->id == $cpage->id ? 'selected' : ''}}>{{$page->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                           
                            

                            <div class="form-group">
                                <label for="rolename" class="form-label form-label-table">Categories <sub>( Check categories you want to assign this page.)</sub>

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
                                            @foreach($categories as $category)
                                                <tr>
                                                    <th scope="row">
                                                        <input type="checkbox" class="checkcategories" name="categories[]" value="{{$category->id}}" {{in_array($category->id, $cpage->categories->pluck('category_id')->toArray()) ? 'checked' : ''}}>
                                                    </th>
                                                    <td>{{$category->name}}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
						{{-- dump(old('permissions')[]) --}}
							{{-- (collect(old('permissions'))) --}}
                        <button class="btn btn-primary mt-4 mb-0">Submit</button>
                    </form>
                </div>
            </div>
        </div>
      
    </div>
  {{-- dd($pages) --}}
  @include('admin.pagesettings.include-list', compact('page'))

@endsection

@section('scripts')

<script>

$(document).ready(function() {
    $("#checkAll").click(function(){
        $('.checkcategories').not(this).prop('checked', this.checked);
    });
});

function isAdmin(){
    if($("#is_admin").is(":checked")){
       $(".checkcategories").prop("checked", true);
       $(".checkcategories").prop("disabled", true); 
       $("#checkAll").prop("checked", true);
       $("#checkAll").prop("disabled", true);
    }else{
        $(".checkcategories").prop("checked", false);
        $(".checkcategories").prop("disabled", false);
        $("#checkAll").prop("checked", false);
        $("#checkAll").prop("disabled", false);
    }
}

</script>
	
@endsection
