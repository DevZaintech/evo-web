<!DOCTYPE html>
<html lang="en">
<head>
<meta content='width=device-width, initial-scale=1, user-scalable=1, minimum-scale=1, maximum-scale=5' name='viewport'/> 
@yield('meta')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="shortcut icon" href="{{ asset('asset/icon/Logo Evo M.png') }}" />
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
<link rel="stylesheet" href="{{ asset('css/left_theme.css') }}" type="text/css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.8/css/all.css" rel="stylesheet"  type='text/css'>
<link rel="stylesheet" href="{{ asset('css/slick.css') }}" type="text/css" />
<link rel="stylesheet" href="{{ asset('css/slick-theme.css') }}" type="text/css" />
<link rel="stylesheet" href="{{ asset('css/maintheme.css') }}" type="text/css" />
<link rel="stylesheet" href="{{ asset('css/liteprint.css') }}" type="text/css" />
<link rel="stylesheet" href="{{ asset('css/liteprint_custom.css') }}" type="text/css" />
    @yield('css')
 
<!--================================================================================================================================================================================-->
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-K028MTZH7R"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-K028MTZH7R');
</script>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-N5DKCMWH');</script>
<!-- End Google Tag Manager -->
<!--================================================================================================================================================================================-->

</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-N5DKCMWH"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<div class="container-menu-xs">
    <div class="cmx-wrap">
        <div class="cmx-head">
            MENU
            <span class="cmx-close"><i class="fa fa-times"></i></span>
        </div>
        <div class="cmx-content">
            <ul class="xs-menu">
                <li>
                    <a href="">
                        <div class="xs-menu-list">
                        <div class="xs-menu-ico"><i class="fa fa-home"></i></div>
                            <div class="xs-menu-txt">HOME</div>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="#">
                        <div class="xs-menu-list xs-menu-list-category">
                            <div class="xs-menu-ico"><i class="fa fa-list"></i></div>
                            <div class="xs-menu-txt">KATEGORI <i class="fa fa-chevron-right caret-category"></i> </div>
                        </div>
                    </a>
                    <ul class="xs-menu-category">
                        <li>
                            <a href="">
                                <div class="xs-menu-txt">Aksesoris Merchandises</div>
                            </a>
                        </li>
                        <li>
                            <a href="">
                                <div class="xs-menu-txt">Cetak Buku</div>
                            </a>
                        </li>
                    </ul>

                    <!-- <a href="">
                        <div class="xs-menu-list">
                            <div class="xs-menu-ico"><i class="fa fa-sign-in-alt"></i></div>
                            <div class="xs-menu-txt">LOGIN</div>
                        </div>
                    </a> -->
                </li>
                <!-- <li>
                    <a href="/register">
                        <div class="xs-menu-list">
                            <div class="xs-menu-ico"><i class="fa fa-user-plus"></i></div>
                            <div class="xs-menu-txt">DAFTAR</div>
                        </div>
                    </a>
                </li> -->
            </ul>
        </div>
    </div>
