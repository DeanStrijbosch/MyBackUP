const canvas = document.getElementById("arena");
const ctx = canvas.getContext("2d");

const W = canvas.width;
const H = canvas.height;
const keys = new Set();

let running = false;
let ended = false;
let lastTime = 0;
let elapsed = 0;
let player;
let enemy;
let particles = [];
let shake = 0;

const ui = {
  overlay: document.getElementById("overlay"),
  message: document.getElementById("message"),
  pHealth: document.getElementById("playerHealth"),
  eHealth: document.getElementById("enemyHealth"),
  pScore: document.getElementById("playerScore"),
  eScore: document.getElementById("enemyScore")
};

function makeFighter(x, y, side) {
  return {
    x, y,
    vx: 0, vy: 0,
    side,
    hp: 100,
    stamina: 100,
    attack: 0,
    cooldown: 0,
    stun: 0,
    block: false,
    aiThink: 0,
    windup: 0,
    facing: side === "player" ? 1 : -1
  };
}

function reset() {
  player = makeFighter(365, 275, "player");
  enemy = makeFighter(595, 265, "enemy");

  particles = [];
  shake = 0;
  elapsed = 0;
  ended = false;
  running = false;

  ui.pHealth.style.width = "100%";
  ui.eHealth.style.width = "100%";
  ui.pScore.textContent = "0";
  ui.eScore.textContent = "0";
  ui.message.textContent = "Press START MATCH to begin.";

  ui.overlay.classList.remove("hidden");
  ui.overlay.querySelector("h2").textContent = "READY, JUDOKA?";
  ui.overlay.querySelector("p").textContent =
    "Move around the mat, get close to your rival, and time your throws. Score an ippon to win!";
  ui.overlay.querySelector("button").textContent = "START MATCH";

  draw();
}

function start() {
  if (ended) reset();

  running = true;
  ended = false;
  lastTime = performance.now();

  ui.overlay.classList.add("hidden");
  ui.message.textContent = "Hajime! The match is on.";

  requestAnimationFrame(loop);
}

function distance(a, b) {
  return Math.hypot(a.x - b.x, a.y - b.y);
}

function clamp(value, min, max) {
  return Math.max(min, Math.min(max, value));
}

function throwMove(attacker, defender, isPlayer) {
  if (
    !running ||
    attacker.cooldown > 0 ||
    attacker.stun > 0 ||
    attacker.stamina < 18
  ) return;

  if (distance(attacker, defender) > 112) {
    if (isPlayer) {
      ui.message.textContent = "Get closer to your opponent!";
    }
    attacker.cooldown = 0.22;
    return;
  }

  attacker.stamina -= 18;
  attacker.cooldown = 0.85;
  attacker.attack = 0.34;
  attacker.windup = 0.16;
  attacker._target = defender;

  if (isPlayer) {
    ui.message.textContent = "Your throw is starting!";
  }
}

function resolveThrow(attacker, defender) {
  const isPlayer = attacker.side === "player";

  if (defender.block && defender.stamina > 0) {
    defender.stamina = Math.max(0, defender.stamina - 13);
    attacker.stun = 0.45;

    ui.message.textContent = isPlayer
      ? "The AI blocked your throw!"
      : "Great block! You stopped the throw!";

    return;
  }

  const d = distance(attacker, defender);
  if (d > 135) return;

  const damage = d < 66 ? 36 : 24;

  defender.hp = Math.max(0, defender.hp - damage);
  defender.stun = 0.75;

  defender.vx =
    (defender.x - attacker.x) / Math.max(d, 1) * 220;

  defender.vy =
    (defender.y - attacker.y) / Math.max(d, 1) * 180;

  burst(defender.x, defender.y,
    isPlayer ? "#53b7e8" : "#ef6351", 18);

  shake = 0.18;

  ui.message.textContent = isPlayer
    ? "Nice throw! Keep the pressure on!"
    : "The AI landed a throw on you!";

  if (defender.hp <= 0) {
    finish(attacker);
  }

  updateHud();
}

function finish(winner) {
  running = false;
  ended = true;

  const won = winner === player;

  ui.overlay.classList.remove("hidden");
  ui.overlay.querySelector("h2").textContent =
    won ? "IPPON! YOU WIN!" : "AI WINS!";
  ui.overlay.querySelector("p").textContent =
    won
      ? "Excellent judo! You won the match."
      : "The AI won this time. Try blocking and countering!";
  ui.overlay.querySelector("button").textContent = "PLAY AGAIN";
}

function updateHud() {
  ui.pHealth.style.width = player.hp + "%";
  ui.eHealth.style.width = enemy.hp + "%";

  ui.pScore.textContent =
    Math.floor((100 - enemy.hp) / 10);

  ui.eScore.textContent =
    Math.floor((100 - player.hp) / 10);
}

