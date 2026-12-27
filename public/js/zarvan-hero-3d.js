import * as THREE from 'three';

(function initZarvanHero3D() {
  const container = document.getElementById('zarvan-hero-canvas');
  const hero = document.querySelector('.cinema-hero');
  if (!container || !hero) return;

  const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
  renderer.setSize(container.clientWidth || window.innerWidth, container.clientHeight || window.innerHeight);
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.1;
  container.appendChild(renderer.domElement);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(42, (container.clientWidth || window.innerWidth) / (container.clientHeight || window.innerHeight), 0.1, 60);
  camera.position.set(0, 0.1, 7.2);

  // Three-point luxury lighting + sweeping warm rim light
  const ambient = new THREE.AmbientLight(0x1c1b1a, 1.4);
  scene.add(ambient);

  const keyLight = new THREE.DirectionalLight(0xfff1d6, 2.6);
  keyLight.position.set(4.5, 5.5, 5);
  scene.add(keyLight);

  const fillLight = new THREE.DirectionalLight(0x4a3b24, 1.1);
  fillLight.position.set(-5, -2.5, 3);
  scene.add(fillLight);

  const rimLight = new THREE.DirectionalLight(0xd4af37, 3.2);
  rimLight.position.set(1.5, 3.5, -5.5);
  scene.add(rimLight);

  const cursorLight = new THREE.PointLight(0xc9a96e, 2.8, 12, 1.6);
  cursorLight.position.set(1.8, 0.6, 3.2);
  scene.add(cursorLight);

  // Brushed champagne-gold kinetic sculpture with subtle vertex displacement
  const group = new THREE.Group();
  group.position.set(1.55, 0.05, 0);
  scene.add(group);

  const uniforms = {
    uTime: { value: 0 },
    uMorph: { value: reducedMotion ? 0.04 : 0.14 }
  };

  const geo = new THREE.TorusKnotGeometry(1.18, 0.34, 180, 32, 2, 3);
  const mat = new THREE.MeshStandardMaterial({
    color: 0xc9a96e,
    emissive: 0x221706,
    metalness: 0.92,
    roughness: 0.22
  });

  mat.onBeforeCompile = (shader) => {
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
      float disp = vnoise(position * 1.45 + vec3(uTime * 0.32)) * uMorph;
      transformed += normal * disp;
      `
    );
  };

  const sculpture = new THREE.Mesh(geo, mat);
  group.add(sculpture);

  const wireRingGeo = new THREE.TorusGeometry(2.05, 0.01, 12, 120);
  const wireRingMat = new THREE.MeshStandardMaterial({
    color: 0xd4af37,
    metalness: 0.9,
    roughness: 0.25,
    transparent: true,
    opacity: 0.5
  });
  const orbitalRing = new THREE.Mesh(wireRingGeo, wireRingMat);
  orbitalRing.rotation.set(0.9, 0.4, 0.2);
  group.add(orbitalRing);

  // Ambient gold dust particles
  const dustCount = 900;
  const dustGeo = new THREE.BufferGeometry();
  const dustPos = new Float32Array(dustCount * 3);
  for (let i = 0; i < dustCount; i++) {
    dustPos[i * 3] = (Math.random() - 0.5) * 14;
    dustPos[i * 3 + 1] = (Math.random() - 0.5) * 9;
    dustPos[i * 3 + 2] = (Math.random() - 0.5) * 8 - 1;
  }
  dustGeo.setAttribute('position', new THREE.BufferAttribute(dustPos, 3));

  const dustMat = new THREE.PointsMaterial({
    color: 0xd4af37,
    size: 0.032,
    transparent: true,
    opacity: 0.55,
    depthWrite: false,
    blending: THREE.AdditiveBlending
  });
  const dust = new THREE.Points(dustGeo, dustMat);
  scene.add(dust);

  // Responsive placement
  function syncLayout() {
    const w = container.clientWidth || window.innerWidth;
    const h = container.clientHeight || window.innerHeight;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    group.position.x = w < 992 ? 0 : 1.55;
    group.scale.setScalar(w < 576 ? 0.72 : 1.0);
  }
  syncLayout();
  window.addEventListener('resize', syncLayout);

  // Mouse parallax + sweeping rim light
  const ptr = { x: 0, y: 0, tx: 0, ty: 0 };
  if (!reducedMotion) {
    window.addEventListener('pointermove', (e) => {
      ptr.tx = (e.clientX / window.innerWidth) * 2 - 1;
      ptr.ty = -(e.clientY / window.innerHeight) * 2 + 1;
    }, { passive: true });
  }

  // Pause WebGL loop when scrolled past the hero
  let isVisible = true;
  let rafId = null;
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      isVisible = entries[0].isIntersecting;
      if (isVisible && !rafId && !reducedMotion) {
        prev = performance.now();
        rafId = requestAnimationFrame(tick);
      }
    }, { threshold: 0.02 });
    io.observe(hero);
  }

  let prev = performance.now();
  let elapsed = 0;

  function tick(now) {
    if (!isVisible) {
      rafId = null;
      return;
    }
    rafId = requestAnimationFrame(tick);
    const dt = Math.min(0.05, (now - prev) / 1000);
    prev = now;
    elapsed += dt;
    uniforms.uTime.value = elapsed;

    ptr.x += (ptr.tx - ptr.x) * 0.06;
    ptr.y += (ptr.ty - ptr.y) * 0.06;

    sculpture.rotation.y += dt * 0.16;
    sculpture.rotation.x = Math.sin(elapsed * 0.25) * 0.18 + ptr.y * 0.22;
    sculpture.rotation.z = ptr.x * 0.16;

    orbitalRing.rotation.z += dt * 0.22;
    orbitalRing.rotation.x = 0.9 + ptr.y * 0.15;

    rimLight.position.x = 1.5 + ptr.x * 4.5;
    rimLight.position.y = 3.5 + ptr.y * 2.5;
    cursorLight.position.x = 1.5 + ptr.x * 3.2;
    cursorLight.position.y = ptr.y * 2.4;

    camera.position.x += (ptr.x * 0.45 - camera.position.x) * 0.05;
    camera.position.y += (ptr.y * 0.3 + 0.1 - camera.position.y) * 0.05;
    camera.lookAt(0, 0, 0);

    dust.rotation.y += dt * 0.025;
    dust.position.x = -ptr.x * 0.25;

    renderer.render(scene, camera);
  }

  if (reducedMotion) {
    renderer.render(scene, camera);
  } else {
    rafId = requestAnimationFrame(tick);
  }
})();
