@extends('frontend.layout.layout')
@section('meta')
<title>
    Jasa Custom Merchandise Surabaya Kalimantan Jakarta Papua
</title>
<meta name="title" content="Jasa Custom Merchandise Surabaya Kalimantan Jakarta Papua">
<meta name="description" content="Evocreative menyediakan jasa pembuatan dan custom merchandise serta souvenir dengan harga terjangkau dan proses pengerjaan yang dijamin cepat. Kami melayani customer seluruh indonesia.">
<meta name="keywords" content="Merchandising jakarta yogyakarta bali banten jawa barat riau jawa timur jawa tengah kalimantan sulawesi, jasa merchandise, kustom souvenir, kustom merchandise, kustom aksesoris, custom merchandise, uv printing, sablon dtf, tali lanyard, printshop, zaintech indonesia, vicentra, maxipro, bengkelprint, kristine, hana max, kaisae, kirasouvenir, anaria souvenir, anugerah printing, digital merchandise, lokasoka, nuhsantara merchandise">
  
  
<meta property="og:type" content="website" />
<meta property="og:image:width" content="200" />
<meta property="og:url" content="https://evocreative.co.id/" />
<meta property="og:title" content="Jasa Custom Merchandise Surabaya Kalimantan Jakarta Papua" />
<meta property="og:description" content="Evocreative menyediakan jasa pembuatan dan custom merchandise serta souvenir dengan harga terjangkau dan proses pengerjaan yang dijamin cepat. Kami melayani customer seluruh indonesia." />
@endsection
@section('css')
<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/js/bootstrap-select.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/css/bootstrap-select.min.css" rel="stylesheet" /> -->
@endsection
@section('content')

<div class="container-breadcrumb">
    <div class="container">
        <div class="row">
            <div class="col-xs-6">
                <div class="container-breadcrumb-text">
                    <div class="breadcrumb-list">
                        <a href="/home">Home</a>
                    </div>
                    <div class="breadcrumb-list-caret"><i class="fa fa-chevron-right"></i></div>
                    <div class="breadcrumb-list">
                        <a href="#">{{$Categories->name}}</a>
                    </div>
                    <div class="breadcrumb-list-caret"><i class="fa fa-chevron-right"></i></div>
                    </div>
                    </div>
                    <div class="col-xs-6">
                        <div class="container-step">
                            <div class="sp-step-1"></div>
                        </div>
                    </div>
                    </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-page-category">
<div class="container">
<div class="row">
<div class="col-md-8">
    <h3>{{$Categories->name}}</h3>
</div>
<div class="col-md-4">
</div>
</div>
<div class="container-category-product">
    <div class="row row-category-product">

        @foreach($Product as $p)
        <a href="/product/{{$p->slug}}">
            <div class="col-md-3 col-xs-6 col-category-product btop bleft">
                <div class="box-product">
                    <div class="box-product-image">
                        <img src="{{ asset($p->image) }}" alt="{{$p->name}}">
                    </div>
                    <div class="box-product-detail">
                        <div class="box-product-name">
                        {{$p->name}} </div>
                        <div class="box-product-price">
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
            </div>
        </a>
        @endforeach
        

    </div>
</div>
</div>
</div>
</div>

@endsection
@section('js')

@endsection