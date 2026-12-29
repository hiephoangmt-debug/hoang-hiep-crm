"""
Mẫu poster "chữ viết tay + chữ hoa có chân màu đồng" (phong cách anh Hiệp chọn 26/12/2026, tham khảo poster Hue Legacy).

Bố cục (vuông 1080 hoặc dọc 1080x1350):
- Nền kem chuyển hồng đào, vài đường sóng mảnh màu vàng đồng.
- Trên cùng giữa: tên thương hiệu (chữ hoa có chân, giãn chữ) + dòng nhỏ.
- Giữa: chữ viết tay lớn (Great Vibes, nâu) đè lên chữ hoa có chân (Cormorant Garamond Bold, tô màu đồng).
  Dòng 2 có chữ nhỏ không chân (Be Vietnam Pro) đứng bên trái, 2 dòng.
- Dưới: ảnh dự án, mép trên mờ dần vào nền.

Kiểu 2 "anh-tran" (ảnh tràn khung, chữ hoa mảnh + chữ viết tay Great Vibes): xem main_anh_tran.

Chạy: python3.13 poster-truyen-doi.py <spec.json> <thư mục ảnh hh-crm/img> <ảnh ra.jpg>
spec: {"size": [1080,1080], "palette": "hoang-hiep" (mặc định) | "dong", "brand": "HOÀNG HIỆP", "brand_sub": "TƯ VẤN BẤT ĐỘNG SẢN",
       "script": "Sống", "line1": "TRẦN 7 MÉT", "small": ["PENTHOUSE", "SPANA TOWER"], "line2": "TẦNG 22",
       "photo": "spana-tower/....jpg", "photo_top": 0.42, "note": "Phối cảnh minh họa"}
"""
import json
import math
import sys
from pathlib import Path

from PIL import Image, ImageDraw, ImageFilter, ImageFont

FONTS = Path(__file__).with_name('fonts')
# Tông màu Hoàng Hiệp (theo main.css): navy #0b2447, cam #ea580c / #ff8a3d, nền #fff1e8.
PALETTES = {
    'hoang-hiep': {'bg': ((255, 255, 255), (255, 228, 206)), 'wave': (255, 138, 61), 'brand': (11, 36, 71),
                   'script': (234, 88, 12), 'big': ((36, 72, 122), (11, 36, 71)), 'small': (11, 36, 71), 'shadow': (11, 36, 71)},
    'dong': {'bg': ((252, 246, 238), (243, 205, 168)), 'wave': (196, 150, 104), 'brand': (110, 66, 38),
             'script': (120, 72, 40), 'big': ((214, 160, 112), (122, 72, 40)), 'small': (110, 66, 38), 'shadow': (90, 50, 25)},
}
P = PALETTES['hoang-hiep']


def font(name, size, var=None):
    f = ImageFont.truetype(str(FONTS / name), size)
    if var:
        f.set_variation_by_name(var)
    return f


def background(w, h):
    top, bot = P['bg']
    bg = Image.new('RGB', (w, h))
    px = bg.load()
    for y in range(h):
        for x in range(w):
            t = min(1, max(0, (y / h) * 0.75 + (x / w) * 0.35))
            px[x, y] = tuple(round(top[i] + (bot[i] - top[i]) * t) for i in range(3))
    d = ImageDraw.Draw(bg, 'RGBA')
    for k in range(7):  # sóng mảnh
        pts = []
        for x in range(-20, w + 21, 8):
            y = h * 0.30 + k * 9 + 38 * math.sin(x / w * 2.6 * math.pi + k * 0.25) - x * 0.06
            pts.append((x, y))
        d.line(pts, fill=P['wave'] + (110,), width=2)
    return bg


def gradient_text(canvas, xy, text, f, anchor='la'):
    c1, c2 = P['big']
    mask = Image.new('L', canvas.size, 0)
    ImageDraw.Draw(mask).text(xy, text, font=f, fill=255, anchor=anchor)
    box = mask.getbbox()
    if not box:
        return box
    grad = Image.new('RGB', canvas.size)
    gd = ImageDraw.Draw(grad)
    for y in range(box[1], box[3] + 1):
        t = (y - box[1]) / max(1, box[3] - box[1])
        gd.line([(box[0], y), (box[2], y)], fill=tuple(round(c1[i] + (c2[i] - c1[i]) * t) for i in range(3)))
    shadow = mask.filter(ImageFilter.GaussianBlur(3))
    canvas.paste(Image.new('RGB', canvas.size, P['shadow']), (0, 0), shadow.point(lambda v: v * 0.25))
    canvas.paste(grad, (0, 0), mask)
    return box


