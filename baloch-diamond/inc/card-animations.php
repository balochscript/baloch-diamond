<?php
/**
 * Card Animations & Touch Effects
 *
 * @package Baloch_Diamond
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Animation options.
 */
function bd_card_animation_options() {
    return array(
        'none'          => esc_html__( 'None', 'baloch-diamond' ),
        'glow'          => esc_html__( 'Glow Pulse Border', 'baloch-diamond' ),
        'rotate-border' => esc_html__( 'Rotating Gradient Border', 'baloch-diamond' ),
        'shimmer'       => esc_html__( 'Shimmer Sweep', 'baloch-diamond' ),
        'lift'          => esc_html__( 'Float / Levitate', 'baloch-diamond' ),
        'border-draw'   => esc_html__( 'Border Draw (Auto Loop)', 'baloch-diamond' ),
        'neon-dash'     => esc_html__( 'Neon Dash Border', 'baloch-diamond' ),
        'tilt'          => esc_html__( '3D Rock / Tilt', 'baloch-diamond' ),
        'pulse-ring'    => esc_html__( 'Pulse Ring', 'baloch-diamond' ),
        'corners'       => esc_html__( 'Corner Accents', 'baloch-diamond' ),
        'gradient-flow' => esc_html__( 'Gradient Border Flow', 'baloch-diamond' ),
        'shooting-star' => esc_html__( 'Shooting Star (Trail)', 'baloch-diamond' ),
    );
}

/**
 * Touch/reaction options.
 */
function bd_card_touch_options() {
    return array(
        'none'       => esc_html__( 'None', 'baloch-diamond' ),
        'ripple'     => esc_html__( 'Ripple Tap', 'baloch-diamond' ),
        'press-pop'  => esc_html__( 'Press & Pop', 'baloch-diamond' ),
        'flip-peek'  => esc_html__( 'Flip Peek', 'baloch-diamond' ),
        'glow-burst' => esc_html__( 'Glow Burst', 'baloch-diamond' ),
        'shake'      => esc_html__( 'Shake', 'baloch-diamond' ),
        'rotate-pop' => esc_html__( 'Rotate Pop', 'baloch-diamond' ),
        'border-flash' => esc_html__( 'Border Flash', 'baloch-diamond' ),
        'bounce-up'  => esc_html__( 'Bounce Up', 'baloch-diamond' ),
        'tilt-press' => esc_html__( 'Tilt Press', 'baloch-diamond' ),
        'spark-burst' => esc_html__( 'Spark Burst', 'baloch-diamond' ),
    );
}

/**
 * Card context groups (Customizer sections/groups).
 */
function bd_card_contexts() {
    return array(
        'blog' => array(
            'label'    => esc_html__( 'Post Cards (Blog / Archive)', 'baloch-diamond' ),
            'selector' => '.post-card',
        ),
        'related' => array(
            'label'    => esc_html__( 'Related Post Cards', 'baloch-diamond' ),
            'selector' => '.related-post-card',
        ),
        'portfolio' => array(
            'label'    => esc_html__( 'Portfolio / Project Cards', 'baloch-diamond' ),
            'selector' => '.project-card:not(.product-card)',
        ),
        'topics' => array(
            'label'    => esc_html__( 'Topic / Category Cards', 'baloch-diamond' ),
            'selector' => '.topic-card',
        ),
        'team' => array(
            'label'    => esc_html__( 'Team Cards', 'baloch-diamond' ),
            'selector' => '.team-card',
        ),
        'shop' => array(
            'label'    => esc_html__( 'Shop / Product Cards', 'baloch-diamond' ),
            'selector' => '.product-card',
        ),
        'forum' => array(
            'label'    => esc_html__( 'Forum / Topic Cards', 'baloch-diamond' ),
            'selector' => '.forum-topic-card',
        ),
        'resources' => array(
            'label'    => esc_html__( 'Resource / Doc Cards', 'baloch-diamond' ),
            'selector' => '.doc-card',
        ),
        'members' => array(
            'label'    => esc_html__( 'Member Cards', 'baloch-diamond' ),
            'selector' => '.member-card',
        ),
        'archive' => array(
            'label'    => esc_html__( 'Archive Cards', 'baloch-diamond' ),
            'selector' => '.archive-stat-card, .archive-month-card',
        ),
    );
}

