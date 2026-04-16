> Chúng tôi cung cấp một công cụ tự động làm các thao tác trong tài liệu này tại đây https://github.com/vinades/updatetheme

Hướng dẫn này bạn có thể làm hoặc không, chúng tập trung vào các cải tiến liên quan nút mạng xã hội và 

### Sửa các nút chia sẻ mạng xã hội

#### Cập nhật css của giao diện

Mở `themes/ten-theme/css/style.css` tìm

```css
.socialList li a .fa {
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
}
```

Thêm xuống bên dưới

```css
/* Social share */
.social-share-container {
    display: flex;
    align-items: center;
}

.social-share-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}

.social-share-buttons button {
    display: flex;
    align-items: center;
    gap: 4px;
    padding: 5px 10px;
    color: #fff;
    border: none;
    border-radius: 9999px;
    cursor: pointer;
    line-height: 1;
    font-size: 12px;
}

.social-share-buttons button.social-share-facebook {
    background-color: #1877F2;
}

.social-share-buttons button.social-share-twitter {
    background-color: #1DA1F2;
}

.social-share-label {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-right: 10px;
}
```

Nếu bạn không tìm thấy đoạn nào giống `.socialList` thì cứ thêm vào cuối file.

#### Cập nhật module news

Nếu giao diện của bạn có `themes/ten-theme/modules/news/detail.tpl` thì mở lên tìm

```html
<div class="news_column panel panel-default">
    <div class="panel-body" style="margin-bottom:0">
        <div style="display:flex;align-items:flex-start;">
            <!-- BEGIN: facebook --><div class="margin-right"><div class="fb-like" style="float:left!important;margin-right:0!important" data-href="{DETAIL.link}" data-layout="button_count" data-action="like" data-show-faces="false" data-share="true"></div></div><!-- END: facebook -->
            <!-- BEGIN: twitter --><div class="margin-right"><a href="http://twitter.com/share" class="twitter-share-button">Tweet</a></div><!-- END: twitter -->
            <!-- BEGIN: zalo --><div><div class="zalo-share-button" data-href="" data-oaid="{ZALO_OAID}" data-layout="1" data-color="blue" data-customize=false></div></div><!-- END: zalo -->
        </div>
     </div>
</div>
```

Thay thành

```html
<div class="news_column panel panel-default panel-body">
    <div class="social-share-container">
        <div class="social-share-label"><i class="fa fa-share-alt" aria-hidden="true"></i> {LANG_GLOBAL.share}:</div>
        <div class="social-share-buttons">
            <!-- BEGIN: facebook --><button type="button" class="social-share-facebook" data-toggle="nv-social-share" data-platform="facebook" data-url="{DETAIL.link}" data-title="{DETAIL.title}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg> Facebook</button><!-- END: facebook -->
            <!-- BEGIN: twitter --><button type="button" class="social-share-twitter" data-toggle="nv-social-share" data-platform="twitter" data-url="{DETAIL.link}" data-title="{DETAIL.title}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg> Tweet</button><!-- END: twitter -->
        </div>
    </div>
</div>
```

#### Cập nhật module page

Nếu giao diện của bạn có `themes/ten-theme/modules/page/main.tpl` thì mở lên tìm

```html
        <div class="margin-bottom">
            <div style="display:flex;align-items:flex-start;">
                <!-- BEGIN: facebook --><div class="margin-right"><div class="fb-like" style="float:left!important;margin-right:0!important" data-href="{CONTENT.link}" data-layout="button_count" data-action="like" data-show-faces="false" data-share="true"></div></div><!-- END: facebook -->
                <!-- BEGIN: twitter --><div class="margin-right"><a href="http://twitter.com/share" class="twitter-share-button">Tweet</a></div><!-- END: twitter -->
                <!-- BEGIN: zalo --><div><div class="zalo-share-button" data-href="" data-oaid="{ZALO_OAID}" data-layout="1" data-color="blue" data-customize=false></div></div><!-- END: zalo -->
            </div>
        </div>
```

Thay thành

```html
        <div class="margin-bottom-lg">
            <div class="social-share-container">
                <div class="social-share-label"><i class="fa fa-share-alt" aria-hidden="true"></i> {GLANG.share}:</div>
                <div class="social-share-buttons">
                    <!-- BEGIN: facebook --><button type="button" class="social-share-facebook" data-toggle="nv-social-share" data-platform="facebook" data-url="{CONTENT.link}" data-title="{CONTENT.title}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg> Facebook</button><!-- END: facebook -->
                    <!-- BEGIN: twitter --><button type="button" class="social-share-twitter" data-toggle="nv-social-share" data-platform="twitter" data-url="{CONTENT.link}" data-title="{CONTENT.title}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg> Tweet</button><!-- END: twitter -->
                </div>
            </div>
        </div>
```

