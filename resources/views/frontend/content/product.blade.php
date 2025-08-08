@extends('frontend.layout.layout')
@section('meta')
<title>
    {{ $Product->meta_title }}
</title>
<meta name="title" content="{{ $Product->meta_title }}">
<meta name="description" content="{{ $Product->meta_desc }}">
<meta name="keywords" content="{{ $Product->meta_key }}">
  
  
<meta property="og:type" content="website" />
<meta property="og:image:width" content="200" />
<meta property="og:url" content="https://evocreative.co.id/" />
<meta property="og:title" content="{{ $Product->meta_title }}" />
<meta property="og:description" content="{{ $Product->meta_desc }}." />
@endsection
@section('css')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/js/bootstrap-select.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.10.0/css/bootstrap-select.min.css" rel="stylesheet" />
@endsection
@section('content')

<div class="container">
    <div class="container-product-detail">
        <div class="row">
            <div class="col-md-6">
                <div class="container-product-image">
                    <div class="product-image-big">
                        <img src="{{ asset($Product->image) }}" alt="{{ $Product->name }}" title="{{ $Product->meta_title }}" keyword="{{ $Product->meta_key }}">
                    </div>
                <div class="product-image-small-wrap">
                <div class="product-image-small">
                    <div class="product-image-small-list">
                        <!-- <img src="https://max.printsoft.co.id/liteprint/application/liteprint/max/assets/product_image/7c589f6eae9d396a875cc8f9f8dc5c19.jpg" alt="Mug Putih"> -->
                    </div>
                <!-- <div class="product-image-small-list">
                    <img src="https://max.printsoft.co.id/liteprint/application/liteprint/max/assets/product_image/f2e4cc442fdccc33c5e2b8ef4e6ecd74.jpg" alt="Mug Putih">
                </div>
                <div class="product-image-small-list">
                </div>
                <div class="product-image-small-list">
                </div> -->
            </div>
        </div>
        </div>
        </div>
        <div class="col-md-6">
            <div class="box-product-detail-wrap">
                <form id="form_product" onsubmit="sendMessage()">
                    <input type="hidden" name="idp" id="idp" value="{{ $Product->id }}" />
                    <input type="hidden" name="produk" id="produk" value="{{ $Product->name }}" />

                    <div class="box-product-title">
                    <h2>{{ $Product->name }}</h2>
                    </div>
                    <div class="box-product-share">
                    <div class="box-product-share-list">
                    Bagikan :
                    </div>
                    <div class="box-product-share-icon">
                    <a href="#" onclick="window.open('https://www.facebook.com/sharer/sharer.php?u=https%3A%2F%2Fmax.printsoft.co.id%2Fp%2Fmug-putih','facebook-share-dialog','width=626,height=436');return false;">
                    <i class="fab fa-facebook"></i>
                    </a>
                    </div>
                    <div class="box-product-share-icon">
                    <a href="#" onclick="window.open('https://twitter.com/intent/tweet?text=https%3A%2F%2Fmax.printsoft.co.id%2Fp%2Fmug-putih','twitter-share-dialog','width=626,height=436');return false;">
                    <i class="fab fa-twitter-square"></i>
                    </a>
                    </div>
                    <div class="box-product-share-icon">
                    <a href="#" onclick="window.open('https://plus.google.com/share?url=https%3A%2F%2Fmax.printsoft.co.id%2Fp%2Fmug-putih','google-share-dialog','width=626,height=436');return false;">
                    <i class="fab fa-google-plus"></i>
                    </a>
                    </div>
                    <div class="box-product-share-icon">
                    <a href="whatsapp://send?text=https%3A%2F%2Fmax.printsoft.co.id%2Fp%2Fmug-putih"><i class="fab fa-whatsapp"></i></a>
                    </div>
                    <div class="box-caret-vertical"></div>
                    <div class="box-product-rating">
                    <div class="sp-star-0"></div>
                    </div>
                        <div class="box-product-total-rating">(0 Ulasan)</div>
                    </div>
                    <div class="container-short-description">
                        {{$Product->description}}
                    </div>
                    
                    
                    <div class="box-product-type">
                    <div class="txt-product-field">Harga per pcs</div>
                        <div class="box-table-product">
                            <table class="table table-bordered table-condensed">

                                @foreach($Price as $p)
                                <tr>
                                <td class="tb-key-product">{{$p->min}} - {{$p->max}} {{$Product->unit}}</td>
                                <td>
                                    <span class="price-one-side">Rp {{$p->nominal}}</span>
                                    <span class="price-two-side hide">Rp 0</span>
                                </td>
                                </tr>
                                @endforeach

                            </table>
                        </div>
                    </div>

                    <!-- @if($Product->typeorder == 'ver1')
                        <div class="box-product-type2">
                            <div class="txt-product-field col-sm-6 col-xs-6">
                                <label for="panjang">Panjang</label>
                                <div class="input-group">
                                    <input type="number" name="panjang" class="form-control" id="panjang" placeholder="0" value="" required>
                                    <span class="input-group-addon" id="unit"></span>
                                </div>
                            </div>
                            <div class="txt-product-field col-sm-6 col-xs-6">
                                <label for="lebar">Lebar</label>
                                <div class="input-group">
                                    <input type="number" name="lebar" class="form-control" id="lebar" placeholder="0" value="" required>
                                    <span class="input-group-addon" id="unit"></span>
                                </div>
                            </div>
                            </div>
                        
                        @if(is_null($Finishing))
                        @else
                        <div class="box-product-type" id="dynamicTable">
                            <div class="txt-product-field col-sm-12">
                                <div class="txt-product-field">Finishing</div>
                            </div>
                            <div class="txt-product-field col-sm-9 col-xs-9">
                                <select id="finis-dropdown0" name="finis[0]" class="form-control">
                                    <option value="">== None ==</option>
                                    @foreach ($Finishing as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="txt-product-field col-sm-3 col-xs-3">
                                <button type="button" name="add" id="add" value="{{$Product->id}}" class="btn btn-success">Add</button>
                            </div>
                        </div>
                        @endif

                        <div class="box-product-type col-md-12">
                            <div class="txt-product-field">Keterangan</div>
                            <textarea name="keterangan" class="form-control" row="5" id="keterangan" placeholder="" value=""></textarea>
                        </div>
                        
                        <div class="box-product-type row-md-12">
                            <div class="form-group col-md-6">
                                <div class="txt-product-field">File</div>
                                <input type="file" name="file" class="form-control" id="file" placeholder="" value="">
                            </div>

                            <div class="form-group col-md-6">
                                <div class="txt-product-field">Jumlah</div>
                                <input type="number" name="jumlah" class="form-control" id="jumlah" placeholder="0" value="">
                            </div>
                        </div>
                    @elseif($Product->typeorder == 'ver2')

                        @if(is_null($Finishing))
                        @else
                        <div class="box-product-type" id="dynamicTable">
                            <div class="txt-product-field col-sm-12">
                                <div class="txt-product-field">Finishing</div>
                            </div>
                            <div class="txt-product-field col-sm-9 col-xs-9">
                                <select id="finis-dropdown0" name="finis[0]" class="form-control">
                                    <option value="">== None ==</option>
                                    @foreach ($Finishing as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="txt-product-field col-sm-3 col-xs-3">
                                <button type="button" name="add" id="add" value="{{$Product->id}}" class="btn btn-success">Add</button>
                            </div>
                        </div>
                        @endif

                        <div class="box-product-type col-md-12">
                            <div class="txt-product-field">Keterangan</div>
                            <textarea name="keterangan" class="form-control" row="5" id="keterangan" placeholder="" value=""></textarea>
                        </div>
                        
                        <div class="box-product-type row-md-12">
                            <div class="form-group col-md-6">
                                <div class="txt-product-field">File</div>
                                <input type="file" name="file" class="form-control" id="file" placeholder="" value="">
                            </div>

                            <div class="form-group col-md-6">
                                <div class="txt-product-field">Jumlah</div>
                                <input type="number" name="jumlah" class="form-control" id="jumlah" placeholder="0" value="">
                            </div>
                        </div>
                    @endif -->

                        <div class="box-product-type row-md">
                            <div class="form-group col-md-12">
                                <div class="txt-product-field">Nama</div>
                                <input type="text" name="name" class="form-control" id="name" placeholder="" value="" required>
                            </div>

                            <!-- <div class="form-group col-md-6">
                                <div class="txt-product-field">Telepon</div>
                                <input type="text" name="phone" class="form-control" id="phone" placeholder="" value="">
                            </div> -->
                        </div>
                        <div class="box-product-type col-md">
                            <div class="form-group col-md-12">
                                <div class="txt-product-field">Alamat Kirim <span>(isi "ditempat" jika ambil ke evocreative)</span></div>
                                <textarea name="address" class="form-control" row="2" id="address" placeholder="" value="ditempat" required></textarea>
                            </div>
                        </div>

                        <div class="box-product-type col-md">
                            <div class="form-group col-md-12">
                                <div class="txt-product-field">Keterangan <span>(ukuran, detail produk, dll.)</span></div>
                                <textarea name="keterangan" class="form-control" row="5" id="keterangan" placeholder="" value=""></textarea>
                            </div>
                        </div>
                        
                        <div class="box-product-type row-md">
                            <!-- <div class="form-group col-md-6">
                                <div class="txt-product-field">File</div>
                                <input type="file" name="file" class="form-control" id="file" placeholder="" value="">
                            </div> -->

                            <div class="form-group col-md-12">
                                <div class="txt-product-field">Jumlah</div>
                                <input type="number" name="jumlah" class="form-control" id="jumlah" placeholder="0" value="1" required>
                            </div>
                        </div>
                        

                    <div class="box-product-type">
                    <div class="table-product-price">
                    <table class="table table-bordered table-condensed">
                    <!-- <tr>
                    <td class="tb-key-product">Waktu Pengerjaan</td>
                    <td class="tb-duration"></td>
                    </tr> -->
                    <!-- <tr>
                    <td>Harga Barang</td>
                    <td>
                    <div class="tb-price">Rp 0</div>
                    <div class="container-question">
                    <i class="fa fa-question"></i>
                    <div class="box-question">
                    <table width="100%" id="table_question">
                    <tr>
                    <td>Harga Produk</td>
                    <td>&nbsp;:&nbsp;</td>
                    <td>1000</td>
                    </tr>
                    <tr>
                    <td>Harga Finishing</td>
                    <td>&nbsp;:&nbsp;</td>
                    <td>33300</td>
                    </tr>
                    </table>
                    </div>
                    </div>
                    </td>
                    </tr>
                    <tr>
                    <td>Jumlah</td>
                    <td class="tb-qty">1</td>
                    </tr>
                    <tr>
                    <td class="total-price-txt">Total Harga</td>
                    <td class="tb-total-price">Rp 0</td>
                    </tr>
                    <tr class="tr-voucher">
                    <td class="txt-voucher">Voucher</td>
                    <td class="txt-voucher-total">Rp 0</td>
                    </tr>
                    <tr class="tr-voucher">
                    <td class="total-grand-price-txt">Total Harga</td>
                    <td class="tb-grand-total-price">Rp 0</td>
                    </tr> -->
                    </table>
                    </div>
                    </div>
                    
                    <div class="box-product-type">
                        <button class="btn btn-three btn-add-cart pesan" id="pesan_button" type="submit"><div class="sp-shopping-cart-sm"></div> PESAN</button>
                    </div>
                </form>
                
                
                
            </div>
        </div>
        </div>
        </div>
        <div class="container-product-tab">
            <ul class="nav nav-tabs">
                <li class="active"><a data-toggle="tab" href="#tab_product_description">RINCIAN PRODUK</a></li>
                <li><a data-toggle="tab" href="#tab_product_review">ULASAN <span>(0)</span></a></li>
            </ul>
            <div class="tab-content">
                <div id="tab_product_description" class="tab-pane fade in active">
                    <h4><b>Hubungi Kami:</b></h4>
                    <div class="row">
                        <div class="col-md-4">
                            <a href="https://api.whatsapp.com/send?phone=6285183340434&text=Halo%20Admin%20*Evocreative*.%20Saya%20mau%20bertanya%20terkait%20produk%20*<?= $Product->name;?>*%2C%20apakah%20stock%20ready%3F" id="chatwa" target="_blank">
                                <img class="img-responsive" src="{{ asset('asset/icon/chat admin.webp') }}" style="height:auto;width:350px;">
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="https://api.whatsapp.com/send?phone=6285854663221&text=Halo%20Admin%20*Evocreative*.%20Saya%20mau%20bertanya%20terkait%20produk%20*<?= $Product->name;?>*%2C%20apakah%20stock%20ready%3F" id="chatwa" target="_blank">
                                <img class="img-responsive" src="{{ asset('asset/icon/chat 24.webp') }}" style="height:auto;width:350px;">
                            </a>
                        </div>
                    </div>
                    <br/>
                    <div>
                        <h4><b>Deskripsi Produk:</b></h4>
                        <p style="font-size:18px;">{{$Product->description}}</p> </div>
                    </div>
                    
                <div id="tab_product_review" class="tab-pane fade">
            </div>
        </div>
    </div>
</div>

@endsection
@section('js')
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function (){
            var idp = $("#idp").val();
            $.ajax({                                      
                url: '/product/get_data/'+idp,             
                type: "GET",          
                dataType: "json",            
                success: function(data) {
                    $('span#unit').text(data.unit);
                }
            });
        });
    </script>
    <script type="text/javascript">
       
        var i = 0;
           
        $("#add").click(function(){
       
            ++i;
       
            $("#dynamicTable").append('<span><div class="txt-product-field col-sm-9"><select id="finis-dropdown'+i+'" name="finis['+i+']" class="form-control"></select></div><div class="form-group col-sm-3"><button type="button" class="btn btn-danger remove-tr">Remove</button></div></span>');

            var id = $(this).val();
            if (id) {
                $.ajax({
                    url: '/product/get_form/'+id,
                    type: "GET",
                    dataType: "json",
                    success:function(data) {
                        $('#finis-dropdown'+i+'').html('<option value="">== None ==</option>');
                        $.each(data.Finis, function(key, value) {
                            $('#finis-dropdown'+i+'').append('<option value="'+ value.id +'">'+ value.name +'</option>');
                        });
                    }
                });
            }else{
                $('#finis-dropdown'+i+'').empty();
            }

            
        });
       
        $(document).on('click', '.remove-tr', function(){  
             $(this).parents('span').remove();
             // $(this).removeAttr( "baru" )
        });  
       
    </script>

    <script>
        
        function sendMessage(){
            const name = document.getElementById('name').value;
            const produk = document.getElementById('produk').value;
            const keterangan = document.getElementById('keterangan').value;
            const jumlah = document.getElementById('jumlah').value;
            const address = document.getElementById('address').value;

            const url = "https://api.whatsapp.com/send?phone=6285183340434&text=Halo%20Admin%20Evocreative%0ASaya%20*"+name+"*%20ingin%20pesan%20produk.%0A%0AProduk%20%3A%20*"+produk+"*%0Ajumlah%20%3A%20*"+jumlah+"*%0AAlamat%20Kirim%20%3A%20*"+address+"*%0AKeterangan%20%3A%20*"+keterangan+"*%0A%0AMohon%20diproses%20yaa.%0A";

            window.open(url);
        }
    </script>
    

@endsection