/**
 * Sanitize animation choice.
 */
function bd_sanitize_card_animation( $value ) {
    $choices = bd_card_animation_options();
    return isset( $choices[ $value ] ) ? $value : 'none';
}

/**
 * Sanitize touch choice.
 */
function bd_sanitize_card_touch( $value ) {
    $choices = bd_card_touch_options();
    return isset( $choices[ $value ] ) ? $value : 'none';
}

/**
 * Sanitize color mode.
 */
function bd_sanitize_card_color_mode( $value ) {
    return in_array( $value, array( 'theme', 'custom' ), true ) ? $value : 'theme';
}

/**
 * Sanitize color style.
 */
function bd_sanitize_card_color_style( $value ) {
    return in_array( $value, array( 'single', 'gradient' ), true ) ? $value : 'gradient';
}

/**
 * Sanitize speed (ms).
 */
function bd_sanitize_card_speed( $value ) {
    $v = absint( $value );
    if ( $v < 100 ) {
        $v = 100;
    }
    if ( $v > 20000 ) {
        $v = 20000;
    }
    return $v;
}

/**
 * Get resolved card settings for a context and optional post.
 */
function bd_get_card_settings( $context = 'blog', $post_id = 0 ) {
    $global = array(
        'animation'      => bd_sanitize_card_animation( get_theme_mod( 'bd_card_anim_global', 'none' ) ),
        'touch'          => bd_sanitize_card_touch( get_theme_mod( 'bd_card_touch_global', 'none' ) ),
        'speed'          => bd_sanitize_card_speed( get_theme_mod( 'bd_card_speed_global', 800 ) ),
        'reaction_speed' => bd_sanitize_card_speed( get_theme_mod( 'bd_card_reaction_speed_global', 800 ) ),
        'color_mode'     => bd_sanitize_card_color_mode( get_theme_mod( 'bd_card_color_mode', 'theme' ) ),
        'color_style'    => bd_sanitize_card_color_style( get_theme_mod( 'bd_card_color_style', 'gradient' ) ),
        'color1'         => sanitize_hex_color( get_theme_mod( 'bd_card_color1', '#38bdf8' ) ) ?: '#38bdf8',
        'color2'         => sanitize_hex_color( get_theme_mod( 'bd_card_color2', '#f97316' ) ) ?: '#f97316',
    );

    $contexts = bd_card_contexts();
    if ( ! isset( $contexts[ $context ] ) ) {
        $context = 'blog';
    }

    $anim  = get_theme_mod( "bd_card_anim_{$context}", 'global' );
    $touch = get_theme_mod( "bd_card_touch_{$context}", 'global' );
    $speed = get_theme_mod( "bd_card_speed_{$context}", 0 );
    $rspeed = get_theme_mod( "bd_card_reaction_speed_{$context}", 0 );
    $mode  = get_theme_mod( "bd_card_color_mode_{$context}", 'global' );
    $style = get_theme_mod( "bd_card_color_style_{$context}", 'global' );
    $c1    = get_theme_mod( "bd_card_color1_{$context}", '' );
    $c2    = get_theme_mod( "bd_card_color2_{$context}", '' );

    $resolved = $global;
    if ( $anim !== 'global' ) {
        $resolved['animation'] = bd_sanitize_card_animation( $anim );
    }
    if ( $touch !== 'global' ) {
        $resolved['touch'] = bd_sanitize_card_touch( $touch );
    }
    $speed = absint( $speed );
    if ( $speed >= 100 ) {
        $resolved['speed'] = bd_sanitize_card_speed( $speed );
    }
    $rspeed = absint( $rspeed );
    if ( $rspeed >= 100 ) {
        $resolved['reaction_speed'] = bd_sanitize_card_speed( $rspeed );
    }
    if ( $mode && $mode !== 'global' ) {
        $resolved['color_mode'] = bd_sanitize_card_color_mode( $mode );
        if ( $resolved['color_mode'] === 'custom' ) {
            if ( $style && $style !== 'global' ) {
                $resolved['color_style'] = bd_sanitize_card_color_style( $style );
            }
            if ( $c1 && sanitize_hex_color( $c1 ) ) $resolved['color1'] = sanitize_hex_color( $c1 );
            if ( $c2 && sanitize_hex_color( $c2 ) ) $resolved['color2'] = sanitize_hex_color( $c2 );
        }
    }

    // Per-post override.
    if ( $post_id ) {
        $p_anim   = get_post_meta( $post_id, '_bd_card_anim', true );
        $p_touch  = get_post_meta( $post_id, '_bd_card_touch', true );
        $p_speed  = get_post_meta( $post_id, '_bd_card_speed', true );
        $p_rspeed = get_post_meta( $post_id, '_bd_card_reaction_speed', true );
        $p_mode   = get_post_meta( $post_id, '_bd_card_color_mode', true );
        $p_style  = get_post_meta( $post_id, '_bd_card_color_style', true );
        $p_c1     = get_post_meta( $post_id, '_bd_card_color1', true );
        $p_c2     = get_post_meta( $post_id, '_bd_card_color2', true );

        if ( $p_anim && $p_anim !== 'global' ) {
            $resolved['animation'] = bd_sanitize_card_animation( $p_anim );
        }
        if ( $p_touch && $p_touch !== 'global' ) {
            $resolved['touch'] = bd_sanitize_card_touch( $p_touch );
        }
        if ( $p_speed !== '' && absint( $p_speed ) >= 100 ) {
            $resolved['speed'] = bd_sanitize_card_speed( $p_speed );
        }
        if ( $p_rspeed !== '' && absint( $p_rspeed ) >= 100 ) {
            $resolved['reaction_speed'] = bd_sanitize_card_speed( $p_rspeed );
        }
        if ( $p_mode && $p_mode !== 'global' ) {
            $resolved['color_mode'] = bd_sanitize_card_color_mode( $p_mode );
            if ( $resolved['color_mode'] === 'custom' ) {
                if ( $p_style && $p_style !== 'global' ) {
                    $resolved['color_style'] = bd_sanitize_card_color_style( $p_style );
                }
                if ( $p_c1 && sanitize_hex_color( $p_c1 ) ) $resolved['color1'] = sanitize_hex_color( $p_c1 );
                if ( $p_c2 && sanitize_hex_color( $p_c2 ) ) $resolved['color2'] = sanitize_hex_color( $p_c2 );
            }
        }
    }

    // Resolve theme palette colors.
    if ( $resolved['color_mode'] === 'theme' ) {
        $resolved['color1'] = sanitize_hex_color( get_theme_mod( 'bd_primary_color', '#38bdf8' ) ) ?: '#38bdf8';
        $resolved['color2'] = sanitize_hex_color( get_theme_mod( 'bd_secondary_color', '#f97316' ) ) ?: '#f97316';
        $resolved['color_style'] = 'gradient';
    }

    // If single color mode, mirror color1 to color2.
    if ( $resolved['color_mode'] === 'custom' && ( $resolved['color_style'] ?? 'gradient' ) === 'single' ) {
        $resolved['color2'] = $resolved['color1'];
    }

    return $resolved;
}

