# PSW Elementor Widgets — Process Steps

ویجت سفارشی المنتور برای نمایش مراحل یک فرایند (۰۱ تا ۰۴) با انیمیشن «پین‌شدن و آشکارشدن هنگام اسکرول». به شکل یک پلاگین مستقل وردپرس ارائه شده و ویجت‌های بعدی هم داخل همین پلاگین اضافه می‌شوند.

- نسخه: `1.1.1` (تغییرات در بخش [تاریخچه نسخه‌ها](#تاریخچه-نسخهها))
- پیشوند (کلاس‌ها، handleها، CSS): `psw`
- Text domain: `psw-widgets`
- دسته در المنتور: **PSW Widgets**
- نام ویجت: `psw-process-steps` (عنوان: **Process Steps**)

---

## فهرست

1. [امکانات](#امکانات)
2. [پیش‌نیازها](#پیشنیازها)
3. [نصب و استفاده](#نصب-و-استفاده)
4. [ساختار فایل‌ها](#ساختار-فایلها)
5. [نحوه کار در یک نگاه](#نحوه-کار-در-یک-نگاه)
6. [فایل اصلی: `psw-widgets.php`](#فایل-اصلی-psw-widgetsphp)
7. [کلاس ویجت: `class-process-steps.php`](#کلاس-ویجت-class-process-stepsphp)
8. [فهرست کامل کنترل‌ها](#فهرست-کامل-کنترلها)
9. [خروجی HTML](#خروجی-html)
10. [CSS: `process-steps.css`](#css-process-stepscss)
11. [JavaScript: `process-steps.js`](#javascript-process-stepsjs)
12. [هوک‌های استفاده‌شده](#هوکهای-استفادهشده)
13. [امنیت، دسترس‌پذیری، RTL و کارایی](#امنیت-دسترسپذیری-rtl-و-کارایی)
14. [زبان و ترجمه](#زبان-و-ترجمه)
15. [افزودن ویجت جدید به همین پلاگین](#افزودن-ویجت-جدید-به-همین-پلاگین)
16. [عیب‌یابی](#عیبیابی)
17. [دمو](#دمو)
18. [تاریخچه نسخه‌ها](#تاریخچه-نسخهها)

---

## امکانات

- لیست مراحل با Repeater: شماره (خودکار یا دلخواه)، عنوان، توضیح، لینک و تصویر برای هر مرحله.
- سه حالت انیمیشن:
  - **Pinned**: بخش روی صفحه ثابت می‌ماند و با هر مقدار اسکرول یک مرحله ظاهر می‌شود. با اسکرول به بالا، مراحل دوباره پنهان می‌شوند.
  - **Reveal**: بدون پین؛ هر مرحله وقتی وارد صفحه شد یک بار ظاهر می‌شود.
  - **None**: بدون انیمیشن.
- اگر در حالت Pinned کل لیست در ارتفاع صفحه جا نشود، ویجت خودکار به حالت Reveal می‌رود تا محتوا بریده نشود.
- شش افکت اختیاری. همه به‌طور پیش‌فرض **خاموش‌اند**، پس خروجی پیش‌فرض دقیقاً همان طرح اصلی است:

  | افکت | کجا روشن می‌شود | چه می‌کند |
  | --- | --- | --- |
  | خط همراه اسکرول | Content ← Effects ← **Line Follows Scroll** | خط مرحله جاری همپای اسکرول پر می‌شود، نه یک‌باره (فقط Pinned) |
  | برجسته‌کردن مرحله جاری | Content ← Effects ← **Highlight Current Step** | مراحل قبلی کم‌رنگ می‌شوند. در پایان همه دوباره پررنگ می‌شوند |
  | عنوان از پشت ماسک | Content ← Effects ← **Title Reveal: Slide up from a mask** | عنوان از پایین یک لبه پنهان بالا می‌آید |
  | نشانگر پیشرفت | Content ← Scroll Animation ← **Progress Indicator** | شمارنده `02 / 04`، نوار پیشرفت یا هر دو (فقط Pinned) |
  | تصویر برای هر مرحله | Content ← Media ← **Image per Step** | ستون تصویری که با هر مرحله عوض می‌شود (Crossfade یا Crossfade + zoom) |
  | افکت Hover و لینک | Content ← Effects ← **Line Fill on Hover**، و فیلد **Link** هر مرحله | خط تأکیدی روی Hover و فوکوس کیبورد پر می‌شود. مرحله‌ای که لینک دارد کامل قابل کلیک است و فلش کنار عنوان می‌گیرد |

- با `prefers-reduced-motion` انیمیشن کاملاً خاموش می‌شود.
- چیدمان واکنش‌گرا: دسکتاپ ۴ ستون، تبلت ۲ ستون، موبایل ۱ ستون با شماره در کنار متن.
- برای هر عنصر (خط، شماره، عنوان، توضیح، کارت مرحله، کادر کلی و انیمیشن) یک بخش Style جدا.
- پشتیبانی از رنگ‌ها و فونت‌های سراسری (Global) المنتور و از Dynamic Tags.
- کار در RTL و LTR بدون فایل CSS جداگانه.
- زبان خودکار: اگر وردپرس فارسی باشد پلاگین فارسی است، وگرنه انگلیسی (بخش [زبان و ترجمه](#زبان-و-ترجمه)).
- چند نمونه از ویجت در یک صفحه، و اجرای درست داخل ویرایشگر المنتور.
- بدون jQuery و کتابخانه خارجی. CSS و JS فقط در صفحاتی بارگذاری می‌شوند که ویجت را دارند.

## پیش‌نیازها

| مورد | حداقل نسخه |
| --- | --- |
| WordPress | 6.0 |
| PHP | 7.4 (روی 8.x هم بدون مشکل) |
| Elementor | 3.20 (با Container های Flexbox و Grid سازگار است) |

اگر المنتور فعال نباشد یا نسخه‌اش قدیمی باشد، پلاگین چیزی ثبت نمی‌کند و فقط یک پیام در پیشخوان نشان می‌دهد.

## نصب و استفاده

1. پوشه `psw-widgets` را zip کنید و از «افزونه‌ها ← افزودن ← بارگذاری افزونه» نصب کنید. یا پوشه را مستقیم در `wp-content/plugins/` کپی کنید.
2. پلاگین **PSW Elementor Widgets** را فعال کنید.
3. در ویرایشگر المنتور، ویجت **Process Steps** را از دسته **PSW Widgets** روی صفحه بکشید.
4. اگر سایت هدر ثابت (sticky/fixed) دارد، ارتفاع آن را در `Content ← Scroll Animation ← Sticky Header Offset` وارد کنید.

## ساختار فایل‌ها

```
psw-widgets/
├── psw-widgets.php                 فایل اصلی: هدر پلاگین، بررسی نسخه‌ها، ثبت دسته، asset ها و ویجت
├── widgets/
│   └── class-process-steps.php     کلاس ویجت: کنترل‌ها، render() و content_template()
├── assets/
│   ├── css/process-steps.css       استایل‌ها و مقادیر پیش‌فرض طرح
│   └── js/process-steps.js         منطق اسکرول (pinned / reveal / static)
├── languages/
│   ├── psw-widgets.pot             قالب ترجمه برای هر زبان دیگر
│   ├── psw-widgets-fa_IR.po        ترجمه فارسی (فایل قابل ویرایش)
│   └── psw-widgets-fa_IR.mo        ترجمه فارسی کامپایل‌شده (فایلی که وردپرس می‌خواند)
└── README.md                       همین فایل
```

## نحوه کار در یک نگاه

```
WordPress  ──plugins_loaded──►  Plugin::on_plugins_loaded()  ──بررسی PHP و Elementor──►
Elementor  ──elementor/init──►  Plugin::init()
                                 ├─ ثبت دسته «PSW Widgets»
                                 ├─ wp_register_style / wp_register_script  (فقط ثبت، بدون enqueue)
                                 └─ ثبت ویجت Process_Steps
صفحه‌ای که ویجت دارد:
  Elementor ← get_style_depends() / get_script_depends()  ← CSS و JS را enqueue می‌کند
  render()  ← HTML را با data-attribute ها می‌سازد
  JS        ← روی هر .psw-steps یک نمونه Steps می‌سازد و حالت را انتخاب می‌کند
```

**تقسیم کار بین سه لایه:**

- **PHP** فقط HTML و تنظیمات را خروجی می‌دهد. حالت انیمیشن و نقطه شروع در `data-*` قرار می‌گیرند.
- **کنترل‌های Style** مقدارها را با `selectors` به CSS تبدیل می‌کنند. بیشترشان یک CSS Custom Property (مثل `--psw-line-color`) مقدار می‌دهند، نه خود property.
- **CSS** همه مقادیر پیش‌فرض طرح را دارد، از جمله مقادیر سیال `clamp()` که در کنترل‌های المنتور قابل نوشتن نیستند. هر کنترلی که خالی بماند، مقدار طرح از CSS اعمال می‌شود.
- **JS** فقط کلاس‌های وضعیت (`is-ready`، `is-enhanced`، `is-pinned`، `is-visible`، `is-current`، `is-complete`، `is-active`، `is-near`) و دو متغیر `--psw-progress` و `--psw-fill` را روی المان‌ها می‌گذارد و برمی‌دارد. همه انیمیشن‌ها با CSS transition انجام می‌شوند.
- **افکت‌ها** فقط یک کلاس modifier روی `.psw-steps` اضافه می‌کنند (مثل `psw-steps--scrub`). تا وقتی خاموش‌اند، هیچ قانون CSS جدیدی روی ویجت اعمال نمی‌شود.

---

## فایل اصلی: `psw-widgets.php`

### ثابت‌ها

| ثابت | مقدار |
| --- | --- |
| `PSW_WIDGETS_VERSION` | نسخه پلاگین، که برای cache-busting فایل‌های CSS و JS هم استفاده می‌شود |
| `PSW_WIDGETS_FILE` | مسیر کامل فایل اصلی |
| `PSW_WIDGETS_PATH` | مسیر پوشه پلاگین روی دیسک (`plugin_dir_path`) |
| `PSW_WIDGETS_URL` | URL پوشه پلاگین (`plugin_dir_url`) |

### کلاس `PSW_Widgets\Plugin` (Singleton)

| ثابت کلاس | مقدار |
| --- | --- |
| `MINIMUM_ELEMENTOR_VERSION` | `3.20.0` |
| `MINIMUM_PHP_VERSION` | `7.4` |
| `CATEGORY` | `psw-widgets` |

| متد | روی چه هوکی | کار |
| --- | --- | --- |
| `instance()` | (هنگام لود فایل) | تنها نمونه کلاس را می‌سازد یا برمی‌گرداند |
| `__construct()` | — | هوک‌های `init` و `plugins_loaded` را ثبت می‌کند |
| `load_textdomain()` | `init` | ترجمه را بر اساس زبان وردپرس بارگذاری می‌کند. اگر زبان فارسی (`fa_IR`) باشد فایل فارسی، اگر زبان فارسی دیگری مثل `fa_AF` باشد هم همان فایل `fa_IR`، و در غیر این صورت هیچ فایلی (متن‌های اصلی انگلیسی). جزئیات در بخش [زبان و ترجمه](#زبان-و-ترجمه) |
| `on_plugins_loaded()` | `plugins_loaded` | سازگاری را بررسی می‌کند و در صورت موفقیت `init()` را به `elementor/init` وصل می‌کند |
| `is_compatible()` | — | به ترتیب نسخه PHP، لودشدن المنتور (`did_action('elementor/loaded')`) و نسخه المنتور (`ELEMENTOR_VERSION`) را بررسی می‌کند. در صورت خطا پیام مناسب را صف می‌کند و `false` برمی‌گرداند |
| `print_notice( $message )` | — | پیام هشدار پیشخوان را چاپ می‌کند (فقط برای کاربران با `activate_plugins`، با `wp_kses_post`) |
| `notice_missing_elementor()` | `admin_notices` | اگر المنتور نصب ولی غیرفعال باشد لینک «Activate» با nonce، و اگر نصب نباشد لینک «Install» نشان می‌دهد |
| `notice_minimum_elementor_version()` | `admin_notices` | پیام نسخه قدیمی المنتور |
| `notice_minimum_php_version()` | `admin_notices` | پیام نسخه قدیمی PHP |
| `init()` | `elementor/init` | چهار هوک بعدی را ثبت می‌کند |
| `register_category( $elements_manager )` | `elementor/elements/categories_registered` | دسته «PSW Widgets» را با `add_category()` می‌سازد |
| `register_styles()` | `elementor/frontend/after_register_styles` | `wp_register_style( 'psw-process-steps', … )` را اجرا می‌کند. فقط ثبت است و چیزی enqueue نمی‌شود |
| `register_scripts()` | `elementor/frontend/after_register_scripts` | `wp_register_script( 'psw-process-steps', … )` در فوتر با `strategy => defer`، بدون وابستگی |
| `register_widgets( $widgets_manager )` | `elementor/widgets/register` | فایل ویجت را `require_once` و با `$widgets_manager->register()` ثبت می‌کند |

> هوک‌های `elementor/frontend/after_register_*` هم در صفحه سایت و هم در پیش‌نمایش ویرایشگر اجرا می‌شوند، پس asset ها در هر دو جا در دسترس‌اند.

---

## کلاس ویجت: `class-process-steps.php`

کلاس `PSW_Widgets\Widgets\Process_Steps` از `\Elementor\Widget_Base` ارث می‌برد.

### متدهای اطلاعاتی

المنتور این متدها را هنگام بالا آمدن ویرایشگر صدا می‌زند، وقتی هنوز تنظیماتی وجود ندارد. برای همین **همه مقدار ثابت برمی‌گردانند و هیچ تنظیمی نمی‌خوانند**.

| متد | خروجی |
| --- | --- |
| `get_name()` | `'psw-process-steps'` |
| `get_title()` | `'Process Steps'` (قابل ترجمه) |
| `get_icon()` | `'eicon-number-field'` |
| `get_categories()` | `['psw-widgets']` |
| `get_keywords()` | `process, steps, timeline, workflow, sticky, scroll, reveal` |
| `get_style_depends()` | `['psw-process-steps']` |
| `get_script_depends()` | `['psw-process-steps']` |
| `has_widget_inner_wrapper(): bool` | `false`: المان اضافی `.elementor-widget-container` ساخته نمی‌شود (Elementor 3.24+) |
| `is_dynamic_content(): bool` | `false`: خروجی برای همه کاربران یکسان است و المنتور می‌تواند آن را cache کند |

### متدهای ثبت کنترل

| متد | کار |
| --- | --- |
| `register_controls()` | همه متدهای زیر را به ترتیب صدا می‌زند (API جدید؛ `_register_controls` استفاده نشده) |
| `register_content_steps()` | Content ← **Steps**: Repeater مراحل |
| `register_content_display()` | Content ← **Elements**: نمایش یا پنهان‌کردن خط، شماره، عنوان و توضیح، فرمت شماره، تگ عنوان، و آیکون فلش لینک |
| `register_content_media()` | Content ← **Media**: تصویر برای هر مرحله، اندازه تصویر، جای ستون، نوع جابه‌جایی و بارگذاری فوری |
| `register_content_animation()` | Content ← **Scroll Animation**: حالت، فاصله اسکرول، آفست هدر، نقطه شروع، نشانگر پیشرفت، انیمیشن در ویرایشگر |
| `register_content_effects()` | Content ← **Effects**: خط همراه اسکرول، برجسته‌کردن مرحله جاری، نوع ظاهرشدن عنوان، پرشدن خط روی Hover |
| `register_style_layout()` | Style ← **Layout / Box** |
| `register_style_item()` | Style ← **Step Item** (تب‌های Normal و Hover) |
| `register_style_line()` | Style ← **Top Line** (به‌همراه رنگ مسیر و رنگ تأکید) |
| `register_style_number()` | Style ← **Number** |
| `register_style_title()` | Style ← **Title** |
| `register_style_text()` | Style ← **Description** |
| `register_style_arrow()` | Style ← **Link Arrow** |
| `register_style_media()` | Style ← **Media** |
| `register_style_indicator()` | Style ← **Progress Indicator** |
| `register_style_animation()` | Style ← **Animation** |

بخش‌هایی که به یک افکت تعلق دارند (مثل Media یا Progress Indicator) با `condition` فقط وقتی آن افکت روشن است در پنل دیده می‌شوند.

### متدهای کمکی

| متد | کار |
| --- | --- |
| `get_align_options( $justify = false )` | گزینه‌های Start / Center / End (و در صورت نیاز Justify) برای CHOOSE. آیکون‌ها با `is_rtl()` در RTL جابه‌جا می‌شوند. مقادیر منطقی‌اند (`start`/`end`) پس در هر دو جهت درست کار می‌کنند |
| `get_time_range()` | بازه مشترک اسلایدرهای زمان (واحد `s` و `ms`) |
| `switcher( $label, $default, $extra )` | تنظیمات یک SWITCHER با برچسب Show / Hide |
| `toggle( $label, $default, $extra )` | تنظیمات یک SWITCHER با برچسب On / Off (برای افکت‌ها) |
| `add_text_style_controls( $prefix, $selector, $color, $margin_note )` | مجموعه کنترل مشترک شماره، عنوان و توضیح را می‌سازد: Typography، Text Shadow، رنگ (Normal و هنگام Hover روی مرحله)، Alignment و Margin واکنش‌گرا. شناسه کنترل‌ها با `$prefix` ساخته می‌شود، مثل `title_color` |
| `get_step_image_html( $step, $settings, $eager )` | HTML تصویر یک مرحله. اگر تصویر از کتابخانه رسانه باشد با `wp_get_attachment_image()` (همراه `srcset`؛ مقدار `sizes` را `get_media_sizes_attr()` از روی عرض ستون تصویر می‌سازد)، و برای اندازه Custom با `Group_Control_Image_Size::get_attachment_image_src()`. متن alt به ترتیب: فیلد Alt مرحله، alt خود تصویر در کتابخانه، و در آخر عنوان مرحله. همیشه `loading="lazy"`، جز تصویر اول وقتی **Load First Image Immediately** روشن باشد (`loading="eager"` و `fetchpriority="high"`) |

### `render()`

تنها جایی است که تنظیمات خوانده می‌شود (`get_settings_for_display()`، یک بار). مراحل:

1. **Repeater:** اگر `steps` خالی یا آرایه نباشد، هیچ خروجی‌ای چاپ نمی‌شود.
2. **سوییچ‌ها:** با `isset()` و مقایسه با `'yes'` خوانده می‌شوند، پس نبود یک کلید خطا ایجاد نمی‌کند.
3. **تگ عنوان:** با `Utils::validate_html_tag()` اعتبارسنجی می‌شود.
4. **حالت انیمیشن:** با لیست مجاز (`pinned`، `reveal`، `none`) چک می‌شود. نشانگر پیشرفت هم با لیست مجاز چک می‌شود و فقط در حالت `pinned` چاپ می‌شود.
5. **نقطه شروع:** با `is_numeric` بررسی و بین ۰ تا ۱۰۰ محدود می‌شود. به‌صورت کسر (مثلاً `0.8`) در `data-psw-enter` قرار می‌گیرد.
6. **کلاس‌های افکت:** هر افکت فقط وقتی کلاسش را می‌گیرد که معنی داشته باشد:

   | کلاس | شرط |
   | --- | --- |
   | `psw-steps--no-number` | شماره خاموش |
   | `psw-steps--scrub` | خط روشن + حالت Pinned + Line Follows Scroll |
   | `psw-steps--focus` | حالت غیر از None + Highlight Current Step |
   | `psw-steps--mask` | حالت غیر از None + Title Reveal = mask |
   | `psw-steps--hover` | خط روشن + Line Fill on Hover |
   | `psw-steps--arrow-always` | Show Arrow = Always |
   | `psw-steps--has-media` / `--media-end` / `--media-zoom` | Image per Step، جای ستون تصویر، نوع جابه‌جایی |
   | `psw-steps--meta-bottom` | نشانگر پیشرفت زیر مراحل |

7. **ویژگی‌های wrapper:** کلاس‌ها، `data-*` و `style="--psw-steps: N"` با `add_render_attribute()` ساخته می‌شوند. عدد N از همان ابتدا در HTML است تا ارتفاع درست باشد و صفحه نپرد.
8. **ستون تصویر** (اگر روشن باشد): برای هر مرحله‌ای که تصویر دارد یک `<figure>` با `data-psw-index` ساخته می‌شود. مرحله بدون تصویر رد می‌شود و JS تصویر نزدیک‌ترین مرحله قبلی را نشان می‌دهد. اولین تصویر کلاس `is-active` دارد تا بدون JS هم دیده شود، و دومی `is-near`. بقیه `display: none` هستند تا lazy loading آن‌ها را تا نزدیک‌شدن به مرحله‌شان دانلود نکند.
9. **نشانگر پیشرفت:** شمارنده با مقدار اولیه `01 / N` (به همان فرمت شماره‌ها) و نوار با `aria-hidden`.
10. **حلقه مراحل:**
    - **شماره:** اگر «Custom Number» پر باشد همان، وگرنه `sprintf('%02d')` یا عدد ساده.
    - **خط:** یک `<span class="psw-steps__line">` جدا. اگر خط خاموش باشد اصلاً چاپ نمی‌شود.
    - **کلیدهای ویرایش مستقیم:** با `get_repeater_setting_key()` ساخته و با `add_inline_editing_attributes()` به متن عنوان و توضیح اضافه می‌شوند.
    - **لینک:** اگر فیلد Link مرحله پر باشد، عنوان داخل `<a>` قرار می‌گیرد و ویژگی‌ها (`href`، `target`، `rel`، Custom Attributes) با `add_link_attributes()` ساخته می‌شوند. آیکون فلش با `Icons_Manager::render_icon()` چاپ می‌شود.
    - **چاپ:** عنوان و توضیح با `wp_kses_post` و شماره با `esc_html`. عنوان یا توضیح خالی چاپ نمی‌شود.

### `content_template()`

قالب Backbone/Underscore برای پیش‌نمایش زنده در ویرایشگر. همان منطق `render()` را با JS تکرار می‌کند و دقیقاً همان کلاس‌ها، `data-*`، تگ‌ها و فرمت شماره را تولید می‌کند. از این توابع استفاده می‌کند:

- `elementor.helpers.validateHTMLTag()`
- `view.addRenderAttribute()` و `view.getRenderAttributeString()`
- `view.getRepeaterSettingKey()` و `view.addInlineEditingAttributes()`
- `elementor.helpers.renderIcon()` برای آیکون فلش
- `elementor.imagesManager.getImageUrl()` برای آدرس تصویر هر مرحله در اندازه انتخابی

---

## فهرست کامل کنترل‌ها

ستون «خروجی» نشان می‌دهد کنترل چه چیزی تولید می‌کند. ⟷ یعنی کنترل واکنش‌گرا است (مقدار جدا برای دسکتاپ، تبلت و موبایل).

### Content ← Steps

| ID | نوع | پیش‌فرض | توضیح |
| --- | --- | --- | --- |
| `steps` | REPEATER | ۴ مرحله طرح: Discover، Define، Develop، Deliver | `title_field` برابر عنوان مرحله |
| ↳ `step_number` | TEXT (dynamic) | خالی (Auto) | شماره دلخواه؛ اگر خالی باشد خودکار |
| ↳ `step_title` | TEXT (dynamic) | `Step title` | عنوان مرحله |
| ↳ `step_text` | TEXTAREA (dynamic) | متن نمونه | توضیح مرحله |
| ↳ `step_link` | URL (dynamic) | خالی | اختیاری. اگر پر باشد کل مرحله قابل کلیک می‌شود |
| ↳ `step_image` | MEDIA (dynamic) | تصویر placeholder المنتور | فقط وقتی **Image per Step** روشن است دیده می‌شود |
| ↳ `step_image_alt` | TEXT (dynamic) | خالی | متن alt دلخواه؛ خالی یعنی alt خود تصویر، و بعد عنوان مرحله |

### Content ← Elements

| ID | نوع | پیش‌فرض | خروجی |
| --- | --- | --- | --- |
| `show_line` | SWITCHER | yes | در حالت خاموش `<span class="psw-steps__line">` چاپ نمی‌شود |
| `show_number` | SWITCHER | yes | در حالت خاموش کلاس `psw-steps--no-number` و حذف `<span>` |
| `number_format` | SELECT | `padded` | `padded` → 01 و `plain` → 1 (شمارنده پیشرفت هم از همین پیروی می‌کند) |
| `show_title` | SWITCHER | yes | حذف عنوان |
| `title_tag` | SELECT | `h3` | h1 تا h6، div، span، p |
| `show_text` | SWITCHER | yes | حذف توضیح |
| `link_icon` | ICONS | `fas fa-arrow-right` | فلش بعد از عنوانِ مرحله‌هایی که لینک دارند. خالی یعنی بدون فلش |
| `arrow_visibility` | SELECT | `hover` | `hover`: فلش با Hover یا فوکوس ظاهر می‌شود. `always`: همیشه (کلاس `psw-steps--arrow-always`). در صفحه‌های لمسی همیشه دیده می‌شود |

### Content ← Media

| ID | نوع | پیش‌فرض | خروجی |
| --- | --- | --- | --- |
| `show_media` | SWITCHER | خاموش | کلاس `psw-steps--has-media` و ستون تصویر |
| `media_image` | Group Image Size | `large` | اندازه تصویرها (`media_image_size`، و برای Custom ابعاد دلخواه) |
| `media_position` | CHOOSE | `start` | `end` → کلاس `psw-steps--media-end` (تصویر در سمت دیگر) |
| `media_effect` | SELECT | `fade` | `zoom` → کلاس `psw-steps--media-zoom` |
| `media_eager` | SWITCHER | خاموش | تصویر اول با `loading="eager"` و `fetchpriority="high"`. فقط وقتی ویجت بالای صفحه است روشن کنید |

### Content ← Scroll Animation

| ID | نوع | پیش‌فرض | خروجی |
| --- | --- | --- | --- |
| `animation_mode` | SELECT | `pinned` | `data-psw-mode` |
| `step_scroll` ⟷ | SLIDER (vh/px) | 55vh، موبایل 40vh | `--psw-step-scroll` (re-render با `render_type: template`) |
| `header_offset` ⟷ | SLIDER (px) | خالی (0) | `--psw-offset` (re-render) |
| `enter_point` | SLIDER (%) | 80 | `data-psw-enter` |
| `progress_indicator` | SELECT | `none` | `counter`، `bar` یا `both`: المان `.psw-steps__meta` (فقط Pinned) |
| `indicator_position` | SELECT | `top` | `bottom` → کلاس `psw-steps--meta-bottom` |
| `animate_in_editor` | SWITCHER | yes | `data-psw-editor` |

### Content ← Effects

| ID | نوع | پیش‌فرض | خروجی |
| --- | --- | --- | --- |
| `line_scrub` | SWITCHER | خاموش | کلاس `psw-steps--scrub` (شرط: Pinned و خط روشن) |
| `focus_current` | SWITCHER | خاموش | کلاس `psw-steps--focus` (شرط: حالت غیر از None) |
| `title_reveal` | SELECT | `fade` | `mask` → کلاس `psw-steps--mask` (شرط: حالت غیر از None) |
| `hover_effect` | SWITCHER | خاموش | کلاس `psw-steps--hover` (شرط: خط روشن) |

### Style ← Layout / Box

| ID | نوع | پیش‌فرض | خروجی |
| --- | --- | --- | --- |
| `columns` ⟷ | SELECT 1–6 | ۴ / ۲ / ۱ | `grid-template-columns` (وقتی تصویر خاموش است) |
| `media_columns` ⟷ | SELECT 1–6 | ۱ / ۱ / ۱ | `grid-template-columns` (وقتی تصویر روشن است) |
| `item_layout` ⟷ | SELECT | Auto، موبایل Inline | متغیرهای `--psw-item-cols`، `--psw-num-row`، `--psw-content-col`، `--psw-num-margin`، `--psw-item-align` (با `selectors_dictionary`). **Auto** چیزی چاپ نمی‌کند: بدون تصویر Stacked است و با تصویر Inline، تا ستون متن در صفحه پین‌شده جا شود |
| `number_col_width` ⟷ | SLIDER | خالی (44px) | `--psw-num-width` |
| `number_col_gap` ⟷ | SLIDER | خالی (12px) | `--psw-item-col-gap` |
| `content_width` ⟷ | SLIDER | 1240px | `--psw-content-width` (حداکثر عرض لیست و ستون تصویر) |
| `content_align` ⟷ | CHOOSE | center | `margin-inline` روی لیست، نشانگر پیشرفت و چیدمان تصویر |
| `vertical_align` | CHOOSE | middle | `--psw-v-align` (فقط در Pinned) |
| `column_gap` ⟷ | SLIDER | خالی (سیال ۱۴ تا ۱۸px) | `column-gap` |
| `row_gap` ⟷ | SLIDER | خالی (سیال ۲۸ تا ۴۰px؛ با تصویر `clamp(20px, 4vh, 40px)`) | `row-gap` |
| `box_padding` ⟷ | DIMENSIONS | خالی (سیال) | `padding` روی `.psw-steps__sticky` |
| `box_background` | Group Background | — | پس‌زمینه کل ویجت |

### Style ← Step Item

| ID | نوع | خروجی |
| --- | --- | --- |
| `item_padding` ⟷ | DIMENSIONS | `padding` (خالی یعنی مقدار طرح) |
| `item_radius` ⟷ | DIMENSIONS | `border-radius` |
| `item_background` / `item_background_hover` | Group Background | پس‌زمینه Normal و Hover |
| `item_border` | Group Border | حاشیه |
| `item_border_color_hover` | COLOR | رنگ حاشیه در Hover |
| `item_shadow` / `item_shadow_hover` | Group Box Shadow | سایه Normal و Hover |
| `hover_duration` | SLIDER (s/ms) | `--psw-hover-duration` (پیش‌فرض 0.3s) |

### Style ← Top Line

| ID | نوع | پیش‌فرض | خروجی |
| --- | --- | --- | --- |
| `line_thickness` ⟷ | SLIDER | 1px | `--psw-line-height` |
| `line_width` ⟷ | SLIDER (%/px) | 100% | `--psw-line-width` |
| `line_color` | COLOR | `#C4C4C4` | `--psw-line-color` |
| `line_color_hover` | COLOR | — | `--psw-line-color` در Hover |
| `line_track_color` | COLOR | خالی (`rgba(26,26,26,.08)`) | `--psw-track-color`: مسیر کم‌رنگ زیر خطی که همراه اسکرول پر می‌شود (شرط: Line Follows Scroll) |
| `line_accent_color` | COLOR | `#1A1A1A` | `--psw-accent-color`: خط تأکیدی Hover (شرط: Line Fill on Hover) |
| `line_accent_duration` | SLIDER (s/ms) | 0.5s | `--psw-hover-fill-duration` |

### Style ← Number / Title / Description

هر سه همین کنترل‌ها را دارند. `{p}` یکی از `number`، `title` یا `text` است.

| ID | نوع | توضیح |
| --- | --- | --- |
| `{p}_typography` | Group Typography | با پشتیبانی Global Fonts |
| `{p}_text_shadow` | Group Text Shadow | |
| `{p}_color` | COLOR | پیش‌فرض‌ها: شماره `#5A5A5A`، عنوان `#1A1A1A`، توضیح `#444444` |
| `{p}_color_hover` | COLOR | رنگ وقتی ماوس روی کل مرحله است |
| `{p}_align` ⟷ | CHOOSE | Start / Center / End (توضیح Justify هم دارد) |
| `{p}_margin` ⟷ | DIMENSIONS | خالی یعنی مقدار طرح |

### Style ← Link Arrow

| ID | نوع | پیش‌فرض | خروجی |
| --- | --- | --- | --- |
| `arrow_size` ⟷ | SLIDER | خالی (0.8em) | `--psw-arrow-size` |
| `arrow_gap` ⟷ | SLIDER | خالی (0.35em) | `--psw-arrow-gap` |
| `arrow_color` / `arrow_color_hover` | COLOR | رنگ عنوان | `color` فلش، Normal و هنگام Hover روی مرحله |

### Style ← Media

فقط وقتی **Image per Step** روشن است دیده می‌شود.

| ID | نوع | پیش‌فرض | خروجی |
| --- | --- | --- | --- |
| `media_width` ⟷ | SLIDER (%/px) | 42% | `--psw-media-width` (عرض ستون تصویر) |
| `media_gap` ⟷ | SLIDER | خالی (سیال ۲۴ تا ۸۰px) | `--psw-media-gap` |
| `media_valign` | CHOOSE | middle | `--psw-media-align` |
| `media_ratio` ⟷ | SELECT | 4 / 5، موبایل 16 / 9 | `--psw-media-ratio` (`aspect-ratio`) |
| `media_max_height` ⟷ | SLIDER | خالی (70svh، موبایل 32svh) | `--psw-media-max-h` |
| `media_fit` | SELECT | `cover` | `--psw-media-fit` (`object-fit`) |
| `media_bg` | COLOR | خالی (`#F1F0ED` از CSS) | پس‌زمینه کادر تصویر (پیش از بارگذاری) |
| `media_radius` ⟷ | DIMENSIONS | — | `border-radius` |
| `media_border` / `media_shadow` | Group Border / Box Shadow | — | روی کادر تصویر |
| `media_filters` | Group Css Filter | — | روی خود تصویر (مثلاً سیاه‌وسفید) |
| `media_duration` | SLIDER (s/ms) | 0.7s | `--psw-media-duration` (مدت Crossfade؛ zoom دو برابر آن) |

### Style ← Progress Indicator

فقط وقتی **Progress Indicator** روشن است دیده می‌شود.

| ID | نوع | پیش‌فرض | خروجی |
| --- | --- | --- | --- |
| `indicator_spacing` ⟷ | SLIDER | خالی (سیال ۲۰ تا ۳۶px) | `--psw-meta-gap`: فاصله نشانگر تا مراحل |
| `indicator_inner_gap` | SLIDER | — | `gap` بین شمارنده و نوار |
| `counter_typography` | Group Typography | — | فونت شمارنده |
| `counter_color` / `counter_current_color` | COLOR | — | رنگ شمارنده، و رنگ عدد جاری |
| `bar_height` / `bar_width` | SLIDER | 2px / تمام عرض | `--psw-bar-height` / `--psw-bar-width` |
| `bar_track_color` / `bar_color` | COLOR | `#E6E6E6` / `#1A1A1A` | `--psw-bar-track` / `--psw-bar-color` |
| `bar_radius` | SLIDER | 0 | `--psw-bar-radius` |

### Style ← Animation

| ID | نوع | پیش‌فرض | خروجی |
| --- | --- | --- | --- |
| `line_duration` | SLIDER (s/ms) | 0.7s | `--psw-line-duration` |
| `reveal_duration` | SLIDER (s/ms) | 0.6s | `--psw-reveal-duration` |
| `delay_base` | SLIDER (s/ms) | 0.15s | `--psw-delay-base` (تأخیر شماره) |
| `delay_step` | SLIDER (s/ms) | 0.1s | `--psw-delay-step` (فاصله تأخیر عنوان و توضیح) |
| `reveal_distance` ⟷ | SLIDER (px) | 20px، موبایل 12px | `--psw-distance` |
| `reveal_easing` | SELECT | `cubic-bezier(0.22, 0.61, 0.36, 1)` | `--psw-ease` |
| `dim_opacity` | SLIDER (0–1) | 0.35 | `--psw-dim-opacity`: میزان کم‌رنگ‌شدن مراحل قبلی (شرط: Highlight Current Step) |

---

## خروجی HTML

خروجی پیش‌فرض (همه افکت‌ها خاموش):

```html
<div class="psw-steps"
     data-psw-steps="1"
     data-psw-mode="pinned"        <!-- pinned | reveal | none -->
     data-psw-enter="0.8"          <!-- نقطه شروع، کسری از ارتفاع صفحه -->
     data-psw-editor="yes"         <!-- انیمیشن در ویرایشگر -->
     style="--psw-steps: 4;">
  <div class="psw-steps__sticky">
    <ol class="psw-steps__list" role="list">
      <li class="psw-steps__item elementor-repeater-item-{id}">
        <span class="psw-steps__line" aria-hidden="true"></span>
        <span class="psw-steps__number" aria-hidden="true">01</span>
        <h3 class="psw-steps__title">
          <span class="psw-steps__title-inner"><span class="psw-steps__title-text">Discover</span></span>
        </h3>
        <p class="psw-steps__text">Discuss goals, site, budget and expectations.</p>
      </li>
      …
    </ol>
  </div>
</div>
```

با تصویر، نشانگر پیشرفت و لینک، ساختار `.psw-steps__sticky` این‌طور می‌شود:

```html
<div class="psw-steps__sticky">
  <div class="psw-steps__layout">
    <div class="psw-steps__media">
      <figure class="psw-steps__media-item elementor-repeater-item-{id} is-active" data-psw-index="0">
        <img class="psw-steps__img" src="…" alt="…" loading="lazy" …>
      </figure>
      …
    </div>
    <div class="psw-steps__content">
      <div class="psw-steps__meta" aria-hidden="true">
        <span class="psw-steps__counter" data-psw-pad="1">
          <span class="psw-steps__counter-current">01</span><span class="psw-steps__counter-sep">/</span><span class="psw-steps__counter-total">04</span>
        </span>
        <span class="psw-steps__bar"><span class="psw-steps__bar-fill"></span></span>
      </div>
      <ol class="psw-steps__list" role="list">
        <li class="psw-steps__item …">
          …
          <h3 class="psw-steps__title">
            <a class="psw-steps__title-inner psw-steps__link" href="…">
              <span class="psw-steps__title-text">Discover</span>
              <span class="psw-steps__arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
            </a>
          </h3>
          …
        </li>
      </ol>
    </div>
  </div>
</div>
```

| کلاس | نقش |
| --- | --- |
| `.psw-steps` | ریشه ویجت. در حالت Pinned ارتفاعش بلند می‌شود |
| `.psw-steps__sticky` | کادر داخلی که در حالت Pinned ثابت می‌ماند |
| `.psw-steps__layout` / `__media` / `__content` | گرید دو ستونه تصویر و متن (فقط با Image per Step) |
| `.psw-steps__media-item` / `__img` | یک تصویر برای هر مرحله، روی هم |
| `.psw-steps__meta` / `__counter` / `__bar` | نشانگر پیشرفت. فقط در حالت `is-pinned` نمایش داده می‌شود |
| `.psw-steps__list` | گرید مراحل |
| `.psw-steps__item` | یک مرحله |
| `.psw-steps__line` | خط بالایی: `::before` خط اصلی، `::after` خط تأکیدی Hover، و پس‌زمینه خودش مسیر افکت «خط همراه اسکرول» |
| `.psw-steps__number` / `__title` / `__text` | شماره، عنوان و توضیح |
| `.psw-steps__title-inner` | لایه‌ای که در افکت ماسک بالا می‌آید. اگر لینک باشد همان `<a>` است |
| `.psw-steps__link` | لینک. با `::after` کل مرحله را قابل کلیک می‌کند |
| `.psw-steps__arrow` | فلش لینک |
| `.is-enhanced` | JS فعال است و حالت پنهان اولیه اعمال می‌شود |
| `.is-pinned` | حالت Pinned فعال است |
| `.is-complete` | همه مراحل آشکار شده‌اند (برجسته‌سازی برداشته می‌شود) |
| `.is-measuring` | لحظه‌ای که JS ارتفاع را اندازه می‌گیرد (نشانگر پیشرفت در اندازه حساب شود) |
| `.is-visible` | این مرحله آشکار شده |
| `.is-current` | آخرین مرحله آشکارشده |
| `.is-active` | تصویری که الان دیده می‌شود |
| `.is-near` | تصویر همسایه (قبلی/بعدی) یا تصویری که در حال محو شدن است: رندر می‌شود ولی دیده نمی‌شود، تا از قبل دانلود شود. تصویرهای دیگر `display: none` هستند |
| `.is-ready` | JS حالت را انتخاب کرده؛ فضای رزرو‌شده پیش از JS (پایین) دیگر اعمال نمی‌شود |

> شماره `aria-hidden` است، چون `<ol>` خودش ترتیب را به صفحه‌خوان اعلام می‌کند. `role="list"` هم گذاشته شده چون Safari لیستی را که `list-style: none` دارد، لیست حساب نمی‌کند.

---

## CSS: `process-steps.css`

### متغیرهای CSS

| متغیر | پیش‌فرض | کاربرد |
| --- | --- | --- |
| `--psw-steps` | 4 | تعداد مراحل (از HTML) |
| `--psw-step-scroll` | 55vh (موبایل 40vh) | مقدار اسکرول برای هر مرحله |
| `--psw-offset` | 0px | ارتفاع هدر ثابت |
| `--psw-v-align` | center | جای عمودی محتوا در حالت Pinned |
| `--psw-ease` | cubic-bezier(0.22, 0.61, 0.36, 1) | منحنی حرکت |
| `--psw-line-duration` | 0.7s | مدت کشیده‌شدن خط |
| `--psw-reveal-duration` | 0.6s | مدت ظاهرشدن محتوا |
| `--psw-delay-base` / `--psw-delay-step` | 0.15s / 0.1s | تأخیر شماره، و فاصله تأخیر عنوان و توضیح |
| `--psw-distance` | 20px (موبایل 12px) | فاصله لغزش به بالا |
| `--psw-hover-duration` | 0.3s | مدت transition های Hover |
| `--psw-line-color` / `--psw-line-height` / `--psw-line-width` | #c4c4c4 / 1px / 100% | خط بالایی |
| `--psw-item-cols`, `--psw-num-row`, `--psw-content-col`, `--psw-num-margin`, `--psw-item-align` | چیدمان Stacked | چیدمان داخل هر مرحله (از کنترل `item_layout`) |
| `--psw-num-width` / `--psw-item-col-gap` | 44px / 12px | ستون شماره در چیدمان Inline |
| `--psw-content-width` | 1240px | حداکثر عرض لیست و چیدمان تصویر |
| `--psw-track-color` | transparent (با افکت scrub: `rgba(26,26,26,.08)`) | مسیر زیر خط |
| `--psw-accent-color` / `--psw-hover-fill-duration` | #1a1a1a / 0.5s | خط تأکیدی Hover |
| `--psw-arrow-size` / `--psw-arrow-gap` | 0.8em / 0.35em | فلش لینک |
| `--psw-media-width` / `--psw-media-gap` | 42% / سیال ۲۴ تا ۸۰px | ستون تصویر |
| `--psw-media-ratio` / `--psw-media-max-h` | 4 / 5 و 70svh (موبایل 16 / 9 و 32svh) | ابعاد کادر تصویر |
| `--psw-media-fit` / `--psw-media-align` / `--psw-media-duration` | cover / center / 0.7s | تصویر |
| `--psw-meta-gap` | سیال ۲۰ تا ۳۶px | فاصله نشانگر پیشرفت تا مراحل |
| `--psw-bar-height` / `--psw-bar-width` / `--psw-bar-radius` | 2px / تمام عرض / 0 | نوار پیشرفت |
| `--psw-bar-track` / `--psw-bar-color` | #e6e6e6 / #1a1a1a | رنگ‌های نوار |
| `--psw-dim-opacity` | 0.35 | شفافیت مراحل قبلی در افکت برجسته‌سازی |
| `--psw-progress` | 0 (از JS) | پیشرفت کل اسکرول، 0 تا 1. نوار با `scaleX` آن پر می‌شود |
| `--psw-fill` | 1 (از JS، روی هر مرحله) | پرشدگی خط هر مرحله در افکت scrub، 0 تا 1 |

### ارتفاع در حالت Pinned

```
ارتفاع ویجت = (100svh − offset) + تعداد مراحل × step-scroll
```

کادر `.psw-steps__sticky` با `position: sticky` و ارتفاع `100svh − offset` ثابت می‌ماند و ویجت زیر آن اسکرول می‌شود. `100vh` برای مرورگرهای قدیمی‌تر به‌عنوان fallback آمده است.

### چیدمان Stacked و Inline

هر `.psw-steps__item` یک گرید است. ستون‌ها و جای شماره، عنوان و توضیح با متغیرها تعیین می‌شوند، پس کنترل `item_layout` می‌تواند در هر breakpoint المنتور چیدمان را عوض کند:

- **Stacked:** یک ستون؛ شماره بالای عنوان.
- **Inline:** ستون اول شماره (`grid-row: 1 / span 2`) و ستون دوم عنوان و توضیح.
- **Auto** (پیش‌فرض دسکتاپ و تبلت): کنترل چیزی چاپ نمی‌کند. فایل CSS بدون تصویر Stacked است، و داخل `.psw-steps--has-media` متغیرهای Inline را می‌گذارد. با تصویر، هر ۴ مرحله زیر هم در یک ستون‌اند و Inline ارتفاع را آن‌قدر کم می‌کند که روی لپ‌تاپ‌های معمولی (حدود ۷۶۸px) هم پین بماند. انتخاب صریح Stacked یا Inline در کنترل همیشه اولویت دارد.

`align-content: start` جلوی فاصله‌افتادن بین ردیف‌ها را می‌گیرد، وقتی مرحله کناری بلندتر است.

### ترتیب اولویت (specificity)

- **CSS فایل:** قوانین دو کلاسی‌اند (مثلاً `.psw-steps .psw-steps__title`، 0,2,0). پس از استایل تیتر Kit المنتور (`.elementor-kit-5 h3`، 0,1,1) قوی‌ترند.
- **کنترل‌های ویجت:** با `{{WRAPPER}}` حدود 0,4,0 هستند و همیشه بر CSS فایل غلبه می‌کنند، فارغ از ترتیب بارگذاری.

### وضعیت‌های انیمیشن

حالت پنهان فقط زیر `.is-enhanced` تعریف شده. اگر JS اجرا نشود، همه مراحل عادی دیده می‌شوند.

**پیش از اجرای JS (جلوگیری از CLS):** وقتی JS حالت Pinned را روشن می‌کند، ارتفاع ویجت زیاد می‌شود و محتوای زیرش پایین می‌رود. برای همین، در `@media (scripting: enabled)` و `prefers-reduced-motion: no-preference`، تا وقتی `.is-ready` نیامده:

- `data-psw-mode="pinned"` در دسکتاپ (≥1025px): ارتفاع، جعبه sticky و نشانگر پیشرفت از اولین رندر مثل Pinned هستند. اگر JS در نهایت Reveal را انتخاب کند، ارتفاع اضافه زیر صفحه حذف می‌شود که جابه‌جایی قابل‌دیدی نیست. در تبلت و موبایل رزرو نمی‌شود، چون آنجا معمولاً Reveal انتخاب می‌شود.
- `data-psw-mode="reveal"`: ستون تصویر از ابتدا sticky و بالاچین است.
- در ویرایشگر المنتور (`.elementor-editor-active`) و در مرورگرهایی که `scripting` را نمی‌شناسند، رفتار مثل قبل است.

- **خط:** `scaleX(0) → scaleX(1)`.
- **محتوا:** `opacity: 0` و `translateY(var(--psw-distance))` به حالت عادی.
- **تأخیرها:** فقط روی opacity و transform اعمال می‌شوند (`transition-delay: base, base, 0s`)، پس تغییر رنگ Hover فوری می‌ماند.

**افکت‌ها** (هر کدام فقط زیر کلاس modifier خودش):

- **`--scrub`:** خط به‌جای انیمیشن یک‌باره، `scaleX(var(--psw-fill))` می‌گیرد و JS در هر فریم `--psw-fill` را تنظیم می‌کند. transition کوتاه (0.15s، linear) فقط پرش‌های چرخ ماوس را نرم می‌کند.
- **`--focus`:** مرحله‌ای که `is-visible` دارد ولی `is-current` نیست، و ماوس یا فوکوس رویش نیست، `opacity: var(--psw-dim-opacity)` می‌گیرد. با `is-complete` همه دوباره کامل دیده می‌شوند.
- **`--mask`:** عنوان `overflow: hidden` دارد و `.psw-steps__title-inner` از `translateY(110%)` بالا می‌آید.
- **`--hover`:** `::after` خط با `scaleX(0 → 1)` روی `:hover` و `:focus-within` پر می‌شود.
- **فلش لینک:** پنهان با `opacity: 0` و `translateX(-4px)`، و ظاهر با Hover یا فوکوس. `--arrow-always` و `@media (hover: none)` آن را همیشه نشان می‌دهند. در RTL فلش با `scaleX(-1)` برعکس می‌شود.
- **تصویر:** همه تصویرها روی هم‌اند و فقط `is-active` با `opacity: 1` دیده می‌شود (Crossfade). `--media-zoom` تصویر جدید را از `scale(1.06)` به اندازه عادی می‌برد. در حالت Reveal (یا وقتی Pinned جا نشد و Reveal شد) ستون تصویر `position: sticky` می‌گیرد، تا هنگام اسکرول مراحل زیر هدر بماند و عوض‌شدنش دیده شود. فقط `is-active` و `is-near` رندر می‌شوند؛ تصویری که مستقیم از `display: none` فعال شود (اسکرول سریع) با `@starting-style` باز هم محو-ظاهر می‌شود.

### Breakpoint ها

- **≤1024px:** ۲ ستون، فاصله ستون 24px و ردیف 32px. با تصویر: ۱ ستون.
- **≤767px:** ۱ ستون؛ فونت شماره 22px و عنوان 17px؛ فاصله ردیف 22px. با تصویر: تصویر بالای مراحل با نسبت 16 / 9 و حداکثر 32svh.
- **`prefers-reduced-motion: reduce`:** همه transition ها خاموش.

> کنترل‌ها از breakpoint های سفارشی المنتور پیروی می‌کنند. ولی پیش‌فرض‌های داخل همین فایل CSS روی 1024 و 767 ثابت‌اند.

---

## JavaScript: `process-steps.js`

اسکریپت در یک IIFE با `'use strict'` نوشته شده، بدون وابستگی، و در فوتر با `defer` بارگذاری می‌شود.

### ثابت‌ها و وضعیت سراسری

| نام | کار |
| --- | --- |
| `ROOT_SELECTOR` | `[data-psw-steps]` |
| `HOOK` | `frontend/element_ready/psw-process-steps.default` |
| `TOOLBAR_TOLERANCE` | 120px: تغییر ارتفاع کمتر از این (نوار ابزار موبایل) حالت را دوباره محاسبه نمی‌کند |
| `instances` | آرایه همه نمونه‌های فعال |
| `reduceMotion` | `matchMedia('(prefers-reduced-motion: reduce)')` |

### توابع کمکی

| تابع | کار |
| --- | --- |
| `viewportHeight()` | ارتفاع واقعی صفحه: کمینه `innerHeight` و `clientHeight` |
| `isEditor()` | آیا داخل ویرایشگر المنتور هستیم؟ (کلاس `elementor-editor-active` یا `elementorFrontend.isEditMode()`) |
| `isConnected( el )` | آیا المان هنوز در DOM است؟ (با fallback برای مرورگرهای قدیمی) |

### کلاس `Steps` (یک نمونه برای هر ویجت)

| متد | کار |
| --- | --- |
| `Steps( root )` | المان‌ها (مراحل، تصویرها، شمارنده) و `data-*` را می‌خواند، `--psw-steps` را تنظیم و حالت اولیه را انتخاب می‌کند. اینکه افکت scrub یا نوار پیشرفت روشن است را از کلاس‌ها و HTML می‌فهمد |
| `isValid()` | آیا sticky، لیست و حداقل یک مرحله وجود دارد؟ |
| `readOffset()` | مقدار `--psw-offset` را از CSS می‌خواند، پس کنترل واکنش‌گرای آفست هدر مستقیم اثر دارد |
| `contentHeight()` | ارتفاع همه فرزندان sticky (مراحل، ستون تصویر، نشانگر پیشرفت) به‌اضافه padding. هنگام اندازه‌گیری کلاس `is-measuring` را موقتاً می‌گذارد تا نشانگر (که فقط در Pinned دیده می‌شود) هم حساب شود |
| `fitsViewport()` | آیا `contentHeight()` در `ارتفاع صفحه − offset` جا می‌شود؟ |
| `pickMode()` | حالت نهایی را انتخاب می‌کند (ترتیب در جدول بعد) |
| `setVisible( count )` | به `count` مرحله اول کلاس `is-visible` می‌دهد و از بقیه برمی‌دارد |
| `setCurrent( current, complete, progress )` | `is-current` روی مرحله جاری، `is-complete` روی ریشه، `--psw-progress`، متن شمارنده (با همان فرمت شماره‌ها)، و تصویر فعال |
| `setMedia( current )` | تصویر مرحله جاری را `is-active` می‌کند. اگر آن مرحله تصویر ندارد، تصویر نزدیک‌ترین مرحله قبلی. تصویرهای همسایه و تصویر فعال قبلی `is-near` می‌گیرند. اگر تصویر فعال عوض نشده باشد، به DOM دست نمی‌زند |
| `update()` | فقط در حالت Pinned: پیشرفت اسکرول را حساب می‌کند، مراحل آشکار و `--psw-fill` هر مرحله را تنظیم می‌کند، و `setCurrent()` را صدا می‌زند |
| `observe()` | حالت Reveal: یک `IntersectionObserver` با `rootMargin: -12%` پایین. هر مرحله یک بار آشکار و بعد unobserve می‌شود. مرحله جاری بزرگ‌ترین مرحله آشکارشده است. بدون IO همه مراحل نمایش داده می‌شوند |
| `teardown()` | کلاس‌های `is-pinned` و `is-complete` و `--psw-fill` ها را برمی‌دارد و Observer را قطع می‌کند |
| `setMode( next )` | بین `pinned`، `reveal` و `static` جابه‌جا می‌کند و کلاس‌ها را تنظیم می‌کند |
| `refresh()` | `setMode( pickMode() )` |
| `destroy()` | همه‌چیز را پاک می‌کند و مراحل را نمایان می‌گذارد |

**ترتیب تصمیم در `pickMode()`:**

| شرط | حالت |
| --- | --- |
| `data-psw-mode="none"` | `static` |
| کاربر reduced-motion خواسته | `static` |
| داخل ویرایشگر و `data-psw-editor` برابر `no` | `static` |
| `data-psw-mode="reveal"` | `reveal` |
| حالت Pinned و لیست در صفحه جا می‌شود | `pinned` |
| حالت Pinned و لیست جا نمی‌شود | `reveal` |

**فرمول `update()`:**

```
اگر بالای ویجت پایین‌تر از (ارتفاع صفحه × enter) است → ۰ مرحله
progress = (offset − rect.top) / (ارتفاع ویجت − ارتفاع sticky)     ∈ [0, 1]
مراحل آشکار = min( 1 + floor(progress × total), total )
مرحله جاری  = مراحل آشکار − 1
complete    = همه آشکار و progress ≥ 0.999
--psw-fill  = clamp( progress × total − i, 0, 1 )                     برای مرحله i (فقط با scrub)
```

مرحله اول به‌محض ورود آشکار می‌شود. آخرین بخش اسکرول یک مکث کوتاه با همه مراحل است، قبل از آزادشدن پین.

`update()` در هر فریم یک کلید وضعیت می‌سازد (تعداد، complete، و اگر scrub یا نوار روشن باشد خود progress) و اگر با فریم قبل یکی باشد هیچ تغییری در DOM نمی‌دهد. پس بدون افکت‌های پیوسته، اسکرول عادی هزینه‌ای ندارد.

### شنونده‌های مشترک

برای همه نمونه‌ها فقط **یک** مجموعه شنونده روی `window` ثبت می‌شود:

| تابع | کار |
| --- | --- |
| `prune()` | نمونه‌هایی را که المانشان از DOM حذف شده (re-render در ویرایشگر) destroy و از لیست حذف می‌کند |
| `forEachInstance( method )` | اول `prune()`، بعد اجرای متد روی همه نمونه‌ها |
| `onScroll()` / `onFrame()` | throttle با `requestAnimationFrame`: حداکثر یک `update` در هر فریم |
| `onResize()` | `update` فوری؛ بعد از 150ms اگر عرض یا ارتفاع به‌اندازه کافی تغییر کرده، `refresh` همه |
| `refreshAll()` | `refresh` همه نمونه‌ها |
| `listen()` | یک بار ثبت می‌کند: scroll (passive)، resize، orientationchange، `load` پنجره (بعد از بارگذاری تصویرها)، تغییر reduced-motion و `document.fonts.ready` (چون وب‌فونت ارتفاع متن را عوض می‌کند) |

### راه‌اندازی

| تابع | کار |
| --- | --- |
| `initRoot( root )` | اگر روی این المان نمونه‌ای نیست (`root.__pswSteps`)، یکی می‌سازد. تکرار آن بی‌خطر است |
| `initWithin( scope )` | همه `[data-psw-steps]` داخل یک المان را راه‌اندازی می‌کند |
| `hookElementor()` | `initWithin( $scope[0] )` را به `elementorFrontend.hooks.addAction( HOOK )` وصل می‌کند. فقط یک بار |
| `initAll()` | fallback: همه ویجت‌های موجود صفحه را در `DOMContentLoaded` راه‌اندازی می‌کند |

**ترتیب اجرا:**

1. اگر `elementorFrontend` از قبل آماده است، `hookElementor()` فوری اجرا می‌شود.
2. در غیر این صورت به رویداد `elementor/frontend/init` گوش داده می‌شود. این رویداد jQuery است، پس فقط برای شنیدن آن از `window.jQuery` (در صورت وجود) استفاده می‌شود و jQuery وابستگی اسکریپت نیست.
3. `initAll()` ویجت‌هایی را که قبل از آماده‌شدن هوک در صفحه بوده‌اند پوشش می‌دهد.

در ویرایشگر، هر بار که ویجت دوباره render می‌شود، المنتور `element_ready` را صدا می‌زند. نمونه جدید ساخته می‌شود و نمونه قدیمی در `prune()` بعدی پاک می‌شود.

---

## هوک‌های استفاده‌شده

| هوک | نوع | کجا |
| --- | --- | --- |
| `plugins_loaded` | WP action | بررسی سازگاری |
| `init` | WP action | بارگذاری ترجمه |
| `admin_notices` | WP action | پیام خطای سازگاری |
| `elementor/loaded` | Elementor (با `did_action`) | آیا المنتور فعال است؟ |
| `elementor/init` | Elementor action | شروع ثبت‌ها |
| `elementor/elements/categories_registered` | Elementor action | ثبت دسته |
| `elementor/frontend/after_register_styles` | Elementor action | ثبت CSS |
| `elementor/frontend/after_register_scripts` | Elementor action | ثبت JS |
| `elementor/widgets/register` | Elementor action | ثبت ویجت |
| `elementor/frontend/init` | رویداد JS | اتصال به هوک‌های فرانت المنتور |
| `frontend/element_ready/psw-process-steps.default` | هوک JS المنتور | راه‌اندازی هر نمونه |

---

## امنیت، دسترس‌پذیری، RTL و کارایی

**امنیت**

- همه خروجی‌ها escape می‌شوند: `esc_html`، `esc_attr`، `esc_url`، `wp_kses_post`. ویژگی‌ها با `add_render_attribute()` و `print_render_attribute_string()` ساخته می‌شوند.
- تگ عنوان با `Utils::validate_html_tag()` و حالت انیمیشن با لیست مجاز اعتبارسنجی می‌شوند.
- لینک فعال‌سازی و نصب المنتور در پیام پیشخوان nonce دارد.
- لینک مراحل با `add_link_attributes()` ساخته می‌شود، پس `esc_url`، `target="_blank"`، `rel="nofollow"` و Custom Attributes همان رفتار استاندارد المنتور را دارند.
- HTML تصویر با `wp_get_attachment_image()` یا با `esc_url` و `esc_attr` ساخته می‌شود.
- همه فایل‌های PHP با `ABSPATH` از دسترسی مستقیم محافظت می‌شوند.

**دسترس‌پذیری**

- `<ol>` معنایی، `role="list"` و شماره `aria-hidden`.
- بدون JS یا با reduced-motion همه محتوا دیده می‌شود.
- رنگ‌های پیش‌فرض روی زمینه سفید کنتراست کافی دارند.
- لینک فقط روی عنوان است (متن لینک = عنوان مرحله)؛ کل مرحله فقط با `::after` قابل کلیک می‌شود، پس صفحه‌خوان یک لینک ساده می‌شنود. فوکوس کیبورد یک outline دور کل مرحله نشان می‌دهد و افکت Hover و فلش با `:focus-within` هم فعال می‌شوند.
- فلش، خط‌ها، شمارنده و نوار پیشرفت `aria-hidden` هستند.
- هر تصویر متن alt دارد (فیلد Alt، alt کتابخانه، یا عنوان مرحله).
- در افکت برجسته‌سازی، مرحله‌ای که ماوس یا فوکوس رویش است کم‌رنگ نمی‌شود.

**RTL**

- برای فاصله‌ها از property های منطقی استفاده شده (`padding-inline-end`، `margin-inline`، `padding-block-start`، `inset-inline-start`).
- جهت کشیده‌شدن خط، خط تأکیدی Hover، خط همراه اسکرول و نوار پیشرفت در RTL از راست است (`[dir="rtl"]` و `.rtl`). فلش لینک هم برعکس می‌شود.
- جای ستون تصویر با Start/End تعیین می‌شود، پس در RTL خودکار جابه‌جا می‌شود.
- گزینه‌های تراز به‌صورت Start/End تعریف شده‌اند.

**کارایی**

- asset ها فقط در صفحاتی بارگذاری می‌شوند که ویجت را دارند.
- اسکریپت `defer` است.
- یک شنونده اسکرول برای همه نمونه‌ها، با throttle روی rAF.
- انیمیشن فقط با `transform` و `opacity` انجام می‌شود، پس layout دوباره محاسبه نمی‌شود.
- تصویرها lazy بارگذاری می‌شوند، با `srcset` و ابعاد مشخص (بدون پرش صفحه). `sizes` از عرض ستون تصویر ساخته می‌شود، پس فایل بزرگ‌تر از لازم دانلود نمی‌شود. فقط تصویر فعال و همسایه‌هایش رندر می‌شوند، پس همه تصویرها با هم دانلود نمی‌شوند.
- پیش از اجرای JS فضای حالت Pinned رزرو می‌شود (بخش «وضعیت‌های انیمیشن»)، پس روشن‌شدن پین CLS ایجاد نمی‌کند. برای ویجت بالای صفحه، **Load First Image Immediately** تصویر اول را با `fetchpriority="high"` می‌آورد (بهتر برای LCP).
- `is_dynamic_content()` برابر `false` است، پس خروجی قابل cache است.

---

## زبان و ترجمه

زبان پلاگین خودکار از زبان وردپرس پیروی می‌کند و تنظیم جداگانه‌ای ندارد:

| زبان وردپرس | زبان پلاگین |
| --- | --- |
| فارسی (`fa_IR`) | فارسی |
| زبان فارسی دیگر (مثل `fa_AF`) | فارسی (فایل `fa_IR` به‌عنوان fallback) |
| هر زبان دیگر | انگلیسی |

**«زبان وردپرس» دقیقاً کدام است؟** پلاگین از `determine_locale()` استفاده می‌کند، یعنی همان زبانی که خود وردپرس نمایش می‌دهد:

- در **پیشخوان و ویرایشگر المنتور**: زبان پروفایل کاربر (پیشخوان ← کاربران ← پروفایل ← زبان). اگر روی «پیش‌فرض سایت» باشد، زبان سایت.
- در **صفحات سایت**: زبان سایت (تنظیمات ← عمومی ← زبان سایت).

یعنی اگر زبان سایت فارسی باشد ولی کاربری پروفایلش را انگلیسی کرده باشد، پنل ویجت برای او انگلیسی است، هماهنگ با بقیه پیشخوانش.

**چه چیزهایی ترجمه می‌شوند (185 عبارت):**

- نام و توضیح پلاگین در صفحه افزونه‌ها، و پیام‌های خطای پیشخوان.
- نام ویجت (`مراحل فرایند`) و نام دسته (`ویجت‌های PSW`).
- همه برچسب‌ها، گزینه‌ها و توضیحات کنترل‌ها در هر دو تب Content و Style.
- **محتوای پیش‌فرض** مراحل (کشف، تعریف، توسعه، تحویل و توضیحاتشان) و پیش‌فرض آیتم جدید Repeater. این متن‌ها فقط وقتی ویجت تازه به صفحه اضافه می‌شود به زبان فعلی پر می‌شوند. محتوایی که قبلاً ذخیره شده با تغییر زبان عوض نمی‌شود.

برچسب‌های گروه‌کنترل‌های خود المنتور (مثل Typography، Border، Box Shadow) را ترجمه خود المنتور مدیریت می‌کند.

**ترتیب جست‌وجوی فایل ترجمه:**

1. `wp-content/languages/plugins/psw-widgets-{locale}.mo`: اگر وجود داشته باشد اولویت دارد. برای جایگزین‌کردن ترجمه بدون دست‌زدن به پلاگین مفید است، چون با به‌روزرسانی پلاگین پاک نمی‌شود.
2. `psw-widgets/languages/psw-widgets-{locale}.mo`: فایل همراه پلاگین.
3. اگر زبان با `fa` شروع شود و هیچ‌کدام پیدا نشد: `psw-widgets-fa_IR.mo`.

**ویرایش ترجمه فارسی:** فایل `languages/psw-widgets-fa_IR.po` را در [Poedit](https://poedit.net/) باز کنید، ویرایش و ذخیره کنید. Poedit فایل `.mo` را خودش دوباره می‌سازد. عمداً فایل `.l10n.php` (فرمت جدید وردپرس 6.5+) همراه پلاگین نیست: اگر بود، وردپرس آن را به `.mo` ترجیح می‌داد و بعد از ویرایش با Poedit ترجمه قدیمی نمایش داده می‌شد.

**افزودن زبان جدید:** فایل `languages/psw-widgets.pot` را در Poedit باز کنید («ایجاد ترجمه جدید»)، زبان را انتخاب کنید و فایل‌ها را با نام `psw-widgets-{locale}.po/.mo` (مثلاً `psw-widgets-de_DE.mo`) در همان پوشه ذخیره کنید.

**افزودن عبارت جدید به کد:** همیشه با text domain `psw-widgets` بنویسید، مثل `esc_html__( 'Text', 'psw-widgets' )`. بعد `.pot` را دوباره بسازید (مثلاً با `wp i18n make-pot . languages/psw-widgets.pot`) و در Poedit با «Update from POT file» ترجمه فارسی را به‌روز کنید.

---

## افزودن ویجت جدید به همین پلاگین

1. فایل `widgets/class-{name}.php` را بسازید، با namespace `PSW_Widgets\Widgets` و کلاسی که از `Widget_Base` ارث می‌برد. `get_name()` را `psw-{name}` بگذارید و `get_categories()` را `['psw-widgets']`.
2. CSS و JS را در `assets/css/{name}.css` و `assets/js/{name}.js` بگذارید. در `register_styles()` و `register_scripts()` فایل اصلی، با handle `psw-{name}` ثبتشان کنید.
3. در `Plugin::register_widgets()` اضافه کنید:

   ```php
   require_once PSW_WIDGETS_PATH . 'widgets/class-{name}.php';
   $widgets_manager->register( new Widgets\{Class_Name}() );
   ```

4. قوانین همین ویجت را رعایت کنید: تنظیمات فقط در `render()` خوانده شوند، `has_widget_inner_wrapper()` و `is_dynamic_content()` مقدار ثابت برگردانند، و `content_template()` با `render()` یکسان باشد.

---

## عیب‌یابی

| مشکل | علت و راه‌حل |
| --- | --- |
| بخش پین نمی‌شود و فقط مراحل ظاهر می‌شوند | یا لیست در ارتفاع صفحه جا نمی‌شود (رفتار عمدی است)، یا یکی از والدها (Section/Container) `overflow: hidden` یا `overflow: auto` دارد که `position: sticky` را از کار می‌اندازد. overflow والد را روی Default بگذارید |
| زیر هدر سایت پنهان می‌شود | ارتفاع هدر را در **Sticky Header Offset** وارد کنید (برای هر breakpoint جدا) |
| در ویرایشگر مراحل پنهان‌اند | اسکرول کنید، یا **Animate in Editor** را خاموش کنید |
| هیچ انیمیشنی اجرا نمی‌شود | تنظیم «کاهش حرکت» سیستم‌عامل را بررسی کنید (`prefers-reduced-motion`). در این حالت انیمیشن عمداً خاموش است |
| اسکریپت اجرا نمی‌شود | افزونه‌های بهینه‌سازی که JS را «delay» یا ترکیب می‌کنند ممکن است ترتیب اجرا را عوض کنند. `process-steps.js` را از delay مستثنا کنید |
| تیترها فونت قالب را گرفته‌اند | فونت را از Style ← Title ← Typography انتخاب کنید. کنترل‌ها همیشه اولویت دارند |
| با روشن‌کردن تصویر، بخش دیگر پین نمی‌شود | مراحل و تصویر روی هم از ارتفاع صفحه بلندترند (معمولاً در موبایل، یا با ۵ مرحله یا بیشتر). ویجت عمداً به Reveal می‌رود و تصویر به‌صورت sticky بالای صفحه می‌ماند. برای پین‌ماندن: **Step Layout** را روی Auto یا Inline بگذارید، **Max Height** تصویر یا **Row Gap** را کم کنید، یا تعداد مراحل را کمتر کنید |
| فلش لینک دیده نمی‌شود | فلش فقط برای مرحله‌ای است که فیلد **Link** دارد. اگر آیکون Font Awesome در سایت غیرفعال شده، یک SVG در **Link Arrow ← Icon** آپلود کنید |
| نشانگر پیشرفت دیده نمی‌شود | فقط در حالت Pinned و وقتی بخش واقعاً پین شده نمایش داده می‌شود |
| خط همراه اسکرول در پنل نیست | فقط در حالت Pinned و وقتی **Top Line** روشن است در دسترس است |

---

## دمو

فایل `index.html` در پوشه بالایی پروژه، **خارج از پلاگین**، قرار دارد. همان CSS و JS واقعی پلاگین را از `psw-widgets/assets/` بارگذاری می‌کند و HTML را با همان ساختار `render()` می‌سازد. برای اجرا کافی است آن را در مرورگر باز کنید؛ سرور لازم نیست.

دمو شامل این بخش‌هاست:

- **Demo 1 — Pinned:** طرح اصلی با هدر ثابت 64px، به‌همراه پنل کنترل زنده (دکمه **Controls** پایین صفحه): Mode، تعداد ستون، چیدمان، فاصله اسکرول، فرمت شماره، نمایش خط و شماره، هر شش افکت، نشانگر پیشرفت، و تصویر برای هر مرحله با جای ستون و zoom.
- **Demo 2 — All effects:** همه افکت‌ها با هم: تصویر برای هر مرحله (Crossfade + zoom)، خط همراه اسکرول، برجسته‌کردن مرحله جاری، عنوان از پشت ماسک، شمارنده + نوار پیشرفت، و Hover با لینک و فلش.
- **Demo 3 — Reveal:** ۶ مرحله در ۳ ستون با رنگ و خط سفارشی.
- **Demo 4 — RTL:** نسخه فارسی راست‌به‌چپ با شماره‌های دلخواه (Custom Number)، خط همراه اسکرول، برجسته‌سازی، ماسک و نشانگر پیشرفت.

تصویرهای دمو SVG های انتزاعی داخل خود فایل‌اند (data URI) و فلش لینک یک SVG ساده است. در وردپرس فلش از کنترل **Link Arrow ← Icon** می‌آید.

در دمو، `window.elementorFrontend.hooks` شبیه‌سازی شده تا re-render ها دقیقاً مثل ویرایشگر المنتور از مسیر `element_ready` اجرا شوند. قوانین `<style id="psw-demo-generated">` هم همان CSS ای است که المنتور از روی کنترل‌ها تولید می‌کند.

---

## تاریخچه نسخه‌ها

### 1.1.1

**کارایی** (ظاهر و تنظیمات بدون تغییر):

- `sizes` تصویرهای مراحل از روی **Image Column Width** و **Content Max Width** ساخته می‌شود (`get_media_sizes_attr()`)، نه از عرض فایل. در دسکتاپ (به‌ویژه نمایشگرهای غیر Retina) فایل کوچک‌تری از srcset انتخاب می‌شود.
- فقط تصویر فعال و همسایه‌هایش رندر می‌شوند (کلاس جدید `is-near`). بقیه `display: none` هستند و lazy loading آن‌ها را تا نزدیک‌شدن به مرحله‌شان دانلود نمی‌کند. قبلاً همه با هم دانلود می‌شدند.
- رزرو فضای حالت Pinned (و جای تصویر در Reveal) پیش از اجرای JS، برای جلوگیری از CLS. کلاس جدید `is-ready`.

### 1.1.0

**افزوده‌شده** (همه به‌طور پیش‌فرض خاموش؛ خروجی پیش‌فرض بدون تغییر):

- **خط همراه اسکرول** (`line_scrub`): خط مرحله جاری همپای اسکرول پر می‌شود.
- **برجسته‌کردن مرحله جاری** (`focus_current`، `dim_opacity`).
- **عنوان از پشت ماسک** (`title_reveal: mask`).
- **نشانگر پیشرفت** (`progress_indicator`، `indicator_position` و بخش Style ← Progress Indicator).
- **تصویر برای هر مرحله** (فیلدهای `step_image` و `step_image_alt`، بخش Content ← Media و Style ← Media). در حالت Reveal تصویر sticky می‌ماند.
- **Hover و لینک**: `hover_effect`، فیلد `step_link`، آیکون و نمایش فلش، و بخش Style ← Link Arrow.
- گزینه **Auto** برای Step Layout (پیش‌فرض جدید): با تصویر، شماره کنار عنوان می‌رود تا بخش پین بماند. بدون تصویر خروجی همان Stacked قبلی است.
- کنترل `media_columns` (ستون‌های مراحل وقتی تصویر روشن است)، `line_track_color`، `line_accent_color`، `line_accent_duration`.
- کلاس‌های وضعیت `is-current`، `is-complete`، `is-active` و `is-measuring`، و متغیرهای `--psw-progress` و `--psw-fill`.

**تغییرکرده:**

- خط بالایی از `::before` خود مرحله به یک `<span class="psw-steps__line">` جدا منتقل شد (برای مسیر، خط اصلی و خط تأکیدی). کلاس `psw-steps--no-line` حذف شد: وقتی خط خاموش است، span اصلاً چاپ نمی‌شود.
- متن عنوان داخل `.psw-steps__title-inner` > `.psw-steps__title-text` قرار گرفت (برای ماسک و لینک). ویرایش مستقیم در ویرایشگر روی `.psw-steps__title-text` است.
- `fitsViewport()` حالا ارتفاع همه محتوای sticky را می‌سنجد (`contentHeight()`)، نه فقط لیست.
- اسکریپت بعد از رویداد `load` پنجره هم حالت را دوباره بررسی می‌کند.
- ترجمه فارسی: 185 عبارت.

> اگر CSS سفارشی‌ای نوشته‌اید که به `.psw-steps__item::before` یا `.psw-steps--no-line` وابسته است، آن را به `.psw-steps__line::before` تغییر دهید.

### 1.0.0

- نسخه اول: ویجت Process Steps با حالت‌های Pinned، Reveal و None، کنترل کامل Style، RTL، و ترجمه فارسی خودکار.
