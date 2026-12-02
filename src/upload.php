<?php

declare(strict_types=1);

const UPLOAD_MAX_DIMENSION = 1000;
const UPLOAD_MAX_SOURCE_PIXELS = 36_000_000; // 6000x6000 üst sınırı
const UPLOAD_WEBP_QUALITY = 80;

function orient_gd_image(GdImage $image, string $tmp_name, string $mime): GdImage {
    if ($mime !== "image/jpeg" || !function_exists("exif_read_data")) {
        return $image;
    }

    $exif = @exif_read_data($tmp_name);
    $orientation = (int) ($exif["Orientation"] ?? 1);

    $angle = match ($orientation) {
        3 => 180,
        6 => -90,
        8 => 90,
        default => 0,
    };

    if ($angle === 0) {
        return $image;
    }

    $rotated = @imagerotate($image, $angle, 0);
    if ($rotated instanceof GdImage) {
        imagedestroy($image);
        return $rotated;
    }

    return $image;
}

function resize_gd_image(GdImage $image, int $max_dimension): GdImage {
    $width = imagesx($image);
    $height = imagesy($image);
    $longest = max($width, $height);

    if ($longest <= $max_dimension) {
        return $image;
    }

    $scale = $max_dimension / $longest;
    $new_width = max(1, (int) round($width * $scale));
    $new_height = max(1, (int) round($height * $scale));

    $resized = imagecreatetruecolor($new_width, $new_height);
    if (!$resized) {
        return $image;
    }

    imagealphablending($resized, false);
    imagesavealpha($resized, true);
    imagecopyresampled($resized, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
    imagedestroy($image);

    return $resized;
}

function save_uploaded_image(?array $file, string $prefix, ?string &$error = null): ?array {
    $error = null;

    if (!$file || ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file["error"] !== UPLOAD_ERR_OK) {
        $error = in_array($file["error"], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
            ? "Görsel dosyası izin verilen maksimum boyutu aşıyor."
            : "Görsel yüklenirken bir hata oluştu.";
        return null;
    }

    $tmp_name = $file["tmp_name"] ?? "";
    if ($tmp_name === "" || (!is_uploaded_file($tmp_name) && !is_file($tmp_name))) {
        $error = "Görsel dosyası okunamadı.";
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp_name);
    $allowed_mimes = [
        "image/jpeg",
        "image/png",
        "image/webp",
        "image/gif",
        "image/avif",
        "image/bmp",
        "image/x-ms-bmp",
    ];

    if (!is_string($mime) || !in_array($mime, $allowed_mimes, true)) {
        $error = "Desteklenmeyen görsel formatı. Lütfen JPEG, PNG, WebP, GIF, AVIF veya BMP yükleyin.";
        return null;
    }

    $dimensions = @getimagesize($tmp_name);
    if ($dimensions === false || $dimensions[0] <= 0 || $dimensions[1] <= 0) {
        $error = "Resim işlenirken hata oluştu.";
        return null;
    }

    if ((int) $dimensions[0] * (int) $dimensions[1] > UPLOAD_MAX_SOURCE_PIXELS) {
        $error = "Görsel çözünürlüğü çok yüksek. Lütfen daha küçük bir görsel yükleyin.";
        return null;
    }

    $raw = file_get_contents($tmp_name);
    $image = $raw !== false ? @imagecreatefromstring($raw) : false;

    if (!$image && $mime === "image/avif" && function_exists("imagecreatefromavif")) {
        $image = @imagecreatefromavif($tmp_name);
    }

    if (!$image) {
        $error = "Resim işlenirken hata oluştu.";
        return null;
    }

    $image = orient_gd_image($image, $tmp_name, $mime);

    if (!imageistruecolor($image)) {
        imagepalettetotruecolor($image);
    }
    imagealphablending($image, true);
    imagesavealpha($image, true);

    $image = resize_gd_image($image, UPLOAD_MAX_DIMENSION);

    $upload_dir = __DIR__ . "/../public/uploads/";
    $image_name = uniqid($prefix, true) . ".webp";
    $image_path = $upload_dir . $image_name;

    $saved = @imagewebp($image, $image_path, UPLOAD_WEBP_QUALITY);
    imagedestroy($image);

    if (!$saved || !is_file($image_path) || filesize($image_path) === 0) {
        if (is_file($image_path)) {
            @unlink($image_path);
        }
        $error = "Resim dosyası kaydedilemedi!";
        return null;
    }

    return [
        "url" => "/uploads/" . $image_name,
        "path" => $image_path,
    ];
}

function delete_uploaded_image(?string $image_url): void {
    if (!$image_url || !str_starts_with($image_url, "/uploads/")) {
        return;
    }

    $upload_dir = realpath(__DIR__ . "/../public/uploads");
    $target = realpath(__DIR__ . "/../public" . $image_url);

    if (
        $upload_dir !== false &&
        $target !== false &&
        str_starts_with($target, $upload_dir . DIRECTORY_SEPARATOR) &&
        is_file($target)
    ) {
        @unlink($target);
    }
}
