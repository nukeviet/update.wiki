Ghi chú: Hướng dẫn này được viết cho các bạn sửa giao diện mặc định của NukeViet. Với các giao diện tự xây dựng, các bạn cần dựa vào đây để chỉnh sửa cho phù hợp.

# themes/ten-theme/js/main.js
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

Xem các nội dung nêu trên tại đây:
https://github.com/nukeviet/nukeviet/blob/nukeviet4.5/themes/default/js/main.js

# themes/ten-theme/theme.php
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
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/theme.php#L15L27)


tìm đến function nv_mailHTML, tìm đến:
```php
global $global_config, $lang_global;
```
Thêm xuống dưới:
```php
$title = nv_autoLinkDisable($title);
```
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/theme.php#L39)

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
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/theme.php#L49L51)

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
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/theme.php#L357L365)

# themes/ten-theme/layout/footer_only.tpl
Tìm đến:
```html
<!-- BEGIN: lt_ie9 --><p class="chromeframe">{LANG.chromeframe}</p><!-- END: lt_ie9 -->
```
Thêm xuống dưới:
```html
<!-- BEGIN: cookie_notice --><div class="cookie-notice"><div><button onclick="cookie_notice_hide();">&times;</button>{COOKIE_NOTICE}</div></div><!-- END: cookie_notice -->
```
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/layout/footer_only.tpl#L2)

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
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/layout/footer_only.tpl#L8L27)

# themes/ten-theme/css/style.css
Tìm đến:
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
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/css/style.css#L11L17)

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
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/css/style.css#L288L291)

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
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/css/style.css#L1689L1691)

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
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/css/style.css#L2235L2271)


# themes/ten-theme/css/style.responsive.css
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
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/css/style.responsive.css#L226L229)

# themes/mobile_default/layout/header_only.tpl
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
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/mobile_default/layout/header_only.tpl#L16)

# Tích hợp reCaptcha v3
- Sửa ở các file tpl hiển thị captcha, ví dụ: themes/default/module/users/login_form.tpl.
Tìm đến FORM có chứa các mã hiển thị captcha, ví dụ:
```html
<form action="{USER_LOGIN}" method="post" onsubmit="return login_validForm(this);" autocomplete="off" novalidate>
```
Thay bằng:
```html
<form action="{USER_LOGIN}" method="post" onsubmit="return login_validForm(this);" autocomplete="off" novalidate<!-- BEGIN: recaptcha3 --> data-recaptcha3="1"<!-- END: recaptcha3 -->>
```
Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/modules/users/login_form.tpl#L1)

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

Xóa toàn bộ đoạn mã javascript ở dưới (<script type="text/javascript">...</script>).

