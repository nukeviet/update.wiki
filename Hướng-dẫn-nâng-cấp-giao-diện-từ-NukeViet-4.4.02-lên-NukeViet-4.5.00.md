Ghi chú: Hướng dẫn này được viết cho bạn sửa giao diện mặc định của NukeViet. Các giao diện các bạn tự xây dựng cần dựa vào đây để chỉnh sửa cho phù hợp.

# 1. themes/ten-theme/js/main.js
Thêm lên trên cùng:
```js
var gEInterval,
    siteMenu = $("#menu-site-default");
```
- Sửa lại function checkAll, checkWidthMenu, openID_load, openID_result, tipShow, ftipShow, change_captcha, modalShow, loginForm
- Thêm functions: cookie_notice_hide, isRecaptchaCheck, reCaptcha2Recreate, reCaptcha2OnLoad, reCaptcha2Callback, reCaptcha2ApiLoad, reCaptcha3OnLoad, reCaptcha3ApiLoad
- Xóa functions: reCaptchaLoadCallback, reCaptchaResCallback, add_hint
- Thay đổi nội dung $(document).ready(function() {...})
- Thay đổi nội dung $(window).on('load', function() {...})

Xem tại đây:
https://github.com/nukeviet/nukeviet/blob/nukeviet4.5/themes/default/js/main.js

# 2. themes/ten-theme/theme.php
Thêm ngay trên cùng:
```php
$theme_config = [
    'pagination' => [
        // Nếu dùng bootstrap 3: 'pagination'
        // Nếu dùng bootstrap 4/5: 'pagination justify-content-center'
        'ul_class' => 'pagination',
        // Nếu dùng bootstrap 3: '',
        // Nếu dùng bootstrap 4/5: 'page-item'
        'li_class' => '',
        // Nếu dùng bootstrap 3: '',
        // Nếu dùng bootstrap 4/5: 'page-link'
        'a_class' => ''
    ]
];

```
tìm đến function nv_mailHTML, tìm đến:
```php
global $global_config, $lang_global;
```
Thêm xuống dưới:
```php
$title = nv_autoLinkDisable($title);
```

tìm đến function nv_mailHTML, tìm đến:
```php
    $xtpl->parse('main');
    return $xtpl->text('main');
}
```
Thêm lên trên:
```php
    if (!empty($global_config['phonenumber'])) {
        $xtpl->parse('main.phonenumber');
    }
```

Tìm đến:
```php
    $xtpl->parse('main');
    $sitecontent = $xtpl->text('main');
```
Thêm lên trên:
```php
    if (defined('SSO_REGISTER_DOMAIN')) {
        $xtpl->assign('SSO_REGISTER_ORIGIN', SSO_REGISTER_DOMAIN);
        $xtpl->parse('main.crossdomain_listener');
    }

    if ($global_config['cookie_notice_popup'] and !isset($_COOKIE[$global_config['cookie_prefix'] . '_cn'])) {
        $xtpl->assign('COOKIE_NOTICE', sprintf($lang_global['cookie_notice'], NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=siteterms&amp;' . NV_OP_VARIABLE . '=privacy' . $global_config['rewrite_exturl']));
        $xtpl->parse('main.cookie_notice');
    }
```

# 3. themes/ten-theme/layout/footer_only.tpl
Tìm đến:
```html
<!-- BEGIN: lt_ie9 --><p class="chromeframe">{LANG.chromeframe}</p><!-- END: lt_ie9 -->
```
Thêm xuống dưới:
```html
<!-- BEGIN: cookie_notice --><div class="cookie-notice"><div><button onclick="cookie_notice_hide();">&times;</button>{COOKIE_NOTICE}</div></div><!-- END: cookie_notice -->
```

