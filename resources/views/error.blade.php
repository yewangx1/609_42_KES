<div class="container mt-2">
    @error('email')
        <div class="alert alert-warning">{{ $message }}</div>
    @enderror
    
    @error('password')
        <div class="alert alert-warning">{{ $message }}</div>
    @enderror
    
    @error('error')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    @error('success')
        <div class="alert alert-success">{{ $message }}</div>
    @enderror

    @if(session('message'))
        <div class="alert alert-danger">{{ session('message') }}</div>
    @endif
</div>