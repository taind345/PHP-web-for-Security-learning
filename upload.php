<?php
include 'config.php';

if(isset($_POST["submit"])) {
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $position = $_POST["position"];
    $message = $_POST["message"];
    
    $target_file = $upload_dir . basename($_FILES["file"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // LỖ HỔNG: Validation yếu
    $check = getimagesize($_FILES["file"]["tmp_name"]);
    if($check !== false) {
        echo "File là ảnh - " . $check["mime"] . ".<br>";
        $uploadOk = 1;
    } else {
        echo "File không phải là ảnh.<br>";
        $uploadOk = 1; // ⚠️ VẪN CHO UPLOAD
    }
    
    // Check file size
    if ($_FILES["file"]["size"] > $max_file_size) {
        echo "File quá lớn.<br>";
        $uploadOk = 0;
    }
    
    // LỖ HỔNG: Cho phép các extension nguy hiểm
    if($imageFileType != "pdf" && $imageFileType != "doc" && $imageFileType != "docx" 
    && $imageFileType != "jpg" && $imageFileType != "jpeg" && $imageFileType != "png" 
    && $imageFileType != "php" && $imageFileType != "phtml" && $imageFileType != "html") {
        echo "Chỉ cho phép file PDF, DOC, DOCX, JPG, PNG, PHP, HTML.<br>";
        $uploadOk = 0;
    }
    
    if ($uploadOk == 0) {
        echo "Upload thất bại.";
    } else {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
            echo "<div class='alert alert-success'>";
            echo "✅ CV của <strong>$fullname</strong> đã được upload thành công!<br>";
            echo "📧 Email: $email<br>";
            echo "💼 Vị trí: $position<br>";
            if(!empty($message)) {
                echo "💬 Lời nhắn: $message<br>";
            }
            echo "📁 File: " . htmlspecialchars(basename($_FILES["file"]["name"]));
            echo "</div>";
            echo "<a href='index.php' class='btn'>← Quay lại trang chủ</a>";
        } else {
            echo "<div class='alert alert-error'>Upload thất bại. Vui lòng thử lại.</div>";
        }
    }
}
?>