def main(spec_path, img_dir, out):
    global P
    s = json.load(open(spec_path, encoding='utf-8'))
    if s.get('layout') == 'anh-tran':
        return main_anh_tran(s, img_dir, out)
    P = PALETTES[s.get('palette', 'hoang-hiep')]
    w, h = s.get('size', [1080, 1080])
    k = w / 1080
    im = background(w, h)

    # Ảnh dự án ở dưới, mép trên mờ dần.
    if s.get('photo'):
        top = int(h * s.get('photo_top', 0.42))
        ph = Image.open(Path(img_dir) / s['photo']).convert('RGB')
        r = max(w / ph.width, (h - top) / ph.height)
        ph = ph.resize((math.ceil(ph.width * r), math.ceil(ph.height * r)))
        ph = ph.crop(((ph.width - w) // 2, 0, (ph.width - w) // 2 + w, h - top))
        m = Image.new('L', ph.size, 255)
        md = ImageDraw.Draw(m)
        fade = int(ph.height * 0.28)
        for y in range(fade):
            md.line([(0, y), (w, y)], fill=round(255 * (y / fade) ** 1.6))
        im.paste(ph, (0, top), m)

    d = ImageDraw.Draw(im)
    # Thương hiệu
    fb = font('CormorantGaramond[wght].ttf', round(40 * k), 'SemiBold')
    d.text((w / 2, 70 * k), ' '.join(s.get('brand', 'HOÀNG HIỆP')), font=fb, fill=P['brand'], anchor='mm')
    if s.get('brand_sub'):
        d.text((w / 2, 108 * k), ' '.join(s['brand_sub']), font=font('BeVietnamPro-Medium.ttf', round(15 * k)), fill=P['brand'], anchor='mm')

    # Dòng 1: chữ hoa đồng, căn phải; chữ viết tay đè bên trái.
    big = font('CormorantGaramond[wght].ttf', round(s.get('big', 112) * k), 'Bold')
    y1 = h * s.get('y1', 0.205)
    right = w - 70 * k
    b1 = gradient_text(im, (right, y1), s['line1'], big, anchor='ra')
    if s.get('script'):
        sf = font('GreatVibes-Regular.ttf', round(s.get('script_size', 150) * k))
        d.text((b1[0] + 40 * k, b1[1] + (b1[3] - b1[1]) * 0.55), s['script'], font=sf, fill=P['script'], anchor='rm')
    # Dòng 2 + chữ nhỏ 2 dòng bên trái.
    y2 = b1[3] + 18 * k
    b2 = gradient_text(im, (right, y2), s['line2'], big, anchor='ra')
    if s.get('small'):
        sm = font('BeVietnamPro-SemiBold.ttf', round(26 * k))
        mid = (b2[1] + b2[3]) / 2
        for i, t in enumerate(s['small'][:2]):
            d.text((b2[0] - 22 * k, mid + (i - 0.5) * 32 * k), t, font=sm, fill=P['small'], anchor='rm')
    if s.get('note'):
        d.text((w - 24 * k, h - 22 * k), s['note'], font=font('BeVietnamPro-Medium.ttf', round(14 * k)), fill=(255, 255, 255), anchor='rs', stroke_width=1, stroke_fill=(60, 40, 30))
    im.save(out, quality=86, optimize=True, progressive=True)
    print(out, im.size, Path(out).stat().st_size // 1024, 'KB')


def main_anh_tran(s, img_dir, out):
    """Kiểu 2 – ảnh tràn khung (tham khảo "Find your own corner"): ảnh phủ tối, chữ hoa mảnh trắng,
    chữ viết tay (Great Vibes, anh Hiệp chọn 26/12) đè lệch phải, câu phụ giữa hai đường kẻ, tên thương hiệu nhỏ dưới cùng.
    spec: {"layout": "anh-tran", "line1": "SỐNG TRỌN", "script": "Tầng thượng", "sub": "...", "photo": "...", "accent": "cam"|"trang"}"""
    w, h = s.get('size', [1080, 1080])
    k = w / 1080
    ph = Image.open(Path(img_dir) / s['photo']).convert('RGB')
    r = max(w / ph.width, h / ph.height)
    ph = ph.resize((math.ceil(ph.width * r), math.ceil(ph.height * r)))
    im = ph.crop(((ph.width - w) // 2, (ph.height - h) // 2, (ph.width - w) // 2 + w, (ph.height - h) // 2 + h))
    # Phủ tối navy nhẹ, đậm hơn ở giữa (chỗ đặt chữ).
    ov = Image.new('RGBA', (w, h), (0, 0, 0, 0))
    od = ImageDraw.Draw(ov)
    for y in range(h):
        t = 1 - abs(y / h - 0.48) * 1.6
        od.line([(0, y), (w, y)], fill=(11, 36, 71, round(80 + 95 * max(0, t))))
    im = Image.alpha_composite(im.convert('RGBA'), ov).convert('RGB')
    d = ImageDraw.Draw(im)
    white = (255, 255, 255)
    accent = (255, 138, 61) if s.get('accent', 'cam') == 'cam' else white
    big = font('CormorantGaramond[wght].ttf', round(s.get('big', 150) * k), 'Light')
    cy = h * s.get('y', 0.40)
    d.text((w / 2, cy), s['line1'], font=big, fill=white, anchor='ms')
    bb = d.textbbox((w / 2, cy), s['line1'], font=big, anchor='ms')
    if s.get('script'):
        sf = font(s.get('script_font', 'GreatVibes-Regular.ttf'), round(s.get('script_size', 124) * k))  # anh Hiệp chọn Great Vibes 26/12
        d.text((bb[2] - 10 * k, bb[3] + 48 * k), s['script'], font=sf, fill=accent, anchor='rm')
    if s.get('sub'):
        sb = font('BeVietnamPro-Medium.ttf', round(34 * k))
        y = bb[3] + 175 * k
        tw = d.textlength(s['sub'], font=sb)
        x0, x1 = w / 2 - tw / 2 - 40 * k, w / 2 + tw / 2 + 40 * k
        for yy in (y - 34 * k, y + 30 * k):
            d.line([(x0, yy), (x1, yy)], fill=white + (0,), width=max(1, round(1.5 * k)))
        d.text((w / 2, y), s['sub'], font=sb, fill=white, anchor='mm')
    if s.get('offer'):
        # Khối giá / chiết khấu (anh Hiệp 27/12): nền navy mờ, số cam lớn + nhãn trắng, dòng chính sách nhỏ bên dưới.
        of = s['offer']
        items = of.get('items', [])
        top, bot = h * of.get('top', 0.70), h - 100 * k
        panel = Image.new('RGBA', (w, h), (0, 0, 0, 0))
        ImageDraw.Draw(panel).rounded_rectangle([44 * k, top, w - 44 * k, bot], radius=round(22 * k), fill=(11, 36, 71, 205))
        im = Image.alpha_composite(im.convert('RGBA'), panel).convert('RGB')
        d = ImageDraw.Draw(im)
        n = max(1, len(items))
        cw = (w - 88 * k) / n
        vy = top + (bot - top) * (0.42 if of.get('line') else 0.5)
        for i, (val, lab) in enumerate(items):
            cx = 44 * k + cw * (i + 0.5)
            # Số dùng Cormorant; chữ có dấu (Liên hệ, tỷ, tháng) dùng Be Vietnam Pro vì Cormorant đặt dấu lệch.
            import re as _re
            serif = bool(_re.fullmatch(r'[~0-9.,% ]+', val)) and not of.get('sans')  # 'sans': true – mọi ô cùng kiểu chữ không chân
            fn, sz, var = ('CormorantGaramond[wght].ttf', of.get('value_size', 64), 'Bold') if serif else ('BeVietnamPro-SemiBold.ttf', round(of.get('value_size', 64) * 0.72), None)
            vf = font(fn, round(sz * k), var)
            while d.textlength(val, font=vf) > cw - 24 * k and vf.size > 20:
                vf = font(fn, vf.size - 2, var)
            d.text((cx, vy), val, font=vf, fill=accent, anchor='ms')
            d.text((cx, vy + 22 * k), lab, font=font('BeVietnamPro-Medium.ttf', round(22 * k)), fill=white, anchor='mt')
            if i:
                x = 44 * k + cw * i
                d.line([(x, top + 24 * k), (x, vy + 44 * k)], fill=(255, 255, 255), width=max(1, round(1 * k)))
        if of.get('line'):
            d.text((w / 2, bot - 26 * k), of['line'], font=font('BeVietnamPro-Medium.ttf', round(20 * k)), fill=(255, 214, 186), anchor='ms')
    fb = font('CormorantGaramond[wght].ttf', round(30 * k), 'SemiBold')
    d.text((w / 2, h - 60 * k), ' '.join(s.get('brand', 'HOÀNG HIỆP')), font=fb, fill=white, anchor='mm')
    if s.get('note'):
        d.text((w - 24 * k, h - 22 * k), s['note'], font=font('BeVietnamPro-Medium.ttf', round(14 * k)), fill=white, anchor='rs')
    im.save(out, quality=86, optimize=True, progressive=True)
    print(out, im.size, Path(out).stat().st_size // 1024, 'KB')


if __name__ == '__main__':
    main(*sys.argv[1:4])
