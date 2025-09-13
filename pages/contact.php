<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Composer's autoload for PHPMailer

$feedback = ""; // Feedback message for the user

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST["subject"]));
    $department = htmlspecialchars(trim($_POST["department"]));
    $message = htmlspecialchars(trim($_POST["message"]));

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $feedback = "Invalid email address.";
    } else {
        $mail = new PHPMailer(true);

        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'bineycharlesasan1@gmail.com'; // Your Gmail
            $mail->Password = 'ljcm syfk oynw hxqt'; // Gmail App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            // Email setup
            $mail->setFrom($email, $name);
            $mail->addAddress('bineycharlesasan1@gmail.com'); // Your email

            $mail->isHTML(true);
            $mail->Subject = "New Contact Message from $name";
            $mail->Body = "
                <strong>Subject:</strong> $subject<br>
                <strong>Department:</strong> $department<br><br>
                <strong>Message:</strong><br>$message
            ";

            $mail->send();
            $feedback = "✅ Thank you for contacting us! Your message has been sent.";
        } catch (Exception $e) {
            $feedback = "❌ Mailer Error: {$mail->ErrorInfo}";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Us - XTRA</title>
  <link rel="stylesheet" href="contact.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
  <style>
    .feedback-message {
      background-color: #fff3cd;
      padding: 10px;
      border-left: 4px solid #ffce00;
      margin-bottom: 15px;
      font-weight: bold;
      color: #856404;
    }
    a.label, .contact-details a {
      color: #000;
      text-decoration: none;
    }
    a.label:hover, .contact-details a:hover {
      text-decoration: underline;
    }
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
    }
    .container {
      max-width: 1000px;
      margin: auto;
    }
    .contact-left {
      width: 60%;
      float: left;
    }
    .contact-right {
      width: 35%;
      float: right;
    }
    .input-row {
      display: flex;
      gap: 10px;
      margin-bottom: 10px;
    }
    input, select, textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 10px;
    }
    button {
      padding: 10px 15px;
      background-color: black;
      color: white;
      border: none;
      cursor: pointer;
    }
    iframe {
      width: 100%;
      height: 300px;
    }
    .feature-boxes {
      display: flex;
      justify-content: space-between;
      margin: 20px 0;
    }
    .box {
      flex: 1;
      padding: 20px;
      margin: 0 10px;
      color: #000;
      text-align: center;
      border-radius: 8px;
    }
    .box.black { background-color: #333; color: #fff; }
    .box.yellow { background-color: #ffce00; }
    .box.light-yellow { background-color: #fff3cd; }
  </style>
</head>

<body>

 <?php include 'header.php'; ?>
  <div class="hero">
      <h1>Contact</h1>
  </div>

  <div class="feature-boxes container">
    <div class="box black">
      <span class="icon">📧</span>
      <span class="label">bineycharlesasan1@gmail.com</span>
    </div>
    <div class="box yellow">
      <span class="icon">📞</span>
      <a href="tel:+233201234567" class="label">+233 533662244</a>
    </div>
    <div class="box light-yellow">
      <span class="icon">📍</span>
      <span class="label">Nsakina, Ghana</span>
    </div>
  </div>

  <div class="contact-container container">
    <div class="contact-left">
      <h1>Send your messages via the form below</h1>
      <div class="underline"></div>

      <?php if (!empty($feedback)): ?>
        <div class="feedback-message"><?php echo $feedback; ?></div>
      <?php endif; ?>

      <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <div class="input-row">
          <input type="text" name="name" placeholder="Your Name (*)" required>
          <input type="email" name="email" placeholder="Your Email (*)" required>
        </div>
        <div class="input-row">
          <input type="text" name="subject" placeholder="Subject">
          <select name="department">
            <option>Business Department</option>
            <option>Interior Design</option>
            <option>Architecture</option>
          </select>
        </div>
        <textarea name="message" placeholder="Your Message" rows="6" required></textarea>
        <button type="submit">Send Message</button>
      </form>

      <div class="contact-details">
        <p><strong>Phone:</strong> <a href="tel:+233201234567">+233 20 123 4567</a></p>
        <p><strong>Email:</strong> <a href="mailto:contact@xtrainterior.com">contact@xtrainterior.com</a></p>
        <p><strong>Address:</strong> XTRA Interiors, 123 Accra Street, Ghana</p>
      </div>
    </div>

    <div class="contact-right">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d19800.033045128123!2d-74.006!3d40.7128!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sus!4v1680000000000!5m2!1sen!2sus" 
        allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>

</body>
</html>
