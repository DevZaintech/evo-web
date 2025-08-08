@extends('frontend.layout.layout')
@section('meta')
<title>
    Jasa Custom Merchandise Surabaya Kalimantan Jakarta Papua
</title>
<meta name="title" content="Jasa Custom Merchandise Surabaya Kalimantan Jakarta Papua">
<meta name="description" content="Evocreative menyediakan jasa pembuatan dan custom merchandise serta souvenir dengan harga terjangkau dan proses pengerjaan yang dijamin cepat. Kami melayani customer seluruh indonesia.">
<meta name="keywords" content="evo creative, evocreative, evo, creative, Merchandising jakarta yogyakarta bali banten jawa barat riau jawa timur jawa tengah kalimantan sulawesi, jasa merchandise, kustom souvenir, kustom merchandise, kustom aksesoris, custom merchandise, uv printing, sablon dtf, tali lanyard, printshop, zaintech indonesia, vicentra, maxipro, bengkelprint, kristine, hana max, kaisae, kirasouvenir, anaria souvenir, anugerah printing, digital merchandise, lokasoka, nuhsantara merchandise">
  
  
<meta property="og:type" content="website" />
<meta property="og:image:width" content="200" />
<meta property="og:url" content="https://evocreative.co.id//" />
<meta property="og:title" content="Jasa Custom Merchandise Surabaya Kalimantan Jakarta Papua" />
<meta property="og:description" content="Evocreative menyediakan jasa pembuatan dan custom merchandise serta souvenir dengan harga terjangkau dan proses pengerjaan yang dijamin cepat. Kami melayani customer seluruh indonesia." />
@endsection
@section('content')
<div class="container-slideshow">
    <div class="container">
        <div class="row box-category">
            <div class="col-xs-2 col-category">
                <h4 class="category-title">Kategori</h4>
                <ul class="category-menu">
                    <li>
                        <a href="#">
                            <img alt="product_icon" src="{{ asset('asset/icon/product_icon.webp') }}" width="20" class="category-image"> &emsp;Semua Produk<div class="pull-right">&#62;</div>
                        </a>
                        <div class="box-subcategory">
                            <h4 class="subcategory-title">Semua Produk</h4>
                            <div class="col-xs-10">
                                <div class="row">
                                    
                                    @foreach($Product as $p)
                                    <div class="col-xs-4 subcategory-list">
                                        <a href="/product/{{ $p->slug }}" class="subcategory-item" data-img="{{ asset($p->image) }}" alt="{{$p->image}}">{{$p->name}}</a>
                                    </div>
                                    @endforeach
                                </div>

                            </div>
                            <div class="col-xs-2 text-center">
                                <div class="subcategory-detail">
                                    <img class="img-subcategory" style="background: rgb(241, 246, 249);">
                                    <div style="margin-top: 5px;">
                                        <p class="subcategory-desc"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    @foreach($Categories as $c)
                    <li>
                        <a href="/categories/{{$c->slug}}">
                            <img alt="{{$c->image}}" src="{{ asset($c->image) . '?' . $c->updated_at }}" width="20" class="category-image"> &emsp;{{$c->name}}<div class="pull-right">&#62;</div>
                        </a>
                        <div class="box-subcategory">
                            <h4 class="subcategory-title">{{$c->name}}</h4>
                            <div class="col-xs-10">
                                <div class="row">
                                    
                                    @foreach($Product as $p)
                                        @if($p->categories_id == $c->id)
                                        <div class="col-xs-4 subcategory-list">
                                            <a href="/product/{{ $p->slug }}" class="subcategory-item" data-img="{{ asset($p->image) }}" alt="{{$p->image}}">{{$p->name}}</a>
                                        </div>
                                        @else
                                        @endif
                                    @endforeach
                                </div>

                            </div>
                            <div class="col-xs-2 text-center">
                                <div class="subcategory-detail">
                                    <img class="img-subcategory" style="background: rgb(241, 246, 249);">
                                    <div style="margin-top: 5px;">
                                        <p class="subcategory-desc"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="col-xs-10 col-slideshow">
                <div class="slideshow">
                    @foreach($Banner as $b)
                    <div class="slideshow-list">
                        <div class="sideshow-list">
                            <a href="{{$b->link}}"><img loading="lazy" alt="{{$b->id}}" src="{{ asset($b->image) . '?' . $b->updated_at }}" class="img-slideshow" keyword="evo creative, evocreative, evo, creative, Merchandising jakarta yogyakarta bali banten jawa barat riau jawa timur jawa tengah kalimantan sulawesi, jasa merchandise, kustom souvenir, kustom merchandise, kustom aksesoris, custom merchandise, uv printing, sablon dtf, tali lanyard, printshop, zaintech indonesia, vicentra, maxipro, bengkelprint, kristine, hana max, kaisae, kirasouvenir, anaria souvenir, anugerah printing, digital merchandise, lokasoka, nuhsantara merchandise"></a>
                        </div>
                    </div>
                    @endforeach
                    
                 
            </div>
        </div>
    </div>
