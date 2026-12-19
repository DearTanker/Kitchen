# WordPress Kitchen

## YimPo

[YimPo](./Custom%20Themes/YimPo) 是 WordPress 7.2 默认区块主题 [Ipsum](https://wordpress.org/themes/ipsum/) 的子主题，要求 PHP 7.4 或更高版本。先安装 Ipsum，再把 `YimPo` 目录放到 `wp-content/themes`，然后在「外观 → 主题」启用 YimPo。

YimPo 继承 Ipsum 的模板和全局样式，在前台和编辑器加载子主题样式，并关闭 WordPress 的 2560 像素大图缩放阈值。WordPress 7.2 的 Emoji PNG 和 SVG 资源使用 BootCDN 的 Twemoji 17.0.2。核心升级 Emoji 资源版本后会使用 WordPress 提供的地址。

在 WordPress 7.2 系列上，YimPo 的前台脚本模块使用 WordPress 核心解析器将支持的 Emoji 显示为 SVG，即使浏览器支持原生 Emoji。后台、编辑器和嵌入页面沿用核心的 Emoji 检测流程。其他 WordPress 版本使用核心加载器。

YimPo 通过 `style.css` 从 ZeoSeven 加载并应用三种字体。正文使用 LXGW WenKai Mono，行内代码、代码块和 Code Block Pro 的前台代码使用 JetBrains Maple Mono，键盘按键、预格式化、引用、引文和诗句使用 JiangChengLvDongSong。三种字体由 CSS 直接应用，WordPress 字体库继续显示 Ipsum 提供的主题字体。

YimPo 在 `theme.json` 中保留 Ipsum 的原有色卡，并在「主题」调色板末尾追加八个带有「YimPo ·」前缀的预设色。可在支持颜色设置的编辑器控件中直接选用。

YimPo 沿用 XimPo 的行内代码、高亮文本、代码块、预格式化区块和诗句圆角，并将图片、图库、音频、视频、嵌入和表格区块的说明文字居中。

YimPo 将 Gravatar 头像地址替换为 [Cravatar](https://cravatar.com/developer/api/) 的公共接口。如需上传 SVG，可启用具备 SVG 清理功能的插件，例如 [Safe SVG](https://wordpress.org/plugins/safe-svg/)。
