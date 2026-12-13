(() => {
  const header = document.querySelector('.site-header');
  let last = scrollY;
  addEventListener('scroll', () => {
    if (Math.abs(last - scrollY) < 6 && scrollY > 0) return;
    header.classList.toggle('recede', scrollY > 160 && scrollY > last);
    last = scrollY;
  }, {passive: true});

  const viewer = document.querySelector('#viewer');
  if (!viewer) return;
  const slides = JSON.parse(document.querySelector('#sequence').textContent);
  const stage = viewer.querySelector('#stage');
  const title = viewer.querySelector('#viewer-title');
  const status = viewer.querySelector('#viewer-status');
  const fit = viewer.querySelector('#fit');
  const pointers = new Map();
  let index = Number(viewer.dataset.position);
  let scale = 1, x = 0, y = 0, photo, swipe;
  const clamp = (v, limit) => Math.min(limit, Math.max(-limit, v));

  function paint() {
    if (!photo) return;
    const w = stage.clientWidth, h = stage.clientHeight;
    const ratio = photo.naturalWidth / photo.naturalHeight || w / h;
    x = clamp(x, Math.max(0, (Math.min(w, h * ratio) * scale - w) / 2));
    y = clamp(y, Math.max(0, (Math.min(h, w / ratio) * scale - h) / 2));
    photo.style.transform = 'translate(' + x + 'px,' + y + 'px) scale(' + scale + ')';
    fit.textContent = Math.round(scale * 100) + '%';
    stage.classList.toggle('zoomed', scale > 1);
  }

  function zoom(value, point) {
    const next = Math.max(1, Math.min(12, value));
    const rect = stage.getBoundingClientRect();
    const cx = point ? point.clientX - rect.left - rect.width / 2 : 0;
    const cy = point ? point.clientY - rect.top - rect.height / 2 : 0;
    x = cx + (x - cx) * next / scale;
    y = cy + (y - cy) * next / scale;
    scale = next;
    paint();
  }

  function show(step) {
    index = (index + step + slides.length) % slides.length;
    const slide = slides[index];
    title.textContent = (index + 1) + ' / ' + slides.length + '   ·   ' + slide.title + ' ↗';
    title.href = slide.url;
    pointers.clear();
    swipe = null;
    scale = 1;
    x = y = 0;
    const preview = new Image();
    const original = new Image();
    photo = preview;
    preview.alt = original.alt = slide.title;
    preview.onload = () => { if (photo === preview) paint(); };
    preview.src = slide.thumb;
    stage.replaceChildren(preview);
    if (step && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
      stage.animate([{opacity: .25, transform: 'translateX(' + step * 18 + 'px)'}, {opacity: 1, transform: 'none'}], {duration: 320, easing: 'ease-out'});
    }
    status.textContent = 'Loading full resolution…';
    original.onload = () => {
      if (photo !== preview) return;
      photo = original;
      paint();
      stage.replaceChildren(original);
      status.textContent = 'Scroll or pinch to zoom · Drag to pan · Escape to close';
    };
    original.onerror = () => {
      if (photo === preview) status.textContent = 'Full resolution unavailable';
    };
    original.src = slide.full;
    paint();
  }

  let opening = false;
  let ownsFullscreen = false;
  async function open() {
    if (opening || viewer.open) return;
    opening = true;
    // WebKit can place the page above a dialog opened during the fullscreen transition.
    try {
      if (document.fullscreenEnabled && !document.fullscreenElement) {
        await document.documentElement.requestFullscreen();
        ownsFullscreen = document.fullscreenElement === document.documentElement;
      }
    } catch {
      // The viewport dialog also works when native fullscreen is denied.
    } finally {
      opening = false;
    }
    viewer.showModal();
    show(0);
  }
  document.querySelector('[data-open-viewer]').onclick = open;
  document.querySelector('[data-detail-image]').onclick = open;
  document.addEventListener('fullscreenchange', () => {
    if (ownsFullscreen && !document.fullscreenElement && viewer.open) viewer.close();
  });
  viewer.onclose = () => {
    if (ownsFullscreen && document.fullscreenElement === document.documentElement) {
      document.exitFullscreen().catch(() => {});
    }
    ownsFullscreen = false;
    photo = null;
    stage.replaceChildren();
  };
  viewer.querySelector('#viewer-close').onclick = () => viewer.close();
  viewer.querySelectorAll('[data-step]').forEach(button => {
    button.onclick = () => show(Number(button.dataset.step));
  });
  viewer.querySelector('#in').onclick = () => zoom(scale * 1.5);
  viewer.querySelector('#out').onclick = () => zoom(scale / 1.5);
  fit.onclick = () => zoom(1);
  new ResizeObserver(paint).observe(stage);
  stage.onwheel = event => {
    event.preventDefault();
    zoom(scale * Math.exp(-event.deltaY * 0.002), event);
  };
  stage.ondblclick = event => zoom(scale > 1 ? 1 : 3, event);
  const distance = ([a, b]) => Math.hypot(a.clientX - b.clientX, a.clientY - b.clientY);
  stage.onpointerdown = event => {
    stage.setPointerCapture(event.pointerId);
    pointers.set(event.pointerId, event);
    swipe = pointers.size === 1 && scale === 1 ? event : null;
  };
  stage.onpointermove = event => {
    const prev = pointers.get(event.pointerId);
    if (!prev) return;
    const before = [...pointers.values()];
    pointers.set(event.pointerId, event);
    if (before.length === 2) {
      const [a,b] = pointers.values();
      zoom(scale * distance([a,b]) / Math.max(1, distance(before)), {
        clientX: (a.clientX + b.clientX) / 2, clientY: (a.clientY + b.clientY) / 2
      });
    } else {
      x += event.clientX - prev.clientX;
      y += event.clientY - prev.clientY;
      paint();
    }
  };
  stage.onpointercancel = stage.onpointerup = event => {
    pointers.delete(event.pointerId);
    if (swipe && event.type === 'pointerup' && slides.length > 1) {
      const dx = event.clientX - swipe.clientX;
      if (Math.abs(dx) > Math.max(55, Math.abs(event.clientY - swipe.clientY))) show(dx < 0 ? 1 : -1);
    }
    swipe = null;
  };
  document.addEventListener('keydown', event => {
    if (event.altKey || event.ctrlKey || event.metaKey || event.target.matches('input,textarea,select')) return;
    const key = event.key;
    const dir = key === 'ArrowRight' ? 1 : key === 'ArrowLeft' ? -1 : 0;
    if (viewer.open && event.shiftKey && key.startsWith('Arrow')) {
      event.preventDefault();
      x -= dir * 80;
      y += key === 'ArrowUp' ? 80 : key === 'ArrowDown' ? -80 : 0;
      paint();
    } else if (dir && slides.length > 1) {
      if (viewer.open) show(dir);
      else location.assign(slides[(index + dir + slides.length) % slides.length].url);
    } else if (viewer.open) {
      if (key === '+' || key === '=') zoom(scale * 1.5);
      if (key === '-') zoom(scale / 1.5);
      if (key === '0') zoom(1);
    }
  });
})();
