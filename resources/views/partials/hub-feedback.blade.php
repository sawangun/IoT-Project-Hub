@push('styles')
<link rel="stylesheet" href="{{ asset('css/hub-forms.css') }}">
@endpush
@if(session('success'))<p role="status">{{ session('success') }}</p>@endif
@if($errors->any())<div role="alert" class="hub-card">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
