<?php
$conn = new mysqli("localhost", "root", "", "painter_project");
if ($conn->connect_error) die("Connection failed");

$sql = "SELECT name, title, message, rating, created_at FROM testimonials ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="testimonials">
  <h2>User Testimonials</h2>
  <?php while($row = $result->fetch_assoc()): ?>
    <div class="testimonial-card">
      <h4><?php echo $row['name']; ?> - <small><?php echo $row['title']; ?></small></h4>
      <p><?php echo nl2br($row['message']); ?></p>
      <div class="rating">Rating:
        <?php echo str_repeat("⭐", $row['rating']); ?>
      </div>
      <small><?php echo date("F j, Y", strtotime($row['created_at'])); ?></small>
    </div>
  <?php endwhile; ?>
</div>

<style>
.testimonials {
  max-width: 800px;
  margin: 60px auto;
  color: #fff;
}

.testimonials h2 {
  text-align: center;
  color: #ffce00;
  margin-bottom: 30px;
}

.testimonial-card {
  background-color: #111;
  border: 1px solid #ffce00;
  padding: 20px;
  margin-bottom: 20px;
  border-radius: 8px;
}

.testimonial-card h4 {
  margin-bottom: 10px;
  color: #ffce00;
}

.testimonial-card .rating {
  margin-top: 10px;
  color: #ffce00;
}
</style>
