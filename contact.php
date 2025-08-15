<?php
// Enable error reporting for development (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Configuration
$to_email = "your-email@example.com"; // Replace with your email
$subject_prefix = "Portfolio Contact - ";

// Function to sanitize input data
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Initialize response array
$response = ['success' => false, 'message' => ''];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get and sanitize form data
    $name = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($subject)) {
        $errors[] = "Subject is required";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    }
    
    // Check for spam honeypot
    if (!empty($_POST['website'])) {
        $errors[] = "Spam detected";
    }
    
    // If no errors, send email
    if (empty($errors)) {
        
        // Email headers
        $headers = [
            'From' => $email,
            'Reply-To' => $email,
            'X-Mailer' => 'PHP/' . phpversion(),
            'Content-Type' => 'text/html; charset=UTF-8'
        ];
        
        // Email subject and body
        $email_subject = $subject_prefix . $subject;
        $email_body = "
        <html>
        <head>
            <title>New Contact Form Submission</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; margin: 20px; }
                .header { background-color: #3B82F6; color: white; padding: 20px; border-radius: 5px; }
                .content { margin: 20px 0; }
                .field { margin: 10px 0; }
                .label { font-weight: bold; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>New Contact Form Submission</h1>
            </div>
            <div class='content'>
                <div class='field'>
                    <span class='label'>Name:</span> $name
                </div>
                <div class='field'>
                    <span class='label'>Email:</span> $email
                </div>
                <div class='field'>
                    <span class='label'>Subject:</span> $subject
                </div>
                <div class='field'>
                    <span class='label'>Message:</span>
                    <p>$message</p>
                </div>
                <div class='field'>
                    <span class='label'>Submitted:</span> " . date('Y-m-d H:i:s') . "
                </div>
            </div>
        </body>
        </html>
        ";
        
        // Convert headers array to string
        $headers_string = '';
        foreach ($headers as $key => $value) {
            $headers_string .= $key . ': ' . $value . "\r\n";
        }
        
        // Send email
        if (mail($to_email, $email_subject, $email_body, $headers_string)) {
            $response = ['success' => true, 'message' => 'Thank you! Your message has been sent successfully.'];
        } else {
            $response = ['success' => false, 'message' => 'Sorry, there was an error sending your message. Please try again later.'];
        }
        
    } else {
        $response = ['success' => false, 'message' => implode('<br>', $errors)];
    }
    
    // Return JSON response for AJAX requests
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }
    
    // For regular form submission, redirect back with message
    $_SESSION['contact_response'] = $response;
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form Handler</title>
</head>
<body>
    <h1>Contact Form Handler</h1>
    <p>This PHP script handles contact form submissions from your portfolio website.</p>
    
    <h2>Configuration Required:</h2>
    <ol>
        <li>Update the <code>$to_email</code> variable with your actual email address</li>
        <li>Ensure your server supports PHP mail() function</li>
        <li>For better email delivery, consider using PHPMailer or SMTP</li>
    </ol>
    
    <h2>Usage Instructions:</h2>
    <p>To use this contact handler, update your HTML form action to point to this file:</p>
    <pre><code>&lt;form action="contact.php" method="POST"&gt;</code></pre>
    
    <h2>Alternative Setup (Recommended):</h2>
    <p>For production use, consider these alternatives:</p>
    <ul>
        <li><strong>PHPMailer</strong> - More reliable email delivery</li>
        <li><strong>SMTP Configuration</strong> - Use Gmail, SendGrid, etc.</li>
        <li><strong>Form Services</strong> - Netlify Forms, Formspree, EmailJS</li>
    </ul>
    
    <h2>Security Features:</h2>
    <ul>
        <li>Input sanitization and validation</li>
        <li>Spam honeypot protection</li>
        <li>Email validation</li>
        <li>XSS protection</li>
    </ul>
</body>
</html>