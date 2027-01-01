<?php
/* Tra he so K1 nam 2027 theo ten duong, tra loi thang tu Phu luc IIA (khong qua AI). Tra ve null neu cau hoi khong thuoc phan nay. */
if (!defined('TATI_K1')) { http_response_code(404); exit; }
function k_thuong($s) { /* chu thuong, thong nhat vi tri dau */
	$s = mb_strtolower(class_exists('Normalizer') ? (Normalizer::normalize($s, Normalizer::FORM_C) ?: $s) : $s, 'UTF-8');
	$s = strtr($s, ['oà'=>'òa','oá'=>'óa','oả'=>'ỏa','oã'=>'õa','oạ'=>'ọa','oè'=>'òe','oé'=>'óe','oẻ'=>'ỏe','oẽ'=>'õe','oẹ'=>'ọe','uỳ'=>'ùy','uý'=>'úy','uỷ'=>'ủy','uỹ'=>'ũy','uỵ'=>'ụy']);
	$s = preg_replace('/(q)(ù|ú|ủ|ũ|ụ)y/u', '$1$2y', $s);
	return ' ' . trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', $s)) . ' ';
}
function k_khong($s) { static $b = null;
	if (!$b) { $b = []; foreach (['a'=>'àáảãạăằắẳẵặâầấẩẫậ','e'=>'èéẻẽẹêềếểễệ','i'=>'ìíỉĩị','o'=>'òóỏõọôồốổỗộơờớởỡợ','u'=>'ùúủũụưừứửữự','y'=>'ỳýỷỹỵ','d'=>'đ'] as $k => $v) foreach (mb_str_split($v) as $c) $b[$c] = $k; }
	return strtr($s, $b);
}
/* Cac ten duong nam trong cau, theo thu tu xuat hien, ten dai uu tien */
function k_tim($cau, $K, $gan = false) { static $ds = null;
	if ($ds === null) { $ds = [];
		foreach ($K['L'] as $i => $x) $ds[k_khong(k_thuong($x[0]))][] = [k_thuong($x[0]), $i];
		foreach ($K['thieu'] as $t) $ds[k_khong(k_thuong($t))][] = [k_thuong($t), -1, $t]; }
	$t = explode(' ', trim(k_thuong($cau))); $k = explode(' ', trim(k_khong(k_thuong($cau)))); $n = count($k); $ra = [];
	for ($i = 0; $i < $n; $i++) for ($d = min(9, $n - $i); $d >= 1; $d--) {
		$c = ' ' . implode(' ', array_slice($k, $i, $d)) . ' '; if (!isset($ds[$c])) continue;
		if ($d === 1 && !preg_match('/\d/', $c) && ($k[$i - 1] ?? '') !== 'duong') continue;
		$g = ' ' . implode(' ', array_slice($t, $i, $d)) . ' '; $dung = array_values(array_filter($ds[$c], fn($x) => $x[0] === $g));
		$dau = $g !== $c; if ($dau && !$dung && $d < 3 && !$gan) continue; /* go co dau ma khac han: khong phai ten nay */
		$ra[] = ['i'=>$i, 'd'=>$d, 'x'=>$dung ?: $ds[$c]]; $i += $d - 1; break;
	}
	return $ra;
}
function tra_k1($ls, $muc, $en) {
	$q = (string) end($ls)['text']; $b = k_khong(k_thuong($q)); $truoc = '';
	if (preg_match('/(?<!\d)(?:\+?84|0)[ .\-]?[35789](?:[ .\-]?\d){8}(?!\d)/', $q)) return null;
	foreach (array_reverse(array_slice($ls, 0, -1)) as $m) if ($m['role'] === 'assistant') { $truoc = $m['text']; break; }
	$hoi = (bool) preg_match('/ (he so|k1|he k|k nam|k 2027|k duong|coefficient|k factor|phu luc iia|bang gia dat|gia dat nha nuoc|land price table) /', $b);
	$mach = $muc === 'he-so-k' || preg_match('/Phụ lục IIA|Appendix IIA/u', $truoc);
	if (!$hoi && !$mach) return null;
	if (preg_match('/ (la gi|nghia la|cach tinh|tinh the nao|tinh sao|de lam gi|what is|how is|meaning) /', $b) && !preg_match('/ duong /', $b)) return null;
	if (!$hoi && preg_match('/ (can ho|du an|chinh sach|mua nha|booking|dat coc|apartment|project) /', $b)) return null;
	$K = require __DIR__ . '/k1.php'; $n = k_tim($q, $K); $cu = false;
	if (!$n && preg_match('/ (doan|kiet|hem|vi tri|vt ?[1-5]|mat tien|alley|section|position) /', $b)) { /* hoi tiep ve duong vua noi */
		foreach (array_reverse(array_slice($ls, 0, -1)) as $m) if ($m['role'] === 'user' && ($n = k_tim($m['text'], $K))) { $n = [$n[0]]; $cu = true; break; } }
	$gan = false; if (!$n && $hoi) { $n = k_tim($q, $K, true); $gan = (bool) $n; }
	$S = fn($v) => $en ? str_replace(',', '.', $v) : $v;
	if (!$n) {
		$duong = preg_match('/ (duong|street|road) \S+/', $b) && !preg_match('/ duong (nao|nay|do|gi|song|lon|nho|ven|pho) /', $b); $ten = preg_match('/^\s*(?:\p{Lu}[\p{L}]*\s+){1,4}(?:\p{Lu}[\p{L}]*|\d+)\s*\??$/u', $q);
		if ($duong || ($mach && $ten)) return $en ? 'I could not find that street in Appendix IIA, which lists the K1 coefficient for 12 central wards of Da Nang. Could you check the spelling, or give me the full name with its number? If the house is outside these wards, message us on Zalo 0904 567 009 and we will look it up for you.'
				: 'Mình chưa tìm thấy tên đường này trong Phụ lục IIA, là phần ghi hệ số K1 của 12 phường trung tâm Đà Nẵng. Bạn xem lại giúp tên đường, ghi đủ cả số phía sau nếu có nhé. Nếu nhà ở ngoài 12 phường này, bạn nhắn Zalo 0904 567 009, bên mình tra giúp.';
		if ($hoi) return $en ? 'Happy to look it up. Which street is the house on? Add the nearest cross streets if it is a long one, and I will give you the 2027 K1 coefficient.' : 'Mình tra được cho bạn. Nhà mình ở đường nào? Nếu là đường dài, bạn ghi thêm đoạn gần ngã tư nào, mình báo đúng hệ số K1 năm 2027.';
		return null;
	}
	$con = $b; /* phan con lai cua cau, bo ten duong chinh */
	$w = explode(' ', trim($b)); if (!$cu) { array_splice($w, $n[0]['i'], $n[0]['d']); $con = ' ' . implode(' ', $w) . ' '; }
	$moc = []; if (!$cu) foreach (array_slice($n, 1) as $x) $moc[] = trim(k_khong($x['x'][0][0]));
	if ($cu) foreach (k_tim($q, $K) as $x) $moc[] = trim(k_khong($x['x'][0][0]));
	foreach (['cau rong','cau song han','cau tran thi ly','cau tien son','cau thuan phuoc','cau nguyen van troi','cho han'] as $c) if (strpos($con, " $c ") !== false) $moc[] = $c;
	$so = preg_match('/ (?:doan|section) (?:thu |so )?([1-9]) /', $con, $m) ? (int) $m[1] : 0;
	$kiet = (bool) preg_match('/ (kiet|hem|ngo|vi tri|vt ?[2-5]|alley|lane|position) /', $con); $o = []; $tr = [];
	/* nhieu cau hoi hai duong: "A va B", "A voi B" */
	$chon = [$n[0]]; if (!$cu && count($n) > 1 && preg_match('/ (doan|tu|den|toi|from|to|gan|between) /', $con) !== 1) { $chon = array_slice($n, 0, 3); $moc = []; }
	foreach ($chon as $c) foreach ($c['x'] as $x) {
		if ($x[1] < 0) { $o[] = $en ? "**{$x[2]}**: I do not have this line of the appendix yet. Message Zalo 0904 567 009 and we will check the original page for you." : "**{$x[2]}**: dòng này mình chưa có bản gốc để đối chiếu nên chưa dám báo số. Bạn nhắn Zalo 0904 567 009, bên mình xem lại trang gốc rồi gửi bạn."; continue; }
		[$ten, $trang, $ph, $d] = $K['L'][$x[1]]; $tong = count($d); $tr[$trang] = 1;
		if ($tong > 1 && $moc) { $diem = array_map(function ($s) use ($moc) { $z = k_khong(k_thuong($s[0])); $p = 0; foreach ($moc as $v) if (strpos($z, " $v ") !== false) $p++; return $p; }, $d); $max = max($diem); if ($max > 0) $d = array_values(array_filter($d, fn($_, $i) => $diem[$i] === $max, ARRAY_FILTER_USE_BOTH)); }
		elseif ($so && $so <= $tong) $d = [$d[$so - 1]];
		$dau = "**" . ($en ? (preg_match('/^Đường /u', $ten) ? $ten : "$ten Street") : (preg_match('/^Đường /u', $ten) ? $ten : "Đường $ten")) . '**' . ($ph ? ($en ? ' (ward: ' : ' (phường ') . implode(', ', $ph) . ')' : '');
		$dong = []; foreach ($d as $s) {
			$doan = $s[0] === '' ? ($en ? 'Whole street' : 'Cả tuyến') : ($en ? ucfirst(str_replace([' đến ', 'Đoạn ', 'cuối đường', 'cầu '], [' to ', 'Section ', 'the end', 'bridge '], $s[0])) : mb_strtoupper(mb_substr($s[0], 0, 1)) . mb_substr($s[0], 1));
			$a = '- ' . $doan . ': **' . $S($s[1][0]) . '**';
			if ($kiet || count($d) <= 1) { $p = []; foreach (array_slice($s[1], 1) as $i => $g) if ($g !== '') $p[] = ($en ? 'position ' : 'vị trí ') . ($i + 2) . ': ' . $S($g); if ($p) $a .= ($en ? '. In the alleys, ' : '. Trong kiệt, ') . implode('; ', $p); elseif ($kiet) $a .= $en ? '. The appendix gives position 1 only' : '. Phụ lục chỉ ghi vị trí 1'; }
			$dong[] = $a;
		}
		$o[] = $dau . ($en ? ', 2027 K1 coefficient, street frontage:' : ', hệ số K1 năm 2027, nhà mặt tiền:') . "\n" . implode("\n", $dong);
	}
	$tr = array_keys($tr); sort($tr); $t = ($gan ? ($en ? "The closest name I found is this one:\n\n" : "Mình tìm thấy tên gần giống nhất là:\n\n") : '') . implode("\n\n", $o);
	if ($tr) $t .= "\n\n" . ($en ? 'Source: Decision 193/2026/QĐ-UBND, Appendix IIA, page ' . implode(', ', $tr) . ', in force from 01/01/2027. This is the coefficient the State applies to the land price table, not a selling price.' : 'Nguồn: Quyết định 193/2026/QĐ-UBND, Phụ lục IIA, trang ' . implode(', ', $tr) . ', áp dụng từ 01/01/2027. Đây là hệ số Nhà nước nhân với bảng giá đất, không phải giá mua bán.');
	if (preg_match('/ (bang gia dat|gia dat|land price) /', $b)) $t .= $en ? ' For the land price table itself, message Zalo 0904 567 009 and we will send the figure for your section.' : ' Còn mức trong bảng giá đất của đoạn này, bạn nhắn Zalo 0904 567 009, bên mình gửi đúng số.';
	return $t . ($tr ? ($en ? ' Would you like me to check another street?' : ' Bạn cần tra thêm đường nào nữa không?') : '');
}
