<?php
$servername = "localhost";
$username = "your_username";
$password = "your_password";

  try {
      $conn = new PDO("mysql:host=$servername;dbname=web_news", $username, $password);
      $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // ถ้าต้องการเช็คว่าเชื่อมต่อกับ Database สำเร็จรึป่าวให้เอา comment echo ข้างล่างออก 
      // echo "Connected successfully";
    } catch(PDOException $e) {
      echo "Connection failed: " . $e->getMessage();
    }
?>  