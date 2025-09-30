@if(session('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
@endif

