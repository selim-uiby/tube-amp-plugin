/**** 
* AMP Framework Reset
*****/
    body{ font-family: sans-serif; font-size: 16px; line-height:1.4; }
    ol, ul{ list-style-position: inside }
    p, ol, ul, figure{ margin: 0 0 1em; padding: 0; }
    a, a:active, a:visited{ color:#ed1c24; text-decoration: none }
    a:hover, a:active, a:focus{}
    pre{ white-space: pre-wrap;}
    .left{float:left}
    .right{float:right}
    .hidden{ display:none }
    .clearfix{ clear:both }
    blockquote{ background: #f1f1f1; margin: 10px 0 20px 0; padding: 15px;}
    blockquote p:last-child {margin-bottom: 0;}
    .amp-wp-unknown-size img {object-fit: contain;}
    .amp-wp-enforced-sizes{ max-width: 100% }
    /* Image Alignment */
    .alignright {
        float: right;
    }
    .alignleft {
        float: left;
    }
    .aligncenter {
        display: block;
        margin-left: auto;
        margin-right: auto;
    }
    amp-iframe { max-width: 100%; margin-bottom : 20px; }

    /* Captions */
    .wp-caption {
        padding: 0;
    }
    .wp-caption-text {
        font-size: 12px;
        line-height: 1.5em;
        margin: 0;
        padding: .66em 10px .75em;
        text-align: center;
    }

    /* AMP Media */
    amp-iframe,
    amp-youtube,
    amp-instagram,
    amp-vine {
        margin: 0 -16px 1.5em;
    }
    amp-carousel > amp-img > img {
        object-fit: contain;
    }


/****
* Container
*****/
.container {
    max-width: 600px;
    margin: 0 auto;
    padding: 0px 10px;
}

/* =============================================
   HEADER
   ============================================= */
.site-header {
    background: #0d0d0d;
    border-bottom: 2px solid #dc2626;
    position: sticky;
    top: 0;
    z-index: 999;
    box-shadow: 0 2px 16px rgba(0,0,0,0.8);
}
.site-header__inner {
    max-width: 700px;
    margin: 0 auto;
    padding: 0 12px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* Logo */
.header-logo {
    display: flex;
    align-items: center;
    text-decoration: none;
    flex-shrink: 0;
}
.header-logo amp-img { display: block; }
.header-logo__text {
    font-size: 18px;
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.5px;
}

/* Sağ taraf */
.header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Telegram butonu */
.header-tg {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 8px;
    background: #0088cc;
    color: #fff;
    text-decoration: none;
    flex-shrink: 0;
}
.header-tg svg { width: 18px; height: 18px; }
.header-tg:active { opacity: 0.8; }

/* Hamburger */
.burger-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background: rgba(255,255,255,0.08);
    cursor: pointer;
    color: #e5e5e5;
    flex-shrink: 0;
}
.burger-btn svg { width: 22px; height: 22px; }
.burger-btn:active { background: rgba(220,38,38,0.3); color: #fff; }

/* =============================================
   SIDEBAR
   ============================================= */
amp-sidebar {
    width: 300px;
    background: #111;
    display: flex;
    flex-direction: column;
}

/* Sidebar header */
.sb-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 16px;
    background: #0d0d0d;
    border-bottom: 2px solid #dc2626;
    flex-shrink: 0;
}
.sb-brand {
    display: flex;
    align-items: center;
    gap: 10px;
}
.sb-brand__dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #dc2626;
    box-shadow: 0 0 6px rgba(220,38,38,0.9);
}
.sb-brand__name {
    font-size: 15px;
    font-weight: 700;
    color: #fff;
    letter-spacing: 0.2px;
}
.sb-close-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.1);
    color: #aaa;
    cursor: pointer;
}
.sb-close-btn svg { width: 18px; height: 18px; }
.sb-close-btn:active { background: rgba(220,38,38,0.2); color: #dc2626; border-color: #dc2626; }

/* Nav */
.sb-nav {
    display: flex;
    flex-direction: column;
    flex: 1;
    overflow-y: auto;
    padding: 6px 10px;
    gap: 2px;
}
.sb-nav__item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 12px;
    color: #bbb;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    border-radius: 8px;
}
.sb-nav__item:active { background: rgba(220,38,38,0.15); color: #fff; }
.sb-nav__item--vip {
    color: #f59e0b;
    background: rgba(245,158,11,0.07);
}
.sb-nav__item--vip:active { background: rgba(245,158,11,0.18); }
.sb-nav__icon {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,0.07);
    border-radius: 8px;
    flex-shrink: 0;
    color: #dc2626;
}
.sb-nav__item--vip .sb-nav__icon { color: #f59e0b; background: rgba(245,158,11,0.1); }
.sb-nav__icon svg { width: 16px; height: 16px; }
.sb-nav__label { flex: 1; }
.sb-nav__badge {
    font-size: 9px;
    font-weight: 800;
    background: #f59e0b;
    color: #000;
    padding: 2px 7px;
    border-radius: 20px;
    letter-spacing: 0.5px;
}

/* Sidebar footer */
.sb-footer {
    padding: 12px 16px;
    border-top: 1px solid rgba(255,255,255,0.07);
    background: #0d0d0d;
    flex-shrink: 0;
}
.sb-footer__tg {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 9px 12px;
    border-radius: 8px;
    background: rgba(0,136,204,0.15);
    color: #0088cc;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 10px;
}
.sb-footer__tg svg { width: 16px; height: 16px; flex-shrink: 0; }
.sb-footer__tg:active { background: rgba(0,136,204,0.3); }
.sb-footer p {
    font-size: 11px;
    color: #333;
    margin: 0;
    text-align: center;
}

/* Eski bileşenleri gizle */
.toggle-navigation,
.amp-sidebar-button,
.amp-sidebar-toggle,
.amp-sidebar-close,
.amp-logo,
.amp-social,
.header,
.amp-phone { display: none !important; }


/****
* Loop (legacy)
*****/
    .loop-post{
        display: inline-block;
        width: 100%;
        margin: 6px 0px;
    }
    .loop-post .loop-img{
        float: left;
        margin-right: 15px;
    }
    .loop-post h2{
        font-size: 1.2em;
        margin: 0px 0px 8px 0px;
    }
    .loop-post p{
        font-size: 14px;
        color: #333;
        margin-bottom:6px;
    }
    .loop-post ul{
        list-style-type: none;
        display: inline-flex;
        margin: 0px;
        font-size: 14px;
        color: #666;
    }
    .loop-post ul li{
        margin-right:2px;
    }
    .loop-date{
        font-size:12px;
    }


/****
* Video Grid Cards
*****/
    body { background: #0d0d0d; color: #e5e5e5; }

    .loop-wrapper {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        padding: 8px 0;
    }

    .vc-wrap {
        background: #1a1a1a;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.4);
        display: flex;
        flex-direction: column;
    }

    .vc-thumb-link {
        position: relative;
        display: block;
        background: #111;
        text-decoration: none;
        /* 16:9 sabit oran */
        padding-bottom: 56.25%;
        overflow: hidden;
        height: 0;
    }

    /* amp-img'yi kutunun içine tam doldur */
    .vc-thumb-link amp-img {
        position: absolute !important;
        top: 0; left: 0;
        width: 100% !important;
        height: 100% !important;
    }
    .vc-thumb-link amp-img img {
        object-fit: cover;
        width: 100%;
        height: 100%;
    }

    .vc-no-thumb {
        position: absolute;
        inset: 0;
        background: #1a1a1a;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .vc-no-thumb span {
        font-size: 28px;
        color: rgba(255,255,255,0.25);
    }

    .vc-duration {
        position: absolute;
        bottom: 6px;
        right: 6px;
        background: rgba(0,0,0,0.85);
        color: #fff;
        font-size: 10px;
        font-weight: 600;
        padding: 2px 5px;
        border-radius: 3px;
        line-height: 1.4;
        z-index: 2;
    }

    .vc-play-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%,-50%);
        width: 36px;
        height: 36px;
        background: rgba(220,38,38,0.85);
        border-radius: 50%;
        color: #fff;
        font-size: 14px;
        padding-left: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
        pointer-events: none;
        opacity: 0.85;
    }

    .vc-info {
        padding: 8px 10px 10px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .vc-cat { margin-bottom: 2px; }

    .vc-category {
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #dc2626;
        text-decoration: none;
    }

    .vc-title {
        font-size: 11px;
        font-weight: 600;
        line-height: 1.35;
        margin: 0;
        color: #e5e5e5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .vc-title a {
        color: #e5e5e5;
        text-decoration: none;
    }

    .vc-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 4px;
        font-size: 9px;
        color: #888;
    }

    .amp-pagination {
        margin: 16px 0;
        text-align: center;
        clear: both;
    }
    .amp-pagination a,
    .amp-pagination span {
        display: inline-block;
        padding: 6px 10px;
        margin: 2px;
        background: #222;
        color: #ccc;
        border-radius: 4px;
        font-size: 12px;
        text-decoration: none;
    }
    .amp-pagination .current {
        background: #dc2626;
        color: #fff;
    }

    .content-wrapper.container {
        max-width: 700px;
        padding: 0 8px;
    }


