<?php
class PHP_Email_Form {
  public $to = '';
  public $from_name = '';
  public $from_email = '';
  public $subject = '';
  public $smtp = [];
  public $ajax = false;

  private $messages = [];
  private $headers = [];

  public function add_message($value, $label, $priority = 0) {
    $this->messages[] = [
      'label' => $label,
      'value' => $value,
      'priority' => $priority
    ];
  }

  public function send() {
    // Construct the email body
    usort($this->messages, fn($a, $b) => $a['priority'] - $b['priority']);
    $email_body = "";
    foreach ($this->messages as $message) {
      $email_body .= "{$message['label']}: {$message['value']}\n";
    }

    // Prepare headers
    $this->headers[] = "From: {$this->from_name} <{$this->from_email}>";
    $this->headers[] = "Reply-To: {$this->from_email}";
    $headers_string = implode("\r\n", $this->headers);

    // Check if SMTP is configured
    if (!empty($this->smtp)) {
      return $this->send_via_smtp($email_body);
    } else {
      // Use PHP mail() function
      if (mail($this->to, $this->subject, $email_body, $headers_string)) {
        return 'Mail sent successfully!';
      } else {
        return 'Failed to send mail.';
      }
    }
  }

  private function send_via_smtp($email_body) {
    // Example implementation using PHPMailer
    require 'PHPMailer/PHPMailerAutoload.php';
    $mail = new PHPMailer;
    $mail->isSMTP();
    $mail->Host = $this->smtp['host'];
    $mail->SMTPAuth = true;
    $mail->Username = $this->smtp['username'];
    $mail->Password = $this->smtp['password'];
    $mail->SMTPSecure = 'tls';
    $mail->Port = $this->smtp['port'];

    $mail->setFrom($this->from_email, $this->from_name);
    $mail->addAddress($this->to);
    $mail->Subject = $this->subject;
    $mail->Body = $email_body;

    if (!$mail->send()) {
      return 'Mailer Error: ' . $mail->ErrorInfo;
    } else {
      return 'Mail sent successfully via SMTP!';
    }
  }
}
?>
