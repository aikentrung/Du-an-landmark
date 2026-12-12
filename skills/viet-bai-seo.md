# Skill: Viết bài SEO

## Khi dùng
Viết mới hoặc cập nhật bài blog, trang danh mục, trang sản phẩm, landing page cần lên top tìm kiếm.

## Đầu vào cần có
- Từ khóa chính (1) và từ khóa phụ (3–8) — lấy từ `seo/tu-khoa/` hoặc yêu cầu trong `PLAN.md`.
- Ý định tìm kiếm: thông tin / so sánh / mua hàng / địa phương.
- URL đích (slug) và trang liên quan để liên kết nội bộ.
- Nếu thiếu → ghi vào "Vướng mắc" trong `progress/<vai>.md`, không tự đoán từ khóa.

## Các bước
1. **Nghiên cứu**: xem 5–10 kết quả top Google cho từ khóa chính; ghi dàn ý chung, câu hỏi người dùng hay hỏi, khoảng độ dài.
2. **Dàn ý**: H1 duy nhất chứa từ khóa chính; H2/H3 bao các ý định phụ; thêm mục FAQ nếu phù hợp.
3. **Viết**:
   - Tiếng Việt có dấu, câu ngắn, đoạn ≤ 4 câu, xưng hô nhất quán.
   - Từ khóa chính trong 100 chữ đầu, ít nhất 1 H2, và tự nhiên trong bài (không nhồi nhét).
   - Số liệu, giá, thông số kỹ thuật phải có nguồn; ghi nguồn cuối bài hoặc trong ghi chú.
   - Không sao chép nội dung đối thủ; không bịa đánh giá, chứng nhận, số liệu.
4. **Metadata**:
   - Title ≤ 60 ký tự, có từ khóa chính, đặt gần đầu.
   - Meta description 140–160 ký tự, có lời kêu gọi hành động.
   - Slug ngắn, không dấu, gạch ngang: `cap-dien-cadivi-3x2-5`.
5. **Liên kết**: 3–5 liên kết nội bộ (anchor mô tả, không dùng "xem tại đây"); liên kết ngoài chỉ tới nguồn uy tín.
6. **Ảnh**: theo `skills/tao-anh.md` (alt text có ngữ cảnh, tên file không dấu).
7. **Schema**: Article/BlogPosting cho bài viết; Product cho sản phẩm; FAQPage nếu có FAQ thật trên trang.

## Kiểm tra trước khi xong
- [ ] Một H1, thứ bậc heading không nhảy cóc.
- [ ] Title, meta description, slug đúng giới hạn.
- [ ] Không lỗi chính tả; số liệu có nguồn.
- [ ] Liên kết nội bộ hoạt động.
- [ ] Ảnh có alt, đã nén.

## Đầu ra
- File Markdown tại `content/<loai>/<slug>.md` (loai: `bai-viet`, `danh-muc`, `san-pham`, `landing`), mở đầu bằng front matter:

```yaml
---
title: "…"
meta_description: "…"
slug: "…"
tu_khoa_chinh: "…"
tu_khoa_phu: ["…", "…"]
trang_thai: nhap   # nhap | cho-review | da-dang
nguoi_viet: <vai>
cap_nhat: YYYY-MM-DD
---
```
- Cập nhật `progress/<vai>.md` và commit `[<vai>] Bài: <slug>`.
