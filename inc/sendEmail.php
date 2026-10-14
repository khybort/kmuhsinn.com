<?php

// Replace this with your own email address
$siteOwnersEmail = 'kmuhsinn@gmail.com';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

   // basic honeypot (optional): if present and filled, treat as spam
   $honeypot = isset($_POST['website']) ? trim((string)$_POST['website']) : '';
   if ($honeypot !== '') {
      echo "OK";
      exit;
   }

   $name = isset($_POST['contactName']) ? trim((string)$_POST['contactName']) : '';
   $email = isset($_POST['contactEmail']) ? trim((string)$_POST['contactEmail']) : '';
   $subject = isset($_POST['contactSubject']) ? trim((string)$_POST['contactSubject']) : '';
   $contact_message = isset($_POST['contactMessage']) ? trim((string)$_POST['contactMessage']) : '';

   // prevent header injection
   $name = str_replace(["\r", "\n"], ' ', $name);
   $email = str_replace(["\r", "\n"], ' ', $email);
   $subject = str_replace(["\r", "\n"], ' ', $subject);

   // Check Name
	if (strlen($name) < 2) {
		$error['name'] = "Please enter your name.";
	}
	// Check Email
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$error['email'] = "Please enter a valid email address.";
	}
	// Check Message
	if (strlen($contact_message) < 15) {
		$error['message'] = "Please enter your message. It should have at least 15 characters.";
	}
   // Subject
	if ($subject == '') { $subject = "Contact Form Submission"; }

   // Set Message
   $safe_name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
   $safe_email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
   $safe_subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
   $safe_message = nl2br(htmlspecialchars($contact_message, ENT_QUOTES, 'UTF-8'));

   $message = "";
   $message .= "Email from: " . $safe_name . "<br />";
	$message .= "Email address: " . $safe_email . "<br />";
   $message .= "Subject: " . $safe_subject . "<br />";
   $message .= "Message: <br />";
   $message .= $safe_message;
   $message .= "<br /> ----- <br /> This email was sent from your site's contact form. <br />";

   // Set From: header
   $from =  $safe_name . " <" . $safe_email . ">";

   // Email Headers
	$headers = "From: " . $from . "\r\n";
	$headers .= "Reply-To: ". $email . "\r\n";
 	$headers .= "MIME-Version: 1.0\r\n";
	$headers .= "Content-Type: text/html; charset=UTF-8\r\n";


   if (!$error) {

      ini_set("sendmail_from", $siteOwnersEmail); // for windows server
      $mail = mail($siteOwnersEmail, $subject, $message, $headers);
		if ($mail) { echo "OK"; }
      else { echo "Mail sending failed."; }
		
	} # end if - no validation error

	else {

		$response = (isset($error['name'])) ? $error['name'] . "<br /> \n" : null;
		$response .= (isset($error['email'])) ? $error['email'] . "<br /> \n" : null;
		$response .= (isset($error['message'])) ? $error['message'] . "<br />" : null;
		
		echo $response;

	} # end if - there was a validation error

}

?>