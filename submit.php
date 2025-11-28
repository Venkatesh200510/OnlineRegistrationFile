<?php
$showResult = false;
$name = $email = $phone = $course = $address = "";

if (isset($_POST['fullname'])) {
    $showResult = true;
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $address = $_POST['address'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap');

        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .card {
            background: rgba(255,255,255,0.85);
            padding: 20px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            color: #333;
        }

        .input-box {
            margin-bottom: 15px;
        }

        input, select, textarea {
            width: 40vh;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #aaa;
            font-size: 15px;
            outline: none;
        }

        textarea { height: 80px; resize: none; }

        input::placeholder, textarea::placeholder {
            color: #666;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #ff4b2b;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 17px;
            cursor: pointer;
            transition: 0.2s;
            font-weight: 500;
        }

        button:hover { background: #e63e21; }

        .result p { font-size: 17px; margin-bottom: 8px; }
    </style>
</head>

<body>

<?php if (!$showResult) { ?>

<div class="card">
    <h2>Student Registration</h2>

    <form method="POST" action="">
        <div class="input-box">
            <input type="text" name="fullname" placeholder="Full Name" required>
        </div>

        <div class="input-box">
            <input type="email" name="email" placeholder="Email Address" required>
        </div>

        <div class="input-box">
            <input type="text" name="phone" placeholder="Phone Number" required>
        </div>

        <div class="input-box">
            <select name="course" required>
                <option value="" selected disabled>Select Course</option>
                <option value="BCA">BCA</option>
                <option value="BE">BE</option>
                <option value="BSc">BSc</option>
                <option value="BCom">BCom</option>
            </select>
        </div>

        <div class="input-box">
            <textarea name="address" placeholder="Enter Address"></textarea>
        </div>

        <button type="submit">Register</button>
    </form>
</div>

<?php } else { ?>

<div class="card result">
    <h2>Registration Successful 🎉</h2>
    <p><b>Name:</b> <?php echo htmlspecialchars($name); ?></p>
    <p><b>Email:</b> <?php echo htmlspecialchars($email); ?></p>
    <p><b>Phone:</b> <?php echo htmlspecialchars($phone); ?></p>
    <p><b>Course:</b> <?php echo htmlspecialchars($course); ?></p>
    <p><b>Address:</b> <?php echo htmlspecialchars($address); ?></p>

    <button onclick="window.location.href=''">Back</button>
</div>

<?php } ?>

</body>
</html>