</div>
<div class="header-wrap">
    <div class="header-first">
    <div class="container">
    </div>
    </div>
    <div class="header-second">
        <div class="container">
            <div class="header-second-box">
                <div class="hsb-col hsb-col-logo hidden-xs">
                    <a href="/"><img loading="lazy" class="logo" src="{{ asset('asset/icon/Logo Evo 2.png') }}" alt="icon deks"></a>
                </div>
                <div class="hsb-col hsb-col-xs-logo">
                    <a href="/"><img class="logo" src="{{ asset('asset/icon/Logo Evo M.png') }}" height="30" alt="icon mobs"></a>
                </div>
                <div class="hsb-col hsb-col-search">
                    <div class="container-top-search">
                        <form action="{{ route('products.search') }}" method="GET">
                            <input type="text" class="form-control top-search" name="search" id="search" autocomplete="off" placeholder="Cari Produk">
                            <i class="fa fa-search"></i>
                            <div class="box-search">
                                <ul class="autocomplete-list">
                                </ul>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="hsb-col hsb-col-xs-menu">
                    <i class="fa fa-bars"></i>
                </div>
                <div class="hsb-col hsb-col-cart">
                <div class="container-cart">
                <!--<div class="sp-shopping-cart"></div>-->
                <div class="shopping-cart-icon-total hide">0</div>
                <div class="shopping-cart-header-wrap">
                <div class="schw-caret-wrap">
                <div class="schw-caret"></div>
                </div>
                <div class="shopping-cart-header">
                <div class="sch-wrap">
                <div class="sch-total-product"><b>Total: </b><span class="txt-sch-total-product">0</span> Barang</div>
                </div>
                <div class="sch-price-wrap">
                <div class="sch-price">
                <div class="sch-price-left">
                Total Harga:
                </div>
                <div class="sch-price-right">
                Rp 0 </div>
                </div>
                </div>
                <a href="">
                    <div class="sch-show-total-shoping">
                        Lihat Daftar Belanja
                    </div>
                </a>
                <a href="">
                    <div class="sch-show-finish-shoping">
                        Selesai Belanja
                    </div>
                </a>
            </div>
        </div>
    </div>
    </div>
    <div class="hsb-col hsb-col-btn">
        <div class="container-login-header">
            <!-- <button class="btn btn-two btn-login-head" type="button">Login</button>
            <a href="/register"><button class="btn btn-one">Daftar</button></a> -->
            <div class="box-login-header-wrap hide">
                <div class="blhw-caret-wrap">
                    <div class="blhw-caret"></div>
                </div>
                <div class="box-login-header">
                    <div class="blh-field">
                        <input type="text" class="form-control input-field" name="h_username" id="h_username" placeholder="Username (E-mail)">
                    </div>
                    <div class="blh-field">
                        <input type="password" class="form-control input-field" name="h_password" id="h_password" placeholder="Password">
                    </div>
                    <div class="blh-field">
                        <div class="blh-txt-remember">
                            <input type="checkbox" id="remember_me">
                            <label for="remember_me" class="check"><span class="icon"></span><span> Ingat Saya</span></label>
                        </div>
                        <div class="blh-txt-forgot">
                            <a href="">Lupa Password?</a>
                        </div>
                    </div>
                    <div class="blh-field blh-field-login">
                        <button class="btn btn-three btn-login-header" type="button">Login</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
<!--<div class="drawer-wrap">-->
<!--    <div class="drawer-second">-->
<!--        <div class="container">-->
<!--            <div class="drawer-second-box">-->
<!--                <div class="hsb-col col-drawer">-->
<!--                    <a href="">-->
<!--                        <span class="icon">-->
<!--                            <i class="fa fa-home fa-lg icon-m"></i>-->
<!--                        </span>-->
<!--                        <p class="drawer-menu">Home</p>-->
<!--                    </a>-->
<!--                </div>-->
<!--                <div class="hsb-col col-drawer">-->
<!--                    <a href="">-->
<!--                        <span class="icon">-->
<!--                            <i class="fab fa-whatsapp fa-lg icon-m"></i>-->
<!--                        </span>-->
<!--                        <p class="drawer-menu">Whatsapp</p>-->
<!--                    </a>-->
<!--                </div>-->
<!--                <div class="hsb-col col-drawer">-->
<!--                    <a href="">-->
<!--                        <span class="icon">-->
<!--                            <i class="fas fa-exchange-alt fa-lg icon-m"></i>-->
<!--                        </span>-->
<!--                        <p class="drawer-menu">Transaksi</p>-->
<!--                    </a>-->
<!--                </div>-->
<!--                <div class="hsb-col col-drawer">-->
<!--                    <a href="">-->
<!--                        <span class="icon">-->
<!--                            <i class="fa fa-shopping-cart fa-lg icon-m"></i>-->
<!--                        </span>-->
<!--                        <p class="drawer-menu">Keranjang</p>-->
<!--                    </a>-->
<!--                </div>-->
<!--                <div class="hsb-col col-drawer">-->
<!--                    <a href="">-->
<!--                        <span class="icon">-->
<!--                            <i class="fa fa-user fa-lg icon-m"></i>-->
<!--                        </span>-->
<!--                        <p class="drawer-menu">Akun</p>-->
<!--                    </a>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<div class="content">
    @yield('content')
