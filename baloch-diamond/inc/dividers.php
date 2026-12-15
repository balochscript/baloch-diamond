<?php
/**
 * Animated dividers (under header / above footer / around sections).
 *
 * @package Baloch_Diamond
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function bd_get_divider_style_choices() {
    return array(
        'none'             => __( 'None (Disabled)', 'baloch-diamond' ),
        'shimmer-line'     => __( 'Gradient Shimmer Line', 'baloch-diamond' ),
        'neon-pulse'       => __( 'Neon Pulse Glow', 'baloch-diamond' ),
        'soft-wave'        => __( 'Soft Wave (SVG)', 'baloch-diamond' ),
        'double-wave'      => __( 'Double Wave Parallax', 'baloch-diamond' ),
        'marching-dots'    => __( 'Marching Dots', 'baloch-diamond' ),
        'marching-dashes'  => __( 'Marching Dashes', 'baloch-diamond' ),
        'diamond-strip'    => __( 'Balochi Diamond Strip', 'baloch-diamond' ),
        'sweep-beam'       => __( 'Sweeping Light Beam', 'baloch-diamond' ),
        'equalizer'        => __( 'Equalizer Bars', 'baloch-diamond' ),
        'twinkle-stars'    => __( 'Twinkle Starfield', 'baloch-diamond' ),
        'slanted-stripes'  => __( 'Moving Slanted Stripes', 'baloch-diamond' ),
        'zigzag'           => __( 'Animated Zigzag', 'baloch-diamond' ),
        'bokeh'            => __( 'Floating Bokeh Bubbles', 'baloch-diamond' ),
        'aurora'           => __( 'Aurora Glow', 'baloch-diamond' ),
        'embroidery'       => __( 'Embroidery Stitch (Dashed)', 'baloch-diamond' ),
        'scanner'          => __( 'Scanner Line', 'baloch-diamond' ),
        'heartbeat'        => __( 'Pulse / Heartbeat Line', 'baloch-diamond' ),
        'comet-trail'      => __( 'Comet Trail', 'baloch-diamond' ),
        'sparkle-drift'    => __( 'Sparkle Drift', 'baloch-diamond' ),
        'pixel-run'        => __( 'Pixel Blocks Run', 'baloch-diamond' ),
        'ribbon-fold'      => __( 'Ribbon Fold', 'baloch-diamond' ),
        'morph-blob'       => __( 'Morphing Blob Edge', 'baloch-diamond' ),
        'electric-arc'     => __( 'Electric Arc', 'baloch-diamond' ),
        'flowing-arrows'   => __( 'Flowing Arrows', 'baloch-diamond' ),
        'contour-lines'    => __( 'Contour Lines Drift', 'baloch-diamond' ),
        'geo-shapes'       => __( 'Rotating Geometric Shapes', 'baloch-diamond' ),
        'orbital-dots'     => __( 'Orbital Dots (Ping-Pong)', 'baloch-diamond' ),
        'minimal-fade'     => __( 'Minimal Gradient Fade', 'baloch-diamond' ),
        'layered-hills'    => __( 'Layered Hills (Parallax)', 'baloch-diamond' ),
        'rising-sparks'    => __( 'Rising Sparks', 'baloch-diamond' ),
    );
}

/**
 * Locations where a divider can be shown.
 * key => [label, group]
 */
function bd_get_divider_locations() {
    $locations = array(
        'under_header' => array( 'label' => __( 'Under Header (Global)', 'baloch-diamond' ), 'group' => 'global' ),
        'above_footer' => array( 'label' => __( 'Above Footer (Global)', 'baloch-diamond' ), 'group' => 'global' ),
    );

    $sections = array(
        'slider'     => __( 'Hero Slider', 'baloch-diamond' ),
        'shop'       => __( 'Shop Section', 'baloch-diamond' ),
        'forum'      => __( 'Forum Section', 'baloch-diamond' ),
        'portfolio'  => __( 'Portfolio Section', 'baloch-diamond' ),
        'blog'       => __( 'Blog Section', 'baloch-diamond' ),
        'topics'     => __( 'Topics Section', 'baloch-diamond' ),
        'tags'       => __( 'Tags Section', 'baloch-diamond' ),
        'archive'    => __( 'Archive Section', 'baloch-diamond' ),
        'resources'  => __( 'Resources Section', 'baloch-diamond' ),
        'team'       => __( 'Team Section', 'baloch-diamond' ),
        'newsletter' => __( 'Newsletter Section', 'baloch-diamond' ),
        'members'    => __( 'Members Section', 'baloch-diamond' ),
    );

    foreach ( $sections as $key => $label ) {
        $locations[ 'before_' . $key ] = array(
            'label' => sprintf( __( 'Before %s', 'baloch-diamond' ), $label ),
            'group' => $key,
        );
        $locations[ 'after_' . $key ] = array(
            'label' => sprintf( __( 'After %s', 'baloch-diamond' ), $label ),
            'group' => $key,
        );
    }

    return $locations;
}

