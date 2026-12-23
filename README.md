# Admin Bundle

[![Build Status](https://github.com/siganushka/admin-bundle/actions/workflows/ci.yaml/badge.svg)](https://github.com/siganushka/admin-bundle/actions/workflows/ci.yaml)
[![Latest Stable Version](https://poser.pugx.org/siganushka/admin-bundle/v/stable)](https://packagist.org/packages/siganushka/admin-bundle)
[![Latest Unstable Version](https://poser.pugx.org/siganushka/admin-bundle/v/unstable)](https://packagist.org/packages/siganushka/admin-bundle)
[![License](https://poser.pugx.org/siganushka/admin-bundle/license)](https://packagist.org/packages/siganushka/admin-bundle)

后台管理界面组件：Bootstrap 5 布局、可扩展的顶部与侧边栏菜单、明暗主题切换、侧边栏折叠以及系统信息面板。

### 安装

```bash
$ composer require siganushka/admin-bundle
```

菜单依赖 `knplabs/knp-menu-bundle`，模板依赖 `symfony/twig-bundle`，静态资源通过 `symfony/asset-mapper` 提供（未安装时不会注册资源路径，其余功能不受影响）。导航栏的当前用户与退出登录菜单依赖 `symfony/security-bundle`（未安装时容器仍可正常编译，仅省略这两项菜单）。

### 配置

```yaml
# ./config/packages/siganushka_admin.yaml

siganushka_admin:
    theme_cookie: siganushka_admin_theme
    collapse_cookie: siganushka_admin_collapse
```

- `theme_cookie`：明暗主题 Cookie 名称，默认 `siganushka_admin_theme`
- `collapse_cookie`：侧边栏折叠 Cookie 名称，默认 `siganushka_admin_collapse`

两个 Cookie 名称均不允许为空值。

### 菜单

页面顶部的 `navbar` 菜单与侧边栏的 `sidebar` 菜单由事件驱动，实现对应监听器即可自由增删菜单项：

```php
<?php

declare(strict_types=1);

namespace App\Menu;

use Siganushka\AdminBundle\Event\SidebarMenuEvent;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(priority: -20)]
class AdminMenuListener
{
    public function __invoke(SidebarMenuEvent $event): void
    {
        $event->getMenu()
            ->addChild('admin.menu.index', ['route' => 'admin_index'])
            ->setExtra('icon', 'house-fill')
        ;
    }
}
```

菜单项支持的 extra：

- `icon`：Bootstrap Icons 图标名，无需 `bi-` 前缀
- `img`：图标区域显示的头像地址，优先级高于 `icon`
- `show_label`：是否显示文本，设为 `false` 时只显示图标
- `translation_params`：菜单标题翻译参数

内置菜单项名称以常量形式导出，可直接用于定位与替换：

- `Builder::NAVBAR_THEME`：明暗主题切换
- `Builder::NAVBAR_USER`：当前登录用户
- `Builder::NAVBAR_USER_LOGOUT`：退出登录

> 由本包提供的样式装配监听器优先级为 `-128`，始终晚于应用层监听器执行，因此自定义菜单项无需关心样式。

### 模板

继承 `@SiganushkaAdmin/layout.html.twig` 即可获得完整后台骨架：

```twig
{% extends '@SiganushkaAdmin/layout.html.twig' %}

{% block logo %}
  <a href="{{ path('admin_index') }}" class="navbar-brand">
    <i class="bi bi-bootstrap-fill me-2"></i> Dashboard
  </a>
{% endblock %}
```

可覆盖的 block：`title`、`stylesheets`、`javascripts`、`importmap`、`logo`、`sidebar`、`navbar`、`flashes`、`main`。其中 `main` 默认渲染 `DashboardController::system()` 的系统信息面板，替换该 block 即可展示自己的内容。

系统信息面板同时提供独立的渲染模板 `@SiganushkaAdmin/system.html.twig`，安装 `doctrine/dbal` 时会额外展示数据库版本。

### 事件

- `Siganushka\AdminBundle\Event\NavbarMenuEvent`：顶部菜单构建，每次请求渲染一次
- `Siganushka\AdminBundle\Event\SidebarMenuEvent`：侧边栏菜单构建，每次请求渲染一次

两个事件均继承 `Siganushka\AdminBundle\Event\AbstractMenuEvent`，通过 `getMenu()` 获取 `Knp\Menu\ItemInterface` 实例。

### 测试

```bash
$ composer tools:run
```
