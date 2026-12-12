# Skill: Báo cáo SEO

## Khi dùng
Lập báo cáo SEO định kỳ (tuần/tháng) hoặc audit kỹ thuật một lần.

## Nguồn dữ liệu
- Google Search Console: lượt nhấp, hiển thị, CTR, vị trí trung bình; trang/từ khóa; lỗi lập chỉ mục.
- Google Analytics 4: phiên tự nhiên (Organic Search), chuyển đổi.
- PageSpeed Insights / Lighthouse: Core Web Vitals (LCP, INP, CLS).
- Danh sách từ khóa theo dõi trong `seo/tu-khoa/`.
- Truy cập các công cụ cần tài khoản → dùng dữ liệu chủ dự án xuất ra; **không** lưu mật khẩu/token vào repo.

## Các bước
1. Xác định kỳ báo cáo và kỳ so sánh (kỳ trước, cùng kỳ năm trước).
2. Thu thập số liệu; lưu bản xuất thô (CSV) vào `seo/du-lieu/<YYYY-MM>/` nếu không chứa dữ liệu cá nhân.
3. Tính thay đổi (%), chỉ ra top tăng/giảm theo trang và theo từ khóa.
4. Audit kỹ thuật nhanh: trang lỗi 4xx/5xx, trang không được lập chỉ mục, sitemap, robots.txt, canonical, trùng title/meta, Core Web Vitals.
5. Rút ra **nguyên nhân có bằng chứng** (không suy đoán không căn cứ) và đề xuất việc cụ thể, có người phụ trách.
6. Đề xuất việc mới → ghi vào `progress/<vai>.md` mục "Cần vai khác" để `claude-1` đưa vào `PLAN.md`.

## Mẫu báo cáo
```markdown
# Báo cáo SEO — <kỳ>

## Tóm tắt (3–5 dòng)
## Chỉ số chính
| Chỉ số | Kỳ này | Kỳ trước | Thay đổi |
|---|---|---|---|
| Lượt nhấp | | | |
| Hiển thị | | | |
| CTR | | | |
| Vị trí TB | | | |
| Phiên tự nhiên | | | |
## Từ khóa: tăng / giảm nổi bật
## Trang: tăng / giảm nổi bật
## Vấn đề kỹ thuật
## Đề xuất (việc · ưu tiên · vai)
## Nguồn số liệu và ngày lấy
```

## Kiểm tra trước khi xong
- [ ] Số liệu có nguồn và ngày lấy.
- [ ] Không chứa dữ liệu cá nhân, mật khẩu, token.
- [ ] Mỗi đề xuất có ưu tiên và vai phụ trách.

## Đầu ra
- `seo/bao-cao/<YYYY-MM>.md` (định kỳ) hoặc `seo/bao-cao/audit-<YYYY-MM-DD>.md`.
