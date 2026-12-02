# Giáo án ôn tập kiểm tra online

Tài liệu hướng dẫn từng bước cho buổi kiểm tra online (22 trang A4, có ảnh chụp màn hình, sơ đồ mũi tên, code và câu hỏi – đáp).

- `giao-an-kiem-tra-online.pdf` — bản in (A4, in trắng đen được, không cần bìa kiếng).
- `giao-an-kiem-tra-online.html` — nguồn để sửa. Ảnh lấy trực tiếp từ `screenshots/01..18`.

## Sửa và xuất lại PDF

Sửa nội dung trong file `.html`, rồi chạy (cần Chrome/Chromium):

```bash
chromium --headless --no-pdf-header-footer --virtual-time-budget=15000 \
  --print-to-pdf=docs/giao-an/giao-an-kiem-tra-online.pdf \
  "file://$(pwd)/docs/giao-an/giao-an-kiem-tra-online.html"
```

Trên máy này dùng Chromium đi kèm Playwright:

```bash
~/.cache/ms-playwright/chromium-1255/chrome-linux64/chrome \
  --headless --no-sandbox --no-pdf-header-footer --virtual-time-budget=15000 \
  --print-to-pdf=docs/giao-an/giao-an-kiem-tra-online.pdf \
  "file://$(pwd)/docs/giao-an/giao-an-kiem-tra-online.html"
```

## Lưu ý khi sửa

- Mỗi trang là một `<section class="page">` (ngăn cách bằng `page-break-after`). Một trang in được tối đa ~1035px chiều cao ở khổ A4; thêm quá sẽ bị đẩy sang trang mới.
- Ảnh chụp cả trang (01, 02, 03, 09) dùng class `shot-tall` để cắt phần trên cho vừa khổ giấy.
- Nếu thêm/bớt trang, nhớ cập nhật lại **Mục lục ở trang 2** và phần "Tài liệu này gồm N trang" ở bìa.
