// Animation au chargement
document.addEventListener('DOMContentLoaded', function() {
    console.log('🎮 Jeu de combat chargé !');
    
    // Animation des guerriers
    animateGuerriers();
    
    // Gestion du combat
    initCombatSystem();
    
    // Effets sonores (simulation)
    initSoundEffects();
});

// Animation d'apparition des guerriers
function animateGuerriers() {
    const guerriers = document.querySelectorAll('.guerrier');
    
    guerriers.forEach((guerrier, index) => {
        guerrier.style.opacity = '0';
        guerrier.style.transform = 'translateY(50px)';
        
        setTimeout(() => {
            guerrier.style.transition = 'all 0.6s ease-out';
            guerrier.style.opacity = '1';
            guerrier.style.transform = 'translateY(0)';
        }, index * 100);
    });
}

// Système de combat avec effets visuels
function initCombatSystem() {
    const combatForm = document.querySelector('form[action*="combattre"], form button[name="combattre"]');
    
    if(combatForm) {
        const form = combatForm.closest('form');
        form.addEventListener('submit', function(e) {
            // Animation de combat
            showCombatAnimation();
        });
    }
}

// Animation de combat
function showCombatAnimation() {
    const attaquantSelect = document.querySelector('select[name="attaquant"]');
    const defenseurSelect = document.querySelector('select[name="defenseur"]');
    
    if(attaquantSelect && defenseurSelect) {
        const attaquantNom = attaquantSelect.value;
        const defenseurNom = defenseurSelect.value;
        
        // Trouver les cartes de guerriers
        const guerriers = document.querySelectorAll('.guerrier');
        let attaquantCard = null;
        let defenseurCard = null;
        
        guerriers.forEach(g => {
            const nom = g.querySelector('h3').textContent.replace('⚔️ ', '').trim();
            if(nom === attaquantNom) attaquantCard = g;
            if(nom === defenseurNom) defenseurCard = g;
        });
        
        // Animation de l'attaquant
        if(attaquantCard) {
            attaquantCard.style.transition = 'all 0.3s';
            attaquantCard.style.transform = 'scale(1.2) rotate(5deg)';
            attaquantCard.style.borderColor = '#f44336';
            
            setTimeout(() => {
                attaquantCard.style.transform = 'scale(1) rotate(0deg)';
                attaquantCard.style.borderColor = '#333';
            }, 500);
        }
        
        // Animation du défenseur
        if(defenseurCard) {
            setTimeout(() => {
                defenseurCard.classList.add('combat-active');
                createHitEffect(defenseurCard);
                
                setTimeout(() => {
                    defenseurCard.classList.remove('combat-active');
                }, 500);
            }, 300);
        }
    }
}

// Créer un effet visuel de coup
function createHitEffect(element) {
    const rect = element.getBoundingClientRect();
    const x = rect.left + rect.width / 2;
    const y = rect.top + rect.height / 2;
    
    const effects = ['💥', '⚡', '💫', '✨'];
    const effect = effects[Math.floor(Math.random() * effects.length)];
    
    const hitDiv = document.createElement('div');
    hitDiv.className = 'hit-effect';
    hitDiv.textContent = effect;
    hitDiv.style.left = x + 'px';
    hitDiv.style.top = y + 'px';
    
    document.body.appendChild(hitDiv);
    
    setTimeout(() => {
        hitDiv.remove();
    }, 1000);
}

// Effets sonores (simulation visuelle)
function initSoundEffects() {
    const buttons = document.querySelectorAll('button');
    
    buttons.forEach(btn => {
        btn.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 100);
        });
    });
}

// Animation de la barre de vie
function animateHealthBar() {
    const barresVie = document.querySelectorAll('.vie');
    
    barresVie.forEach(barre => {
        const width = barre.style.width;
        barre.style.width = '0%';
        
        setTimeout(() => {
            barre.style.width = width;
        }, 100);
    });
}

// Appeler l'animation des barres de vie au chargement
setTimeout(animateHealthBar, 500);

// Effet de particules au survol des guerriers
document.addEventListener('DOMContentLoaded', function() {
    const guerriers = document.querySelectorAll('.guerrier');
    
    guerriers.forEach(guerrier => {
        guerrier.addEventListener('mouseenter', function() {
            createSparkles(this);
        });
    });
});

function createSparkles(element) {
    const sparkles = ['✨', '⭐', '💫'];
    const rect = element.getBoundingClientRect();
    
    for(let i = 0; i < 5; i++) {
        setTimeout(() => {
            const sparkle = document.createElement('div');
            sparkle.textContent = sparkles[Math.floor(Math.random() * sparkles.length)];
            sparkle.style.position = 'fixed';
            sparkle.style.left = (rect.left + Math.random() * rect.width) + 'px';
            sparkle.style.top = (rect.top + Math.random() * rect.height) + 'px';
            sparkle.style.fontSize = '20px';
            sparkle.style.pointerEvents = 'none';
            sparkle.style.zIndex = '1000';
            sparkle.style.animation = 'sparkleAnim 1s ease-out forwards';
            
            document.body.appendChild(sparkle);
            
            setTimeout(() => sparkle.remove(), 1000);
        }, i * 50);
    }
}

// Ajouter l'animation sparkle
const style = document.createElement('style');
style.textContent = `
    @keyframes sparkleAnim {
        0% { transform: translateY(0) scale(0); opacity: 1; }
        100% { transform: translateY(-50px) scale(1); opacity: 0; }
    }
`;
document.head.appendChild(style);