#### Các module bên ngoài

Đối với các module bên ngoài hoặc module tùy chỉnh có sử dụng các nút chia sẻ mạng xã hội, hãy áp dụng nguyên tắc chung sau:

**1. Tìm và thay thế cấu trúc HTML cũ:**

Tìm đoạn code có cấu trúc tương tự:

```html
<div style="display:flex;align-items:flex-start;">
    <!-- BEGIN: facebook --><div class="margin-right"><div class="fb-like" data-href="..." data-layout="button_count" data-action="like" data-show-faces="false" data-share="true"></div></div><!-- END: facebook -->
    <!-- BEGIN: twitter --><div class="margin-right"><a href="http://twitter.com/share" class="twitter-share-button">Tweet</a></div><!-- END: twitter -->
    <!-- BEGIN: zalo --><div><div class="zalo-share-button" data-href="..." data-oaid="..." data-layout="1" data-color="blue" data-customize=false></div></div><!-- END: zalo -->
</div>
```

**2. Thay thế bằng cấu trúc mới:**

```html
<div class="social-share-container">
    <div class="social-share-label"><i class="fa fa-share-alt" aria-hidden="true"></i> {LANG_GLOBAL.share}:</div>
    <div class="social-share-buttons">
        <!-- BEGIN: facebook --><button type="button" class="social-share-facebook" data-toggle="nv-social-share" data-platform="facebook" data-url="{URL_VARIABLE}" data-title="{TITLE_VARIABLE}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg> Facebook</button><!-- END: facebook -->
        <!-- BEGIN: twitter --><button type="button" class="social-share-twitter" data-toggle="nv-social-share" data-platform="twitter" data-url="{URL_VARIABLE}" data-title="{TITLE_VARIABLE}"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path></svg> Tweet</button><!-- END: twitter -->
    </div>
</div>
```

**3. Nguyên tắc thay thế biến:**

- `{URL_VARIABLE}`: Thay thế bằng biến chứa URL của module (ví dụ: `{DETAIL.link}`, `{CONTENT.link}`, `{DATA.link}`)
- `{TITLE_VARIABLE}`: Thay thế bằng biến chứa tiêu đề (ví dụ: `{DETAIL.title}`, `{CONTENT.title}`, `{DATA.title}`)
- `{LANG_GLOBAL.share}`: Sử dụng `{GLANG.share}` nếu module sử dụng global language hoặc biến ngôn ngữ tương ứng

**4. Các thuộc tính `data-` quan trọng:**

- `data-toggle="nv-social-share"`: Bắt buộc để kích hoạt chức năng chia sẻ
- `data-platform="facebook|twitter"`: Xác định nền tảng chia sẻ
- `data-url`: URL được chia sẻ
- `data-title`: Tiêu đề được chia sẻ

**5. CSS classes cần sử dụng:**

- Container: `social-share-container`
- Label: `social-share-label`
- Button wrapper: `social-share-buttons`
- Button Facebook: `social-share-facebook`
- Button Twitter: `social-share-twitter`

**6. Lưu ý về template:**

- Giữ nguyên các comment `<!-- BEGIN: facebook -->` và `<!-- END: facebook -->` để hệ thống kiểm soát hiển thị
- Đảm bảo các biến template tương ứng với cấu trúc dữ liệu của module
- Kiểm tra file `.tpl` trong thư mục `themes/ten-theme/modules/ten-module/`

### Sửa lỗi xung đột với Ckeditor 4 cũ

Mở `themes/ten-theme/css/style.css` tìm:

```css
figure:not(.table):not(.media):not(.nv-media) {
```

Bên trong đoạn đó sửa `margin` giá trị left right thành `auto`. Ví dụ sửa:

```css
figure:not(.table):not(.media):not(.nv-media) {
    position: relative;
    margin: 5px 0 10px 0;
    text-align: center;
}
```

Thành

```css
figure:not(.table):not(.media):not(.nv-media) {
    position: relative;
    margin: 5px auto 10px auto;
    text-align: center;
}
```

Tìm:

```css
.image-style-block-align-right {
    margin-right: 0;
    margin-left: auto;
}

.image-style-block-align-left {
    margin-left: 0;
    margin-right: auto;
}
```

Sửa thành:

```css
.image-style-block-align-right {
    margin-right: 0 !important;
    margin-left: auto !important;
}

.image-style-block-align-left {
    margin-left: 0 !important;
    margin-right: auto !important;
}
```

