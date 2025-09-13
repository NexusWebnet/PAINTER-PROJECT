<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Painting Studio</title>
  <link rel="stylesheet" href="projects.css" />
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


    <section>
      <div class="div">
        <h2>Explore Our Work</h2>
      </div>
     <div class="cards-container">
    
 
    <?php
    $projects = [
      ["images/painter-background.jpg", "Creative Murals", "Custom mural art for homes, schools, and offices that inspire."],
      ["images/ineriol-image.jpeg", "Interior Painting", "Refresh your rooms with beautiful, lasting colors and designs."],
      ["images/exteriol painting.webp", "Exterior Coating", "Weather-resistant painting to protect and beautify your building."],
      ["images/commercial-painting.jpeg", "Commercial Projects", "Large-scale branding murals and artistic decoration for businesses."],
      ["images/project-image1.jpeg", "Furniture Painting", "Give your old furniture a modern, colorful, and artistic upgrade."],
      ["images/kids-room.jpeg", "Kids’ Room Themes", "Bring cartoon worlds to life with fun, colorful wall designs."],
      ["images/painter-background.jpg", "Graffiti & Street Art", "Urban-inspired wall pieces for studios, shops, and community spaces."],
      ["https://via.placeholder.com/300x200", "Touch-Up & Restoration", "We restore damaged or faded artwork and maintain its original beauty."]
    ];

    $delay = 0;
    foreach ($projects as $project) {
      echo "
      <div class='card animate' style='animation-delay: {$delay}s;'>
        <img src='{$project[0]}' alt='{$project[1]}'>
        <h3>{$project[1]}</h3>
        <p>{$project[2]}</p>
      </div>";
      $delay += 0.5;
    }
    ?>
  </div>
  </section>

  <?php include 'footer.php'; ?>

  <script src="projects.js"></script>
</body>
</html>
