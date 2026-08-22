<!DOCTYPE html>
<html>
<head>
    <title>4PS Calculator</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #e6f2ff;
            font-family: Tahoma, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 350px;
        }
        h2 {
            text-align: center;
            color: #003366;
            margin-bottom: 20px;
            border-bottom: 3px solid #ffcc00;
            padding-bottom: 10px;
        }
        .input-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        input:focus, select:focus {
            border-color: #003366;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #003366;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #004488;
        }
        .message-box {
            background: #fff3cd;
            border: 3px solid #ffcc00;
            padding: 30px 15px;
            margin-top: 20px;
            border-radius: 5px;
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #856404;
        }
        .message-box small {
            display: block;
            font-size: 14px;
            margin-top: 5px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🇵🇭 4PS CALCULATOR</h2>
        
        <form method="POST">
            <div class="input-group">
                <label>First Number</label>
                <input type="number" name="num1" step="any" value="<?php echo isset($_POST['num1']) ? $_POST['num1'] : ''; ?>" required>
            </div>
            
            <div class="input-group">
                <label>Operator</label>
                <select name="operator">
                    <option value="add" <?php echo (isset($_POST['operator']) && $_POST['operator'] == 'add') ? 'selected' : ''; ?>>+ Addition</option>
                    <option value="subtract" <?php echo (isset($_POST['operator']) && $_POST['operator'] == 'subtract') ? 'selected' : ''; ?>>- Subtraction</option>
                    <option value="multiply" <?php echo (isset($_POST['operator']) && $_POST['operator'] == 'multiply') ? 'selected' : ''; ?>>× Multiplication</option>
                    <option value="divide" <?php echo (isset($_POST['operator']) && $_POST['operator'] == 'divide') ? 'selected' : ''; ?>>÷ Division</option>
                </select>
            </div>
            
            <div class="input-group">
                <label>Second Number</label>
                <input type="number" name="num2" step="any" value="<?php echo isset($_POST['num2']) ? $_POST['num2'] : ''; ?>" required>
            </div>
            
            <button type="submit" name="calculate">CALCULATE NOW</button>
        </form>

        <?php
        if (isset($_POST['calculate'])) {
            // Show ONLY the 4PS message, no computation result
            echo '<div class="message-box">';
            echo ' DIDTO SA 4PS PAG CALCULATE DOL! ';
            echo '<small>AHAAHHAHAHAHAHAHH!</small>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>