<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Env;
use PHPMailer\PHPMailer\PHPMailer;

final class Mailer
{
    public function sendNewReport(array $report, array $member): void
    {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = Env::get('MAIL_HOST', '127.0.0.1');
        $mail->Port = (int) Env::get('MAIL_PORT', '1025');
        $mail->SMTPAuth = Env::get('MAIL_USERNAME') !== null;
        if ($mail->SMTPAuth) {
            $mail->Username = Env::get('MAIL_USERNAME', '');
            $mail->Password = Env::get('MAIL_PASSWORD', '');
        }
        $encryption = Env::get('MAIL_ENCRYPTION');
        if ($encryption === 'tls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } elseif ($encryption === 'ssl') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        }

        $mail->CharSet = 'UTF-8';
        $mail->setFrom(Env::get('MAIL_FROM', 'notifications@campus.test'), Env::get('MAIL_FROM_NAME', 'Signalements du campus'));
        $mail->addAddress(Env::get('TECH_EMAIL', 'technique@campus.test'));
        $mail->isHTML(true);
        $mail->Subject = 'Nouveau signalement campus : ' . $report['titre'];

        $escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $mail->Body = '<h2>Nouveau signalement</h2>'
            . '<p><strong>Titre :</strong> ' . $escape($report['titre']) . '</p>'
            . '<p><strong>Lieu :</strong> ' . $escape($report['lieu']) . '</p>'
            . '<p><strong>Catégorie :</strong> ' . $escape($report['categorie']) . '</p>'
            . '<p><strong>Description :</strong><br>' . nl2br($escape($report['description'])) . '</p>'
            . '<hr><p><strong>Étudiant :</strong> ' . $escape($member['prenom']) . ' (' . $escape($member['email']) . ')</p>';
        $mail->AltBody = "Nouveau signalement : {$report['titre']} — {$report['lieu']}";
        $mail->send();
    }
}