</div>
</div>
<div class="slideshow-m" style="height:150px">
    @foreach($Banner as $b)
    <div class="slideshow-list">
        <div class="box-slide">
            <a href="{{$b->link}}"><img fetchpriority="high" alt="{{$b->id}}" src="{{ asset($b->image) . '?' . $b->updated_at }}" keyword="evo creative, evocreative, evo, creative, Merchandising jakarta yogyakarta bali banten jawa barat riau jawa timur jawa tengah kalimantan sulawesi, jasa merchandise, kustom souvenir, kustom merchandise, kustom aksesoris, custom merchandise, uv printing, sablon dtf, tali lanyard, printshop, zaintech indonesia, vicentra, maxipro, bengkelprint, kristine, hana max, kaisae, kirasouvenir, anaria souvenir, anugerah printing, digital merchandise, lokasoka, nuhsantara merchandise"></a>
        </div>
    </div>
    @endforeach
    
 
</div>

<div class="container-image-home hidden-xs">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-xs-6">
                <a href="https://evocreative.co.id/product/tumbler-uv-custom"><img src="{{ asset('asset/banner/But 1.webp') }}" class="image-home-img" alt="produk1" keyword="evo creative, evocreative, evo, creative, Merchandising jakarta yogyakarta bali banten jawa barat riau jawa timur jawa tengah kalimantan sulawesi, jasa merchandise, kustom souvenir, kustom merchandise, kustom aksesoris, custom merchandise, uv printing, sablon dtf, tali lanyard, printshop, zaintech indonesia, vicentra, maxipro, bengkelprint, kristine, hana max, kaisae, kirasouvenir, anaria souvenir, anugerah printing, digital merchandise, lokasoka, nuhsantara merchandise" style="border-radius:10px;"></a>
            </div>
            <div class="col-md-3 col-xs-6">
                <a href="https://evocreative.co.id/product/kaos-dtf-custom-l-xl"><img src="{{ asset('asset/banner/But 2.webp') }}" class="image-home-img"  alt="produk2" keyword="evo creative, evocreative, evo, creative, Merchandising jakarta yogyakarta bali banten jawa barat riau jawa timur jawa tengah kalimantan sulawesi, jasa merchandise, kustom souvenir, kustom merchandise, kustom aksesoris, custom merchandise, uv printing, sablon dtf, tali lanyard, printshop, zaintech indonesia, vicentra, maxipro, bengkelprint, kristine, hana max, kaisae, kirasouvenir, anaria souvenir, anugerah printing, digital merchandise, lokasoka, nuhsantara merchandise" style="border-radius:10px;"></a>
            </div>
            <div class="col-md-3 col-xs-6">
                <a href="https://evocreative.co.id/product/gantungan-kunci-akrilik-uv-custom"><img src="{{ asset('asset/banner/But 3.webp') }}" class="image-home-img"  alt="produk3" keyword="evo creative, evocreative, evo, creative, Merchandising jakarta yogyakarta bali banten jawa barat riau jawa timur jawa tengah kalimantan sulawesi, jasa merchandise, kustom souvenir, kustom merchandise, kustom aksesoris, custom merchandise, uv printing, sablon dtf, tali lanyard, printshop, zaintech indonesia, vicentra, maxipro, bengkelprint, kristine, hana max, kaisae, kirasouvenir, anaria souvenir, anugerah printing, digital merchandise, lokasoka, nuhsantara merchandise" style="border-radius:10px;"></a>
            </div>
            <div class="col-md-3 col-xs-6">
                <a href="https://evocreative.co.id/product/tali-lanyard-sublim-custom"><img src="{{ asset('asset/banner/But 4.webp') }}" class="image-home-img"  alt="produk4" keyword="evo creative, evocreative, evo, creative, Merchandising jakarta yogyakarta bali banten jawa barat riau jawa timur jawa tengah kalimantan sulawesi, jasa merchandise, kustom souvenir, kustom merchandise, kustom aksesoris, custom merchandise, uv printing, sablon dtf, tali lanyard, printshop, zaintech indonesia, vicentra, maxipro, bengkelprint, kristine, hana max, kaisae, kirasouvenir, anaria souvenir, anugerah printing, digital merchandise, lokasoka, nuhsantara merchandise" style="border-radius:10px;"></a>
            </div>
        </div>
    </div>
