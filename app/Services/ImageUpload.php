<?php
declare(strict_types=1);

namespace App\Services;

final class ImageUpload
{
    private const MAX_SIZE = 2 * 1024 * 1024;
    private const MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    public function __construct(
        private string $originalDirectory,
        private string $thumbnailDirectory
    ) {}

    public function save(array $file): string
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new \RuntimeException('Fichier envoyé invalide.');
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \RuntimeException($this->uploadError($file['error']));
        }
        if (($file['size'] ?? 0) <= 0 || $file['size'] > self::MAX_SIZE) {
            throw new \RuntimeException('La photo doit peser au maximum 2 Mo.');
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new \RuntimeException('Envoi de fichier non valide.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!isset(self::MIME_EXTENSIONS[$mime])) {
            throw new \RuntimeException('Format refusé : seuls JPEG et PNG sont acceptés.');
        }

        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false || $imageInfo['mime'] !== $mime) {
            throw new \RuntimeException('Le fichier image est invalide.');
        }

        $this->ensureDirectory($this->originalDirectory);
        $this->ensureDirectory($this->thumbnailDirectory);

        $filename = bin2hex(random_bytes(16)) . '.' . self::MIME_EXTENSIONS[$mime];
        $originalPath = $this->originalDirectory . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($file['tmp_name'], $originalPath)) {
            throw new \RuntimeException('Impossible d’enregistrer la photo.');
        }

        try {
            $this->createThumbnail($originalPath, $this->thumbnailDirectory . DIRECTORY_SEPARATOR . $filename, $mime);
        } catch (\Throwable $e) {
            @unlink($originalPath);
            throw $e;
        }

        return $filename;
    }

    private function createThumbnail(string $source, string $destination, string $mime): void
    {
        if (!extension_loaded('gd')) {
            throw new \RuntimeException('L’extension GD de PHP est nécessaire pour créer les miniatures.');
        }

        $image = $mime === 'image/jpeg' ? @imagecreatefromjpeg($source) : @imagecreatefrompng($source);
        if (!$image) {
            throw new \RuntimeException('Impossible de lire cette image.');
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(320 / $width, 240 / $height, 1);
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));
        $thumb = imagecreatetruecolor($newWidth, $newHeight);

        if ($mime === 'image/png') {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            $transparent = imagecolorallocatealpha($thumb, 0, 0, 0, 127);
            imagefilledrectangle($thumb, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($thumb, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        $saved = $mime === 'image/jpeg' ? imagejpeg($thumb, $destination, 82) : imagepng($thumb, $destination, 6);
        imagedestroy($image);
        imagedestroy($thumb);

        if (!$saved) {
            throw new \RuntimeException('Impossible de créer la miniature.');
        }
    }

    private function ensureDirectory(string $directory): void
    {
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new \RuntimeException('Impossible de créer le dossier de stockage.');
        }
    }

    private function uploadError(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'La photo dépasse la taille autorisée.',
            UPLOAD_ERR_PARTIAL => 'La photo a été envoyée partiellement.',
            UPLOAD_ERR_NO_FILE => 'Veuillez choisir une photo.',
            default => 'Erreur pendant l’envoi de la photo.',
        };
    }
}
