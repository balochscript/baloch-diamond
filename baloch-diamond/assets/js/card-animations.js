/**
 * Baloch Diamond - Card Animations & Touch Effects
 */
(function () {
  'use strict';

  var ANIMS = ['glow','rotate-border','shimmer','lift','border-draw','neon-dash','tilt','pulse-ring','corners','gradient-flow','shooting-star'];
  var TOUCHES = ['ripple','press-pop','flip-peek','glow-burst','shake','rotate-pop','border-flash','bounce-up','tilt-press','spark-burst'];

  function getConfig() {
    return window.bdCardConfig && window.bdCardConfig.contexts ? window.bdCardConfig.contexts : {};
  }

  function cleanClasses(el, prefix, list) {
    list.forEach(function (n) { el.classList.remove(prefix + n); });
  }
  function cleanReactionClasses(el) {
    ['bd-pressed','bd-released','bd-burst','bd-shake','bd-pop','bd-flash','bd-bounce'].forEach(function(c){ el.classList.remove(c); });
    // remove leftover transient elements
    el.querySelectorAll('.bd-ripple,.bd-spark,.bd-border-flash-el').forEach(function(n){ n.remove(); });
  }

  function closestCard(el) {
    return el.closest('.bd-card-anim-target');
  }

  function readPerCard(el) {
    // Per-post override via data attributes on the element itself
    var d = el.dataset || {};
    if (!d.bdAnim && !d.bdTouch && !d.bdSpeed && !d.bdReactionSpeed && !d.bdC1 && !d.bdC2 && !d.bdColorMode && !d.bdColorStyle) return null;
    return {
      animation: d.bdAnim || '',
      touch: d.bdTouch || '',
      speed: d.bdSpeed ? parseInt(d.bdSpeed, 10) : 0,
      reactionSpeed: d.bdReactionSpeed ? parseInt(d.bdReactionSpeed, 10) : 0,
      colorMode: d.bdColorMode || '',
      colorStyle: d.bdColorStyle || '',
      c1: d.bdC1 || '',
      c2: d.bdC2 || ''
    };
  }

  function resolve(ctxSettings, perCard) {
    var s = {
      animation: (ctxSettings && ctxSettings.animation) || 'none',
      touch: (ctxSettings && ctxSettings.touch) || 'none',
      speed: (ctxSettings && ctxSettings.speed) || 800,
      reactionSpeed: (ctxSettings && ctxSettings.reaction_speed) || (ctxSettings && ctxSettings.reactionSpeed) || 800,
      c1: (ctxSettings && ctxSettings.color1) || '#38bdf8',
      c2: (ctxSettings && ctxSettings.color2) || '#f97316'
    };
    if (perCard) {
      if (perCard.animation && perCard.animation !== 'global') s.animation = perCard.animation;
      if (perCard.touch && perCard.touch !== 'global') s.touch = perCard.touch;
      if (perCard.speed && perCard.speed >= 100) s.speed = perCard.speed;
      if (perCard.reactionSpeed && perCard.reactionSpeed >= 100) s.reactionSpeed = perCard.reactionSpeed;
      if (perCard.colorMode === 'custom') {
        var style = perCard.colorStyle || 'gradient';
        if (perCard.c1) s.c1 = perCard.c1;
        if (style === 'single') { s.c2 = s.c1; }
        else if (perCard.c2) { s.c2 = perCard.c2; }
      } else if (perCard.colorMode === 'theme') {
        // let theme colors come from context (already resolved in ctxSettings)
        if (ctxSettings && ctxSettings.color1) s.c1 = ctxSettings.color1;
        if (ctxSettings && ctxSettings.color2) s.c2 = ctxSettings.color2;
      } else {
        if (perCard.c1) s.c1 = perCard.c1;
        if (perCard.c2) s.c2 = perCard.c2;
      }
    }
    return s;
  }

  function ensureCornerSpans(el) {
    if (el.querySelector('.bd-corner')) return;
    ['tl','tr','bl','br'].forEach(function (pos) {
      var s = document.createElement('span');
      s.className = 'bd-corner bd-corner-' + pos;
      el.appendChild(s);
    });
  }
  function removeCornerSpans(el) {
    el.querySelectorAll('.bd-corner').forEach(function (n) { n.remove(); });
  }
  function ensureDrawSvg(el) {
    if (el.querySelector('.bd-draw-border')) return;
    var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('class', 'bd-draw-border');
    svg.setAttribute('aria-hidden', 'true');
    var rect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
    rect.setAttribute('x', '1.5');
    rect.setAttribute('y', '1.5');
    svg.appendChild(rect);
    el.appendChild(svg);
    var update = function() {
      var w = el.offsetWidth || 0;
      var h = el.offsetHeight || 0;
      if (!w || !h) return;
      var cs = window.getComputedStyle(el);
      var radius = parseFloat(cs.borderTopLeftRadius) || 18;
      radius = Math.max(0, Math.min(radius, (w - 3) / 2, (h - 3) / 2));
      svg.setAttribute('viewBox', '0 0 ' + w + ' ' + h);
      svg.style.width = w + 'px';
      svg.style.height = h + 'px';
      rect.setAttribute('width', Math.max(0, w - 3));
      rect.setAttribute('height', Math.max(0, h - 3));
      rect.setAttribute('rx', radius.toFixed(2));
      rect.setAttribute('ry', radius.toFixed(2));
      // perimeter of rounded rect: 2*(W+H) - 8*r + 2*pi*r
      var W = Math.max(0, w - 3);
      var H = Math.max(0, h - 3);
      var perim = Math.round(2 * (W + H) - (8 - 2 * Math.PI) * radius);
      el.style.setProperty('--bd-draw-perim', perim + 'px');
    };
    update();
    // refresh after layout settles
    setTimeout(update, 60);
    setTimeout(update, 250);
    if (window.ResizeObserver) {
      var ro = new ResizeObserver(function(){ update(); });
      ro.observe(el);
      el._bdDrawRo = ro;
    }
  }
  function removeDrawSvg(el) {
    var s = el.querySelector('.bd-draw-border');
    if (s) s.remove();
    if (el._bdDrawRo) { try { el._bdDrawRo.disconnect(); } catch(e) {} el._bdDrawRo = null; }
    el.style.removeProperty('--bd-draw-perim');
  }
  function ensureGlare(el) {
    if (el.querySelector('.bd-tilt-glare')) return;
    var g = document.createElement('span');
    g.className = 'bd-tilt-glare';
    el.appendChild(g);
  }
  function removeGlare(el) {
    var g = el.querySelector('.bd-tilt-glare');
    if (g) g.remove();
  }

  function applyToElement(el, ctxSettings) {
    if (!el) return;
    var per = readPerCard(el);
    var s = resolve(ctxSettings, per);

    cleanClasses(el, 'bd-anim-', ANIMS);
    cleanClasses(el, 'bd-touch-', TOUCHES);
    cleanReactionClasses(el);
    el.classList.remove('bd-card-anim-target');

    // always set vars so per-card can override even when no anim
    el.style.setProperty('--bd-card-speed', s.speed + 'ms');
    el.style.setProperty('--bd-card-reaction-speed', (s.reactionSpeed || s.speed || 800) + 'ms');
    el.style.setProperty('--bd-card-c1', s.c1);
    el.style.setProperty('--bd-card-c2', s.c2);

    if (s.animation === 'none' && s.touch === 'none') {
      removeCornerSpans(el);
      removeDrawSvg(el);
      removeGlare(el);
      unbindTilt(el);
      unbindTiltPress(el);
      removeFlipBack(el);
      return;
    }

    el.classList.add('bd-card-anim-target');
    if (s.animation !== 'none') el.classList.add('bd-anim-' + s.animation);
    if (s.touch !== 'none') el.classList.add('bd-touch-' + s.touch);

    // structural extras
    if (s.animation === 'corners') ensureCornerSpans(el); else removeCornerSpans(el);
    if (s.animation === 'border-draw') ensureDrawSvg(el); else removeDrawSvg(el);
    if (s.animation === 'tilt') { ensureGlare(el); bindTilt(el); } else { removeGlare(el); unbindTilt(el); }
    if (s.touch === 'tilt-press') bindTiltPress(el); else unbindTiltPress(el);

    // flip-peek needs back face
    if (s.touch === 'flip-peek') ensureFlipBack(el); else removeFlipBack(el);
  }

  function ensureFlipBack(el) {
    if (el.querySelector('.bd-flip-back')) return;
    // Wrap existing content in a face wrapper if not already
    if (!el.querySelector('.bd-flip-front')) {
      var front = document.createElement('div');
      front.className = 'bd-flip-front';
      while (el.firstChild) front.appendChild(el.firstChild);
      el.appendChild(front);
    }
    var back = document.createElement('div');
    back.className = 'bd-flip-back';
    back.innerHTML = '<div class="bd-flip-back-inner"><div class="bd-flip-icon">✦</div><div class="bd-flip-title">' + (document.title ? document.title.split('—')[0].trim() : 'Baloch Diamond') + '</div><div class="bd-flip-text">Tap to flip back</div></div>';
    el.appendChild(back);
  }
  function removeFlipBack(el) {
    var back = el.querySelector('.bd-flip-back');
    var front = el.querySelector('.bd-flip-front');
    if (back) back.remove();
    if (front) {
      while (front.firstChild) el.appendChild(front.firstChild);
      front.remove();
    }
    el.classList.remove('is-bd-flipped');
  }

  // Tilt (hover) for animation "tilt"
  function bindTilt(el) {
    if (el._bdTiltBound) return;
    el._bdTiltBound = true;
    var max = 10;
    el.addEventListener('mousemove', el._bdTiltMove = function (e) {
      var r = el.getBoundingClientRect();
      var x = (e.clientX - r.left) / r.width;
      var y = (e.clientY - r.top) / r.height;
      var rx = (0.5 - y) * max * 2;
      var ry = (x - 0.5) * max * 2;
      el.style.transform = 'perspective(900px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) translateY(-6px)';
      var glare = el.querySelector('.bd-tilt-glare');
      if (glare) glare.style.background = 'radial-gradient(circle at ' + (x*100).toFixed(0) + '% ' + (y*100).toFixed(0) + '%, rgba(255,255,255,0.45), rgba(255,255,255,0.0) 55%)';
    });
    el.addEventListener('mouseleave', el._bdTiltLeave = function () {
      el.style.transition = 'transform .35s ease, box-shadow .3s ease';
      el.style.transform = '';
      var glare = el.querySelector('.bd-tilt-glare');
      if (glare) glare.style.background = '';
      setTimeout(function(){ el.style.transition = ''; }, 380);
    });
    el.addEventListener('mouseenter', el._bdTiltEnter = function () {
      el.style.transition = 'transform .08s ease, box-shadow .3s ease';
    });
  }
  function unbindTilt(el) {
    if (!el._bdTiltBound) return;
    el.removeEventListener('mousemove', el._bdTiltMove);
    el.removeEventListener('mouseleave', el._bdTiltLeave);
    el.removeEventListener('mouseenter', el._bdTiltEnter);
    el._bdTiltBound = false;
    el.style.transform = '';
    el.style.transition = '';
  }

  function bindTiltPress(el) {
    if (el._bdTiltPressBound) return;
    el._bdTiltPressBound = true;
  }
  function unbindTiltPress(el) { el._bdTiltPressBound = false; }

  function applyContext(key, settings, selector) {
    var els = document.querySelectorAll(selector);
    els.forEach(function (el) { applyToElement(el, settings); });
  }

  function cleanupElement(el) {
    cleanClasses(el, 'bd-anim-', ANIMS);
    cleanClasses(el, 'bd-touch-', TOUCHES);
    cleanReactionClasses(el);
    el.classList.remove('bd-card-anim-target');
    removeCornerSpans(el);
    removeDrawSvg(el);
    removeGlare(el);
    unbindTilt(el);
    unbindTiltPress(el);
    removeFlipBack(el);
    el.style.removeProperty('--bd-card-speed');
    el.style.removeProperty('--bd-card-c1');
    el.style.removeProperty('--bd-card-c2');
    el.style.removeProperty('transform');
    el.style.removeProperty('transition');
  }

  function refresh() {
    var config = getConfig();
    var targeted = [];
    Object.keys(config).forEach(function (key) {
      var ctx = config[key];
      if (!ctx || !ctx.selector) return;
      var settings = ctx.settings || ctx;
      try {
        document.querySelectorAll(ctx.selector).forEach(function (el) {
          targeted.push(el);
          applyToElement(el, settings);
        });
      } catch (e) {
        // invalid selector - skip
      }
    });
    // Clean up elements that were previously animated but are no longer targeted
    document.querySelectorAll('.bd-card-anim-target').forEach(function (el) {
      if (targeted.indexOf(el) === -1) {
        cleanupElement(el);
      }
    });
  }

  function getReactionSpeed(el) {
    var v = parseInt(getComputedStyle(el).getPropertyValue('--bd-card-reaction-speed'), 10);
    if (!v || v < 100) {
      // fallback to animation speed / data attr
      v = parseInt(getComputedStyle(el).getPropertyValue('--bd-card-speed'), 10);
    }
    if (!v || v < 100) {
      var d = el.dataset || {};
      v = d.bdReactionSpeed ? parseInt(d.bdReactionSpeed, 10) : (d.bdSpeed ? parseInt(d.bdSpeed, 10) : 800);
    }
    v = v || 800;
    if (v < 100) v = 100;
    if (v > 20000) v = 20000;
    return v;
  }

  // Touch/click reactions (delegated)
  function handleTap(el, e) {
    if (!el) return;
    var touch = null;
    TOUCHES.forEach(function (t) { if (el.classList.contains('bd-touch-' + t)) touch = t; });
    if (!touch) return;

    var spd = getReactionSpeed(el);

    if (touch === 'ripple') {
      var r = el.getBoundingClientRect();
      var x = (e.clientX || (r.left + r.width/2)) - r.left;
      var y = (e.clientY || (r.top + r.height/2)) - r.top;
      var size = Math.max(r.width, r.height);
      var s = document.createElement('span');
      s.className = 'bd-ripple';
      s.style.width = s.style.height = size + 'px';
      s.style.left = (x - size/2) + 'px';
      s.style.top = (y - size/2) + 'px';
      s.style.animationDuration = spd + 'ms';
      el.appendChild(s);
      setTimeout(function(){ s.remove(); }, spd);
    } else if (touch === 'press-pop') {
      el.classList.remove('bd-released'); el.classList.add('bd-pressed');
      setTimeout(function(){ el.classList.remove('bd-pressed'); el.classList.add('bd-released'); }, Math.max(80, Math.round(spd * 0.18)));
      setTimeout(function(){ el.classList.remove('bd-released'); }, Math.max(200, Math.round(spd * 0.75)));
    } else if (touch === 'flip-peek') {
      el.classList.toggle('is-bd-flipped');
      el._bdFlipJustToggled = true;
      // prevent the subsequent click from navigating away so the flip is visible
      el._bdBlockClickOnce = true;
      setTimeout(function(){ el._bdBlockClickOnce = false; el._bdFlipJustToggled = false; }, Math.max(300, Math.round(spd * 0.7)));
    } else if (touch === 'glow-burst') {
      el.classList.remove('bd-burst'); void el.offsetWidth; el.classList.add('bd-burst');
      setTimeout(function(){ el.classList.remove('bd-burst'); }, spd);
    } else if (touch === 'shake') {
      el.classList.remove('bd-shake'); void el.offsetWidth; el.classList.add('bd-shake');
      setTimeout(function(){ el.classList.remove('bd-shake'); }, spd);
    } else if (touch === 'rotate-pop') {
      el.classList.remove('bd-pop'); void el.offsetWidth; el.classList.add('bd-pop');
      setTimeout(function(){ el.classList.remove('bd-pop'); }, spd);
    } else if (touch === 'border-flash') {
      var flash = document.createElement('span');
      flash.className = 'bd-border-flash-el';
      flash.style.animationDuration = spd + 'ms';
      el.appendChild(flash);
      setTimeout(function(){ flash.remove(); }, spd);
    } else if (touch === 'bounce-up') {
      el.classList.remove('bd-bounce'); void el.offsetWidth; el.classList.add('bd-bounce');
      setTimeout(function(){ el.classList.remove('bd-bounce'); }, spd);
    } else if (touch === 'tilt-press') {
      var r2 = el.getBoundingClientRect();
      var px = ((e.clientX || (r2.left + r2.width/2)) - r2.left) / r2.width;
      var py = ((e.clientY || (r2.top + r2.height/2)) - r2.top) / r2.height;
      var rx = (0.5 - py) * 16;
      var ry = (px - 0.5) * 16;
      el.style.transition = 'transform ' + Math.max(80, Math.round(spd * 0.15)) + 'ms ease';
      el.style.transform = 'perspective(900px) rotateX(' + rx.toFixed(1) + 'deg) rotateY(' + ry.toFixed(1) + 'deg) scale(0.98)';
      setTimeout(function(){
        el.style.transition = 'transform ' + Math.max(180, Math.round(spd * 0.55)) + 'ms cubic-bezier(.2,1.1,.4,1)';
        el.style.transform = '';
      }, Math.max(80, Math.round(spd * 0.22)));
    } else if (touch === 'spark-burst') {
      var r3 = el.getBoundingClientRect();
      var ox = (e.clientX || (r3.left + r3.width/2)) - r3.left;
      var oy = (e.clientY || (r3.top + r3.height/2)) - r3.top;
      var c1 = getComputedStyle(el).getPropertyValue('--bd-card-c1').trim() || '#6C2BD9';
      var c2 = getComputedStyle(el).getPropertyValue('--bd-card-c2').trim() || '#D4A017';
      var colors = [c1, c2, '#ffffff'];
      for (var i=0;i<12;i++) {
        var spk = document.createElement('span');
        spk.className = 'bd-spark';
        var ang = (Math.PI * 2 / 12) * i;
        var dist = 40 + Math.random()*50;
        spk.style.left = (ox - 5) + 'px';
        spk.style.top = (oy - 5) + 'px';
        spk.style.setProperty('--sx', Math.cos(ang)*dist + 'px');
        spk.style.setProperty('--sy', Math.sin(ang)*dist + 'px');
        spk.style.background = colors[i % colors.length];
        spk.style.width = spk.style.height = (6 + Math.random()*8) + 'px';
        spk.style.animationDuration = spd + 'ms';
        el.appendChild(spk);
        (function(node){ setTimeout(function(){ node.remove(); }, spd); })(spk);
      }
      el.style.transition = 'transform ' + Math.max(80, Math.round(spd * 0.15)) + 'ms ease';
      el.style.transform = 'scale(0.985)';
      setTimeout(function(){ el.style.transform = ''; }, Math.max(80, Math.round(spd * 0.18)));
    }
  }

  function undoTapReaction(el) {
    if (!el) return;
    // remove transient reaction classes
    el.classList.remove('bd-pressed','bd-released','bd-burst','bd-shake','bd-pop','bd-bounce','bd-card-tilt-active');
    // remove transient elements
    el.querySelectorAll('.bd-ripple,.bd-spark,.bd-border-flash-el').forEach(function(n){ n.remove(); });
    // reset temporary inline transforms from tilt-press / spark-burst
    if (el.classList.contains('bd-touch-tilt-press') || el.classList.contains('bd-touch-spark-burst')) {
      el.style.transform = '';
      el.style.transition = '';
    }
    // undo flip-peek toggle
    if (el.classList.contains('bd-touch-flip-peek') && el._bdFlipJustToggled) {
      el.classList.toggle('is-bd-flipped');
      el._bdFlipJustToggled = false;
      el._bdBlockClickOnce = false;
    }
  }

  var bdTap = { el: null, x: 0, y: 0, id: null, fired: false, t: 0 };

  function onCardPointerDown(e) {
    if (e.button !== 0) return;
    var el = e.target.closest('.bd-card-anim-target');
    if (!el) return;
    bdTap = { el: el, x: e.clientX, y: e.clientY, id: e.pointerId, fired: false, t: Date.now() };
    // fire immediately for instant feedback (even on light touch / hold)
    handleTap(el, e);
    bdTap.fired = true;
    bdTap.lastFire = Date.now();
  }
  document.addEventListener('pointerdown', onCardPointerDown, { passive: true });

  document.addEventListener('pointermove', function(e){
    if (!bdTap.el || !bdTap.fired) return;
    if (bdTap.id !== null && e.pointerId !== bdTap.id) return;
    var dx = Math.abs(e.clientX - bdTap.x);
    var dy = Math.abs(e.clientY - bdTap.y);
    if (dx > 10 || dy > 10) {
      // scroll/drag detected - undo the accidental reaction
      undoTapReaction(bdTap.el);
      bdTap.el = null;
      bdTap.fired = false;
    }
  }, { passive: true });

  document.addEventListener('pointerup', function(){ bdTap.id = null; }, { passive: true });
  document.addEventListener('pointercancel', function(){
    if (bdTap.el && bdTap.fired) undoTapReaction(bdTap.el);
    bdTap.el = null; bdTap.fired = false;
  }, { passive: true });

  // Also trigger on click (fallback / keyboard-like activation). Dedupe if pointerdown already fired.
  document.addEventListener('click', function (e) {
    var el = e.target.closest('.bd-card-anim-target');
    if (!el) return;
    // flip-peek: block the click navigation when we just toggled
    if (el._bdBlockClickOnce) {
      e.preventDefault();
      e.stopPropagation();
      el._bdBlockClickOnce = false;
      el._bdFlipJustToggled = false;
      return;
    }
    // if pointerdown already handled this interaction very recently, don't double-fire
    if (bdTap.fired && bdTap.el === el && (Date.now() - (bdTap.lastFire || 0)) < 700) {
      return;
    }
    if (e.button !== 0) return;
    handleTap(el, e);
  }, false);

  // Observe for dynamically added cards (load more)
  var obs = null;
  function isOwnEffectNode(node) {
    if (!node || node.nodeType !== 1) return false;
    var cl = node.classList;
    if (!cl) return false;
    return cl.contains('bd-ripple') || cl.contains('bd-spark') || cl.contains('bd-border-flash-el') ||
           cl.contains('bd-corner') || cl.contains('bd-draw-border') || cl.contains('bd-tilt-glare') ||
           cl.contains('bd-flip-back') || cl.contains('bd-flip-front');
  }
  function observe() {
    if (obs || !window.MutationObserver) return;
    obs = new MutationObserver(function (mutations) {
      var needs = false;
      mutations.forEach(function (m) {
        if (m.addedNodes && m.addedNodes.length) {
          for (var i = 0; i < m.addedNodes.length; i++) {
            var n = m.addedNodes[i];
            if (!isOwnEffectNode(n)) { needs = true; break; }
          }
        }
      });
      if (needs) {
        // debounce
        clearTimeout(observe._t);
        observe._t = setTimeout(refresh, 60);
      }
    });
    obs.observe(document.body, { childList: true, subtree: true });
  }

  function init() {
    refresh();
    observe();
  }

  window.bdCardAnimations = {
    refresh: refresh,
    applyContext: applyContext,
    getConfig: getConfig,
    setContextSettings: function (key, settings) {
      var cfg = getConfig();
      if (!cfg[key]) cfg[key] = { selector: '', settings: {} };
      cfg[key].settings = Object.assign({}, cfg[key].settings || {}, settings);
      window.bdCardConfig = window.bdCardConfig || { contexts: cfg };
      window.bdCardConfig.contexts = cfg;
      refresh();
    }
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
