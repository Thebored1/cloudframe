@if(session()->has('success'))
    @php
        $class = 'success';
        $head = 'Success';
        $msg = session()->get('success');
    @endphp
@elseif(session()->has('error'))
    @php
        $class = 'danger';
        $head = 'Error';
        $msg = session()->get('error');
    @endphp
@endif

@if(session()->has('success') || session()->has('error'))
<div class="alert alert-{{ $class }} alert-dismissible" role="alert">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true">×</button>
    <strong>{{ $head }}!</strong> {{ $msg }}
  </div>
@endif

@if ($errors->any())

<div class="alert alert-danger alert-dismissible" role="alert">
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-hidden="true">×</button>
    <strong> Following validation errors occured. </strong>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{$error}}</li>
        @endforeach
    </ul>
  </div>

@endif