function bd_get_divider_settings( $location ) {
    $location = sanitize_key( $location );
    $style    = get_theme_mod( 'bd_divider_' . $location . '_style', 'none' );
    $allowed  = array_keys( bd_get_divider_style_choices() );
    if ( ! in_array( $style, $allowed, true ) ) {
        $style = 'none';
    }

    $color1 = sanitize_hex_color( get_theme_mod( 'bd_divider_' . $location . '_color1', '' ) );
    $color2 = sanitize_hex_color( get_theme_mod( 'bd_divider_' . $location . '_color2', '' ) );
    $color1 = $color1 ? $color1 : '#38bdf8';
    $color2 = $color2 ? $color2 : '#f97316';

    $height = absint( get_theme_mod( 'bd_divider_' . $location . '_height', 16 ) );
    if ( $height < 4 ) { $height = 4; }
    if ( $height > 120 ) { $height = 120; }

    $speed = floatval( get_theme_mod( 'bd_divider_' . $location . '_speed', 3 ) );
    if ( $speed < 0.2 ) { $speed = 0.2; }
    if ( $speed > 20 ) { $speed = 20; }

    $opacity = absint( get_theme_mod( 'bd_divider_' . $location . '_opacity', 100 ) );
    if ( $opacity > 100 ) { $opacity = 100; }

    return array(
        'style'   => $style,
        'color1'  => $color1,
        'color2'  => $color2,
        'height'  => $height,
        'speed'   => $speed,
        'opacity' => $opacity,
    );
}

function bd_divider_is_enabled( $location ) {
    $s = bd_get_divider_settings( $location );
    return ( $s['style'] !== 'none' );
}

/**
 * Return inner markup for a divider style.
 */
