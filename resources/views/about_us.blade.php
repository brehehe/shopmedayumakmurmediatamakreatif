@extends('layouts/main')

@section('container')
<!-- ...:::: Start Breadcrumb Section:::... -->
<div class="breadcrumb-section">
	<div class="breadcrumb-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-12 d-flex justify-content-between justify-content-md-between  align-items-center flex-md-row flex-column">
					<h3 class="breadcrumb-title">About Us</h3>
				</div>
			</div>
		</div>
	</div>
</div> <!-- ...:::: End Breadcrumb Section:::... -->

@foreach($About as $a)
<!-- ...::::Start About Us Top Section:::... -->
<div class="about-us-top-area section-top-gap-100">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="about-us-top-img">
					<img class="img-fluid" src="{{ asset('image/'.$a->gambar) }}" style="width: 1170px; height: 610px;" alt="">
				</div>
				<div class="about-us-top-content text-center">
					<h4>Welcome To {{ $a->nama_toko }}!</h4>
					<p>{{ $a->deskripsi }}</p>
				</div>
			</div>
		</div>
	</div>
</div> <!-- End About Us Top Section:::... -->
@endforeach
@endsection
@include('layouts.header')
@include('layouts.footer')
@include('layouts.icon')