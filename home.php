<?php
require_once 'db.php';
$page_title = 'BookNest | A little world between pages';
require 'includes/header.php';
?>

<section class="hero hero-home">
  <div class="hero-overlay"></div>
  <div class="container hero-content">
    <div class="hero-copy">
      <span class="eyebrow">
        <i class="fa-solid fa-sparkles"></i>
        Your next chapter starts here
      </span>
      <h1>Find a story<br><em>that feels like you.</em></h1>
      <p>From page-turning adventures to slow, thoughtful reads — find a book that makes your everyday a little more magical.</p>
      <div class="hero-actions">
        <a class="btn btn-brown btn-lg" href="books.php">
          Explore the bookshelf
          <i class="fa-solid fa-arrow-right ms-2"></i>
        </a>
        <a class="btn btn-light-outline btn-lg" href="about.php">Our little story</a>
      </div>
    </div>
  </div>
</section>

<section class="section-pad intro-section">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5">
        <div class="image-frame intro-image">
          <img src="https://i.pinimg.com/1200x/06/a9/74/06a9744f2f232599a9ce5d03e4756c73.jpg" alt="Books and a warm reading corner">
        </div>
      </div>
      <div class="col-lg-7">
        <span class="eyebrow">A little about BookNest</span>
        <h2 class="section-title">More than books.<br><em>A feeling.</em></h2>
        <p class="lead-copy">BookNest is a welcoming nook for readers who believe that the right book can feel like a friend, a journey, or a fresh beginning.</p>
        <p class="body-copy">We bring together stories worth keeping, thoughtful recommendations, and a calm little space where you can slow down and let your imagination wander.</p>
        <a class="text-link" href="about.php">Get to know us <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

<section class="section-pad featured-section">
  <div class="container">
    <div class="section-heading">
      <div>
        <span class="eyebrow">Picked with love</span>
        <h2 class="section-title">Featured <em>favourites</em></h2>
      </div>
      <a class="text-link" href="books.php">View all books <i class="fa-solid fa-arrow-right"></i></a>
    </div>

    <div class="row g-4 book-grid">
      <?php
      $featured = [
        ['The Little Prince', 'Antoine de Saint-Exupéry', 'https://i.pinimg.com/736x/a0/13/28/a013289f42597f33c5f824e905c51183.jpg', 'A timeless tale'],
        ['The Secret Garden', 'Frances Hodgson Burnett', 'https://i.pinimg.com/736x/87/c6/14/87c6148024767ec646a445be76fd5cd5.jpg', 'A gentle classic'],
        ['Pride & Prejudice', 'Jane Austen', 'https://i.pinimg.com/736x/35/d7/66/35d76683cab754cc805d320609b37c5e.jpg', 'A beloved romance'],
        ['The Alchemist', 'Paulo Coelho', 'https://i.pinimg.com/736x/33/17/09/331709e76da4e3d0246165f4abdb68ed.jpg', 'A journey within'],
      ];

      foreach ($featured as $i => $b):
      ?>
        <div class="col-6 col-lg-3">
          <article class="book-card">
            <a class="book-cover" href="books.php">
              <img src="<?= htmlspecialchars($b[2]) ?>" alt="Book cover inspiration">
              <span class="book-badge"><?= htmlspecialchars($b[3]) ?></span>
            </a>
            <div class="book-info">
              <h3><?= htmlspecialchars($b[0]) ?></h3>
              <p><?= htmlspecialchars($b[1]) ?></p>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="benefits-strip">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4 benefit">
        <i class="fa-solid fa-heart"></i>
        <div>
          <h4>Thoughtfully chosen</h4>
          <p>Books that spark something special.</p>
        </div>
      </div>
      <div class="col-md-4 benefit">
        <i class="fa-solid fa-mug-hot"></i>
        <div>
          <h4>Made for slow moments</h4>
          <p>Your cosy reading ritual begins here.</p>
        </div>
      </div>
      <div class="col-md-4 benefit">
        <i class="fa-solid fa-feather-pointed"></i>
        <div>
          <h4>Stories for everyone</h4>
          <p>Find your next favourite chapter.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="image-cta image-cta-home">
  <div class="image-cta-shade"></div>
  <div class="container image-cta-content">
    <span class="eyebrow eyebrow-light">A quiet moment, just for you</span>
    <h2>Make room for<br><em>a little wonder.</em></h2>
    <p>Pick up a book. Put the world on pause.</p>
    <a class="btn btn-cream btn-lg" href="books.php">
      Find your next read
      <i class="fa-solid fa-arrow-right ms-2"></i>
    </a>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
