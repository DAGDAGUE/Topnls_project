@extends('layouts.app')
@section('content')
<main class="about-main pt-90">
    <section class="about-hero-section">
      <div class="about-hero-bg"></div>
      <div class="about-hero-content">
        <h1 class="about-title">About</h1>
        <div class="about-brands">TOPNet &nbsp; | &nbsp; TOPLink &nbsp; | &nbsp; TOPSat</div>
        <div class="about-subtitle">
          <strong>One Vision. Three Brands. Limitless Possibilities.</strong><br>
          At the heart of today's digital transformation, there's one name driving smarter connections across Morocco and beyond
        </div>
      </div>
    </section>

    <section class="about-cards-section">
      <div class="about-split-row">
        <div class="about-split-img" style="background-image: url('{{ asset('assets/images/img_1.png') }}');"></div>
        <div class="about-split-card1">
          <div class="about-card-text">
            <strong>TOPNet</strong> is our flagship brand, focused on high-performance networking and security solutions. From professional-grade Ethernet cables to advanced surveillance systems and smart connectivity tools, <strong>TOPNet</strong> equips businesses with the backbone of digital operations.<br><br>
            <strong>Trusted by IT integrators, businesses, and public institutions.</strong>
          </div>
        </div>
      </div>
      <div class="about-split-row">
        <div class="about-split-card2">
          <div class="about-card-text">
            <strong>TOPLink</strong> bridges the digital divide with accessible, high-quality communication solutions.  Specializing in fiber optics, Wi-Fi technologies, and telecommunication accessories, we help homes and businesses stay seamlessly connected.<br><br>
            <strong>Chosen by homes and businesses for seamless, high-speed connectivity</strong>
          </div>
        </div>
        <div class="about-split-img" style="background-image: url('{{ asset('assets/images/img_3.png') }}');"></div>
      </div>
      <div class="about-split-row">
        <div class="about-split-img" style="background-image: url('{{ asset('assets/images/img_2.png') }}');"></div>
        <div class="about-split-card1">
          <div class="about-card-text">
            <strong>TOPSat</strong> brings satellite communication and TV technology to life. Whether you're looking for satellite receivers, accessories, or installation equipment, <strong>TOPSat</strong> is the go-to brand for high-quality, user-friendly satellite solutions.<br><br>
            <strong>Preferred by installers and resellers for reliable satellite and TV solutions</strong>
          </div>
        </div>
      </div>
    </section>

    <section class="about-mission-section">
      <div class="about-mission-content">
        <h2 class="about-mission-title">Why Work With Us?</h2>
        <ul class="about-mission-list">
          <li>Reliable Products tested and approved by industry professionals</li>
          <li>Local Expertise with a deep understanding of Moroccan and regional markets</li>
          <li>Dedicated Support for resellers, installers, and end-users</li>
          <li>Competitive Pricing without compromising on performance</li>
        </ul>
        <h2 class="about-mission-subtitle">Together, We Build the Future of Connection</h2>
        <p class="about-mission-desc">
          Whether you're wiring a new office, installing a satellite system, <br>
          or building smart infrastructure,<b>TOPNet</b>, <b>TOPLink</b>, and <b>TOPSat</b> <br>
          are here to power your progress — one solution at a time.<br>
          Your connection to quality starts here.
        </p>
      </div>
    </section>

    
    <div class="mb-3 mb-xl-5 pt-1 pb-4"></div>

    <div class="faq-container">
      <div class="faq-title">Frequently Asked Questions</div>
  
      <div class="faq">
        <div class="faq-question">What is your return policy?</div>
        <div class="faq-answer">
          We offer a 30-day return policy on all products. Simply contact our support team and we'll guide you through the process.
        </div>
      </div>
  
      <div class="faq">
        <div class="faq-question">Do you offer international shipping?</div>
        <div class="faq-answer">
          Yes! We ship worldwide with fast and tracked delivery. Shipping times vary depending on your location.
        </div>
      </div>
  
      <div class="faq">
        <div class="faq-question">Can I change or cancel my order?</div>
        <div class="faq-answer">
          Orders can be modified or canceled within 12 hours of purchase. Please reach out to our support team as soon as possible.
        </div>
      </div>
  
      <div class="faq">
        <div class="faq-question">How can I contact customer support?</div>
        <div class="faq-answer">
          You can contact us via email, chat, or our support ticket system available on the Contact Us page.
        </div>
      </div>
    </div>
  </main>
  <style>
    .about-hero-bg {
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: url('assets/images/bg-contact.jpg') center/cover no-repeat;
      opacity: 0.25;
      z-index: 1;
    }
  </style>
@endsection