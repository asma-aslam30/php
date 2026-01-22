<?php
session_start();
if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SB Admin 2 - Dashboard</title>
    <?php include('./layout/header_links.php'); ?>
     
    <style>
         
        h2 {
        text-align: center;
        margin-bottom: 20px;
        font-weight: bold;
        color: #343a40;
      }
           .upload_container {
        max-width: 500px;
        margin: 50px auto;
        background: #fff;
        max-height:300px;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0px 4px 12px  black;
      }
      .error{
        max-width: 500px;
        margin: 50px auto;
         text-align: center;
         color:red;
         font-size:10px;
         /* background-color:red; */
      }
      input{
        width: 100%;
 
      }
    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include('./layout/sidebar.php'); ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <?php include('./layout/header.php'); ?>
                <div class="upload_container">
       <h2>Upload PDF</h2>
   <div class="container">
     <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden"  /> 
       
        Select PDF to upload:
        <br><br> 
        <input type="file" name="cv_path" id="cv_path" accept=".pdf">
        <br><br>
        <input type="submit" value="Upload PDF" name="submit" style="background-color:red; height:30px;">
    </form>
   </div>



 <div class="error">
<?php
if (isset($_POST["submit"])) {
    $target_dir = "asserts/uploads/";   
    $max_file_size = 500000;   

    if (!isset($_FILES["cv_path"]) || $_FILES["cv_path"]["error"] != UPLOAD_ERR_OK) {
        echo "Sorry, there was an error uploading your file or no file was selected.";
        exit;
    }

    $tmp_name = $_FILES["cv_path"]["tmp_name"];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($tmp_name);
    $allowed_mime_types = ['application/pdf'];

    if (!in_array($mime_type, $allowed_mime_types)) {
        echo "Sorry, only PDF files are allowed.";
        exit;
    }

    if ($_FILES["cv_path"]["size"] > $max_file_size) {
        echo "Sorry, your file is too large. Max file size is 5KB.";
        exit;
    }

 
    $original_filename = basename($_FILES["cv_path"]["name"]);
    $extension = pathinfo($original_filename, PATHINFO_EXTENSION);
    $filename_without_ext = pathinfo($original_filename, PATHINFO_FILENAME);

 
    $target_file = $target_dir . $original_filename;

 
    if (file_exists($target_file)) {
        $new_filename = $filename_without_ext . "_" . time() . "." . $extension;
        $target_file = $target_dir . $new_filename;
     
    }
 

    if (move_uploaded_file($tmp_name, $target_file)) {
        echo "The file has been uploaded securely as: " . htmlspecialchars(basename($target_file));
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}
?>
                <!-- End of Topbar -->

              
            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include('./layout/footer.php'); ?>
            <?php include('./layout/footer_links.php'); ?>
            <!-- End of Footer -->

        </div>
    </div>

</body>
</html>
