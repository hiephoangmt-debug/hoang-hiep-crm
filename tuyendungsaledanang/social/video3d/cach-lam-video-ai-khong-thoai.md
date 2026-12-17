# Cách làm video hoạt hình AI kiểu "ếch và con trai" (nghiên cứu từ video mẫu)

## Video mẫu làm thế nào
1. **Tạo ảnh nhân vật bằng ChatGPT Image** (hoặc Gemini): mỗi nhân vật một tấm "character sheet", nền trắng, nhân vật đứng dang tay. Ếch có thêm bảng biểu cảm: cười, sợ, đau, môi sưng.
2. **Tạo ảnh bối cảnh** riêng (đầm lầy, ban ngày).
3. **Đưa các ảnh vào Topview, chọn mẫu Seedance 2.5**, gắn tên @Image1, @Image2, @Image3, rồi dán một câu lệnh dài viết theo kiểu **kịch bản phân cảnh**.
4. Ra một video 30 giây, 16:9, **không có thoại**. Chỉ có hành động, biểu cảm và tiếng động. Ai xem cũng hiểu, không cần biết tiếng.

## Vì sao video kiểu này hút người xem
- **Hài bằng hành động**: bị kẹp tay, nhảy loi choi, va cây, môi sưng. Xem không cần nghe.
- **"Đứng hình rồi mới đau"**: nhân vật khựng lại nửa giây rồi mới la. Đây là nhịp gây cười chính.
- **Chuỗi nhân quả**: con trai bay lên, rơi trúng đầu cò, cò rượt ếch.
- **Cái kết lật** ở cảnh cuối, có cận mặt biểu cảm phóng đại (môi sưng).

## Cấu trúc câu lệnh (chép khung này)
1. Câu mở: thể loại, độ dài, khung hình, dùng ảnh tham chiếu.
2. **CHARACTERS & CONTINUITY**: khớp nhân vật với ảnh, không hiện ảnh tham chiếu trong video. Đạo cụ nào xuất hiện hay biến mất ở cảnh nào thì ghi rõ. Biểu cảm đặc biệt chỉ dùng ở cảnh nào.
3. **SCENE**: bối cảnh, ánh sáng, vị trí đồ vật cố định.
4. **3 ACT, 10 SHOT**. Mỗi shot ghi:
   - thời gian (ví dụ 0.0–3.1 giây)
   - góc máy
   - hành động từng nhịp
   - mốc thời gian của cú bất ngờ ("At approximately 2.2 seconds, SNAP!")
   - phản ứng
   - dòng **SFX** (tiếng động)
5. Cấm rõ những gì AI hay làm sai, ví dụ: "Do not follow the clam with the camera", "No slow floating motion".

---

## Áp dụng cho kênh mình: "Gà Con và tờ hợp đồng bay" (30 giây, không thoại)

### Bước 1: ảnh nhân vật (dán vào ChatGPT hoặc Gemini, mỗi câu tạo 1 ảnh)
- **@Image1 Gà Con:** `Character sheet of a cute round yellow chick real-estate salesman, tiny white shirt, navy tie, orange name badge, Pixar-style 3D, soft fur detail. Front, side and back T-pose on pure white background, plus an expression row: proud smile, shocked frozen face, crying, sparkling star eyes. No text.`
- **@Image2 Cú sếp:** `Character sheet of a chubby brown owl manager with huge round navy glasses and an orange tie, sleepy smug expression, Pixar-style 3D. Front, side, back T-pose on pure white background, plus expressions: smug, dazed, thumbs up. No text.`
- **@Image3 Mèo khách:** `Character sheet of a fat lazy rich orange cat wearing a teal Hawaiian shirt, gold chain, sunglasses on forehead, Pixar-style 3D. Front, side, back T-pose on pure white background, plus expressions: bored, unimpressed sipping, satisfied smirk. No text.`
- **@Image4 bối cảnh:** `Bright modern model villa in Da Nang, open living room with a white sofa, glass coffee table, ceiling fan, large open glass door to a blue swimming pool and sea view, sunny daytime, Pixar-style 3D environment, no characters.`

