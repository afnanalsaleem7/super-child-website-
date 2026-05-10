<?php
// Start the session (if needed)
session_start();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل</title>
    <link rel="stylesheet" href="register_style.css">
</head>
<body>
    <header>
        <h1>تسجيل</h1>
    </header>

    <main>
        <div class="form-container">
            <?php
            // Check if the form has been submitted
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // Capture and sanitize form data
                $name = htmlspecialchars($_POST['name']);
                $email = htmlspecialchars($_POST['email']);
                $phone = htmlspecialchars($_POST['phone']);
                $club = htmlspecialchars($_POST['club']);

                // Display a confirmation message
                echo "<h2>تم التسجيل بنجاح!</h2>";
                echo "<p>الاسم: $name</p>";
                echo "<p>البريد الإلكتروني: $email</p>";
                echo "<p>رقم الهاتف: $phone</p>";
                echo "<p>النادي المختار: $club</p>";
            } else {
                // Display the registration form
                ?>
                <form id="registrationForm" method="post" action="">
                    <label for="name">الاسم:</label>
                    <input type="text" id="name" name="name" required>

                    <label for="email">البريد الإلكتروني:</label>
                    <input type="email" id="email" name="email" required>

                    <label for="phone">رقم الهاتف:</label>
                    <input type="tel" id="phone" name="phone" required>

                    <label for="club">اختر النادي:</label>
                    <select id="club" name="club" required>
                        <option value="art">نادي الرسم</option>
                        <option value="martialArts">نادي ركوب الخيل</option>
                        <option value="interactive">نادي الباليه</option>
                        <option value="science">نادي كرة القدم</option>
                        <option value="reading">نادي السباحه</option>
                    </select>

                    <button type="submit">تسجيل</button>
                </form>
                <?php                        
            }
            ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 نادي الأطفال</p>
    </footer>
</body>
</html>