Tìm đến:
```html
<script src="{NV_BASE_SITEURL}themes/{TEMPLATE}/js/bootstrap.min.js"></script>
```
Thêm lên trên:
```html
        <!-- BEGIN: crossdomain_listener -->
        <script type="text/javascript">
        function nvgSSOReciver(event) {
            if (event.origin !== '{SSO_REGISTER_ORIGIN}') {
                return false;
            }
            if (
                event.data !== null && typeof event.data == 'object' && event.data.code == 'oauthback' &&
                typeof event.data.redirect != 'undefined' && typeof event.data.status != 'undefined' && typeof event.data.mess != 'undefined'
            ) {
                $('#openidResult').data('redirect', event.data.redirect);
                $('#openidResult').data('result', event.data.status);
                $('#openidResult').html(event.data.mess + (event.data.status == 'success' ? ' <span class="load-bar"></span>' : ''));
                $('#openidResult').addClass('nv-info ' + event.data.status);
                $('#openidBt').trigger('click');
            }
        }
        window.addEventListener('message', nvgSSOReciver, false);
        </script>
        <!-- END: crossdomain_listener -->
```

# 4. themes/ten-theme/css/style.css
TÌm đến:
```css
@font-face {
    font-family:'NukeVietIcons';
    src:url('../../default/fonts/NukeVietIcons.eot?avyewf');
    src:url('../../default/fonts/NukeVietIcons.eot?#iefixavyewf') format('embedded-opentype'),url('../../default/fonts/NukeVietIcons.ttf?avyewf') format('truetype'),url('../../default/fonts/NukeVietIcons.woff?avyewf') format('woff'),url('../../default/fonts/NukeVietIcons.svg?avyewf#NukeVietIcons') format('svg');
    font-weight:normal;
    font-style:normal;
}
```
Thay bằng:
```css
@font-face {
  font-family: 'NukeVietIcons';
  src:
    url('../fonts/NukeVietIcons.woff2') format('woff2'),
    url('../fonts/NukeVietIcons.woff') format('woff'),
    url('../fonts/NukeVietIcons.ttf') format('truetype'),
    url('../fonts/NukeVietIcons.svg') format('svg');
  font-weight: normal;
  font-style: normal;
  font-display: swap;
}
```

Tìm đến:
```css
.centered {
   text-align: center;
   font-size: 0
}
.centered > div {
   float: none;
   display: inline-block;
   text-align: left;
   font-size: 14px;
}
```

Thay bằng:
```
.centered {
   display: flex;
   justify-content: center;
}
```

Xóa toàn bộ:
```
/* guestBlock */

.guestBlock {
    width:350px;
}

.guestBlock > h3 {
    border-bottom-width :1px;
    border-bottom-style: solid;
    border-bottom-color: #cccccc;
}

.guestBlock > h3 > a {
    display:inline-block;
    line-height:34px;
    padding:0 17px;
    background-color:#e5e5e5;
    border-top-right-radius:5px;
    border-top-left-radius:5px;
}

.guestBlock > h3 > a:hover,
.guestBlock > h3 > a.current {
    background-color:#cccccc;
}
```
Tìm đến:
```css
.nv-recaptcha-compact {
    margin: 0 auto;
    width: 164px;
    height: 144px;
}
```
Thêm xuống dưới:
```css
.grecaptcha-badge {
    visibility: hidden;
}
```
Thêm xuống dưới cùng:
```
/*cookie-notice popup*/
.cookie-notice {
    position:fixed;
    bottom: 20px;
    left: 20px;
    width: 350px;
    z-index:99999999999999;
    background-color: #eee;
    border: solid 1px #dedede;
    border-radius: 4px;
    box-shadow:0 0 4px rgba(0,0,0,0.15);
}

.cookie-notice a {
    color: #1a3f5e;
    text-decoration: underline;
}

.cookie-notice div {
    position: relative;
    width: 100%;
    padding: 20px;
    color: #333;
}

.cookie-notice button {
    float: right;
    margin-top: -20px;
    margin-right: -20px;
    margin-left: 10px;
    margin-bottom: 10px;
    width: 40px;
    height: 40px;
    border: 0;
    font-size: 24px;
}
```

# 5. themes/ten-theme/css/style.responsive.css
Tìm đến khu vực:
```css
@media (max-width: 499.98px) {
    ...
}
```
Thêm vào trong:
```css
    .cookie-notice {
        left: 0;
        width:100%;
    }
```

# 6. themes/mobile_default/layout/header_only.tpl
Tìm đến:
```html
<script type="application/ld+json">
...
</script>
```
Thêm lên trên:
```html
        <!-- Use passive listeners to improve scrolling performance, https://web.dev/uses-passive-event-listeners/?utm_source=lighthouse&utm_medium=unknown -->
        <script>jQuery.event.special.touchstart={setup:function(c,a,b){this.addEventListener("touchstart",b,{passive:!a.includes("noPreventDefault")})}};jQuery.event.special.touchmove={setup:function(c,a,b){this.addEventListener("touchmove",b,{passive:!a.includes("noPreventDefault")})}};</script>
```

