Xem hướng dẫn nâng cấp module lên 4.5.00 [tại đây](https://github.com/nukeviet/update/wiki/H%C6%B0%E1%BB%9Bng-d%E1%BA%ABn-n%C3%A2ng-c%E1%BA%A5p-module-t%E1%BB%AB-NukeViet-4.4.02-l%C3%AAn-NukeViet-4.5.00)

### Chỉnh sửa nếu form của bạn submit bằng ajax (bắt buộc)

Nếu form của bạn submit bằng ajax mà không phải thông qua cách thông thường ví dụ

```html
<form id="myform">
    ....
    <button type="submit">Submit</button>
</form>
<script>
$(document).ready(function() {
    $('#myform').on('submit', function(e) {
        e.preventDefault();
        $.post(....);
    });
});
</script>
```

Thì tìm tất cả các nút `type="submit"` nếu nó không có thuộc tính `name` cần bổ sung name vào. Ví dụ

```html
<button type="submit" name="btnsubmit">Submit</button>
```

Lưu ý thuộc tính name không được có giá trị bằng submit.     
Nếu bạn không thực hiện bước này form của bạn sẽ bị submit 2 lần.

### Chỉnh sửa để chức năng lọc mã html nguy hiểm hoạt động trước khi submit form

Lưu ý 2 vấn đề:
- `input[type=submit]` của các html-form không được có thuộc tính `[name=submit]`
- Trong html-form không được có Element có `[name=submit]`

Do đó bạn cần tìm và đổi tên các nút submit của form, và tìm các thẻ input của form nếu có `[name=submit]` cần đổi sang giá trị khác

> Lưu ý: Phần này không bắt buộc phải thực hiện
