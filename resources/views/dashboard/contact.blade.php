@extends('layouts.app')
@section('content')

<main class="pt-90">
    <div class="contact-top-bg">
      <div class="mb-2 pb-2"></div>
      <div class="contact-bg-top"></div>
    </div>
    
    <section class="contact-hero-section">
      <h1 class="contact-title">CONTACT</h1>
      <div class="contact-subtitle">
        Have a question or need a custom solution? Our team is here to help you every step of the way.
      </div>
      @if(Session::has('success'))
        <div style="color: #000000 ; font-size:2rem;">
            {{Session::get('success')}}
        </div>
      @endif
      <div class="contact-card">
        <form class="contact-form-custom" action="{{ route('dashboard.store_contact') }}" method="post">
          @csrf
          <div class="contact-form-row">
            <input type="text" class="contact-input" placeholder="Full Name" name="name">
            <input type="email" class="contact-input" placeholder="Email" name="email">
          </div>
          <div class="contact-form-row">
            <input type="text" class="contact-input" placeholder="Téléphone" name="phone">
            <input type="text" class="contact-input" placeholder="Company" name="company">
          </div>
          <div class="contact-form-row">
            <select class="contact-input" placeholder="Industry" name="industry">
              <option value="1">Industry 1</option>
              <option value="2">Industry 2</option>
              <option value="3">Industry 3</option>
            </select>
          </div>
          <div class="contact-form-row">
            <input type="text" class="contact-input" placeholder="Subject" name="subject">
          </div>
          <div class="contact-form-row">
            <textarea class="contact-input contact-textarea" placeholder="Message" name="message"></textarea>
          </div>
          <button type="submit" class="contact-btn">Send Message</button>
        </form>
        <div class="contact-info-col">
            <iframe src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d2621.033728490201!2d-9.5709722!3d30.40925000000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMzDCsDI0JzMzLjMiTiA5wrAzNCcxNS41Ilc!5e1!3m2!1sfr!2sma!4v1751812343853!5m2!1sfr!2sma" class="contact-map" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          <div class="contact-info-box">
            <div class="contact-info-title">Company Address</div>
            <div class="contact-info-divider"></div>
            <div class="contact-info-text">Riad Salam Rue El Karam Magasin N° 17, Agadir 80000</div>
          </div>
          <div class="contact-info-box">
            <div class="contact-info-title">Company Email / Phone</div>
            <div class="contact-info-divider"></div>
            <div class="contact-info-text">contact@topnls.com<br>+212 600 00 00 00</div>
          </div>
        </div>
      </div>
    </section>
  
    
    <div class="contact-bottom-bg">
      <div class="page-divider"></div>
      <section class="faq-section">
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
      </section>
    </div>
  </main>
@endsection