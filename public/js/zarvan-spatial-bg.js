import * as THREE from 'three';

(function initZarvanSpatialBg() {
  const container = document.getElementById('zarvan-spatial-bg');
  if (!container) return;

  const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isHome = container.getAttribute('data-hero-mode') === 'true';

  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
  renderer.setSize(window.innerWidth, window.innerHeight);
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.25;
  container.appendChild(renderer.domElement);

  const scene = new THREE.Scene();
  scene.fog = new THREE.FogExp2(0x0a0a0b, 0.038);

  const camera = new THREE.PerspectiveCamera(44, window.innerWidth / window.innerHeight, 0.1, 80);
  camera.position.set(0, 0.2, 7.6);

  // Sweeping Three-Point + Dynamic Cursor Lighting
  const ambient = new THREE.AmbientLight(0x1c1b1a, 1.4);
  scene.add(ambient);

  const keyLight = new THREE.DirectionalLight(0xfff1d6, 3.4);
  keyLight.position.set(5, 6, 5);
  scene.add(keyLight);

  const fillLight = new THREE.DirectionalLight(0x3a2e1c, 1.3);
  fillLight.position.set(-6, -3, 3);
  scene.add(fillLight);

  const rimLight = new THREE.DirectionalLight(0xd4af37, 4.4);
  rimLight.position.set(-2, 4, -6);
  scene.add(rimLight);

  const cursorLight = new THREE.PointLight(0xd4af37, 4.5, 16, 1.4);
  cursorLight.position.set(1.5, 0.5, 3.8);
  scene.add(cursorLight);

  // Architectural Brushed-Gold & Obsidian-Glass Centerpiece
  const centerpiece = new THREE.Group();
  centerpiece.position.set(isHome ? 1.45 : 1.8, 0, 0);
  scene.add(centerpiece);

  const uniforms = {
    uTime: { value: 0 },
    uMorph: { value: reducedMotion ? 0.03 : 0.12 }
  };

  const goldGeo = new THREE.TorusKnotGeometry(1.55, 0.42, 220, 36, 2, 3);
  const goldMat = new THREE.MeshPhysicalMaterial({
    color: 0xd4af37,
    emissive: 0x241704,
    metalness: 0.9,
    roughness: 0.15,
    clearcoat: 1.0,
    clearcoatRoughness: 0.1
  });

  goldMat.onBeforeCompile = (shader) => {
    shader.uniforms.uTime = uniforms.uTime;
    shader.uniforms.uMorph = uniforms.uMorph;
    shader.vertexShader = `
      uniform float uTime;
      uniform float uMorph;
      float hash31(vec3 p) {
        p = fract(p * 0.1031);
        p += dot(p, p.yzx + 33.33);
        return fract((p.x + p.y) * p.z);
      }
      float vnoise(vec3 x) {
        vec3 i = floor(x);
        vec3 f = fract(x);
        f = f * f * (3.0 - 2.0 * f);
        return mix(
          mix(mix(hash31(i + vec3(0,0,0)), hash31(i + vec3(1,0,0)), f.x),
              mix(hash31(i + vec3(0,1,0)), hash31(i + vec3(1,1,0)), f.x), f.y),
          mix(mix(hash31(i + vec3(0,0,1)), hash31(i + vec3(1,0,1)), f.x),
              mix(hash31(i + vec3(0,1,1)), hash31(i + vec3(1,1,1)), f.x), f.y), f.z
        ) * 2.0 - 1.0;
      }
    ` + shader.vertexShader;

    shader.vertexShader = shader.vertexShader.replace(
      '#include <begin_vertex>',
      `
      #include <begin_vertex>
      float disp = vnoise(position * 1.3 + vec3(uTime * 0.28)) * uMorph;
      transformed += normal * disp;
      `
    );
  };

  const goldKnot = new THREE.Mesh(goldGeo, goldMat);
  centerpiece.add(goldKnot);

  // Inner Obsidian-Glass Faceted Monolith
  const monolithGeo = new THREE.IcosahedronGeometry(1.18, 0);
  const monolithMat = new THREE.MeshPhysicalMaterial({
    color: 0x0a0a0b,
    metalness: 0.2,
    roughness: 0.08,
    clearcoat: 1.0,
    clearcoatRoughness: 0.06,
    transparent: true,
    opacity: 0.88
  });
  const monolith = new THREE.Mesh(monolithGeo, monolithMat);
  centerpiece.add(monolith);

  // Outer Orbital Wireframe & Gold Ring
  const ringGeo = new THREE.TorusGeometry(2.55, 0.016, 16, 160);
  const ringMat = new THREE.MeshPhysicalMaterial({
    color: 0xc9a96e,
    metalness: 0.92,
    roughness: 0.16,
    clearcoat: 1.0
  });
  const ring = new THREE.Mesh(ringGeo, ringMat);
  ring.rotation.set(0.85, 0.35, 0.1);
  centerpiece.add(ring);

  const wireGeo = new THREE.IcosahedronGeometry(3.2, 1);
  const wireMat = new THREE.MeshBasicMaterial({
    color: 0xd4af37,
    wireframe: true,
    transparent: true,
    opacity: 0.12
  });
  const wireCage = new THREE.Mesh(wireGeo, wireMat);
  centerpiece.add(wireCage);

  // Dual-Layer Circular Gold Dust Particles (Near Fast + Far Slow)
  function createGlowSprite() {
    const c = document.createElement('canvas');
    c.width = 64; c.height = 64;
    const ctx = c.getContext('2d');
    const g = ctx.createRadialGradient(32, 32, 0, 32, 32, 32);
    g.addColorStop(0, 'rgba(255,244,210,1)');
    g.addColorStop(0.4, 'rgba(212,175,55,0.75)');
    g.addColorStop(1, 'rgba(212,175,55,0)');
    ctx.fillStyle = g;
    ctx.fillRect(0, 0, 64, 64);
    return new THREE.CanvasTexture(c);
  }
  const sprite = createGlowSprite();

  function buildDust(count, radiusMin, radiusMax, size, opacity) {
    const pos = new Float32Array(count * 3);
    for (let i = 0; i < count; i++) {
      const r = radiusMin + Math.random() * (radiusMax - radiusMin);
      const t = Math.random() * Math.PI * 2;
      const p = Math.acos(2 * Math.random() - 1);
      pos[i * 3] = r * Math.sin(p) * Math.cos(t);
      pos[i * 3 + 1] = r * Math.sin(p) * Math.sin(t);
      pos[i * 3 + 2] = r * Math.cos(p);
    }
    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
    const mat = new THREE.PointsMaterial({
      color: 0xd4af37,
      size,
      map: sprite,
      transparent: true,
      opacity,
      depthWrite: false,
      blending: THREE.AdditiveBlending
    });
    return new THREE.Points(geo, mat);
  }

  const nearDust = buildDust(550, 2.8, 6.2, 0.068, 0.9);
  const farDust = buildDust(950, 6.2, 13.5, 0.034, 0.55);
  scene.add(nearDust);
  scene.add(farDust);

  // Responsive Layout
  function syncLayout() {
    const w = window.innerWidth;
    const h = window.innerHeight;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    centerpiece.scale.setScalar(w < 576 ? 0.68 : w < 992 ? 0.85 : 1.0);
  }
  syncLayout();
  window.addEventListener('resize', syncLayout);

  // Scroll + Pointer State
  let targetScroll = 0;
  let smoothScroll = 0;
  const ptr = { x: 0, y: 0, tx: 0, ty: 0 };

  function updateScroll() {
    const max = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
    targetScroll = Math.min(1, Math.max(0, window.scrollY / max));
  }
  updateScroll();
  window.addEventListener('scroll', updateScroll, { passive: true });

  if (!reducedMotion) {
    window.addEventListener('pointermove', (e) => {
      ptr.tx = (e.clientX / window.innerWidth) * 2 - 1;
      ptr.ty = -(e.clientY / window.innerHeight) * 2 + 1;
    }, { passive: true });
  }

  let rafId = null;
  let prev = performance.now();
  let elapsed = 0;
  const lookTarget = new THREE.Vector3(0, 0, 0);

  function tick(now) {
    if (document.hidden) {
      rafId = null;
      return;
    }
    rafId = requestAnimationFrame(tick);
    const dt = Math.min(0.05, (now - prev) / 1000);
    prev = now;
    elapsed += dt;
    uniforms.uTime.value = elapsed;

    smoothScroll += (targetScroll - smoothScroll) * 0.08;
    ptr.x += (ptr.tx - ptr.x) * 0.06;
    ptr.y += (ptr.ty - ptr.y) * 0.06;

    // Scroll-Driven Camera Choreography (Hero -> Bento -> Craft -> Footer)
    const angle = smoothScroll * Math.PI * 1.45;
    const camRadius = 7.4 - Math.sin(smoothScroll * Math.PI) * 1.9;
    const camX = Math.sin(angle) * camRadius * 0.55 + ptr.x * 0.75;
    const camY = (0.5 - smoothScroll) * 2.2 + ptr.y * 0.55;
    const camZ = Math.cos(angle * 0.5) * camRadius;

    camera.position.set(camX, camY, Math.max(4.4, camZ));
    lookTarget.set(
      (isHome ? 0.65 : 0.4) * (1 - smoothScroll * 0.7),
      (smoothScroll - 0.5) * -0.5,
      0
    );
    camera.lookAt(lookTarget);

    // Sculpture & Monolith Choreography
    goldKnot.rotation.y += dt * 0.16;
    goldKnot.rotation.x = Math.sin(elapsed * 0.25) * 0.2 + smoothScroll * 1.2 + ptr.y * 0.22;
    monolith.rotation.y -= dt * 0.22;
    monolith.rotation.z += dt * 0.12;
    ring.rotation.z += dt * 0.24;
    ring.rotation.x = 0.85 + smoothScroll * 0.8 + ptr.y * 0.18;
    wireCage.rotation.y -= dt * 0.08;
    wireCage.scale.setScalar(1 + Math.sin(elapsed * 1.1) * 0.03);

    // Sweeping Key & Rim Lights on Scroll + Cursor
    rimLight.position.x = -2 + Math.sin(smoothScroll * Math.PI * 2) * 5 + ptr.x * 4;
    rimLight.position.y = 4 + ptr.y * 3;
    cursorLight.position.x = centerpiece.position.x + ptr.x * 3.8;
    cursorLight.position.y = ptr.y * 3.0;

    // Dual-Layer Dust Parallax
    nearDust.rotation.y += dt * 0.045;
    nearDust.position.y = -smoothScroll * 2.2;
    nearDust.position.x = -ptr.x * 0.45;
    farDust.rotation.y += dt * 0.015;
    farDust.position.y = -smoothScroll * 0.8;
    farDust.position.x = -ptr.x * 0.15;

    renderer.render(scene, camera);
  }

  document.addEventListener('visibilitychange', () => {
    if (!document.hidden && !rafId && !reducedMotion) {
      prev = performance.now();
      rafId = requestAnimationFrame(tick);
    }
  });

  if (reducedMotion) {
    renderer.render(scene, camera);
  } else {
    rafId = requestAnimationFrame(tick);
  }
})();
