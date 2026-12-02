"""Gắn khung chat "Trợ lý tuyển dụng của Hiệp" (hỏi đáp + form nộp hồ sơ) vào mọi trang,
bỏ nút Gọi / Zalo / Nhắn tin khỏi cụm nút nổi, và cho bong bóng "Chào bạn" mở khung chat.
Khung chat lấy từ tools/chatbot_widget.html. Chạy lại không bị nhân đôi.
Thứ tự chạy: python3 tools/add_chatbot.py && python3 tools/add_fb_follow.py
"""
import glob, os, re

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
WIDGET = open(os.path.join(ROOT, 'tools', 'chatbot_widget.html'), encoding='utf-8').read().strip()
RX_W = re.compile(r'<!--hhchat-->.*?<!--/hhchat-->\n?', re.S)
RX_L = re.compile(r'<!--hhc-launch-->.*?<!--/hhc-launch-->\n?\s*', re.S)
RX_DROP = [re.compile(p, re.S) for p in (
    r'\s*<a class="hhf-zalo".*?</a>', r'\s*<a class="hhf-call".*?</a>', r'\s*<a class="hhf-chat hhf-sms".*?</a>',
    r'\s*<a class="fab-zalo".*?</a>', r'\s*<a class="fab-call".*?</a>', r'\s*<a class="fab-chat fab-sms".*?</a>')]
CHAT_SVG = ('<svg viewBox="0 0 24 24"><path d="M12 3C6.5 3 2 6.9 2 11.6c0 2.6 1.4 5 3.7 6.5L5 21.5l3.8-2.1c1 .3 2.1.4 3.2.4 '
            '5.5 0 10-3.9 10-8.6S17.5 3 12 3zm-4.5 9.9a1.3 1.3 0 1 1 0-2.6 1.3 1.3 0 0 1 0 2.6zm4.5 0a1.3 1.3 0 1 1 0-2.6 '
            '1.3 1.3 0 0 1 0 2.6zm4.5 0a1.3 1.3 0 1 1 0-2.6 1.3 1.3 0 0 1 0 2.6z"/></svg>')
TIP_TXT = '<b>Chào bạn 👋 Mình là trợ lý của Hiệp</b>Hỏi lương, thưởng, đào tạo… mình trả lời ngay. <i>Bấm để hỏi nhé!</i>'


def launcher(p):  # p = 'hhf' (bài viết) hoặc 'fab' (trang chủ, vị trí)
    return (f'<!--hhc-launch--><a class="{p}-chat hhc-open" href="#hoi-dap-nhanh" aria-label="Hỏi đáp tuyển dụng">'
            f'<span class="{p}-lb">Hỏi đáp <b>tuyển dụng</b></span><span class="{p}-ic">{CHAT_SVG}</span></a><!--/hhc-launch-->\n  ')


def apply(s):
    s = RX_W.sub('', s)
    s = RX_L.sub('', s)
    for rx in RX_DROP:
        s = rx.sub('', s)
    for p in ('hhf', 'fab'):
        # bong bóng chào mở khung chat thay vì Zalo
        s = re.sub(rf'<a class="{p}-tip[^"]*" href="[^"]*"( target="_blank" rel="noopener")?>.*?</a>',
                   f'<a class="{p}-tip hhc-open" href="#hoi-dap-nhanh">{TIP_TXT}</a>', s, flags=re.S)
        m = re.search(rf'<a class="{p}-tip hhc-open"[^>]*>.*?</a>\n?\s*', s, re.S)
        if m:
            s = s[:m.end()] + launcher(p) + s[m.end():]
    i = s.rfind('</body>')
    if i > 0:
        s = s[:i] + WIDGET + '\n' + s[i:]
    return s


if __name__ == '__main__':
    files = [os.path.join(ROOT, 'index.html')] + sorted(glob.glob(os.path.join(ROOT, 'vi-tri', '*.html'))) + sorted(glob.glob(os.path.join(ROOT, 'bai', '*.html')))
    for f in files:
        s = open(f, encoding='utf-8').read()
        n = apply(s)
        open(f, 'w', encoding='utf-8').write(n)
        print(os.path.relpath(f, ROOT), n.count('hhc-open'), 'zalo' if ('hhf-zalo' in n or 'fab-zalo' in n) else '')
