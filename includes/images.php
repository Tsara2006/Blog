<?php

function article_image_url(?string $image): string
{
    if (empty($image)) {
        return '';
    }

    if (str_starts_with($image, 'uploads/')) {
        return $image;
    }

    return 'uploads/' . $image;
}

function article_image_path(?string $image): string
{
    if (empty($image)) {
        return '';
    }

    if (str_starts_with($image, 'uploads/')) {
        return $image;
    }

    return 'uploads/' . $image;
}

function store_uploaded_image(array $file, array $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp']): array
{
    $dossier = __DIR__ . '/../uploads/';

    if (!is_dir($dossier)) {
        mkdir($dossier, 0755, true);
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed, true)) {
        return ['error' => 'Format d\'image non autorisé.'];
    }

    $filename = uniqid('', true) . '.' . $extension;
    $filepath = $dossier . $filename;

    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['error' => 'Erreur lors de l\'upload.'];
    }

    return ['filename' => $filename];
}

function delete_article_image(?string $image): void
{
    if (empty($image)) {
        return;
    }

    $path = article_image_path($image);

    if (file_exists($path)) {
        unlink($path);
    }
}
