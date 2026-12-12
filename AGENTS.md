# AGENTS.md — Quy tắc làm việc cho các tác tử

Dự án có tối đa 6 vai. Mỗi phiên làm việc chỉ đóng **một** vai.

## Các vai và phạm vi được sửa

| Vai | Nhiệm vụ | Được sửa |
|---|---|---|
| `claude-1` | Quản lý: lập kế hoạch, giao việc, gộp nhánh | `PLAN.md`, `AGENTS.md`, `CLAUDE.md`, `.gitignore`, `progress/claude-1.md`; **duy nhất** được gộp (merge) vào `main` |
| `claude-2` | Review mã và tài liệu của các vai khác | `progress/claude-2.md` (ghi nhận xét tại đây hoặc trong bình luận PR) |
| `gpt-1` | Viết mã **phần A** (xem phân vùng trong `PLAN.md`) | Thư mục phần A, `progress/gpt-1.md` |
| `gpt-2` | Viết mã **phần B** (xem phân vùng trong `PLAN.md`) | Thư mục phần B, `progress/gpt-2.md` |
| `gemini-1` | Kiểm thử | `tests/`, `progress/gemini-1.md` |
| `gemini-2` | Tài liệu | `docs/`, `progress/gemini-2.md` |

- Chỉ sửa trong phạm vi của vai mình. Cần thay đổi ở phần khác → ghi yêu cầu vào `progress/<vai>.md` (mục "Cần vai khác") để `claude-1` điều phối.
- Không vai nào ngoài `claude-1` được sửa `PLAN.md` hay gộp vào `main`.
- Nội dung (`content/`) và SEO (`seo/`) do vai được giao trong bảng việc của `PLAN.md` sửa. Chỉ `claude-1` sửa `skills/`.

## Skills — đọc trước khi làm

**Việc nào có skill thì phải đọc hết file skill đó trước khi bắt đầu**, và làm theo các bước, mục "Kiểm tra trước khi xong" của skill. Skill mâu thuẫn với file này → theo `AGENTS.md` và báo `claude-1`.

| Loại việc | Skill |
|---|---|
| Viết/sửa bài viết, trang danh mục, sản phẩm, landing page | `skills/viet-bai-seo.md` |
| Tạo, chỉnh, nén, đặt tên ảnh | `skills/tao-anh.md` |
| Viết mã theme/plugin WordPress | `skills/code-wp.md` |
| Báo cáo SEO định kỳ, audit | `skills/bao-cao-seo.md` |

Danh sách đầy đủ: `skills/README.md`.

## Thư mục

| Thư mục | Nội dung |
|---|---|
| `skills/` | Quy trình chuẩn cho từng loại việc |
| `content/` | Nội dung website (bài viết, danh mục, sản phẩm, landing, ảnh) |
| `seo/` | Từ khóa, số liệu, báo cáo SEO |
| `docs/` | Tài liệu cài đặt, hook A↔B, vận hành |
| `progress/` | Tiến độ từng vai |

## Nhánh

- Mỗi vai làm trên nhánh riêng, đặt tên `<vai>/<việc>` (ví dụ `gpt-1/trang-chu`, `gemini-1/test-form`).
- **Ngoại lệ**: khi công cụ/môi trường phiên tự đặt tên nhánh (ví dụ `claude/<tên-ngẫu-nhiên>` của Claude Code) và không cho đổi, được dùng nhánh đó thay cho `<vai>/<việc>`. Khi đó bắt buộc:
  - Mọi commit vẫn có tiền tố vai, ví dụ `[gpt-1] …`.
  - Tiêu đề PR ghi vai và số việc, ví dụ `[gpt-1] Khung theme (việc #2)`; mô tả PR ghi tên nhánh thực tế.
  - Ghi tên nhánh thực tế vào `progress/<vai>.md` để `claude-1` cập nhật cột "Nhánh" trong `PLAN.md`.
  - Mỗi nhánh chỉ chứa việc của **một** vai.
- Không commit trực tiếp lên `main`. Không force-push nhánh của vai khác.
- Khi xong việc: đánh dấu trong `progress/<vai>.md` và bảng việc sẽ được `claude-1` cập nhật sau khi `claude-2` review.

## Quy trình mỗi phiên

1. **Bắt đầu phiên**: đọc `PLAN.md` và `progress/<vai>.md` của mình; `git pull` nhánh của mình (và cập nhật từ `main` nếu cần).
2. Chọn việc được giao cho vai mình trong bảng việc của `PLAN.md`.
   Nếu loại việc có skill (xem mục "Skills") → đọc file skill trước khi làm.
3. **Sau mỗi bước nhỏ**:
   1. Cập nhật `progress/<vai>.md` (đã làm gì, tiếp theo là gì, vướng mắc).
   2. `git commit` với thông điệp rõ ràng, có tiền tố vai, ví dụ `[gpt-1] Thêm header trang chủ`.
   3. `git push` lên nhánh của mình.
4. **Kết thúc phiên**: đảm bảo progress đã phản ánh đúng trạng thái để phiên sau tiếp tục được.

## Bảo mật

- **Không bao giờ** đưa mật khẩu, khóa API, token, thông tin đăng nhập cơ sở dữ liệu lên git.
- Lưu bí mật trong `.env` (đã nằm trong `.gitignore`); chỉ commit file mẫu như `.env.example` với giá trị giả.
- Không commit `wp-config.php`, bản dump `*.sql`, `node_modules/`.
- Lỡ commit bí mật → báo ngay cho `claude-1` trong progress và coi khóa đó là đã lộ (phải thay khóa mới).
