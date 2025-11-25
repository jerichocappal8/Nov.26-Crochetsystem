@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')
<section class="hero">
  <div class="hero__overlay"></div>
  <div class="hero__content">
    <h1 class="hero__title">
      <span class="hero__line hero__line--top"></span>
      ON THE<br>THREADS
      <span class="hero__line hero__line--bottom"></span>
    </h1>
    <p class="hero__tag">Handmade with love — Goodies, Charms, and Creations just for you.</p>
    <a href="shop" class="hero__cta" aria-label="Shop now">Shop Now</a>
  </div>
</section>

<section class="best-products-full">
  <div class="best-products-inner">
    <div class="best-info">
      <h2>BEST PRODUCTS</h2>
      <p>Best things that you should buy.</p>
      <a href="shop" class="btn-ghost">Shop Now</a>
    </div>

    <div class="product-carousel" data-carousel>
      <button class="pc-nav pc-prev" data-prev aria-label="Previous">‹</button>
      
      <div class="product-track" data-track>
        <article class="product-card">
          <img src="/images/productsample/productsample1.jpg" alt="Crochet scrunchies">
          <div class="product-label">Crochet scrunchies</div>
        </article>

        <article class="product-card">
          <img src="/images/productsample/productsample2.jpg" alt="Crochet headband">
          <div class="product-label">Mini bouquets</div>
        </article>

        <article class="product-card">
          <img src="/images/productsample/productsample3.jpg" alt="Mini crochet cherries">
          <div class="product-label">Crochet greeting cards</div>
        </article>

        <article class="product-card">
          <img src="/images/productsample/productsample4.jpg" alt="Flower hair clip">
          <div class="product-label">>Mini crochet cherries</div>
        </article>

        <article class="product-card">
          <img src="/images/productsample/productsample5.jpg" alt="Crochet keychain">
          <div class="product-label">Pink Flowers</div>
        </article>

        <article class="product-card">
          <img src="/images/productsample/productsample6.jpg" alt="Phone charm">
          <div class="product-label">Sunflower</div>
        </article>
      </div>

      <button class="pc-nav pc-next" data-next aria-label="Next">›</button>
    </div>
  </div>
</section>
<section class="thanks">
  <div class="thanks__inner">
    <h2 class="thanks__title">THANK YOU FOR SHOPPING</h2>

    <p class="thanks__intro">
      Crochetbyrea, we are dedicated to making your experience with us exceptional.
      Your feedback and satisfaction are at the core of everything we do. If there’s ever anything we can do to better serve you, please don’t hesitate to reach out.
    </p>

    <p class="thanks__quote">
      “Thank you once again for being a valued member of the Crochetbyrea community.
      We look forward to continuing to serve you with style, quality, and care.”
    </p>

    <div class="thanks__follow">
      <div class="thanks__follow-text">Follow Us @</div>
      <div class="thanks__icons">
        <a href="https://www.instagram.com/crochetbyrea/" target="_blank" aria-label="Instagram">
          <img src="/images/things/instagram.png" alt="Instagram" class="thanks__icon">
        </a>
        <a href="https://www.facebook.com/profile.php?id=61555743067727" target="_blank" aria-label="Facebook">
          <img src="/images/things/facebook.png" alt="Messenger" class="thanks__icon">
        </a>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/hero-parallax.js') }}" defer></script>
@endpush

@push('scripts')
<script src="{{ asset('js/product-carousel.js') }}" defer></script>
@endpush
