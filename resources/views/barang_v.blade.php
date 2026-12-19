@extends('layouts/main')

@section('container')
<!-- ...:::: Start Breadcrumb Section:::... -->
<div class="breadcrumb-section">
	<div class="breadcrumb-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-12 d-flex justify-content-between justify-content-md-between  align-items-center flex-md-row flex-column">
                    <h3 class="breadcrumb-title">Judul : <b>{{ $Item->nama_barang }}</b> Kategori : <b>{{ $category->nama_kategori }}</b> Toko By : <b>{{ $Store->nama_toko }}</b></h3>
                    <div class="breadcrumb-nav">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> <!-- ...:::: End Breadcrumb Section:::... -->

<!-- Start Product Details Section -->
<div class="product-details-section">
	<div class="container">
		<div class="row">
			<div class="col-md-6">
				<div class="product-details-gallery-area">
					<div class="product-large-image product-large-image-horaizontal">
						<div class="product-image-large-single zoom-image-hover">
							<img src="{{ asset('image/'.$Item->gambar) }}" alt="">
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="product-details-content-area">
					<!-- Start  Product Details Text Area-->
					<div class="product-details-text">
						<h4 class="title">{{ $Item->nama_barang }}</h4>
						<div class="d-flex align-items-center">
							<div class="customer-review">(Toko {{ $Store->nama_toko }})</div>
						</div>
						<div class="price">{{ $Item->harga }}</div>
						<h4>{{ $Item->deskripsi }}</h4>
					</div> <!-- End  Product Details Text Area-->
					<!-- Start Product Variable Area -->
					<div class="product-details-variable">
						<div class="product-add-to-cart-btn">
							<a href="https://wa.me/62{{ substr($Store->no_wa, 1) }}?text=Saya%20ingin%20memesan%0ANama%20Barang%20:%20{{ $Item->nama_barang }}%0AJumlah%20:%0AAlamat%20:%0AKirim%20Tanggal%20:%20" style="background-color: green;"><i class="fa fa-whatsapp"></i> Klik Untuk Membeli</a>
						</div>
					</div>
				</div> <!-- End Product Variable Area -->
			</div>
		</div>
	</div>
	<hr>
</div> <!-- End Product Details Section -->

<!-- ...:::: Start Product  Section:::... -->
<div class="product-section section-top-gap-100">
	<!-- Start Section Content -->
	<div class="section-content-gap">
		<div class="container">
			<div class="row">
				<div class="section-content">
					<h3 class="section-title">Produk {{ $Store->nama_toko }}</h3>
				</div>
			</div>
		</div>
	</div> <!-- End Section Content -->

	<!-- Start Product Wrapper -->
	<div class="product-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="product-default-slider product-default-slider-4grids-1row">
						<!-- Start Product Defautlt Single -->
                        @foreach($Store_get as $s)
                        <div class="product-default-single border-around">
                            <div class="product-img-warp">
                                <a href="{{ url('barang_v/'.str_replace(" ","_", $s->nama_barang).'/'.str_replace(" ","_", $Store->nama_toko)) }}" class="product-default-img-link">
                                    <img src="{{ asset('image/'.$s->gambar) }}" style="width: 432px; height: 432px;" alt="" class="product-default-img img-fluid">
                                </a>
                            </div>
                            <div class="product-default-content">
                                <h6 class="product-default-link"><a href="{{ url('barang_v/'.str_replace(" ","_", $s->nama_barang).'/'.str_replace(" ","_", $Store->nama_toko)) }}">{{ $s->nama_barang }}</a></h6>
                                <p>Toko : <span>{{ $Store->nama_toko }}</span></p>
                                <span class="product-default-price"><?= $s->harga ?></span>
                            </div>
                        </div> <!-- End Product Defautlt Single -->
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End Product Wrapper -->
</div> <!-- ...:::: End Product Section:::... -->