/**
 * Build data attributes string for a card.
 * Only emits per-post override attributes when a post actually has overrides.
 * Context-level settings are applied by JS from window.bdCardConfig.
 */
function bd_card_data_attrs( $context = 'blog', $post_id = 0 ) {
    $attrs = ' data-bd-ctx="' . esc_attr( $context ) . '"';

    if ( ! $post_id ) {
        return $attrs;
    }

    $p_anim   = get_post_meta( $post_id, '_bd_card_anim', true );
    $p_touch  = get_post_meta( $post_id, '_bd_card_touch', true );
    $p_speed  = get_post_meta( $post_id, '_bd_card_speed', true );
    $p_rspeed = get_post_meta( $post_id, '_bd_card_reaction_speed', true );
    $p_mode   = get_post_meta( $post_id, '_bd_card_color_mode', true );
    $p_style  = get_post_meta( $post_id, '_bd_card_color_style', true );
    $p_c1     = get_post_meta( $post_id, '_bd_card_color1', true );
    $p_c2     = get_post_meta( $post_id, '_bd_card_color2', true );

    $has_override = false;
    if ( $p_anim && $p_anim !== 'global' ) { $attrs .= ' data-bd-anim="' . esc_attr( bd_sanitize_card_animation( $p_anim ) ) . '"'; $has_override = true; }
    if ( $p_touch && $p_touch !== 'global' ) { $attrs .= ' data-bd-touch="' . esc_attr( bd_sanitize_card_touch( $p_touch ) ) . '"'; $has_override = true; }
    if ( $p_speed !== '' && absint( $p_speed ) >= 100 ) { $attrs .= ' data-bd-speed="' . absint( bd_sanitize_card_speed( $p_speed ) ) . '"'; $has_override = true; }
    if ( $p_rspeed !== '' && absint( $p_rspeed ) >= 100 ) { $attrs .= ' data-bd-reaction-speed="' . absint( bd_sanitize_card_speed( $p_rspeed ) ) . '"'; $has_override = true; }
    if ( $p_mode && $p_mode !== 'global' ) {
        $mode = bd_sanitize_card_color_mode( $p_mode );
        $attrs .= ' data-bd-color-mode="' . esc_attr( $mode ) . '"';
        if ( $mode === 'custom' ) {
            $style = bd_sanitize_card_color_style( $p_style ?: 'gradient' );
            $attrs .= ' data-bd-color-style="' . esc_attr( $style ) . '"';
            if ( $p_c1 && sanitize_hex_color( $p_c1 ) ) $attrs .= ' data-bd-c1="' . esc_attr( sanitize_hex_color( $p_c1 ) ) . '"';
            if ( $p_c2 && sanitize_hex_color( $p_c2 ) ) $attrs .= ' data-bd-c2="' . esc_attr( sanitize_hex_color( $p_c2 ) ) . '"';
        }
        $has_override = true;
    }

    return $attrs;
}

