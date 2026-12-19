@extends('layouts/main')

@section('container')
<!-- ...:::: Start Breadcrumb Section:::... -->
<div class="breadcrumb-section">
	<div class="breadcrumb-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-12 d-flex justify-content-between justify-content-md-between  align-items-center flex-md-row flex-column">
					<h3 class="breadcrumb-title">Contact Us</h3>
				</div>
			</div>
		</div>
	</div>
</div> <!-- ...:::: End Breadcrumb Section:::... -->

@foreach($Configuration as $c)
<!-- ...::::Start Map Section:::... -->
<div class="map-section">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="mapouter">
					<div class="gmap_canvas">
						<iframe id="gmap_canvas" src="{{ $c->maps }}"></iframe>
					</div>
				</div>
			</div>
		</div>
	</div>
</div> <!-- ...::::End  Map Section:::... -->
@endforeach

<!-- ...::::Start Contact Section:::... -->
<div class="contact-section">
	<div class="container">
		<div class="row">
			<div class="col-lg-4">
				@foreach($Configuration as $c)
				<!-- Start Contact Details -->
				<div class="contact-details-wrapper section-top-gap-100">
					<div class="contact-details">
						<!-- Start Contact Details Single Item -->
						<div class="contact-details-single-item">
							<div class="contact-details-icon">
								<i class="fa fa-phone"></i>
							</div>
							<div class="contact-details-content contact-phone">
								<a href="https://wa.me/62{{ substr($c->no_contact, 1) }}?text=Terima%20Kasih%20Telah%20Menghubungi%20Kami%20,%0AApa%20Ada%20Yang%20Bisa%20Kami%20Bantu?">(+62){{ substr($c->no_contact, 1) }}</a>
							</div>
						</div> <!-- End Contact Details Single Item -->
						<!-- Start Contact Details Single Item -->
						<div class="contact-details-single-item">
							<div class="contact-details-icon">
								<i class="fa fa-globe"></i>
							</div>
							<div class="contact-details-content contact-phone">
								<a href="mailto:{{ $c->email }}">{{ $c->email }}</a>
							</div>
						</div> <!-- End Contact Details Single Item -->
						<!-- Start Contact Details Single Item -->
						<div class="contact-details-single-item">
							<div class="contact-details-icon">
								<i class="fa fa-map-marker"></i>
							</div>
							<div class="contact-details-content contact-phone">
								<span>Alamat Kami</span>
								<span>{{ $c->alamat }}</span>
							</div>
						</div> <!-- End Contact Details Single Item -->
					</div>
				</div> <!-- End Contact Details -->
				@endforeach
			</div>
			<div class="col-lg-8">
				<div class="contact-form section-top-gap-100">
					@if (session('status'))
					<div class="alert alert-success">
						{{  session('status') }}
					</div>
					@endif
					<h3>Masukan Saran Dan Kritik</h3>
					<form action="{{ url('tambah_kritik') }}" method="POST">
						@csrf
						<div class="row">
							<div class="col-lg-12">
								<div class="default-form-box mb-20">
									<label for="contact-name">Nama Pengirim</label>
									<input type="text" name="nama_pengirim" value="{{ old('nama_pengirim') }}" id="contact-name" required>
								</div>
							</div>
							<div class="col-lg-12">
								<div class="default-form-box mb-20">
									<label for="contact-message">Pesan Anda</label>
									<textarea id="contact-message" name="isi_pesan" cols="30" rows="10">{{ old('isi_pesan') }}</textarea>
								</div>
							</div>
							<div class="col-lg-12">
								<button class="contact-submit-btn" type="submit">SEND</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- ...::::ENd Contact Section:::... -->
@endsection
@include('layouts.header')
@include('layouts.footer')
@include('layouts.icon')