Xem mẫu [ở đây](https://github.com/nukeviet/nukeviet/blob/0a6df6f87d7dc038a8c90bf86d05312d605258e0/themes/default/modules/users/login_form.tpl#L51)

Ngoài ra cần tham khảo cách chỉnh sửa các files php khác [tại đây](https://github.com/nukeviet/update/wiki/H%C6%B0%E1%BB%9Bng-d%E1%BA%ABn-n%C3%A2ng-c%E1%BA%A5p-module-t%E1%BB%AB-NukeViet-4.4.02-l%C3%AAn-NukeViet-4.5.00#4-t%C3%ADch-h%E1%BB%A3p-recaptcha-v3)

# Thay NV_BASE_SITEURL thành NV_STATIC_URL
(Không bắt buộc làm việc này nếu code của bạn chỉ có 1 hosting duy nhất)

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

# rel="noopener noreferrer nofollow"
Vì lý do bảo mật, hệ thống tự động thêm rel="noopener noreferrer nofollow" vào các link chuyển hướng đến một site khác.
Để tránh việc thêm này bạn cần tự thêm vào link đoạn sau:
```
rel="dofollow"
```

# Cập nhật tpl giao diện module news

Nếu giao diện của bạn tồn tại thư mục themes/ten-theme/modules/news thì vào thư mục themes/ten-theme/modules/news, làm các bước sau đối với các file tpl trong thư mục đó:

**Cập nhật content.tpl**

Thay toàn bộ nội dung file content.tpl bằng nội dung của file themes/default/modules/news/content.tpl

**Cập nhật detail.tpl**

- Tìm 

```html
        <span class="hidden hide d-none" itemprop="dateModified">{SCHEMA_DATEPUBLISHED}</span>
```

Thêm xuống dưới

```html
        <span class="hidden hide d-none" itemprop="description">{SCHEMA_HEADLINE}</span>
```

- Tìm

```html
                    <li><a class="dimgray" rel="nofollow" title="{LANG.sendmail}" href="javascript:void(0);" onclick="nv_open_browse('{URL_SENDMAIL}','{TITLE}',650,500,'resizable=no,scrollbars=yes,toolbar=no,location=no,status=no');return false"><em class="fa fa-envelope fa-lg">&nbsp;</em></a></li>
```

Thay lại thành

```html
                    <li><a class="dimgray" title="{LANG.sendmail}" href="javascript:void(0);" onclick="newsSendMailModal('#newsSendMailModal', '{URL_SENDMAIL}', '{CHECKSESSION}');"><em class="fa fa-envelope fa-lg">&nbsp;</em></a></li>
                    <!-- START FORFOOTER -->
<div class="modal fade" id="newsSendMailModal" tabindex="-1" role="dialog" data-loaded="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">{LANG.sendmail}</h4>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>
                    <!-- END FORFOOTER -->
```

- Tìm toàn bộ nội dung trong cặp `<!-- BEGIN: files -->` và <!-- END: files --> thay lại thành

```html
        <div class="panel panel-default">
            <div class="panel-heading">
                <i class="fa fa-download"></i> <strong>{LANG.files}</strong>
            </div>
            <div class="list-group news-download-file">
                <!-- BEGIN: loop -->
                <div class="list-group-item">
                    <!-- BEGIN: show_quick_viewfile -->
                    <span class="badge">
                        <a role="button" data-toggle="collapse" href="#file-{FILE.key}" aria-expanded="false" aria-controls="file-{FILE.key}">
                            <i class="fa fa-eye" data-rel="tooltip" data-content="{LANG.preview}"></i>
                        </a>
                    </span>
                    <!-- END: show_quick_viewfile -->
                    <!-- BEGIN: show_quick_viewimg -->
                    <span class="badge">
                        <a href="javascript:void(0)" data-src="{FILE.src}" data-toggle="newsattachimage">
                            <i class="fa fa-eye" data-rel="tooltip" data-content="{LANG.preview}"></i>
                        </a>
                    </span>
                    <!-- END: show_quick_viewimg -->
                    <a href="{FILE.url}" title="{FILE.titledown} {FILE.title}" download>{FILE.titledown}: <strong>{FILE.title}</strong></a>
                    <!-- BEGIN: content_quick_viewfile -->
                    <div class="clearfix"></div>
                    <div class="collapse" id="file-{FILE.key}" data-src="{FILE.urlfile}" data-toggle="collapsefile" data-loaded="false">
                        <div class="well margin-top">
                            <iframe height="600" scrolling="yes" src="" width="100%"></iframe>
                        </div>
                    </div>
                    <!-- END: content_quick_viewfile -->
                </div>
                <!-- END: loop -->
            </div>
        </div>
```

- Tìm toàn bộ nội dung trong cặp thẻ `<!-- BEGIN: allowed_rating -->` và `<!-- END: allowed_rating -->` thay lại thành

```html
<div class="news_column panel panel-default">
    <div class="panel-body">
        <form id="form3B" action="">
            <div class="h5 clearfix">
                <p id="stringrating">{STRINGRATING}</p>
                <!-- BEGIN: data_rating -->
                <span itemscope itemtype="https://schema.org/AggregateRating">
                    <span class="hidden d-none hide" itemprop="itemReviewed" itemscope itemtype="https://schema.org/CreativeWorkSeries">
                        <span class="hidden d-none hide" itemprop="name">{DETAIL.title}</span>
                    </span>
                    {LANG.rating_average}:
                    <span id="numberrating" itemprop="ratingValue">{DETAIL.numberrating}</span> -
                    <span id="click_rating" itemprop="ratingCount">{DETAIL.click_rating}</span> {LANG.rating_count}
                    <span class="hidden d-none hide" itemprop="bestRating">5</span>
                </span>
                <!-- END: data_rating -->
                <div style="padding: 5px;">
                    <!-- BEGIN: star --><input class="hover-star required" type="radio" value="{STAR.val}" title="{STAR.title}"{STAR.checked}/><!-- END: star -->
                    <span id="hover-test" style="margin: 0 0 0 20px;">{LANG.star_note}</span>
                </div>
            </div>
        </form>
        <script type="text/javascript">
        $(function() {
            var isDisable = false;
            $('.hover-star').rating({
                focus : function(value, link) {
                    var tip = $('#hover-test');
                    if (!isDisable) {
                        tip[0].data = tip[0].data || tip.html();
                        tip.html(link.title || 'value: ' + value)
                    }
                },
                blur : function(value, link) {
                    var tip = $('#hover-test');
                    if (!isDisable) {
                        $('#hover-test').html(tip[0].data || '')
                    }
                },
                callback : function(value, link) {
                    if (!isDisable) {
                        isDisable = true;
                        $('.hover-star').rating('disable');
                        sendrating('{NEWSID}', value, '{NEWSCHECKSS}');
                    }
                }
            });
            <!-- BEGIN: disablerating -->
            $(".hover-star").rating('disable');
            isDisable = true;
            <!-- END: disablerating -->
        })
        </script>
    </div>
</div>
```

- Tìm toàn bộ nội dung trong cặp thẻ `<!-- BEGIN: socialbutton -->` và `<!-- END: socialbutton -->` thay lại thành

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

**Cập nhật sendmail.tpl**

Thay toàn bộ nội dung file sendmail.tpl bằng nội dung của file themes/default/modules/news/sendmail.tpl

# Cập nhật js giao diện module news

Nếu giao diện của bạn tồn tại file themes/ten-theme/js/news.js thì làm như sau:

- Tìm 

```js
    $('[data-toggle="collapsepdf"]').each(function() {
        $('#' + $(this).attr('id')).on('shown.bs.collapse', function() {
            $(this).find('iframe').attr('src', $(this).data('src'));
        });
    });
```

Thay thành

```js
    // Xem file đính kèm
    $('[data-toggle="collapsefile"]').each(function() {
        $('#' + $(this).attr('id')).on('show.bs.collapse', function() {
            if ('false' == $(this).attr('data-loaded')) {
                $(this).attr('data-loaded', 'true')
                $(this).find('iframe').attr('src', $(this).data('src'))
            }
        })
    })
```

- Tìm

```js
    $('[data-toggle="newsattachimage"]').click(function(e) {
        e.preventDefault();
        modalShow('', '<div class="text-center"><img src="' + $(this).data('src') + '" style="max-width: 100%;"/></div>');
    });
```

Thay thành

```js
    // Xem ảnh đính kèm
    $('[data-toggle="newsattachimage"]').click(function(e) {
        e.preventDefault();
        modalShow('', '<div class="text-center"><img src="' + $(this).data('src') + '" style="max-width: 100%; height: auto;"/></div>');
    });
```

- Tìm

```js
$(window).on('load', function() {
```

Thêm lên bên trên

```js
function newsSendMailModal(fm, url, sess) {
    var loaded = $(fm).attr('data-loaded');
    if ('false' == loaded) {
        $.ajax({
            type: 'POST',
            cache: !1,
            url: url,
            data: 'checkss=' + sess,
            success: function(e) {
                $('.modal-body', $(fm)).html(e);
                if ($('[data-toggle=recaptcha]', $(fm)).length) {
                    reCaptcha2Recreate($(fm));
                    "undefined" != typeof grecaptcha ? reCaptcha2OnLoad() : reCaptcha2ApiLoad()
                } else if ($("[data-recaptcha3]", $(fm)).length && "undefined" === typeof grecaptcha) {
                    reCaptcha3ApiLoad()
                }
                $(fm).attr('data-loaded', 'true');
                $(fm).modal('show')
            }
        })
    } else {
        $(fm).modal('show')
    }
}

function newsSendMail(event, form) {
    event.preventDefault();
    var a = $("[name=friend_email]", form).val();
    a = trim(strip_tags(a));
    $("[name=friend_email]", form).val(a);
    if (!nv_mailfilter.test(a)) return alert($("[name=friend_email]", form).data("error")), $("[name=friend_email]", form).focus(), !1;
    a = $("[name=your_name]", form).val();
    a = trim(strip_tags(a));
    $("[name=your_name]", form).val(a);
    if ("" == a || !nv_uname_filter.test(a)) return alert($("[name=your_name]", form).data("error")), $("[name=your_name]", form).focus(), !1;
    if ($("[name=nv_seccode]", form).length && (a = $("[name=nv_seccode]", form).val(), a.length != parseInt($("[name=nv_seccode]", form).attr("maxlength")) || !/^[a-z0-9]+$/i.test(a))) return alert($("[name=nv_seccode]", form).data("error")), $("[name=nv_seccode]", form).focus(), !1;
    $("[name=your_message]", form).length && $("[name=your_message]", form).val(trim(strip_tags($("[name=your_message]", form).val())));
    a = $(form).serialize();
    $("input,button,textarea", form).prop("disabled", !0);
    $.ajax({
        type: $(form).prop("method"),
        cache: !1,
        url: $(form).prop("action"),
        data: a,
        dataType: "json",
        success: function(b) {
            $("input,button,textarea", form).prop("disabled", !1);
            var c = $("[onclick*='change_captcha']", form);
            c && c.click();
            ($("[data-toggle=recaptcha]", form).length || $("[data-recaptcha3]", $(form).parent()).length) && change_captcha();
            "error" == b.status ? (alert(b.mess), b.input && $("[name=" + b.input + "]", form).focus()) : (alert(b.mess), $("[name=friend_email]", form).val(''), $("[name=your_message]", form).length && $("[name=your_message]", form).val(''), $("[data-dismiss=modal]", form).click())
        }
    })
}
```

# Cập nhật theme.php giao diện module news

Nếu giao diện của bạn tồn tại file themes/ten-theme/modules/news/theme.php thì làm như sau:
