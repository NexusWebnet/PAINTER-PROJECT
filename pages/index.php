<!-- index.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - Painting & Architecture</title>
  <link rel="stylesheet" href="index.css">
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

  <?php include 'header.php'; ?>

  <section class="hero" data-aos="fade-in">
    <div class="container">
      <h2>Transforming Spaces with Color & Design</h2>
      <p>Professional House Painting & Architectural Services</p>
    </div>
  </section>

  <div class="feature-boxes">
    <div class="box black"><span class="icon">❯</span><span class="label">Interior Design</span></div>
    <div class="box yellow"><span class="icon">❯</span><span class="label">Decoration</span></div>
    <div class="box light-yellow"><span class="icon">❯</span><span class="label">Exterior Design</span></div>
    <div class="box pale-yellow"><span class="icon">❯</span><span class="label">Architecture</span></div>
  </div>

  <section class="about" id="about">
    <div class="container" data-aos="fade-up">
      <h3>About Us</h3>
      <p>At PaintArch, we bring your vision to life with precision craftsmanship,
         bold creativity, and architectural excellence. Our team of experts combines 
         the art of painting with the science of design to create spaces that are not
          only beautiful but also functional and enduring.
           Whether it's a cozy home interior, a striking exterior finish, or a complete
            architectural overhaul, we approach every project with passion, professionalism, 
            and a commitment to quality. Let us transform your ideas into inspiring 
            environments
             that reflect your unique style and needs.</p>
    </div>
    <a href="about.php" class="section-btn">Learn More</a>
  </section>

  <section class="services" id="services">
    <div class="container" data-aos="fade-up">
      <h3>Our Services</h3>
      <div class="service-grid">
  <div class="service-item" data-aos="fade-up">
    <img src="images/interior.jpeg" alt="Interior Painting" />
    <h4>Interior Painting</h4>
    <p>Elegant and professional interior painting tailored to your space.</p>
  </div>
  <div class="service-item" data-aos="fade-up">
    <img src="images/exterior.jpeg" alt="Exterior Painting" />
    <h4>Exterior Painting</h4>
    <p>Durable and aesthetic exterior solutions for any building.</p>
  </div>
  <div class="service-item" data-aos="fade-up">
    <img src="images/architecture.jpeg" alt="Architectural Design" />
    <h4>Architectural Design</h4>
    <p>Custom plans and blueprints by licensed professionals.</p>
  </div>
</div>
<a href="services.php" class="section-btn">Explore Services</a>
    </div>


  </section>

  <section class="portfolio" id="portfolio">
    <div class="container" data-aos="fade-up">
      <h3>Our Work</h3>
      <div class="work-grid">
  <div class="work-card" data-aos="zoom-in">
    <img src="images/work1.jpeg" alt="Work 1">
    <div class="work-info">
      <h4>Modern Home Design</h4>
      <p>Interior and exterior painting with a contemporary finish.</p>
    </div>
  </div>
  <div class="work-card" data-aos="zoom-in">
    <img src="images/work2.jpeg" alt="Work 2">
    <div class="work-info">
      <h4>Office Renovation</h4>
      <p>Professional commercial repainting and styling.</p>
    </div>
  </div>
  <div class="work-card" data-aos="zoom-in">
    <img src="images/work3.jpeg" alt="Work 3">
    <div class="work-info">
      <h4>Exterior Wall Art</h4>
      <p>Creative murals and design on building exteriors.</p>
    </div>
  </div>
</div>
<a href="projects.php" class="section-btn">See Project</a>

    </div>
  </section>

  <section class="testimonials" id="testimonials">
  <div class="container" data-aos="fade-up">
    <h3>Testimonials</h3>
    <div class="testimonial-carousel">
      <button class="carousel-arrow left" onclick="moveSlide(-1)">&#10094;</button>
      <div class="carousel-track" id="carouselTrack">
        <div class="testimonial">
          <img src="images/work3.jpeg" alt="Client 1" class="testimonial-img">
          <p>"PaintArch completely transformed my home! Their attention to detail and design insight were beyond what I imagined."</p>
          <div class="stars">★★★★★</div>
          <h5>- Nana Ama, Homeowner</h5>
        </div>
        <div class="testimonial">
          <img src="images/work3.jpeg" alt="Client 2" class="testimonial-img">
          <p>"As a business owner, I needed a space that reflected professionalism and creativity. PaintArch delivered flawlessly."</p>
          <div class="stars">★★★★★</div>
          <h5>- Kwame Mensah, Office Manager</h5>
        </div>
        <div class="testimonial">
          <img src="images/work3.jpeg" alt="Client 3" class="testimonial-img">
          <p>"The team was efficient, courteous, and highly skilled. Our exterior design looks stunning. Highly recommended!"</p>
          <div class="stars">★★★★★</div>
          <h5>- Abena Kusi, Architect</h5>
        </div>
      </div>
      <button class="carousel-arrow right" onclick="moveSlide(1)">&#10095;</button>
    </div>
    <div class="carousel-dots">
      <span class="carousel-dot active" onclick="goToSlide(0)"></span>
      <span class="carousel-dot" onclick="goToSlide(1)"></span>
      <span class="carousel-dot" onclick="goToSlide(2)"></span>
    </div>

    
    <a href="testimonials.html" class="section-btn">Add Your Testimonial</a>
  </div>
</section>

<script>
let currentSlide = 0;
const track = document.getElementById('carouselTrack');
const dots = document.querySelectorAll('.carousel-dot');
const slides = document.querySelectorAll('.testimonial');
const totalSlides = slides.length;

function updateDots(index) {
  dots.forEach(dot => dot.classList.remove('active'));
  if (dots[index]) dots[index].classList.add('active');
}

function moveSlide(direction) {
  currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
  track.style.transform = `translateX(-${currentSlide * 100}%)`;
  updateDots(currentSlide);
}

function goToSlide(index) {
  currentSlide = index;
  track.style.transform = `translateX(-${currentSlide * 100}%)`;
  updateDots(index);
}

// Auto slide with slower speed
setInterval(() => {
  moveSlide(1);
}, 7000); // 7 seconds
</script>


  <section class="contact" id="contact">
    <div class="container" data-aos="fade-up">
      <h3>Contact Us</h3>
      <form id="contactForm">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
        <button type="submit">Send Message</button>
        <div id="formResponse"></div>
      </form>
    </div>
  </section>

  <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "bineycharlesasan1@gmail.com";  // Replace with your email
    $subject = "New Contact Form Message";

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    $headers = "From: $name <$email>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    $body = "You have received a new message from your website contact form:\n\n";
    $body .= "Name: $name\nEmail: $email\n\nMessage:\n$message\n";

    if (mail($to, $subject, $body, $headers)) {
        echo "Message sent successfully.";
    } else {
        echo "Failed to send message.";
    }
}
?>


  <?php include 'footer.php'; ?>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();
    document.getElementById('contactForm').addEventListener('submit', async function (e) {
      e.preventDefault();
      const form = e.target;
      const formData = new FormData(form);
      const responseBox = document.getElementById('formResponse');
      try {
        const res = await fetch('/api/contact', {
          method: 'POST',
          body: formData
        });
        const data = await res.text();
        responseBox.innerText = data;
        form.reset();
      } catch (err) {
        responseBox.innerText = 'Failed to send message.';
        responseBox.style.color = 'red';
      }
    });
  </script>
</body>
</html>
