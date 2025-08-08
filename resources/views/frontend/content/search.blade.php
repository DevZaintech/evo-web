@extends('frontend.layout.layout')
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
                        <a href="#">Search</a>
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
    <h3>Search "{{$search}}"</h3>
</div>
<div class="col-md-4">
</div>
</div>
<div class="container-category-product">
    <div class="row row-category-product">

        @foreach($results as $p)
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