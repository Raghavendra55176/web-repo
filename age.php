<!DOCTYPE html>
<html>
<head>
    <title>Age Calculator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .calculator {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
            width: 350px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label, input {
            width: 100%;
            display: block;
            margin-bottom: 10px;
        }
        input {
            padding: 8px;
            font-size: 16px;
        }
        button {
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
            cursor: pointer;
            border-radius: 5px;
        }
        .result {
            margin-top: 20px;
            font-weight: bold;
            color: #333;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <h2>Age Calculator</h2>
        <form method="post">
            <label for="dob">Enter your Date of Birth:</label>
            <input type="date" name="dob" id="dob" required>
            <button type="submit">Calculate Age</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $dob = $_POST["dob"];

            if ($dob) {
                $birthDate = new DateTime($dob);
                $today = new DateTime();

                if ($birthDate > $today) {
                    echo "<div class='result'>⚠️ Date of birth cannot be in the future.</div>";
                } else {
                    $interval = $today->diff($birthDate);
                    $years = $interval->y;
                    $months = $interval->m;
                    $days = $interval->d;

                    $totalDays = $birthDate->diff($today)->days;
                    $totalHours = $totalDays * 24;

                    echo "<div class='result'>";
                    echo "🎉 You are <strong>$years years</strong>, <strong>$months months</strong>, and <strong>$days days</strong> old.<br><br>";
                    echo "🗓️ That's <strong>$totalDays</strong> days or <strong>$totalHours</strong> hours.";
                    echo "</div>";
                }
            } else {
                echo "<div class='result'>⚠️ Please enter a valid date.</div>";
            }
        }
        ?>
    </div>
</body>
</html>
