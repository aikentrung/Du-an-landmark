# Skill: Tạo và xử lý ảnh

## Khi dùng
Tạo ảnh minh họa, ảnh đại diện bài viết, banner, ảnh sản phẩm; hoặc chỉnh/nén ảnh có sẵn để đưa lên website.

## Bản quyền (bắt buộc)
- Chỉ dùng: ảnh tự chụp/tự tạo, ảnh do chủ dự án cung cấp, ảnh từ nhà sản xuất **được phép dùng**, hoặc kho ảnh miễn phí có giấy phép rõ ràng.
- Ghi nguồn và giấy phép mỗi ảnh vào `content/anh/nguon-anh.md`.
- Ảnh tạo bằng AI: không mô phỏng logo, nhãn hiệu, người thật; không làm giả ảnh sản phẩm thật hay chứng nhận.

## Thông số
| Loại | Kích thước (px) | Tỉ lệ |
|---|---|---|
| Ảnh đại diện bài viết / OG | 1200 × 630 | 1.91:1 |
| Banner trang chủ | 1920 × 800 | 12:5 |
| Ảnh sản phẩm | 1000 × 1000 | 1:1, nền trắng |
| Ảnh trong bài | rộng 800–1200 | tự do |

- Định dạng: **WebP** (chất lượng 75–85); giữ JPG/PNG gốc ngoài git nếu nặng.
- Dung lượng: ≤ 150 KB (ảnh trong bài), ≤ 300 KB (banner).

## Các bước
1. Xác định mục đích, vị trí hiển thị và kích thước theo bảng trên.
2. Tạo hoặc lấy ảnh nguồn; kiểm tra bản quyền.
3. Cắt đúng tỉ lệ, chỉnh sáng/màu nếu cần; xóa metadata EXIF vị trí.
4. Nén và chuyển WebP, ví dụ: `cwebp -q 80 in.jpg -o out.webp` hoặc `magick in.jpg -resize 1200x -quality 80 out.webp`.
5. Đặt tên: không dấu, chữ thường, gạch ngang, mô tả nội dung: `cap-dien-cadivi-cvv-3x4.webp` (không dùng `IMG_1234.webp`).
6. Viết alt text: mô tả đúng nội dung ảnh, ≤ 125 ký tự, chứa từ khóa chỉ khi tự nhiên.

## Kiểm tra trước khi xong
- [ ] Đúng kích thước, đúng dung lượng.
- [ ] Tên file và alt đạt chuẩn.
- [ ] Nguồn/giấy phép đã ghi.

## Đầu ra
- Ảnh tại `content/anh/<thu-muc-theo-bai-hoac-danh-muc>/`.
- Dòng ghi nguồn trong `content/anh/nguon-anh.md`: `tên file | nguồn | giấy phép | ngày`.
