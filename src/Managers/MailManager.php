<?php
namespace Managers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

class MailManager {
    // Enverra un e-mail
    public function sendEmail(string $to, string $toName, string $subject, string $body): bool {
        // Lit la configuration du serveur mail
        $config = parse_ini_file(
            __DIR__ . '/../../config/mail.ini'
        );

        if ($config === false) {
            error_log('Impossible de lire le fichier mail.ini.');
            return false;
        }

        // Crée une nouvelle instance de PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Configuration SMTP
            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->Port = (int) $config['port'];
            $mail->SMTPAuth = filter_var(
                $config['authentication'],
                FILTER_VALIDATE_BOOLEAN
            );

            // Authentification uniquement si nécessaire
            if ($mail->SMTPAuth) {
                //activation du chiffrement SMTPS pour Infomaniak.
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Username = $config['username'];
                $mail->Password = $config['password'];
            }

            // Configuration de l'e-mail
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            $mail->setFrom(
                $config['from_email'],
                $config['from_name']
            );

            $mail->addAddress($to, $toName);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->AltBody = strip_tags($body);

            // Envoie l'e-mail
            return $mail->send();
        } catch (PHPMailerException $e) {
            error_log('Erreur lors de l’envoi du mail : ' . $e->getMessage());
            return false;
        }
    }
}
