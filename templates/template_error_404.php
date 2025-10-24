<!-- <html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? "" ?></title>
</head>
<body>
    <h1>Erreur 404 la ressource n'existe pas !!!</h1>
</body>
</html> -->

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Les Sardines 🎶</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        body {
            background-color: #000;
            color: #fff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
            position: relative;
        }

        /* Fond animé */
        body::before {
            content: "";
            background: url("https://media1.tenor.com/m/ye189ndlDpkAAAAC/patrick-sebastien-bravo.gif") center/cover no-repeat;
            position: absolute;
            inset: 0;
            opacity: 0.3;
            z-index: 0;
        }

        h1 {
            font-size: clamp(6rem, 10vw, 10rem);
            font-weight: 900;
            position: relative;
            z-index: 1;
        }

        p {
            font-size: 1.5rem;
            margin: 1rem 0 2rem;
            opacity: 0.9;
            z-index: 1;
            animation: pulse 2s infinite;
        }

        /* Effet glitch sur le 404 */
        .glitch {
            position: relative;
            color: white;
        }

        .glitch::before,
        .glitch::after {
            content: attr(data-text);
            position: absolute;
            left: 0;
        }

        .glitch::before {
            animation: glitchTop 1s infinite;
            color: #f00;
            z-index: -1;
        }

        .glitch::after {
            animation: glitchBottom 1s infinite;
            color: #0ff;
            z-index: -2;
        }

        @keyframes glitchTop {
            0% {
                clip-path: inset(0 0 80% 0);
                transform: translate(-2px, -2px);
            }

            50% {
                clip-path: inset(0 0 60% 0);
                transform: translate(2px, 2px);
            }

            100% {
                clip-path: inset(0 0 80% 0);
                transform: translate(-2px, -2px);
            }
        }

        @keyframes glitchBottom {
            0% {
                clip-path: inset(20% 0 0 0);
                transform: translate(2px, 2px);
            }

            50% {
                clip-path: inset(40% 0 0 0);
                transform: translate(-2px, -2px);
            }

            100% {
                clip-path: inset(20% 0 0 0);
                transform: translate(2px, 2px);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 0.8;
            }

            50% {
                opacity: 1;
            }
        }

        /* Boutons */
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            background-color: #f00;
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: transform 0.2s ease, background-color 0.2s ease;
            position: relative;
            z-index: 1;
        }

        .btn:hover {
            background-color: #ff3333;
            transform: scale(1.05);
        }

        .btn-secondary {
            background-color: #ffcc00;
            color: black;
        }

        .btn-secondary:hover {
            background-color: #ffd633;
        }

        /* Wiggle */
        @keyframes wiggle {

            0%,
            100% {
                transform: translateX(0) rotate(0);
            }

            25% {
                transform: translateX(-8px) rotate(-5deg);
            }

            50% {
                transform: translateX(8px) rotate(5deg);
            }

            75% {
                transform: translateX(-4px) rotate(0deg);
            }
        }

        .animate-wiggle {
            animation: wiggle 0.8s infinite;
        }

        footer {
            position: absolute;
            bottom: 1rem;
            font-size: 0.8rem;
            opacity: 0.7;
        }
    </style>
</head>

<body>
    <h1 class="glitch" data-text="404">404</h1>
    <p>🎶 Les sardines, les sardines... 🎶</p>

    <div class="buttons">
        <a href="/" class="btn animate-wiggle">🏠 Retour à l’accueil</a>
        <button id="muteBtn" class="btn btn-secondary">🔇 Mute</button>
    </div>

    <audio id="audio" autoplay loop>
        <source src="/public/audio/les_sardines.mp3" type="audio/mpeg">
        Ton navigateur ne supporte pas l’audio 😢
    </audio>

    <footer>
        &copy; <?= date("Y") ?> - Chocoblast Inc. 🍫
    </footer>

    <script>
        const audio = document.getElementById('audio');
        const muteBtn = document.getElementById('muteBtn');
        let isMuted = true;

        audio.muted = isMuted;

        muteBtn.addEventListener('click', () => {
            isMuted = !isMuted;
            audio.muted = isMuted;
            muteBtn.textContent = isMuted ? "🔇 Mute" : "🔊 Unmute";
        });

        // Tentative de lecture automatique
        audio.play().catch(() => console.warn("Autoplay bloqué par le navigateur 🚫"));
    </script>
</body>

</html>