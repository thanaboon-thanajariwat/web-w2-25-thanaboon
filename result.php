<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณพื้นที่ผิวทรงกลม</title>
    <style>
        /* สไตล์แบบ Minimal เข้าชุดกับหน้าแรก */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            text-align: center;
            max-width: 320px;
            width: 100%;
        }
        .result-box {
            background-color: #f1f3f5;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
            font-size: 16px;
            line-height: 1.8;
        }
        .btn-back {
            display: inline-block;
            width: 100%;
            background-color: #007aff;
            color: white;
            text-decoration: none;
            padding: 12px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 6px;
            box-sizing: border-box;
            transition: background-color 0.2s;
        }
        .btn-back:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="result-box">
            <?php
                // รับค่ารัศมีจากหน้า index.php
                $radius = $_POST["radius"];

                echo "รัศมี : " . $radius . "<br>";

                // สูตรพื้นที่ผิวทรงกลม = 4 * พาย * รัศมี^2
                $surface_area = 4 * M_PI * pow($radius, 2);
                
                // แสดงผลลัพธ์ ปัดเศษทศนิยม 2 ตำแหน่งเพื่อความแม่นยำ
                echo "พื้นที่ผิวทรงกลม : " . round($surface_area, 2) . "<br>";
            ?>
        </div>

        <a href="index.php" class="btn-back">กลับไปหน้าแรก</a>
    </div>

</body>
</html>