{{-- resources/views/customer/FAQ/frequentlyaskedquestions.blade.php --}}
@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer/faq-accordion.css') }}">
@endpush

@section('content')
<main class="faq-page container">
  <header class="faq-hero">
    <h1 class="faq-title">Frequently Asked Questions</h1>
    <div class="faq-search-wrap">
      <label for="faq-search" class="sr-only">Search questions</label>
      <input id="faq-search" class="faq-search" type="search" placeholder="Search for a question" aria-label="Search FAQ">
    </div>
  </header>

<section class="faq-list" id="faqList" aria-live="polite">
  <article class="faq-item" data-keywords="orders how to order shipping checkout">
    <header class="faq-item-head">
      <button class="faq-q" aria-expanded="false" aria-controls="a1" id="q1">
        <span class="faq-q-text">How do I place an order?</span>
        <span class="faq-q-icon" aria-hidden="true">+</span>
      </button>
    </header>
    <div id="a1" class="faq-a" role="region" aria-labelledby="q1" aria-hidden="true">
      <p>Browse our shop and click a product to view details. Choose size/color (if available), enter quantity, then click <strong>Add to cart</strong>. When you're ready, open your cart and follow the checkout steps to enter shipping and payment information.</p>
    </div>
  </article>

  <article class="faq-item" data-keywords="shipping delivery time cost philippines international">
    <header class="faq-item-head">
      <button class="faq-q" aria-expanded="false" aria-controls="a2" id="q2">
        <span class="faq-q-text">What are your shipping options and delivery times?</span>
        <span class="faq-q-icon" aria-hidden="true">+</span>
      </button>
    </header>
    <div id="a2" class="faq-a" role="region" aria-labelledby="q2" aria-hidden="true">
      <p>We ship via local couriers within the Philippines. Standard shipping usually takes 2–5 business days depending on your location. We also offer express options at checkout for faster delivery. International shipping is available for select items—check the product page or contact us for rates.</p>
    </div>
  </article>

  <article class="faq-item" data-keywords="custom orders personalization made to order lead time">
    <header class="faq-item-head">
      <button class="faq-q" aria-expanded="false" aria-controls="a3" id="q3">
        <span class="faq-q-text">Do you accept custom or personalized orders?</span>
        <span class="faq-q-icon" aria-hidden="true">+</span>
      </button>
    </header>
    <div id="a3" class="faq-a" role="region" aria-labelledby="q3" aria-hidden="true">
      <p>Yes! We love custom work. Send your request (size, color, style, any reference photos) via our contact form or social DMs. Lead time for custom pieces varies—typically 7–21 days—depending on complexity and current order queue. We'll confirm price and estimated completion time before starting.</p>
    </div>
  </article>

  <article class="faq-item" data-keywords="returns refunds exchange damaged item policy">
    <header class="faq-item-head">
      <button class="faq-q" aria-expanded="false" aria-controls="a4" id="q4">
        <span class="faq-q-text">What is your returns / refund policy?</span>
        <span class="faq-q-icon" aria-hidden="true">+</span>
      </button>
    </header>
    <div id="a4" class="faq-a" role="region" aria-labelledby="q4" aria-hidden="true">
      <p>Because our items are handmade, we don't accept returns for simple change-of-mind. If an item arrives damaged or incorrect, contact us within 48 hours with photos and order details. We'll arrange a replacement or refund based on the issue.</p>
    </div>
  </article>

  <article class="faq-item" data-keywords="payment methods gcash bank paypal credit card">
    <header class="faq-item-head">
      <button class="faq-q" aria-expanded="false" aria-controls="a5" id="q5">
        <span class="faq-q-text">Which payment methods do you accept?</span>
        <span class="faq-q-icon" aria-hidden="true">+</span>
      </button>
    </header>
    <div id="a5" class="faq-a" role="region" aria-labelledby="q5" aria-hidden="true">
      <p>We accept GCash and bank transfer locally. If available, we also support PayPal and card payments through our checkout gateway. Payment instructions are shown at checkout and in your order confirmation email.</p>
    </div>
  </article>

  <article class="faq-item" data-keywords="tracking order status track shipment tracking number">
    <header class="faq-item-head">
      <button class="faq-q" aria-expanded="false" aria-controls="a6" id="q6">
        <span class="faq-q-text">How can I track my order?</span>
        <span class="faq-q-icon" aria-hidden="true">+</span>
      </button>
    </header>
    <div id="a6" class="faq-a" role="region" aria-labelledby="q6" aria-hidden="true">
      <p>Once your order ships, we email you a tracking number. You can use that number on the courier’s website to track delivery. If you didn't receive tracking info, message us with your order number and we'll provide an update.</p>
    </div>
  </article>

  <article class="faq-item" data-keywords="materials yarn fiber care washing instructions">
    <header class="faq-item-head">
      <button class="faq-q" aria-expanded="false" aria-controls="a7" id="q7">
        <span class="faq-q-text">What materials do you use, and how do I care for my crochet item?</span>
        <span class="faq-q-icon" aria-hidden="true">+</span>
      </button>
    </header>
    <div id="a7" class="faq-a" role="region" aria-labelledby="q7" aria-hidden="true">
      <p>We use a mix of cotton, acrylic, and specialty yarns—material is listed on each product page. To care for your crochet pieces, hand wash gently or use a delicate cycle in a laundry bag, lay flat to dry, and avoid high heat to keep shape and color.</p>
    </div>
  </article>

  <article class="faq-item" data-keywords="bulk wholesale discounts resellers wholesale pricing">
    <header class="faq-item-head">
      <button class="faq-q" aria-expanded="false" aria-controls="a8" id="q8">
        <span class="faq-q-text">Do you offer wholesale or bulk order discounts?</span>
        <span class="faq-q-icon" aria-hidden="true">+</span>
      </button>
    </header>
    <div id="a8" class="faq-a" role="region" aria-labelledby="q8" aria-hidden="true">
      <p>Yes — for bulk or wholesale inquiries, please contact us with the items and quantities you need. We’ll provide pricing, lead times, and shipping options. Discounts depend on order size and customization requirements.</p>
    </div>
  </article>
</section>
    <!-- Add more items here in same pattern -->
  </section>
</main>
@endsection

@push('scripts')
<script src="{{ asset('js/faq-accordion.js') }}"></script>
@endpush
