<?php
/**
 * Global Helper Functions
 */

/**
 * Upload Seguro de Arquivos
 * 
 * @param array $file O array $_FILES['input_name']
 * @param string $dest_path Caminho relativo a partir de public/uploads/
 * @param array $allowed_types Extensões permitidas (ex: ['jpg', 'png', 'pdf'])
 * @return string|false Retorna o nome do arquivo salvo ou false em caso de erro
 */
function uploadFile($file, $dest_path = '', $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'zip']) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $upload_dir = __DIR__ . '/../public/uploads/' . $dest_path;
    
    // Cria diretório se não existir
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $filename = basename($file['name']);
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    // Validação de Extensão
    if (!in_array($ext, $allowed_types)) {
        return false;
    }

    // Validação de Mime-Type real (Segurança extra)
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $forbidden_mimes = ['text/x-php', 'application/x-php', 'text/html'];
    if (in_array($mime, $forbidden_mimes)) {
        return false;
    }

    // Gera nome único para evitar sobrescrita e ocultar nome original
    $new_filename = uniqid() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $target_file = $upload_dir . $new_filename;

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $new_filename;
    }

    return false;
}