</div>
<div class="footer">
    <div class="visible-xs">
        <div class="container-footer-xs">
            <a href="#">Evo Creative</a> &nbsp;|&nbsp; <a href="#">Kontak</a> &nbsp;|&nbsp; <a href="#">Metode Pembayaran</a>
        </div>
        <div class="container-sosmed-xs">
            <ul class="sosmed-footer">
                <li>
                    <a href="https://www.facebook.com/profile.php?id=61563895292784" target="_blank" aria-label="facebook"><i class="fab fa-facebook"></i></a>
                </li>
                <li>
                    <a href="https://www.tiktok.com/@evo.creative" target="_blank" aria-label="tiktok"><i class="fab fa-tiktok"></i></a>
                </li>
                <li>
                    <a href="https://www.youtube.com/@EvocreativeOfficial" target="_blank" aria-label="youtube"><span class="icon-foo" style="font-family: FontAwesome;">&#xf16a;</span></a>
                </li>
                <li>
                    <a href="https://www.instagram.com/official.evocreative/" target="_blank" aria-label="instagram"><i class="fab fa-instagram"></i></a>
                </li>
            </ul>
        </div>
    </div>
    <div class="container hidden-xs">
    <div class="row">
    <div class="col-md-3">
    <div class="box-footer">
        <div class="box-footer-title">Evo Creative</div>
            <div class="box-footer-caret"></div>
                <div class="box-footer-content">
                    <ul>
                        <li><a href="">Tentang Kami</a></li>
                        <li><a href="">Syarat dan Ketentuan</a></li>
                        <li><a href="">Blog</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-3">
        <div class="box-footer">
        <div class="box-footer-title">Kontak</div>
            <div class="box-footer-caret"></div>
                <div class="box-footer-content">Surabaya <br>Telepon : 0851-8310-9585 <br>Email : official.evocreative@gmail.com </div>
            </div>
        </div>
        <div class="col-md-3">
        <div class="box-footer">
        <div class="box-footer-title">Metode Pembayaran</div>
            <div class="box-footer-caret"></div>
                <div class="box-footer-content">
                    <div class="box-footer-payment">
                        <div class="row">
                            <div class="col-xs-6">
                                <img class="img-responsive" alt="bca icon" src="{{ asset('asset/icon/bca icon.jpg') }}">
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="box-footer">
                <div class="box-footer-title">Social Media</div>
                    <div class="box-footer-caret"></div>
                        <div class="box-footer-content">
                            <ul class="sosmed-footer">
                                <li>
                                    <a href="https://www.facebook.com/profile.php?id=61563895292784" target="_blank" aria-label="facebook"><i class="fab fa-facebook"></i></a>
                                </li>
                                <li>
                                    <a href="https://www.tiktok.com/@evo.creative" target="_blank" aria-label="tiktok"><i class="fab fa-tiktok"></i></a>
                                </li>
                                <li>
                                    <a href="https://www.youtube.com/@EvocreativeOfficial" target="_blank" aria-label="youtube"><span class="icon-foo" style="font-family: FontAwesome;">&#xf16a;</span></a>
                                </li>
                                <li>
                                    <a href="https://www.instagram.com/official.evocreative/" target="_blank" aria-label="instagram"><i class="fab fa-instagram"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>

<div class="copyright">
    © 2024 evocreative.co.id by <a href="">EvoCreative-Dev</a>
</div>
<!-- <script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script> -->
@yield('js')
</body>
</html>

<script type="text/javascript" src="{{ asset('js/jquery.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery_ui.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery_cookie.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/bootstrap.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/slick.js') }}"></script>
<!-- <script>
    $('#search').keydown(function (e) {
        if (e.keyCode == 13) {
            var id = $(this).val();
            $.ajax({
                url: '/search/'+id,
                type: "GET"
            });
        }
    })
