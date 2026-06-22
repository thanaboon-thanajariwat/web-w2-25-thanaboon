<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณพื้นที่ผิวทรงกลม</title>
    <style>
        /* สไตล์แบบ Minimal Premium เข้าชุดกับหน้าแรก */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #eef2f3 0%, #8e9eab 100%);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 350px;
            width: 100%;
        }
        h1 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        .result-box {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: left;
            font-size: 16px;
            line-height: 2;
            border-left: 4px solid #2c3e50; /* เพิ่มแถบสีเน้นผลลัพธ์ */
        }
        .btn-back {
            display: inline-block;
            width: 100%;
            background-color: #34495e;
            color: white;
            text-decoration: none;
            padding: 14px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 8px;
            box-sizing: border-box;
            transition: background-color 0.2s;
        }
        .btn-back:hover {
            background-color: #2c3e50;
        }
        /* ส่วนแสดงชื่อผู้จัดทำด้านล่าง */
        .footer-credit {
            margin-top: 30px;
            font-size: 12px;
            color: #7f8c8d;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>ผลการคำนวณ</h1>

        <div class="result-box">
            <?php
                // รับค่ารัศมีจากหน้า index.php
                $radius = $_POST["radius"];

                echo "<strong>รัศมี :</strong> " . $radius . "<br>";

                // สูตรพื้นที่ผิวทรงกลม = 4 * พาย * รัศมี^2
                $surface_area = 4 * M_PI * pow($radius, 2);
                
                // แสดงผลลัพธ์ ปัดเศษทศนิยม 2 ตำแหน่งเพื่อความแม่นยำ
                echo "<strong>พื้นที่ผิวทรงกลม :</strong> " . round($surface_area, 2) . "<br>";
            ?>
        </div>

        <a href="index.php" class="btn-back">กลับไปหน้าแรก</a>

        <div class="footer-credit">
            งาน 2 ธนบูรณ์ BIT.2/4 25
        </div>
    </div>

</body>
</html>