function updateFighter(f, dt) {
  f.cooldown = Math.max(0, f.cooldown - dt);
  f.stun = Math.max(0, f.stun - dt);
  f.attack = Math.max(0, f.attack - dt);

  f.stamina = Math.min(
    100,
    f.stamina + dt * (f.block ? 5 : 11)
  );

  if (f.windup > 0) {
    f.windup -= dt;

    if (f.windup <= 0 && f._target) {
      resolveThrow(f, f._target);
      f._target = null;
    }
  }

  f.x += f.vx * dt;
  f.y += f.vy * dt;

  f.vx *= Math.pow(0.025, dt);
  f.vy *= Math.pow(0.025, dt);

  f.x = clamp(f.x, 115, W - 115);
  f.y = clamp(f.y, 110, H - 105);
}

function updateAI(dt) {
  if (enemy.stun > 0 || enemy.windup > 0) {
    enemy.block = false;
    return;
  }

  enemy.aiThink -= dt;

  const d = distance(enemy, player);
  enemy.facing = player.x >= enemy.x ? 1 : -1;
  enemy.block = false;

  if (
    player.windup > 0.01 &&
    d < 130 &&
    Math.random() < 0.92
  ) {
    enemy.block = enemy.stamina > 8;
  }

  if (enemy.aiThink <= 0) {
    enemy.aiThink = 0.12 + Math.random() * 0.18;

    if (
      d < 95 &&
      enemy.cooldown <= 0 &&
      Math.random() < 0.48
    ) {
      throwMove(enemy, player, false);
    }
  }

  if (!enemy.block && d > 68) {
    const dx = player.x - enemy.x;
    const dy = player.y - enemy.y;
    const len = Math.max(1, Math.hypot(dx, dy));

    enemy.vx += dx / len * 450 * dt;
    enemy.vy += dy / len * 450 * dt;

    const speed = Math.hypot(enemy.vx, enemy.vy);

    if (speed > 125) {
      enemy.vx = enemy.vx / speed * 125;
      enemy.vy = enemy.vy / speed * 125;
    }
  }
}

function update(dt) {
  elapsed += dt;

  player.block =
    keys.has("Shift") &&
    player.stamina > 1 &&
    player.stun <= 0;

  if (player.stun <= 0 && player.windup <= 0) {
    let dx = 0;
    let dy = 0;

    if (keys.has("ArrowLeft") || keys.has("a")) dx--;
    if (keys.has("ArrowRight") || keys.has("d")) dx++;
    if (keys.has("ArrowUp") || keys.has("w")) dy--;
    if (keys.has("ArrowDown") || keys.has("s")) dy++;

    const len = Math.hypot(dx, dy) || 1;
    const speed = player.block ? 90 : 190;

    if (dx || dy) {
      player.vx += dx / len * 850 * dt;
      player.vy += dy / len * 850 * dt;

      if (dx) player.facing = Math.sign(dx);
    }

    const v = Math.hypot(player.vx, player.vy);

    if (v > speed) {
      player.vx = player.vx / v * speed;
      player.vy = player.vy / v * speed;
    }
  }

  updateAI(dt);
  updateFighter(player, dt);
  updateFighter(enemy, dt);

  const d = distance(player, enemy);

  if (d < 43) {
    const overlap = (43 - d) / 2 || 1;
    const dx = (enemy.x - player.x) / (d || 1);
    const dy = (enemy.y - player.y) / (d || 1);

    player.x -= dx * overlap;
    player.y -= dy * overlap;
    enemy.x += dx * overlap;
    enemy.y += dy * overlap;
  }

  for (const p of particles) {
    p.x += p.vx * dt;
    p.y += p.vy * dt;
    p.life -= dt;
  }

  particles = particles.filter(p => p.life > 0);
  shake = Math.max(0, shake - dt);

  updateHud();
}

function burst(x, y, color, count) {
  for (let i = 0; i < count; i++) {
    const angle = Math.random() * Math.PI * 2;
    const speed = 45 + Math.random() * 220;

    particles.push({
      x, y,
      vx: Math.cos(angle) * speed,
      vy: Math.sin(angle) * speed,
      life: 0.25 + Math.random() * 0.45,
      color,
      r: 2 + Math.random() * 4
    });
  }
}

function drawMat() {
  ctx.fillStyle = "#c8ad77";
  ctx.fillRect(0, 0, W, H);

  for (let y = 0; y < H; y += 60) {
    for (let x = 0; x < W; x += 120) {
      ctx.fillStyle =
        ((x / 120 + y / 60) % 2 === 0)
          ? "#d8c18e" : "#cdb580";

      ctx.fillRect(x, y, 120, 60);
      ctx.strokeStyle = "#b69c6d";
      ctx.strokeRect(x, y, 120, 60);
    }
  }

  ctx.strokeStyle = "#f7e8bf";
  ctx.lineWidth = 7;
  ctx.strokeRect(48, 48, W - 96, H - 96);

  ctx.strokeStyle = "#a04e45";
  ctx.lineWidth = 3;
  ctx.strokeRect(68, 68, W - 136, H - 136);

  ctx.fillStyle = "#8b7955";
  ctx.font = "bold 17px system-ui";
  ctx.textAlign = "center";
  ctx.fillText("DOJO", W / 2, 82);
}

