<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Report;
use App\Services\ImageUpload;
use App\Services\Mailer;

final class ReportController
{
    public const LOCATIONS = ['Bâtiment A', 'Bâtiment B', 'Bâtiment C', 'Bibliothèque', 'Cafétéria', 'Parking'];
    public const CATEGORIES = ['Électricité', 'Plomberie', 'Mobilier', 'Informatique', 'Autre'];

    public function __construct(
        private Report $reports,
        private ImageUpload $uploads,
        private Mailer $mailer
    ) {}

    public function create(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
        verify_csrf();

        $data = [
            'titre' => trim((string) ($_POST['titre'] ?? '')),
            'lieu' => (string) ($_POST['lieu'] ?? ''),
            'categorie' => (string) ($_POST['categorie'] ?? ''),
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];

        if ($data['titre'] === '' || mb_strlen($data['titre']) > 150 ||
            $data['description'] === '' || mb_strlen($data['description']) > 5000 ||
            !in_array($data['lieu'], self::LOCATIONS, true) ||
            !in_array($data['categorie'], self::CATEGORIES, true)) {
            flash('error', 'Vérifiez les champs du formulaire.');
            redirect('signaler.php');
        }

        $filename = null;
        try {
            $filename = $this->uploads->save($_FILES['photo'] ?? []);
            $data['photo'] = $filename;
            $this->reports->create((int) current_user_id(), $data);

            $member = [
                'prenom' => (string) ($_SESSION['user_prenom'] ?? 'Étudiant'),
                'email' => (string) ($_SESSION['user_email'] ?? ''),
            ];
            try {
                $this->mailer->sendNewReport($data, $member);
                flash('success', 'Votre signalement a été enregistré et le service technique a été notifié.');
            } catch (\Throwable $mailError) {
                error_log('Mail signalement : ' . $mailError->getMessage());
                flash('success', 'Votre signalement a été enregistré. La notification e-mail n’a pas pu être envoyée.');
            }
            redirect('mes-signalements.php');
        } catch (\Throwable $error) {
            if ($filename !== null) {
                @unlink(dirname(__DIR__, 2) . '/public/uploads/originals/' . $filename);
                @unlink(dirname(__DIR__, 2) . '/public/uploads/thumbs/' . $filename);
            }
            flash('error', $error->getMessage());
            redirect('signaler.php');
        }
    }

    public function mine(): array
    {
        return $this->reports->findForMember((int) current_user_id());
    }
}
