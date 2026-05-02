@extends('website.layouts.main')

@section('content')
<button onclick="loadHTML()">Load</button>
    <div id="vikash" class="isolate">
    </div>
@endsection

@section('js-links')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
@endsection

@section('js')
    <script>
        function loadHTML() {
        fetch("{{asset('code_navigator/build/index.html')}}")
            .then(response => response.text())
            .then(text => document.getElementById('vikash').innerHTML = text);
        }
    </script>
@endsection
