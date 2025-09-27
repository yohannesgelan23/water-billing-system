<style>
        body {
            background-color: #e0f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #004d40;
            display: flex;
            justify-content: center;
            padding: 20px;
        }

        .login-form {
            background-color: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 100%;
        }

        h2 {
            text-align: center;
            color: #00796b;
            margin-bottom: 1.5rem;
        }

        label {
            font-weight: 600;
            display: block;
            margin-bottom: 0.5rem;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid #00796b;
            border-radius: 6px;
            font-size: 1rem;
            margin-bottom: 1.3rem;
        }

        button {
            background-color: #004d40;
            color: white;
            padding: 0.8rem 1.3rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
        }

        button:hover {
            background-color: #00796b;
        }

        .register-link {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.95rem;
        }

        .register-link a {
            color: #004d40;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover {
            text-decoration: underline;
            color: #00796b;
        }
    </style>
<?php
$messageSent = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Here you would handle the form submission, e.g. send email or store in DB
    // This example just sets a flag for demonstration
    $messageSent = true;
}
?>

<h2>Contact Us</h2>

<?php if ($messageSent): ?>
    <p>Thank you for contacting us, <?= $name ?>. We will respond shortly.</p>
<?php else: ?>
<form method="POST" action="">
    <label for="name">Your Name:</label><br>
    <input type="text" id="name" name="name" placeholder="Your name" required><br><br>

    <label for="email">Email Address:</label><br>
    <input type="email" id="email" name="email" placeholder="your.email@example.com" required><br><br>

    <label for="message">Message:</label><br>
    <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea><br><br>

    <button type="submit">Send Message</button>
</form>
<?php endif; ?>