function bd_divider_inner_html( $style ) {
    switch ( $style ) {
        case 'shimmer-line':
            return '<span class="bd-div__line bd-div__line--shimmer"></span>';
        case 'neon-pulse':
            return '<span class="bd-div__line bd-div__line--neon"></span>';
        case 'soft-wave':
            return '<span class="bd-div__wave"><svg viewBox="0 0 1200 20" preserveAspectRatio="none"><path d="M0,10 C150,20 350,0 600,10 C850,20 1050,0 1200,10 L1200,20 L0,20 Z" class="bd-div__fill"/><path d="M0,12 C150,2 350,22 600,12 C850,2 1050,22 1200,12" fill="none" class="bd-div__stroke" stroke-width="1.5"/></svg></span>';
        case 'double-wave':
            return '<span class="bd-div__wave bd-div__wave--a"><svg viewBox="0 0 1200 24" preserveAspectRatio="none"><path d="M0,14 C100,24 200,4 300,14 C400,24 500,4 600,14 C700,24 800,4 900,14 C1000,24 1100,4 1200,14 L1200,24 L0,24 Z" class="bd-div__fill"/></svg></span><span class="bd-div__wave bd-div__wave--b"><svg viewBox="0 0 1200 24" preserveAspectRatio="none"><path d="M0,16 C120,6 240,26 360,16 C480,6 600,26 720,16 C840,6 960,26 1080,16 C1140,11 1170,21 1200,16 L1200,24 L0,24 Z" class="bd-div__fill2"/></svg></span>';
        case 'marching-dots':
            return '<span class="bd-div__dots"></span>';
        case 'marching-dashes':
            return '<span class="bd-div__dashes"></span>';
        case 'diamond-strip':
            return '<span class="bd-div__diamonds"></span>';
        case 'sweep-beam':
            return '<span class="bd-div__beam"><span class="bd-div__beam-run"></span></span>';
        case 'equalizer':
            $bars = '';
            for ( $i = 0; $i < 40; $i++ ) { $bars .= '<i></i>'; }
            return '<span class="bd-div__eq">' . $bars . '</span>';
        case 'twinkle-stars':
            $stars = '';
            for ( $i = 0; $i < 24; $i++ ) {
                $left = ( $i * 4.2 + 2 );
                $top = 15 + ( ( $i * 17 ) % 65 );
                $delay = fmod( $i * 0.23, 2.2 );
                $dur = 1.6 + fmod( $i * 0.3, 1.4 );
                $stars .= '<i style="left:' . esc_attr( $left ) . '%;top:' . esc_attr( $top ) . '%;animation-delay:' . esc_attr( $delay ) . 's;animation-duration:' . esc_attr( $dur ) . 's"></i>';
            }
            return '<span class="bd-div__stars">' . $stars . '</span>';
        case 'slanted-stripes':
            return '<span class="bd-div__stripes"></span>';
        case 'zigzag':
            return '<span class="bd-div__wave"><svg viewBox="0 0 1200 20" preserveAspectRatio="none"><polyline points="0,10 20,2 40,18 60,2 80,18 100,2 120,18 140,2 160,18 180,2 200,18 220,2 240,18 260,2 280,18 300,2 320,18 340,2 360,18 380,2 400,18 420,2 440,18 460,2 480,18 500,2 520,18 540,2 560,18 580,2 600,10 620,2 640,18 660,2 680,18 700,2 720,18 740,2 760,18 780,2 800,18 820,2 840,18 860,2 880,18 900,2 920,18 940,2 960,18 980,2 1000,18 1020,2 1040,18 1060,2 1080,18 1100,2 1120,18 1140,2 1160,18 1180,2 1200,10" fill="none" class="bd-div__stroke" stroke-width="2" stroke-linejoin="miter"/></svg></span>';
        case 'bokeh':
            $items = '';
            for ( $i = 0; $i < 14; $i++ ) {
                $size = 10 + ( ( $i * 7 ) % 20 );
                $left = $i * 7 + 3;
                $top = 10 + ( ( $i * 13 ) % 55 );
                $delay = fmod( $i * 0.37, 4 );
                $dur = 4 + ( $i % 3 );
                $items .= '<i style="width:' . esc_attr( $size ) . 'px;height:' . esc_attr( $size ) . 'px;left:' . esc_attr( $left ) . '%;top:' . esc_attr( $top ) . '%;animation-delay:' . esc_attr( $delay ) . 's;animation-duration:' . esc_attr( $dur ) . 's"></i>';
            }
            return '<span class="bd-div__bokeh">' . $items . '</span>';
        case 'aurora':
            return '<span class="bd-div__aurora"><span class="bd-div__aurora-a"></span><span class="bd-div__aurora-b"></span></span>';
        case 'embroidery':
            return '<span class="bd-div__stitch"></span>';
        case 'scanner':
            return '<span class="bd-div__scanner"><span class="bd-div__scanner-run"></span></span>';
        case 'heartbeat':
            return '<span class="bd-div__wave"><svg viewBox="0 0 1200 24" preserveAspectRatio="none"><polyline points="0,12 80,12 100,12 115,3 130,21 145,12 220,12 300,12 315,3 330,21 345,12 420,12 500,12 515,3 530,21 545,12 600,12 680,12 700,12 715,3 730,21 745,12 820,12 900,12 915,3 930,21 945,12 1020,12 1100,12 1115,3 1130,21 1145,12 1200,12" fill="none" class="bd-div__stroke" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';
        case 'comet-trail':
            return '<span class="bd-div__comets"><i></i><i></i><i></i></span>';
        case 'sparkle-drift':
            $items = '';
            for ( $i = 0; $i < 16; $i++ ) {
                $left = ( $i * 8 ) % 100;
                $top = 20 + ( ( $i * 19 ) % 60 );
                $delay = fmod( $i * 0.31, 3.5 );
                $dur = 2.8 + ( $i % 4 ) * 0.5;
                $items .= '<i style="left:' . esc_attr( $left ) . '%;top:' . esc_attr( $top ) . '%;animation-delay:' . esc_attr( $delay ) . 's;animation-duration:' . esc_attr( $dur ) . 's"></i>';
            }
            return '<span class="bd-div__sparkles">' . $items . '</span>';
        case 'pixel-run':
            $items = '';
            for ( $i = 0; $i < 90; $i++ ) { $items .= '<i></i>'; }
            return '<span class="bd-div__pixels">' . $items . '</span>';
        case 'ribbon-fold':
            return '<span class="bd-div__ribbon"></span>';
        case 'morph-blob':
            return '<span class="bd-div__morph"><svg viewBox="0 0 1200 40" preserveAspectRatio="none"><path d="M0,20 C150,5 300,35 450,20 C600,5 750,35 900,20 C1050,5 1150,30 1200,20 L1200,40 L0,40 Z" class="bd-div__fill"/><path d="M0,20 C150,5 300,35 450,20 C600,5 750,35 900,20 C1050,5 1150,30 1200,20" fill="none" class="bd-div__stroke" stroke-width="1.5"/></svg></span>';
        case 'electric-arc':
            return '<span class="bd-div__wave"><svg viewBox="0 0 1200 24" preserveAspectRatio="none"><polyline points="0,12 40,12 55,4 70,20 90,6 105,18 130,12 200,12 240,12 255,5 270,19 290,7 305,17 330,12 400,12 440,12 455,4 470,20 490,6 505,18 530,12 600,12 640,12 655,4 670,20 690,6 705,18 730,12 800,12 840,12 855,5 870,19 890,7 905,17 930,12 1000,12 1040,12 1055,4 1070,20 1090,6 1105,18 1130,12 1200,12" fill="none" class="bd-div__stroke bd-div__stroke--arc" stroke-width="1.8" stroke-linejoin="round"/></svg></span>';
        case 'flowing-arrows':
            $items = '';
            for ( $i = 0; $i < 100; $i++ ) { $items .= '<span>›</span>'; }
            return '<span class="bd-div__arrows">' . $items . '</span>';
        case 'contour-lines':
            return '<span class="bd-div__contours"></span>';
        case 'geo-shapes':
            $items = '';
            for ( $i = 0; $i < 18; $i++ ) { $items .= '<i></i>'; }
            return '<span class="bd-div__geo">' . $items . '</span>';
        case 'orbital-dots':
            return '<span class="bd-div__orbit-track"><i></i><i></i></span>';
        case 'minimal-fade':
            return '<span class="bd-div__fade"></span>';
        case 'layered-hills':
            return '<span class="bd-div__wave"><svg viewBox="0 0 1200 28" preserveAspectRatio="none"><path d="M0,28 L0,18 C120,8 240,28 360,16 C480,4 600,24 720,14 C840,4 960,22 1080,12 L1200,18 L1200,28 Z" class="bd-div__fill" opacity=".35"/><path d="M0,28 L0,22 C100,14 200,28 320,20 C440,12 560,28 680,18 C800,8 920,26 1040,18 L1200,22 L1200,28 Z" class="bd-div__fill2" opacity=".35"/><path d="M0,20 C100,12 200,28 320,20 C440,12 560,28 680,18 C800,8 920,26 1040,18 L1200,22" fill="none" class="bd-div__stroke" stroke-width="1.2"/></svg></span>';
        case 'rising-sparks':
            $items = '';
            for ( $i = 0; $i < 20; $i++ ) {
                $left = $i * 5 + 2;
                $h = 8 + ( ( $i * 5 ) % 14 );
                $delay = fmod( $i * 0.18, 2.2 );
                $dur = 1.6 + ( $i % 4 ) * 0.35;
                $items .= '<i style="left:' . esc_attr( $left ) . '%;height:' . esc_attr( $h ) . 'px;animation-delay:' . esc_attr( $delay ) . 's;animation-duration:' . esc_attr( $dur ) . 's"></i>';
            }
            return '<span class="bd-div__sparks">' . $items . '</span>';
        default:
            return '';
    }
}

