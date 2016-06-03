Bài viết này hướng dẫn các bước thực hiện để nâng cấp giao diện từ bản 4.0.23 lên 4.0.29.
> Chú ý: Bài viết chỉ hướng dẫn nâng cấp phần lõi giao diện và các module mặc định của hệ thống, nếu giao diện có các module cài từ bên ngoài thì tùy vào module đó mà sẽ cần phải thực hiện thêm.

# Phần 1: Các thay đổi đáng chú ý của giao diện mặc định
Giao diện mặc định là cơ sở để xây dựng các giao diện khác do đó cần chú ý một số thay đổi bên dưới để có thể tùy chỉnh các giao diện riêng hợp lý nhất.

## Thay đổi tên gọi các layout
Việc thay đổi tên gọi các layout không ảnh hưởng tới các giao diện khác tuy nhiên mục đích là để tránh việc nhầm lẫn trong khi sử dụng. Cụ thể các layout giao diện mặc định, cột body được thay thành cột main

```
layout.left-body-right.tpl => layout.left-main-right.tpl
layout.left-body.tpl => layout.left-main.tpl
layout.left-right-body.tpl => layout.left-right-main.tpl
layout.body-left-right.tpl => layout.main-left-right.tpl
layout.body-right.tpl => layout.main-right.tpl
layout.body.tpl => layout.main.tpl
```

## Đưa các thư viện hay dùng vào assets
Các thư viện sau được loại khỏi giao diện và đưa vào thư mục assets của site

```
font-awesome
```

## Xóa bỏ giao diện của hệ thống
Các phần sau đã được đưa cho hệ thống quản lý (1 file tpl sử dụng cho tất cả các giao diện)

```
system/flood_blocker.tpl
system/dump.tpl
layout/rss.tpl
```

## Cập nhật giao diện các module
- users
- news
- contact
- menu
- comments
- banners

# Phần 2: Hướng dẫn nâng cấp giao diện

