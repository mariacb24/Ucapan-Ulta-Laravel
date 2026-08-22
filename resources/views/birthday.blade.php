<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Birthday {{ $name }}! 🎂✨</title>
    <link href="https://fonts.googleapis.com/css2?family=Sacramento&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #ffe6eb 0%, #def3f8 100%);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            position: relative;
        }

        .card-container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            padding: 40px 30px;
            max-width: 450px;
            width: 90%;
            text-align: center;
            box-shadow: 0 10px 30px rgba(255, 105, 180, 0.2);
            border: 2px solid #ffb6c1;
            z-index: 10;
            transition: transform 0.3s ease;
        }

        .card-container:hover {
            transform: translateY(-5px);
        }

        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid #ff4d6d;
            margin: 0 auto 15px;
            font-size: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff0f3;
            animation: pulse 2s infinite;
        }

        h1 {
            font-family: 'Sacramento', cursive;
            color: #ff4d6d;
            font-size: 2.8rem;
            margin-bottom: 5px;
        }

        h2 {
            color: #555;
            font-size: 1rem;
            margin-bottom: 20px;
            font-weight: 400;
        }

        .btn-open {
            background: linear-gradient(45deg, #ff4d6d, #ff85a1);
            color: white;
            border: none;
            padding: 12px 28px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 30px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(255, 77, 109, 0.4);
            transition: all 0.3s ease;
        }

        .btn-open:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(255, 77, 109, 0.6);
        }

        .secret-message {
            display: none;
            margin-top: 25px;
            padding: 20px;
            background: #fff0f3;
            border-radius: 16px;
            border: 1px dashed #ff758f;
            color: #4a4a4a;
            font-size: 0.95rem;
            line-height: 1.6;
            animation: fadeIn 1s ease forwards;
        }

        .floating-item {
            position: absolute;
            pointer-events: none;
            animation: floatUp 6s linear infinite;
            font-size: 24px;
            opacity: 0.8;
        }

        @keyframes floatUp {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(-10vh) rotate(360deg);
                opacity: 0;
            }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.08); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .music-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: white;
            border: 2px solid #ff4d6d;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            z-index: 20;
        }
    </style>
</head>
<body>

    <audio id="bg-music" loop>
        <source src="https://cdn.pixabay.com/download/audio/2022/05/27/audio_1808fbf07a.mp3?filename=happy-birthday-113824.mp3" type="audio/mpeg">
    </audio>

    <button class="music-btn" onclick="toggleMusic()" id="music-toggle">🎵</button>

    <div class="card-container">
        <div class="avatar">👑</div>
        <h1>Happy Birthday!</h1>
        <h2>Spesial Untuk <b>{{ $name }}</b> 💕</h2>

        <button class="btn-open" onclick="openSurprise()">Buka Kejutan 🎁</button>

        <div class="secret-message" id="message-box">
            <p>{{ $message }}</p>
            <br>
            <p style="font-weight: bold; color: #ff4d6d;">Dengan cinta & peluk hangat, ❤️</p>
        </div>
    </div>

    <script>
        const emojis = ['🌸', '🌹', '💖', '✨', '💐', '💕', '🌷', '🎂'];

        function createFloatingItem() {
            const item = document.createElement('div');
            item.classList.add('floating-item');
            item.innerText = emojis[Math.floor(Math.random() * emojis.length)];
            item.style.left = Math.random() * 100 + 'vw';
            item.style.animationDuration = (Math.random() * 3 + 4) + 's';
            item.style.fontSize = (Math.random() * 15 + 20) + 'px';
            document.body.appendChild(item);

            setTimeout(() => {
                item.remove();
            }, 6000);
        }

        setInterval(createFloatingItem, 400);

        document.addEventListener('click', function(e) {
            if(e.target.tagName === 'BUTTON') return;

            const spawn = document.createElement('div');
            spawn.innerText = emojis[Math.floor(Math.random() * emojis.length)];
            spawn.style.position = 'fixed';
            spawn.style.left = e.clientX + 'px';
            spawn.style.top = e.clientY + 'px';
            spawn.style.fontSize = '30px';
            spawn.style.pointerEvents = 'none';
            spawn.style.transition = 'all 1s ease-out';
            spawn.style.zIndex = '100';
            document.body.appendChild(spawn);

            setTimeout(() => {
                spawn.style.transform = 'translateY(-80px) scale(1.5)';
                spawn.style.opacity = '0';
            }, 50);

            setTimeout(() => {
                spawn.remove();
            }, 1000);
        });

        function openSurprise() {
            const msgBox = document.getElementById('message-box');
            msgBox.style.display = 'block';

            const music = document.getElementById('bg-music');
            music.play();
            document.getElementById('music-toggle').innerText = '🔊';

            for(let i = 0; i < 15; i++) {
                setTimeout(createFloatingItem, i * 50);
            }
        }

        function toggleMusic() {
            const music = document.getElementById('bg-music');
            const btn = document.getElementById('music-toggle');
            if (music.paused) {
                music.play();
                btn.innerText = '🔊';
            } else {
                music.pause();
                btn.innerText = '🔇';
            }
        }
    </script>
</body>
</html>
