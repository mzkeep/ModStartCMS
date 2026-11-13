## 模块介绍

「友情链接管理」提供了一个基于位置的友情链接管理模块

## 功能特性

- 基于位置的友情链接管理：不同位置（页头 / 页脚 / 侧栏）各自维护一组链接
- 支持图片或文字链接、排序与启用开关，前台一行代码循环输出
- 位置可自行注册，主题里按需取用，不写死栏目
- 兼容最新运行环境（Laravel 13 / PHP 8.5）

```mind
功能特性
    多位置配置
    独立页面友情链接展示
    支持文字和图片
    一行代码在系统中引入
```

## 快速调用

**常规版本**

```
{!! \Module\Partner\View\PartnerView::simple('位置') !!}
```

**透明版本**

```
{!! \Module\Partner\View\PartnerView::transparent('位置') !!}
```

**文字版**

```
{!! \Module\Partner\View\PartnerView::text('位置') !!}
```

## 循环显示友情链接

```php
// 循环特定位置友情链接
@foreach(\MPartner::all('Xxx') as $partner)
  <a href="{{ $partner['link'] }}">{{ $partner['title'] }}</a>
@endforeach
```

## 不同位置友情链接

```php
// 位置 Blog
\MPartner::all('Blog')
// 位置 Cms
\MPartner::all('Cms')
```

## 位置注册

**使用界面方式**

![](https://ms-assets.modstart.com/data/image/2022/03/21/13461_n5p9_9856.png)

**使用代码方式**

```php
\Module\Partner\Biz\PartnerPositionBiz::registerQuick('位置', '描述');
```




## 使用场景

- 企业官网友情链接交换
- 合作伙伴Logo展示
- 底部友情链接导航


## 模块入口

- `/partner` 伙伴主页

{ADMIN_MENUS}
