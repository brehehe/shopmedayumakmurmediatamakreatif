@extends('layouts/main')

@section('container')
<!-- ...:::: Start Breadcrumb Section:::... -->
<div class="breadcrumb-section">
	<div class="breadcrumb-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-12 d-flex justify-content-between justify-content-md-between  align-items-center flex-md-row flex-column">
					<h3 class="breadcrumb-title">Blog</h3>
				</div>
			</div>
		</div>
	</div>
</div> <!-- ...:::: End Breadcrumb Section:::... -->

<!-- ...:::: Start Blog Section:::... -->
<div class="blog-section">
	<div class="container">
		<div class="row ">
			<div class="col-12">
				<div class="blog-full-width-wrapper">
					<div class="row">
                        @if(!empty($Blog))
                        @forelse($Blog as $b)
                        <div class="col-lg-4 col-md-6 col-12">
                            @php
                            $link = str_replace(' ','_', $b->judul);
                            $href = str_replace('?','%3f', $link);
                            @endphp
                            <div class="blog-feed-single">
                                <a href="{{ url('blog_v/'.$href) }}" class="blog-feed-img-link">
                                    <img src="{{ asset('image/'.$b->gambar) }}" alt="" class="blog-feed-img">
                                </a>
                                <div class="blog-feed-content">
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
                                    <h5 class="blog-feed-link"><a href="{{ url('/blog_v/'.$href) }}">{{ $b->judul }}</a></h5>
                                </div>
                            </div><!-- End Blog Feed Single -->

                        </div>
                        @empty
                        <div class="blog-full-width-wrapper">
                            <div class="row">
                                <div class="col-lg-12 col-md-6 col-12 text-center">
                                    <h2>Record Not Found!!</h2>
                                </div>
                            </div>
                        </div>
                        @endforelse
                        @endif
                    </div>
                </div>
                
                <!-- Start Pagination -->
                {{ $Blog->links() }}
                <!-- End Pagination -->
            </div>
        </div>
    </div>
</div> <!-- ...:::: End Blog Section:::... -->

<!-- ...:::: Start Company Logo Section:::... -->
<div class="company-logo-section section-top-gap-100">
	<!-- Start Company Logo Wrapper -->
	<div class="company-logo-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="company-logo-slider">
						<!-- Start Company logo Single -->
						@foreach($Store as $s)
						<div class="company-logo-single">
							<img src="{{ asset('image/'.$s->logo) }}" style="width: 150px; height: 100px;" class="img-fluid company-logo-image">
						</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</div> <!-- End Company Logo Wrapper -->
</div> <!-- ...:::: End Company Logo Section:::... -->
@endsection
@include('layouts.header')
@include('layouts.footer')
@include('layouts.icon')