/****
* Single
*****/
    /** Related Posts **/
    .amp-related-posts ul{
        list-style-type:none;
    }
    .amp-related-posts ul li{
        display: inline-block;
        line-height: 1.3;
        margin-bottom: 5px;
    }
    .amp-related-posts amp-img{
        float: left;
        width: 100px;
        margin: 0px 10px 0px 0px;
    }


/**** 
* Comments
*****/
	.comments_list ul{
	    margin:0;
	    padding:0
	}
	.comments_list ul.children{
	    padding-bottom:10px;
		margin-left: 4%;
		width: 96%;
	}
	.comments_list ul li p{
        margin: 0;
        font-size: 14px;
        clear: both;
        padding-top: 5px;
	}
    .comments_list ul li .says{
        margin-right: 4px;
    }
	.comments_list ul li .comment-body{
	    padding: 10px 0px 15px 0px;
	}
	.comments_list li li{
	    margin: 20px 20px 10px 20px;
	    background: #f7f7f7;
	    box-shadow: none;
	    border: 1px solid #eee;
	}
	.comments_list li li li{
	    margin:20px 20px 10px 20px
	}
	.comment-author{ float:left }


/**** 
* Footer
*****/
    .footer{
        padding: 30px 0px 20px 0px;
        font-size: 12px;
        text-align: center;
    }


/****
* RTL Styles
*****/
    <?php  if( is_rtl() ) {?> <?php } ?>
