<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำนวณพื้นที่วงกลม</title>
    <style>
        /* สไตล์แบบ Minimal Premium */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(135deg, #eef2f3 0%, #8e9eab 100%); /* เพิ่มสีพื้นหลังไล่เฉดนุ่มๆ */
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.95); /* กล่องขาวโปร่งแสงเล็กน้อย */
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
            margin-bottom: 24px;
            color: #2c3e50;
        }
        label {
            display: block;
            font-size: 14px;
            color: #555;
            margin-bottom: 8px;
            text-align: left;
            font-weight: 500;
        }
        input[type="number"] {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            transition: all 0.3s ease;
            background-color: #fcfcfc;
        }
        input[type="number"]:focus {
            border-color: #3498db;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.3);
            outline: none;
            background-color: #fff;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #2c3e50;
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 12px;
            transition: background-color 0.2s;
        }
        input[type="submit"]:hover {
            background-color: #1a252f;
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
        <h1>คำนวณพื้นที่วงกลม</h1>

        <form action="result.php" method="post">
                <label for="radius">รัศมี (Radius):</label>
                <input type="number" step="any" name="radius" id="radius" required> <br><br>

                <input type="submit" value="คำนวณ">
        </form>

        <div class="footer-credit">
            งาน 2 ธนบูรณ์ BIT.2/4 25
        </div>
    </div>

</body>
</html>