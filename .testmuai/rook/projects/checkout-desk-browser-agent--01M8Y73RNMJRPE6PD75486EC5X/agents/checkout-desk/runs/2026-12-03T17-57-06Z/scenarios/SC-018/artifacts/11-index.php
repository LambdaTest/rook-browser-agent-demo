<!DOCTYPE html>
<html dir="ltr" lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta property="og:type" content="website" />
<meta property="og:locale" content="en_gb" />
<title>Shopping Cart</title>
<base href="https://ecommerce-playground.lambdatest.io/" />

<style>
/* Style of page loader spinner */
.preloader-spinner{
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%,-50%);
    width: 4.375rem;
    height: 4.375rem;
    display: none;
}
.preloader-spinner::after{
    display: block;
    content: "";
    width: 100%;
    height: 100%;
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
    background-color: transparent;
    background-image: url("https://ecommerce-playground.lambdatest.io/image/catalog/maza/demo/mz_poco/spinner/disk.gif");
}
.preloader-spinner.active{
    display: block;
}
.preloader-spinner.active ~ *{
    visibility: hidden;
    overflow: hidden;
}
</style>

<link rel="preconnect" href="https://fonts.gstatic.com">
<link rel="preconnect" href="https://cdnjs.cloudflare.com">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="icon" href="https://ecommerce-playground.lambdatest.io/image/catalog/opencart.ico" type="image/png">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" type="text/css" rel="preload stylesheet" media="all" as="style" crossorigin="anonymous" />
<link href="extension/mz_poco/catalog/view/asset/stylesheet/megastore-2.2/combine/ea5cb4749970174239a9e73a0df251df.css" type="text/css" rel="preload stylesheet" media="all" as="style" crossorigin="anonymous" />


<link href="catalog/view/stylesheet/poco-custom.css" type="text/css" rel="stylesheet" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="extension/mazaengine/catalog/view/javascript/common.min.js"></script>



<!--Custom code between head tag-->

