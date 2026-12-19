@section('footer')
<!-- ...:::: Start Footer Section:::... -->
<div class="footer-border section-top-gap-100"></div>
<footer class="footer-section">
    <!-- Start Footer Top Area -->
    <div class="footer-top section-inner-bg">
        <div class="container">
            <div class="row">
                @foreach($Configuration as $c)
                <div class="col-lg-3 col-md-3 col-sm-5">
                    <div class="footer-widget footer-widget-contact">
                        <div class="footer-logo">
                            <a href="{{ url('') }}"><img src="{{ asset('image/'.$c->logo) }}" style="height: 100px;" alt="" class="img-fluid"></a>
                        </div>
                        <div class="footer-contact">
                            <p>{{ $c->deskripsi }}</p>
                            <div class="customer-support">
                                <div class="customer-support-icon">
                                    <img src="{{ asset('assets/images/icon/support-icon.png') }}" alt="">
                                </div>
                                <div class="customer-support-text">
                                    <span>Customer Support</span>
                                    <a class="customer-support-text-phone" href="tel:(62){{ substr($c->no_contact, 1) }}">(+62){{ substr($c->no_contact, 1) }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                <div class="col-lg-5 col-md-5 col-sm-7">
                    <div class="footer-widget footer-widget-subscribe">
                        <h3 class="footer-widget-title">Maps</h3>
                        <iframe src="{{ $c->maps }}" style="border: 0;border-radius: 5px;width: 100%;" allowfullscreen loading="lazy"></iframe>
                        <ul class="footer-social">
                            <li><a href="" class="facebook"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="" class="instagram"><i class="fa fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-6">
                    <div class="footer-widget footer-widget-menu">
                        <h3 class="footer-widget-title">Information</h3>
                        <div class="footer-menu">
                            <ul class="footer-menu-nav">
                                <li><a href="{{ url('about') }}">About Us</a></li>
                                <li><a href="{{ url('contact') }}">Contact us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End Footer Top Area -->
    <!-- Start Footer Bottom Area -->
    <div class="footer-bottom" style="background-color: black;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6">
                    <div class="copyright-area">
                        <p class="copyright-area-text"><span style="color:white;">Copyright © 2021</span> <a class="copyright-link" href="{{ url('') }}">CV Medayu Makmur</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
@endsection 