<?php
/* Nhan ho so ung tuyen: luu ngoai thu muc web va gui ve lienhe@tati-collection.com. Khong co mat khau trong tep nay. */
const DEN = 'lienhe@tati-collection.com'; const TOIDA = 8 * 1048576;
const LOAI = ['pdf'=>['application/pdf'], 'doc'=>['application/msword', 'application/vnd.ms-office', 'application/x-ole-storage', 'application/cdfv2'], 'docx'=>['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'], 'jpg'=>['image/jpeg'], 'jpeg'=>['image/jpeg'], 'png'=>['image/png']];
ini_set('display_errors', '0'); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex'); header('X-Content-Type-Options: nosniff');
function ra($a, $m = 200) { http_response_code($m); echo json_encode($a, JSON_UNESCAPED_UNICODE); exit; }
function kho() { $d = dirname(__DIR__, 2) . '/tati-cap-nhat/ho-so'; if (!is_dir($d)) @mkdir($d, 0700, true); return is_dir($d) && is_writable($d) ? $d : ''; }
function qua($ten, $giay, $toida) {
	$d = kho() ?: sys_get_temp_dir(); $h = @fopen($d . '/d-' . md5($ten . intdiv(time(), $giay)), 'c+'); if (!$h) return false;
	flock($h, LOCK_EX); $n = (int) stream_get_contents($h) + 1; ftruncate($h, 0); rewind($h); fwrite($h, (string) $n); fclose($h); return $n > $toida;
}
function co($s) { $s = trim($s); $n = (float) $s; $d = strtolower(substr($s, -1)); return (int) ($n * ($d === 'g' ? 1073741824 : ($d === 'm' ? 1048576 : ($d === 'k' ? 1024 : 1)))); }
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') ra(['ok'=>kho() !== '' && function_exists('mail') && class_exists('finfo') && min(co(ini_get('upload_max_filesize')), co(ini_get('post_max_size'))) >= TOIDA, 'thu'=>function_exists('mail'), 'kho'=>kho() !== '', 'loai'=>class_exists('finfo'), 'tep'=>ini_get('upload_max_filesize')]);
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') ra(['ok'=>false], 405);
if (!in_array(parse_url((string) ($_SERVER['HTTP_ORIGIN'] ?? ''), PHP_URL_HOST), ['tati-collection.com', 'www.tati-collection.com'], true)) ra(['ok'=>false], 403);
if (!$_POST && !$_FILES) ra(['ok'=>false, 'ly'=>'tep'], 413);
if (trim((string) ($_POST['web'] ?? '')) !== '') ra(['ok'=>true]); /* o an, chi may tu dien */
$s = static fn($k, $n) => mb_substr(trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string) ($_POST[$k] ?? '')) ?? ''), 0, $n);
$ten = $s('ten', 60); $sdt = preg_replace('/^\+?84/', '0', preg_replace('/[^\d+]/', '', $s('so', 20))); $mail = $s('email', 100); $vt = $s('vt', 60); $loi = $s('loi', 800);
if ($ten === '' || !preg_match('/^0[35789]\d{8}$/', $sdt) || ($mail !== '' && !filter_var($mail, FILTER_VALIDATE_EMAIL))) ra(['ok'=>false, 'ly'=>'thieu'], 400);
$ng = $s('ng', 120); $f = $_FILES['tep'] ?? null; $co = is_array($f) && ($f['error'] ?? null) !== UPLOAD_ERR_NO_FILE; /* tep khong bat buoc */
$duoi = $kieu = '';
if ($co) {
if (!$f || !is_int($f['error'] ?? null) || $f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name']) || $f['size'] < 1 || $f['size'] > TOIDA) ra(['ok'=>false, 'ly'=>'tep'], 400);
$duoi = strtolower(pathinfo((string) $f['name'], PATHINFO_EXTENSION)); $kieu = strtolower((string) (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']));
if (!isset(LOAI[$duoi]) || !in_array($kieu, LOAI[$duoi], true)) ra(['ok'=>false, 'ly'=>'loai'], 400);
}
if (qua('ip' . ($_SERVER['REMOTE_ADDR'] ?? ''), 3600, 5) || qua('ngay', 86400, 80)) ra(['ok'=>false, 'ly'=>'nhieu'], 429);
$d = kho(); $ma = date('Ymd-His') . '-' . bin2hex(random_bytes(4)); $tepmoi = $co ? "$ma.$duoi" : ''; $luu = false; $nd = $co ? (string) file_get_contents($f['tmp_name']) : '';
$chu = "Hồ sơ ứng tuyển từ tati-collection.com\n\nHọ tên: $ten\nSố Zalo: $sdt\nEmail: " . ($mail ?: 'không ghi') . "\nVị trí: " . ($vt ?: 'chưa chọn') . "\nLời nhắn: " . ($loi ?: 'không có') . "\nThời gian: " . (new DateTime('now', new DateTimeZone('Asia/Ho_Chi_Minh')))->format('H:i d/m/Y') . "\nNguồn: " . ($ng ?: 'không rõ') . ($co ? "\nTệp đính kèm: $tepmoi\n\nChỉ mở tệp khi bạn thấy đúng là hồ sơ ứng tuyển.\n" : "\nTệp đính kèm: chưa có\n");
if ($d) {
	$luu = (!$co || move_uploaded_file($f['tmp_name'], "$d/$tepmoi")) && @file_put_contents("$d/$ma.txt", $chu, LOCK_EX) !== false; if ($co) @chmod("$d/$tepmoi", 0600); @chmod("$d/$ma.txt", 0600);
	foreach (glob("$d/*") ?: [] as $x) if (@filemtime($x) < time() - 180 * 86400) @unlink($x); /* xoa ho so cu qua 180 ngay */
}
$ra = 'tati' . bin2hex(random_bytes(12)); $h = ['MIME-Version: 1.0', 'From: TATI Collection <' . DEN . '>', "Content-Type: multipart/mixed; boundary=\"$ra\""]; if ($mail !== '') $h[] = "Reply-To: <$mail>";
$than = "--$ra\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($chu)) . ($co ? "--$ra\r\nContent-Type: $kieu; name=\"$tepmoi\"\r\nContent-Transfer-Encoding: base64\r\nContent-Disposition: attachment; filename=\"$tepmoi\"\r\n\r\n" . chunk_split(base64_encode($nd)) : '') . "--$ra--\r\n";
$gui = @mail(DEN, mb_encode_mimeheader("Hồ sơ ứng tuyển: $ten" . ($vt ? ", $vt" : ''), 'UTF-8', 'B', "\r\n"), $than, implode("\r\n", $h), '-f' . DEN);
ra(['ok'=>$gui || $luu, 'thu'=>$gui], $gui || $luu ? 200 : 502);