</head>
<body class="checkout-cart" onload="finishPreloader()">
    <div id="page-preloader" class="preloader-spinner active"></div>
      
  <header class="header pg-header">
    <div class="pg-announce">This is a dummy website for Web Automation Testing</div>
    <div class="pg-main-header">
      <div class="container">
        <div class="pg-hdr-row">
          <a class="pg-logo" href="https://ecommerce-playground.lambdatest.io?route=common/home&amp;language=en-gb"><img src="https://ecommerce-playground.lambdatest.io/image/catalog/maza/svg/image2vector.svg" alt="LambdaTest Playground" width="151" height="50"></a>
          <form class="pg-search" action="https://ecommerce-playground.lambdatest.io/index.php?route=product/search" method="GET">
            <input type="hidden" name="route" value="product/search">
            <div class="pg-search-cat dropdown">
              <button type="button" class="pg-cat-btn dropdown-toggle" data-bs-toggle="dropdown">All Categories</button>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=20">Desktops</a></li>
                <li><a class="dropdown-item" href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=18">Laptops &amp; Notebooks</a></li>
                <li><a class="dropdown-item" href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=25">Components</a></li>
                <li><a class="dropdown-item" href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=57">Tablets</a></li>
                <li><a class="dropdown-item" href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=17">Software</a></li>
                <li><a class="dropdown-item" href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=24">Phones &amp; PDAs</a></li>
                <li><a class="dropdown-item" href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=33">Cameras</a></li>
                <li><a class="dropdown-item" href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=34">MP3 Players</a></li>
              </ul>
            </div>
            <input class="pg-search-input" type="text" name="search" placeholder="Search For Products">
            <button class="pg-search-btn" type="submit"><i class="fas fa-search"></i> Search</button>
          </form>
          <div class="pg-hdr-icons">
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=account/wishlist" title="Wish List"><i class="fas fa-heart"></i></a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=account/account" title="My Account"><i class="fas fa-user"></i></a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=checkout/cart" title="Shopping Cart" class="pg-cart"><i class="fas fa-shopping-cart"></i><span>0</span></a>
          </div>
        </div>
      </div>
    </div>
    <nav class="pg-nav">
      <div class="container pg-nav-row">
        <div class="pg-nav-shop">
          <a href="#" class="pg-nav-shop-btn"><i class="fas fa-bars"></i> Shop by Category</a>
          <div class="pg-nav-shop-panel">
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=20"><i class="fas fa-desktop"></i> Desktops</a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=18"><i class="fas fa-laptop"></i> Laptops &amp; Notebooks</a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=25"><i class="fas fa-microchip"></i> Components</a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=57"><i class="fas fa-tablet-screen-button"></i> Tablets</a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=17"><i class="fas fa-compact-disc"></i> Software</a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=24"><i class="fas fa-mobile-screen"></i> Phones &amp; PDAs</a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=33"><i class="fas fa-camera"></i> Cameras</a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=34"><i class="fas fa-music"></i> MP3 Players</a>
          </div>
        </div>
        <span class="pg-nav-sep"></span>
        <ul class="pg-nav-list">
          <li><a class="pg-nav-link pg-active" href="https://ecommerce-playground.lambdatest.io?route=common/home&amp;language=en-gb">Home</a></li>
          <li><a class="pg-nav-link" href="https://ecommerce-playground.lambdatest.io/index.php?route=product/special">Special <span class="pg-pill pg-pill-hot">Hot</span></a></li>
          <li><a class="pg-nav-link" href="https://ecommerce-playground.lambdatest.io/index.php?route=information/information&amp;information_id=4">Blog</a></li>
          <li class="pg-dd">
            <a class="pg-nav-link" href="#">Mega Menu <i class="fas fa-caret-down pg-caret"></i></a>
            <div class="pg-dd-panel pg-mega">
              <div class="pg-mega-col">
                <h6>Electronics</h6>
                <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=20">Desktops</a>
                <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=18">Laptops</a>
                <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=25">Components</a>
              </div>
              <div class="pg-mega-col">
                <h6>Mobile &amp; Tablets</h6>
                <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=57">Tablets</a>
                <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=24">Phones &amp; PDAs</a>
              </div>
              <div class="pg-mega-col">
                <h6>Media</h6>
                <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=33">Cameras</a>
                <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=34">MP3 Players</a>
                <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/category&path=17">Software</a>
              </div>
            </div>
          </li>
          <li class="pg-dd">
            <a class="pg-nav-link" href="#">AddOns <span class="pg-pill pg-pill-featured">Featured</span> <i class="fas fa-caret-down pg-caret"></i></a>
            <div class="pg-dd-panel">
              <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/manufacturer">All Brands</a>
              <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/special">Deals &amp; Specials</a>
              <a href="https://ecommerce-playground.lambdatest.io/index.php?route=product/compare">Compare Products</a>
            </div>
          </li>
        </ul>
        <div class="pg-nav-account pg-dd">
          <a class="pg-nav-link" href="https://ecommerce-playground.lambdatest.io/index.php?route=account/account"><i class="fas fa-user-circle"></i> My account <i class="fas fa-caret-down pg-caret"></i></a>
          <div class="pg-dd-panel pg-dd-right">
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=account/login">Login</a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=account/register">Register</a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=account/order">My Orders</a>
            <a href="https://ecommerce-playground.lambdatest.io/index.php?route=account/wishlist">Wishlist</a>
          </div>
        </div>
      </div>
    </nav>
    <div class="pg-coupon-strip">
      <div class="container pg-coupon-inner">
        <span><strong>Upto 60% Off</strong> on Smartbuy Mobile Accessories, Small Appliances, Automotive Accessories &amp; more</span>
        <span class="pg-coupon-code">SAVE60</span>
      </div>
    </div>
  </header>


