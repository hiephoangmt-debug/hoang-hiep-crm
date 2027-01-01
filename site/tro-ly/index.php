<?php
/* Cau noi chat TATI -> chat AI cua hiephoangmt.com (cung chu so huu). Khong chua khoa API nao o day. */
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
const NGUON = 'https://hiephoangmt.com'; const HOP = 'lienhe@tati-collection.com';
const TRANG = ['casamia-balanca'=>'casamia-balanca-hoi-an','sun-saphia'=>'sun-saphia-residence','fours-tower'=>'fours-tower','symphony-5'=>'symphony-5-sun-symphony-residence','s-light-tower'=>'s-light-tower','spana-tower'=>'spana-tower','cora-tower'=>'cora-tower','sun-galaxy'=>'sun-galaxy-complex','sun-solar'=>'sun-solar-residence','fpt-plaza-4'=>'fpt-plaza-4','hoiana-beach-villas'=>'hoiana-beach-villas'];
const TEN = ['casamia-balanca'=>'Casamia Balanca','sun-saphia'=>'Sun Saphia Residence','fours-tower'=>'FourS Tower','symphony-5'=>'Sun Symphony 5','s-light-tower'=>'S-Light Tower','spana-tower'=>'Spana Tower','cora-tower'=>'Cora Tower','sun-galaxy'=>'Sun Galaxy Complex','sun-solar'=>'Sun Solar Residence','fpt-plaza-4'=>'FPT Plaza 4','fpt-plaza-3'=>'FPT Plaza 3','hoiana-beach-villas'=>'Hoiana Beach Villas'];
function ra($a, $m = 200) { http_response_code($m); echo json_encode($a, JSON_UNESCAPED_UNICODE); exit; }
function kho() { $d = dirname(__DIR__, 2) . '/tati-cap-nhat/chat'; if (!is_dir($d)) @mkdir($d, 0700, true); return is_dir($d) && is_writable($d) ? $d : sys_get_temp_dir(); }
function goi($url, $post = null, $giay = 90) {
	$c = curl_init($url);
	curl_setopt_array($c, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_CONNECTTIMEOUT=>8, CURLOPT_TIMEOUT=>$giay, CURLOPT_FOLLOWLOCATION=>$post === null, CURLOPT_MAXREDIRS=>3, CURLOPT_USERAGENT=>'Mozilla/5.0 (compatible; TATI-Collection-Chat; +https://tati-collection.com/)', CURLOPT_REFERER=>NGUON . '/']);
	if ($post !== null) curl_setopt_array($c, [CURLOPT_POST=>true, CURLOPT_POSTFIELDS=>http_build_query($post)]);
	$r = curl_exec($c); $m = (int) curl_getinfo($c, CURLINFO_HTTP_CODE); curl_close($c); return [$m, (string) $r];
}
/* Ma trang du an ben kia, nho 7 ngay */
function ma($k) {
	if (!isset(TRANG[$k])) return 0;
	$f = kho() . "/ma-$k.txt";
	if (is_file($f) && filemtime($f) > time() - 604800) return (int) file_get_contents($f);
	[$m, $h] = goi(NGUON . '/du-an/' . TRANG[$k] . '/', null, 15); $id = 0;
	if ($m === 200 && (preg_match('/HH_CHAT\s*=\s*\{.*?"page"\s*:\s*"?(\d+)/s', $h, $x) || preg_match('/\bpostid-(\d+)/', $h, $x))) $id = (int) $x[1];
	if ($id) @file_put_contents($f, $id, LOCK_EX);
	return $id;
}
/* Khach de lai so: gui thu bao, moi so trong mot cuoc chat chi bao mot lan */
function bao($conv, $noi, $ls, $url) {
	$cuoi = (string) (end($ls)['text'] ?? '');
	if (!preg_match('/(?<!\d)(?:\+?84|0)[ .\-]?[35789](?:[ .\-]?\d){8}(?!\d)/', $cuoi, $x)) return false;
	$so = preg_replace('/^\+?84/', '0', preg_replace('/[^\d+]/', '', $x[0]));
	$f = kho() . '/d-b' . md5($conv . $so); if (is_file($f)) return true;
	$chu = "Khách để lại số trên tati-collection.com\n\nSố Zalo: $so\nTrang: $noi\nĐường dẫn: $url\nThời gian: " . (new DateTime('now', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('H:i d/m/Y') . "\n\nNội dung:\n";
	foreach ($ls as $m) $chu .= ($m['role'] === 'user' ? 'Khách: ' : 'Trợ lý: ') . $m['text'] . "\n";
	$ok = @mail(HOP, mb_encode_mimeheader("Khách mới TATI: $so, $noi", 'UTF-8', 'B', "\r\n"), chunk_split(base64_encode($chu)), implode("\r\n", ['MIME-Version: 1.0', 'From: TATI Collection <' . HOP . '>', 'Content-Type: text/plain; charset=UTF-8', 'Content-Transfer-Encoding: base64']), '-f' . HOP);
	if ($ok) @file_put_contents($f, '1', LOCK_EX); return $ok;
}
/* Dem luot theo dia chi va ca ngay */
function qua($ten, $giay, $toida) {
	$f = kho() . '/d-' . md5($ten . intdiv(time(), $giay)); $h = @fopen($f, 'c+'); if (!$h) return false;
	flock($h, LOCK_EX); $n = (int) stream_get_contents($h) + 1; ftruncate($h, 0); rewind($h); fwrite($h, (string) $n); fclose($h);
	if (random_int(1, 60) === 1) foreach (glob(kho() . '/d-*') ?: [] as $x) if (@filemtime($x) < time() - 172800) @unlink($x);
	return $n > $toida;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
	if (qua('kt', 60, 6)) ra(['ok'=>false], 429);
	$k = (string) ($_GET['da'] ?? ''); [$m] = goi(NGUON . '/wp-admin/admin-ajax.php', ['action'=>'hh_chat'], 15);
	ra(['ok'=>$m > 0, 'cong'=>$m, 'ma'=>isset(TRANG[$k]) ? ma($k) : null]);
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') ra(['ok'=>false], 405);
$g = parse_url((string) ($_SERVER['HTTP_ORIGIN'] ?? ''), PHP_URL_HOST);
if (!in_array($g, ['tati-collection.com', 'www.tati-collection.com'], true)) ra(['ok'=>false], 403);
$v = json_decode((string) file_get_contents('php://input', false, null, 0, 40000), true);
if (!is_array($v)) ra(['ok'=>false], 400);
if (qua('ip' . ($_SERVER['REMOTE_ADDR'] ?? ''), 600, 15) || qua('ngay', 86400, 300)) ra(['ok'=>false, 'ly'=>'nhieu'], 429);
$k = isset(TRANG[$v['da'] ?? '']) ? $v['da'] : ''; $ls = [];
foreach (array_slice(is_array($v['ls'] ?? null) ? $v['ls'] : [], -10) as $m) {
	$t = trim(mb_substr((string) ($m['t'] ?? ''), 0, 700)); if ($t !== '') $ls[] = ['role'=>($m['v'] ?? '') === 'a' ? 'assistant' : 'user', 'text'=>$t];
}
$mo = ''; while ($ls && $ls[0]['role'] === 'assistant') $mo = array_shift($ls)['text']; /* cau tro ly vua chu dong hoi khach */
if (!$ls || end($ls)['role'] !== 'user') ra(['ok'=>false], 400);
$conv = substr(preg_replace('/[^a-z0-9]/', '', strtolower((string) ($v['c'] ?? ''))), 0, 24); if (strlen($conv) < 8) ra(['ok'=>false], 400);
$dk = !empty($v['dk']); /* form dang ky: chi can luu so */
$noi = $k ? TEN[$k] : (($v['muc'] ?? '') === 'tuyen-dung' ? 'Tuyển dụng' : 'Trang chung');
$thu = empty($v['hs']) && bao($conv, $noi, $ls, 'https://tati-collection.com/' . ($k ? "du-an/$k/" : '')); /* hs: ho so ung tuyen da co thu rieng */
$dan = 'Tôi đang xem ' . ($k ? 'trang dự án ' . TEN[$k] : 'danh sách dự án') . ' trên website TATI Collection do anh Hiệp quản lý. Nhờ em trả lời thẳng câu hỏi, ngắn gọn, không cần giới thiệu lại bản thân, không gửi đường link' . ($k ? ', chỉ nói về dự án này' : '') . '.';
$dan .= ' Không dùng từ rẻ hoặc đắt, chỉ nói mức giá cụ thể.';
const MUC = ['tong-quan'=>'tổng quan','vi-tri'=>'vị trí','tien-ich'=>'tiện ích','xem-3d'=>'bản 3D','mat-bang'=>'mặt bằng','loai-nha'=>'các loại căn','gioi-han'=>'penthouse và shophouse','gia'=>'giá','chinh-sach'=>'lịch thanh toán','phap-ly'=>'pháp lý','tien-do'=>'tiến độ','lien-he'=>'hẹn xem nhà','tuyen-dung'=>'tuyển dụng','van-hoa'=>'văn hóa công ty','bai-vh'=>'văn hóa công ty','bo-suu-tap'=>'danh sách dự án','ban-do'=>'bản đồ dự án','he-so-k'=>'bài hệ số K giá đất Đà Nẵng 2027'];
$muc = (string) ($v['muc'] ?? ''); $xin = !empty($v['xin']);
if (!$dk && isset(MUC[$muc])) $dan .= ' Tôi đang dừng ở phần ' . MUC[$muc] . '.';
if (!$dk) $dan .= ' Cách nói: ấm, lịch sự, như người tư vấn giỏi biết lắng nghe. Câu đầu cho thấy đã hiểu điều tôi quan tâm, rồi trả lời đúng ý trong khoảng 90 chữ, có số thì nêu số, chưa chắc thì nói chưa chắc. Không hối thúc, không nói sắp hết căn, không hứa lời lãi. '
	. ($xin ? 'Không hỏi thêm gì ở cuối, vì ngay bên dưới đã có ô để tôi ghi số Zalo.' : 'Kết bằng đúng một câu hỏi nhẹ, dễ trả lời, về nhu cầu của tôi. Lượt này đừng xin số điện thoại.');
$them = [];
if (!$dk && !$k && $muc !== 'tuyen-dung') $them[] = 'Chỉ gợi ý trong mười hai dự án của TATI Collection: ' . implode(', ', TEN) . '. Không nhắc dự án khác, không nói chuyện thuê. Gợi ý nhiều nhất hai dự án hợp nhất, mỗi dự án một lý do.';
if (!$dk && $muc === 'tuyen-dung') $them[] = 'Tôi hỏi về việc làm tại Tatiland, không hỏi mua nhà. Thông tin: Nhân viên kinh doanh, chưa cần kinh nghiệm, đào tạo từ đầu, có người kèm tới giao dịch đầu tiên; Chuyên viên kinh doanh, hỗ trợ 50 - 100% marketing; Chuyên gia kinh doanh, lương 7 - 10 triệu cộng hoa hồng và thưởng; Trưởng nhóm kinh doanh; Trưởng phòng kinh doanh, lương 10 - 20 triệu. Văn phòng 23 - 25 Nguyễn Phước Lan, Đà Nẵng. Gửi hồ sơ ngay trên trang. Mức nào không có ở đây thì nói sẽ trao đổi khi gặp.';
$en = ($v['n'] ?? '') === 'en' && !$dk;
define('TATI_K1', 1); require __DIR__ . '/tra.php';
if (!$dk && !$k && $muc !== 'tuyen-dung' && ($tk = tra_k1($ls, $muc, $en)) !== null) ra(['ok'=>true, 't'=>$tk, 'ai'=>false, 'so'=>$thu, 'xs'=>mb_strpos($tk, '**') !== false || mb_strpos($tk, 'số Zalo') !== false || strpos($tk, 'Zalo number') !== false]);
if ($en) $dan = 'I am viewing ' . ($k ? 'the ' . TEN[$k] . ' project page' : 'the project list') . ' on the TATI Collection website managed by Mr Hiep. Please reply in English only, answer my question directly and briefly, state prices as figures and never use the words cheap or expensive, do not introduce yourself again and do not send links' . ($k ? ', and only talk about this project' : '') . '.';
if ($en) {
	$dan .= ' Tone: warm, courteous, a good listener. Show you understood, answer in about 80 words, give figures when you have them and say so when unsure. No pressure, no claims that homes are selling out, no promised returns. ' . ($xin ? 'Do not ask anything at the end, a box for my Zalo number is right below.' : 'End with exactly one light question about my needs. Do not ask for my phone number this time.');
	$them = [];
	if (!$k && $muc !== 'tuyen-dung') $them[] = 'Only suggest from these nine projects: ' . implode(', ', TEN) . '. Suggest at most two, with one reason each.';
	if ($muc === 'tuyen-dung') $them[] = 'I am asking about jobs at Tatiland, not buying. Facts: Sales associate, no experience needed, trained from scratch, accompanied until the first sale; Sales specialist, 50 - 100% marketing support; Senior sales specialist, salary VND 7 - 10 million plus commission and bonus; Sales team leader; Sales manager, salary VND 10 - 20 million. Office: 23 - 25 Nguyen Phuoc Lan, Da Nang. Apply on this page.';
}
if ($muc === 'he-so-k' && !$dk) $them = [$en ? 'Facts: the K coefficient (Decision 193/2026/QĐ-UBND of Da Nang, in force from 01/01/2027) is multiplied by the official land price table to get the price the State uses for land-related charges. It is not a selling price. Do not quote a K figure for any street; ask me to type the street name so the site can look it up.' : 'Tôi hỏi về hệ số K giá đất, không hỏi mua dự án, đừng gợi ý dự án. Thông tin: hệ số K theo Quyết định 193/2026/QĐ-UBND của Đà Nẵng, áp dụng từ 01/01/2027, nhân với bảng giá đất để ra giá Nhà nước dùng khi tính tiền đất, không phải giá mua bán. Đừng tự nêu con số K của đường nào, hãy mời tôi gõ tên đường để trang tra đúng.'];
if ($mo !== '' && !$dk) $them[] = $en ? 'You have just asked me: "' . $mo . '" My next message answers that.' : 'Em vừa hỏi tôi: "' . $mo . '" Câu tiếp theo của tôi là trả lời câu đó.';
$dau = [];
foreach (array_merge([$dan], $them) as $x) { $dau[] = ['role'=>'user', 'text'=>$x]; $dau[] = ['role'=>'assistant', 'text'=>$en ? 'Understood. Please go on.' : 'Dạ vâng ạ, em nhớ rồi.']; }
$ls = array_merge($dau, array_slice($ls, -6));
@set_time_limit(110);
$url = 'https://tati-collection.com/' . ($k ? "du-an/$k/" : ($muc === 'tuyen-dung' ? 'tuyen-dung/' : ''));
[$m, $r] = goi(NGUON . '/wp-admin/admin-ajax.php', ['action'=>'hh_chat', 'conv'=>'tati' . $conv, 'page'=>ma($k), 'lang'=>$en ? 'en' : 'vi', 'messages'=>json_encode($ls, JSON_UNESCAPED_UNICODE), 'src_url'=>$url, 'src_title'=>'TATI Collection' . ($k ? ' - ' . TEN[$k] : ''), 'src_first'=>'https://tati-collection.com/?utm_source=tati-collection&utm_medium=chat']);
$d = json_decode($r, true); $t = trim((string) ($d['data']['reply'] ?? '')); $che = (string) ($d['data']['mode'] ?? '');
if ($dk && ($thu || ($m === 200 && !empty($d['data']['lead'])))) ra(['ok'=>true, 'so'=>true]);
if ($m !== 200 || $t === '' || $che === 'limit') ra(['ok'=>false, 'ly'=>'ban'], 502);
$t = preg_replace('/\[([^\]]+)\]\((?:https?:)?[^)]*\)/u', '$1', $t);
$t = preg_replace('~(?:https?://|www\.)\S+|hiephoangmt\.com\S*~iu', '', $t);
$t = preg_replace(['/\bem Hiệp\b/u', '/\b(?:anh )?(?:Hoàng )?Hiệp\b(?! (?:hội|hòa|định))/u'], ['em', 'đội TATI'], $t);
$t = preg_replace(['/giá rẻ/u','/(?<!\p{L})rẻ nhất/u','/(?<!\p{L})rẻ hơn/u','/(?<!\p{L})rẻ(?!\p{L})/u','/(?<!\p{L})đắt nhất/u','/(?<!\p{L})đắt hơn/u','/(?<!\p{L})đắt(?!\p{L})/u'], ['giá tốt','giá thấp nhất','giá thấp hơn','giá tốt','giá cao nhất','giá cao hơn','giá cao'], $t);
/* mot cach xung ho cho ca khung chat: minh - ban */
function xungho($t) { return preg_replace(['/(?<!\p{L})(?:Dạ|Vâng)(?: vâng)?(?: ạ)?,? +(?=\p{L})/u', '/\s+ạ(?=[\s.,!?]|$)/u', '/Anh\/chị|Anh chị/u', '/anh\/chị|anh chị/u', '/(?<!\p{L})(?<!trẻ )(?<!anh )(?<!chị )(?<!các )em(?!\p{L}| bé| nhỏ)/u', '/(?<!\p{L})Em(?!\p{L}| bé)/u'], ['', '', 'Bạn', 'bạn', 'mình', 'Mình'], $t); }
if (!$en) { $t = xungho($t); $t = mb_strtoupper(mb_substr($t, 0, 1)) . mb_substr($t, 1); }
if ($en) $t = preg_replace('/\b(?:Mr\.? )?(?:Hoang )?(?:Hiep|Hiệp)\b/u', 'the TATI team', $t);
ra(['ok'=>true, 't'=>trim(preg_replace('/[ \t]{2,}/', ' ', $t)), 'ai'=>$che === 'ai', 'so'=>!empty($d['data']['lead'])]);