</div>
<div class="container-image-home visible-xs" style="height:100px">
    <div class="container">
        <div class="row image-home-xs">
            <div class="col-md-3 col-xs-6">
                <a href="https://evocreative.co.id/product/tumbler-uv-custom"><img src="{{ asset('asset/banner/But 1.webp') }}" class="image-home-img" alt="produkm1" keyword="evo creative, evocreative, evo, creative, Merchandising jakarta yogyakarta bali banten jawa barat riau jawa timur jawa tengah kalimantan sulawesi, jasa merchandise, kustom souvenir, kustom merchandise, kustom aksesoris, custom merchandise, uv printing, sablon dtf, tali lanyard, printshop, zaintech indonesia, vicentra, maxipro, bengkelprint, kristine, hana max, kaisae, kirasouvenir, anaria souvenir, anugerah printing, digital merchandise, lokasoka, nuhsantara merchandise" style="border-radius:10px;"></a>
            </div>
            <div class="col-md-3 col-xs-6">
                <a href="https://evocreative.co.id/product/kaos-dtf-custom-l-xl"><img src="{{ asset('asset/banner/But 2.webp') }}" class="image-home-img" alt="produkm2" keyword="evo creative, evocreative, evo, creative, Merchandising jakarta yogyakarta bali banten jawa barat riau jawa timur jawa tengah kalimantan sulawesi, jasa merchandise, kustom souvenir, kustom merchandise, kustom aksesoris, custom merchandise, uv printing, sablon dtf, tali lanyard, printshop, zaintech indonesia, vicentra, maxipro, bengkelprint, kristine, hana max, kaisae, kirasouvenir, anaria souvenir, anugerah printing, digital merchandise, lokasoka, nuhsantara merchandise" style="border-radius:10px;"></a>
            </div>
            
            <div class="col-md-3 col-xs-6">
                <a href="https://evocreative.co.id/product/tali-lanyard-sublim-custom"><img src="{{ asset('asset/banner/But 4.webp') }}" class="image-home-img" alt="produkm3" keyword="evo creative, evocreative, evo, creative, Merchandising jakarta yogyakarta bali banten jawa barat riau jawa timur jawa tengah kalimantan sulawesi, jasa merchandise, kustom souvenir, kustom merchandise, kustom aksesoris, custom merchandise, uv printing, sablon dtf, tali lanyard, printshop, zaintech indonesia, vicentra, maxipro, bengkelprint, kristine, hana max, kaisae, kirasouvenir, anaria souvenir, anugerah printing, digital merchandise, lokasoka, nuhsantara merchandise" style="border-radius:10px;"></a>
            </div>
        </div>
    </div>
</div>
<div class="container-product">
<div class="container">
<div class="head-category">
    <p style="font-color:black;">Produk Kami</p>
</div>