/**
 * Enqueue card animation JS.
 */
function bd_card_animations_enqueue() {
    $path = get_template_directory() . '/assets/js/card-animations.js';
    $ver  = file_exists( $path ) ? BD_VERSION . '.' . filemtime( $path ) : BD_VERSION;
    wp_enqueue_script( 'bd-card-animations', get_template_directory_uri() . '/assets/js/card-animations.js', array(), $ver, true );
}
add_action( 'wp_enqueue_scripts', 'bd_card_animations_enqueue', 20 );

/**
 * Print card animation config for front-end JS.
 */
function bd_card_print_body_config_script() {
    $contexts = bd_card_contexts();
    $config = array();
    foreach ( $contexts as $key => $ctx ) {
        $config[ $key ] = array(
            'selector' => $ctx['selector'],
            'settings' => bd_get_card_settings( $key, 0 ),
        );
    }
    ?>
    <script>
    window.bdCardConfig = <?php echo wp_json_encode( array( 'contexts' => $config ) ); ?>;
    </script>
    <?php
}
add_action( 'wp_footer', 'bd_card_print_body_config_script', 5 );

/**
 * Add meta box for per-post card animation.
 */
function bd_card_add_meta_boxes() {
    $post_types = get_post_types( array( 'public' => true ), 'names' );
    foreach ( $post_types as $pt ) {
        if ( $pt === 'attachment' ) {
            continue;
        }
        add_meta_box(
            'bd_card_animation_meta',
            esc_html__( '🎴 Card Animation (Baloch Diamond)', 'baloch-diamond' ),
            'bd_card_render_meta_box',
            $pt,
            'side',
            'default'
        );
    }
}
add_action( 'add_meta_boxes', 'bd_card_add_meta_boxes' );

