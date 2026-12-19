@extends('layouts/main')

@section('container')
<!-- ...:::: Start Breadcrumb Section:::... -->
<div class="breadcrumb-section">
	<div class="breadcrumb-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-12 d-flex justify-content-between justify-content-md-between  align-items-center flex-md-row flex-column">
					<h3 class="breadcrumb-title">Iklan</h3>
				</div>
			</div>
		</div>
	</div>
</div> <!-- ...:::: End Breadcrumb Section:::... -->

@foreach($Configuration as $a)
<!-- ...::::Start About Us Top Section:::... -->
<div class="about-us-top-area section-top-gap-100">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<div class="about-us-top-content text-left">
					<h4>{!! $a->deskripsi_iklan !!}</h4>
					<p style="float: right; font-size: 20px">
                        <a href="https://wa.me/62{{ substr($a->no_contact, 1) }}?text=Terima%20Kasih%20Telah%20Menghubungi%20Kami%20,%0AKami%20Ada%20Yang%20Bisa%20Kami%20Bantu?" style="background-color: #7DCD00;color: white; padding: 5px;"><< Klik Jika Ingin Memasang Iklan >></a>
                    </p>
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