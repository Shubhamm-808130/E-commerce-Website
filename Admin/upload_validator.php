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

  // Determine if WebP is supported by server's GD library (exclude GIFs to preserve animations)
  $supportWebp = extension_loaded('gd') && function_exists('imagewebp');
  $isGif = ($ext === 'gif');
  $targetExt = ($supportWebp && !$isGif) ? 'webp' : $ext;

  // Always generate a fresh, unpredictable filename with the target extension
  $safeName = ($prefix !== '' ? $prefix . '_' : '') . time() . '_' . bin2hex(random_bytes(4)) . '.' . $targetExt;

  if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0755, true);
  }

  $destFolder = rtrim($uploadDir, '/');
  $tempPath = $destFolder . '/temp_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $safeName) . '.' . $ext;
  $finalPath = $destFolder . '/' . $safeName;

  // Move uploaded file to a temporary location
  if (!move_uploaded_file($file['tmp_name'], $tempPath)) {
    return false;
  }

  // Compress/resize the image and convert it if WebP is supported
  $success = compressAndConvertImage($tempPath, $finalPath, $ext);

  // If compression/conversion failed, fallback to renaming the temp file as-is
  if (!$success) {
    // If WebP conversion failed, revert extension to the original extension
    $safeName = ($prefix !== '' ? $prefix . '_' : '') . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $finalPath = $destFolder . '/' . $safeName;
    @rename($tempPath, $finalPath);
  } else {
    // Remove the temp file after successful conversion/compression
    if (file_exists($tempPath)) {
      @unlink($tempPath);
    }
  }

  return $safeName;
}

/**
 * Resizes (if needed) and compresses/converts an image file.
 * Returns true on success, false on failure.
 */
function compressAndConvertImage(string $srcPath, string $destPath, string $ext, int $maxDimension = 1000, int $quality = 80)
{
  if (!extension_loaded('gd') || !file_exists($srcPath)) {
    return false;
  }

  $ext = strtolower($ext);
  $supportWebp = function_exists('imagewebp');
  $saveAsWebp = $supportWebp && (strtolower(pathinfo($destPath, PATHINFO_EXTENSION)) === 'webp');

  try {
    switch ($ext) {
      case 'jpg':
      case 'jpeg':
        $image = @imagecreatefromjpeg($srcPath);
        break;
      case 'png':
        $image = @imagecreatefrompng($srcPath);
        break;
      case 'webp':
        $image = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($srcPath) : false;
        break;
      case 'gif':
        $image = @imagecreatefromgif($srcPath);
        break;
      default:
        return false;
    }

    if (!$image) {
      return false; // couldn't decode
    }

    $width = imagesx($image);
    $height = imagesy($image);

    // Resize only if it's larger than our target
    if ($width > $maxDimension || $height > $maxDimension) {
      $ratio = min($maxDimension / $width, $maxDimension / $height);
      $newWidth = (int) round($width * $ratio);
      $newHeight = (int) round($height * $ratio);

      $resized = imagecreatetruecolor($newWidth, $newHeight);

      // Preserve transparency for PNG/WEBP
      imagealphablending($resized, false);
      imagesavealpha($resized, true);

      imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
      imagedestroy($image);
      $image = $resized;
    }

    // Save image in target format
    if ($saveAsWebp) {
      imagewebp($image, $destPath, $quality);
    } else {
      switch ($ext) {
        case 'jpg':
        case 'jpeg':
          imagejpeg($image, $destPath, $quality);
          break;
        case 'png':
          imagepng($image, $destPath, 6);
          break;
        case 'webp':
          imagewebp($image, $destPath, $quality);
          break;
        case 'gif':
          imagegif($image, $destPath);
          break;
      }
    }

    imagedestroy($image);
    return true;
  } catch (\Throwable $e) {
    return false;
  }
}

/**
 * Compatibility wrapper for compressImageFile.
 * Resizes (if needed) and re-compresses an image file in place.
 */
function compressImageFile(string $path, string $ext, int $maxDimension = 1000, int $quality = 80)
{
  return compressAndConvertImage($path, $path, $ext, $maxDimension, $quality);
}