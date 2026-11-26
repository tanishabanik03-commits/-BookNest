<?php
require_once 'db.php';
$page_title = 'Contact BookNest | Say hello';
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $subject = trim($_POST['subject'] ?? '');
  $message = trim($_POST['message'] ?? '');
  if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '')
    $error = 'Please complete all fields and enter a valid email address.';
  else {
    $stmt = $pdo->prepare('INSERT INTO contact_messages (name,email,subject,message) VALUES (?,?,?,?)');
    $stmt->execute([$name, $email, $subject, $message]);
    $success = 'Thank you for reaching out! Your message has been sent.';
  }
}
require 'includes/header.php';
$map_query = urlencode(BOOKNEST_ADDRESS);
?>
<section class="hero hero-contact">
  <div class="hero-overlay"></div>
  <div class="container hero-content">
    <div class="hero-copy"><span class="eyebrow"><i class="fa-regular fa-paper-plane"></i> We would love to hear from
        you</span>
      <h1>Let's talk<br><em>bookish things.</em></h1>
      <p>Questions, suggestions, or searching for a special read? Send us a little note — we’re all ears.</p>
      <div class="hero-actions"><a class="btn btn-brown btn-lg" href="#contact-form">Write to us <i
            class="fa-solid fa-arrow-down ms-2"></i></a><a class="btn btn-light-outline btn-lg" href="books.php">Browse
          books</a></div>
    </div>
  </div>
  <div class="hero-bottom-label">SAY HELLO <span>✦</span> WE'RE HERE TO HELP</div>
</section>
<section class="section-pad contact-details-section">
  <div class="container">
    <div class="center-heading"><span class="eyebrow">Get in touch</span>
      <h2 class="section-title">A friendly hello is <em>always welcome.</em></h2>
      <p class="body-copy">Reach out in whichever way feels easiest for you.</p>
    </div>
    <div class="row g-4 mt-3">
      <div class="col-md-4">
        <div class="contact-detail-card"><span class="contact-detail-icon"><i class="fa-solid fa-phone"></i></span>
          <h3>Give us a call</h3><a
            href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', BOOKNEST_PHONE)) ?>"><?= htmlspecialchars(BOOKNEST_PHONE) ?></a>
          <p>We’re happy to help.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-detail-card"><span class="contact-detail-icon"><i class="fa-regular fa-envelope"></i></span>
          <h3>Send an email</h3><a
            href="mailto:<?= htmlspecialchars(BOOKNEST_EMAIL) ?>"><?= htmlspecialchars(BOOKNEST_EMAIL) ?></a>
          <p>Drop us your thoughts anytime.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-detail-card"><span class="contact-detail-icon"><i
              class="fa-solid fa-location-dot"></i></span>
          <h3>Visit our nook</h3>
          <p class="address-text"><?= htmlspecialchars(BOOKNEST_ADDRESS) ?></p>
          <p>We’d love to welcome you.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="section-pad contact-form-section" id="contact-form">
  <div class="container">
    <div class="row g-5 align-items-start">
      <div class="col-lg-5"><span class="eyebrow">Leave us a message</span>
        <h2 class="section-title">Your words<br>matter <em>to us.</em></h2>
        <p class="lead-copy">Use the form and we’ll get back to you as soon as we can.</p>
        <div class="contact-side-note"><i class="fa-solid fa-quote-left"></i>
          <p>“A reader lives a thousand lives before he dies.”</p><span>— A little BookNest inspiration</span>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="contact-form-card">
          <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?><?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
          <form method="POST" action="contact.php#contact-form">
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="name">Your name</label><input class="form-control"
                  id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"></div>
              <div class="col-md-6"><label class="form-label" for="email">Email address</label><input
                  class="form-control" type="email" id="email" name="email" required
                  value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></div>
              <div class="col-12"><label class="form-label" for="subject">Subject</label><input class="form-control"
                  id="subject" name="subject" required value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>"></div>
              <div class="col-12"><label class="form-label" for="message">Your message</label><textarea
                  class="form-control" id="message" name="message" rows="5"
                  required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></div>
              <div class="col-12"><button class="btn btn-brown btn-lg" type="submit">Send message <i
                    class="fa-regular fa-paper-plane ms-2"></i></button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="map-section">
  <div class="container">
    <div class="section-heading">
      <div><span class="eyebrow">Find us</span>
        <h2 class="section-title">Come by and say <em>hello.</em></h2>
        <p class="body-copy"><?= htmlspecialchars(BOOKNEST_ADDRESS) ?></p>
      </div><a class="text-link" target="_blank" rel="noopener"
        href="https://www.google.com/maps/search/?api=1&query=<?= $map_query ?>">Open in Google Maps <i
          class="fa-solid fa-arrow-up-right-from-square"></i></a>
    </div>
    <div class="map-frame"><iframe title="BookNest location map"
        src="https://www.google.com/maps?q=<?= $map_query ?>&output=embed" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
    <p class="map-help">To show your own location, edit <code>BOOKNEST_ADDRESS</code> in <code>db.php</code>.</p>
  </div>
</section>
<?php require 'includes/footer.php'; ?>