@php $no =1;@endphp
<br/>
@foreach($BCategories as $c)
<!-- <div class="separate-home"></div> -->
<!--<br/>-->
<!--<div class="head-category">-->
<!--    <p style="font-color:black;align:center;">{{$c->name}}</p>-->
<!--</div>-->
<div class="row">
    @if($no%2 == 0)
    @else
    <div class="col-md-3 hidden-xs">
        <a href="#"><img src="{{ asset($c->image) . '?' . $c->updated_at }}" class="image-home-img hidden-xs" alt="bannerport" style="vertical-align: top;border-radius:10px;"></a>
    </div>
    @endif
    
    <div class="col-md-9">
    @foreach($Categories as $s)
    @if($s->bcategories_id == $c->id)
        @if($no%2 == 0)
        <b style="display: inline;padding: 5px;color:#e20d8d;font-size:18px;border-top-left-radius:15px;border-bottom-left-radius:15px;float:right;">{{$s->name}}</b>
        @else
        <b style="display: inline;padding: 5px;color:#e20d8d;font-size:18px;border-top-right-radius:15px;border-bottom-right-radius:15px;">{{$s->name}}</b>
        @endif
        <div class="slide-product" style="margin-bottom: 25px;margin-top: 10px;">
        @foreach($Product as $p)
            @if($p->categories_id == $s->id)
                <div class="slide-product-item col-md-9">
                    <a href="/product/{{ $p->slug }}">
                        <div class="box-product-home" >
                            <div class="box-product-home-image" >
                                <img src="{{ asset($p->image) }}" alt="{{ $p->slug }}" title="{{ $p->meta_title }}" keyword="{{ $p->meta_key }}">
                            </div>
                            <div class="box-product-detail" style="height:80px;">
                            <div class="box-product-name">
                                {{ $p->name }}
                            </div>
                            <div class="box-product-price" >
                                @foreach($Price as $pi)
                                @if($pi->product_id == $p->id)
                                    @currency($pi->nominal)
                                    @break
                                @else
                                @endif
                                @endforeach
                            </div>
                            </div>
                        </div>
                    </a>
                </div>
            @else
            @endif
        
        @endforeach
        </div>
    @else
    @endif
    @endforeach
    </div>
        
    
    @if($no%2 == 0)
    <div class="col-md-3 hidden-xs">
        <a href="#"><img src="{{ asset($c->image) . '?' . $c->updated_at }}" class="image-home-img hidden-xs" alt="bannerport" style="vertical-align: top;border-radius:10px;"></a>
    </div>
    @else
    @endif

</div>
<!-- <div> -->
    <!--<div class="separate-home"></div>-->
<!-- </div> -->
@php $no++;@endphp
@endforeach
<div class="separate-home"></div>





<!-- <div class="row">
    <div class="col-md-3 hidden-xs">
        <a href=""><img src="{{ asset('asset/banner/tbanner.png') }}" class="image-home-img hidden-xs"></a>
    </div>
    <div class="slide-product col-md-9">
    @foreach($Product as $p)
        <div class="slide-product-item col-md-9">
            <a href="/product/{{ $p->id }}">
                <div class="box-product-home" >
                    <div class="box-product-home-image" >
                        <img src="{{ asset($p->image) }}">
                    </div>
                    <div class="box-product-detail" style="height:80px">
                    <div class="box-product-name">
                        {{ $p->name }}
                    </div>
                    <div class="box-product-price">
                    Rp 20.000 </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
    </div>
</div> -->



<div class="container-why">
<div class="row">
    <div class="col-md-6">
        <img class="img-mesin" src="{{ asset('asset/banner/Logo Evo.webp') }}" alt="fotbanner">
    </div>
    <div class="col-md-6">
        <div class="container-why-right">
            <h1 class="txt-why"><span>KENAPA KAMI</span> Evo Creative</h1>
            <div class="txt-benefit">Evocreative melayani jasa pembuatan berbagai macam souvenir maupun merhandise. Kami menawarkan kustom sesuai desain customer dengan kualitas hasil yang terjamin, harga yang terjangkau, serta proses pengerjaan yang cepat.</div>
                <ul class="ol-advantage">
                    <li>
                        <img src="{{ asset('asset/icon/HQ.png') }}" alt="hquality"><span>High Quality</span>
                    </li>
                    <li>
                        <img src="{{ asset('asset/icon/price.png') }}" alt="price"><span>Murah</span>
                    </li>
                    <li>
                        <img src="{{ asset('asset/icon/speed.png') }}" alt="speed"><span>Cepat</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')

@endsection