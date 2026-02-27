<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendEmailToResidents($subject, $message, $conn, $barangay = null, $purok = null) {
    $successCount = 0;
    $failCount = 0;
    $errors = [];

    // BUILD QUERY - filter by barangay/purok if specified
    $query = "SELECT email, name FROM residents WHERE 1=1";
    if ($barangay) {
        $query .= " AND barangay = '" . $conn->real_escape_string($barangay) . "'";
    }
    if ($purok) {
        $query .= " AND purok = '" . $conn->real_escape_string($purok) . "'";
    }

    $res = $conn->query($query);
    
    if ($res->num_rows == 0) {
        return ['success' => false, 'message' => 'No residents found'];
    }

    while ($row = $res->fetch_assoc()) {
        $mail = new PHPMailer(true);

        try {
            // BREVO SMTP SETTINGS
            $mail->isSMTP();
            $mail->Host       = 'smtp-relay.brevo.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'a23257001@smtp-brevo.com';
            $mail->Password   = 'xsmtpsib-df1868cc22f27d44425084c8d2d52a591af6e5cdb0fcae93b46d1829c5c8c6ba-kflVZd4RmzRVZaFh';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('cyrenfaye94@gmail.com', 'ECOPING System');
            $mail->addAddress($row['email'], $row['name']);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $message;
            $mail->AltBody = strip_tags($message);

            $mail->send();
            $successCount++;

        } catch (Exception $e) {
            $failCount++;
            $errors[] = "Failed to send to {$row['email']}: " . $mail->ErrorInfo;
        }

        $mail->clearAddresses();
        $mail->clearAttachments();
    }

    if ($successCount > 0) {
        return [
            'success' => true, 
            'message' => "Sent to $successCount resident(s). Failed: $failCount",
            'details' => $errors
        ];
    } else {
        return [
            'success' => false, 
            'message' => "Failed to send all emails",
            'details' => $errors
        ];
    }
}
?>