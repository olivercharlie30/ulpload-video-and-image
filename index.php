<?php 

if(isset($_POST['submit'])){

    $filename = $_FILES['video']['name'];
    $tempname = $_FILES['video']['tmp_name'];
    $fileSize = $_FILES['video']['size'];
    $fileError = $_FILES['video']['error'];
    $fileType = $_FILES['video']['type'];

    $fileExt = explode('.', $filename);
    $fileActualExt = strtolower(end($fileExt));

    $allowed = array('mp4','ogg','WebM', 'jpeg', 'png', 'jpg');
    if(in_array($fileActualExt, $allowed)){
        $fileNameNew = uniqid('', true).".".$fileActualExt;
        $file = "uploads/" .$filename;
        move_uploaded_file($tempname, $file);
 
        include_once("class/config.php");
        include_once("class/insert.php");
        $insert = new insert($file);
        $insert->uploadFile();

    }else{
        echo "your upload error";
    }

    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uploads Image and Video</title>
</head>
<body>
    <h1>HELLO WORLD</h1>
    <form action="index.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="video" placeholder="Enter Video">
        <input type="submit" name="submit" value="Submit Video">
    </form>

    <video width='320px' height='340' controls>
        <?php 
            include_once("class/read.php");
            $view = new read();
            $view->getFileVideo();
        ?>
      Your browser does not support the video tag.
      </video>
   <h2>Image Section</h2>
      <?php $view->getFileImage(); ?>
</body>
</html>