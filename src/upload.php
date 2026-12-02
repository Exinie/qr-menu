<?php

declare(strict_types=1);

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
