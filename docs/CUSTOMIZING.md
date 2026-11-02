# Customizing

Files inside `zc_plugins/Bootstrap5Template/` are replaced on every upgrade. Customize through a **child template**.

## A child template

An encapsulated template of your own whose manifest names this one as its base:

```
zc_plugins/MyStoreTemplate/v1.0.0/manifest.php
zc_plugins/MyStoreTemplate/v1.0.0/catalog/includes/templates/my_store/template_info.php
zc_plugins/MyStoreTemplate/v1.0.0/catalog/includes/templates/my_store/css/stylesheet_zz_my_store.css
```

```php
<?php
return [
    'pluginVersion' => 'v1.0.0',
    'pluginName' => 'My Store Template',
    'pluginDescription' => 'My store\'s changes to the Bootstrap 5 Plugin Template.',
    'pluginAuthor' => 'My Store',
    'pluginId' => 0,
    'zcVersions' => ['v300'],
    'changelog' => '',
    'github_repo' => '',
    'pluginGroups' => [],
    'template' => [
        'key' => 'my_store',
        'baseTemplate' => 'bootstrap5_template',
    ],
];
```

`template_info.php` sets `$template_name`, `$template_version`, `$template_author`, `$template_description` and `$template_screenshot`, as in any Zen Cart template.

Install it in Plugin Manager, choose it in Template Selection, and open the Layout Boxes Controller once. Zen Cart 3.0.0 resolves each template file through the inheritance chain, so anything the child doesn't have comes from `bootstrap5_template`. The template recognizes a child through that same chain: its settings, colors, AJAX search and markup all apply, and Plugin Manager won't uninstall the Bootstrap 5 Plugin Template while a child of it is in use.

To change a template file, copy it from `zc_plugins/Bootstrap5Template/v1.0.1/catalog/includes/templates/bootstrap5_template/` to the same relative place under your child's template folder, and edit the copy.

Stylesheets: Zen Cart 3.0.0 gathers the `stylesheet*.css` names from every template in the chain and loads them in **alphabetical order**; a file with the same name as one of the template's replaces it. To add rules that win over the template's, give your file a name that sorts after `stylesheet_bs5t_colors.css`, for example `stylesheet_zz_my_store.css` (`stylesheet_my_store.css` also works; `stylesheet_a.css` would load too early).

## The hooks the template uses

The template's storefront observer (`Bs5tObserver`) attaches only while the template, or a child of it, is active. It listens to core notifiers to give Zen Cart's generated markup Bootstrap 5 classes: `NOTIFY_ZEN_DRAW_INPUT_FIELD`, `NOTIFY_ZEN_DRAW_SELECTION_FIELD`, `NOTIFY_ZEN_DRAW_TEXTAREA_FIELD`, `NOTIFY_ZEN_DRAW_PULL_DOWN_MENU`, `NOTIFY_ZEN_CSS_BUTTON_SUBMIT`, `NOTIFY_ZEN_CSS_BUTTON_BUTTON`, the four `NOTIFY_ZEN_GET_PRODUCTS_DISPLAY_PRICE_*` notifiers, `NOTIFY_ZEN_SOLD_OUT_IMAGE`, `NOTIFY_ORDER_COUPON_LINK`, `NOTIFY_OT_COUPON_GENERATE_POPUP_LINK`, `NOTIFY_MODULES_ADDITIONAL_IMAGES_SCRIPT_LINK` and `NOTIFY_HEADER_END_CHECKOUT_CONFIRMATION`.

The AJAX search fires `NOTIFY_AJAX_BOOTSTRAP_SEARCH_CLAUSES` (change the query's clauses) and `NOTIFY_AJAX_BOOTSTRAP_SEARCH_NEXT_RESULT` (add fields to a result). The names are those of the ZCA Bootstrap template's search, so an observer written for that one works here.

## Other plugins

Plugins can tell this template is active with `function_exists('bs5t_template_active') && bs5t_template_active()`, or by the active template's manifest carrying `'bootstrapVersion' => 5`. The template deliberately doesn't set `'isBootstrap'`: plugins read that flag to send Bootstrap 4 markup.
