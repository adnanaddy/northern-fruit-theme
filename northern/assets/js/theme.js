/* Northern Fruit theme: header, menu, copy buttons, story steps, grower pay chart, team filter,
   contact form checks, falling petals and the fruit sizer. Each part only runs where its markup exists. */
(() => {
  document.documentElement.classList.add('js');
  const FONTS = { serif: '"Gloock", Georgia, serif', sans: '"Mulish", Arial, sans-serif' };
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];

  /* ---------- header + phone menu ---------- */
  const hdr = $('#hdr'), burger = $('#burger');
  const onScroll = () => hdr && hdr.classList.toggle('solid', window.scrollY > 40);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  const closeMenu = () => { document.body.classList.remove('menu-open'); burger && burger.setAttribute('aria-expanded', 'false'); };
  if (burger) {
    burger.addEventListener('click', () => {
      const open = document.body.classList.toggle('menu-open');
      burger.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeMenu(); });
  }

  /* ---------- copy buttons ---------- */
  document.addEventListener('click', e => {
    const b = e.target.closest('.copybtn'); if (!b) return;
    const label = b.dataset.label || (b.dataset.label = b.textContent); const done = () => { b.textContent = 'Copied'; b.classList.add('done'); setTimeout(() => { b.textContent = label; b.classList.remove('done'); }, 1600); };
    const fallback = () => { const n = b.previousElementSibling; if (!n) return; const r = document.createRange(); r.selectNodeContents(n); const s = getSelection(); s.removeAllRanges(); s.addRange(r); };
    try { navigator.clipboard.writeText(b.dataset.copy).then(done, fallback); } catch (err) { fallback(); }
  });

  /* ---------- blossom to box ---------- */
  const steps = $$('.step'), stageImgs = $$('.story-stage img'), storyCount = $('#storyCount');
  if (steps.length) {
    const io = new IntersectionObserver(entries => {
      entries.forEach(en => {
        if (!en.isIntersecting) return;
        const i = +en.target.dataset.i;
        steps.forEach(s => s.classList.toggle('on', s === en.target));
        stageImgs.forEach((im, k) => im.classList.toggle('on', k === i));
        if (storyCount) storyCount.textContent = (i + 1) + ' of ' + steps.length;
      });
    }, { rootMargin: '-45% 0px -45% 0px' });
    steps.forEach(s => io.observe(s));
  }

  /* ---------- grower pay chart ---------- */
  const payPool = $('#payPool'), payInd = $('#payInd'), payNote = $('#payNote'), bars = $$('.bars i');
  if (payPool && payInd && bars.length) {
    const ind = [1, .74, .5], pool = ind.reduce((a, b) => a + b) / 3;
    const setPay = m => {
      payPool.setAttribute('aria-pressed', String(m === 'pool')); payInd.setAttribute('aria-pressed', String(m === 'ind'));
      bars.forEach((b, i) => { b.style.transform = `scaleY(${m === 'pool' ? pool : ind[i]})`; });
      payNote.innerHTML = m === 'pool'
        ? '<b>Pool average:</b> everyone gets the same price, so the best grower carries the rest.'
        : '<b>Individual account:</b> each grower earns what their own fruit sells for.';
    };
    payPool.addEventListener('click', () => setPay('pool'));
    payInd.addEventListener('click', () => setPay('ind'));
    setPay('ind');
  }

  /* ---------- team filter ---------- */
  const filters = $('#filters'), grid = $('#grid');
  if (filters && grid) {
    filters.addEventListener('click', e => {
      const b = e.target.closest('button'); if (!b) return;
      $$('button', filters).forEach(x => x.setAttribute('aria-pressed', String(x === b)));
      let shown = 0;
      $$('.card', grid).forEach(card => {
        const match = b.dataset.f === 'all' || (card.dataset.dept || '').split(' ').includes(b.dataset.f);
        card.hidden = !match;
        if (match) { card.style.animation = 'none'; void card.offsetWidth; card.style.animation = ''; card.style.animationDelay = Math.min(shown++, 12) * 40 + 'ms'; }
      });
    });
  }

  /* ---------- contact form: instant checks, then a normal post to WordPress ---------- */
  const cfForm = $('#cfForm');
  if (cfForm) {
    const checks = [
      ['#cfName', '#cfNameErr', v => v ? '' : 'Enter your name so we know who to reply to.'],
      ['#cfEmail', '#cfEmailErr', v => !v ? 'Enter your email address.' : /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? '' : 'Check the email address. It should look like name@company.com.'],
      ['#cfMsg', '#cfMsgErr', v => v.length >= 10 ? '' : v ? 'Add a little more detail so we can help.' : 'Write a short message.']
    ];
    const validate = only => {
      let firstBad = null;
      checks.forEach(([field, err, test]) => {
        if (only && only !== field) return;
        const input = $(field, cfForm), msg = test(input.value.trim());
        $(err, cfForm).textContent = msg;
        input.setAttribute('aria-invalid', msg ? 'true' : 'false');
        if (msg) input.setAttribute('aria-describedby', err.slice(1)); else input.removeAttribute('aria-describedby');
        if (msg && !firstBad) firstBad = input;
      });
      return firstBad;
    };
    checks.forEach(([field]) => {
      const input = $(field, cfForm);
      input.addEventListener('blur', () => { if (input.value.trim()) validate(field); });
      input.addEventListener('input', () => { if (input.getAttribute('aria-invalid') === 'true') validate(field); });
    });
    const jobs = $('#cfJobs');
    const syncJobs = () => { if (jobs) jobs.hidden = cfForm.querySelector('input[name="nf_topic"]:checked')?.value !== 'Jobs'; };
    cfForm.addEventListener('change', e => { if (e.target.name === 'nf_topic') syncJobs(); });
    syncJobs();
    cfForm.addEventListener('submit', e => {
      const bad = validate();
      if (bad) { e.preventDefault(); bad.focus(); return; }
      const send = $('.cf-send', cfForm);
      if (send) { send.disabled = true; send.firstChild.textContent = 'Sending… '; }
    });
    // Coming back with the Back button restores the page as it was left, so re-arm the button.
    window.addEventListener('pageshow', e => {
      const send = $('.cf-send', cfForm);
      if (e.persisted && send) { send.disabled = false; send.firstChild.textContent = 'Send message '; }
    });
  }
  const sent = $('#cfSent');
  if (sent && location.hash === '#contact-form') sent.focus({ preventScroll: true });

  /* ---------- falling blossom petals in the home hero ---------- */
  const petalCanvas = $('#petals');
  if (petalCanvas) {
    const cv = petalCanvas, ctx = cv.getContext('2d');
    let W, H, dpr, ps = [], vis = true, last = 0;
    const make = anywhere => {
      const z = Math.random();
      return { x: Math.random() * W, y: anywhere ? Math.random() * H : -20, z, s: (4 + z * 9) * (W < 600 ? .7 : 1), vy: 14 + z * 26, sway: Math.random() * 6.28, sw: .5 + Math.random(), rot: Math.random() * 6.28, vr: (Math.random() - .5) * 1.4, a: .25 + z * .55 };
    };
    const size = () => {
      const r = cv.getBoundingClientRect(); dpr = Math.min(devicePixelRatio || 1, 2);
      W = r.width; H = r.height; cv.width = W * dpr; cv.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      const n = Math.round(Math.min(34, Math.max(12, W / 46)));
      while (ps.length < n) ps.push(make(true)); ps.length = n;
      if (reduce) ps.forEach(drawP); // resizing clears the canvas, so redraw the still petals
    };
    const drawP = p => {
      ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.rot); ctx.globalAlpha = p.a;
      const g = ctx.createLinearGradient(-p.s, 0, p.s, 0); g.addColorStop(0, '#FFFFFF'); g.addColorStop(1, '#F2C6C0');
      ctx.fillStyle = g; ctx.beginPath();
      ctx.moveTo(0, -p.s); ctx.bezierCurveTo(p.s * .9, -p.s * .6, p.s * .7, p.s * .7, 0, p.s);
      ctx.bezierCurveTo(-p.s * .7, p.s * .7, -p.s * .9, -p.s * .6, 0, -p.s); ctx.fill(); ctx.restore();
    };
    const frame = t => {
      const dt = Math.min(.05, (t - last) / 1000 || 0); last = t;
      if (vis && !document.hidden) {
        ctx.clearRect(0, 0, W, H);
        for (const p of ps) {
          p.sway += dt * p.sw; p.y += p.vy * dt; p.x += Math.sin(p.sway) * 18 * dt + 6 * dt; p.rot += p.vr * dt;
          if (p.y > H + 20 || p.x > W + 20) Object.assign(p, make(false));
          drawP(p);
        }
      }
      requestAnimationFrame(frame);
    };
    size(); new ResizeObserver(size).observe(cv);
    new IntersectionObserver(es => { vis = es[0].isIntersecting; }).observe(cv);
    if (!reduce) requestAnimationFrame(frame);
  }

  /* ---------- the fruit sizer ---------- */
  const C = { ink: '#13201A', stone: '#56645B', pine: '#183428', cherry: '#A3162B', bin: '#E6DDC4', binShade: '#CFC4A6', belt: '#C9D1C4', beam: 'rgba(24,52,40,.12)' };
  const MODES = {
    apples: { outlets: [['72', 1], ['80', .94], ['88', .88], ['100', .82], ['113', .76], ['125', .71]], weights: [.08, .16, .25, .25, .16, .10], cull: .05, scale: 1, suffix: '',
      kinds: [{ hi: '#F2876A', mid: '#C02A2A', lo: '#6E0F17', w: .45 }, { hi: '#F7C877', mid: '#D9562E', lo: '#8A2A18', w: .25 }, { hi: '#D2EC93', mid: '#8CBF45', lo: '#4E7F22', w: .3 }] },
    cherries: { outlets: [['9', 1], ['9½', .94], ['10', .88], ['10½', .82], ['11', .77]], weights: [.1, .22, .32, .24, .12], cull: .06, scale: .66, suffix: ' row',
      kinds: [{ hi: '#C2475A', mid: '#7A0C18', lo: '#33040A', w: .85, stem: true }, { hi: '#FFE7A0', mid: '#F2B85E', lo: '#D0503A', w: .15, stem: true }] }
  };
  function makeSizer(box) {
    const M = MODES[box.dataset.mode] || MODES.apples, canvas = $('canvas', box), ctx = canvas.getContext('2d');
    const totalEl = $('.s-total', box), topEl = $('.s-top', box), pauseBtn = $('.sizer-pause', box);
    let W = 0, H = 0, fruit = [], outlets = [], spawnT = 0, belt = 0, flash = 0, total = 0, running = !reduce, vis = false, last = 0, warmed = false;
    const g = {};
    const pick = w => { const r = Math.random(); let a = 0; for (let i = 0; i < w.length; i++) { a += w[i]; if (r <= a) return i; } return w.length - 1; };
    function layout() {
      const r = canvas.getBoundingClientRect(), dpr = Math.min(devicePixelRatio || 1, 2);
      W = Math.max(280, r.width); H = Math.max(260, r.height);
      canvas.width = W * dpr; canvas.height = H * dpr; ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      g.base = Math.max(9, Math.min(17, W / 62)) * M.scale; g.lane = Math.max(96, H * .32); g.cam = W * (W < 600 ? .13 : .15);
      g.binTop = H * .56; g.binBot = H * .84; g.speed = Math.max(64, W * .1); g.gap = g.base * 3.3;
      const n = M.outlets.length + 1, x0 = W * (W < 600 ? .3 : .28), step = (W * .95 - x0) / (n - 1); g.binW = Math.min(step * .78, 96);
      const prev = outlets; outlets = [];
      for (let i = 0; i < n; i++) { const cull = i === n - 1; outlets.push({ x: x0 + step * i, label: cull ? 'Culls' : M.outlets[i][0] + M.suffix, short: cull ? 'Cull' : M.outlets[i][0], r: cull ? .85 : M.outlets[i][1], cull, count: prev[i] ? prev[i].count : 0, bump: 0, flap: 0 }); }
      fruit.forEach(f => { f.r = g.base * outlets[f.oi].r; });
    }
    function spawn() {
      const cull = Math.random() < M.cull, oi = cull ? outlets.length - 1 : pick(M.weights), k = M.kinds[pick(M.kinds.map(x => x.w))];
      fruit.push({ x: -g.base * 2, y: 0, vy: 0, vx: 0, oi, k, r: g.base * outlets[oi].r * (1 + (Math.random() - .5) * .05), state: 'lane', seen: false, cull, rot: Math.random() * 6.28 });
    }
    const level = o => Math.min(.92, (o.count % 40) / 40 + .04);
    function step(dt) {
      belt = (belt + g.speed * dt) % 18; spawnT -= dt; flash = Math.max(0, flash - dt * 4);
      if (spawnT <= 0) { spawn(); spawnT = g.gap / g.speed * (.9 + Math.random() * .5); }
      for (const o of outlets) { o.bump = Math.max(0, o.bump - dt * 3); o.flap = Math.max(0, o.flap - dt * 3.5); }
      for (const f of fruit) {
        const o = outlets[f.oi];
        if (f.state === 'lane') {
          f.x += g.speed * dt; f.y = g.lane - f.r;
          if (!f.seen && f.x >= g.cam) { f.seen = true; flash = 1; }
          if (f.x >= o.x - g.binW * .15) { f.state = 'fall'; f.vx = g.speed * .35; o.flap = 1; }
        } else {
          f.vy += 1500 * dt; f.y += f.vy * dt; f.x += f.vx * dt; f.vx *= Math.pow(.02, dt); f.x += (o.x - f.x) * Math.min(1, dt * 6);
          if (f.y + f.r >= g.binBot - (g.binBot - g.binTop) * level(o)) { f.state = 'done'; o.count++; o.bump = 1; total++; }
        }
      }
      fruit = fruit.filter(f => f.state !== 'done');
    }
    function rr(x, y, w, h, r) { ctx.beginPath(); ctx.moveTo(x + r, y); ctx.arcTo(x + w, y, x + w, y + h, r); ctx.arcTo(x + w, y + h, x, y + h, r); ctx.arcTo(x, y + h, x, y, r); ctx.arcTo(x, y, x + w, y, r); ctx.closePath(); }
    function drawFruit(f) {
      const { x, y, r, k } = f; ctx.save(); ctx.translate(x, y);
      const gr = ctx.createRadialGradient(-r * .35, -r * .4, r * .1, 0, 0, r); gr.addColorStop(0, k.hi); gr.addColorStop(.45, k.mid); gr.addColorStop(1, k.lo);
      ctx.fillStyle = gr; ctx.beginPath(); ctx.arc(0, 0, r, 0, 6.3); ctx.fill();
      if (f.cull) { ctx.fillStyle = 'rgba(40,25,10,.75)'; ctx.beginPath(); ctx.ellipse(Math.cos(f.rot) * r * .35, Math.sin(f.rot) * r * .3, r * .28, r * .2, f.rot, 0, 6.3); ctx.fill(); }
      ctx.strokeStyle = '#4a3418'; ctx.lineWidth = Math.max(1.2, r * .12); ctx.lineCap = 'round'; ctx.beginPath();
      if (k.stem) { ctx.moveTo(0, -r * .85); ctx.quadraticCurveTo(r * .5, -r * 1.8, r * 1.05, -r * 2.2); } else { ctx.moveTo(0, -r * .75); ctx.lineTo(r * .12, -r * 1.15); }
      ctx.stroke(); ctx.restore();
    }
    function draw() {
      ctx.clearRect(0, 0, W, H); ctx.textAlign = 'center';
      const ly = g.lane;
      ctx.fillStyle = C.belt; ctx.fillRect(0, ly, W, 7);
      ctx.fillStyle = C.stone; ctx.globalAlpha = .45;
      for (let x = -18 + belt; x < W; x += 18) { ctx.beginPath(); ctx.arc(x, ly + 3.5, 2.6, 0, 6.3); ctx.fill(); }
      ctx.globalAlpha = 1;
      const cx = g.cam, hw = Math.max(26, W * .035), camTop = Math.max(24, ly * .14), camH = Math.max(22, ly * .26);
      ctx.fillStyle = flash > .05 ? 'rgba(163,22,43,' + (.08 + flash * .14) + ')' : C.beam;
      ctx.beginPath(); ctx.moveTo(cx - hw * .6, camTop + camH); ctx.lineTo(cx + hw * .6, camTop + camH); ctx.lineTo(cx + hw * 1.1, ly); ctx.lineTo(cx - hw * 1.1, ly); ctx.closePath(); ctx.fill();
      ctx.fillStyle = C.pine; rr(cx - hw, camTop, hw * 2, camH, 6); ctx.fill();
      ctx.fillStyle = '#F2D3CD'; ctx.beginPath(); ctx.arc(cx, camTop + camH / 2, Math.max(3, hw * .15), 0, 6.3); ctx.fill();
      ctx.fillStyle = C.stone; ctx.font = '600 12px ' + FONTS.sans;
      ctx.fillText('Camera', cx, camTop - 8); ctx.fillText('Infeed', Math.max(28, cx * .4), ly + 28);
      for (const o of outlets) {
        const bw = g.binW, bx = o.x - bw / 2;
        ctx.save(); ctx.translate(o.x - bw * .3, ly + 7); ctx.rotate(o.flap * .7); ctx.fillStyle = o.cull ? C.cherry : C.pine; ctx.fillRect(0, -2, bw * .6, 4); ctx.restore();
        ctx.save(); ctx.translate(0, -o.bump * 3);
        ctx.fillStyle = C.bin; rr(bx, g.binTop, bw, g.binBot - g.binTop, 5); ctx.fill();
        ctx.fillStyle = C.binShade; ctx.fillRect(bx, g.binTop, bw, 5);
        const fy = g.binBot - (g.binBot - g.binTop) * level(o), fr = Math.max(3, g.base * o.r * .55);
        ctx.save(); rr(bx + 3, g.binTop + 6, bw - 6, g.binBot - g.binTop - 9, 3); ctx.clip();
        let n = 0;
        for (let yy = g.binBot - fr; yy > fy; yy -= fr * 1.7) {
          const odd = Math.round((g.binBot - yy) / (fr * 1.7)) % 2;
          for (let xx = bx + fr + (odd ? fr : 0); xx < bx + bw; xx += fr * 2.05) {
            n++; const kk = o.cull ? { hi: '#A58A5A', mid: '#7A5C30' } : M.kinds[(n * 7 + odd * 3) % 10 < 10 * M.kinds[0].w ? 0 : (n % (M.kinds.length - 1)) + 1];
            ctx.fillStyle = kk.mid; ctx.beginPath(); ctx.arc(xx, yy, fr, 0, 6.3); ctx.fill();
            ctx.fillStyle = kk.hi; ctx.globalAlpha = .5; ctx.beginPath(); ctx.arc(xx - fr * .3, yy - fr * .3, fr * .35, 0, 6.3); ctx.fill(); ctx.globalAlpha = 1;
          }
        }
        ctx.restore();
        ctx.fillStyle = C.pine; ctx.font = Math.max(10, Math.min(14, bw * .16)) + 'px ' + FONTS.serif; ctx.fillText('NF', o.x, g.binTop + 22);
        ctx.restore();
        ctx.fillStyle = o.cull ? C.cherry : C.ink; ctx.font = (W < 600 ? 13 : 17) + 'px ' + FONTS.serif;
        ctx.fillText(W < 600 ? o.short : o.label, o.x, g.binBot + 24);
        ctx.fillStyle = C.stone; ctx.font = '500 12px ' + FONTS.sans; ctx.fillText(o.count.toLocaleString(), o.x, g.binBot + 42);
      }
      for (const f of fruit) {
        drawFruit(f);
        if (f.seen && f.state === 'lane') {
          const o = outlets[f.oi]; ctx.fillStyle = o.cull ? C.cherry : C.pine; ctx.font = '700 11px ' + FONTS.sans;
          ctx.fillText(o.cull ? 'cull' : o.short, f.x, f.y - f.r - (f.k.stem ? f.r * 2.3 : 8));
        }
      }
    }
    function report() {
      totalEl.textContent = total.toLocaleString();
      let best = null; for (const o of outlets) if (!o.cull && (!best || o.count > best.count)) best = o;
      topEl.textContent = best && best.count ? best.label : '-';
    }
    function loop(t) {
      const dt = Math.min(.05, (t - last) / 1000 || 0); last = t;
      if (running && vis && !document.hidden) { step(dt); draw(); report(); }
      requestAnimationFrame(loop);
    }
    function wake() {
      if (!canvas.offsetParent) return;
      layout();
      if (!warmed) { warmed = true; for (let t = 0; t < 32; t += 1 / 30) step(1 / 30); report(); }
      draw();
    }
    pauseBtn.addEventListener('click', () => { running = !running; pauseBtn.textContent = running ? 'Pause' : 'Play'; pauseBtn.setAttribute('aria-pressed', String(!running)); });
    if (!running) { pauseBtn.textContent = 'Play'; pauseBtn.setAttribute('aria-pressed', 'true'); }
    new IntersectionObserver(es => { vis = es[0].isIntersecting; if (vis) wake(); }).observe(canvas);
    new ResizeObserver(() => { if (warmed) wake(); }).observe(canvas);
    if (document.fonts) document.fonts.ready.then(() => { if (warmed && canvas.offsetParent) draw(); });
    requestAnimationFrame(loop);
  }

  /* ---------- what we believe: the belief stays pinned and changes as the photos scroll ---------- */
  const belSteps = $$('.bel-step'), belQuotes = $$('.bel-quotes q'), belDots = $$('.bel-dots i'), belNum = $('#belNum');
  if (belSteps.length) {
    const belIO = new IntersectionObserver(entries => {
      entries.forEach(en => {
        if (!en.isIntersecting) return;
        const i = +en.target.dataset.i;
        belSteps.forEach(s => s.classList.toggle('on', s === en.target));
        belQuotes.forEach((q, k) => { q.classList.toggle('on', k === i); q.classList.toggle('past', k < i); });
        belDots.forEach((d, k) => d.classList.toggle('on', k === i));
        if (belNum) belNum.textContent = String(i + 1);
      });
    }, { rootMargin: '-45% 0px -45% 0px' });
    belSteps.forEach(s => belIO.observe(s));
  }

  /* ---------- floating Talk to us ---------- */
  const fabBtn = $('#fabBtn'), fabPanel = $('#fabPanel');
  if (fabBtn && fabPanel) {
    const closeFab = () => { fabPanel.hidden = true; fabBtn.setAttribute('aria-expanded', 'false'); };
    fabBtn.addEventListener('click', () => {
      const open = fabPanel.hidden;
      fabPanel.hidden = !open; fabBtn.setAttribute('aria-expanded', String(open));
      if (open) $('.fab-row', fabPanel).focus();
    });
    document.addEventListener('click', e => { if (!e.target.closest('#fab')) closeFab(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !fabPanel.hidden) { closeFab(); fabBtn.focus(); } });
  }

  /* ---------- what's in season (typical north-central Washington timing) ---------- */
  const seasonChart = $('.season-chart');
  if (seasonChart) {
    const doy = (m, d) => Math.round((new Date(2025, m, d) - new Date(2025, 0, 1)) / 864e5);
    const pct = d => (d / 365 * 100).toFixed(2) + '%';
    const CHERRY = [doy(5, 10), doy(7, 20)], APPLE = [doy(7, 10), doy(10, 10)];
    const now = new Date(), today = doy(now.getMonth(), now.getDate());
    const on = r => today >= r[0] && today <= r[1];
    const place = (el, r) => { el.style.left = pct(r[0]); el.style.width = pct(r[1] - r[0]); };
    place($('#segApple'), APPLE); place($('#segCherry'), CHERRY);
    const track = $('.season-track', seasonChart);
    const setToday = () => { const offset = track.getBoundingClientRect().left - seasonChart.getBoundingClientRect().left; $('#ssToday').style.left = (offset + track.clientWidth * today / 365) + 'px'; };
    setToday(); new ResizeObserver(setToday).observe(seasonChart);
    const cherries = on(CHERRY), harvest = on(APPLE);
    $('#ssNow').textContent = cherries && harvest ? 'Cherries finishing, apple harvest starting'
      : cherries ? 'Cherry season is on' : harvest ? 'Apple harvest is on' : 'Apples shipping from storage';
    const weeks = Math.round(((CHERRY[0] - today + 365) % 365) / 7);
    $('#ssNext').textContent = cherries ? 'Apples ship from storage all year. Call sales for today’s fruit.'
      : 'Cherries usually start in mid-June' + (weeks > 1 ? ', about ' + weeks + ' weeks away.' : '.') + ' Typical Washington timing.';
  }

  /* ---------- become a grower: instant checks, then a normal post to WordPress ---------- */
  const gfForm = $('#gfForm');
  if (gfForm) {
    const crops = () => $$('#gfCrops input:checked', gfForm).length;
    const checks = [
      ['#gfName', '#gfNameErr', v => v ? '' : 'Enter your name.'],
      ['#gfPhone', '#gfPhoneErr', v => v.replace(/\D/g, '').length >= 10 ? '' : v ? 'Check the phone number. It needs at least 10 digits.' : 'Enter a phone number so we can call you.'],
      ['#gfEmail', '#gfEmailErr', v => !v || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? '' : 'Check the email address. It should look like name@company.com.'],
      ['#gfWhere', '#gfWhereErr', v => v ? '' : 'Tell us roughly where your orchard is.']
    ];
    const validate = () => {
      let first = null;
      checks.forEach(([f, err, test]) => {
        const input = $(f, gfForm), msg = test(input.value.trim());
        $(err, gfForm).textContent = msg; input.setAttribute('aria-invalid', msg ? 'true' : 'false');
        if (msg) input.setAttribute('aria-describedby', err.slice(1)); else input.removeAttribute('aria-describedby');
        if (msg && !first) first = input;
      });
      const cropMsg = crops() ? '' : 'Pick at least one fruit.';
      $('#gfCropsErr', gfForm).textContent = cropMsg;
      if (cropMsg && !first) first = $('#gfCrops input', gfForm);
      return first;
    };
    checks.forEach(([f]) => $(f, gfForm).addEventListener('input', () => { if ($(f, gfForm).getAttribute('aria-invalid') === 'true') validate(); }));
    gfForm.addEventListener('submit', e => {
      const bad = validate();
      if (bad) { e.preventDefault(); bad.focus(); return; }
      const send = $('.cf-send', gfForm);
      if (send) { send.disabled = true; send.firstChild.textContent = 'Sending… '; }
    });
    window.addEventListener('pageshow', e => {
      const send = $('.cf-send', gfForm);
      if (e.persisted && send) { send.disabled = false; send.firstChild.textContent = 'Send my details '; }
    });
  }
  const gfSent = $('#gfSent');
  if (gfSent && location.hash === '#grower-form') gfSent.focus({ preventScroll: true });

  $$('.sizer').forEach(makeSizer);
})();
