<?php
// ctf-file-upload-bootstrap.php (modified version)
$uploadDir = __DIR__ . '/uploads/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$success = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['file'])) {
        $error = 'No file uploaded.';
    } else {
        $file = $_FILES['file'];
        if ($file['error'] === UPLOAD_ERR_OK) {
            $origName = $file['name'];
            // Save the file with its original name
            $destination = $uploadDir . basename($origName);
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $success = 'File uploaded successfully.';
            } else {
                $error = 'Failed to move uploaded file.';
            }
        } else {
            $error = 'Upload error code: ' . $file['error'];
        }
    }
}
?>

<!doctype html>
<!-- Admin panel href removed, make sure to put it back later  -->
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enter at will</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="card-title mb-3">Enter at will:</h3>
                    <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST" enctype="multipart/form-data" class="mb-3">
                        <div class="mb-3">
                            <label for="fileInput" class="form-label">Choose a file</label>
                            <input class="form-control" type="file" id="fileInput" name="file" required>
                            <div class="form-text">Let's play hide and seek, come and find me if you can.</div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-primary" type="submit">Upload</button>
                            <a href="./" class="btn btn-link">Reset</a>
                        </div>
                    </form>
                    <hr>
                    <small class="text-muted">Uploads are stored securely on the server.</small>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
