@extends('layouts/main')

@section('container')
@foreach($blog as $b)
<!-- ...:::: Start Breadcrumb Section:::... -->
<div class="breadcrumb-section">
	<div class="breadcrumb-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-12 d-flex justify-content-between justify-content-md-between  align-items-center flex-md-row flex-column">
					<h3 class="breadcrumb-title">Blog : {{ $b->judul }}</h3>
				</div>
			</div>
		</div>
	</div>
</div> <!-- ...:::: End Breadcrumb Section:::... -->
<!-- ...:::: Start Blog Single Section:::... -->
<div class="blog-single-section">
	<div class="container">
		<div class="row flex-column-reverse flex-lg-row-reverse">
			<div class="col-lg-12">
				<!-- Start Blog Single Content Area -->
				<div class="blog-single-wrapper">
					<div class="blog-single-img">
						<img class="img-fluid" src="{{ asset('image/'.$b->gambar) }}" alt="">
					</div>
					<div class="blog-feed-post-meta">
						<span>By:</span>
						@if(!empty($b->created_at))
						<a href="" class="blog-feed-post-meta-author">Admin </a> -
						@elseif(!empty($b->updated_at))
						<a href="" class="blog-feed-post-meta-author">Admin (Update)</a> -
						@endif

						@if(!empty($b->created_at))
						<a href="" class="blog-feed-post-meta-date">{{ $b->created_at }}</a>
						@elseif(!empty($b->updated_at))
						<a href="" class="blog-feed-post-meta-date"> {{ $b->updated_at }}</a>
						@endif
					</div>
					<h4 class="post-title">Blog image post</h4>
					<div class="para-content">
						{!! $b->deskripsi !!}
					</div>
				</div> <!-- End Blog Single Content Area -->
			</div> <!-- End Shop Product Sorting Section  -->
		</div>
	</div>
</div> <!-- ...:::: End Blog Single Section:::... -->
@endforeach
@endsection
@include('layouts.header')
@include('layouts.footer')
@include('layouts.icon')