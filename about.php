<?php
require_once 'db.php';
$page_title = 'About BookNest | Our story';
require 'includes/header.php';
?>

<section class="hero hero-about">
	<div class="hero-overlay"></div>
	<div class="container hero-content">
		<div class="hero-copy">
			<span class="eyebrow">
				<i class="fa-solid fa-feather"></i> The heart behind the pages
			</span>
			<h1>A small nook<br><em>with a big heart.</em></h1>
			<p>We believe every reader deserves a place where stories feel close, comfort comes naturally, and curiosity is always welcome.</p>
			<div class="hero-actions">
				<a class="btn btn-brown btn-lg" href="books.php">
					Browse our books <i class="fa-solid fa-arrow-right ms-2"></i>
				</a>
				<a class="btn btn-light-outline btn-lg" href="contact.php">Say hello</a>
			</div>
		</div>
	</div>
	<div class="hero-bottom-label">OUR STORY <span>✦</span> YOUR STORIES</div>
</section>

<section class="section-pad">
	<div class="container">
		<div class="row align-items-center g-5">
			<div class="col-lg-6">
				<span class="eyebrow">How it all began</span>
				<h2 class="section-title">A love for stories<br>turned into <em>BookNest.</em></h2>
				<p class="lead-copy">BookNest began with a simple thought: books make life richer, and finding the right one should feel joyful.</p>
				<p class="body-copy">We created this little corner for people who love the smell of paper, the comfort of a familiar story, and the excitement of discovering a new world. Whether you read every day or are just beginning, there is a place for you here.</p>
				<p class="body-copy">Our goal is to make browsing feel personal, peaceful, and full of possibility — one page at a time.</p>
			</div>
			<div class="col-lg-6">
				<div class="image-frame about-story-image">
					<img src="https://i.pinimg.com/736x/3d/7c/4d/3d7c4d1a21f63b6996f29c2fd6196756.jpg" alt="Beautiful bookstore shelves">
					<span class="image-stamp">Every book<br>has a story</span>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section-pad why-section">
	<div class="container">
		<div class="center-heading">
			<span class="eyebrow">The BookNest feeling</span>
			<h2 class="section-title">Why readers feel <em>at home</em></h2>
			<p class="body-copy">Little details that make your reading journey special.</p>
		</div>
		<div class="row g-4 mt-3">
			<div class="col-sm-6 col-lg-3">
				<div class="why-card">
					<span class="why-icon"><i class="fa-solid fa-book-open"></i></span>
					<h3>Lovely finds</h3>
					<p>A thoughtful mix of stories, classics and fresh discoveries.</p>
				</div>
			</div>
			<div class="col-sm-6 col-lg-3">
				<div class="why-card">
					<span class="why-icon"><i class="fa-solid fa-heart"></i></span>
					<h3>Reader first</h3>
					<p>A warm, welcoming space built around your love of reading.</p>
				</div>
			</div>
			<div class="col-sm-6 col-lg-3">
				<div class="why-card">
					<span class="why-icon"><i class="fa-solid fa-mug-hot"></i></span>
					<h3>Cosy mood</h3>
					<p>Soft colours and calm inspiration for your quiet moments.</p>
				</div>
			</div>
			<div class="col-sm-6 col-lg-3">
				<div class="why-card">
					<span class="why-icon"><i class="fa-solid fa-compass"></i></span>
					<h3>New worlds</h3>
					<p>Discover ideas, places and people through every page.</p>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section-pad values-section">
	<div class="container">
		<div class="row align-items-center g-5">
			<div class="col-lg-5">
				<div class="image-frame values-image">
					<img src="https://images.unsplash.com/photo-1526243741027-444d633d7365?auto=format&fit=crop&w=1000&q=85" alt="A peaceful reading space">
				</div>
			</div>
			<div class="col-lg-7">
				<span class="eyebrow">Our little promise</span>
				<h2 class="section-title">A bookish place<br>to <em>feel inspired.</em></h2>
				<p class="lead-copy">We want every visit to remind you that there is always time for a story.</p>
				<p class="body-copy">From the first hello to the last page, BookNest celebrates imagination, kindness, and the magic of making time for yourself.</p>
				<a class="text-link" href="contact.php">Let's connect <i class="fa-solid fa-arrow-right"></i></a>
			</div>
		</div>
	</div>
</section>

<section class="image-cta image-cta-about">
	<div class="image-cta-shade"></div>
	<div class="container image-cta-content">
		<span class="eyebrow eyebrow-light">Your story is waiting</span>
		<h2>Come find your<br><em>happy place.</em></h2>
		<p>There is always another story to fall in love with.</p>
		<a class="btn btn-cream btn-lg" href="books.php">
			Explore the collection <i class="fa-solid fa-arrow-right ms-2"></i>
		</a>
	</div>
</section>

<?php require 'includes/footer.php'; ?>
