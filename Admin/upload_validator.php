<?php

/**
 * Validates and safely saves an uploaded image file.
 *
 * Returns:
 *   - null   => no file was uploaded (caller should keep the existing image)
 *   - false  => a file was uploaded but failed validation (not a real image)
 *   - string => the new, safe filename that was saved into $uploadDir
 *
 * This is deliberately strict:
 *  - only allows known-safe image extensions
 *  - verifies the file's ACTUAL content type (not just its name/extension)
 *  - verifies it decodes as a real image (blocks disguised scripts)
 *  - always generates a fresh random filename — never trusts the
 *    original filename from the browser (blocks path traversal / overwrite)
 */
function validateAndSaveImage(array $file, string $uploadDir, string $prefix = '')
{
  if (empty($file['name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
    return null; // nothing uploaded — keep existing image
  }

  if ($file['error'] !== UPLOAD_ERR_OK) {
    return false; // upload failed on the client/server side
  }

  $allowedExt  = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
  $allowedMime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  if (!in_array($ext, $allowedExt, true)) {
    return false;
  }

  // Check the file's real content type, not just its name (with fallbacks if finfo is disabled)
  $mime = '';
  if (function_exists('finfo_open')) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
  } elseif (function_exists('mime_content_type')) {
    $mime = mime_content_type($file['tmp_name']);
  } else {
    // Fallback to getimagesize mime detection
    $imgInfo = @getimagesize($file['tmp_name']);
    if ($imgInfo && isset($imgInfo['mime'])) {
      $mime = $imgInfo['mime'];
    } else {
      $mime = $file['type']; // Fallback to user-supplied mime type
    }
  }

  if (!in_array($mime, $allowedMime, true)) {
    return false;
  }

  // Extra safety net — confirms the bytes actually decode as an image
  if (@getimagesize($file['tmp_name']) === false) {
    return false;
  }

  // Reasonable size cap (5 MB) to avoid disk-filling abuse
  if ($file['size'] > 5 * 1024 * 1024) {
    return false;
  }

  // Always generate a fresh, unpredictable filename
  $safeName = ($prefix !== '' ? $prefix . '_' : '') . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;

  if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
  }

  if (!move_uploaded_file($file['tmp_name'], rtrim($uploadDir, '/') . '/' . $safeName)) {
    return false;
  }

  // Compress/resize the image we just saved — shrinks file size for faster
  // page loads without needing the admin to do anything manually.
  // If this fails for any reason, the original uploaded file is kept as-is,
  // so a compression hiccup never breaks the upload itself.
  compressImageFile(rtrim($uploadDir, '/') . '/' . $safeName, $ext);

  return $safeName;
}

/**
 * Resizes (if needed) and re-compresses an image file in place.
 *
 * - Caps the longest side at $maxDimension px (product photos never need
 *   to be bigger than this for how they're displayed on the site).
 * - Re-encodes with sensible quality settings to cut file size, typically
 *   turning a multi-hundred-KB phone photo into well under 100KB.
 * - Animated GIFs are left untouched (resizing would destroy the animation).
 * - Safe no-op if the GD extension isn't available or anything goes wrong.
 */
function compressImageFile(string $path, string $ext, int $maxDimension = 1000, int $quality = 80)
{
  if (!extension_loaded('gd') || !file_exists($path)) {
    return;
  }

  $ext = strtolower($ext);

  try {
    switch ($ext) {
      case 'jpg':
      case 'jpeg':
        $image = @imagecreatefromjpeg($path);
        break;
      case 'png':
        $image = @imagecreatefrompng($path);
        break;
      case 'webp':
        $image = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false;
        break;
      case 'gif':
        // Skip — resizing/re-encoding would strip animation from animated GIFs
        return;
      default:
        return;
    }

    if (!$image) {
      return; // couldn't decode — leave the original file untouched
    }

    $width = imagesx($image);
    $height = imagesy($image);

    // Resize only if it's actually larger than our target (never upscale)
    if ($width > $maxDimension || $height > $maxDimension) {
      $ratio = min($maxDimension / $width, $maxDimension / $height);
      $newWidth = (int) round($width * $ratio);
      $newHeight = (int) round($height * $ratio);

      $resized = imagecreatetruecolor($newWidth, $newHeight);

      // Preserve transparency for PNG/WEBP
      if ($ext === 'png' || $ext === 'webp') {
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
      }

      imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
      imagedestroy($image);
      $image = $resized;
    }

    switch ($ext) {
      case 'jpg':
      case 'jpeg':
        imagejpeg($image, $path, $quality);
        break;
      case 'png':
        // PNG quality is 0 (best/largest) to 9 (most compressed) — 6 is a good balance
        imagepng($image, $path, 6);
        break;
      case 'webp':
        if (function_exists('imagewebp')) {
          imagewebp($image, $path, $quality);
        }
        break;
    }

    imagedestroy($image);
  } catch (\Throwable $e) {
    // Compression is a nice-to-have, never let it break the upload flow
    return;
  }
}