<div id="checkout-cart" class="container">
  <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="https://ecommerce-playground.lambdatest.io?route=common/home&amp;language=en-gb"><i class="fas fa-home"></i></a></li>
          <li class="breadcrumb-item"><a href="https://ecommerce-playground.lambdatest.io?route=checkout/cart&amp;language=en-gb">Shopping Cart</a></li>
      </ul>
  <div class="row">
    
    <div id="content" class="col">
      
      <div id="shopping-cart">  <h1>Shopping Cart</h1>
  <p>Your shopping cart is empty!</p>
  <div class="text-end"><a href="https://ecommerce-playground.lambdatest.io?route=common/home&amp;language=en-gb" class="btn btn-primary">Continue</a></div>
</div>
      
    </div>
    
  </div>
</div>
<script type="text/javascript"><!--
$('#shopping-cart').on('submit', '#output-cart form', function(e) {
    e.preventDefault();

    var element = this;

    if (e.originalEvent !== undefined && e.originalEvent.submitter !== undefined) {
        var button = e.originalEvent.submitter;
    } else {
        var button = '';
    }

    $.ajax({
        url: $(button).attr('formaction'),
        type: 'post',
        data: $(element).serialize(),
        dataType: 'json',
        beforeSend: function() {
            $(button).button('loading');
        },
        complete: function() {
            $(button).button('reset');
        },
        success: function(json) {
            console.log(json);

            if (json['redirect']) {
                location = json['redirect'];
            }

            if (json['error']) {
                $('#alert').prepend('<div class="alert alert-danger alert-dismissible"><i class="fa-solid fa-circle-exclamation"></i> ' + json['error'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
            }

            if (json['success']) {
                $('#alert').prepend('<div class="alert alert-success alert-dismissible"><i class="fa-solid fa-circle-exclamation"></i> ' + json['success'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');

                $('#shopping-cart').load('index.php?route=checkout/cart.list&language=en-gb', {}, function() {
                    $('#cart').load('index.php?route=common/cart.info&language=en-gb');
                });
            }
        },
        error: function(xhr, ajaxOptions, thrownError) {
            console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
        }
    });
});

$('#shopping-cart').on('click', '.btn-danger', function(e) {
    e.preventDefault();

    var element = this;

    $.ajax({
        url: $(element).attr('href'),
        dataType: 'json',
        beforeSend: function() {
            $(element).button('loading');
        },
        complete: function() {
            $(element).button('reset');
        },
        success: function(json) {
            console.log(json);

            if (json['redirect']) {
                location = json['redirect'];
            }

            if (json['error']) {
                $('#alert').prepend('<div class="alert alert-danger alert-dismissible"><i class="fa-solid fa-circle-exclamation"></i> ' + json['error'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
            }

            if (json['success']) {
                $('#alert').prepend('<div class="alert alert-success alert-dismissible"><i class="fa-solid fa-circle-exclamation"></i> ' + json['success'] + ' <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');

                $('#shopping-cart').load('index.php?route=checkout/cart.list&language=en-gb');
            }
        },
        error: function(xhr, ajaxOptions, thrownError) {
            console.log(thrownError + "\r\n" + xhr.statusText + "\r\n" + xhr.responseText);
        }
    });
});

$('#shopping-cart').observe(function(e) {
    $('#cart').load('index.php?route=common/cart.info&language=en-gb');
});

$('#cart').on('submit', 'form', function(e) {
    window.setTimeout(function() {
        $('#shopping-cart').load('index.php?route=checkout/cart.list&language=en-gb');
    }, 3000);
});
//--></script>
<footer class="footer pg-footer">
  <div class="container">
    <div class="pg-footer-cols">
      <div>
        <h5>Information</h5>
        <ul>
          <li><a href="index.php?route=information/information&information_id=4">About Us</a></li>
          <li><a href="index.php?route=information/information&information_id=6">Delivery Information</a></li>
          <li><a href="index.php?route=information/information&information_id=3">Privacy Policy</a></li>
          <li><a href="index.php?route=information/information&information_id=5">Terms &amp; Conditions</a></li>
        </ul>
      </div>
      <div>
        <h5>Customer Service</h5>
        <ul>
          <li><a href="index.php?route=information/contact">Contact Us</a></li>
          <li><a href="index.php?route=account/returns">Returns</a></li>
          <li><a href="index.php?route=information/sitemap">Site Map</a></li>
        </ul>
      </div>
      <div>
        <h5>Extras</h5>
        <ul>
          <li><a href="index.php?route=product/manufacturer">Brands</a></li>
          <li><a href="index.php?route=account/voucher">Gift Certificates</a></li>
          <li><a href="index.php?route=product/special">Specials</a></li>
        </ul>
      </div>
      <div>
        <h5>My Account</h5>
        <ul>
          <li><a href="index.php?route=account/account">My Account</a></li>
          <li><a href="index.php?route=account/order">Order History</a></li>
          <li><a href="index.php?route=account/wishlist">Wish List</a></li>
          <li><a href="index.php?route=account/newsletter">Newsletter</a></li>
        </ul>
      </div>
    </div>
    <div class="pg-footer-bottom">LambdaTest Playground — a dummy website for Web Automation Testing</div>
  </div>
</footer>

<div id="svg-data" class="d-none"><svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"></svg></div> 
<!--Javascript-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.0/js/bootstrap.bundle.min.js" type="text/javascript"></script><script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.min.js" type="text/javascript"></script><script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.lazy/1.7.9/jquery.lazy.plugins.min.js" type="text/javascript"></script><script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-countdown/2.1.0/js/jquery.plugin.min.js" type="text/javascript"></script><script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-countdown/2.1.0/js/jquery.countdown.min.js" type="text/javascript"></script><script src="extension/mz_poco/catalog/view/asset/javascript/megastore-2.2/combine/2907bbdca226da99f948675f62e605f4all.js" type="text/javascript"></script>
<!--Schema-->
<script type="application/ld+json">{
    "@context": "http://schema.org",
    "@type": "Organization",
    "url": "https://ecommerce-playground.lambdatest.io/",
    "name": "Your Store",
    "logo": "https://ecommerce-playground.lambdatest.io/image/catalog/maza/svg/image2vector.svg",
    "contactPoint": [
        {
            "@type": "ContactPoint",
            "telephone": "123456789",
            "email": "admin@example.com",
            "contactType": "Customer Service"
        }
    ]
}</script><script type="application/ld+json">{
    "@context": "http://schema.org",
    "@type": "WebSite",
    "url": "https://ecommerce-playground.lambdatest.io/",
    "potentialAction": {
        "@type": "SearchAction",
        "target": "https://ecommerce-playground.lambdatest.io?route=product/search&amp;search={search_term_string}",
        "query": "required",
        "query-input": "required name=search_term_string"
    }
}</script>

<!--Currency-->
<form action="https://ecommerce-playground.lambdatest.io?route=common/currency.save&amp;language=en-gb" method="post" enctype="multipart/form-data" id="form-currency">
<input type="hidden" name="code" value="" /><input type="hidden" name="redirect" value="" />
</form>

<!--Custom code before body tag-->

<!-- notification -->
<div id="notification-box-top"></div>
<div id="notification-box-bottom"></div>

<!-- Opencart alert -->
<div id="alert" class="position-fixed top-0 end-0 m-3" style="z-index: 9999;"></div>

<!-- Quick view -->
<div id="quick-view" class="modal fade quick-view" role="dialog"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content"><button type="button" class="btn-close mz-modal-close" aria-label="close" data-bs-dismiss="modal"></button><div class="modal-body p-0"></div><div class="loader-spinner"></div></div></div></div>

<div class="floating-action m-4">
    <!-- Push notification -->
    

    <!-- Back to top-->
    </div>

</body></html>
