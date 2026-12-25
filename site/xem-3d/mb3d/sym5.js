/* Sun Symphony 5 dung theo phoi canh: vach kinh xanh, khung doc dat nung, mai bac thang co gian go, khoi de khung toi, vuon va be boi goc canh tren mai khoi de */
export default function (THREE, K) {
  const {bld, add, wall, flat, tree, cvTex, lam, lm, rng, PH, LV, inPoly, dSeg} = K, DAT = '#98583f';
  // mat dung: 4 gian x 4 tang. loai 0: khung dat nung day; loai 1: kinh nhieu, khung thua; loai 2: vach kinh goc
  const mat = (loai) => { const T = cvTex(1024, 1024, (g, W, H) => { const R = rng(41 + loai * 7), bw = W / 4, fh = H / 4;
    for (let f = 0; f < 4; f++) for (let b = 0; b < 4; b++) { const x = b * bw, y = f * fh, am = loai < 2 && R() < .07, q = g.createLinearGradient(x, y, x + bw * .5, y + fh), s = R() * 14 | 0, m = (a, d, e) => `rgb(${a + s},${d + s},${e + s})`;
      (am ? ['#e6d3ac', '#b59a72', '#7c6a54'] : loai === 2 ? [m(178, 212, 222), m(126, 172, 188), m(88, 134, 152)] : [m(150, 186, 200), m(94, 136, 156), m(56, 88, 108)]).forEach((c, i) => q.addColorStop(i / 2, c)); g.fillStyle = q; g.fillRect(x, y, bw, fh);
      g.fillStyle = 'rgba(255,255,255,.2)'; g.beginPath(); g.moveTo(x + bw * .34, y); g.lineTo(x + bw * .58, y); g.lineTo(x + bw * .36, y + fh); g.lineTo(x + bw * .12, y + fh); g.fill();
      g.fillStyle = loai === 2 ? 'rgba(236,246,248,.75)' : 'rgba(38,52,62,.8)'; for (const k of loai === 2 ? [.5] : [.33, .67]) g.fillRect(x + bw * k - 2, y, 4, fh);
      if (loai < 2 && (b + f * 2 + loai) % 3 === 0) { g.fillStyle = 'rgba(30,42,50,.5)'; g.fillRect(x + 20, y + 14, bw - 40, fh - 14); g.fillStyle = 'rgba(214,234,240,.6)'; g.fillRect(x + 16, y + fh * .62, bw - 32, fh * .38 - 6); g.fillStyle = '#f3efe6'; g.fillRect(x + 16, y + fh * .6, bw - 32, 6); } }
    g.fillStyle = '#f1ede4'; for (let f = 0; f <= 4; f++) g.fillRect(0, f * fh - 7, W, 14);
    if (loai < 2) { g.fillStyle = DAT; for (let b = 0; b <= 4; b++) g.fillRect(b * bw - (loai ? 11 : 17), 0, loai ? 22 : 34, H); if (!loai) { g.fillStyle = '#aa684d'; for (let b = 0; b < 4; b += 2) g.fillRect(b * bw + bw / 2 - 8, 0, 16, H); g.fillStyle = DAT; g.fillRect(0, -12, W, 24); g.fillRect(0, H - 12, W, 24); } } else { g.fillStyle = '#eef4f4'; for (let b = 0; b <= 4; b += 2) g.fillRect(b * bw - 6, 0, 12, H); } }, true); T.repeat.set(.25, .25); return lm(T, .38); };
  const M0 = mat(0), M1 = mat(1), M2 = mat(2);
  // khoi de: khung toi mau, hai tang kinh, den am ben trong
  const MD = lm((() => { const T = cvTex(1024, 768, (g, W, H) => { const R = rng(5), n = 8, bw = W / n; g.fillStyle = '#4a3b33'; g.fillRect(0, 0, W, H); for (const [y, h, a, b, c] of [[26, H * .38, '#a9c0c8', '#7d98a3', '#c9b48e'], [H * .46, H * .5, '#93a9b0', '#c9a878', '#f3cf92']]) for (let i = 0; i < n; i++) { const q = g.createLinearGradient(0, y, 0, y + h); q.addColorStop(0, a); q.addColorStop(.55, b); q.addColorStop(1, c); g.fillStyle = q; g.fillRect(i * bw + 9, y, bw - 18, h); g.fillStyle = 'rgba(48,38,32,.75)'; g.fillRect(i * bw + bw / 2 - 2, y, 4, h); g.fillRect(i * bw + 9, y + h * .3, bw - 18, 3); if (R() < .5) { g.fillStyle = 'rgba(255,226,168,.4)'; g.fillRect(i * bw + 14, y + h * .45, bw - 28, h * .5); } }
    g.fillStyle = '#d8c8b2'; g.fillRect(0, H * .43, W, 12); g.fillRect(0, 6, W, 9); }, true); T.repeat.set(.25, 1); return T; })(), .4);
  const m = (c) => lam({color: c}), NAU = m(0x84503c), DN = m(0x9c5f47), TOI = m(0x44362f), TRG = m(0xf4efe6), KEM = m(0xe6dccb), GO = m(0xb78058), CO = m(0x8fb35e), LA = m(0x5f8a3c), NUOC = new THREE.MeshLambertMaterial({color: 0x37b4d6, emissive: 0x1b7f9e, emissiveIntensity: .45, side: THREE.DoubleSide});
  const lat = cvTex(256, 256, (g) => { g.fillStyle = '#d9c3a8'; g.fillRect(0, 0, 256, 256); const R = rng(9); for (let y = 0; y < 8; y++) for (let x = 0; x < 4; x++) { g.fillStyle = ['#dcc7ae', '#d2b99b', '#e1cfb8'][R() * 3 | 0]; g.fillRect(x * 64 + 1, y * 32 + 1, 62, 30); } }, true), LAT = lam({map: lat}), da = cvTex(256, 256, (g) => { g.fillStyle = '#dedad0'; g.fillRect(0, 0, 256, 256); g.strokeStyle = '#cbc6ba'; g.lineWidth = 2; for (let i = 0; i <= 256; i += 64) { g.strokeRect(i, 0, 64, 256); g.strokeRect(0, i, 256, 64); } }, true), DA = lam({map: da});
  const box = new THREE.BoxGeometry(1, 1, 1);
  const hop = (mt, L, bong = true) => { if (!L.length) return; const o = new THREE.InstancedMesh(box.clone(), mt, L.length), d = new THREE.Object3D(); L.forEach(([x, y, z, a, b, c, r = 0], i) => { d.position.set(x, y + b / 2, z); d.rotation.y = -r; d.scale.set(a, b, c); d.updateMatrix(); o.setMatrixAt(i, d.matrix); }); o.castShadow = bong; o.receiveShadow = true; o.frustumCulled = false; bld.add(o); };
  const canh = (P) => { let s = 0; P.forEach(([x, y], i) => { const [a, b] = P[(i + 1) % P.length]; s += x * b - a * y; }); s = Math.sign(s); return P.map(([x, y], i) => { const [a, b] = P[(i + 1) % P.length], L = Math.hypot(a - x, b - y) || 1; return {x, y, a, b, L, ux: (a - x) / L, uy: (b - y) / L, nx: (b - y) / L * s, ny: -(a - x) / L * s, r: Math.atan2(b - y, a - x)}; }); };
  const thu = (P, k) => { const C = canh(P), n = P.length; return P.map((p, i) => { const e = C[(i + n - 1) % n], f = C[i], c = 1 + e.nx * f.nx + e.ny * f.ny; return c < .25 ? [p[0] - f.nx * k, p[1] - f.ny * k] : [p[0] - (e.nx + f.nx) * k / c, p[1] - (e.ny + f.ny) * k / c]; }); };
  const uv = (k) => (x, y) => [x / k, y / k];
  const kinhGoc = (e, h0, h1) => { const g = new THREE.BufferGeometry(), o = .3, n = Math.max(1, Math.round(e.L / 4)), v = (h1 - h0) / LV; g.setAttribute('position', new THREE.Float32BufferAttribute([e.x + e.nx * o, h0, e.y + e.ny * o, e.a + e.nx * o, h0, e.b + e.ny * o, e.a + e.nx * o, h1, e.b + e.ny * o, e.x + e.nx * o, h1, e.y + e.ny * o], 3)); g.setAttribute('normal', new THREE.Float32BufferAttribute([0, 1, 2, 3].flatMap(() => [e.nx, 0, e.ny]), 3)); g.setAttribute('uv', new THREE.Float32BufferAttribute([0, 0, n, 0, n, v, 0, v], 2)); g.setIndex([0, 1, 2, 0, 2, 3]); add(bld, g, M2, false, true); };

  function khoi(P, h, het, kieu, tuDo, i0) { // mot khoi thap: tuong, gan doc noi, dai ngang, mai
    add(bld, wall(P, PH, h, 4, (y) => (y - PH) / LV), kieu ? M1 : M0); const C = canh(P), G = [], B = [];
    C.forEach((e, i) => { if (!tuDo(e)) return; const k = kinhCua(e, kieu); if (k) kinhGoc(e, PH, h); const n = Math.max(1, Math.round(e.L / (k ? 10 : 8))); for (let j = 0; j <= n; j++) { const t = Math.min(e.L - .3, Math.max(.3, j / n * e.L)); G.push([e.x + e.ux * t + e.nx * .35, PH, e.y + e.uy * t + e.ny * .35, k && j && j < n ? .22 : .55, h - PH + (het ? 1.4 : -.6), .8, e.r]); }
      if (!k) for (let y = PH + LV * 4; y < h - 2; y += LV * 4) B.push([(e.x + e.a) / 2 + e.nx * .3, y - .3, (e.y + e.b) / 2 + e.ny * .3, e.L, .7, .7, e.r]); });
    hop(DN, G); hop(NAU, B, false); if (het) mai(P, h, i0); }
  let kinhCua = () => false;
  function mai(P, h, i0) { // san mai: tuong chan, vuon, gian go dat nung
    add(bld, flat(P, h + .02, uv(6)), LAT); const V = thu(P, 1.6), C = canh(P), C2 = canh(thu(P, .5)), L = [], T = []; const co = thu(P, 2.2); add(bld, flat(co, h + .3, uv(9)), CO); 
    C.forEach((e) => L.push([(e.x + e.a) / 2, h, (e.y + e.b) / 2, e.L + .5, 1.3, .5, e.r])); hop(NAU, L);
    const cao = i0 === 0 ? 7 : 4.6, cot = [], dam = []; C2.forEach((e) => { const n = Math.max(1, Math.round(e.L / 8)); for (let j = 0; j < n; j++) cot.push([e.x + e.ux * e.L * j / n, h, e.y + e.uy * e.L * j / n, .75, cao, .75, e.r]); dam.push([(e.x + e.a) / 2, h + cao - .1, (e.y + e.b) / 2, e.L + .8, 1.1, 1.3, e.r]); }); hop(DN, cot); hop(DN, dam);
    const X = P.map((q) => q[0]), Y = P.map((q) => q[1]), x0 = Math.min(...X), x1 = Math.max(...X), y0 = Math.min(...Y), y1 = Math.max(...Y), doc = x1 - x0 > y1 - y0, lam1 = [];
    if (i0 !== 1) { const a0 = doc ? x0 : y0, a1 = doc ? x1 : y1; for (let a = a0 + 1; a < a0 + (a1 - a0) * .42; a += 1.5) lam1.push(doc ? [a, h + cao, (y0 + y1) / 2, .35, .5, y1 - y0 - 1, 0] : [(x0 + x1) / 2, h + cao, a, x1 - x0 - 1, .5, .35, 0]); hop(GO, lam1); const cx = doc ? a0 + (a1 - a0) * .62 : (x0 + x1) / 2, cy = doc ? (y0 + y1) / 2 : a0 + (a1 - a0) * .66; hop(KEM, [[cx, h, cy, 8, 3.6, 7]]); }
    const R = rng(11 + i0 * 13); let i = 0; for (let k = 0; k < 60 && i < 16; k++) { const x = x0 + R() * (x1 - x0), y = y0 + R() * (y1 - y0); if (inPoly(V, x, y) && dSeg(P, x, y) > 1.8) tree(bld, x, y, h + .3, .32 + R() * .22, i++); } }

  const HO = [[-28, -13], [-10, -16.5], [2, -7], [5, 6], [-9, 11.5], [-27, 7]];
  function deVuon(pod, thap) { // khoi de hai tang va vuon tren mai
    add(bld, wall(pod, 0, PH, 16, (h) => h / PH), MD); add(bld, flat(pod, PH - .02, uv(8)), LAT); const C = canh(pod), cot = [], dai = [], hien = [], bon = [], bui = [];
    C.forEach((e) => { const n = Math.max(1, Math.round(e.L / 8)); for (let j = 0; j <= n; j++) cot.push([e.x + e.ux * e.L * j / n + e.nx * .4, 0, e.y + e.uy * e.L * j / n + e.ny * .4, .9, PH + .6, 1.1, e.r]); const mx = (e.x + e.a) / 2, my = (e.y + e.b) / 2; dai.push([mx + e.nx * .5, PH - .3, my + e.ny * .5, e.L + 1.4, 1.5, 1.2, e.r], [mx + e.nx * .5, 7.6, my + e.ny * .5, e.L + 1, .7, 1.2, e.r]); hien.push([mx + e.nx * 1.8, 4.6, my + e.ny * 1.8, e.L - 2, .28, 2.6, e.r]); });
    hop(TOI, cot); hop(TOI, dai); hop(NAU, hien);
    // be boi goc canh, vien go dat nung
    add(bld, flat(thu(HO, -5), PH + .03, uv(5)), lam({color: 0xb9694b})); add(bld, flat(thu(HO, -1.1), PH + .1, uv(5)), TRG); add(bld, flat(HO, PH + .16, uv(5)), NUOC, false);
    const trong = (x, y, k) => inPoly(pod, x, y) && dSeg(pod, x, y) > k && !thap.some((P) => inPoly(P, x, y) || dSeg(P, x, y) < 2.4), xaHo = (x, y, k) => !inPoly(HO, x, y) && dSeg(HO, x, y) > k;
    // bon cay men canh toa va men mep khoi de
    const vuon = [[[-44, 14], [-30, 11], [-24, 20], [-31, 28], [-44, 27]], [[-19, 16], [-6, 16], [4, 12], [12, 20], [6, 31], [-14, 30]], [[10, 2], [21, 4], [22, 30], [16, 34], [14, 16]], [[-44, -16], [-33, -17], [-32, 4], [-44, 6]], [[8, -14], [16, -8], [20, -1], [10, -3]]];
    vuon.forEach((P) => { const Q = P.filter(([x, y]) => inPoly(pod, x, y)); add(bld, wall(Q, PH, PH + .6, 8, () => 0), KEM); add(bld, flat(Q, PH + .6, uv(9)), CO); const R = rng(17 + Math.round(P[0][0] * 3 + 200)); let i = 0; for (let k = 0; k < 90 && i < 11; k++) { const x = P[0][0] - 20 + R() * 60, y = P[0][1] - 25 + R() * 60; if (inPoly(Q, x, y) && dSeg(Q, x, y) > .8) { tree(bld, x, y, PH + .6, i < 5 ? .62 + R() * .3 : .3 + R() * .16, i++); } } });
    // choi trang va ghe doc mep khoi de
    const mai2 = [], tru = [], ghe = []; C.forEach((e) => { const n = Math.floor(e.L / 10.5); for (let j = 0; j < n; j++) { const t = (j + .5) * e.L / n, x = e.x + e.ux * t - e.nx * 5, y = e.y + e.uy * t - e.ny * 5; if (!trong(x, y, 3)) continue; mai2.push([x, PH + 3.1, y, 5.2, .28, 4.4, e.r]); for (const [p, q] of [[-2.3, -1.9], [2.3, -1.9], [-2.3, 1.9], [2.3, 1.9]]) tru.push([x + e.ux * p + e.nx * q, PH, y + e.uy * p + e.ny * q, .16, 3.1, .16, e.r]); ghe.push([x, PH, y, 3.4, .6, 1.8, e.r]); }
      for (let t = 1.5; t < e.L; t += 3) { const x = e.x + e.ux * t - e.nx * 1.3, y = e.y + e.uy * t - e.ny * 1.3; if (trong(x, y, .9)) { bon.push([x, PH, y, 2.8, .9, 1.1, e.r]); bui.push([x, PH + .9, y, 2.6, .8, .9, e.r]); } } });
    hop(TRG, mai2); hop(NAU, tru, false); hop(GO, ghe, false); hop(KEM, bon, false); hop(LA, bui, false);
    const nam = []; canh(HO).forEach((e) => { for (let t = 2.5; t < e.L - 2; t += 3.2) { const x = e.x + e.ux * t + e.nx * 2.9, y = e.y + e.uy * t + e.ny * 2.9; if (trong(x, y, 1)) nam.push([x, PH + .05, y, .8, .45, 2, e.r]); } }); hop(TRG, nam, false);
    // via he sach quanh toa va hang cay duong pho
    const he = thu(pod, -7); add(bld, flat(he, .05, uv(6)), DA, false); let i = 0; canh(thu(pod, -4.8)).forEach((e) => { const n = Math.round(e.L / 9); for (let j = 0; j < n; j++) tree(bld, e.x + e.ux * e.L * (j + .5) / n, e.y + e.uy * e.L * (j + .5) / n, .05, .72 + (i % 3) * .08, i++); }); }

  return {cao: PH + 28 * LV, dung(TT, pod, hm) { const all = TT.flatMap((T) => T), P0 = all.map((a) => a[0]); deVuon(pod, P0);
    all.forEach(([P, lv, i0], k) => { const h = Math.min(hm, PH + lv * LV); if (h <= PH + .1) return; const x0 = Math.min(...P.map((q) => q[0]));
      kinhCua = (e) => (i0 === 0 && e.nx < -.9) || (i0 === 4 && e.ny > .9) || (i0 === 2 && e.nx > .9 && e.L > 10);
      khoi(P, h, PH + lv * LV <= hm - .1 || hm >= PH + 28 * LV - .1, i0 === 1 || i0 === 4 ? 1 : 0, (e) => { const mx = (e.x + e.a) / 2 + e.nx * .6, my = (e.y + e.b) / 2 + e.ny * .6; return !all.some(([Q, l], j) => j !== k && inPoly(Q, mx, my) && l >= lv); }, i0); }); }};
}