/**
 * Render meta box.
 */
function bd_card_render_meta_box( $post ) {
    wp_nonce_field( 'bd_card_meta_save', 'bd_card_meta_nonce' );

    $anim   = get_post_meta( $post->ID, '_bd_card_anim', true ) ?: 'global';
    $touch  = get_post_meta( $post->ID, '_bd_card_touch', true ) ?: 'global';
    $speed  = get_post_meta( $post->ID, '_bd_card_speed', true );
    $rspeed = get_post_meta( $post->ID, '_bd_card_reaction_speed', true );
    $mode   = get_post_meta( $post->ID, '_bd_card_color_mode', true ) ?: 'global';
    $style  = get_post_meta( $post->ID, '_bd_card_color_style', true ) ?: 'gradient';
    $c1     = get_post_meta( $post->ID, '_bd_card_color1', true ) ?: '#38bdf8';
    $c2     = get_post_meta( $post->ID, '_bd_card_color2', true ) ?: '#f97316';

    $anim_options = array( 'global' => esc_html__( '— Use Section/Global Setting —', 'baloch-diamond' ) ) + bd_card_animation_options();
    $touch_options = array( 'global' => esc_html__( '— Use Section/Global Setting —', 'baloch-diamond' ) ) + bd_card_touch_options();
    ?>
    <p>
        <label for="bd_card_anim" style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Animation', 'baloch-diamond' ); ?></label>
        <select name="bd_card_anim" id="bd_card_anim" style="width:100%;">
            <?php foreach ( $anim_options as $val => $label ) : ?>
                <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $anim, $val ); ?>><?php echo esc_html( $label ); ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="bd_card_touch" style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Touch / Click Reaction', 'baloch-diamond' ); ?></label>
        <select name="bd_card_touch" id="bd_card_touch" style="width:100%;">
            <?php foreach ( $touch_options as $val => $label ) : ?>
                <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $touch, $val ); ?>><?php echo esc_html( $label ); ?></option>
            <?php endforeach; ?>
        </select>
    </p>
    <p>
        <label for="bd_card_speed" style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Animation Speed (ms)', 'baloch-diamond' ); ?></label>
        <input type="number" name="bd_card_speed" id="bd_card_speed" min="0" max="20000" step="50" value="<?php echo esc_attr( $speed !== '' ? absint( $speed ) : 0 ); ?>" style="width:100%;" placeholder="1200">
        <span style="display:block;font-size:11px;color:#888;margin-top:4px;"><?php esc_html_e( 'Animation duration in milliseconds (e.g. 1200). 0 = use section/global animation speed.', 'baloch-diamond' ); ?></span>
    </p>
    <p>
        <label for="bd_card_reaction_speed" style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Reaction Speed (ms)', 'baloch-diamond' ); ?></label>
        <input type="number" name="bd_card_reaction_speed" id="bd_card_reaction_speed" min="0" max="20000" step="50" value="<?php echo esc_attr( $rspeed !== '' ? absint( $rspeed ) : 0 ); ?>" style="width:100%;" placeholder="800">
        <span style="display:block;font-size:11px;color:#888;margin-top:4px;"><?php esc_html_e( 'Touch/click reaction duration in milliseconds (e.g. 800). 0 = use section/global reaction speed.', 'baloch-diamond' ); ?></span>
    </p>
    <p>
        <label for="bd_card_color_mode" style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Color Mode', 'baloch-diamond' ); ?></label>
        <select name="bd_card_color_mode" id="bd_card_color_mode" style="width:100%;">
            <option value="global" <?php selected( $mode, 'global' ); ?>><?php esc_html_e( '— Use Global Setting —', 'baloch-diamond' ); ?></option>
            <option value="theme" <?php selected( $mode, 'theme' ); ?>><?php esc_html_e( 'Theme Palette (Primary/Secondary)', 'baloch-diamond' ); ?></option>
            <option value="custom" <?php selected( $mode, 'custom' ); ?>><?php esc_html_e( 'Custom Colors', 'baloch-diamond' ); ?></option>
        </select>
    </p>
    <p class="bd-card-color-style-row">
        <label for="bd_card_color_style" style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Color Style', 'baloch-diamond' ); ?></label>
        <select name="bd_card_color_style" id="bd_card_color_style" style="width:100%;">
            <option value="gradient" <?php selected( $style, 'gradient' ); ?>><?php esc_html_e( 'Gradient (2 Colors)', 'baloch-diamond' ); ?></option>
            <option value="single" <?php selected( $style, 'single' ); ?>><?php esc_html_e( 'Single Color', 'baloch-diamond' ); ?></option>
        </select>
    </p>
    <p class="bd-card-color1-row">
        <label for="bd_card_color1" style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Color 1', 'baloch-diamond' ); ?></label>
        <input type="color" name="bd_card_color1" id="bd_card_color1" value="<?php echo esc_attr( $c1 ); ?>" style="width:100%;height:38px;padding:2px;">
    </p>
    <p class="bd-card-color2-row">
        <label for="bd_card_color2" style="font-weight:600;display:block;margin-bottom:4px;"><?php esc_html_e( 'Color 2 (Gradient)', 'baloch-diamond' ); ?></label>
        <input type="color" name="bd_card_color2" id="bd_card_color2" value="<?php echo esc_attr( $c2 ); ?>" style="width:100%;height:38px;padding:2px;">
    </p>
    <p style="font-size:11px;color:#777;margin:8px 0 0;"><?php esc_html_e( 'These settings apply to this post\'s card wherever it appears.', 'baloch-diamond' ); ?></p>
    <script>
    (function(){
        var mode = document.getElementById('bd_card_color_mode');
        var style = document.getElementById('bd_card_color_style');
        if(!mode || !style) return;
        function sync(){
            var isCustom = mode.value === 'custom';
            var isGradient = style.value !== 'single';
            document.querySelectorAll('.bd-card-color-style-row,.bd-card-color1-row,.bd-card-color2-row').forEach(function(el){ el.style.display = isCustom ? '' : 'none'; });
            document.querySelectorAll('.bd-card-color2-row').forEach(function(el){ el.style.display = (isCustom && isGradient) ? '' : 'none'; });
        }
        mode.addEventListener('change', sync);
        style.addEventListener('change', sync);
        sync();
    })();
    </script>
    <?php
}

