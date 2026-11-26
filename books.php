<?php require_once 'db.php';
$page_title = 'Books | BookNest';
require 'includes/header.php'; ?>
<section class="hero hero-books">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="hero-copy"><span class="eyebrow"><i class="fa-solid fa-book-open"></i> The BookNest bookshelf</span>
            <h1>One more chapter.<br><em>One new world.</em></h1>
            <p>Explore stories that comfort, surprise and inspire — your next favourite book might be just around the
                corner.</p>
            <div class="hero-actions"><a class="btn btn-brown btn-lg" href="#collection">Explore the collection <i
                        class="fa-solid fa-arrow-down ms-2"></i></a><a class="btn btn-light-outline btn-lg"
                    href="contact.php">Need a recommendation?</a></div>
        </div>
    </div>
    <div class="hero-bottom-label">EXPLORE OUR COLLECTION <span>✦</span> FIND YOUR NEXT READ</div>
</section>
<section class="section-pad collection-intro" id="collection">
    <div class="container">
        <div class="center-heading"><span class="eyebrow">Explore our collection</span>
            <h2 class="section-title">Discover your next <em>favourite book.</em></h2>
            <p class="lead-copy">From comforting classics to inspiring journeys, browse a few stories we think you’ll
                love.</p>
        </div>
        <div class="row g-4 mt-4">
            <?php $books = [['The Little Prince', 'Antoine de Saint-Exupéry', 'Classic', 'https://i.pinimg.com/736x/db/03/fe/db03fe5a569b6fae57ec0bd8ed207414.jpg'], ['The Secret Garden', 'Frances Hodgson Burnett', 'Fiction', 'https://i.pinimg.com/1200x/76/46/6a/76466aefe243ee606a339c2fe22d7d43.jpg'], ['Pride & Prejudice', 'Jane Austen', 'Romance', 'https://i.pinimg.com/736x/c2/f3/80/c2f3807aa0d8642ea569276720bd2441.jpg'], ['The Alchemist', 'Paulo Coelho', 'Inspiration', 'https://i.pinimg.com/736x/f2/16/13/f21613222257e77e3a7cc8d09eb83bcb.jpg'], ['Little Women', 'Louisa May Alcott', 'Classic', 'https://i.pinimg.com/736x/ad/10/1f/ad101f71099b852cb346b6a1c5146d3f.jpg'], ['The Book Thief', 'Markus Zusak', 'Fiction', 'https://i.pinimg.com/236x/e2/04/d9/e204d9a69d00cae7cc7ced0f7bf433e9.jpg']];
            foreach ($books as $b): ?>
                <div class="col-6 col-md-4 col-lg-4">
                    <article class="book-card book-card-large"><a class="book-cover" href="contact.php"><img
                                src="<?= htmlspecialchars($b[3]) ?>" alt="Book cover inspiration"><span
                                class="book-badge"><?= htmlspecialchars($b[2]) ?></span></a>
                        <div class="book-info">
                            <h3><?= htmlspecialchars($b[0]) ?></h3>
                            <p><?= htmlspecialchars($b[1]) ?></p><a class="text-link small-link" href="contact.php">Ask
                                about this book <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </article>
                </div><?php endforeach; ?>
        </div>
    </div>
</section>
<section class="genre-section section-pad">
    <div class="container">
        <div class="section-heading">
            <div><span class="eyebrow">Follow your mood</span>
                <h2 class="section-title">A shelf for every <em>feeling.</em></h2>
            </div>
        </div>
        <div class="genre-list"><a href="#collection"><i class="fa-solid fa-feather"></i> Classics</a><a
                href="#collection"><i class="fa-solid fa-heart"></i> Romance</a><a href="#collection"><i
                    class="fa-solid fa-wand-magic-sparkles"></i> Fantasy</a><a href="#collection"><i
                    class="fa-solid fa-lightbulb"></i> Inspiration</a><a href="#collection"><i
                    class="fa-solid fa-magnifying-glass"></i> Mystery</a></div>
        <p class="genre-note">Looking for something specific? Tell us what you love and we’ll help you find a good
            match.</p>
    </div>
</section>
<section class="image-cta image-cta-books">
    <div class="image-cta-shade"></div>
    <div class="container image-cta-content"><span class="eyebrow eyebrow-light">Your next page awaits</span>
        <h2>Let your imagination<br><em>take the lead.</em></h2>
        <p>Tell us what you’re in the mood to read.</p><a class="btn btn-cream btn-lg" href="contact.php">Get a
            recommendation <i class="fa-solid fa-arrow-right ms-2"></i></a>
    </div>
</section>
<?php require 'includes/footer.php'; ?>