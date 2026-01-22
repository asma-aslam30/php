<!DOCTYPE html>
<html>
<head>
    <title>Secure Image Upload</title>
</head>
<body>
    <h2>Upload PDF</h2>
    <form action="upload.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="MAX_FILE_SIZE" value="5000000" /> 
        Select PDF to upload:
        <input type="file" name="pdf_file" id="pdf_file" accept=".pdf">
        <input type="submit" value="Upload PDF" name="submit">
    </form>


    <?php

if (isset($_POST["submit"])) {
 
    $target_dir = "/ecommerce/uploads/";  
    $max_file_size = 500000; 
 
    if (!isset($_FILES["pdf_file"]) || $_FILES["pdf_file"]["error"] != UPLOAD_ERR_OK) {
        echo "Sorry, there was an error uploading your file or no file was selected.";
        exit;
    }

    $tmp_name = $_FILES["pdf_file"]["tmp_name"];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($tmp_name);
    $allowed_mime_types = ['application/pdf'];

    if (!in_array($mime_type, $allowed_mime_types)) {
        echo "Sorry, only PDF files are allowed.";
        exit;
    }

 
    if ($_FILES["pdf_file"]["size"] > $max_file_size) {
        echo "Sorry, your file is too large. Max file size is 5MB.";
        exit;
    }
 
    $extension = pathinfo($_FILES["pdf_file"]["name"], PATHINFO_EXTENSION);
    $unique_filename = bin2hex(random_bytes(16)) . '.' . $extension;
    $target_file = $target_dir . $unique_filename;

 
    if (move_uploaded_file($tmp_name, $target_file)) {
        echo "The file has been uploaded securely.";
 
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}
?>

</body>
</html>
