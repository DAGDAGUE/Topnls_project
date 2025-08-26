(function() {
    var faqs = document.querySelectorAll('.faq');
    faqs.forEach(function(faq) {
      var question = faq.querySelector('.faq-question');
      question.addEventListener('click', function() {
        faqs.forEach(function(otherFaq) {
          if (otherFaq !== faq) {
            otherFaq.classList.remove('active');
          }
        });
        faq.classList.toggle('active');
      });
    });
  })();



document.addEventListener('DOMContentLoaded', function() {


  // Hot Deals slider navigation
  document.querySelectorAll('.hot-deals').forEach(function(section) {
    const sliderRow = section.querySelector('.hot-deals-slider-row');
    const prevBtn = section.querySelector('.hot-deals-prev');
    const nextBtn = section.querySelector('.hot-deals-next');
    if (sliderRow && prevBtn && nextBtn) {
      prevBtn.addEventListener('click', function() {
        sliderRow.scrollBy({ left: -sliderRow.offsetWidth * 0.8, behavior: 'smooth' });
      });
      nextBtn.addEventListener('click', function() {
        sliderRow.scrollBy({ left: sliderRow.offsetWidth * 0.8, behavior: 'smooth' });
      });
    }
  });

});


document.getElementById('hot-deals-prev').onclick = function() {
  document.querySelector('.hot-deals-slider-row').scrollBy({ left: -350, behavior: 'smooth' });
};
document.getElementById('hot-deals-next').onclick = function() {
  document.querySelector('.hot-deals-slider-row').scrollBy({ left: 350, behavior: 'smooth' });
};

