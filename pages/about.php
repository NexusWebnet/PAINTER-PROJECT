<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About & Our Team</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #111; /* slightly lighter than black */
      color: #fff;
    }

    .about-section {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 50px;
      max-width: 1200px;
      margin: auto;
      flex-wrap: wrap;
      margin-bottom: 100px;
      padding: 40px 20px;
    }

    .about-text {
      flex: 1;
      max-width: 600px;
    }

    .about-text h1 {
      font-size: 48px;
      margin-bottom: 20px;
      color: #FFD700; /* Yellow */
    }

    .about-text p {
      font-size: 18px;
      line-height: 1.7;
      color: #ccc;
    }

    .about-image {
      flex: 1;
      text-align: center;
    }

    .about-image img {
      max-width: 100%;
      border-radius: 20px;
      box-shadow: 0 0 20px rgba(255, 215, 0, 0.2); /* Yellow glow */
    }

    .team-section {
      max-width: 1200px;
      margin: auto;
      text-align: center;
      padding: 40px 20px;
      background-color: #1a1a1a;
    }

    .team-section h2 {
      font-size: 40px;
      margin-bottom: 40px;
      color: #FFD700;
    }

    .team-slider {
      display: flex;
      overflow: hidden;
      position: relative;
      justify-content: center;
      align-items: center;
    }

    .team-cards {
      display: flex;
      transition: transform 0.6s ease-in-out;
      gap: 30px;
    }

    .team-card {
      background-color: #1a1a1a;
      border: 1px solid #FFD70030;
      border-radius: 16px;
      padding: 20px;
      width: 250px;
      min-width: 250px;
      box-shadow: 0 0 15px rgba(255, 215, 0, 0.05);
      text-align: center;
    }

    .team-card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      border-radius: 12px;
      margin-bottom: 15px;
    }

    .team-card h3 {
      margin-bottom: 10px;
      color: #fff;
    }

    .team-card p {
      color: #FFD700;
      font-size: 14px;
    }

    .arrow {
      font-size: 30px;
      color: #FFD700;
      background: #222;
      border: none;
      padding: 10px 15px;
      cursor: pointer;
      margin: 0 10px;
      border-radius: 8px;
      transition: background 0.3s, color 0.3s;
    }

    .arrow:hover {
      background: #FFD700;
      color: #111;
    }

    .arrow-container {
      margin-top: 20px;
    }

   .hero {
  background-image:url('images/painter-background.jpg');
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  color:rgb(182, 18, 18);
  padding: 50px 0;
  text-align: center;
  position: relative;
}
.hero::after {
  content: '';
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.5);
}
.hero .container {
  position: relative;
  z-index: 2;
}
.hero h2 {
  font-size: 3rem;
  margin-bottom: 10px;
}
.hero p {
  font-size: 1.2rem;
  color: #eaeaea;
}


    @media (max-width: 768px) {
      .about-section {
        flex-direction: column;
        text-align: center;
      }

      .about-text h1 {
        font-size: 36px;
      }

      .about-text p {
        font-size: 16px;
      }

      .team-cards {
        gap: 15px;
      }

      .team-card {
        width: 200px;
      }
    }
  </style>
</head>
<body>

<?php include 'header.php'; ?>

 <section class="hero">
    <div class="container">
      <h2>Bring Your Walls to Life</h2>
      <p>We transform spaces through artful painting.</p>
     
    </div>
    <div class="hero-image">
      <img src="images/project-image1.jpeg" alt="Wall Painting">
    </div>
  </section>
<!-- ABOUT SECTION -->
<section class="about-section">
  <div class="about-text">
    <h1>About Us</h1>
    <p>
      We are a dynamic team focused on delivering top-quality services with innovation and care.
      Our goal is to simplify local delivery and logistics through cutting-edge technology like
      drones and data-driven operations. Our vision is to make delivery faster, safer, and more accessible for everyone in the community.
    </p>
  </div>
  <div class="about-image">
    <img src="images/ineriol-image.jpeg" alt="About image" />
  </div>
</section>

<!-- OUR TEAM SECTION -->
<section class="team-section">
  <h2>Our Team</h2>
  <div class="team-slider">
    <div class="team-cards" id="teamCards">
      <?php
      $teamMembers = [
        ["name" => "John Doe", "role" => "Drone Pilot & Logistics Manager"],
        ["name" => "Jane Smith", "role" => "Customer Relations Specialist"],
        ["name" => "Samuel Owusu", "role" => "Full-Stack Developer"],
        ["name" => "Nana Ama", "role" => "Vendor Coordinator"]
      ];

      foreach ($teamMembers as $member) {
        echo '
        <div class="team-card">
          <img src="images/ineriol-image.jpeg" alt="' . $member["name"] . '" />
          <h3>' . $member["name"] . '</h3>
          <p>' . $member["role"] . '</p>
        </div>';
      }
      ?>
    </div>
  </div>

  <div class="arrow-container">
    <button class="arrow" onclick="prevCard()">&#8592;</button>
    <button class="arrow" onclick="nextCard()">&#8594;</button>
  </div>
</section>

<script>
  const cardRow = document.getElementById("teamCards");
  const totalCards = document.querySelectorAll(".team-card").length;
  const cardsPerView = 3;
  let index = 0;

  function updateSlider() {
    const shift = index * -280;
    cardRow.style.transform = `translateX(${shift}px)`;
  }

  function nextCard() {
    if (index < totalCards - cardsPerView) {
      index++;
    } else {
      index = 0;
    }
    updateSlider();
  }

  function prevCard() {
    if (index > 0) {
      index--;
    } else {
      index = totalCards - cardsPerView;
    }
    updateSlider();
  }

  setInterval(nextCard, 3000);
</script>

<?php include 'footer.php'; ?>
</body>
</html>
