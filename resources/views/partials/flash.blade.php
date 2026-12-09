@if (session('success'))
    <div class="alert alert-success" data-flash="auto" role="status">
        <span class="alert-icon">✓</span>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger" data-flash="auto" role="alert">
        <span class="alert-icon">!</span>
        <div>{{ session('error') }}</div>
    </div>
@endif

@if (session('status'))
    <div class="alert alert-info" data-flash="auto" role="status">
        <span class="alert-icon">i</span>
        <div>{{ session('status') }}</div>
    </div>
@endif

@if (isset($errors) && $errors->any())
    <div class="alert alert-danger" data-flash="sticky" role="alert">
        <span class="alert-icon">!</span>
        <div>
            <strong>Periksa kembali isian Anda.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