/**
 * Render a divider for a location.
 */
function bd_render_divider( $location ) {
    $s = bd_get_divider_settings( $location );
    if ( $s['style'] === 'none' ) {
        return;
    }

    $classes = array(
        'bd-divider',
        'bd-divider--' . sanitize_html_class( $s['style'] ),
        'bd-divider--loc-' . sanitize_html_class( $location ),
    );

    $style_attr = sprintf(
        '--bd-div-h:%dpx;--bd-div-speed:%ss;--bd-div-c1:%s;--bd-div-c2:%s;--bd-div-o:%s;',
        (int) $s['height'],
        esc_attr( $s['speed'] ),
        esc_attr( $s['color1'] ),
        esc_attr( $s['color2'] ),
        esc_attr( $s['opacity'] / 100 )
    );

    echo '<div class="' . esc_attr( implode( ' ', $classes ) ) . '" style="' . esc_attr( $style_attr ) . '" aria-hidden="true" data-bd-divider="' . esc_attr( $s['style'] ) . '">';
    echo bd_divider_inner_html( $s['style'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped internally
    echo '</div>';
}

/**
 * Check if any divider is enabled (used to decide enqueue).
 */
function bd_any_divider_enabled() {
    static $enabled = null;
    if ( $enabled !== null ) {
        return $enabled;
    }
    $enabled = false;
    foreach ( bd_get_divider_locations() as $key => $loc ) {
        if ( bd_divider_is_enabled( $key ) ) {
            $enabled = true;
            break;
        }
    }
    return $enabled;
}
