Tài liệu này giúp bạn nâng cấp giao diện của mình từ NukeViet 4.4.00 lên các phiên bản cao hơn trong cùng dòng 4.4

Hướng dẫn: Bạn đọc và làm từ trên xuống dưới theo thứ tự tăng dần của phiên bản. Cập nhật này là không bắt buộc bạn có thể làm hoặc không. Nếu làm bạn giao diện của bạn sẽ sử dụng được các tính năng mới, nếu không làm các tính năng mới sẽ không có nhưng không lỗi gì.

## Từ 4.4.00 lên 4.4.02

Không cần làm gì

## Từ 4.4.02 lên 4.4.04

[Hướng dẫn nâng cấp giao diện tương thích từ NukeViet 4.4.00 lên NukeViet 4.4.04](https://github.com/nukeviet/update/wiki/H%C6%B0%E1%BB%9Bng-d%E1%BA%ABn-n%C3%A2ng-c%E1%BA%A5p-giao-di%E1%BB%87n-t%C6%B0%C6%A1ng-th%C3%ADch-t%E1%BB%AB-NukeViet-4.4.00-l%C3%AAn-NukeViet-4.4.04)

## Từ 4.4.04 lên 4.4.05

Không cần làm gì

## Từ 4.4.05 lên 4.4.06

[Hướng dẫn nâng cấp giao diện tương thích từ NukeViet 4.4.05 lên NukeViet 4.4.06](https://github.com/nukeviet/update/wiki/H%C6%B0%E1%BB%9Bng-d%E1%BA%ABn-n%C3%A2ng-c%E1%BA%A5p-giao-di%E1%BB%87n-t%C6%B0%C6%A1ng-th%C3%ADch-t%E1%BB%AB-NukeViet-4.4.05-l%C3%AAn-NukeViet-4.4.06)

## Từ 4.4.06 lên 4.4.07

Không cần làm gì

## Từ 4.4.07 lên 4.4.08

Mở themes/theme-cua-ban/css/style.css tìm
```css
.fix-box {
    position: inherit !important;
    margin-left: 0 !important;
}
```

Thêm xuống dưới:
```css
.nv-docviewer {
    margin-bottom: 8px;
}
```
