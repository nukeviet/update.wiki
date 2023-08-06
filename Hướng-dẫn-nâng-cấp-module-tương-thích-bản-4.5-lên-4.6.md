# Hướng dẫn nâng cấp module tương thích bản 4.5 lên 4.6

> Xin vui lòng đọc tài liệu này từ dưới lên trên

### Kiểm tra tpl các nút submit

- Các input`[type=submit]` có `[name=submit]` được coi là lỗi JS khiến submit() không được thực thi.
- Nếu gặp trường hợp có `[name=submit]` cần thay bằng `[name=fsubmit]` (sửa trong các file TPL và PHP)

Bạn có thể tìm các file có `name=submit` bằng [tool này](https://github.com/nukeviet/nukeviet-tools/tree/master/nukeviet4.6-tools#findnamesubmitphp)
