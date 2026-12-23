# 更新日志

## 1.3.0 (2026-12-23)

### 新增

- Bootstrap 5 后台布局骨架 `@SiganushkaAdmin/layout.html.twig`，提供 `title`、`stylesheets`、`javascripts`、`importmap`、`logo`、`sidebar`、`navbar`、`flashes`、`main` 可覆盖 block
- 顶部 `navbar` 与侧边栏 `sidebar` 菜单改为事件驱动，通过 `NavbarMenuEvent`、`SidebarMenuEvent`（均继承 `AbstractMenuEvent`）按优先级自由增删菜单项
- 内置菜单项：明暗主题切换、当前登录用户与退出登录，名称以 `Builder::NAVBAR_THEME`、`Builder::NAVBAR_USER`、`Builder::NAVBAR_USER_LOGOUT` 常量导出
- 菜单项支持 `icon`、`img`、`show_label`、`translation_params` 扩展属性
- 侧边栏折叠与明暗主题切换通过 Cookie 记忆，Cookie 名称可在配置中自定义
- 系统信息面板 `@SiganushkaAdmin/system.html.twig`，展示运行平台、PHP 与 Symfony 版本及维护状态，安装 `doctrine/dbal` 时额外展示数据库平台与版本
- `DependencyInjection\Compiler\GlobalsVariablePass` 向 Twig 注入 Cookie 名称全局变量
- 安装 `symfony/asset-mapper` 时自动注册 `assets/dist` 资源路径
- 中英文翻译文件 `messages.en.php`、`messages.zh_CN.php`
- 未安装 `symfony/security-bundle` 时容器仍可正常编译，导航栏仅省略当前用户与退出登录菜单

### 变更

- 首个发布版本，跟随 1.3 系列统一版本号，此前仅以 `dev-main` 提供给内部项目
- 要求 `php >=8.2`，`symfony/framework-bundle`、`symfony/security-core`、`symfony/security-http`、`symfony/string` 约束为 `^7.4|^8.0`
- 菜单依赖 `knplabs/knp-menu-bundle: ^3.7`；渲染模板需 `symfony/twig-bundle`，静态资源需 `symfony/asset-mapper`，数据库版本展示需 `doctrine/dbal: ^4.3`
