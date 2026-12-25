<?php
/* Cau noi chat TATI -> chat AI cua hiephoangmt.com (cung chu so huu). Khong chua khoa API nao o day. */
header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
const NGUON = 'https://hiephoangmt.com';
const TRANG = ['casamia-balanca'=>'casamia-balanca-hoi-an','sun-saphia'=>'sun-saphia-residence','fours-tower'=>'fours-tower','symphony-5'=>'symphony-5-sun-symphony-residence','s-light-tower'=>'s-light-tower','spana-tower'=>'spana-tower','cora-tower'=>'cora-tower','sun-galaxy'=>'sun-galaxy-complex','sun-solar'=>'sun-solar-residence'];
const TEN = ['casamia-balanca'=>'Casamia Balanca','sun-saphia'=>'Sun Saphia Residence','fours-tower'=>'FourS Tower','symphony-5'=>'Sun Symphony 5','s-light-tower'=>'S-Light Tower','spana-tower'=>'Spana Tower','cora-tower'=>'Cora Tower','sun-galaxy'=>'Sun Galaxy Complex','sun-solar'=>'Sun Solar Residence'];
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
while ($ls && $ls[0]['role'] === 'assistant') array_shift($ls);
if (!$ls || end($ls)['role'] !== 'user') ra(['ok'=>false], 400);
$conv = substr(preg_replace('/[^a-z0-9]/', '', strtolower((string) ($v['c'] ?? ''))), 0, 24); if (strlen($conv) < 8) ra(['ok'=>false], 400);
$dk = !empty($v['dk']); /* form dang ky: chi can luu so */
$dan = 'Tôi đang xem ' . ($k ? 'trang dự án ' . TEN[$k] : 'danh sách dự án') . ' trên website TATI Collection do anh Hiệp quản lý. Nhờ em trả lời thẳng câu hỏi, ngắn gọn, không cần giới thiệu lại bản thân, không gửi đường link' . ($k ? ', chỉ nói về dự án này' : '') . '.';
$dan .= ' Không dùng từ rẻ hoặc đắt, chỉ nói mức giá cụ thể.';
$en = ($v['n'] ?? '') === 'en' && !$dk;
if ($en) $dan = 'I am viewing ' . ($k ? 'the ' . TEN[$k] . ' project page' : 'the project list') . ' on the TATI Collection website managed by Mr Hiep. Please reply in English only, answer my question directly and briefly, state prices as figures and never use the words cheap or expensive, do not introduce yourself again and do not send links' . ($k ? ', and only talk about this project' : '') . '.';
array_unshift($ls, ['role'=>'user', 'text'=>$dan], ['role'=>'assistant', 'text'=>$en ? 'Certainly. Please go ahead with your question.' : 'Dạ vâng ạ, mời anh/chị đặt câu hỏi.']);
@set_time_limit(110);
$url = 'https://tati-collection.com/' . ($k ? "#$k" : '');
[$m, $r] = goi(NGUON . '/wp-admin/admin-ajax.php', ['action'=>'hh_chat', 'conv'=>'tati' . $conv, 'page'=>ma($k), 'lang'=>$en ? 'en' : 'vi', 'messages'=>json_encode($ls, JSON_UNESCAPED_UNICODE), 'src_url'=>$url, 'src_title'=>'TATI Collection' . ($k ? ' - ' . TEN[$k] : ''), 'src_first'=>'https://tati-collection.com/?utm_source=tati-collection&utm_medium=chat']);
$d = json_decode($r, true); $t = trim((string) ($d['data']['reply'] ?? '')); $che = (string) ($d['data']['mode'] ?? '');
if ($dk && $m === 200 && !empty($d['data']['lead'])) ra(['ok'=>true, 'so'=>true]);
if ($m !== 200 || $t === '' || $che === 'limit') ra(['ok'=>false, 'ly'=>'ban'], 502);
$t = preg_replace('/\[([^\]]+)\]\((?:https?:)?[^)]*\)/u', '$1', $t);
$t = preg_replace('~(?:https?://|www\.)\S+|hiephoangmt\.com\S*~iu', '', $t);
$t = preg_replace(['/\bem Hiệp\b/u', '/\b(?:anh )?(?:Hoàng )?Hiệp\b(?! (?:hội|hòa|định))/u'], ['em', 'đội TATI'], $t);
$t = preg_replace(['/giá rẻ/u','/(?<!\p{L})rẻ nhất/u','/(?<!\p{L})rẻ hơn/u','/(?<!\p{L})rẻ(?!\p{L})/u','/(?<!\p{L})đắt nhất/u','/(?<!\p{L})đắt hơn/u','/(?<!\p{L})đắt(?!\p{L})/u'], ['giá tốt','giá thấp nhất','giá thấp hơn','giá tốt','giá cao nhất','giá cao hơn','giá cao'], $t);
if ($en) $t = preg_replace('/\b(?:Mr\.? )?(?:Hoang )?(?:Hiep|Hiệp)\b/u', 'the TATI team', $t);
ra(['ok'=>true, 't'=>trim(preg_replace('/[ \t]{2,}/', ' ', $t)), 'ai'=>$che === 'ai', 'so'=>!empty($d['data']['lead'])]);
