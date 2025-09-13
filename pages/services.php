<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Painting Services</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  line-height: 1.6;
  color: #2c2c2c;
  background: #ffffff;
    }

    .hero {
      text-align: center;
      margin-bottom: 50px;
    }

    .hero h1 {
      font-size: 48px;
      color: #fff;
    }

    .nav-buttons {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
      margin-bottom: 50px;
    }

    .nav-buttons button {
      padding: 12px 25px;
      background: #e6b800;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      color: black;
      transition: background 0.3s ease;
    }

    .nav-buttons button:hover {
      background: #ffd700;
    }

    .services-container {
      display: flex;
      gap: 30px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .service-card {
      perspective: 1000px;
      width: 240px;
      height: 300px;
      cursor: pointer;
    }

    .card-inner {
      position: relative;
      width: 100%;
      height: 100%;
      transition: transform 0.8s;
      transform-style: preserve-3d;
      border: 2px solid #e6b800;
      border-radius: 15px;
    }

    .service-card:hover .card-inner {
      transform: rotateY(180deg);
    }

    .card-front, .card-back {
      position: absolute;
      width: 100%;
      height: 100%;
      backface-visibility: hidden;
      border-radius: 15px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .card-front {
      background-color: #1a1a1a;
    }

    .card-front img {
      width: 60px;
      height: 60px;
      margin-bottom: 15px;
    }

    .card-front h3 {
      font-size: 20px;
      color: white;
    }

    .card-back {
      background-color: #1a1a1a;
      transform: rotateY(180deg);
      color: #ccc;
      text-align: center;
      font-size: 15px;
      line-height: 1.5;
    }

    .service-section {
      display: none;
      gap: 30px;
      align-items: center;
      margin: 60px auto;
      max-width: 1000px;
      border: 2px solid #e6b800;
      border-radius: 15px;
      padding: 20px;
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .service-section.show {
      display: flex;
      opacity: 1;
      transform: translateY(0);
    }

    .service-section img {
      width: 300px;
      border-radius: 15px;
      border: 4px solid #e6b800;
    }

    .service-text {
      font-size: 18px;
      flex: 1;
    }

    @media (max-width: 768px) {
      .service-section {
        flex-direction: column;
        text-align: center;
      }

      .service-section img {
        width: 100%;
        height: auto;
      }
    }
  </style>
</head>
<body>

  <?php include 'header.php'; ?>

  <div class="hero">
    <h1>Painting Services</h1>
  </div>

  <div class="nav-buttons">
    <button onclick="toggleSection('kitchen')">Kitchen Painting</button>
    <button onclick="toggleSection('exterior')">Exterior Painting</button>
    <button onclick="toggleSection('wallart')">Wall Art</button>
    <button onclick="toggleSection('commercial')">Commercial</button>
  </div>

  <div class="services-container" style="padding-bottom: 50px;">
    <div class="service-card" onclick="toggleSection('kitchen')">
      <div class="card-inner">
        <div class="card-front">
          <img src="https://cdn-icons-png.flaticon.com/512/809/809957.png" alt="Interior painting icon">
          <h3>Interior</h3>
        </div>
        <div class="card-back">
          We specialize in interior painting for kitchens, halls, and bedrooms with a flawless finish.
        </div>
      </div>
    </div>

    <div class="service-card" onclick="toggleSection('exterior')">
      <div class="card-inner">
        <div class="card-front">
          <img src="https://cdn-icons-png.flaticon.com/512/4320/4320335.png" alt="Exterior painting icon">
          <h3>Exterior</h3>
        </div>
        <div class="card-back">
          Enhance curb appeal with bold, weather-resistant exterior paints for all building types.
        </div>
      </div>
    </div>

    <div class="service-card" onclick="toggleSection('wallart')">
      <div class="card-inner">
        <div class="card-front">
          <img src="https://cdn-icons-png.flaticon.com/512/3456/3456422.png" alt="Wall art painting icon">
          <h3>Wall Art</h3>
        </div>
        <div class="card-back">
          Transform plain walls into art with custom murals and stylish graphic painting.
        </div>
      </div>
    </div>

    <div class="service-card" onclick="toggleSection('commercial')">
      <div class="card-inner">
        <div class="card-front">
          <img src="https://cdn-icons-png.flaticon.com/512/1405/1405416.png" alt="Commercial painting icon">
          <h3>Commercial</h3>
        </div>
        <div class="card-back">
          Large-scale professional painting for offices, schools, and business premises.
        </div>
      </div>
    </div>
  </div>

  <!-- Toggleable Service Descriptions -->
  <div id="kitchen" class="service-section">
    <img src="https://cdn-icons-png.flaticon.com/512/809/809957.png" alt="Kitchen painting illustration">
    <div class="service-text">
      <h2>Kitchen Painting</h2>
      <p>Give your kitchen a fresh, vibrant look with clean, stain-resistant finishes. Make cooking feel better with cheerful tones and tidy walls.</p>
    </div>
  </div>

  <div id="exterior" class="service-section">
    <img src="https://cdn-icons-png.flaticon.com/512/4320/4320335.png" alt="Exterior painting illustration">
    <div class="service-text">
      <h2>Exterior Painting</h2>
      <p>We offer durable, attractive paints for exterior walls that can withstand harsh weather, ensuring your building looks great year-round.</p>
    </div>
  </div>

  <div id="wallart" class="service-section">
    <img src="https://cdn-icons-png.flaticon.com/512/3456/3456422.png" alt="Wall art illustration">
    <div class="service-text">
      <h2>Wall Art</h2>
      <p>Get custom wall art or mural painting for homes, cafés, schools, or offices. Add creativity and emotion to your space!</p>
    </div>
  </div>

  <div id="commercial" class="service-section">
    <img src="https://cdn-icons-png.flaticon.com/512/1405/1405416.png" alt="Commercial painting illustration">
    <div class="service-text">
      <h2>Commercial Painting</h2>
      <p>We provide professional painting for large projects—on time, within budget, and with top-quality finishing your business deserves.</p>
    </div>
  </div>

  <?php include 'footer.php'; ?>

  <script>
    function toggleSection(id) {
      const sections = document.querySelectorAll('.service-section');
      sections.forEach(sec => {
        if (sec.id === id) {
          sec.classList.toggle('show');
        } else {
          sec.classList.remove('show');
        }
      });
      document.getElementById(id).scrollIntoView({ behavior: 'smooth' });
    }
  </script>

</body>
</html>
