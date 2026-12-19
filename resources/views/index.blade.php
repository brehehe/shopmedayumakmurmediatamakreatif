@extends('layouts/main')
@section('container')
@if(!empty($Slider))
@forelse($Slider as $d)
<!-- ...:::: Start Hero Area Section:::... -->
<div class="hero-area">
    <div class="hero-area-wrapper hero-slider-dots fix-slider-dots">
        <!-- Start Hero Slider Single -->
        <div class="hero-area-single">
            <div class="hero-area-bg">
                <img class="hero-img" src="{{ asset('image/'.$d->gambar) }}" alt="" style="object-fit: cover !important">
            </div>
        </div> <!-- End Hero Slider Single -->
    </div>
</div> <!-- ...:::: End Hero Area Section:::... -->
@empty
<!-- ...:::: Start Hero Area Section:::... -->
<div class="hero-area">
    <div class="hero-area-wrapper hero-slider-dots fix-slider-dots">
        <!-- Start Hero Slider Single -->
        <div class="hero-area-single">
            <div class="hero-area-bg">
                <img class="hero-img" src="{{ asset('assets/images/slider_images/home_1/aments_home_1_slider_1.jpg') }}" alt="" style="object-fit: cover !important">
            </div>
        </div> <!-- End Hero Slider Single -->
    </div>
</div> <!-- ...:::: End Hero Area Section:::... -->

@endforelse
@endif

@foreach($Store as $s)
@if(count($s->items) > 0)
@if($s->iklan != null)
<!-- ...:::: Start Product Catagory Section:::... -->
<div class="banner-section section-top-gap-100">
    <!-- Start Banner Wrapper -->
    <div class="banner-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Start Banner Single -->
                    <div class="banner-single">
                        <a href="{{ $s->link_iklan }}" style="height: 400px;" class="banner-img-link">
                            <img class="banner-img banner-img-big" src="{{ asset('image/'.$s->iklan) }}" alt="">
                        </a>
                        <div class="banner-content">
                            <span class="banner-text-small"></span>
                            <h2 class="banner-text-big"><span class="banner-text-big-highlight"></span></h2>
                        </div>
                    </div> <!-- End Banner Single -->
                </div>
                
            </div>
        </div>
    </div> <!-- End Banner Wrapper -->
</div> <!-- ...:::: End Product Catagory Section:::... -->
@endif

<!-- ...:::: Start Product Tab Section:::... -->
<div class="product-tab-section section-top-gap-100">
    <!-- Start Section Content -->
    <div class="section-content-gap">
        <div class="container">
            <div class="row">
                <div class="section-content d-flex justify-content-between align-items-md-center align-items-start flex-md-row flex-column">
                    <h3 class="section-title">Produk {{ $s->nama_toko }}</h3>
                </div>
            </div>
        </div>
    </div> <!-- End Section Content -->

    <!-- Start Tab Wrapper -->
    <div class="product-tab-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="tab-content tab-animate-zoom">
                        <div class="tab-pane show active">
                            <div class="row">
                                @foreach($s->items as $i)
                                @if($i->store_id == $s->id)
                                <div class="col-lg-4 col-6">
                                    <div class="product-img-warp">
                                        <a href="{{ url('barang_v/'.str_replace(" ","_", $i->nama_barang).'/'.str_replace(" ","_", $i->store->nama_toko)) }}" class="product-default-img-link">
                                            <img src="{{ 'image/'.$i->gambar }}" style="height: 100px;" alt="" class="product-default-img img-fluid">
                                        </a>
                                    </div>
                                    <div class="product-default-content">
                                        <h6 class="product-default-link"><a href="{{ url('barang_v/'.str_replace(" ","_", $i->nama_barang).'/'.str_replace(" ","_", $i->store->nama_toko)) }}">{{ $i->nama_barang }}</a></h6>
                                        <p>Toko : <span>{{ $i->store->nama_toko }}</span></p>
                                        <span>{{ Str::limit($i->deskripsi, 100) }}</span>
                                        <span class="product-default-price"> {{ $i->harga }}</span>
                                    </div>
                                </div>
                                @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<!-- ...:::: Start Product Tab Section:::... -->
<div class="product-tab-section section-top-gap-100">
    <!-- Start Section Content -->
    <div class="section-content-gap">
        <div class="container">
            <div class="row">
                <div class="section-content d-flex justify-content-between align-items-md-center align-items-start flex-md-row flex-column">
                    <h3 class="section-title">Produk {{ $s->nama_toko }}</h3>
                </div>
            </div>
        </div>
    </div> <!-- End Section Content -->

    <!-- Start Tab Wrapper -->
    <div class="product-tab-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="tab-content tab-animate-zoom">
                        <div class="tab-pane show active">
                            <div class="product-default-slider">
                                <div class="text-center" style="font-size: 20px;">
                                    Barang Dari Toko {{ $s->nama_toko }} Belum Ditambahkan
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach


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

<!-- ...:::: Start Blog Feed Section:::... -->
<div class="blog-feed-section section-top-gap-100">
    <!-- Start Section Content -->
    <div class="section-content-gap">
        <div class="container">
            <div class="row">
                <div class="section-content">
                    <h3 class="section-title">Blog Terbaru</h3>
                </div>
            </div>
        </div>
    </div> <!-- End Section Content -->
    <!-- Start Blog Feed Wrapper -->
    <div class="blog-feed-wrapper">
        <div class="container">
            <div class="row">
                @if(!empty($Blog))
                @forelse($Blog as $b)
                <div class="col-lg-4 col-md-6 col-12">
                    <!-- Start Blog Feed Single -->
                    @php
                    $link = str_replace(' ','_', $b->judul);
                    $href = str_replace('?','%3f', $link);
                    @endphp
                    <div class="blog-feed-single">
                        <a href="/blog_v/{{ $href }}" class="blog-feed-img-link">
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
                            <h5 class="blog-feed-link"><a href="{{ url('/blog_v/'.str_replace(" ","_", $b->judul)) }}">{{ $b->judul }}</a></h5>
                        </div>
                    </div><!-- End Blog Feed Single -->
                </div>
                @empty
                <div class="blog-feed-wrapper">
                    <div class="container">
                        <div class="text-center text-bold" style="font-size: 25px;">Record Not Founds!!</div>
                    </div>
                </div>
                @endforelse
                @endif
            </div>
        </div>

    </div>

</div> <!-- ...:::: End Blog Feed Section:::... -->
<div class="blog-feed-section section-top-gap-100">
    <div class="blog-feed-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-6 col-12 text-right">
                    <a href="{{ url('blog/') }}">Load More >></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@include('layouts.header')
@include('layouts.footer')
@include('layouts.icon')