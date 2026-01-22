<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <?php include './Layout/header_links.php'; ?> -->
</head>
        <style>
            .main-container{
                width: 450px;
                height: 200px;
                margin: 50px auto;
            }
        </style>
<body>
    <?php
 if(isset($_POST['submit'])){
    $target_dir = "/uploads";

    if(!isset($_FILES["fileToUpload"]) || $_FILES['fileToUpload']['error']!= UPLOAD_ERR_OK){
        echo "Sorry the file has not uploaded yet";
        exit;
    }

    $temp_name = $_FILES["fileToUpload"]["tmp_name"];
    $file_info = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $file_info -> file($temp_name);
    $allowed_file_types = ['application/pdf'];

    if (!in_array($mime_type, $allowed_file_types)) {
        echo "Sorry, only PDF files are allowed.";
        exit;
    }

    if ($_FILES["fileToUpload"]["size"] > 500000) { 
    echo "Sorry, your file is too large.";
    exit;
    }
    
    $original_file_name = basename($_FILES['fileToUpload']['name']);    //return complete file with name and extension
    $destination =  $target_dir. $original_file_name;                   //SAVES THE FIRST UPLOADED FILE

    $extension = pathinfo($original_file_name, PATHINFO_EXTENSION);           //for duplicate
    $file_name_only = pathinfo($original_file_name, PATHINFO_FILENAME);

    if(file_exists($target_dir)){
        $new_filename = $file_name_only. "_" . time() . $extension;
        $destination =  $target_dir. $new_filename;
        echo "duplicate saved";

    }
     
    if (move_uploaded_file ($_FILES['fileToUpload']['tmp_name'] , $destination)) {
       echo "file saved successfully";
    }

 }

?>
    <div class="container">
    <div class="main-container shadow p-3 mb-5 bg-body-tertiary rounded">
        <form action="" method="post" enctype="multipart/form-data">
            <h4>Select Pdf to upload</h4>
            <div class="d-flex flex-column gap-5">
            <input type="file" name="fileToUpload" id="fileToUpload">
            <input type="submit" value="Upload File" name="submit" class="btn btn-primary"> 
            </div>
           
        </form>
    </div>
    </div>
 
</body>
</html>