function drawFighter(f) {
  ctx.save();
  ctx.translate(f.x, f.y);

  ctx.fillStyle = "#332b1c55";
  ctx.beginPath();
  ctx.ellipse(0, 22, 30, 12, 0, 0, Math.PI * 2);
  ctx.fill();

  const isPlayer = f.side === "player";
  const gi = isPlayer ? "#f4f1e8" : "#287eb0";
  const dark = isPlayer ? "#c9c8c1" : "#165477";

  ctx.strokeStyle = dark;
  ctx.lineWidth = 12;
  ctx.lineCap = "round";
  ctx.beginPath();
  ctx.moveTo(-7, 9);
  ctx.lineTo(-13, 24);
  ctx.moveTo(7, 9);
  ctx.lineTo(14, 23);
  ctx.stroke();

  ctx.fillStyle = gi;
  ctx.beginPath();
  ctx.roundRect(-20, -24, 40, 38, 8);
  ctx.fill();

  ctx.fillStyle = "#262c30";
  ctx.fillRect(-20, -1, 40, 5);

  ctx.strokeStyle = dark;
  ctx.lineWidth = 5;
  ctx.beginPath();
  ctx.moveTo(-5, -22);
  ctx.lineTo(4, -3);
  ctx.lineTo(13, -20);
  ctx.stroke();

  ctx.strokeStyle = gi;
  ctx.lineWidth = 10;
  ctx.beginPath();
  ctx.moveTo(-17, -17);
  ctx.lineTo(f.block ? -29 : -28, f.block ? -28 : -3);
  ctx.moveTo(17, -17);
  ctx.lineTo(f.block ? 29 : 28, f.block ? -28 : -3);
  ctx.stroke();

  ctx.fillStyle = "#b97950";
  ctx.beginPath();
  ctx.arc(0, -35, 13, 0, Math.PI * 2);
  ctx.fill();

  ctx.fillStyle = "#33251e";
  ctx.beginPath();
  ctx.arc(0, -40, 13, Math.PI, Math.PI * 2);
  ctx.fill();

  if (f.block) {
    ctx.strokeStyle = "#f4c95d";
    ctx.lineWidth = 3;
    ctx.beginPath();
    ctx.arc(0, -8, 36, Math.PI, Math.PI * 2);
    ctx.stroke();
  }

  if (f.windup > 0) {
    ctx.strokeStyle = "#ef6351";
    ctx.lineWidth = 4;
    ctx.beginPath();
    ctx.arc(0, -10, 43, Math.PI, Math.PI * 2);
    ctx.stroke();
  }

  ctx.fillStyle = "#24343b";
  ctx.fillRect(-23, 34, 46, 5);
  ctx.fillStyle = "#65d6a2";
  ctx.fillRect(-23, 34, 46 * f.stamina / 100, 5);

  ctx.restore();
}

function draw() {
  ctx.save();

  if (shake > 0) {
    ctx.translate(
      (Math.random() - 0.5) * shake * 45,
      (Math.random() - 0.5) * shake * 45
    );
  }

  drawMat();
  [player, enemy].sort((a, b) => a.y - b.y).forEach(drawFighter);

  for (const p of particles) {
    ctx.globalAlpha = clamp(p.life * 2, 0, 1);
    ctx.fillStyle = p.color;
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
    ctx.fill();
  }

  ctx.globalAlpha = 1;
  ctx.restore();
}

function loop(now) {
  if (!running) return;

  const dt = Math.min((now - lastTime) / 1000, 0.033);
  lastTime = now;

  update(dt);
  draw();

  requestAnimationFrame(loop);
}

document.addEventListener("keydown", event => {
  const key = event.key;

  if (["ArrowUp", "ArrowDown", "ArrowLeft",
       "ArrowRight", " ", "Shift"].includes(key)) {
    event.preventDefault();
  }

  keys.add(key);

  if (key === " " && !event.repeat && running) {
    throwMove(player, enemy, true);
  }

  if (key.toLowerCase() === "r" && !event.repeat) {
    reset();
  }
});

document.addEventListener("keyup", event => {
  keys.delete(event.key);
});

window.addEventListener("blur", () => keys.clear());

document.getElementById("startBtn").addEventListener("click", start);
document.getElementById("restartTop").addEventListener("click", reset);

reset();
