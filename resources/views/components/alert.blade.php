@extends('layouts.app')
@section('content')
<div class="alert alert-{{ $type }}">
    {{ $message }}
</div>
@endsection