function bd_card_save_meta_box( $post_id ) {
    if ( ! isset( $_POST['bd_card_meta_nonce'] ) || ! wp_verify_nonce( $_POST['bd_card_meta_nonce'], 'bd_card_meta_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $anim   = isset( $_POST['bd_card_anim'] ) ? sanitize_text_field( wp_unslash( $_POST['bd_card_anim'] ) ) : 'global';
    $touch  = isset( $_POST['bd_card_touch'] ) ? sanitize_text_field( wp_unslash( $_POST['bd_card_touch'] ) ) : 'global';
    $speed  = isset( $_POST['bd_card_speed'] ) ? absint( $_POST['bd_card_speed'] ) : 0;
    $rspeed = isset( $_POST['bd_card_reaction_speed'] ) ? absint( $_POST['bd_card_reaction_speed'] ) : 0;
    $mode   = isset( $_POST['bd_card_color_mode'] ) ? sanitize_text_field( wp_unslash( $_POST['bd_card_color_mode'] ) ) : 'global';
    $style  = isset( $_POST['bd_card_color_style'] ) ? sanitize_text_field( wp_unslash( $_POST['bd_card_color_style'] ) ) : 'gradient';
    $c1     = isset( $_POST['bd_card_color1'] ) ? sanitize_hex_color( wp_unslash( $_POST['bd_card_color1'] ) ) : '';
    $c2     = isset( $_POST['bd_card_color2'] ) ? sanitize_hex_color( wp_unslash( $_POST['bd_card_color2'] ) ) : '';

    $anim_allowed = array_merge( array( 'global' ), array_keys( bd_card_animation_options() ) );
    $touch_allowed = array_merge( array( 'global' ), array_keys( bd_card_touch_options() ) );
    if ( ! in_array( $anim, $anim_allowed, true ) ) $anim = 'global';
    if ( ! in_array( $touch, $touch_allowed, true ) ) $touch = 'global';
    if ( ! in_array( $mode, array( 'global', 'theme', 'custom' ), true ) ) $mode = 'global';
    if ( ! in_array( $style, array( 'single', 'gradient' ), true ) ) $style = 'gradient';
    if ( $speed > 0 && $speed < 100 ) $speed = 100;
    if ( $speed > 20000 ) $speed = 20000;
    if ( $rspeed > 0 && $rspeed < 100 ) $rspeed = 100;
    if ( $rspeed > 20000 ) $rspeed = 20000;

    update_post_meta( $post_id, '_bd_card_anim', $anim );
    update_post_meta( $post_id, '_bd_card_touch', $touch );
    update_post_meta( $post_id, '_bd_card_speed', $speed );
    update_post_meta( $post_id, '_bd_card_reaction_speed', $rspeed );
    update_post_meta( $post_id, '_bd_card_color_mode', $mode );
    update_post_meta( $post_id, '_bd_card_color_style', $style );
    if ( $c1 ) update_post_meta( $post_id, '_bd_card_color1', $c1 );
    if ( $c2 ) update_post_meta( $post_id, '_bd_card_color2', $c2 );
}
add_action( 'save_post', 'bd_card_save_meta_box' );

/**
 * Customizer controls-pane JS: toggle card color controls live when
 * color mode / color style changes (active_callback is server-side only).
 */
function bd_card_customizer_controls_js() {
	$contexts = array( 'global', 'blog', 'related', 'portfolio', 'topics', 'team', 'shop', 'forum', 'resources', 'members', 'archive' );
	?>
	<script>
	(function($){
		if (typeof wp === 'undefined' || !wp.customize) return;
		var contexts = <?php echo wp_json_encode( $contexts ); ?>;
		function bindContext(ctx){
			var modeId  = 'bd_card_color_mode_' + ctx;
			var styleId = 'bd_card_color_style_' + ctx;
			var c1Id    = 'bd_card_color1_' + ctx;
			var c2Id    = 'bd_card_color2_' + ctx;
			function update(){
				var mode  = (wp.customize(modeId)  ? wp.customize(modeId).get()  : 'theme');
				var style = (wp.customize(styleId) ? wp.customize(styleId).get() : 'gradient');
				var isCustom = (mode === 'custom');
				var isGradient = isCustom && (style === 'gradient');
				var styleCtrl = wp.customize.control(styleId);
				var c1Ctrl = wp.customize.control(c1Id);
				var c2Ctrl = wp.customize.control(c2Id);
				if (styleCtrl && styleCtrl.container) styleCtrl.container.toggle(!!isCustom);
				if (c1Ctrl    && c1Ctrl.container)    c1Ctrl.container.toggle(!!isCustom);
				if (c2Ctrl    && c2Ctrl.container)    c2Ctrl.container.toggle(!!isGradient);
			}
			if (wp.customize(modeId))  wp.customize(modeId,  function(v){ v.bind(update); });
			if (wp.customize(styleId)) wp.customize(styleId, function(v){ v.bind(update); });
			wp.customize.bind('ready', update);
			update();
		}
		wp.customize.bind('ready', function(){
			contexts.forEach(bindContext);
		});
	})(jQuery);
	</script>
	<?php
}
add_action( 'customize_controls_print_footer_scripts', 'bd_card_customizer_controls_js' );