# 7. Tích hợp reCaptcha v3
Việc quản lý captcha di chuyển từ cấu hình chung toàn site đến cấu hình từng module.
Do đó sẽ không còn 2 biến toàn cục $global_config['captcha_type'] và $global_config['gfx_chk'].
Thêm biến toàn cục mới $global_config['recaptcha_ver'] có giá trị là phiên bản recaptcha được áp dụng (2 hay 3).
Nếu module có sử dụng captcha, cần sửa lại như hướng dẫn sau:

- Thêm cấu hình sử dụng captcha vào khu vực cấu hình từng module để có được biến $module_config[$module_name]['captcha_type'] với giá trị là captcha/recaptcha/rỗng.
Cần thêm vào CSDL cấu hình này. Ví dụ:
```sql
INSERT INTO `nv4_config` (`lang`, `module`, `config_name`, `config_value`) VALUES ('vi', 'ten-module', 'captcha_type', 'captcha');
```
Sau đó chỉnh sửa files, tương tự như ở đây:
1. https://github.com/nukeviet/nukeviet/commit/efcfdc0324e583ad0c5cef49bc1d46b3a1d7d40f#diff-7499cf11347b213d03431440d71849c245e72c7abd1edc244299fddab8e3051a
2. https://github.com/nukeviet/nukeviet/commit/efcfdc0324e583ad0c5cef49bc1d46b3a1d7d40f#diff-179c8cb54b1c3019416f50f1027fc58e431ef4c40ff888c1024d6e3347fb696c
3. https://github.com/nukeviet/nukeviet/commit/efcfdc0324e583ad0c5cef49bc1d46b3a1d7d40f#diff-e541321f578e159ac60c9505ca114ce1ad12e2f40f2d51375c44a7f87529dfe0

- Sửa ở khu vực xác thực captcha, thường ở trong các file kiểu như modules/ten-module/funcs/ten_file.php:
Thêm lên đầu trang:
```php
// Xác định có áp dụng reCaptcha hay không
$reCaptchaPass = (!empty($global_config['recaptcha_sitekey']) and !empty($global_config['recaptcha_secretkey']) and ($global_config['recaptcha_ver'] == 2 or $global_config['recaptcha_ver'] == 3));
```

Tìm đến khu vực xác thực captcha, thường là ở quanh khu vực có từ khóa "nv_capcha_txt", sửa thành:
```php
    unset($fcaptcha);
    // Xác định giá trị của captcha nhập vào nếu sử dụng reCaptcha
    if ($module_config[$module_name]['captcha_type'] == 'recaptcha' and $reCaptchaPass) {
        $fcaptcha = $nv_Request->get_title('g-recaptcha-response', 'post', '');
    }
    // Xác định giá trị của captcha nhập vào nếu sử dụng captcha hình
    elseif ($module_config[$module_name]['captcha_type'] == 'captcha') {
        $fcaptcha = $nv_Request->get_title('fcode', 'post', '');
    }

    // Kiểm tra tính hợp lệ của captcha nhập vào, nếu không hợp lệ => thông báo lỗi
    if (isset($fcaptcha) and !nv_capcha_txt($fcaptcha, $module_config[$module_name]['captcha_type'])) {
        nv_jsonOutput([
            'status' => 'error',
            'input' => ($module_config[$module_name]['captcha_type'] == 'recaptcha') ? '' : 'fcode',
            'mess' => ($module_config[$module_name]['captcha_type'] == 'recaptcha') ? $lang_global['securitycodeincorrect1'] : $lang_global['securitycodeincorrect']
        ]);
    }
```

