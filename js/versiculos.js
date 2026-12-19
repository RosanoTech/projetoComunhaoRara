// =========================================================
// VERSÍCULOS ROTATIVOS COM FADE
// =========================================================

const versiculos = [
  "“Ele cura os de coração quebrantado...” – Salmos 147:3",
  "“O Senhor é o meu pastor e nada me faltará.” – Salmos 23:1",
  "“Jesus Cristo é o mesmo ontem, hoje e para sempre.” – Hebreus 13:8"
];

let vIndex = 0;
const versiculoEl = document.getElementById("versiculo");

function mudarVersiculo() {
  versiculoEl.style.opacity = 0;

  setTimeout(() => {
    versiculoEl.textContent = versiculos[vIndex];
    versiculoEl.style.opacity = 1;
    vIndex = (vIndex + 1) % versiculos.length;
  }, 500);
}

setInterval(mudarVersiculo, 6000);
mudarVersiculo();

// =========================================================
// EFEITO PARTÍCULAS FOGO
// =========================================================

const canvas = document.getElementById("fireCanvas");
const ctx = canvas.getContext("2d");

function resizeCanvas() {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
}

window.addEventListener("resize", resizeCanvas);
resizeCanvas();

let particles = [];

function createParticle() {
  const x = Math.random() * canvas.width;
  const y = canvas.height;
  const size = Math.random() * 5 + 2;
  const speedY = Math.random() * 1.5 + 0.5;
  const alpha = 1;

  particles.push({ x, y, size, speedY, alpha });
}

function updateParticles() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);

  for (let i = 0; i < particles.length; i++) {
    const p = particles[i];

    p.y -= p.speedY;
    p.alpha -= 0.008;

    ctx.fillStyle = `rgba(255, ${Math.floor(Math.random() * 150)}, 0, ${p.alpha})`;
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
    ctx.fill();

    if (p.alpha <= 0) {
      particles.splice(i, 1);
      i--;
    }
  }
}

function animate() {
  createParticle();
  updateParticles();
  requestAnimationFrame(animate);
}

animate();