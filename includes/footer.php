</main>
<footer class="site-footer">
  <div class="container footer-main">
    <div class="footer-brand-col">
      <a class="brand footer-brand" href="home.php">
        <span class="brand-mark"><i class="fa-solid fa-book-open"></i></span>
        BookNest<span class="brand-dot">.</span>
      </a>
      <p>A cosy corner for curious minds, quiet evenings, and stories that stay with you.</p>
      <div class="social-links">
        <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" aria-label="Pinterest"><i class="fa-brands fa-pinterest-p"></i></a>
      </div>
    </div>

    <div>
      <h5>Explore</h5>
      <a href="home.php">Home</a>
      <a href="about.php">Our story</a>
      <a href="books.php">Bookshelf</a>
      <a href="contact.php">Contact</a>
    </div>

    <div>
      <h5>Say hello</h5>
      <a href="mailto:<?= htmlspecialchars(BOOKNEST_EMAIL) ?>">
        <i class="fa-regular fa-envelope me-2"></i><?= htmlspecialchars(BOOKNEST_EMAIL) ?>
      </a>
      <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', BOOKNEST_PHONE)) ?>">
        <i class="fa-solid fa-phone me-2"></i><?= htmlspecialchars(BOOKNEST_PHONE) ?>
      </a>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.querySelectorAll('.modal-switch').forEach(function (button) {
    button.addEventListener('click', function () {
      const current = button.closest('.modal');
      const target = document.querySelector(button.getAttribute('data-bs-target'));

      bootstrap.Modal.getOrCreateInstance(current).hide();
      current.addEventListener('hidden.bs.modal', function openTarget() {
        current.removeEventListener('hidden.bs.modal', openTarget);
        bootstrap.Modal.getOrCreateInstance(target).show();
      });
    });
  });

  const requestedModal = new URLSearchParams(window.location.search).get('modal');
  if (requestedModal === 'login' || requestedModal === 'register') {
    const modalEl = document.getElementById(requestedModal + 'Modal');
    if (modalEl) {
      bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
    window.history.replaceState({}, document.title, window.location.pathname);
  }
</script>
</body>
</html>
