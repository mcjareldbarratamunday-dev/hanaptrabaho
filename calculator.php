<?php
session_start();
if (!isset($_SESSION['authenticated'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Radius Scanner Pro | Authorized Access</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Press+Start+2P&display=swap');

        body {
            height: 100vh; display: flex; justify-content: center; align-items: center;
            background: #0a0a0a; font-family: 'Orbitron', sans-serif; color: #fff; margin: 0;
            overflow: hidden;
        }

        /* Scanline Effect */
        body::before {
            content: " "; display: block; position: absolute; top: 0; left: 0; bottom: 0; right: 0;
            background: linear-gradient(rgba(18, 16, 16, 0) 50%, rgba(0, 0, 0, 0.25) 50%), linear-gradient(90deg, rgba(255, 0, 0, 0.06), rgba(0, 255, 0, 0.02), rgba(0, 0, 255, 0.06));
            z-index: 2; background-size: 100% 2px, 3px 100%; pointer-events: none;
        }

        .card {
            background: rgba(10, 10, 10, 0.9); padding: 40px; border-radius: 5px;
            border: 1px solid #00eeff; box-shadow: 0 0 20px #00eeff;
            width: 450px; text-align: center; position: relative; z-index: 3;
        }

        input {
            width: 100%; padding: 15px; margin: 20px 0; background: #000;
            border: 1px solid #00eeff; color: #00eeff; font-family: 'Orbitron';
            font-size: 1.2rem; text-align: center; outline: none;
        }

        .btn-calc {
            background: #00eeff; color: #000; border: none; padding: 15px;
            font-weight: bold; cursor: pointer; width: 100%; font-family: 'Orbitron';
            transition: 0.3s;
        }

        .btn-calc:hover { background: #fff; box-shadow: 0 0 30px #fff; }

        .secret-btn {
            position: absolute; top: 10px; right: 10px; background: none;
            border: 1px solid #333; color: #333; font-size: 8px; cursor: pointer;
            padding: 5px; border-radius: 3px;
        }
        .secret-btn:hover { color: #ff0055; border-color: #ff0055; }

        /* Glitch Overlay */
        #glitch-screen {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: #000; z-index: 100; justify-content: center; align-items: center;
            flex-direction: column;
        }

        .glitch-text {
            font-family: 'Press Start 2P', cursive; font-size: 3rem; color: #ff0055;
            text-shadow: 3px 3px #00eeff; animation: glitch-anim 0.2s infinite;
        }

        @keyframes glitch-anim {
            0% { transform: translate(2px, -2px); }
            50% { transform: translate(-2px, 2px); color: #00eeff; }
            100% { transform: translate(1px, 1px); }
        }

        .close-glitch { margin-top: 50px; color: #fff; cursor: pointer; font-size: 10px; border: 1px solid #fff; padding: 10px; }
        
        pre {
            font-family: monospace;
            color: #ff0055;
            line-height: 1;
            font-size: 14px;
            text-shadow: 0 0 10px #ff0055;
            animation: glitch-anim 0.1s infinite;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div id="glitch-screen">
    <pre>
          _.._
        .'    '.
       /   __   \
    ,  |   |  |   |  ,
    \._|   |  |   |_./
     \  |  |  |  |  /
      |            |
      |            |
      |            |
      |            |
    </pre>
    <div class="glitch-text">F*CK YOU!</div>
    <p style="color: #444; margin-top: 20px;">(FOR EDUCATIONAL PURPOSES ONLY)</p>
    <div class="close-glitch" onclick="toggleSecret()">[ REBOOT SYSTEM ]</div>
</div>

<div class="card">
    <button class="secret-btn" onclick="toggleSecret()">SYS_INFO_v1.0.4</button>
    
    <h2 style="letter-spacing: 5px;">RADIUS SCANNER</h2>
    <p style="font-size: 10px; color: #555;">v3.0 QUANTUM ENGINE</p>
    
    <form method="POST">
        <input type="number" step="any" name="area" placeholder="INPUT AREA" required>
        <button type="submit" name="compute" class="btn-calc">RUN COMPUTATION</button>
    </form>

    <?php
    if (isset($_POST['compute'])) {
        define("PI_VAL", pi());
        $area = $_POST['area'];
        $radius = sqrt($area / PI_VAL);
        $rounded = round($radius, 2);

        echo "<div style='margin-top:20px; border: 1px solid #00eeff; padding: 10px; background: rgba(0,238,255,0.1);'>";
        echo "<span style='color: #00eeff; font-size: 12px;'>RESULT FOUND:</span><br>";
        echo "<span style='font-size: 28px; color: #fff;'>$rounded units</span>";
        echo "</div>";
    }
    ?>

    <form method="POST" style="margin-top: 20px;">
        <button type="submit" name="logout" style="background:none; border:none; color:#333; cursor:pointer; font-family:'Orbitron'; font-size:10px;">[ LOGOUT ]</button>
    </form>
</div>

<script>
    function toggleSecret() {
        var screen = document.getElementById('glitch-screen');
        if (screen.style.display === 'flex') {
            screen.style.display = 'none';
        } else {
            screen.style.display = 'flex';
        }
    }
</script>

</body>
</html>