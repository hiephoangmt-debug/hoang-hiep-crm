"""Ảnh minh hoạ (infographic) cho các trang – xuất HTML rồi chụp PNG 1200x675 bằng Playwright.
Chạy: python3 infographics.py && NODE_PATH=$(npm root -g) node render_info.js
Nội dung lấy đúng theo chữ trên trang (quy trình, phí, mốc ngày)."""
import os, json
import build

HERE = os.path.dirname(os.path.abspath(__file__))
OUT = os.path.join(HERE, "img", "info")

IC = {  # icon nét (stroke) 24x24
    "phone": '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/>',
    "tag": '<path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L2 12V2h10l8.6 8.6a2 2 0 0 1 0 2.8z"/><circle cx="7" cy="7" r="1.5"/>',
    "card": '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
    "check": '<path d="M20 6 9 17l-5-5"/>',
    "cash": '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/>',
    "refresh": '<path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/>',
    "receipt": '<path d="M4 2v20l3-2 3 2 3-2 3 2 3-2 1 .7V2l-1 .7-3-2-3 2-3-2-3 2-3-2z"/><path d="M8 8h8M8 12h8M8 16h5"/>',
    "wallet": '<path d="M20 7H5a2 2 0 0 1 0-4h13v4"/><path d="M3 5v14a2 2 0 0 0 2 2h15V7"/><circle cx="16" cy="14" r="1.5"/>',
    "mobile": '<rect x="6" y="2" width="12" height="20" rx="2"/><path d="M11 18h2"/>',
    "pin": '<path d="M12 22s7-6.1 7-12a7 7 0 0 0-14 0c0 5.9 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/>',
    "user": '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
    "shield": '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    "alert": '<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>',
}


def icon(name, size=40, color="#fff"):
    return (f'<svg width="{size}" height="{size}" viewBox="0 0 24 24" fill="none" stroke="{color}" stroke-width="2" '
            f'stroke-linecap="round" stroke-linejoin="round">{IC[name]}</svg>')


BASE_CSS = """
*{box-sizing:border-box;margin:0;padding:0}
body{width:1200px;height:675px;font-family:'Be Vietnam Pro',sans-serif;background:linear-gradient(135deg,#f5f8ff 0%,#fff7ef 100%);color:#0b1f44;overflow:hidden;position:relative}
.wrap{padding:46px 56px 0}
.kick{display:inline-block;background:#ff7a00;color:#fff;font-weight:700;font-size:20px;padding:7px 16px;border-radius:999px;letter-spacing:.3px}
h1{font-size:46px;line-height:1.15;font-weight:800;margin:14px 0 0;color:#12264a}
.foot{position:absolute;left:0;right:0;bottom:0;height:66px;gap:24px;white-space:nowrap;background:#12264a;color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 56px;font-size:21px;font-weight:600}
.foot b{color:#ffb066}
.steps{display:flex;gap:22px;margin-top:40px}
.step{flex:1;background:#fff;border-radius:22px;padding:26px 22px 24px;box-shadow:0 10px 28px rgba(18,38,74,.10);position:relative;min-height:350px}
.num{position:absolute;top:-16px;right:18px;width:44px;height:44px;border-radius:50%;background:#ff7a00;color:#fff;font-weight:800;font-size:24px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 10px rgba(255,122,0,.35)}
.ic{width:74px;height:74px;border-radius:20px;background:#12264a;display:flex;align-items:center;justify-content:center}
.step h3{font-size:30px;line-height:1.2;margin:20px 0 10px;font-weight:800}
.step p{font-size:22px;line-height:1.45;color:#3d4b66}
.arrow{position:absolute;right:-21px;top:120px;width:20px;color:#ff7a00;font-size:30px;font-weight:800;z-index:2}
"""


def page(title, kick, body, foot_l, foot_r, extra_css=""):
    return f"""<!doctype html><html><head><meta charset="utf-8">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>{BASE_CSS}{extra_css}</style></head><body><div class="wrap"><span class="kick">{kick}</span><h1>{title}</h1>{body}</div>
<div class="foot"><span>{foot_l}</span><span>{foot_r}</span></div></body></html>"""


def steps(items):
    out = '<div class="steps">'
    for i, (ic, h, p) in enumerate(items, 1):
        arrow = '<span class="arrow">›</span>' if i < len(items) else ""
        out += f'<div class="step"><span class="num">{i}</span><div class="ic">{icon(ic)}</div><h3>{h}</h3><p>{p}</p>{arrow}</div>'
    return out + "</div>"


