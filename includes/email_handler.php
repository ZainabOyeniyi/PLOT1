<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/../PHPMailer/src/Exception.php';
require_once __DIR__ . '/../PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/src/SMTP.php';


//  environment variables for email configuration
$env_file = __DIR__ . '/../.env';
$env_vars = file_exists($env_file) ? parse_ini_file($env_file) : [];

$smtp_host = $env_vars['SMTP_HOST'] ?? null;
$smtp_user = $env_vars['SMTP_USER'] ?? null;
$smtp_pass = $env_vars['SMTP_PASS'] ?? null;
$smtp_port = $env_vars['SMTP_PORT'] ?? 587;
$smtp_secure = $env_vars['SMTP_SECURE'] ?? 'tls';
$email_from_name = $env_vars['EMAIL_FROM_NAME'] ?? 'Booking Service';

/**
 * Sends a booking confirmation email.
 *
 * @param array $booking_data The confirmed booking data from the database.
 * @return bool True on success, false on failure.
 */
function sendConfirmationEmail(array $booking_data): bool
{
    global $smtp_host, $smtp_user, $smtp_pass, $smtp_port, $smtp_secure, $email_from_name;

    if (!$smtp_host || !$smtp_user || !$smtp_pass) {
        error_log("Email sending failed: SMTP configuration missing.");
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = $smtp_host;
        $mail->SMTPAuth = true;
        $mail->Username = $smtp_user;
        $mail->Password = $smtp_pass;
        $mail->SMTPSecure = $smtp_secure;
        $mail->Port = $smtp_port;
        $mail->isHTML(true);

        // Recipients
        $mail->setFrom($smtp_user, $email_from_name);
        $mail->addAddress($booking_data['email'], $booking_data['full_name'] ?? 'Customer');

        // Email Content (Same as before)
        $mail->Subject = '✅ Your Plot 1 Suites Booking is Confirmed! (Ref: #' . $booking_data['id'] . ')';

        $body = "
            <html>
            <body style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;'>
                <div style='max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);'>
                    <h2 style='color: #d4af37; text-align: center; border-bottom: 2px solid #eee; padding-bottom: 10px;'>Booking Confirmation</h2>
                    
                    <p>Dear " . htmlspecialchars($booking_data['full_name'] ?? 'Customer') . ",</p>
                    <p>Your payment was successful, and your booking at Plot 1 Suites is now **CONFIRMED**! We look forward to your stay.</p>
                    
                    <div style='background: #f9f9f9; padding: 15px; border: 1px solid #eee; border-radius: 6px;'>
                        <h3 style='color: #333; margin-top: 0;'>Reservation Details</h3>
                        <p><strong>Booking ID:</strong> #" . htmlspecialchars($booking_data['id']) . "</p>
                        <p><strong>Room Type:</strong> " . htmlspecialchars($booking_data['room_type']) . " (Room " . htmlspecialchars($booking_data['room_number']) . ")</p>
                        <p><strong>Check-in:</strong> " . date('M d, Y, g:i A', strtotime($booking_data['checkin'])) . "</p>
                        <p><strong>Check-out:</strong> " . date('M d, Y, g:i A', strtotime($booking_data['checkout'])) . "</p>
                        <p><strong>Total Amount Paid:</strong> ₦" . number_format($booking_data['total_amount'], 2) . "</p>
                        <p><strong>Payment Reference:</strong> " . htmlspecialchars($booking_data['reference']) . "</p>
                    </div>

                    <p style='margin-top: 20px; text-align: center; color: #777;'>
                        If you have any questions, please reply to this email or call us.
                    </p>
                </div>
            </body>
            </html>
        ";

        $mail->Body = $body;
        $mail->AltBody = "Your booking is confirmed. Booking ID: #" . $booking_data['id'] . ". Check-in: " . $booking_data['checkin'] . ". Total Paid: NGN " . number_format($booking_data['total_amount'], 2) . ".";

        $mail->send();
        error_log("Confirmation email successfully sent to " . $booking_data['email']);
        return true;

    } catch (Exception $e) {
        error_log("Confirmation email failed to send to " . $booking_data['email'] . ". Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}