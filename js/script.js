// Gooey Nav
const navContainer = document.querySelector('.nav-container');
if (navContainer) {
    const blob = navContainer.querySelector('.gooey-blob');
    const navItems = navContainer.querySelectorAll('.nav-item');

    function positionBlob(el) {
        if (!el || !blob) return;
        blob.style.width = `${el.offsetWidth}px`;
        blob.style.height = `${el.offsetHeight}px`;
        blob.style.left = `${el.offsetLeft}px`;
        blob.style.top = `${el.offsetTop}px`;
    }

    navItems.forEach(item => {
        item.addEventListener('mouseenter', () => {
            positionBlob(item);
        });
    });

    setTimeout(() => {
        positionBlob(navItems[0]);
    }, 100);

    window.addEventListener('resize', () => {
        const activeItem = navContainer.querySelector('.nav-item');
        if(activeItem) {
            positionBlob(activeItem);
        }
    });
}

// Text Pressure Effect
const pressureText = document.getElementById('pressure-text');
if (pressureText) {
    pressureText.addEventListener('mousemove', (e) => {
        const letters = pressureText.querySelectorAll('span');
        letters.forEach(letter => {
            const rect = letter.getBoundingClientRect();
            const dx = e.clientX - (rect.left + rect.width / 2);
            const dy = e.clientY - (rect.top + rect.height / 2);
            const distance = Math.sqrt(dx * dx + dy * dy);

            const maxDist = 150;
            const scale = Math.max(0.6, 1 - (maxDist - distance) / maxDist);

            letter.style.transform = `scale(${Math.min(scale, 1)})`;
        });
    });

    pressureText.addEventListener('mouseleave', () => {
        const letters = pressureText.querySelectorAll('span');
        letters.forEach(letter => {
            letter.style.transform = 'scale(1)';
        });
    });
}

// Click Spark Animation
document.querySelectorAll('.click-spark-button').forEach(button => {
    button.addEventListener('click', (e) => {
        const { clientX, clientY } = e;
        const sparkCount = 20;
        for (let i = 0; i < sparkCount; i++) {
            const spark = document.createElement('div');
            spark.classList.add('spark');
            document.body.appendChild(spark);

            const size = Math.random() * 8 + 4;
            spark.style.width = `${size}px`;
            spark.style.height = `${size}px`;
            spark.style.left = `${clientX - size / 2}px`;
            spark.style.top = `${clientY - size / 2}px`;

            const angle = Math.random() * 2 * Math.PI;
            const distance = Math.random() * 60 + 40;
            const tx = Math.cos(angle) * distance;
            const ty = Math.sin(angle) * distance;

            spark.style.setProperty('--tx', `${tx}px`);
            spark.style.setProperty('--ty', `${ty}px`);

            spark.addEventListener('animationend', () => {
                spark.remove();
            });
        }
    });
});

// Dock Effect
document.querySelectorAll('.dock').forEach(dock => {
    const dockItems = dock.querySelectorAll('.dock-item');
    if (!dockItems.length) return;

    dock.addEventListener('mousemove', (e) => {
        const dockRect = dock.getBoundingClientRect();
        const mouseX = e.clientX - dockRect.left;

        dockItems.forEach(item => {
            const itemRect = item.getBoundingClientRect();
            const itemCenterX = (itemRect.left - dockRect.left) + itemRect.width / 2;

            const distance = Math.abs(mouseX - itemCenterX);
            const maxDist = 100; // Smaller range for smaller docks

            if (distance < maxDist) {
                const scale = 1 + (1 - distance / maxDist) * 0.6;
                const translateY = (1 - distance / maxDist) * -10;
                item.style.transform = `translateY(${translateY}px) scale(${scale})`;
            } else {
                item.style.transform = 'translateY(0) scale(1)';
            }
        });
    });

    dock.addEventListener('mouseleave', () => {
        dockItems.forEach(item => {
            item.style.transform = 'translateY(0) scale(1)';
        });
    });
});

// Ribbons Follower
const ribbonsFollower = document.getElementById('ribbons-follower');
if (ribbonsFollower) {
    const colors = ['#fb7185', '#a78bfa', '#60a5fa', '#4ade80', '#facc15'];
    let lastX = 0;
    let lastY = 0;

    window.addEventListener('mousemove', (e) => {
        const { clientX, clientY } = e;

        if (Math.abs(clientX - lastX) < 15 && Math.abs(clientY - lastY) < 15) {
            return;
        }

        lastX = clientX;
        lastY = clientY;

        const ribbon = document.createElement('div');
        ribbon.classList.add('ribbon');
        ribbon.style.left = `${clientX - 5}px`;
        ribbon.style.top = `${clientY - 5}px`;
        ribbon.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];

        ribbonsFollower.appendChild(ribbon);

        setTimeout(() => {
            const angle = Math.random() * 2 * Math.PI;
            const distance = Math.random() * 80 + 20;
            const tx = Math.cos(angle) * distance;
            const ty = Math.sin(angle) * distance;
            ribbon.style.transform = `translate(${tx}px, ${ty}px) scale(0.5)`;
            ribbon.style.opacity = '0';
        }, 10);

        setTimeout(() => {
            if (ribbon.parentNode) {
                ribbon.parentNode.removeChild(ribbon);
            }
        }, 1000);
    });
}

// Threading Effects Background
const canvas = document.getElementById('threading-background');
if (canvas) {
    const ctx = canvas.getContext('2d');
    let width, height, particles;

    function init() {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
        particles = [];
        const particleCount = Math.floor(width * height / 20000);
        for (let i = 0; i < particleCount; i++) {
            particles.push({
                x: Math.random() * width,
                y: Math.random() * height,
                vx: (Math.random() - 0.5) * 0.3,
                vy: (Math.random() - 0.5) * 0.3,
            });
        }
    }

    function animate() {
        ctx.clearRect(0, 0, width, height);

        particles.forEach(p1 => {
            p1.x += p1.vx;
            p1.y += p1.vy;

            if (p1.x < 0 || p1.x > width) p1.vx *= -1;
            if (p1.y < 0 || p1.y > height) p1.vy *= -1;

            particles.forEach(p2 => {
                if (p1 === p2) return;
                const dx = p1.x - p2.x;
                const dy = p1.y - p2.y;
                const dist = Math.sqrt(dx * dx + dy * dy);

                if (dist < 120) {
                    ctx.beginPath();
                    ctx.moveTo(p1.x, p1.y);
                    ctx.lineTo(p2.x, p2.y);
                    ctx.strokeStyle = `rgba(100, 116, 139, ${1 - dist / 120})`;
                    ctx.lineWidth = 0.3;
                    ctx.stroke();
                }
            });
        });

        requestAnimationFrame(animate);
    }

    init();
    animate();

    let resizeTimeout;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(init, 200);
    });
}