### Bước 2: câu lệnh video (dán vào Seedance 2.5 / Veo cùng 4 ảnh trên)
```
Create a polished cinematic 3D animated comedy, exactly 30 seconds long, in 9:16, using the uploaded character sheets and villa background as strict visual references. No dialogue, no subtitles, no on-screen text.

CHARACTERS & CONTINUITY
Match all characters exactly to their reference images: the chick salesman @Image1, the owl manager @Image2, the rich cat customer @Image3. Never display reference sheets, T-poses or white studio backgrounds inside the video.
There is only ONE contract: a single white A4 sheet with a red signature line. The chick's shirt stays dry until SHOT 6, and is soaking wet from SHOT 7 onward. Use the sparkling star-eyes expression from @Image1 ONLY in SHOT 10.

SCENE
Use the villa @Image4 throughout, consistent sunny daylight. The sofa is screen-left, the open glass door and pool are screen-right, the ceiling fan is above the coffee table.

30-SECOND ACTION — THREE ACTS, TEN SHOTS

ACT I — THE CONTRACT
SHOT 1 | 0.0–3.0 sec
Medium two-shot: the cat lounges on the sofa, the chick proudly places the contract on the coffee table and offers a pen with both wings. The cat slowly lifts the pen.
SFX: soft room tone, paper rustle.

SHOT 2 | 3.0–5.5 sec
Close-up of the pen tip touching the paper. At approximately 4.2 seconds, the ceiling fan above suddenly switches on at full speed. The contract flips up and flies away. The chick freezes with its smile still on, eyes slowly widening. Hold the delayed realization.
SFX: fan click, loud whoosh, then brief silence.

SHOT 3 | 5.5–8.0 sec
Wide shot: the contract flutters toward the door. The chick leaps after it in slow-motion, wings stretched, and misses by one centimeter.
SFX: comedic stretched "woooah" whoosh, belly flop thud on the floor.

ACT II — THE CHASE
SHOT 4 | 8.0–11.0 sec
The owl manager walks in through the door holding a coffee. The flying contract slaps flat onto his glasses. He keeps walking blindly and bonks into the glass door frame. He freezes, sways, does not fall.
SFX: paper slap, hollow glass BONK, little tweeting birds.

SHOT 5 | 11.0–13.5 sec
The contract peels off the owl's face and drifts toward the pool. The chick sprints past the owl, legs spinning like a cartoon wheel.
SFX: fast pattering footsteps, wind.

SHOT 6 | 13.5–16.0 sec
Low side shot at the pool edge: the chick dives with full commitment, catches the contract mid-air with both wings, and splashes into the pool.
SFX: dramatic swell, huge splash.

SHOT 7 | 16.0–18.5 sec
Reverse shot: the cat on the sofa, unbothered, sunglasses down, sips a drink through a straw while watching.
SFX: long slow straw slurp.

ACT III — THE TWIST
SHOT 8 | 18.5–22.0 sec
The chick climbs out, soaking wet, holding the dripping contract; the ink has smeared into blue soup. Shoulders drop, eyes fill with tears.
SFX: dripping water, sad trombone "wah-wah-wah".

SHOT 9 | 22.0–26.0 sec
The cat stands up, walks over, takes the wet paper and signs it anyway with one confident stroke. Then pulls a second paper from his shirt pocket: a list with five names and phone numbers, and hands it to the chick.
SFX: pen squeak, paper flick.

SHOT 10 | 26.0–30.0 sec
Close-up of the chick: tears turn into sparkling star eyes from @Image1, it hugs the papers and jumps. In the background the dazed owl manager, coffee spilled on his tie, gives a slow thumbs up.
SFX: cash register ka-ching, celebratory pop, confetti.
```

### Bước 3: ghép lên kênh
- Ghép vào khung "Đi Làm Vui" giống tập 1: nền cam, video ở giữa, chữ dập ở các nhịp bất ngờ ("BAY RỒI!", "BONK!", "DÍNH CHƯA!?", "5 KHÁCH MỚI 😳").
- Màn kết: "Ở team mình, khách tin vì mình nhiệt tình. Ướt chút không sao 😌" kèm "Link ứng tuyển ở bio 👆".

### Chi phí
- Dùng Gemini Pro trên web (anh đang có): tạo ảnh và video Veo bằng tài khoản Gemini, không mất thêm tiền. Mỗi lần Veo ra 8 giây, nên chia 10 shot thành 4 đoạn: shot 1–3, 4–5, 6–8, 9–10. Gửi kèm ảnh nhân vật ở mỗi đoạn để giữ đúng hình.
- Dùng Topview hoặc Seedance 2.5 thì ra một lần đủ 30 giây, nhưng phải trả phí theo gói của họ.
