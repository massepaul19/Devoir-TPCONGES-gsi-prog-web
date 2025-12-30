<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎮 Mini Jeu de Combat - Accueil</title>
    <link rel="stylesheet" href="static/styles/style.css">
    <style>
        .welcome-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .welcome-title {
            font-size: 4em;
            color: white;
            text-shadow: 4px 4px 8px rgba(0,0,0,0.5);
            margin-bottom: 20px;
            animation: titleFloat 3s ease-in-out infinite;
        }

        @keyframes titleFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .welcome-subtitle {
            font-size: 1.5em;
            color: rgba(255,255,255,0.9);
            text-align: center;
            margin-bottom: 50px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .mode-selection {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .mode-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            width: 350px;
            text-align: center;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .mode-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            transition: all 0.6s;
        }

        .mode-card:hover::before {
            left: 100%;
        }

        .mode-card:hover {
            transform: translateY(-15px) scale(1.05);
            box-shadow: 0 20px 50px rgba(0,0,0,0.4);
        }

        .mode-icon {
            font-size: 5em;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .mode-card:hover .mode-icon {
            animation: spin 0.8s ease-in-out;
        }

        @keyframes spin {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.2); }
            100% { transform: rotate(360deg) scale(1); }
        }

        .mode-title {
            font-size: 2em;
            color: #333;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .mode-description {
            color: #666;
            font-size: 1.1em;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .mode-btn {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.2em;
            font-weight: bold;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .mode-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .mode-card.solo .mode-btn {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.4);
        }

        .mode-card.multi .mode-btn {
            background: linear-gradient(135deg, #f44336, #d32f2f);
            box-shadow: 0 5px 15px rgba(244, 67, 54, 0.4);
        }

        .features {
            margin-top: 20px;
            text-align: left;
        }

        .feature-item {
            color: #666;
            margin: 8px 0;
            padding-left: 25px;
            position: relative;
        }

        .feature-item::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #4CAF50;
            font-weight: bold;
            font-size: 1.2em;
        }

        @media (max-width: 768px) {
            .welcome-title { font-size: 2.5em; }
            .mode-card { width: 90%; }
            .mode-selection { gap: 20px; }
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <h1 class="welcome-title">⚔️ MINI JEU DE COMBAT ⚔️</h1>
        <p class="welcome-subtitle">Choisissez votre mode de jeu</p>
        
        <div class="mode-selection">
            <!-- Mode Solo -->
            <div class="mode-card solo" onclick="window.location.href='jeu_solo.php'">
                <div class="mode-icon">🎮</div>
                <h2 class="mode-title">Mode Solo</h2>
                <p class="mode-description">
                    Créez plusieurs guerriers et faites-les combattre dans l'arène !
                </p>
                <div class="features">
                    <div class="feature-item">Créer des guerriers</div>
                    <div class="feature-item">Combats illimités</div>
                    <div class="feature-item">Pas de connexion requise</div>
                    <div class="feature-item">Parfait pour débuter</div>
                </div>
                <a href="jeu_solo.php" class="mode-btn">Jouer Solo</a>
            </div>

            <!-- Mode Multijoueur -->
            <div class="mode-card multi" onclick="window.location.href='login_multi.php'">
                <div class="mode-icon">👥</div>
                <h2 class="mode-title">Mode Multijoueur</h2>
                <p class="mode-description">
                    Affrontez d'autres joueurs en ligne avec vos guerriers !
                </p>
                <div class="features">
                    <div class="feature-item">Combats PvP</div>
                    <div class="feature-item">Classement des joueurs</div>
                    <div class="feature-item">Connexion requise</div>
                    <div class="feature-item">Défiez vos amis</div>
                </div>
                <a href="login_multi.php" class="mode-btn">Jouer Multi</a>
            </div>
        </div>
    </div>

    <script>
        // Animation des cartes au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.mode-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(50px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.8s ease-out';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });

        // Effet de particules au survol
        document.querySelectorAll('.mode-card').forEach(card => {
            card.addEventListener('mouseenter', function(e) {
                createParticles(e);
            });
        });

        function createParticles(e) {
            const particles = ['⚔️', '✨', '💫', '⭐'];
            const card = e.currentTarget;
            const rect = card.getBoundingClientRect();
            
            for(let i = 0; i < 10; i++) {
                setTimeout(() => {
                    const particle = document.createElement('div');
                    particle.textContent = particles[Math.floor(Math.random() * particles.length)];
                    particle.style.position = 'fixed';
                    particle.style.left = (rect.left + Math.random() * rect.width) + 'px';
                    particle.style.top = (rect.top + Math.random() * rect.height) + 'px';
                    particle.style.fontSize = '25px';
                    particle.style.pointerEvents = 'none';
                    particle.style.zIndex = '1000';
                    particle.style.animation = 'particleFloat 2s ease-out forwards';
                    
                    document.body.appendChild(particle);
                    
                    setTimeout(() => particle.remove(), 2000);
                }, i * 50);
            }
        }

        // Ajouter l'animation CSS
        const style = document.createElement('style');
        style.textContent = `
            @keyframes particleFloat {
                0% { 
                    transform: translateY(0) scale(0) rotate(0deg); 
                    opacity: 1; 
                }
                100% { 
                    transform: translateY(-100px) scale(1.5) rotate(360deg); 
                    opacity: 0; 
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>