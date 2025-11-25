@extends('layouts.app')

@section('title', 'Contact / FAQ')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer/faq.css') }}">
@endpush

@section('content')
  <header class="hero" role="banner">
    <div class="container hero-inner">
      <div class="hero-text">
        <h1 class="hero-title">Get in touch</h1>
        <p class="hero-sub">We love our customers — reach out via Instagram, order chat, email, or phone. We're here to help Monday–Friday.</p>
      </div>
    </div>
  </header>

  <main class="container section-contact" id="contactPage">
    <section class="contact-grid">

      <div class="left card">
        <h2 class="accent">Come &amp; Say Hi</h2>

        <address class="address">
          19 Zamora Street, Santiago, Binalonan<br>
          Pangasinan, Philippines
        </address>

        <div class="socials" aria-label="Social links">
          <a class="social-link" href="https://www.instagram.com/crochetbyrea/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <img src="{{ asset('images/things/instagram.png') }}" alt="Instagram">
          </a>
          <a class="social-link" href="https://www.facebook.com/profile.php?id=61555743067727" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <img src="{{ asset('images/things/facebook.png') }}" alt="Facebook">
          </a>
        </div>

        <h3 class="service">Customer Service</h3>

        <ul class="contact-list">
          <li>
            <strong>Phone:</strong>
            <span id="phoneValue">0945 4511 123</span>
            <button class="tiny-btn" data-copy="0945 4511 123" aria-label="Copy phone">Copy</button>
            <a class="tiny-link" href="tel:09454511123" aria-label="Call phone">Call</a>
          </li>

          <li>
            <strong>Email:</strong>
            <span id="emailValue">valdezreabelle@gmail.com</span>
            <button class="tiny-btn" data-copy="valdezreabelle@gmail.com" aria-label="Copy email">Copy</button>
            <a class="tiny-link" href="mailto:valdezreabelle@gmail.com">Email</a>
          </li>

          <li><strong>Hours:</strong> Monday – Friday, 9:00am – 7:00pm PHT</li>
        </ul>

        <hr>

        <!-- <h3 class="service">Quick help</h3>
        <p class="muted">Prefer to send a message? Use the form to send a quick inquiry — it will open your email client if an API isn't configured.</p> -->
      </div>

      <div class="right">
        <div class="card map-card">
          <h3 class="accent">Our location</h3>
          <div class="map-wrapper">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7238.36242722297!2d120.57465128356856!3d16.04536774286989!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3391150086960485%3A0x66009873646b1381!2sPulido&#39;s%20Garden!5e0!3m2!1sen!2sph!4v1762244174831!5m2!1sen!2sph"
              title="Store location on Google Maps"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              ></iframe>
          </div>

          <div class="map-actions">
            <a class="map-btn" href="https://maps.app.goo.gl/Xcsvyxf9hSm94pRZ8" target="_blank" rel="noopener noreferrer">📍 View on Google Maps</a>
          </div>
        </div>

        <!--  <div class="card contact-form-card" aria-labelledby="contactFormTitle">
          <h3 id="contactFormTitle">Send us a message</h3>
          <form id="contactForm" class="contact-form" novalidate>
            <label for="name">Your name</label>
            <input id="name" name="name" type="text" required placeholder="Jane Doe">

            <label for="email">Your email</label>
            <input id="email" name="email" type="email" required placeholder="you@example.com">

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="4" required placeholder="How can we help?"></textarea>

            <div class="form-actions">
              <button type="submit" class="btn primary">Send message</button>
              <button type="reset" class="btn ghost">Clear</button>
            </div>
            <div id="formStatus" role="status" aria-live="polite" class="form-status"></div>
          </form>
        </div> -->
      </div>

    </section>
  </main>

  <footer class="footer-note container">
    <small>© <span id="year"></span> crochetbyrea. All rights reserved.</small>
  </footer>
@endsection

@push('scripts')
<script src="{{ asset('js/faq.js') }}" defer></script>
@endpush
