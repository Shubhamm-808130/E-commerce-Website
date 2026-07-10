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

  // Check the file's real content type, not just its name
  $finfo = finfo_open(FILEINFO_MIME_TYPE);
  $mime = finfo_file($finfo, $file['tmp_name']);
  finfo_close($finfo);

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

  return $safeName;
}