<!-- ...:::: Start Product Section:::... -->
<div class="product-section section-top-gap-100">
	<!-- Start Section Content -->
	<div class="section-content-gap">
		<div class="container">
			<div class="row">
				<div class="section-content">
					<h3 class="section-title">Produk Terbaru</h3>
				</div>
			</div>
		</div>
	</div> <!-- End Section Content -->

	<!-- Start Product Wrapper -->
	<div class="product-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<div class="product-default-slider product-default-slider-4grids-1row">
						<!-- Start Product Defautlt Single -->
                        @foreach($Item_get as $s)
                        <div class="product-default-single border-around">
                            <div class="product-img-warp">
                                <a href="{{ url('barang_v/'.str_replace(" ","_", $s->nama_barang).'/'.str_replace(" ","_", $s->store->nama_toko)) }}" class="product-default-img-link">
                                    <img src="{{ asset('image/'.$s->gambar) }}" style="width: 432px; height: 432px;" alt="" class="product-default-img img-fluid">
                                </a>
                            </div>
                            <div class="product-default-content">
                                <h6 class="product-default-link"><a href="{{ url('barang_v/'.str_replace(" ","_", $s->nama_barang).'/'.str_replace(" ","_", $s->store->nama_toko)) }}">{{ $s->nama_barang }}</a></h6>
                                <p>Toko : <span>{{ $Store->nama_toko }}</span></p>
                                <span class="product-default-price"><?= $s->harga ?></span>
                            </div>
                        </div> <!-- End Product Defautlt Single -->
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End product Wrapper -->
</div> <!-- ...:::: End Product Section:::... -->
@endsection
@section('header')
<!-- ...:::: Start Header Section:::... -->
<header class="header-section d-lg-block d-none">

    <!-- Start Header Center Area -->
    <div class="header-center">
        <div class="container">
            <div class="row d-flex justify-content-between align-items-center">
                <div class="col-3">
                    <!-- Logo Header -->
                    @foreach($Configuration as $c)
                    <div class="header-logo">
                        <a href="{{ url('') }}"><img src="{{ asset('image/'.$c->logo) }}" style="height: 100px;" alt=""></a>
                    </div>
                    @endforeach
                </div>
                <div class="col-9">
                    <!-- Start Header Search -->
                    <div class="header-search">
                        <form action="{{ route('cari') }}" method="GET">
                            <div class="header-search-box default-search-style d-flex">
                                <input class="default-search-style-input-box border-around border-right-none" type="search" placeholder="Masukan Nama Barang..." name="cari" required>
                                <button class="default-search-style-input-btn" type="submit"><i class="icon-search"></i></button>
                            </div>
                        </form>
                    </div> <!-- End Header Search -->
                </div>
            </div>
        </div>
    </div> <!-- End Header Center Area -->

    <!-- Start Bottom Area -->
    <div class="header-bottom sticky-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Header Main Menu -->
                    <div class="main-menu">
                        <nav>
                            <ul>
                                <li>
                                    <a href="{{ url('') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ url('blog') }}">Blog</a>
                                </li>
                                <li>
                                    <a href="{{ url('produk') }}">Produk</a>
                                </li>
                                <li class="has-dropdown">
                                    <a href="{{ url('kategori') }}">Kategori <i class="fa fa-angle-down"></i></a>
                                    <!-- Sub Menu -->
                                    <ul class="sub-menu">
                                        <li><a href="{{ url('kategori') }}">All Categories</a></li>
                                        @foreach($Category as $a)
                                        <li><a href="{{ url('kategori/'.str_replace(" ","_", $a->nama_kategori)) }}">{{ $a->nama_kategori }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li class="has-dropdown">
                                    <a href="{{ url('toko') }}">Toko <i class="fa fa-angle-down"></i></a>
                                    <!-- Sub Menu -->
                                    <ul class="sub-menu">
                                        <li><a href="{{ 'toko' }}">All Store</a></li>
                                        @foreach($store as $s)
                                        <li><a href="{{ url('toko/'.str_replace(" ","_", $s->nama_toko)) }}">{{ $s->nama_toko }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li>
                                    <a href="{{ url('about') }}">About Us</a>
                                </li>
                                <li>
                                    <a href="{{ url('contact') }}">Contact Us</a>
                                </li>
                                <li>
                                    <a href="https://wa.me/62{{ substr($a->no_contact, 1) }}?text=Saya%20Ingin%20Memasang%20Iklan">Ingin Pasang Iklan?</a>
                                </li>
                            </ul>
                        </nav>
                    </div> <!-- Header Main Menu Start -->
                </div>
            </div>
        </div>
    </div> <!-- End Bottom Area -->
</header> <!-- ...:::: End Header Section:::... -->

<!-- ...:::: Start Mobile Header Section:::... -->
<div class="mobile-header-section d-block d-lg-none">
    <!-- Start Mobile Header Wrapper -->
    <div class="mobile-header-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    @foreach($Configuration as $c)
                    <div class="mobile-header--left">
                        <a href="" class="mobile-logo-link">
                            <img src="{{ asset('image/'.$c->logo) }}" style="height: 100px;" alt="" class="mobile-logo-img">
                        </a>
                    </div>
                    @endforeach
                    <div class="mobile-header--right">
                        <a href="#mobile-menu-offcanvas" class="mobile-menu offcanvas-toggle">
                            <span class="mobile-menu-dash"></span>
                            <span class="mobile-menu-dash"></span>
                            <span class="mobile-menu-dash"></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End Mobile Header Wrapper -->
</div> <!-- ...:::: Start Mobile Header Section:::... -->

<!-- ...:::: Start Offcanvas Mobile Menu Section:::... -->
<div id="mobile-menu-offcanvas" class="offcanvas offcanvas-leftside offcanvas-mobile-menu-section">
    <!-- Start Offcanvas Header -->
    <div class="offcanvas-header text-right">
        <button class="offcanvas-close"><i class="fa fa-times"></i></button>
    </div> <!-- End Offcanvas Header -->
    <!-- Start Offcanvas Mobile Menu Wrapper -->
    <div class="offcanvas-mobile-menu-wrapper">
        <!-- Start Mobile Menu User Center -->
        <div class="mobile-menu-center">
            <form action="{{ url('cari') }}" method="get">
                <div class="header-search-box default-search-style d-flex">
                    <input class="default-search-style-input-box border-around border-right-none" type="search" placeholder="Masukan Nama Barang..." name="cari" required>
                    <button class="default-search-style-input-btn" type="submit"><i class="icon-search"></i></button>
                </div>
            </form>
            <div class="mobile-menu-customer-support">
                <div class="mobile-menu-customer-support-icon">
                    <img src="{{ asset('assets/images/icon/support-icon.png') }}" alt="">
                </div>
                @foreach($Configuration as $c)
                <div class="mobile-menu-customer-support-text">
                    <span>Customer Support</span>
                    <a class="mobile-menu-customer-support-text-phone" href="tel:(62){{ substr($c->no_contact, 1) }}">(+62){{ substr($c->no_contact, 1) }}</a>
                </div>
                @endforeach
            </div>
        </div> <!-- End Mobile Menu User Center -->
        <!-- Start Mobile Menu Bottom -->
        <div class="mobile-menu-bottom">
            <!-- Start Mobile Menu Nav -->
            <div class="offcanvas-menu">
                <ul>
                    <li><a href="{{ url('') }}">Home</a></li>
                    <li><a href="{{ url('blog') }}">Blog</a></li>
                    <li>
                        <a href="{{ url('produk') }}">Produk</a>
                     </li>
                    <li>
                        <a href="{{ url('kategori') }}"><span>Kategori</span></a>
                        <ul class="mobile-sub-menu">
                            <li><a href="{{ url('kategori') }}">All Categories</a></li>
                            @foreach($Category as $a)
                            <li><a href="{{ url('kategori/'.str_replace(" ","_", $a->nama_kategori)) }}">{{ $a->nama_kategori }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li>
                        <a href="{{ url('toko') }}"><span>Toko</span></a>
                        <ul class="mobile-sub-menu">
                            <li><a href="{{ url('store') }}">All Store</a></li>
                            @foreach($store as $s)
                            <li><a href="{{ url('toko/'.str_replace(" ","_", $s->nama_toko)) }}">{{ $s->nama_toko }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li><a href="{{ url('about') }}">About Us</a></li>
                    <li><a href="{{ url('contact') }}">Contact Us</a></li>
                    <li><a href="https://wa.me/62{{ substr($a->no_contact, 1) }}?text=Saya%20Ingin%20Memasang%20Iklan">Ingin Pasang Iklan?</a></li>
                </ul>
            </div> <!-- End Mobile Menu Nav -->

            <!-- Mobile Manu Mail Address -->
            <a class="mobile-menu-email icon-text-right" href="mailto:info@yourdomain.com"><i class="fa fa-envelope-o">{{ $c->email }}</i></a>
        </div> <!-- End Mobile Menu Bottom -->
    </div> <!-- End Offcanvas Mobile Menu Wrapper -->
</div> <!-- ...:::: End Offcanvas Mobile Menu Section:::... -->
@endsection
@include('layouts.footer')
@include('layouts.icon')