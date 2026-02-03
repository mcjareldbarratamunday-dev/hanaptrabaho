<?php
session_start();

$username_admin = "admin";
$password_admin = "1234";
$show_monkey = false;

if (isset($_POST['login'])) {
    if ($_POST['user'] == $username_admin && $_POST['pass'] == $password_admin) {
        $_SESSION['authenticated'] = true;
        $show_monkey = true; 
    } else {
        $error = "ACCESS DENIED: INVALID CREDENTIALS";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>System Login | Radius Scanner</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap');
        
        body {
            background: #050505;
            height: 100vh; display: flex; justify-content: center; align-items: center;
            font-family: 'Orbitron', sans-serif; color: #00eeff; margin: 0; overflow: hidden;
        }

        /* --- MONKEY OVERLAY (FULL SCREEN) --- */
        #monkey-overlay {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background: #000; z-index: 9999; display: flex; flex-direction: column;
            justify-content: center; align-items: center;
        }

        #monkey-overlay img {
            max-height: 85vh; /* Halos sakop na buong screen */
            max-width: 90vw;
            border: 8px solid #00eeff;
            box-shadow: 0 0 100px rgba(0, 238, 255, 0.5);
            object-fit: contain; /* Para hindi ma-stretch ang image */
            animation: shake 0.5s infinite; /* Maangas na shake effect */
        }

        @keyframes shake {
            0% { transform: translate(1px, 1px) rotate(0deg); }
            10% { transform: translate(-1px, -2px) rotate(-1deg); }
            30% { transform: translate(3px, 2px) rotate(0deg); }
            50% { transform: translate(-1px, 2px) rotate(1deg); }
            100% { transform: translate(1px, -2px) rotate(-1deg); }
        }

        .loading-bar-container {
            width: 50%; height: 10px; background: #111; border: 1px solid #00eeff;
            margin-top: 30px; border-radius: 5px; overflow: hidden;
        }

        .loading-bar {
            width: 0%; height: 100%; background: #00eeff;
            box-shadow: 0 0 20px #00eeff;
            animation: fillBar 7s linear forwards; /* 7 Seconds duration */
        }

        @keyframes fillBar {
            to { width: 100%; }
        }

        /* --- LOGIN BOX STYLE --- */
        .login-box {
            background: rgba(255, 255, 255, 0.03);
            padding: 40px; border-radius: 15px; border: 1px solid #00eeff;
            box-shadow: 0 0 20px rgba(0, 238, 255, 0.2); text-align: center; width: 320px;
        }
        input {
            width: 100%; padding: 12px; margin: 10px 0;
            background: #000; border: 1px solid #333; color: #fff;
            border-radius: 5px; outline: none; font-family: 'Orbitron';
        }
        button {
            width: 100%; padding: 12px; background: #00eeff; border: none;
            color: #000; font-weight: bold; cursor: pointer; border-radius: 5px;
            font-family: 'Orbitron'; text-transform: uppercase;
        }
    </style>
</head>
<body>

<?php if ($show_monkey): ?>
    <div id="monkey-overlay">
        <img src="monkey.jpg" alt="MONKEY_SYSTEM_OVERRIDE">
        
        <div style="margin-top: 20px; font-size: 20px; color: #00eeff;">SYSTEM OVERRIDE BY MONKEY.EXE</div>
        
        <div class="loading-bar-container">
            <div class="loading-bar"></div>
        </div>

        <script>
            // 7000ms = 7 Seconds bago lumipat sa calculator
            setTimeout(function(){
                window.location.href = "calculator.php";
            }, 7000);
        </script>
    </div>
<?php endif; ?>

<div class="login-box">
    <h3 style="margin-bottom: 20px;">CORE ACCESS</h3>
    <form method="POST">
        <input type="text" name="user" placeholder="USER_ID" required>
        <input type="password" name="pass" placeholder="PASS_CODE" required>
        <button type="submit" name="login">EXECUTE</button>
    </form>
    <?php if(isset($error)) echo "<p style='color:#ff0055; font-size:10px; margin-top:10px;'>$error</p>"; ?>
</div>

</body>
</html>