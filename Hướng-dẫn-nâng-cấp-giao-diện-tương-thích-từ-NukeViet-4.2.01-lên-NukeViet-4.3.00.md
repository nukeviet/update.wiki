# Cập nhật các block giao diện có cấu hình block

Lúc trước khi xuất ra HTML, phần cấu hình block thường viết dạng

```html
<tr>
    <td>Phần tiêu đề</td>
    <td>Phần input</td>
</tr>
...
```

Cần sửa lại thành:

```html
<div class="form-group">
    <label class="control-label col-sm-6">Phần tiêu đề:</label>
    <div class="col-sm-18">Phần input</div>
</div>
...
```

# Sửa giao diện module users

themes\default\modules\users\login_form.tpl

Sửa

```html
<a href="#" onclick="modalShowByObj('#guestReg_{BLOCKID}')">{GLANG.register}</a>
```

Thành

```html
<a href="#" onclick="modalShowByObj('#guestReg_{BLOCKID}', 'recaptchareset')">{GLANG.register}</a>
```

themes\default\js\users.js

Sửa 

```html
$(a).css("z-index", "1000").datepicker('show');
```

Thành

```html
$(a).css("z-index", "9998").datepicker('show');
```
