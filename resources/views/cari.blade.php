@extends('layouts/main')

@section('container')

<!-- ...:::: Start Product Tab Section:::... -->
<div class="product-tab-section section-top-gap-100">
    <!-- Start Section Content -->
    <div class="section-content-gap">
        <div class="container">
            <div class="row">
                <div class="section-content d-flex justify-content-between align-items-md-center align-items-start flex-md-row flex-column">
                    <h3 class="section-title">Search : {{ $cari }}</h3>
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
                                @if($posts->isNotEmpty())
                                @foreach ($posts as $i)
                                <div class="col-lg-3">
                                    <div class="product-img-warp">
                                        <a href="{{ url('barang_v/'.str_replace(" ","_", $i->nama_barang).'/'.str_replace(" ","_", $i->store->nama_toko)) }}" class="product-default-img-link">
                                            <img src="{{ 'image/'.$i->gambar }}" alt="" class="product-default-img img-fluid">
                                        </a>
                                    </div>
                                    <div class="product-default-content">
                                        <h6 class="product-default-link"><a href="{{ url('barang_v/'.str_replace(" ","_", $i->nama_barang).'/'.str_replace(" ","_", $i->store->nama_toko)) }}">{{ $i->nama_barang }}</a></h6>
                                        <p>Toko : <span>{{ $i->store->nama_toko }}</span></p>
                                        <span>{{ Str::limit($i->deskripsi, 100) }}</span>
                                        <span class="product-default-price"> {{ $i->harga }}</span>
                                    </div>
                                </div>
                                @endforeach
                                @else 
                                <div>
                                    <h2>Barang Yang Anda Cari Kosong</h2>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End Catagory Wrapper -->

</div> <!-- ...:::: Start Product Tab Section:::... -->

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