</script> -->
<script type="text/javascript">function show_modal(id){jQuery('.az-modal-'+id).modal({backdrop:'static',keyboard:true})}function hide_modal(id){jQuery('.az-modal-'+id).modal('hide')}function show_loading(){jQuery(".az-loading").show()}function hide_loading(){jQuery(".az-loading").hide()}function clear(){jQuery(".az-modal form input").not(".x-hidden, :radio").val("");jQuery(".az-modal form input:radio").prop('checked',false);jQuery(".az-modal form select").each(function(index,value){if(jQuery(this).hasClass("select2-ajax")){jQuery(this).val("").trigger("change")}else{jQuery(this).val(jQuery(this).find("option:first").val()).trigger("change")}});jQuery(".az-modal form textarea").val("");var t_ckeditor=jQuery(".az-modal form .ckeditor");jQuery(t_ckeditor).each(function(){var id_ckeditor=jQuery(this).attr('id');CKEDITOR.instances[id_ckeditor].setData('')});var filter_table=jQuery(".filter-tabel select");jQuery(filter_table).each(function(){var fil=jQuery(this).attr("fil");jQuery("#"+fil).val(jQuery("#f"+fil).val())});jQuery('#l_product_name').text('-');jQuery(".az-modal form input[type='checkbox']").prop('checked',false);jQuery(".az-modal form input[type='radio']").prop('checked',false);try{jQuery("input[data-role='tagsinput']").tagsinput('removeAll')}catch(err){}}function edit(url,id,form,table_id,callback,edit_type){show_loading();clear();$.ajax({type:"POST",url:url,data:{id:id,},success:function(response){var err_message=response.err_message;if(err_message!=undefined){bootbox.alert(err_message)}else{if(edit_type=="1"){callback(response)}setTimeout(function(){var f_input=jQuery('#'+form+' input');var arr_ajax=[];var arr_azimage=[];jQuery.each(response[0],function(index,valu){jQuery('#'+index).not("[type='file'], [type='checkbox']").val(valu).trigger("change");if(jQuery('#'+index).hasClass("format-number")){jQuery('#'+index).val(thousand_separator(jQuery('#'+index).val()))}if(jQuery('#'+index).hasClass("format-number-minus")){jQuery('#'+index).val(thousand_separator(jQuery('#'+index).val()))}if(jQuery('#'+index).hasClass("format-number-decimal")){jQuery('#'+index).val(thousand_separator_decimal(jQuery('#'+index).val()))}jQuery.each(jQuery("input[name='"+index+"']"),function(adata,bdata){if(jQuery(bdata).attr('type')=='radio'||jQuery(bdata).attr('type')=='checkbox'){jQuery(bdata).prop('checked',false);if(jQuery(bdata).val()==valu){jQuery(bdata).prop('checked',true)}}});try{jQuery("#"+index+"[data-role='tagsinput']").tagsinput('removeAll');jQuery("#"+index+"[data-role='tagsinput']").tagsinput('add',valu)}catch(err){}var ajax_=index;if(ajax_.indexOf("ajax_")>=0){arr_ajax.push(ajax_)}var azimage_=index;if(azimage_.indexOf("azimage_")>=0){arr_azimage.push(azimage_)}});if(arr_ajax.length>0){jQuery.each(arr_ajax,function(index_arr,value_arr){var idajax=value_arr.replace("ajax_","");if(response[0][value_arr]!=null){jQuery("#"+idajax+".select2-ajax").append(new Option(response[0][value_arr],response[0][idajax],true,true)).trigger('change')}})}var t_area=jQuery("#"+form+' .ckeditor');jQuery(t_area).each(function(){var id_ckeditor=jQuery(this).attr('id');CKEDITOR.instances[id_ckeditor].setData(response[0][id_ckeditor])});if(arr_azimage.length>0){jQuery.each(arr_azimage,function(index_arr,value_arr){var idazimage=value_arr.replace("azimage_","");if(response[0][value_arr]!=null){jQuery(".az-content-image-"+idazimage+"").attr('src',""+'assets/images/member_photos/'+response[0][value_arr]+'?1723252832');jQuery('.az-image-file-div-'+idazimage).hide()}else{jQuery(".az-content-image-"+idazimage+"").attr('src',""+'assets/images/no-image.jpg');jQuery('.az-image-file-div-'+idazimage).show()}})}callback(response)},100);jQuery(".modal-title span").text("Edit");show_modal(table_id)}},error:function(response){hide_loading()},dataType:"json"})};function save(url,form,vtable,callback,data,close_modal=true){show_loading();var formdata=new FormData();var txt_ckeditor=jQuery('#'+form+' .ckeditor');jQuery(txt_ckeditor).each(function(){var id_ckeditor=jQuery(this).attr("id");CKEDITOR.instances[id_ckeditor].updateElement()});var data_file=jQuery('#'+form).find('input[type="file"]');jQuery(data_file).each(function(adata,bdata){var file_id=jQuery(bdata).attr('id');var file_name=jQuery(bdata).attr('name');var file=jQuery(bdata)[0].files[0];if(file_name.length>0){file_id=file_name}var the=jQuery(bdata)[0].files.length;if(the==1){formdata.append(file_id,file)}else{var total_upload=0;jQuery.each(jQuery(bdata)[0].files,function(xdata,ydata){total_upload++;formdata.append(file_id+'_'+total_upload,ydata)});formdata.append('total_upload',total_upload)}});$.each(jQuery('#'+form).serializeArray(),function(a,b){formdata.append(b.name,b.value)});if(!data){data=[]}jQuery.each(data,function(ke,va){formdata.append(ke,jQuery(va).val())});$.ajax({url:url,data:formdata,processData:false,contentType:false,type:'POST',dataType:"json",success:function(response){hide_loading();if(response.sMessage!=""){var err_response=response.sMessage;err_response=err_response.replace(/\n/g,"<br>");bootbox.alert({title:"Kesalahan",message:err_response})}else{bootbox.alert({title:"Sukses",message:"Simpan data berhasil"});if(close_modal){jQuery(".az-modal").modal("hide")}var dtable=jQuery('#'+vtable).dataTable({bRetrieve:true});dtable.fnDraw(false);callback(response)}},error:function(response){console.log(response);hide_loading()}})}function remove(url,id,vtable,callback){bootbox.confirm({title:"Hapus data",message:"Apakah anda yakin ingin menghapusnya?",callback:function(result){if(result==true){$.ajax({url:url,type:"post",dataType:"json",data:{id:id},success:function(response){if(response.err_code>0){bootbox.alert({title:"Kesalahan",message:response.err_message})}var dtable=jQuery('#'+vtable).dataTable({bRetrieve:true});dtable.fnDraw(false);callback(response)},error:function(er){bootbox.alert({title:"Kesalahan",message:"Hapus data gagal "+er})}})}}})}function thousand_separatorx(x){if(x==null){return x}if(typeof x!=='undefined'){return x.toString().replace(/\./g,'').replace(/\B(?=(\d{3})+(?!\d))/g,".")}}function thousand_separator(x){if(x==null){return x}if(typeof x!=='undefined'){x=x.toString().replace(/\./g,'');var n=x.toString().split(",");n[0]=n[0].replace(/\B(?=(\d{3})+(?!\d))/g,".");return n.join(",")}}function thousand_separator_decimal(x){if(x==null){return x}if(typeof x!==undefined){if(x==''){x=0}var is_decimal_dot="";if(is_decimal_dot=="1"){new_x=parseFloat(x).toFixed(2);var n=new_x.toString().split(".");n[0]=n[0].toString().replace(/\B(?=(\d{3})+(?!\d))/g,",");var ret=n.join(".")}else{new_x=parseFloat(x).toFixed(2);new_x=new_x.toString().replace(/\./g,',');var n=new_x.toString().split(",");n[0]=n[0].replace(/\B(?=(\d{3})+(?!\d))/g,".");var ret=n.join(",")}return ret}}function thousand_separator_decimal_dot(x){if(x==null){return x}if(typeof x!==undefined){if(x==''){x=0}console.log(x);new_x=parseFloat(x).toFixed(2);console.log(new_x);var ret=new_x;return ret}}function get_thousand_separator_decimal(x){if(x==null){return x}if(typeof x!=='undefined'){var x=x.toString().replace(/\./g,',');return thousand_separator_decimal(x)}}function get_thousand_separator_decimal_dot(x){if(x==null){return x}if(typeof x!=='undefined'){var x=x.toString().replace(',',/\./g);return thousand_separator_decimal_dot(x)}}function remove_separator(x){if(x==null){return x}if(typeof x!=='undefined'){var is_decimal_dot="";if(is_decimal_dot=="1"){var new_x=x.toString().replace(/\,/g,'');return new_x}else{var new_x=x.toString().replace(/\./g,'');new_x=new_x.toString().replace(/\,/g,'.');return new_x}}}function remove_separator_dot(x){if(x==null){return x}if(typeof x!=='undefined'){return x}}function remove_dot(x){if(x==null){return x}if(typeof x!=='undefined'){return x.toString().replace(/\./g,'')}}function az_reload_csrf(){setTimeout(function(){jQuery('input[name=\"'+csrf_token_name+'\"]').val(jQuery.cookie(csrf_cookie_name))},1000)}jQuery(document).ready(function(){jQuery('.az-modal').on('shown',function(){jQuery(document).off('focusin.modal')});try{jQuery("select.select").select2()}catch(e){}$.fn.modal.Constructor.prototype.enforceFocus=function(){};jQuery("body").append(jQuery(".az-modal"));jQuery('.az-modal').on('shown.bs.modal',function(){jQuery('input:text:visible:first',this).not('.x-hidden, .x-focus').focus();jQuery(document).off('focusin.modal');hide_loading()});jQuery(document).on('show.bs.modal','.modal',function(){var zIndex=1040+(10*jQuery('.modal:visible').length);$(this).css('z-index',zIndex);setTimeout(function(){jQuery('.modal-backdrop').not('.modal-stack').css('z-index',zIndex-1).addClass('modal-stack')},0)});jQuery(document).on('hidden.bs.modal','.modal',function(){jQuery('.modal:visible').length&&jQuery(document.body).addClass('modal-open')});jQuery("body").on("change",".filter-table select",function(){var table_id=jQuery(".filter-tabel").attr("tid");var dtable=jQuery('#'+table_id).dataTable({bRetrieve:true});dtable.fnDraw(false)});jQuery('.az-form').on('keyup keypress',function(e){var keyCode=e.keyCode||e.which;if(keyCode===13){if(event.target.tagName!='TEXTAREA'){e.preventDefault();return false}}});var typingTimer;var doneTypingInterval=4000;var config_interval="";if(config_interval!=""){doneTypingInterval=config_interval}jQuery("body").on('keyup keydown','.format-number',function(e){jQuery(this).val(thousand_separator(jQuery(this).val()));if($.inArray(e.keyCode,[46,8,9,27,13,110,190])!==-1||(e.keyCode==65&&(e.ctrlKey===true||e.metaKey===true))||(e.keyCode>=35&&e.keyCode<=40)){return}if((e.shiftKey||(e.keyCode<48||e.keyCode>57))&&(e.keyCode<96||e.keyCode>105)){e.preventDefault()}});jQuery("body").on('keydown keyup','.format-number-decimal',function(e){var the=jQuery(this);clearTimeout(typingTimer);var arr_key_code=[188,46,8,9,27,13];var is_decimal_dot="";if(is_decimal_dot=="1"){arr_key_code=[190,110,46,8,9,27,13]}if(is_decimal_dot=="1"){typingTimer=setTimeout(function(){var new_val=remove_separator_dot(the.val());the.val(thousand_separator_decimal(new_val))},doneTypingInterval)}else{typingTimer=setTimeout(function(){var new_val=remove_separator(the.val());the.val(thousand_separator_decimal(new_val))},doneTypingInterval)}if($.inArray(e.keyCode,arr_key_code)!==-1||(e.keyCode==65&&(e.ctrlKey===true||e.metaKey===true))||(e.keyCode>=35&&e.keyCode<=40)){return}if((e.shiftKey||(e.keyCode<48||e.keyCode>57))&&(e.keyCode<96||e.keyCode>105)){e.preventDefault()}});jQuery("body").on('keydown keyup','.format-number-decimal-new',function(e){var the=jQuery(this);clearTimeout(typingTimer);typingTimer=setTimeout(function(){var new_val=remove_separator(the.val());if(the.val().toString().includes(",")){the.val(thousand_separator_decimal(new_val))}else{the.val(thousand_separator(new_val))}},doneTypingInterval);if($.inArray(e.keyCode,[188,46,8,9,27,13])!==-1||(e.keyCode==65&&(e.ctrlKey===true||e.metaKey===true))||(e.keyCode>=35&&e.keyCode<=40)){return}if((e.shiftKey||(e.keyCode<48||e.keyCode>57))&&(e.keyCode<96||e.keyCode>105)){e.preventDefault()}});jQuery("body").on('keydown keyup','.format-number-decimal-dot',function(e){var the=jQuery(this);clearTimeout(typingTimer);typingTimer=setTimeout(function(){var new_val=remove_separator_dot(the.val());the.val(thousand_separator_decimal_dot(new_val))},doneTypingInterval);if($.inArray(e.keyCode,[190,110,46,8,9,27,13])!==-1||(e.keyCode==65&&(e.ctrlKey===true||e.metaKey===true))||(e.keyCode>=35&&e.keyCode<=40)){return}if((e.shiftKey||(e.keyCode<48||e.keyCode>57))&&(e.keyCode<96||e.keyCode>105)){e.preventDefault()}});jQuery("body").on('keyup keydown','.format-number-minus',function(e){jQuery(this).val(thousand_separator(jQuery(this).val()));if($.inArray(e.keyCode,[189,46,8,9,27,13,110,190])!==-1||(e.keyCode==65&&(e.ctrlKey===true||e.metaKey===true))||(e.keyCode>=35&&e.keyCode<=40)){return}if((e.shiftKey||(e.keyCode<48||e.keyCode>57))&&(e.keyCode<96||e.keyCode>105)){e.preventDefault()}});jQuery("body").on('keyup keydown','.format-phone',function(e){if($.inArray(e.keyCode,[46,8,9,27,13,110,190])!==-1||(e.keyCode==65&&(e.ctrlKey===true||e.metaKey===true))||(e.keyCode>=35&&e.keyCode<=40)){return}if((e.shiftKey||(e.keyCode<48||e.keyCode>57))&&(e.keyCode<96||e.keyCode>105)){e.preventDefault()}});jQuery(document).on('click','.az-table tbody tr td',function(event){var btn=jQuery(this).find('button');if(btn.length==0){jQuery(this).parents('tr').first().toggleClass('selected')}})});window.onscroll=function(){myFunction()};var offset=jQuery('.header-second').offset();var sticky=offset.top;function myFunction(){console.log(sticky);if(window.pageYOffset>sticky){jQuery('.header-second').addClass('sticky')}else{jQuery('.header-second').removeClass('sticky')}};jQuery('.slideshow').slick({dots:true,autoplay:true,autoplaySpeed:5000,});jQuery('.image-home-xs').slick({dots:false,autoplay:false,centerMode:true,centerPadding:'20%',});jQuery('.container-slide-testimonial').slick({autoplay:true,autoplaySpeed:5000,});jQuery('.slide-product').slick({rows: 1,slidesPerRow: 4,slidesToScroll:1,infinite:true,responsive: [{breakpoint: 1024,settings: {rows: 1,slidesPerRow: 4,slidesToScroll: 1,infinite: true,dots: true}},{breakpoint: 600,settings: {slidesPerRow: 3,slidesToScroll: 1}},{breakpoint: 480,settings: {slidesPerRow: 2,slidesToScroll: 1}},]});jQuery(document).ready(function(){jQuery(window).bind('load',function(){jQuery('.category-menu li').hover(function(){var width=jQuery('.col-slideshow').width();var height=jQuery('.col-slideshow').height();var left=jQuery('.col-category').width()-1;jQuery(this).find('.box-subcategory').toggle();jQuery(this).find('.box-subcategory').css('width',width);jQuery(this).find('.box-subcategory').css('height',height);jQuery(this).find('.box-subcategory').css('left',left)},function(){jQuery(this).find('.box-subcategory').hide()})})});jQuery('.subcategory-item').hover(function(){var title=jQuery(this).text();var img=jQuery(this).attr('data-img');jQuery('.img-subcategory').attr('src',img);jQuery('.subcategory-desc').text(title);jQuery('.subcategory-detail').toggle()});jQuery('.slideshow-m').slick({dots:true,autoplay:true,autoplaySpeed:5000,});jQuery(document).ready(function(){});</script>