- Sửa ở khu vực quản lý hiển thị captcha, thường ở trong các file kiểu như modules/ten_module/theme.php
Chỗ nào có:
```php
    if ($global_config['captcha_type'] == 2) {
        ...
        $xtpl->parse('main.recaptcha');
    }
```
Thay bằng:
```php
    // Thêm vào global 3 biến toàn cục này (nếu chưa có)
    global $global_config, $module_config, $module_name;

    // Xác định có áp dụng reCaptcha hay không
    $reCaptchaPass = (!empty($global_config['recaptcha_sitekey']) and !empty($global_config['recaptcha_secretkey']) and ($global_config['recaptcha_ver'] == 2 or $global_config['recaptcha_ver'] == 3));

    // Nếu dùng reCaptcha v3
    if ($module_config[$module_name]['captcha_type'] == 'recaptcha' and $reCaptchaPass and $global_config['recaptcha_ver'] == 3) {
        $xtpl->parse('main.recaptcha3');
    }
    // Nếu dùng reCaptcha v2
    elseif ($module_config[$module_name]['captcha_type'] == 'recaptcha' and $reCaptchaPass and $global_config['recaptcha_ver'] == 2) {
        ...
        $xtpl->parse('main.recaptcha');
    }
```

- Sửa ở các file tpl hiển thị captcha, ví dụ: themes/default/module/users/login_form.tpl.
Tìm đến FORM có chứa các mã hiển thị captcha, ví dụ:
```html
<form action="{USER_LOGIN}" method="post" onsubmit="return login_validForm(this);" autocomplete="off" novalidate>
```
Thay bằng:
```html
<form action="{USER_LOGIN}" method="post" onsubmit="return login_validForm(this);" autocomplete="off" novalidate<!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```
Tìm đến đoạn kiểu như:
```html
<!-- BEGIN: recaptcha -->
...
<div id="{RECAPTCHA_ELEMENT}"></div>
...
<!-- END: recaptcha -->
```
div có chứa id="{RECAPTCHA_ELEMENT}" thay bằng:
```html
<div id="{RECAPTCHA_ELEMENT}" data-toggle="recaptcha" data-pnum="4" data-btnselector="[type=submit]"></div>
```
Trong đó giá trị của data-pnum bằng số bước ngược lên kể từ phần tử này đến khi gặp thẻ FORM (chính là pnum của nv_recaptcha_elements.push ngay dưới), data-btnselector là selector nhận diện nút submit của FORM.
Xóa toàn bộ đoạn mã javascript ở dưới (<script type="text/javascript">...</script>)

# 8. Thay NV_BASE_SITEURL thành NV_STATIC_URL
(Không bắt buộc làm việc này nếu code của bạn chỉ có 1 hosting duy nhất)

Tìm tất cả:
```
NV_BASE_SITEURL . NV_ASSETS_DIR
```
Nếu đó là đường dẫn đến file tĩnh (js, css, jpg, png, gif...) thay bằng:
```
NV_STATIC_URL . NV_ASSETS_DIR
```
Tìm tất cả:
```
NV_BASE_SITEURL . 'themes
```
Nếu đó là đường dẫn đến file tĩnh (js, css, jpg, png, gif...) thay bằng:
```
NV_STATIC_URL . 'themes
```
Tìm tất cả:
```
NV_BASE_SITEURL . NV_EDITORSDIR
```
Nếu đó là đường dẫn đến file tĩnh (js, css, jpg, png, gif...) thay bằng:
```
NV_STATIC_URL . NV_EDITORSDIR
```
Tìm tất cả:
```
{NV_BASE_SITEURL}{NV_ASSETS_DIR}
```
Nếu đó là đường dẫn đến file tĩnh (js, css, jpg, png, gif...) thay bằng:
```
{NV_STATIC_URL}{NV_ASSETS_DIR}
```
Tìm tất cả:
```
{NV_BASE_SITEURL}{NV_EDITORSDIR}
```
Nếu đó là đường dẫn đến file tĩnh (js, css, jpg, png, gif...) thay bằng:
```
{NV_STATIC_URL}{NV_EDITORSDIR}
```
Tìm tất cả:
```
{NV_BASE_SITEURL}themes
```
Nếu đó là đường dẫn đến file tĩnh (js, css, jpg, png, gif...) thay bằng:
```
{NV_STATIC_URL}themes
```

# 9. rel="noopener noreferrer nofollow"
Vì lý do bảo mật, hệ thống tự động thêm rel="noopener noreferrer nofollow" vào các link chuyển hướng đến một site khác.
Để tránh việc thêm này bạn cần tự thêm vào link đoạn sau:
```
rel="dofollow"
```