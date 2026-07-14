(function () {
  // Mobile nav
  var toggle = document.getElementById('navToggle');
  var nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Hero carousel (new markup: .hero / .hero-slide / .hero-dots button)
  var banner = document.getElementById('homeBanner');
  if (banner) {
    var slides = banner.querySelectorAll('.hero-slide, .banner-slide');
    var dots = banner.querySelectorAll('.hero-dots button, .banner-dots span, .banner-dots button');
    var idx = 0;
    var timer;
    function go(n) {
      if (!slides.length) return;
      idx = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle('active', i === idx); });
      dots.forEach(function (d, i) { d.classList.toggle('on', i === idx); });
    }
    function next() { go(idx + 1); }
    function start() {
      if (slides.length > 1) timer = setInterval(next, 5500);
    }
    function stop() { clearInterval(timer); }
    var prevBtn = banner.querySelector('.hero-btn.prev, .banner-btn.prev');
    var nextBtn = banner.querySelector('.hero-btn.next, .banner-btn.next');
    if (prevBtn) prevBtn.addEventListener('click', function () { stop(); go(idx - 1); start(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { stop(); go(idx + 1); start(); });
    dots.forEach(function (d) {
      d.addEventListener('click', function () {
        stop();
        go(parseInt(d.getAttribute('data-i'), 10) || 0);
        start();
      });
    });
    start();
  }
})();
