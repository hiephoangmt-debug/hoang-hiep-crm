// Dựng căn sân vườn từ căn gốc (dùng khi dựng sẵn căn mẫu và khi xem từng mã căn theo diện tích sân của tầng)
import { wallLength, pointInPolygon } from './geom.js';
import { uid } from './model.js';

/** Căn sân vườn (tầng 3, trên mái khối đế): lấy căn gốc, thêm sân vườn phía lô gia có tường lửng, cỏ, cây, bàn ghế ngoài trời */
export function gardenUnit(base, spec) {
  const plan = JSON.parse(JSON.stringify(base.plan));
  const xs = plan.walls.flatMap((w) => [w.a.x, w.b.x]), ys = plan.walls.flatMap((w) => [w.a.y, w.b.y]);
  const bb = { x0: Math.min(...xs), y0: Math.min(...ys), x1: Math.max(...xs), y1: Math.max(...ys) };
  const lg = plan.rooms.find((r) => /lô gia/i.test(r.name)) || plan.rooms[0];
  const c = { x: lg.points.reduce((s, p) => s + p.x, 0) / lg.points.length, y: lg.points.reduce((s, p) => s + p.y, 0) / lg.points.length };
  // Mặt gắn sân = cạnh ngoài có lan can của lô gia (mặt tiền); không có thì lấy cạnh gần lô gia nhất
  const nearSide = (pt) => Object.entries({ top: pt.y - bb.y0, bottom: bb.y1 - pt.y, left: pt.x - bb.x0, right: bb.x1 - pt.x }).sort((a, b) => a[1] - b[1])[0];
  const score = { top: 0, bottom: 0, left: 0, right: 0 };
  for (const op of plan.openings) {
    if (op.type !== 'window' || (op.sill || 0) > 0.1 || op.height > 1.3) continue;
    const w = plan.walls.find((x) => x.id === op.wallId);
    if (!w) continue;
    const pt = { x: w.a.x + (w.b.x - w.a.x) * op.t, y: w.a.y + (w.b.y - w.a.y) * op.t };
    const [sd, dist] = nearSide(pt);
    if (dist < 0.4) score[sd] += op.width;
  }
  const best = Object.entries(score).sort((a, b) => b[1] - a[1])[0];
  const side = spec.garden.side || (best[1] > 0 ? best[0] : nearSide(c)[0]);
  // fixDepth: giữ đúng bề rộng sân như bản vẽ (không tự tính theo diện tích) – vd. căn 27 dải 1,4 m cắt chéo nhọn ở cuối
  let D = spec.garden.fixDepth || spec.garden.depth || 3;
  // Hệ toạ độ cục bộ của sân: u dọc mép mặt tiền, v hướng ra ngoài
  const onEdge = (pt) => side === 'top' ? Math.abs(pt.y - bb.y0) < 0.35 : side === 'bottom' ? Math.abs(pt.y - bb.y1) < 0.35 : side === 'left' ? Math.abs(pt.x - bb.x0) < 0.35 : Math.abs(pt.x - bb.x1) < 0.35;
  // Sân chỉ chạy dọc đoạn tường thật của căn ở mặt đó (căn chữ L không bị sân thò ra ngoài phần khuyết)
  const horiz = side === 'top' || side === 'bottom';
  const along = (pt) => (horiz ? pt.x : pt.y);
  const depthOf = (pt) => side === 'top' ? pt.y - bb.y0 : side === 'bottom' ? bb.y1 - pt.y : side === 'left' ? pt.x - bb.x0 : bb.x1 - pt.x;
  // các phòng chạm mép đó (tính cả góc kính bo cong) → khoảng chạy dọc mép của chúng
  const edgeRooms = plan.rooms.filter((r) => Math.min(...r.points.map(depthOf)) < 0.5);
  const pts = edgeRooms.flatMap((r) => r.points);
  // spec.garden.notch = [x0, y0, x1, y1] (m, so với góc khung căn): phần khuyết của căn chữ L cũng là sân (vd. căn 29/32 tầng 3)
  const notch = spec.garden.notch && horiz ? spec.garden.notch : null;
  // spec.garden.span = [u0, u1] (m, dọc mép tính từ góc khung căn): sân chỉ chạy một đoạn mép như bản vẽ (vd. căn 28 tầng 3)
  const sp = spec.garden.span, base0 = horiz ? bb.x0 : bb.y0;
  const e0 = sp ? base0 + sp[0] : notch ? bb.x0 + notch[0] : Math.min(...pts.map(along)) - 0.1, e1 = sp ? base0 + sp[1] : Math.max(...pts.map(along)) + 0.1;
  const notchArea = notch ? (notch[2] - notch[0]) * (notch[3] - notch[1]) : 0;
  const o = horiz ? e0 - bb.x0 : e0 - bb.y0;
  const L = e1 - e0;
  // bán kính bo góc ngoài: theo tỉ lệ chiều sâu sân như bản vẽ (spec.garden.radius), mặc định bo trọn
  const gRad = (d) => (spec.garden.radius ? d * spec.garden.radius : Math.min(d, 3));
  // squareCorner: tầng có sân vườn thì góc căn là góc vuông (sân bo cong bên ngoài thay cho kính bo của căn) – vd. căn 03/26 tầng 3–7
  if (spec.garden.squareCorner) {
    const corner = horiz ? { x: bb.x0, y: side === 'top' ? bb.y0 : bb.y1 } : { x: side === 'left' ? bb.x0 : bb.x1, y: bb.y0 };
    const near = (q) => Math.hypot(q.x - corner.x, q.y - corner.y) < 3.2;
    const arc = plan.walls.filter((w) => wallLength(w) <= 1.6 && near(w.a) && near(w.b) && plan.openings.some((o) => o.wallId === w.id && o.glass));
    if (arc.length >= 2) {
      const ids = new Set(arc.map((w) => w.id));
      const pts = arc.flatMap((w) => [w.a, w.b]);
      // đầu cung trên mép sân (A) và đầu cung trên cạnh hông (B)
      const A = pts.reduce((m, q) => (depthOf(q) < depthOf(m) - 1e-6 || (Math.abs(depthOf(q) - depthOf(m)) < 1e-6 && along(q) > along(m)) ? q : m), pts[0]);
      const sideDist = (q) => (horiz ? Math.abs(q.x - corner.x) : Math.abs(q.y - corner.y));
      const B = pts.reduce((m, q) => (sideDist(q) < sideDist(m) - 1e-6 || (Math.abs(sideDist(q) - sideDist(m)) < 1e-6 && depthOf(q) > depthOf(m)) ? q : m), pts[0]);
      plan.walls = plan.walls.filter((w) => !ids.has(w.id));
      plan.openings = plan.openings.filter((o) => !ids.has(o.wallId));
      // góc vuông thật = giao của 2 mặt tiền đi qua 2 đầu cung (chọn điểm phía cung phình ra)
      const cen = { x: pts.reduce((t, q) => t + q.x, 0) / pts.length, y: pts.reduce((t, q) => t + q.y, 0) / pts.length };
      const c = [{ x: A.x, y: B.y }, { x: B.x, y: A.y }].sort((p1, p2) => Math.hypot(p1.x - cen.x, p1.y - cen.y) - Math.hypot(p2.x - cen.x, p2.y - cen.y))[0];
      for (const [a, b] of [[A, c], [c, B]]) {
        const w = { id: uid(), a: { ...a }, b: { ...b }, thickness: 0.2 };
        plan.walls.push(w);
        const L0 = wallLength(w);
        if (L0 > 1 && Math.abs(depthOf(w.a) - depthOf(w.b)) < 0.05) plan.openings.push({ id: uid(), wallId: w.id, type: 'window', t: 0.5, width: +Math.min(1.4, L0 - 0.4).toFixed(2), sill: 0.9, height: 1.4 });
      }
      // phòng có điểm nằm trên cung → thay cả đoạn cung bằng điểm góc vuông
      const bx = { x0: Math.min(A.x, B.x) - 0.12, x1: Math.max(A.x, B.x) + 0.12, y0: Math.min(A.y, B.y) - 0.12, y1: Math.max(A.y, B.y) + 0.12 };
      const onArc = (q) => q.x > bx.x0 && q.x < bx.x1 && q.y > bx.y0 && q.y < bx.y1 && Math.hypot(q.x - c.x, q.y - c.y) > 0.05;
      for (const r of plan.rooms) {
        if (!r.points.some(onArc)) continue;
        const out = [];
        let put = false;
        for (const q of r.points) { if (onArc(q) && !(Math.hypot(q.x - A.x, q.y - A.y) < 0.12 || Math.hypot(q.x - B.x, q.y - B.y) < 0.12)) { if (!put) { out.push({ ...c }); put = true; } } else out.push(q); }
        r.points = out;
      }
    }
  }
  // wrapCorner: góc căn là kính bo cong (góc tòa) → sân ôm vòng quanh góc bo đó (đồng tâm), chạy xuống tới hết cung
  let Rc = 0;
  if (spec.garden.wrapCorner) {
    const gl = plan.openings.filter((o) => o.glass).map((o) => plan.walls.find((w) => w.id === o.wallId)).filter((w) => w && wallLength(w) <= 1.6);
    for (const w of gl) for (const q of [w.a, w.b]) { const u = along(q) - e0, v = depthOf(q); if (u < 3.5 && v < 3.5) Rc = Math.max(Rc, Math.min(u, v) > 0.05 ? Math.max(u, v) : 0); }
    Rc = Math.max(0.6, Math.min(Rc, 3));
  }
  // Độ sâu sân tự tính cho diện tích thông thủy sân vườn khớp bảng của chủ đầu tư (spec.garden.area)
  if (spec.garden.area && !spec.garden.fixDepth) {
    let L2b = 0;
    if (spec.garden.wrap) {
      const w2 = spec.garden.wrap, hz = w2 === 'top' || w2 === 'bottom';
      const dp = (pt) => w2 === 'top' ? pt.y - bb.y0 : w2 === 'bottom' ? bb.y1 - pt.y : w2 === 'left' ? pt.x - bb.x0 : bb.x1 - pt.x;
      const rp2 = plan.rooms.filter((r) => Math.min(...r.points.map(dp)) < 0.5).flatMap((r) => r.points).map((q) => (hz ? q.x : q.y));
      L2b = Math.max(...rp2) - Math.min(...rp2) + 0.2;
    }
    const area = (d) => notchArea + (Rc ? (L - Rc) * d + (Math.PI / 4) * ((Rc + d) ** 2 - Rc * Rc) : L * d) + (spec.garden.bevel === 'start' ? (d * d) / 2 : spec.garden.bevel === 'endIn' ? -(d * d) / 2 : 0) + (spec.garden.wrap ? (L2b + d) * d - (1 - Math.PI / 4) * d * d : 0) - (spec.garden.round && !Rc ? (1 - Math.PI / 4) * gRad(d) ** 2 : 0);
    let lo = 0.8, hi = 8;
    for (let i = 0; i < 40; i++) { const m = (lo + hi) / 2; if (area(m) > spec.garden.area) hi = m; else lo = m; }
    D = +lo.toFixed(2);
  }
  const P = (u, v) => side === 'top' ? { x: bb.x0 + o + u, y: bb.y0 - v } : side === 'bottom' ? { x: bb.x0 + o + u, y: bb.y1 + v } : side === 'left' ? { x: bb.x0 - v, y: bb.y0 + o + u } : { x: bb.x1 + v, y: bb.y0 + o + u };
  // Bỏ tường + lan can giữa lô gia và sân vườn: lô gia thông thẳng ra sân (không còn hàng thanh rào)
  const inward = { top: [0, 0.3], bottom: [0, -0.3], left: [0.3, 0], right: [-0.3, 0] }[side];
  const lgPoly = lg.points;
  const drop = new Set(plan.walls.filter((w) => {
    if (!onEdge(w.a) || !onEdge(w.b)) return false;
    const m = { x: (w.a.x + w.b.x) / 2 + inward[0], y: (w.a.y + w.b.y) / 2 + inward[1] };
    return pointInPolygon(m, lgPoly);
  }).map((w) => w.id));
  plan.walls = plan.walls.filter((w) => !drop.has(w.id));
  plan.openings = plan.openings.filter((o) => !drop.has(o.wallId));
  // Tường mép dài liền cả phòng khác: chỉ khoét đoạn lan can trước lô gia thành lối thông trống
  for (const o of plan.openings) {
    const w = plan.walls.find((x) => x.id === o.wallId);
    if (!w || !onEdge(w.a) || !onEdge(w.b) || o.type !== 'window' || (o.sill || 0) > 0.1 || o.height > 1.3) continue;
    const m = { x: w.a.x + (w.b.x - w.a.x) * o.t + inward[0], y: w.a.y + (w.b.y - w.a.y) * o.t + inward[1] };
    if (pointInPolygon(m, lgPoly)) { o.gap = true; o.sill = 0; o.height = 2.8; }
  }
  // Lan can sân vườn bằng kính (như bản vẽ): gờ bê tông thấp + tấm kính liền suốt chiều dài
  const wall = (a, b) => {
    const w = { id: uid(), a: P(...a), b: P(...b), thickness: 0.12, height: 1.1 };
    plan.walls.push(w);
    const len = wallLength(w);
    if (len > 0.2) plan.openings.push({ id: uid(), wallId: w.id, type: 'window', t: 0.5, width: +(len - 0.02).toFixed(3), sill: 0.15, height: 0.95, glass: true });
  };
  const wrap = spec.garden.wrap; // mặt thứ hai sân ôm quanh (vd. căn góc 3PN: dọc dãy phòng ngủ + mặt lô gia)
  const cornerAtStart = wrap === 'top' || wrap === 'left';
  // Góc căn bo cong (góc kính bo của toà) → bo tròn góc ngoài của sân cùng phía
  const near = (u) => plan.rooms.some((rm) => rm.points.some((q) => Math.hypot(q.x - P(u, 0).x, q.y - P(u, 0).y) < 0.6));
  // bo góc ngoài của sân theo bản vẽ: phía mép sàn lùi vào khu căn giữa (vd. căn 12 bo trái, căn 17 bo phải)
  const roundStart = !wrap && spec.garden.round === 'start', roundEnd = !wrap && spec.garden.round === 'end';
  void near;
  const RR = gRad(D), NA = 8;
  const arcPts = (start) => { const out = []; for (let i = 0; i <= NA; i++) { const t = (i / NA) * Math.PI / 2; out.push(start ? [RR - RR * Math.sin(t), D - RR + RR * Math.cos(t)] : [L - RR + RR * Math.sin(t), D - RR + RR * Math.cos(t)]); } return out; };
  // spec.garden.bevel = 'start': đầu sân cắt chéo 45° loe ra ngoài (mép ngoài dài hơn mép trong một đoạn = chiều sâu sân), như bản vẽ căn 28
  const bevS = !wrap && spec.garden.bevel === 'start', bevE = !wrap && spec.garden.bevel === 'endIn'; // endIn: cuối sân cắt chéo vào trong (căn 27)
  // sân ôm góc bo: cung ngoài bán kính Rc + D quanh tâm góc căn (Rc, −Rc), khép bằng đoạn ngắn ở cạnh hông căn
  const cw = Rc > 0 && roundStart;
  const Ro = Rc + D, cwArc = [];
  if (cw) for (let i = 0; i <= 16; i++) { const a = (i / 16) * Math.PI / 2; cwArc.push([Rc - Ro * Math.sin(a), -Rc + Ro * Math.cos(a)]); }
  if (cw) { for (let i = 0; i < 16; i++) wall(cwArc[i], cwArc[i + 1]); wall([-D, -Rc], [0, -Rc]); }
  else if (bevS) wall([0, 0], [-D, D]);
  else if (!(wrap && cornerAtStart)) wall([0, 0], [0, roundStart ? D - RR : D]);
  wall([cw ? Rc : bevS ? -D : roundStart ? RR : 0, D], [bevE ? L - D : roundEnd ? L - RR : L, D]);
  if (bevE) wall([L - D, D], [L, 0]);
  else if (!(wrap && !cornerAtStart)) wall([L, roundEnd ? D - RR : D], [L, 0]);
  const aS = roundStart && !cw ? arcPts(true) : null, aE = roundEnd ? arcPts(false) : null;
  for (const a of [aS, aE]) if (a) for (let i = 0; i < NA; i++) wall(a[i], a[i + 1]);
  const near2 = (w) => Math.hypot((w.a.x + w.b.x) / 2 - (side === 'left' ? bb.x0 : bb.x1), (w.a.y + w.b.y) / 2 - bb.y0) < 2.4;
  const gp = [[0, 0], [L, 0], ...(aE ? aE.slice().reverse() : [[bevE ? L - D : L, D]]), ...(aS ? aS.slice().reverse().map((q) => q).reverse() : [[bevS ? -D : 0, D]])];
  if (notch) {
    // ô khuyết: nền cỏ + lan can kính phía ngoài, vài chậu cây
    const Q = (x, y) => ({ x: bb.x0 + x, y: bb.y0 + y });
    plan.rooms.push({ id: uid(), name: 'Ban công sân vườn', floor: 'grass', points: [Q(notch[0], notch[1]), Q(notch[2], notch[1]), Q(notch[2], notch[3]), Q(notch[0], notch[3])] });
    const nw = { id: uid(), a: Q(notch[0], notch[1]), b: Q(notch[0], notch[3]), thickness: 0.12, height: 1.1 };
    plan.walls.push(nw);
    plan.openings.push({ id: uid(), wallId: nw.id, type: 'window', t: 0.5, width: +(notch[3] - notch[1] - 0.02).toFixed(3), sill: 0.15, height: 0.95, glass: true });
    for (const [fx, fy] of [[0.45, 0.6], [0.45, (notch[1] + notch[3]) / 2], [0.45, notch[3] - 0.5]]) plan.furniture.push({ id: uid(), type: 'shrubBed', x: bb.x0 + notch[0] + fx, y: bb.y0 + fy, rot: 90, w: 0.9, d: 0.6 });
  }
  if (cw) {
    // cỏ: viền trong theo cung kính của căn (bán kính Rc), viền ngoài theo cung lan can (Rc + D)
    const inner = []; for (let i = 0; i <= 16; i++) { const a = (i / 16) * Math.PI / 2; inner.push([Rc - Rc * Math.sin(a), -Rc + Rc * Math.cos(a)]); }
    plan.rooms.push({ id: uid(), name: 'Ban công sân vườn', floor: 'grass', points: [[L, 0], [L, D], ...cwArc, ...inner.reverse()].map((q) => P(...q)) });
  } else plan.rooms.push({ id: uid(), name: 'Ban công sân vườn', floor: 'grass', points: (aS ? [[0, 0], [L, 0], ...(aE ? aE.slice().reverse() : [[L, D]]), ...aS] : gp).map((q) => P(...q)) });
  // fillCorner: phần nằm giữa kính cong của căn và góc khung căn cũng là sân
  if (spec.garden.fillCorner) {
    const gl = plan.openings.filter((q) => q.glass && q.height > 2).map((q) => plan.walls.find((w) => w.id === q.wallId)).filter((w) => w && wallLength(w) < 0.6 && near2(w));
    const pts = []; for (const w of gl) for (const q of [w.a, w.b]) if (!pts.some((r) => Math.hypot(r.x - q.x, r.y - q.y) < 0.02)) pts.push({ ...q });
    if (pts.length > 2) {
      const cx = side === 'left' ? bb.x0 : bb.x1; pts.sort((a, b) => a.y - b.y);
      const e = pts[pts.length - 1], lo = Math.min(...lgPoly.map((q) => q.y));
      const old = plan.rooms.find((r) => r.name === 'Ban công sân vườn');
      // gộp thành một nền cỏ liền: dải sân ngoài + phần góc sát kính cong + dải sát tường phòng ngủ
      const outer = aS.map((q) => P(...q)), end = [P(L, D), P(L, 0)];
      old.points = [{ x: cx, y: pts[0].y }, ...pts, { x: e.x, y: lo }, { x: cx, y: lo }, end[1], end[0], ...outer];
      const w = { id: uid(), a: { x: cx, y: pts[0].y }, b: { ...pts[0] }, thickness: 0.12, height: 1.1 };
      plan.walls.push(w);
    }
  }
  // bedDoor: cửa phòng ngủ ra sân
  if (spec.garden.bedDoor) {
    const w = plan.walls.find((x) => onEdge(x.a) && onEdge(x.b) && Math.abs(wallLength(x) - 1.644) < 0.05);
    if (w) plan.openings.push({ id: uid(), wallId: w.id, type: 'door', t: 0.68, width: 0.8, height: 2.1, sill: 0 });
  }
  const rotOut = { top: 0, bottom: 180, left: 270, right: 90 }[side];
  const add = (type, u, v, rot = 0, extra = {}) => { const p = P(u, v); plan.furniture.push({ id: uid(), type, x: +p.x.toFixed(3), y: +p.y.toFixed(3), rot, ...extra }); };
  const rotU = side === 'top' || side === 'bottom' ? 0 : 90; // xoay để cạnh dài của đồ chạy dọc mép sân
  // Sân vườn kiểu resort: luống cây nhiệt đới + hoa dọc tường lửng, viền sỏi trắng, cây dừa ở góc,
  // sàn gỗ có 2 ghế nằm + dù che, lối đá bước trên cỏ từ cửa nhà ra sàn gỗ
  // sân hẹp: luống cây mỏng hơn, bỏ sàn gỗ / ghế nằm cho khỏi chật
  const bedD = D < 1.6 ? 0.4 : 0.6;
  const sb0 = cw ? Rc : roundStart ? RR : 0.15, sb1 = roundEnd ? L - RR : bevE ? L - D - 0.1 : L - 0.15;
  add('shrubBed', (sb0 + sb1) / 2, D - bedD / 2 - 0.1, rotU, { w: sb1 - sb0, d: bedD });
  if (D >= 1.6) add('pebbles', (sb0 + sb1) / 2, D - bedD - 0.22, rotU, { w: sb1 - sb0 - 0.9, d: 0.24 });
  // luống cây chạy theo cung bo
  if (cw) for (let i = 0; i < 7; i++) {
    const t = ((i + 0.5) / 7) * Math.PI / 2, rr = Ro - bedD / 2 - 0.1;
    add('shrubBed', Rc - rr * Math.sin(t), -Rc + rr * Math.cos(t), (rotU - (t * 180) / Math.PI + 360) % 360, { w: (Math.PI / 2 * rr) / 7 + 0.06, d: bedD });
  }
  for (const [on, st] of [[roundStart && !cw, true], [roundEnd, false]]) if (on) for (let i = 0; i < 5; i++) {
    const t = ((i + 0.5) / 5) * Math.PI / 2, rr = RR - bedD / 2 - 0.1;
    const u = st ? RR - rr * Math.sin(t) : L - RR + rr * Math.sin(t), v = D - RR + rr * Math.cos(t);
    add('shrubBed', u, v, (rotU + (st ? -1 : 1) * (t * 180) / Math.PI + 360) % 360, { w: (Math.PI / 2 * rr) / 5 + 0.06, d: bedD });
  }
  if (D >= 2.0) add('shrubBed', L - 0.36, (D - 0.7) / 2, (rotU + 90) % 360, { w: D - 1.0, d: 0.5 });
  add('palm', cw ? Rc + 0.5 : roundStart ? RR + 0.5 : 0.6, D - 0.55, 0, { h: D < 1.8 ? 2.4 : 3.0 });
  if (spec.garden.laundry) add('washer', L - 0.55, 0.45, (rotOut + 180) % 360); // ô giặt phơi góc sân như bản vẽ
  let dw = 0;
  if (D >= 2.3) {
    dw = Math.min(2.9, L * 0.45); const dd = D - 1.05;
    add('deck', 0.1 + dw / 2, 0.15 + dd / 2, rotU, { w: dw, d: dd });
    add('lounger', 0.1 + dw * 0.3, 0.15 + dd / 2, (rotOut + 180) % 360, { w: 0.68, d: Math.min(1.8, dd - 0.1) });
    add('lounger', 0.1 + dw * 0.72, 0.15 + dd / 2, (rotOut + 180) % 360, { w: 0.68, d: Math.min(1.8, dd - 0.1) });
    add('shrubBed', L - 0.36, D - 0.4, rotU, { w: 0.6, d: 0.6 });
  } else if (D >= 1.7 && L > 3 && !spec.garden.wrap) {
    // sân vừa: bộ bàn trà nhỏ 2 ghế
    add('roundTable', 1.6, (D - bedD) / 2, 0, { w: 0.55, d: 0.55 });
    for (const [du, r] of [[-0.55, 90], [0.55, 270]]) add('chair', 1.6 + du, (D - bedD) / 2, (r + rotOut) % 360, { color: '#cbb894' });
    dw = 2.3;
  }
  let k = 0;
  if (D >= 1.3) for (let u = dw + 0.55; u < L - 0.9; u += 0.52) add('steppingStone', u, Math.min(0.45, (D - bedD) / 2) + (k++ % 2 ? 0.05 : -0.05), rotU, { w: 0.46, d: 0.36 });
  if (wrap) {
    // Dải sân thứ hai: chạy dọc mép 'wrap', kéo dài qua ô góc để nối liền với dải chính
    const h2 = wrap === 'top' || wrap === 'bottom';
    const al2 = (pt) => (h2 ? pt.x : pt.y);
    const dep2 = (pt) => wrap === 'top' ? pt.y - bb.y0 : wrap === 'bottom' ? bb.y1 - pt.y : wrap === 'left' ? pt.x - bb.x0 : bb.x1 - pt.x;
    const rp = plan.rooms.filter((r) => !/sân vườn/i.test(r.name) && Math.min(...r.points.map(dep2)) < 0.5).flatMap((r) => r.points);
    let a0 = Math.min(...rp.map(al2)) - 0.1, a1 = Math.max(...rp.map(al2)) + 0.1;
    // phía dải chính: kéo tới mép ngoài của dải chính
    const mainOuter = side === 'right' || side === 'bottom' ? (h2 ? bb.x1 : bb.y1) + D : (h2 ? bb.x0 : bb.y0) - D;
    if (side === 'right' || side === 'bottom') a1 = mainOuter; else a0 = mainOuter;
    const L2 = a1 - a0;
    const Q = (u, v) => wrap === 'top' ? { x: a0 + u, y: bb.y0 - v } : wrap === 'bottom' ? { x: a0 + u, y: bb.y1 + v } : wrap === 'left' ? { x: bb.x0 - v, y: a0 + u } : { x: bb.x1 + v, y: a0 + u };
    const wall2 = (p0, p1) => {
      const w = { id: uid(), a: Q(...p0), b: Q(...p1), thickness: 0.12, height: 1.1 };
      plan.walls.push(w);
      const len = wallLength(w);
      if (len > 0.2) plan.openings.push({ id: uid(), wallId: w.id, type: 'window', t: 0.5, width: +(len - 0.02).toFixed(3), sill: 0.15, height: 0.95, glass: true });
    };
    const farAtStart = side === 'right' || side === 'bottom';
    if (farAtStart) wall2([0, 0], [0, D]); else wall2([L2, D], [L2, 0]);
    // Góc ngoài nơi hai dải gặp nhau: bo tròn bán kính = độ sâu sân (như góc kính bo của toà)
    const R = D, N = 10;
    const arc = [];
    for (let i = 0; i <= N; i++) {
      const t = (i / N) * Math.PI / 2;
      arc.push(farAtStart ? [L2 - R + R * Math.sin(t), R * Math.cos(t)] : [R - R * Math.sin(t), R * Math.cos(t)]);
    }
    if (farAtStart) wall2([0, D], [L2 - R, D]); else wall2([R, D], [L2, D]);
    for (let i = 0; i < N; i++) wall2(arc[i], arc[i + 1]);
    const poly = farAtStart ? [[0, 0], [L2, 0], ...arc.slice().reverse(), [0, D]] : [[0, 0], [L2, 0], [L2, D], ...arc];
    plan.rooms.push({ id: uid(), name: 'Ban công sân vườn', floor: 'grass', points: poly.map((q) => Q(...q)) });
    const add2 = (type, u, v, rot = 0, extra = {}) => { const p = Q(u, v); plan.furniture.push({ id: uid(), type, x: +p.x.toFixed(3), y: +p.y.toFixed(3), rot, ...extra }); };
    const rU2 = h2 ? 0 : 90, rOut2 = { top: 0, bottom: 180, left: 270, right: 90 }[wrap];
    // luống hoa dọc lan can ngoài, viền sỏi, ghế nằm, bàn tròn 4 ghế ở ô góc, lối đá
    const sL = L2 - R - 0.2, sC = farAtStart ? sL / 2 + 0.1 : R + sL / 2 + 0.1;
    add2('shrubBed', sC, D - 0.4, rU2, { w: sL, d: 0.6 });
    add2('pebbles', sC, D - 0.82, rU2, { w: sL - 0.9, d: 0.24 });
    // luống hoa + viền sỏi chạy theo cung bo
    const nb = 7;
    for (let i = 0; i < nb; i++) {
      const t = ((i + 0.5) / nb) * Math.PI / 2, deg = (t * 180) / Math.PI;
      const pos = (r) => farAtStart ? [L2 - R + r * Math.sin(t), r * Math.cos(t)] : [R - r * Math.sin(t), r * Math.cos(t)];
      const rot = (rU2 + (farAtStart ? deg : -deg) + 360) % 360;
      add2('shrubBed', ...pos(R - 0.4), rot, { w: (Math.PI / 2 * (R - 0.4)) / nb + 0.06, d: 0.6 });
      add2('pebbles', ...pos(R - 0.82), rot, { w: (Math.PI / 2 * (R - 0.82)) / nb + 0.04, d: 0.24 });
    }
    const far = farAtStart ? 0.9 : L2 - 0.9, cor = farAtStart ? L2 - D / 2 : D / 2;
    add2('palm', far, D - 0.75, 0, { h: 3.2 });
    if (D >= 2.3) for (const k of [0.3, 0.55]) add2('lounger', farAtStart ? L2 * k : L2 * (1 - k), (D - 0.7) / 2 + 0.05, (rOut2 + 180) % 360, { w: 0.68, d: Math.min(1.8, D - 1.0) });
    // bàn tròn 4 ghế đặt giữa ô góc bo, cách luống hoa
    const rr = Math.max(0.9, R - 1.75), tu = farAtStart ? L2 - R + rr * Math.SQRT1_2 : R - rr * Math.SQRT1_2, tv = rr * Math.SQRT1_2;
    add2('roundTable', tu, tv, 0, { w: 0.75, d: 0.75 });
    for (const [du, dv, r] of [[-0.62, 0, 90], [0.62, 0, 270], [0, -0.62, 180], [0, 0.62, 0]]) add2('chair', tu + du, tv + dv, (r + rOut2) % 360, { color: '#cbb894' });
  }
  const dims = side === 'top' || side === 'bottom' ? [base.dims[0], +(base.dims[1] + D).toFixed(2)] : [+(base.dims[0] + D).toFixed(2), base.dims[1]];
  return { ...base, id: spec.id, name: spec.name, type: spec.type, dims, garden: +(L * D).toFixed(1), gardenSpec: spec.garden, plan };
}
