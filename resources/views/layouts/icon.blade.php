@section('icon')
@foreach($Configuration as $c)
<link rel="shortcut icon" href="{{ asset('image/'.$c->icon) }}" type="image/png">
@endforeach
@endsection