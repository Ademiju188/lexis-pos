<?php
session_start();

define('UPLOAD_PASSWORD', 'Q!W@E#R$T%Y^U&I*O(P)');
$uploadDir = __DIR__ . '/';
$allowedTypes = ['application/zip', 'application/x-zip-compressed'];
$maxFileSize = 10 * 1024 * 1024; // 10MB
// Create uploads directory if it doesn't exist
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {

        if (!isset($_POST['password']) || $_POST['password'] !== UPLOAD_PASSWORD) {
            throw new Exception(message: 'Invalid password supplied');
        }

        if ($file['size'] > $maxFileSize) {
            throw new Exception('File exceeds size limit');
        }

        // Check if file was uploaded without errors
        if (!isset($_FILES['zipfile']) || $_FILES['zipfile']['error'] !== UPLOAD_ERR_OK) {
            throw new Exception('Error uploading file - please try again.');
        }

        $file = $_FILES['zipfile'];
        
        // Validate file type
        if (!in_array($file['type'], $allowedTypes)) {
            throw new Exception('Invalid file type. Please upload a ZIP file.');
        }

        $targetPath = $uploadDir . basename($file['name']);
        
        // Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            throw new Exception('Failed to save uploaded file.');
        }

        // Unzip the file
        $zip = new ZipArchive;
        if ($zip->open($targetPath) === TRUE) {
            $zip->extractTo($uploadDir);
            $zip->close();
            unlink($targetPath); // Remove the zip file after extraction
            $_SESSION['message'] = [
                'type' => 'success',
                'text' => 'File uploaded and extracted successfully!'
            ];
        } else {
            throw new Exception('Failed to open the ZIP file.');
        }
    } catch (Exception $e) {
        $_SESSION['message'] = [
            'type' => 'error',
            'text' => $e->getMessage()
        ];

        exit(json_encode($e->getMessage()));
    }
    
    header('Location: ' . get_current_path());
    exit;
}

// Get message from session
$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZIP File Upload</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Upload ZIP File</h1>
        
        <?php if ($message): ?>
        <div class="mb-4 p-4 rounded-lg <?= $message['type'] === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' ?>">
            <?= htmlspecialchars($message['text']) ?>
        </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="space-y-6">
            <div class="flex items-center justify-center w-full">
                <label for="zipfile" class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                        </svg>
                        <p class="mb-2 text-sm text-gray-500">
                            <span class="font-semibold">Click to upload</span> or drag and drop
                        </p>
                        <p class="text-xs text-gray-500">ZIP files only</p>
                    </div>
                    <input id="zipfile" name="zipfile" type="file" class="hidden" accept=".zip" />
                </label>
            </div>

            <div class="mb-6">
                <label for="password" class="block mb-2 text-sm font-medium text-gray-900">Password</label>
                <input type="password" name="password" id="password" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="•••••••••" required />
            </div> 

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-200">
                Upload & Extract
            </button>
        </form>
    </div>
</body>
</html>