document.addEventListener('DOMContentLoaded', function () {
  // Initialize all carousels
  const cards = document.querySelectorAll('.card');

  cards.forEach(card => {
    const images = card.querySelectorAll('.slider-img');
    const dots = card.querySelectorAll('.dot');
    let currentIndex = 0;
    let slideInterval;

    function showImage(index) {
      // Hide current image
      images[currentIndex].classList.remove('active');
      dots[currentIndex].classList.remove('active');

      // Update index
      currentIndex = (index + images.length) % images.length;

      // Show new image
      images[currentIndex].classList.add('active');
      dots[currentIndex].classList.add('active');
    }

    function nextSlide() {
      showImage(currentIndex + 1);
    }

    function prevSlide() {
      showImage(currentIndex - 1);
    }

    function startAutoSlide() {
      slideInterval = setInterval(nextSlide, 5000);
    }

    // Event listeners for dots
    dots.forEach((dot, index) => {
      dot.addEventListener('click', () => showImage(index));
    });

    // Auto slide and pause on hover
    card.addEventListener('mouseenter', () => clearInterval(slideInterval));
    card.addEventListener('mouseleave', startAutoSlide);

    // Initialize
    showImage(0);
    startAutoSlide();
  });

  // Sidebar functionality
  const menuToggle = document.getElementById('menuToggle');
  const sidebar = document.getElementById('sidebar');
  const sidebarOverlay = document.getElementById('sidebarOverlay');
  const sidebarClose = document.getElementById('sidebarClose');

  function toggleSidebar() {
    sidebar.classList.toggle('open');
    sidebarOverlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
  }

  if (menuToggle) menuToggle.addEventListener('click', toggleSidebar);
  if (sidebarClose) sidebarClose.addEventListener('click', toggleSidebar);
  if (sidebarOverlay) sidebarOverlay.addEventListener('click', toggleSidebar);

  // Close sidebar when clicking on a link
  const sidebarLinks = document.querySelectorAll('.sidebar a');
  sidebarLinks.forEach(link => {
    link.addEventListener('click', toggleSidebar);
  });
});

// Mobile search toggle functionality
const mobileSearchToggle = document.createElement('button');
mobileSearchToggle.className = 'mobile-search-toggle';
mobileSearchToggle.innerHTML = '🔍';
mobileSearchToggle.setAttribute('aria-label', 'Toggle search');
mobileSearchToggle.addEventListener('click', function () {
  const searchBar = document.querySelector('.search-bar');
  searchBar.classList.toggle('active');

  // Focus the input when search is activated
  if (searchBar.classList.contains('active')) {
    searchBar.querySelector('input').focus();
  }
});

// Add the toggle button to navbar-right
const navbarRight = document.querySelector('.navbar-right');
if (navbarRight) {
  navbarRight.insertBefore(mobileSearchToggle, navbarRight.firstChild);
}

// Close search when clicking outside
document.addEventListener('click', function (e) {
  const searchBar = document.querySelector('.search-bar');
  if (searchBar.classList.contains('active') &&
    !e.target.closest('.search-bar') &&
    !e.target.closest('.mobile-search-toggle')) {
    searchBar.classList.remove('active');
  }
});

// Improved touch handling for carousel
let touchStartX = 0;
let touchEndX = 0;
const carousel = document.querySelector('.carousel');

carousel.addEventListener('touchstart', (e) => {
  touchStartX = e.changedTouches[0].screenX;
}, {passive: true});

carousel.addEventListener('touchend', (e) => {
  touchEndX = e.changedTouches[0].screenX;
  handleSwipe();
}, {passive: true});

function handleSwipe() {
  if (touchEndX < touchStartX - 50) {
    // Swipe left
    carousel.scrollBy({left: 300, behavior: 'smooth'});
  }
  if (touchEndX > touchStartX + 50) {
    // Swipe right
    carousel.scrollBy({left: -300, behavior: 'smooth'});
  }
}

// Adjust carousel padding based on screen size
function adjustCarouselPadding() {
  if (window.innerWidth <= 992) {
    carousel.style.padding = '20px 10px';
  } else {
    carousel.style.padding = '24px';
  }
}

window.addEventListener('resize', adjustCarouselPadding);
adjustCarouselPadding();