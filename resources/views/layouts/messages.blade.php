@if($errors->any())
    <div class="error-mess">
        @foreach($errors->all() as $error)
            <p> {{ $error }}</p>
        @endforeach
    </div>
@endif

@if(session('success'))
    <div class="success-mess">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="error-mess">
        {{ session('error') }}
    </div>
@endif
