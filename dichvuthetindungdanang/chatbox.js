/* Khung chat tự trả lời – hỏi nhu cầu, số tiền, xin số điện thoại → gửi về CRM (Google Sheet + Telegram + email).
   Không hiện số điện thoại / Zalo. Nhúng vào cuối trang (export_basic.py chèn tự động). */
(function () {
  if (window.__ttdChat) return; window.__ttdChat = 1;
  var CRM = 'https://script.google.com/macros/s/AKfycbzJxDXzFGBt0fZi-18p5ZIYFtMJtRSSidJWFyIL0AHC1RezxptJ2ZbAxfgFb_DColkX/exec';
  var SITE = 'https://www.the-tin-dung-da-nang.com/';
  var FEES = '<b>Rút tiền:</b> Visa 1,8% · JCB/Mastercard 1,9% · thẻ Sacombank, VPBank 1,9%<br><b>Đáo hạn:</b> Visa 1,9% · JCB/Mastercard 2,0% · thẻ Sacombank, VPBank 2,1%';
  var SERVICES = ['Rút tiền thẻ tín dụng', 'Đáo hạn thẻ tín dụng', 'Rút tiền ví trả sau', 'Nộp, chuyển tiền', 'Hỏi phí / tư vấn', '💬 Nhắn Zalo'];
  var ZALO = 'https://zalo.me/0909669325';

  /* Câu hỏi thường gặp – trả lời tự động theo từ khoá */
  var FAQ = [
    [/nộp tiền|nop tien|chuyển tiền|chuyen tien|vào tài khoản|vao tai khoan|từ tài khoản|tu tai khoan/i, 'Bên em <b>nộp tiền, chuyển tiền tận nơi</b> tại Đà Nẵng: nộp tiền trả nợ thẻ tín dụng, nộp tiền mặt vào tài khoản, hoặc giao tiền mặt khi anh/chị chuyển khoản. Đếm tiền trước mặt, báo phí trước. <a href="https://www.dichvuthetindungdanang.com/dich-vu-nop-tien-chuyen-tien-tai-da-nang/" target="_blank">Xem chi tiết</a>.'],
    [/phí|bao nhiêu %|bao nhieu %|mấy %|may %|giá|gia bao/i, 'Phí hiện tại:<br>' + FEES + '<br>Báo phí trước, đồng ý mới làm, có hoá đơn.'],
    [/bao lâu|mấy phút|may phut|nhanh không|lâu không/i, 'Mỗi giao dịch xong khoảng <b>15 phút</b>. Đặt lịch tận nơi thì nhân viên có mặt sau khoảng 20–30 phút.'],
    [/tận nơi|tan noi|đến nhà|den nha|ở đâu|o dau|địa chỉ|dia chi|cửa hàng|quận|huyện/i, 'Bên em hỗ trợ <b>tận nơi khắp Đà Nẵng</b> (Hải Châu, Thanh Khê, Sơn Trà, Ngũ Hành Sơn, Liên Chiểu, Cẩm Lệ, Hòa Vang, Điện Bàn) và có cửa hàng ở đường Nguyễn Thị Minh Khai & Lê Hữu Trác.'],
    [/an toàn|an toan|lừa|lua dao|otp|cvv|mật khẩu|mat khau|tin cậy|uy tín|uy tin/i, 'Bên em <b>không bao giờ hỏi mã OTP, CVV hay mật khẩu</b>, không yêu cầu chuyển cọc trước. Giao dịch trước mặt anh/chị, thẻ không rời tay, có hoá đơn.'],
    [/giờ|gio mo|mấy giờ|may gio|mở cửa|mo cua|chủ nhật|chu nhat|lễ|tết/i, 'Bên em làm từ <b>7h30 – 21h00</b> tất cả các ngày, kể cả lễ Tết.'],
    [/ngân hàng|ngan hang|visa|master|jcb|vietcombank|techcombank|vpbank|bidv|vietinbank|sacombank|tpbank|vib|acb|\bmb\b/i, 'Bên em nhận thẻ của hầu hết ngân hàng (Vietcombank, Techcombank, VPBank, BIDV, VietinBank, MB, ACB, Sacombank, TPBank, VIB…), thẻ Visa, Mastercard, JCB.'],
    [/sao kê|sao ke|đến hạn|den han|trễ hạn|tre han|phạt|phat|nợ xấu|no xau/i, 'Nếu thẻ sắp đến hạn mà chưa đủ tiền, anh/chị nên <b>đáo hạn trước ngày đến hạn</b> để tránh lãi phạt và nợ xấu. Xem thêm: <a href="' + SITE + 'ngay-sao-ke-va-ngay-den-han" target="_blank">Ngày sao kê & ngày đến hạn</a>.'],
    [/ví|vi tra sau|momo|spaylater|kredivo|home paylater/i, 'Bên em hỗ trợ rút tiền <b>ví trả sau</b>: MoMo Ví Trả Sau, SPayLater, Kredivo, Home PayLater. Anh/chị tự thao tác trên điện thoại của mình, nhận tiền mặt hoặc chuyển khoản.']
  ];

  var css = ''
    + '#ttdc{position:fixed;right:16px;bottom:calc(16px + env(safe-area-inset-bottom,0px));z-index:2147483000;font:15px/1.45 "Be Vietnam Pro",system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:#0b1f44}'
    + '#ttdc *{box-sizing:border-box}'
    + '#ttdc .c-btn{position:relative;width:60px;height:60px;border-radius:50%;border:0;background:#ff7a00;color:#fff;cursor:pointer;box-shadow:0 8px 22px rgba(255,122,0,.45);display:flex;align-items:center;justify-content:center}'
    + '#ttdc .c-btn:before{content:"";position:absolute;inset:0;border-radius:50%;border:3px solid #ff7a00;animation:ttdring 1.8s infinite}'
    + '#ttdc .c-btn svg{width:30px;height:30px;fill:#fff}'
    + '#ttdc .c-dot{position:absolute;top:2px;right:2px;width:14px;height:14px;border-radius:50%;background:#2fb36d;border:2px solid #fff}'
    + '@keyframes ttdring{0%{transform:scale(1);opacity:.7}100%{transform:scale(1.5);opacity:0}}'
    + '#ttdc .c-tip{position:absolute;right:72px;bottom:10px;background:#fff;border-radius:14px;padding:10px 14px;box-shadow:0 8px 24px rgba(0,0,0,.18);white-space:nowrap;font-weight:600;cursor:pointer}'
    + '#ttdc .c-box{position:fixed;right:16px;bottom:calc(88px + env(safe-area-inset-bottom,0px));width:min(370px,calc(100vw - 24px));height:min(560px,calc(100vh - 120px));background:#fff;border-radius:18px;box-shadow:0 18px 50px rgba(0,0,0,.3);display:flex;flex-direction:column;overflow:hidden}'
    + '#ttdc .c-head{background:#12264a;color:#fff;padding:12px 14px;display:flex;gap:10px;align-items:center}'
    + '#ttdc .c-av{width:40px;height:40px;border-radius:50%;background:#ff7a00;display:grid;place-items:center;flex:0 0 auto}'
    + '#ttdc .c-av svg{width:22px;height:22px;fill:#fff}'
    + '#ttdc .c-head b{display:block;font-size:15px}#ttdc .c-head small{opacity:.85;font-size:12.5px}'
    + '#ttdc .c-x{margin-left:auto;background:none;border:0;color:#fff;font-size:26px;line-height:1;cursor:pointer;padding:0 4px}'
    + '#ttdc .c-log{flex:1;overflow-y:auto;padding:12px;background:#eef2f9;display:flex;flex-direction:column;gap:8px}'
    + '#ttdc .c-m{max-width:86%;padding:9px 12px;border-radius:14px;background:#fff;align-self:flex-start;border-bottom-left-radius:4px;box-shadow:0 1px 2px rgba(0,0,0,.05)}'
    + '#ttdc .c-m a{color:#c25400;font-weight:600}'
    + '#ttdc .c-m.me{background:#ffe7d1;align-self:flex-end;border-bottom-left-radius:14px;border-bottom-right-radius:4px}'
    + '#ttdc .c-typing{color:#6b7891;font-size:13px;align-self:flex-start;padding:2px 6px}'
    + '#ttdc .c-q{display:flex;flex-wrap:wrap;gap:6px}'
    + '#ttdc .c-q button{border:1px solid #ff7a00;background:#fff;color:#c25400;border-radius:16px;padding:7px 12px;font:inherit;font-size:14px;cursor:pointer}'
    + '#ttdc .c-in{display:flex;gap:6px;padding:10px;border-top:1px solid #e3e8f2;background:#fff}'
    + '#ttdc .c-in input{flex:1;min-width:0;border:1px solid #d5dceb;border-radius:10px;padding:11px;font:inherit;font-size:16px}'
    + '#ttdc .c-in button{border:0;background:#ff7a00;color:#fff;border-radius:10px;padding:0 16px;font-weight:700;cursor:pointer;font:inherit}'
    + '#ttdc [hidden]{display:none!important}'
    + '@media(max-width:600px){#ttdc{right:12px}#ttdc .c-btn{width:56px;height:56px}#ttdc .c-box{right:8px;left:8px;width:auto;bottom:calc(80px + env(safe-area-inset-bottom,0px));height:calc(100vh - 100px)}#ttdc .c-tip{display:none}}';

  var ICON = '<svg viewBox="0 0 24 24"><path d="M12 3C6.5 3 2 6.8 2 11.5c0 2.4 1.2 4.6 3.1 6.1L4.5 21l3.6-1.9c1.2.4 2.5.6 3.9.6 5.5 0 10-3.8 10-8.5S17.5 3 12 3zM7.5 12.8a1.3 1.3 0 110-2.6 1.3 1.3 0 010 2.6zm4.5 0a1.3 1.3 0 110-2.6 1.3 1.3 0 010 2.6zm4.5 0a1.3 1.3 0 110-2.6 1.3 1.3 0 010 2.6z"/></svg>';

  function init() {
    var st = document.createElement('style'); st.textContent = css; document.head.appendChild(st);
    var w = document.createElement('div'); w.id = 'ttdc';
    w.innerHTML = '<div class="c-tip" hidden>Thẻ sắp đến hạn? Chat báo phí ngay 👋</div>'
      + '<div class="c-box" hidden role="dialog" aria-label="Chat tư vấn thẻ tín dụng">'
      + '<div class="c-head"><div class="c-av">' + ICON + '</div><div><b>Tư vấn thẻ tín dụng Đà Nẵng</b><small>● Đang trực tuyến · trả lời ngay</small></div><button type="button" class="c-x" aria-label="Đóng">×</button></div>'
      + '<div class="c-log" aria-live="polite"></div>'
      + '<form class="c-in"><input type="text" autocomplete="off" placeholder="Nhập câu hỏi…" aria-label="Nhập tin nhắn"><button type="submit">Gửi</button></form></div>'
      + '<button type="button" class="c-btn" aria-label="Chat tư vấn">' + ICON + '<span class="c-dot"></span></button>';
    document.body.appendChild(w);

    var tip = w.querySelector('.c-tip'), box = w.querySelector('.c-box'), log = w.querySelector('.c-log'),
        form = w.querySelector('.c-in'), input = form.querySelector('input');
    var lead = { service: '', amount: '', phone: '', name: '', notes: [] }, step = 'free', started = false, sent = false;

    function scroll() { log.scrollTop = log.scrollHeight; }
    function say(html, me) { var m = document.createElement('div'); m.className = 'c-m' + (me ? ' me' : ''); if (me) m.textContent = html; else m.innerHTML = html; log.appendChild(m); scroll(); }
    var queue = Promise.resolve();
    function bot(html) {
      queue = queue.then(function () {
        return new Promise(function (r) {
          var t = document.createElement('div'); t.className = 'c-typing'; t.textContent = 'Đang trả lời…'; log.appendChild(t); scroll();
          setTimeout(function () { t.remove(); say(html); r(); }, 550 + Math.min(html.length * 6, 900));
        });
      });
      return queue;
    }
    function choices(list, cb) {
      queue = queue.then(function () {
        var q = document.createElement('div'); q.className = 'c-q';
        list.forEach(function (t) { var b = document.createElement('button'); b.type = 'button'; b.textContent = t; b.onclick = function () { q.remove(); say(t, true); cb(t); }; q.appendChild(b); });
        log.appendChild(q); scroll();
      });
    }
    function setInput(ph, type, mode) { queue = queue.then(function () { input.type = type || 'text'; input.setAttribute('inputmode', mode || 'text'); input.placeholder = ph; input.value = ''; if (window.innerWidth > 600) input.focus(); }); }

    function send(final) {
      if (sent || !lead.phone) return; sent = true;
      var p = new URLSearchParams();
      p.append('name', lead.name || '(chat – chưa cho tên)'); p.append('phone', lead.phone);
      p.append('dich_vu', 'Chatbox – ' + (lead.service || 'chưa chọn'));
      p.append('ghi_chu', 'Số tiền: ' + (lead.amount || '?') + (lead.notes.length ? ' | Hỏi: ' + lead.notes.join(' / ').slice(0, 400) : ''));
      p.append('nguon', 'Chatbox ' + location.hostname + location.pathname); p.append('source', location.hostname); p.append('page', location.pathname);
      try { if (!(navigator.sendBeacon && navigator.sendBeacon(CRM, p))) fetch(CRM, { method: 'POST', mode: 'no-cors', keepalive: true, body: p }).catch(function () {}); } catch (e) {}
      try { if (window.gtag) gtag('event', 'generate_lead', { method: 'chatbox' }); if (window.fbq) fbq('track', 'Lead'); } catch (e) {}
    }
    /* Khách để lại số rồi đóng trang trước khi cho tên -> vẫn gửi */
    window.addEventListener('pagehide', function () { send(); });

    function askPhone(msg) {
      step = 'phone';
      bot(msg || 'Anh/chị để lại <b>số điện thoại</b>, nhân viên gọi lại báo phí chính xác trong 5 phút ạ (chỉ gọi 1 lần để báo phí).');
      setInput('Số điện thoại, VD: 0905 123 456', 'tel', 'tel');
    }
    function askAmount() {
      step = 'amount';
      bot('Anh/chị cần khoảng <b>bao nhiêu tiền</b> ạ?');
      setInput('VD: 20 triệu', 'text', 'decimal');
    }
    function pickService(t) {
      if (t === '💬 Nhắn Zalo') {
        if (window.__ttdZalo) window.__ttdZalo('chatbox'); else window.open(ZALO, '_blank');
        bot('Đang mở Zalo để anh/chị nhắn trực tiếp ạ. Nếu chưa mở được, bấm <a href="' + ZALO + '" target="_blank" rel="noopener">vào đây</a>.');
        bot('Hoặc để lại <b>số điện thoại</b> ở đây, nhân viên gọi lại báo phí trong 5 phút.');
        choices(SERVICES.slice(0, 4), pickService);
        return;
      }
      if (t === 'Hỏi phí / tư vấn') {
        bot('Phí hiện tại:<br>' + FEES);
        bot('Anh/chị cần làm dịch vụ nào ạ?');
        choices(SERVICES.slice(0, 4), pickService);
        return;
      }
      lead.service = t;
      bot(t === 'Đáo hạn thẻ tín dụng' ? 'Dạ, đáo hạn xong khoảng 15 phút, phí từ 1,9%. Anh/chị cần đáo hạn khoảng <b>bao nhiêu tiền</b> ạ?'
        : t === 'Nộp, chuyển tiền' ? 'Dạ, bên em nộp tiền trả nợ thẻ, nộp tiền mặt vào tài khoản hoặc giao tiền mặt tận nơi, phí báo trước. Anh/chị cần khoảng <b>bao nhiêu tiền</b> ạ?'
        : t === 'Rút tiền ví trả sau' ? 'Dạ, bên em rút được MoMo Ví Trả Sau, SPayLater, Kredivo, Home PayLater. Anh/chị cần rút khoảng <b>bao nhiêu tiền</b> ạ?'
        : 'Dạ, rút tiền thẻ tín dụng phí từ 1,8%, nhận tiền khoảng 15 phút. Anh/chị cần rút khoảng <b>bao nhiêu tiền</b> ạ?');
      step = 'amount'; setInput('VD: 20 triệu', 'text', 'decimal');
    }
    function phoneIn(v) { var p = v.replace(/[^\d+]/g, ''); return /^(\+?84|0)\d{8,10}$/.test(p) ? p : ''; }
    function answer(v) {
      for (var i = 0; i < FAQ.length; i++) if (FAQ[i][0].test(v)) return FAQ[i][1];
      return '';
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var v = input.value.trim(); if (!v) return;
      log.querySelectorAll('.c-q').forEach(function (q) { q.remove(); });
      say(v, true); input.value = '';
      var ph = phoneIn(v);
      if (ph && !lead.phone) {           /* khách gõ số ở bất kỳ bước nào */
        lead.phone = ph;
        if (!lead.amount && step === 'amount') lead.amount = '?';
        step = 'name';
        bot('Em đã nhận số <b>' + ph + '</b> ✅ Cho em xin <b>tên</b> để tiện xưng hô ạ?');
        setInput('Tên của anh/chị', 'text', 'text');
        choices(['Bỏ qua'], function () { finish(); });
        return;
      }
      if ((step === 'phone' || step === 'amount') && !/\d/.test(v)) {   /* khách hỏi thêm giữa chừng */
        lead.notes.push(v);
        bot(answer(v) || 'Dạ em ghi nhận, nhân viên sẽ giải đáp chi tiết khi gọi lại ạ.');
        if (step === 'amount') askAmount(); else askPhone();
        return;
      }
      if (step === 'phone') { bot('Số điện thoại chưa đúng, anh/chị nhập lại giúp em (10 số) nhé.'); return; }
      if (step === 'amount') {
        lead.amount = v;
        if (!lead.phone) { askPhone('Dạ ' + v + '. Anh/chị để lại <b>số điện thoại</b>, nhân viên gọi lại báo phí chính xác trong 5 phút ạ.'); return; }
        finish(); return;
      }
      if (step === 'name') { lead.name = v.slice(0, 60); finish(); return; }
      /* tin nhắn tự do: trả lời theo câu hỏi thường gặp */
      lead.notes.push(v);
      var a = answer(v);
      bot(a || 'Dạ em ghi nhận câu hỏi của anh/chị, nhân viên tư vấn sẽ giải đáp chi tiết khi gọi lại ạ.');
      if (!lead.phone) {
        if (!lead.service) { bot('Anh/chị cần làm dịch vụ nào ạ?'); choices(SERVICES.slice(0, 4), pickService); }
        else askPhone();
      }
    });
    function finish() {
      step = 'done'; send();
      bot('Cảm ơn ' + (lead.name ? 'anh/chị <b>' + lead.name.replace(/[<>&]/g, '') + '</b>' : 'anh/chị') + ' 🙏 Nhân viên sẽ gọi báo phí trong khoảng <b>5 phút</b> (7h30 – 21h00).');
      bot('Trong lúc chờ, anh/chị có thể xem <a href="' + SITE + 'bang-phi" target="_blank">bảng phí</a>. Cần hỏi thêm cứ nhắn ở đây ạ.');
      setInput('Nhập câu hỏi…');
      step = 'free';
    }

    function open() {
      tip.hidden = true; box.hidden = false;
      if (started) return; started = true;
      bot('Chào anh/chị 👋 Em là tư vấn viên <b>dịch vụ thẻ tín dụng Đà Nẵng</b>.');
      bot('Anh/chị cần hỗ trợ gì ạ? Chọn nhanh bên dưới hoặc gõ câu hỏi.');
      choices(SERVICES, pickService);
    }
    function close() { box.hidden = true; }
    w.querySelector('.c-btn').addEventListener('click', function () { box.hidden ? open() : close(); });
    w.querySelector('.c-x').addEventListener('click', close);
    tip.addEventListener('click', open);
    setTimeout(function () {
      try { if (sessionStorage.getItem('ttd-tip')) return; sessionStorage.setItem('ttd-tip', '1'); } catch (e) {}
      if (box.hidden) { tip.hidden = false; setTimeout(function () { tip.hidden = true; }, 9000); }
    }, 7000);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
