document.addEventListener('DOMContentLoaded', () => {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });

  document.querySelectorAll('.reveal').forEach((item) => observer.observe(item));

  document.querySelectorAll('.card-visual img, .gallery-grid img').forEach((img) => {
    img.addEventListener('mouseenter', () => img.classList.add('shadow-lg'));
    img.addEventListener('mouseleave', () => img.classList.remove('shadow-lg'));
  });
});
