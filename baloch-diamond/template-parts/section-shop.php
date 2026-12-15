<?php
/**
 * Shop (WooCommerce) Section - Fully Dynamic + 3 Layouts
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$show_shop   = get_theme_mod( 'bd_shop_show', true );
$layout      = get_theme_mod( 'bd_shop_layout', 'grid' );
$count       = get_theme_mod( 'bd_shop_count', 4 );
$filter      = get_theme_mod( 'bd_shop_filter', 'recent' );

if ( ! bd_is_section_visible( 'shop' ) ) {
    return;
}

$products_list = array();
$use_real_products = false;

// Collect up to 12 selected products from customizer
$selected_ids = array();
for ( $i = 1; $i <= 12; $i++ ) {
    $pid = (int) get_theme_mod( "bd_shop_custom_product_{$i}", 0 );
    if ( $pid > 0 ) $selected_ids[] = $pid;
}

if ( class_exists( 'WooCommerce' ) ) {
    if ( ! empty( $selected_ids ) ) {
        // Manual selection takes priority
        $args = array(
            'include' => $selected_ids,
            'limit'   => count( $selected_ids ),
            'status'  => 'publish',
            'orderby' => 'post__in',
        );
    } else {
        // Apply filter from Customizer
        $args = array(
            'limit'   => $count,
            'status'  => 'publish',
        );

        switch ( $filter ) {
            case 'sale':
                $sale_ids = wc_get_product_ids_on_sale();
                if ( ! empty( $sale_ids ) ) {
                    $args['include'] = $sale_ids;
                    $args['orderby'] = 'post__in';
                } else {
                    $args['orderby'] = 'date';
                    $args['order']   = 'DESC';
                }
                break;

            case 'featured':
                $featured_ids = wc_get_featured_product_ids();
                if ( ! empty( $featured_ids ) ) {
                    $args['include'] = $featured_ids;
                    $args['orderby'] = 'post__in';
                } else {
                    $args['orderby'] = 'date';
                    $args['order']   = 'DESC';
                }
                break;

            case 'popular':
                $args['orderby'] = 'popularity';
                $args['order']   = 'DESC';
                break;

            case 'recent':
            default:
                $args['orderby'] = 'date';
                $args['order']   = 'DESC';
                break;
        }
    }

    $products = wc_get_products( $args );

    if ( ! empty( $products ) ) {
        $use_real_products = true;
        foreach ( $products as $product ) {
            // Prefer the variation price range for variable products —
            // get_regular_price()/get_sale_price() return an empty string
            // on the parent WC_Product_Variable, which previously made the
            // discount always calculate to 0 (and the sale badge never show)
            // for any store using product variations.
            if ( $product->is_type( 'variable' ) ) {
                $reg  = (float) $product->get_variation_regular_price( 'min' );
                $sale = (float) $product->get_variation_sale_price( 'min' );
            } else {
                $reg  = (float) $product->get_regular_price();
                $sale = (float) $product->get_sale_price();
            }
            $discount = ( $product->is_on_sale() && $reg > 0 && $sale > 0 && $sale < $reg ) ? round( ( ( $reg - $sale ) / $reg ) * 100 ) : 0;

            $products_list[] = array(
                'id'        => $product->get_id(),
                'title'     => $product->get_name(),
                'price'     => $product->get_price_html(),
                'link'      => get_permalink( $product->get_id() ),
                'image'     => wp_get_attachment_image_url( $product->get_image_id(), 'bd-card' ) ?: '',
                'rating'    => (float) $product->get_average_rating(),
                'on_sale'   => $product->is_on_sale(),
                'discount'  => $discount,
                'desc'      => wp_trim_words( $product->get_short_description(), 18 ),
            );
        }
    }
}

// Fallback mock data (kept for demo when no WooCommerce)
if ( empty( $products_list ) ) {
    $products_list = array(
        array('id'=>1,'title'=>'Royal Baloch Shawl','price'=>'<del>$150</del> <ins>$120</ins>','link'=>'#_shop','image'=>'','rating'=>5,'on_sale'=>true,'discount'=>20,'desc'=>'Luxurious hand-embroidered shawl.'),
        array('id'=>2,'title'=>'Traditional Needlework Dress','price'=>'$280','link'=>'#_shop','image'=>'','rating'=>4.8,'on_sale'=>false,'discount'=>0,'desc'=>'Authentic Balochi dress.'),
        array('id'=>3,'title'=>'Embroidered Pattern Guide','price'=>'$19.99','link'=>'#_shop','image'=>'','rating'=>4.5,'on_sale'=>true,'discount'=>20,'desc'=>'Digital guide to stitches.'),
    );
    $products_list = array_slice( $products_list, 0, $count );
}
?>

<section class="section shop-showcase-section" id="shop-showcase">
    <?php bd_section_header( 'shop', array(
        'badge' => esc_html__( 'Premium Marketplace', 'baloch-diamond' ),
        'title' => esc_html__( 'Artisanal Collections', 'baloch-diamond' ),
        'desc'  => esc_html__( 'Discover authentic Balochi crafts and modern designer goods.', 'baloch-diamond' ),
        'icon'  => 'tag',
    ) ); ?>

    <?php if ( $layout === 'single-big' && ! empty( $products_list ) ) : ?>
        <!-- SINGLE BIG CARD + Mini Navigation -->
        <?php $prod = $products_list[0]; ?>
        <div class="shop-single-big" id="shopSingleBig" style="max-width:980px;margin:0 auto;background:var(--card-bg);border:1px solid var(--border);border-radius:24px;overflow:hidden;display:flex;flex-wrap:wrap;box-shadow:var(--shadow);">
            
            <!-- Image with discount badge -->
            <div style="flex:1;min-width:320px;position:relative;height:420px;background:var(--bg-alt);">
                <?php if ( $prod['on_sale'] && $prod['discount'] > 0 ) : ?>
                    <?php echo bd_render_discount_bookmark( $prod['discount'], 'md' ); ?>
                <?php endif; ?>
                
                <?php if ( $prod['image'] ) : ?>
                    <img src="<?php echo esc_url( $prod['image'] ); ?>" alt="<?php echo esc_attr( $prod['title'] ); ?>" style="width:100%;height:100%;object-fit:cover;">
                <?php else : ?>
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;opacity:0.15;">
                        <?php echo bd_icon( 'tag', 80, 80 ); ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Info -->
            <div style="flex:1;min-width:320px;padding:42px 38px;display:flex;flex-direction:column;justify-content:center;">
                <div style="display:flex;gap:4px;margin-bottom:10px;color:#fbbf24;font-size:1.15rem;">
                    <?php for ( $s = 1; $s <= 5; $s++ ) { echo esc_html( $s <= floor( $prod['rating'] ) ? '★' : '☆' ); } ?>
                </div>

                <h3 style="font-size:1.85rem;font-weight:900;margin-bottom:12px;line-height:1.2;color:var(--text);"><?php echo esc_html( $prod['title'] ); ?></h3>
                
                <p style="color:var(--text-muted);font-size:1rem;line-height:1.7;margin-bottom:22px;"><?php echo esc_html( $prod['desc'] ); ?></p>

                <div style="font-size:1.65rem;font-weight:800;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:28px;">
                    <?php echo wp_kses_post( $prod['price'] ); ?>
                </div>

                <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;">
                    <a href="<?php echo esc_url( $prod['link'] ); ?>" class="btn-gradient" style="flex:1;min-width:160px;justify-content:center;">
                        <?php esc_html_e( 'View Product', 'baloch-diamond' ); ?>
                    </a>

                    <?php if ( count( $products_list ) > 1 ) : ?>
                        <!-- Dot indicators -->
                        <div class="bd-shop-dots" id="shopBigDots" style="display:flex;gap:7px;align-items:center;">
                            <?php foreach ( $products_list as $di => $dp ) : ?>
                            <span class="bd-shop-dot<?php echo $di === 0 ? ' active' : ''; ?>"
                                  data-index="<?php echo esc_attr( $di ); ?>"
                                  style="display:block;width:<?php echo $di === 0 ? '22px' : '7px'; ?>;height:7px;border-radius:4px;background:<?php echo $di === 0 ? 'var(--color-primary)' : 'var(--border)'; ?>;cursor:pointer;transition:all .3s;">
                            </span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <script>
        (function(){
            var data    = <?php echo wp_json_encode( $products_list ); ?>;
            var idx     = 0;
            var total   = data.length;
            var container = document.getElementById('shopSingleBig');
            var dotsWrap  = document.getElementById('shopBigDots');
            var bookmarkUid = 0;
            var badgeCfg = <?php echo wp_json_encode( function_exists('bd_get_discount_badge_settings') ? bd_get_discount_badge_settings() : array('style'=>'bookmark','position'=>'top-right','size'=>52,'color'=>'#e11d48','text'=>'#ffffff','accent'=>'#fde68a') ); ?>;

            /* ---- Build discount badge markup (multi-style) ---- */
            function buildBookmarkHTML( discount, size ){
                bookmarkUid++;
                var cfg = badgeCfg || {};
                var style = cfg.style || 'bookmark';
                var pos = cfg.position || 'top-right';
                var sz = parseInt(cfg.size, 10) || 52;
                if (size === 'sm' && !cfg.size) sz = 44;
                var color = cfg.color || '#e11d48';
                var textc = cfg.text || '#ffffff';
                var accent = cfg.accent || '#fde68a';
                var uid = 'bdShop' + bookmarkUid;
                var pct = '-' + discount + '%';
                var posClass = (pos === 'top-left') ? ' bd-badge--left' : ' bd-badge--right';
                var styleAttr = '--bd-badge-size:' + sz + 'px;--bd-badge-color:' + color + ';--bd-badge-text:' + textc + ';--bd-badge-accent:' + accent + ';';
                var inner = '';
                if (style === 'bookmark') {
                    inner = '<svg viewBox="0 0 52 76" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">' +
                        '<defs><linearGradient id="' + uid + 'g" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="' + color + '"/><stop offset="100%" stop-color="' + color + '" stop-opacity="0.72"/></linearGradient></defs>' +
                        '<path d="M2,0 H50 V70 L26,52 L2,70 Z" fill="url(#' + uid + 'g)"/>' +
                        '<rect x="2" y="0" width="48" height="4" fill="' + accent + '"/>' +
                        '<path d="M2,0 H50 V70 L26,52 L2,70 Z" fill="none" stroke="' + accent + '" stroke-width="1.2" stroke-dasharray="3 2" opacity="0.9"/>' +
                        '<g fill="none" stroke="' + accent + '" stroke-width="1.1"><path d="M13,10 L16,14 L13,18 L10,14 Z"/><path d="M26,10 L29,14 L26,18 L23,14 Z"/><path d="M39,10 L42,14 L39,18 L36,14 Z"/></g>' +
                        '<g fill="' + textc + '" fill-opacity="0.7"><circle cx="13" cy="14" r="1.1"/><circle cx="26" cy="14" r="1.1"/><circle cx="39" cy="14" r="1.1"/></g>' +
                        '<text x="26" y="38" text-anchor="middle" fill="' + textc + '" font-size="14" font-weight="900" font-family="Arial, sans-serif">' + pct + '</text>' +
                        '<text x="26" y="47" text-anchor="middle" fill="' + accent + '" font-size="6" font-weight="700" letter-spacing="1.2" font-family="Arial, sans-serif">OFF</text>' +
                    '</svg>';
                } else if (style === 'ribbon') {
                    inner = '<span class="bd-badge-ribbon"><span class="bd-badge-ribbon__inner">' + pct + ' <small>OFF</small></span></span>';
                } else if (style === 'seal') {
                    inner = '<span class="bd-badge-seal"><span class="bd-badge-seal__pct">' + pct + '</span><span class="bd-badge-seal__off">OFF</span></span>';
                } else if (style === 'tag') {
                    inner = '<svg viewBox="0 0 64 86" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true"><path d="M12 18 L32 4 L52 18 V78 L12 78 Z" fill="' + color + '"/><circle cx="32" cy="18" r="5" fill="rgba(0,0,0,0.18)" stroke="' + accent + '" stroke-width="2"/><path d="M32 4 C32 4 42 -2 48 6" fill="none" stroke="' + accent + '" stroke-width="2" stroke-linecap="round"/><text x="32" y="48" text-anchor="middle" fill="' + textc + '" font-size="18" font-weight="900" font-family="Arial,sans-serif">' + pct + '</text><text x="32" y="62" text-anchor="middle" fill="' + accent + '" font-size="8" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif">OFF</text></svg>';
                } else if (style === 'starburst') {
                    inner = '<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true"><polygon fill="' + color + '" points="50,2 58,20 78,8 72,28 96,30 78,44 94,64 72,62 68,86 52,70 38,92 34,70 12,78 26,58 4,44 24,36 8,18 30,24"/><polygon fill="none" stroke="' + accent + '" stroke-width="1.5" opacity="0.6" points="50,10 56,24 72,14 68,30 86,32 72,42 84,58 66,56 64,74 52,62 40,78 38,62 20,68 30,52 14,42 30,36 18,22 34,28"/><text x="50" y="52" text-anchor="middle" fill="' + textc + '" font-size="20" font-weight="900" font-family="Arial,sans-serif">' + pct + '</text><text x="50" y="66" text-anchor="middle" fill="' + accent + '" font-size="9" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif">OFF</text></svg>';
                } else if (style === 'pill') {
                    inner = '<span class="bd-badge-pill">' + pct + ' <span class="bd-badge-pill__off">OFF</span></span>';
                } else if (style === 'corner-fold') {
                    inner = '<span class="bd-badge-fold"><span class="bd-badge-fold__txt">' + pct + '</span></span>';
                } else if (style === 'ticket') {
                    inner = '<span class="bd-badge-ticket"><span class="bd-badge-ticket__inner"><span class="bd-badge-ticket__pct">' + pct + '</span><span class="bd-badge-ticket__off">OFF</span></span></span>';
                } else if (style === 'shield') {
                    inner = '<svg viewBox="0 0 64 74" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true"><path d="M32 4 L56 14 V36 C56 52 44 62 32 70 C20 62 8 52 8 36 V14 Z" fill="' + color + '" stroke="' + accent + '" stroke-width="2" stroke-opacity="0.5"/><path d="M32 10 L50 18 V36 C50 48 41 56 32 62 C23 56 14 48 14 36 V18 Z" fill="none" stroke="' + accent + '" stroke-width="1.2" opacity="0.45"/><text x="32" y="38" text-anchor="middle" fill="' + textc + '" font-size="16" font-weight="900" font-family="Arial,sans-serif">' + pct + '</text><text x="32" y="50" text-anchor="middle" fill="' + accent + '" font-size="7" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif">OFF</text></svg>';
                } else if (style === 'flag') {
                    inner = '<svg viewBox="0 0 58 82" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true"><path d="M4 0 H54 V68 L29 54 L4 68 Z" fill="' + color + '"/><path d="M4 0 H54 V6 H4 Z" fill="rgba(0,0,0,.18)"/><path d="M4 0 H54 V68 L29 54 L4 68 Z" fill="none" stroke="' + accent + '" stroke-width="1.2" opacity="0.45"/><text x="29" y="34" text-anchor="middle" fill="' + textc + '" font-size="18" font-weight="900" font-family="Arial,sans-serif">' + pct + '</text><text x="29" y="48" text-anchor="middle" fill="' + accent + '" font-size="8" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif">OFF</text></svg>';
                } else if (style === 'rosette') {
                    inner = '<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true"><path d="M50 18 L58 6 L66 18 L78 14 L74 28 L90 34 L78 44 L84 58 L70 56 L64 72 L50 62 L36 72 L30 56 L16 58 L22 44 L10 34 L26 28 L22 14 L34 18 Z" fill="' + color + '"/><circle cx="50" cy="44" r="20" fill="' + color + '" stroke="' + accent + '" stroke-width="2" stroke-opacity="0.55"/><circle cx="50" cy="44" r="16" fill="none" stroke="' + accent + '" stroke-width="1.2" stroke-dasharray="2 2" opacity="0.45"/><text x="50" y="43" text-anchor="middle" fill="' + textc + '" font-size="16" font-weight="900" font-family="Arial,sans-serif">' + pct + '</text><text x="50" y="55" text-anchor="middle" fill="' + accent + '" font-size="7" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif">OFF</text><path d="M40 62 L34 92 L50 82 L66 92 L60 62" fill="' + color + '" fill-opacity="0.75"/></svg>';
                }
                return '<div class="bd-discount-badge' + posClass + ' bd-badge--' + style + '" style="' + styleAttr + '" role="img" aria-label="' + discount + '% off" data-bd-badge="' + style + '">' + inner + '</div>';
            }
            function updateDots(i){
                if(!dotsWrap) return;
                var dots = dotsWrap.querySelectorAll('.bd-shop-dot');
                dots.forEach(function(d, di){
                    if(di === i){
                        d.style.width   = '22px';
                        d.style.background = 'var(--color-primary)';
                    } else {
                        d.style.width   = '7px';
                        d.style.background = 'var(--border)';
                    }
                });
                /* click on dot */
                dots.forEach(function(d){
                    d.onclick = function(){ goTo(parseInt(this.dataset.index)); };
                });
            }

            /* ---- Render card ---- */
            function updateBigCard(i){
                if(!container) return;
                var p = data[i];

                var imgWrap = container.children[0];
                imgWrap.innerHTML = '';

                /* Sale badge */
                if(p.on_sale && p.discount > 0){
                    imgWrap.insertAdjacentHTML('beforeend', buildBookmarkHTML(p.discount, 'md'));
                }

                if(p.image){
                    var img = document.createElement('img');
                    img.src = p.image;
                    img.alt = p.title;
                    img.style.cssText = 'width:100%;height:100%;object-fit:cover;transition:opacity .35s;';
                    img.style.opacity = '0';
                    imgWrap.appendChild(img);
                    setTimeout(function(){ img.style.opacity = '1'; }, 16);
                } else {
                    imgWrap.innerHTML += '<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;opacity:.15;"><?php echo bd_icon("tag",80,80); ?></div>';
                }

                var info = container.children[1];
                info.querySelector('h3').textContent = p.title;
                info.querySelector('p').textContent  = p.desc;
                info.querySelector('div[style*="1.65rem"]').innerHTML = p.price;
                info.querySelector('a.btn-gradient').href = p.link || '#';

                var stars = info.querySelector('div[style*="fbbf24"]');
                if(stars){
                    stars.innerHTML = '';
                    for(var s=1;s<=5;s++) stars.innerHTML += (s<=Math.floor(p.rating))?'★':'☆';
                }

                updateDots(i);
            }

            function goTo(i){
                idx = (i + total) % total;
                updateBigCard(idx);
            }

            /* ---- Touch / Mouse swipe on image ---- */
            function addSwipe(el){
                var startX = 0, startY = 0, isDragging = false, moved = false;

                /* Pointer events (covers mouse + touch + stylus) */
                el.addEventListener('pointerdown', function(e){
                    startX = e.clientX;
                    startY = e.clientY;
                    isDragging = true;
                    moved = false;
                    el.style.cursor = 'grabbing';
                    el.setPointerCapture(e.pointerId);
                }, {passive:true});

                el.addEventListener('pointermove', function(e){
                    if(!isDragging) return;
                    if(Math.abs(e.clientX - startX) > 8) moved = true;
                }, {passive:true});

                el.addEventListener('pointerup', function(e){
                    if(!isDragging) return;
                    isDragging = false;
                    el.style.cursor = 'grab';
                    if(!moved) return;
                    var diff = startX - e.clientX;
                    if(Math.abs(diff) > 40){
                        goTo(diff > 0 ? idx + 1 : idx - 1);
                    }
                }, {passive:true});

                /* Prevent image drag ghost */
                el.addEventListener('dragstart', function(e){ e.preventDefault(); });
            }

            /* Init */
            if(container && total > 1){
                var imgWrap = container.children[0];
                imgWrap.style.cursor = 'grab';
                addSwipe(imgWrap);
                updateDots(0);

                /* Also swipe on the full card */
                addSwipe(container);
            }
        })();
        </script>

    <?php elseif ( $layout === 'horizontal-scroll' ) : ?>
        <!-- HORIZONTAL SCROLLABLE SLIDER (RTL / LTR friendly) -->
        <div class="shop-horizontal-scroll" style="overflow-x:auto;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch;padding:8px 0;">
            <div style="display:flex;gap:22px;min-width:max-content;padding:0 8px;">
                <?php foreach ( $products_list as $prod ) : ?>
                    <div style="flex:0 0 280px;scroll-snap-align:start;">
                        <?php bd_render_product_card_html( $prod ); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    <?php else : ?>
        <!-- GRID -->
        <div class="products-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:28px;">
            <?php foreach ( $products_list as $prod ) : ?>
                <div class="shop-product-card"><?php bd_render_product_card_html( $prod ); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div style="text-align:center;margin-top:44px;">
        <a href="<?php echo esc_url( class_exists('WooCommerce') ? wc_get_page_permalink('shop') : '#_shop' ); ?>" class="btn-gradient">
            <?php echo bd_icon( 'tag', 16, 16 ); ?> <?php esc_html_e( 'Browse Full Store', 'baloch-diamond' ); ?>
        </a>
    </div>
</section>