F = {r[0]: r for r in build.FEES}
FEE_MIN, FEE_MIN_RUT = build.FEE_MIN, build.FEE_MIN_RUT
FOOT_R = "Để lại số – gọi lại báo phí trong 5 phút"


def money(n):
    return f"{round(n, -4):,.0f}đ".replace(",", ".")


def money3(n):
    return f"{round(n, -3):,.0f}đ".replace(",", ".")


def graphics():
    g = {}
    g["quy-trinh-dao-han"] = (
        "Quy trình đáo hạn thẻ tín dụng tại Đà Nẵng – 4 bước",
        page("Đáo hạn thẻ tín dụng diễn ra thế nào?", "Quy trình 4 bước", steps([
            ("phone", "Để lại số", "Báo ngân hàng, số tiền cần đáo hạn và ngày đến hạn."),
            ("tag", "Nhận báo phí", "Báo phí rõ ràng theo loại thẻ. Bạn đồng ý mới làm."),
            ("card", "Thanh toán dư nợ", "Chúng tôi nộp tiền vào thẻ, bạn kiểm tra trên app ngân hàng."),
            ("refresh", "Hoàn trả", "Giao dịch bằng hạn mức vừa được giải phóng, nhận hoá đơn."),
        ]), f"⏱ Khoảng 15 phút · Phí đáo hạn từ <b>{FEE_MIN}</b>", FOOT_R))
    g["quy-trinh-rut-tien"] = (
        "Quy trình rút tiền thẻ tín dụng tại Đà Nẵng – 4 bước",
        page("Rút tiền thẻ tín dụng diễn ra thế nào?", "Quy trình 4 bước", steps([
            ("phone", "Để lại số", "Nhân viên gọi lại hỏi ngân hàng và số tiền cần rút."),
            ("tag", "Nhận báo phí", "Báo phí theo loại thẻ. Bạn đồng ý mới thực hiện."),
            ("card", "Giao dịch", "Tại cửa hàng hoặc tận nơi – thẻ không rời tay bạn."),
            ("cash", "Nhận tiền", "Tiền mặt hoặc chuyển khoản chính chủ, kèm hoá đơn."),
        ]), f"⏱ Khoảng 15 phút · Phí rút tiền từ <b>{FEE_MIN_RUT}</b>", FOOT_R))
    g["quy-trinh-vi-tra-sau"] = (
        "Quy trình rút tiền ví trả sau tại Đà Nẵng – 4 bước",
        page("Rút tiền ví trả sau diễn ra thế nào?", "MoMo · SPayLater · Kredivo · Home PayLater", steps([
            ("phone", "Để lại số", "Báo tên ví, hạn mức khả dụng và số tiền cần rút."),
            ("tag", "Nhận báo phí", "Báo phí trước – bạn đồng ý mới thực hiện."),
            ("mobile", "Tự thanh toán", "Bạn tự thao tác thanh toán trên điện thoại của mình."),
            ("cash", "Nhận tiền", "Tiền mặt hoặc chuyển khoản, kèm hoá đơn."),
        ]), "🔒 Không cần đưa mật khẩu, mã OTP của ví", FOOT_R))
    g["dat-lich-tan-noi"] = (
        "Đặt lịch rút tiền, đáo hạn thẻ tín dụng tận nơi tại Đà Nẵng",
        page("Rút tiền thẻ tín dụng tận nơi – đặt lịch 1 phút", "Nhân viên đến tận nơi", steps([
            ("phone", "Để lại số", "Báo vị trí (hoặc ghim Google Maps), ngân hàng, số tiền."),
            ("tag", "Báo phí & giờ đến", "Nhận báo phí và thời gian nhân viên có mặt."),
            ("pin", "Giao dịch tại chỗ", "Nhân viên giao dịch trước mặt bạn, thẻ không rời tay."),
            ("cash", "Nhận tiền", "Tiền mặt hoặc chuyển khoản, kèm hoá đơn."),
        ]), "📍 Tại nhà, văn phòng, quán cà phê – khắp Đà Nẵng", FOOT_R))

    # Mốc ngày sao kê – đến hạn
    tl_css = """
.tl{margin:58px 90px 0;position:relative;height:330px}
.bar{position:absolute;top:118px;left:0;right:-80px;height:16px;border-radius:999px;background:linear-gradient(90deg,#12264a 0 62%,#2fb36d 62% 88%,#e5484d 88%)}
.pt{position:absolute;top:96px;width:60px;height:60px;border-radius:50%;background:#fff;border:6px solid #12264a;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:18px}
.lb{position:absolute;width:300px;text-align:center}
.lb b{display:block;font-size:27px;font-weight:800}
.lb span{font-size:19px;color:#3d4b66}
.top{top:0}.bot{top:182px}
.brace{position:absolute;top:182px;text-align:center;font-size:22px;font-weight:700;padding:12px 16px;border-radius:14px}
"""
    tl = ('<div class="tl"><div class="bar"></div>'
          '<div class="pt" style="left:-4px">1</div><div class="lb top" style="left:-120px"><b>Đầu kỳ</b><span>Giao dịch đầu tiên</span></div>'
          '<div class="pt" style="left:calc(62% - 30px);border-color:#ff7a00">2</div><div class="lb top" style="left:calc(62% - 150px)"><b>Ngày sao kê</b><span>Chốt dư nợ của kỳ</span></div>'
          '<div class="pt" style="left:calc(88% - 30px);border-color:#2fb36d">3</div><div class="lb top" style="left:calc(88% - 150px)"><b>Ngày đến hạn</b><span>Hạn cuối thanh toán</span></div>'
          '<div class="brace" style="left:8%;width:46%;background:#e8eefb;color:#12264a">Chu kỳ chi tiêu ~30 ngày</div>'
          '<div class="brace" style="left:60%;width:30%;background:#e3f6ec;color:#1d7a4a">15–25 ngày<br>để thanh toán</div>'
          '<div class="brace" style="left:91%;width:17%;background:#fde8e8;color:#c0272d;font-size:19px;padding:10px">Trễ hạn:<br>lãi + phạt</div>'
          '</div>')
    g["ngay-sao-ke-den-han"] = (
        "Mốc ngày sao kê và ngày đến hạn thẻ tín dụng",
        page("Ngày sao kê và ngày đến hạn thẻ tín dụng", "Hiểu đúng để không bị phạt", tl,
             "✅ Tối đa <b>45–55 ngày</b> miễn lãi nếu trả đủ đúng hạn", "Chưa đủ tiền? Đáo hạn kịp trong 15 phút",
             tl_css))

    # So sánh chi phí trễ hạn vs đáo hạn – dư nợ 30 triệu, thẻ Visa
    debt = 30
    fee = debt * 1e6 * build.pct(build.FEES[0][1])
    interest = debt * 1e6 * 0.28 * 30 / 365
    penalty = max(debt * 1e6 * 0.05 * 0.05, 99000)
    late = interest + penalty
    cmp_css = """
.cmp{display:flex;gap:30px;margin-top:40px}
.box{flex:1;border-radius:26px;padding:30px 32px;min-height:330px;box-shadow:0 10px 28px rgba(18,38,74,.10)}
.bad{background:#fff;border:3px solid #f3b4b6}.good{background:#12264a;color:#fff}
.box h3{font-size:28px;font-weight:800;display:flex;align-items:center;gap:12px}
.big{font-size:64px;font-weight:800;margin:18px 0 8px;letter-spacing:-1px}
.bad .big{color:#d93036}.good .big{color:#ffb066}
.box li{list-style:none;font-size:20px;line-height:1.55;padding-left:28px;position:relative}
.box li:before{content:'•';position:absolute;left:8px;font-weight:800}
.vs{align-self:center;font-size:30px;font-weight:800;color:#ff7a00}
"""
    cmp_ = (f'<div class="cmp"><div class="box bad"><h3>{icon("alert", 34, "#d93036")} Để trễ hạn 1 tháng</h3>'
            f'<div class="big">≈ {money(late)}</div><ul><li>Lãi ~28%/năm trên toàn bộ dư nợ: ≈ {money(interest)}</li>'
            f'<li>Phí phạt trả chậm: {money3(penalty)}</li><li>Nguy cơ bị ghi nhận nợ xấu (CIC)</li></ul></div>'
            f'<div class="vs">VS</div>'
            f'<div class="box good"><h3>{icon("shield", 34, "#ffb066")} Đáo hạn đúng hạn</h3>'
            f'<div class="big">{money(fee)}</div><ul><li>Phí đáo hạn thẻ Visa {build.FEES[0][1]}</li>'
            '<li>Xong trong khoảng 15 phút</li><li>Giữ lịch sử tín dụng sạch</li></ul></div></div>')
    g["so-sanh-tre-han-dao-han"] = (
        f"So sánh chi phí trễ hạn và đáo hạn thẻ tín dụng – dư nợ {debt} triệu",
        page(f"Dư nợ {debt} triệu: trễ hạn hay đáo hạn rẻ hơn?", "Ví dụ chi phí", cmp_,
             "* Ước tính: lãi 28%/năm trong 30 ngày + phí phạt 5% khoản tối thiểu (tối thiểu 99.000đ)", "", cmp_css))

    # Bảng phí
    fee_css = """
.fees{margin-top:36px;display:flex;flex-direction:column;gap:16px}
.row{display:grid;grid-template-columns:1.6fr 1fr 1fr;align-items:center;background:#fff;border-radius:20px;padding:18px 28px;box-shadow:0 8px 22px rgba(18,38,74,.08)}
.row.h{background:transparent;box-shadow:none;padding:0 28px;font-size:20px;font-weight:700;color:#5a6782}
.row .n{font-size:25px;font-weight:700;display:flex;align-items:center;gap:16px}
.row .v{font-size:44px;font-weight:800;color:#ff7a00;text-align:center}
.row.h span{text-align:center}.row.h span:first-child{text-align:left}
"""
    rows = '<div class="row h"><span>Loại thẻ</span><span>Phí đáo hạn</span><span>Phí rút tiền</span></div>'
    for name, dh, rt in build.FEES:
        rows += (f'<div class="row"><span class="n"><span class="ic" style="width:56px;height:56px;border-radius:16px">{icon("card", 30)}</span>{name}</span>'
                 f'<span class="v">{dh}</span><span class="v">{rt}</span></div>')
    g["bang-phi"] = (
        "Bảng phí đáo hạn, rút tiền thẻ tín dụng Đà Nẵng theo loại thẻ",
        page("Bảng phí thẻ tín dụng Đà Nẵng", f"Cập nhật {build.vn_date(build.UPDATED)}", f'<div class="fees">{rows}</div>',
             "Báo phí trước – đồng ý mới làm · Có hoá đơn từng giao dịch", "", fee_css))

    # Khu vực phục vụ
    area_css = """
.areas{display:flex;flex-wrap:wrap;gap:18px;margin-top:34px;max-width:1090px}
.chip{display:flex;align-items:center;gap:12px;background:#fff;border-radius:18px;padding:18px 28px;font-size:29px;font-weight:700;box-shadow:0 8px 22px rgba(18,38,74,.08)}
.chip .d{width:52px;height:52px;border-radius:50%;background:#ff7a00;display:flex;align-items:center;justify-content:center}
.sub2{font-size:23px;color:#3d4b66;margin-top:14px;max-width:1000px;line-height:1.45}
"""
    chips = "".join(f'<span class="chip"><span class="d">{icon("pin", 24)}</span>{a}</span>' for a in build.AREA_LIST)
    g["khu-vuc-da-nang"] = (
        "Khu vực hỗ trợ rút tiền, đáo hạn thẻ tín dụng tận nơi tại Đà Nẵng",
        page("Hỗ trợ tận nơi khắp Đà Nẵng", "Khu vực phục vụ",
             f'<p class="sub2">Để lại số và vị trí – nhân viên đến tận nhà, văn phòng hoặc quán cà phê gần bạn. Giao dịch trước mặt, thẻ không rời tay.</p><div class="areas">{chips}</div>',
             f"🏠 Cửa hàng: đường Nguyễn Thị Minh Khai &amp; Lê Hữu Trác", FOOT_R, area_css))
    return g


def main():
    os.makedirs(OUT, exist_ok=True)
    meta = {}
    for key, (alt, html) in graphics().items():
        open(os.path.join(OUT, key + ".html"), "w", encoding="utf-8").write(html)
        meta[key] = alt
    json.dump(meta, open(os.path.join(OUT, "alts.json"), "w", encoding="utf-8"), ensure_ascii=False, indent=1)
    print("\n".join(meta))


if __name__ == "__main__":
    main()
