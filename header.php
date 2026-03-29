<?php
amp_header_core();

global $redux_builder_amp;
$logo_url   = isset($redux_builder_amp['opt-media']['url']) ? $redux_builder_amp['opt-media']['url'] : '';
$logo_w     = isset($redux_builder_amp['opt-media']['width'])  && $redux_builder_amp['opt-media']['width']  ? (int)$redux_builder_amp['opt-media']['width']  : 120;
$logo_h     = isset($redux_builder_amp['opt-media']['height']) && $redux_builder_amp['opt-media']['height'] ? (int)$redux_builder_amp['opt-media']['height'] : 90;
$home_url   = user_trailingslashit(get_bloginfo('url'));
$site_name  = get_bloginfo('name');

// Menü linkleri
$nav_items = [
    ['url' => $home_url,                                                                              'icon' => 'home',     'label' => 'Ana Sayfa'],
    ['url' => get_post_type_archive_link('video'),                                                    'icon' => 'play',     'label' => 'Videolar'],
    ['url' => home_url('/bedava-videolar/'),                                                           'icon' => 'star',     'label' => 'Bedava Videolar'],
    ['url' => get_post_type_archive_link('model'),                                                    'icon' => 'user',     'label' => 'Modeller'],
    ['url' => get_post_type_archive_link('playlist'),                                                 'icon' => 'list',     'label' => 'Playlistler'],
    ['url' => function_exists('tubesite_get_categories_page_link') ? tubesite_get_categories_page_link() : get_post_type_archive_link('video'), 'icon' => 'grid', 'label' => 'Kategoriler'],
    ['url' => home_url('/istek-duvari/'),                                                             'icon' => 'msg',      'label' => 'İstek Duvarı'],
    ['url' => home_url('/premium-abonelik/'),                                                         'icon' => 'crown',    'label' => 'Premium', 'badge' => 'VIP'],
    ['url' => function_exists('tubesite_get_account_page_link') ? tubesite_get_account_page_link() : wp_login_url(), 'icon' => 'key', 'label' => is_user_logged_in() ? 'Hesabım' : 'Giriş Yap'],
];

// SVG ikonları
$icons = [
    'home'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
    'play'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8" fill="currentColor" stroke="none"/></svg>',
    'star'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
    'user'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
    'list'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>',
    'grid'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
    'msg'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
    'crown' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4l4 8 6-6 6 6 4-8v14H2V4z"/></svg>',
    'key'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>',
    'close' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
    'menu'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
    'tg'    => '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.562 8.248l-2.04 9.607c-.145.658-.537.818-1.084.508l-3-2.21-1.447 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.333-.373-.12L6.12 14.668l-2.948-.92c-.64-.203-.654-.64.136-.948l11.527-4.444c.533-.194 1 .13.728.892z"/></svg>',
];
?>

<!-- ===== HEADER ===== -->
<header class="site-header">
    <div class="site-header__inner">

        <!-- Logo -->
        <a href="<?php echo esc_url($home_url); ?>" class="header-logo" title="<?php echo esc_attr($site_name); ?>">
            <?php if ($logo_url) : ?>
                <amp-img
                    src="<?php echo esc_url($logo_url); ?>"
                    width="<?php echo esc_attr($logo_w); ?>"
                    height="<?php echo esc_attr($logo_h); ?>"
                    layout="fixed"
                    alt="<?php echo esc_attr($site_name); ?>"
                ><noscript><img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($site_name); ?>"></noscript></amp-img>
            <?php else : ?>
                <span class="header-logo__text"><?php echo esc_html($site_name); ?></span>
            <?php endif; ?>
        </a>

        <!-- Sağ aksiyonlar -->
        <div class="header-actions">

            <!-- Telegram linki -->
            <a href="https://t.me/turkifsalar14" target="_blank" rel="noopener" class="header-tg" title="Telegram">
                <?php echo $icons['tg']; ?>
            </a>

            <!-- Hamburger burger — href="#" YOK -->
            <div
                class="burger-btn"
                role="button"
                tabindex="0"
                aria-label="Menüyü Aç"
                on="tap:sidebar.toggle"
            >
                <?php echo $icons['menu']; ?>
            </div>
        </div>

    </div>
</header>

<!-- ===== AMP SIDEBAR ===== -->
<amp-sidebar id="sidebar" layout="nodisplay" side="right">

    <!-- Sidebar Header -->
    <div class="sb-head">
        <div class="sb-brand">
            <span class="sb-brand__dot"></span>
            <span class="sb-brand__name"><?php echo esc_html($site_name); ?></span>
        </div>
        <div
            class="sb-close-btn"
            role="button"
            tabindex="0"
            aria-label="Kapat"
            on="tap:sidebar.close"
        ><?php echo $icons['close']; ?></div>
    </div>

    <!-- Nav -->
    <nav class="sb-nav" aria-label="Ana Menü">
        <?php foreach ($nav_items as $item) : ?>
            <?php if (empty($item['url'])) continue; ?>
            <a
                href="<?php echo esc_url($item['url']); ?>"
                class="sb-nav__item<?php echo !empty($item['badge']) ? ' sb-nav__item--vip' : ''; ?>"
            >
                <span class="sb-nav__icon"><?php echo $icons[$item['icon']] ?? ''; ?></span>
                <span class="sb-nav__label"><?php echo esc_html($item['label']); ?></span>
                <?php if (!empty($item['badge'])) : ?>
                    <span class="sb-nav__badge"><?php echo esc_html($item['badge']); ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- Sidebar Footer -->
    <div class="sb-footer">
        <a href="https://t.me/turkifsalar14" target="_blank" rel="noopener" class="sb-footer__tg">
            <?php echo $icons['tg']; ?> Telegram Kanalı
        </a>
        <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html($site_name); ?></p>
    </div>

</amp-sidebar>

<div class="content-wrapper container">
