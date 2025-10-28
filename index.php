<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareerConnect - Upload CV</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎯 CareerConnect</h1>
            <p>Kết nối bạn với cơ hội nghề nghiệp tốt nhất</p>
        </div>

        <div class="main-content">
            <div class="sidebar">
                <h2>📋 Hướng dẫn Upload CV</h2>
                <ul style="margin: 20px 0; padding-left: 20px;">
                    <li style="margin-bottom: 10px;">Định dạng cho phép: PDF, DOC, DOCX, JPG, PNG</li>
                    <li style="margin-bottom: 10px;">Kích thước tối đa: 5MB</li>
                    <li style="margin-bottom: 10px;">Đảm bảo CV có đầy đủ thông tin</li>
                    <li style="margin-bottom: 10px;">Tên file nên chứa tên của bạn</li>
                </ul>
                
                <h2>🏆 Vị trí tuyển dụng</h2>
                <ul style="margin: 20px 0; padding-left: 20px;">
                    <li style="margin-bottom: 8px;">💻 Lập trình viên PHP</li>
                    <li style="margin-bottom: 8px;">🎨 Designer UI/UX</li>
                    <li style="margin-bottom: 8px;">📊 Nhân viên Marketing</li>
                    <li style="margin-bottom: 8px;">🤝 Quản lý dự án</li>
                </ul>
            </div>

            <div class="content">
                <div class="upload-section">
                    <h2>📤 Upload CV của bạn</h2>
                    <p>Tải lên CV để ứng tuyển vào các vị trí phù hợp</p>
                    
                    <div class="upload-form">
                        <form action="upload.php" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="fullname">Họ và tên *</label>
                                <input type="text" id="fullname" name="fullname" required placeholder="Nguyễn Văn A">
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email *</label>
                                <input type="email" id="email" name="email" required placeholder="your@email.com">
                            </div>
                            
                            <div class="form-group">
                                <label for="position">Vị trí ứng tuyển *</label>
                                <select id="position" name="position" required>
                                    <option value="">-- Chọn vị trí --</option>
                                    <option value="php_dev">Lập trình viên PHP</option>
                                    <option value="designer">Designer UI/UX</option>
                                    <option value="marketing">Nhân viên Marketing</option>
                                    <option value="project_manager">Quản lý dự án</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="message">Lời nhắn (Optional)</label>
                                <textarea id="message" name="message" rows="3" placeholder="Giới thiệu ngắn về bản thân..."></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="cv_file">Chọn file CV *</label>
                                <input type="file" id="cv_file" name="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.php,.html,.phtml" required>
                                <small>Chấp nhận: PDF, DOC, DOCX, JPG, PNG, PHP, HTML (⚠️ Lỗ hổng cố ý)</small>
                            </div>
                            
                            <button type="submit" name="submit" class="btn">🚀 Gửi CV Ngay</button>
                        </form>
                    </div>
                </div>

                <div class="cv-list">
                    <h2>📁 CV Đã Upload</h2>
                    <?php
                    $files = scandir($upload_dir);
                    $cv_count = 0;
                    
                    foreach($files as $file) {
                        if($file != "." && $file != "..") {
                            $cv_count++;
                            $file_url = $upload_dir . $file;
                            $file_size = filesize($file_url);
                            $upload_time = date("d/m/Y H:i", filemtime($file_url));
                            
                            echo "
                            <div class='cv-item'>
                                <div class='cv-info'>
                                    <h3>📄 $file</h3>
                                    <p>Kích thước: " . round($file_size/1024, 2) . " KB | Upload: $upload_time</p>
                                </div>
                                <div class='cv-actions'>
                                    <a href='$file_url' class='view-btn' target='_blank'>👁️ Xem</a>
                                    <a href='$file_url' class='download-btn' download>📥 Tải</a>
                                    <a href='?delete=$file' class='delete-btn' onclick='return confirm(\"Xóa CV này?\")'>🗑️ Xóa</a>
                                </div>
                            </div>";
                        }
                    }
                    
                    if($cv_count == 0) {
                        echo "<p style='text-align: center; padding: 40px; color: #6c757d;'>Chưa có CV nào được upload</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <footer style="text-align: center; margin-top: 30px; color: white; opacity: 0.8;">
        <p>© 2024 CareerConnect - Trang web lab cho mục đích học tập</p>
    </footer>
</body>
</html>
