<?php
/**
 * Template helper functions
 *
 * @package Baloch_Diamond
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Background pattern choices.
 */
function bd_get_bg_pattern_choices() {
    return array(
        'none'               => __( 'None', 'baloch-diamond' ),
        'balochi'            => __( 'Balochi Diamonds (Default)', 'baloch-diamond' ),
        'diamond-grid'       => __( 'Diamond Grid', 'baloch-diamond' ),
        'dots'               => __( 'Dots', 'baloch-diamond' ),
        'polka'              => __( 'Polka Dots (Large)', 'baloch-diamond' ),
        'grid'               => __( 'Grid Lines', 'baloch-diamond' ),
        'crosshatch'         => __( 'Crosshatch', 'baloch-diamond' ),
        'diagonal'           => __( 'Diagonal Lines', 'baloch-diamond' ),
        'chevron'            => __( 'Chevron / Zigzag', 'baloch-diamond' ),
        'hexagons'           => __( 'Hexagons', 'baloch-diamond' ),
        'triangles'          => __( 'Triangles', 'baloch-diamond' ),
        'plus'               => __( 'Plus Signs', 'baloch-diamond' ),
        'squares'            => __( 'Squares', 'baloch-diamond' ),
        'rings'              => __( 'Rings / Circles', 'baloch-diamond' ),
        'stars'              => __( 'Stars', 'baloch-diamond' ),
        'waves'              => __( 'Waves', 'baloch-diamond' ),
        'scales'             => __( 'Scales', 'baloch-diamond' ),
        'cross-stitch'       => __( 'Cross Stitch', 'baloch-diamond' ),
        'confetti'           => __( 'Confetti Shapes', 'baloch-diamond' ),
        'isometric'          => __( 'Isometric Cubes', 'baloch-diamond' ),
        'houndstooth'        => __( 'Houndstooth', 'baloch-diamond' ),
        'herringbone'        => __( 'Herringbone', 'baloch-diamond' ),
        'checkerboard'       => __( 'Checkerboard', 'baloch-diamond' ),
        'trellis'            => __( 'Trellis / Moroccan', 'baloch-diamond' ),
        'quatrefoil'         => __( 'Quatrefoil', 'baloch-diamond' ),
        'lattice'            => __( 'Lattice', 'baloch-diamond' ),
        'brick'              => __( 'Brick', 'baloch-diamond' ),
        'weave'              => __( 'Weave / Basket', 'baloch-diamond' ),
        'overlapping-circles'=> __( 'Overlapping Circles', 'baloch-diamond' ),
        'four-point-stars'   => __( 'Four-Point Stars', 'baloch-diamond' ),
        'argyle'             => __( 'Argyle', 'baloch-diamond' ),
        'japanese-seigaiha'  => __( 'Japanese Seigaiha Waves', 'baloch-diamond' ),
        'leaves'             => __( 'Leaves', 'baloch-diamond' ),
        'rosettes'           => __( 'Rosettes / Flowers', 'baloch-diamond' ),
        'zigzag-vertical'    => __( 'Zigzag (Vertical)', 'baloch-diamond' ),
    );
}

/**
 * Build a CSS background-image for the selected pattern.
 */
function bd_get_bg_pattern_css( $style = null, $color1 = null, $color2 = null, $opacity = null, $size = null ) {
    $bd_primary   = sanitize_hex_color( get_theme_mod( 'bd_primary_color', '#38bdf8' ) ) ?: '#38bdf8';
    $bd_secondary = sanitize_hex_color( get_theme_mod( 'bd_secondary_color', '#f97316' ) ) ?: '#f97316';
    $color_mode   = get_theme_mod( 'bd_bg_pattern_color_mode', 'theme' );
    if ( $style === null )   $style   = get_theme_mod( 'bd_bg_pattern_style', 'balochi' );
    if ( $color1 === null ) {
        $c1 = sanitize_hex_color( get_theme_mod( 'bd_bg_pattern_color1', '' ) );
        $color1 = ( $color_mode === 'custom' && $c1 ) ? $c1 : $bd_primary;
    }
    if ( $color2 === null ) {
        $c2 = sanitize_hex_color( get_theme_mod( 'bd_bg_pattern_color2', '' ) );
        $color2 = ( $color_mode === 'custom' && $c2 ) ? $c2 : $bd_secondary;
    }
    if ( $opacity === null ) $opacity = absint( get_theme_mod( 'bd_bg_pattern_opacity', 15 ) );
    if ( $size === null )    $size    = absint( get_theme_mod( 'bd_bg_pattern_size', 60 ) );

    $style = sanitize_key( $style );
    $opacity = max( 0, min( 100, $opacity ) );
    $size = max( 10, min( 300, $size ) );
    $op = round( $opacity / 100, 2 );
    $op2 = round( $op * 0.75, 2 );
    $op3 = round( $op * 0.5, 2 );

    $image = 'none';
    $bg_size = $size . 'px ' . $size . 'px';

    switch ( $style ) {
        case 'none':
            $image = 'none';
            $bg_size = 'auto';
            break;
        case 'balochi':
            $svg = "<svg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'><path d='M30 5 L35 15 L30 25 L25 15Z' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><path d='M10 25 L15 35 L10 45 L5 35Z' fill='none' stroke='{$color2}' stroke-width='0.8' opacity='{$op}'/><path d='M50 25 L55 35 L50 45 L45 35Z' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><path d='M30 45 L35 55 L30 65 L25 55Z' fill='none' stroke='{$color2}' stroke-width='0.8' opacity='{$op}'/><circle cx='30' cy='30' r='2' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'diamond-grid':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 2 L38 20 L20 38 L2 20 Z' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><path d='M20 10 L30 20 L20 30 L10 20 Z' fill='none' stroke='{$color2}' stroke-width='0.6' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'dots':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 20 20'><circle cx='10' cy='10' r='1.8' fill='{$color1}' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = max(10, round($size/2)) . 'px ' . max(10, round($size/2)) . 'px';
            break;
        case 'polka':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'><circle cx='15' cy='15' r='5' fill='{$color1}' opacity='{$op}'/><circle cx='45' cy='45' r='5' fill='{$color2}' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'grid':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M0 40 L40 40 L40 0' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = max(10, round($size*0.7)) . 'px ' . max(10, round($size*0.7)) . 'px';
            break;
        case 'crosshatch':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M0 40 L40 40 L40 0' fill='none' stroke='{$color1}' stroke-width='0.7' opacity='{$op}'/><path d='M0 0 L40 40 M40 0 L0 40' fill='none' stroke='{$color2}' stroke-width='0.4' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'diagonal':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 20 20'><path d='M-2 18 L18 -2 M2 22 L22 2' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = max(10, round($size/2.2)) . 'px ' . max(10, round($size/2.2)) . 'px';
            break;
        case 'chevron':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M0 30 L20 10 L40 30' fill='none' stroke='{$color1}' stroke-width='0.9' opacity='{$op}'/><path d='M0 40 L20 20 L40 40' fill='none' stroke='{$color2}' stroke-width='0.6' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'hexagons':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='56' height='100' viewBox='0 0 56 100'><path d='M28 2 L52 16 L52 44 L28 58 L4 44 L4 16 Z' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><path d='M28 58 L52 72 L52 100 L28 114 L4 100 L4 72 Z' fill='none' stroke='{$color2}' stroke-width='0.8' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = max(10, round($size*0.9)) . 'px ' . max(10, round($size*1.6)) . 'px';
            break;
        case 'triangles':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 4 L36 34 L4 34 Z' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><path d='M20 36 L4 6 L36 6 Z' fill='none' stroke='{$color2}' stroke-width='0.6' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'plus':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 10 L20 30 M10 20 L30 20' stroke='{$color1}' stroke-width='0.9' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = max(10, round($size*0.7)) . 'px ' . max(10, round($size*0.7)) . 'px';
            break;
        case 'squares':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><rect x='6' y='6' width='12' height='12' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><rect x='24' y='24' width='10' height='10' fill='none' stroke='{$color2}' stroke-width='0.7' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'rings':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><circle cx='20' cy='20' r='8' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><circle cx='20' cy='20' r='3' fill='none' stroke='{$color2}' stroke-width='0.6' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = max(10, round($size*0.8)) . 'px ' . max(10, round($size*0.8)) . 'px';
            break;
        case 'stars':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 6 L22 15 L31 15 L24 20 L27 29 L20 24 L13 29 L16 20 L9 15 L18 15 Z' fill='none' stroke='{$color1}' stroke-width='0.7' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'waves':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='20' viewBox='0 0 60 20'><path d='M0 10 C10 0 20 20 30 10 C40 0 50 20 60 10' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . max(10, round($size/3)) . 'px';
            break;
        case 'scales':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M0 20 A20 20 0 0 0 40 20 A20 20 0 0 0 0 20' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><path d='M-20 40 A20 20 0 0 0 20 40 M20 40 A20 20 0 0 0 60 40' fill='none' stroke='{$color2}' stroke-width='0.7' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . max(10, round($size/2)) . 'px';
            break;
        case 'cross-stitch':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'><path d='M7 7 L13 13 M13 7 L7 13' stroke='{$color1}' stroke-width='0.9' opacity='{$op}'/><path d='M17 17 L23 23 M23 17 L17 23' stroke='{$color2}' stroke-width='0.9' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = max(10, round($size*0.6)) . 'px ' . max(10, round($size*0.6)) . 'px';
            break;
        case 'confetti':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'><rect x='8' y='8' width='5' height='5' transform='rotate(20 10 10)' fill='{$color1}' opacity='{$op}'/><circle cx='40' cy='15' r='2.5' fill='{$color2}' opacity='{$op}'/><path d='M15 40 L20 48 L10 48 Z' fill='{$color1}' opacity='{$op2}'/><rect x='42' y='38' width='6' height='2' transform='rotate(-25 45 39)' fill='{$color2}' opacity='{$op}'/><circle cx='30' cy='30' r='1.5' fill='{$color1}' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'isometric':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='52' viewBox='0 0 60 52'><path d='M30 2 L56 15 L56 37 L30 50 L4 37 L4 15 Z' fill='none' stroke='{$color1}' stroke-width='0.7' opacity='{$op}'/><path d='M30 2 L30 26 L56 37 M30 26 L4 37' fill='none' stroke='{$color2}' stroke-width='0.6' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . max(10, round($size*0.86)) . 'px';
            break;
        case 'houndstooth':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M0 0 L20 0 L20 10 L10 20 L0 20 Z' fill='{$color1}' opacity='{$op}'/><path d='M20 20 L40 20 L40 30 L30 40 L20 40 Z' fill='{$color1}' opacity='{$op}'/><path d='M20 0 L30 0 L20 10 Z' fill='{$color2}' opacity='{$op2}'/><path d='M0 20 L10 20 L0 30 Z' fill='{$color2}' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'herringbone':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M0 20 L20 0 M10 30 L30 10 M20 40 L40 20' fill='none' stroke='{$color1}' stroke-width='1' opacity='{$op}'/><path d='M20 0 L40 20 M10 10 L30 30 M0 20 L20 40' fill='none' stroke='{$color2}' stroke-width='1' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'checkerboard':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><rect x='0' y='0' width='20' height='20' fill='{$color1}' opacity='{$op2}'/><rect x='20' y='20' width='20' height='20' fill='{$color1}' opacity='{$op2}'/><rect x='20' y='0' width='20' height='20' fill='{$color2}' opacity='{$op3}'/><rect x='0' y='20' width='20' height='20' fill='{$color2}' opacity='{$op3}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'trellis':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'><path d='M30 5 C40 15 40 25 30 35 C20 25 20 15 30 5 Z' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><path d='M5 30 C15 40 25 40 35 30 C25 20 15 20 5 30 Z' fill='none' stroke='{$color2}' stroke-width='0.8' opacity='{$op2}'/><path d='M55 30 C45 40 35 40 25 30 C35 20 45 20 55 30 Z' fill='none' stroke='{$color2}' stroke-width='0.8' opacity='{$op2}'/><path d='M30 55 C40 45 40 35 30 25 C20 35 20 45 30 55 Z' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'quatrefoil':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'><circle cx='30' cy='18' r='10' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><circle cx='42' cy='30' r='10' fill='none' stroke='{$color2}' stroke-width='0.8' opacity='{$op2}'/><circle cx='30' cy='42' r='10' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><circle cx='18' cy='30' r='10' fill='none' stroke='{$color2}' stroke-width='0.8' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'lattice':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M0 20 H40 M20 0 V40' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><path d='M0 0 L40 40 M40 0 L0 40' stroke='{$color2}' stroke-width='0.4' opacity='{$op2}'/><circle cx='20' cy='20' r='3' fill='none' stroke='{$color1}' stroke-width='0.6' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'brick':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='30' viewBox='0 0 60 30'><path d='M0 0 H60 M0 15 H60 M0 30 H60 M0 0 V15 M30 0 V15 M60 0 V15 M15 15 V30 M45 15 V30' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . max(10, round($size/2)) . 'px';
            break;
        case 'weave':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M10 0 V40 M30 0 V40' stroke='{$color1}' stroke-width='2' opacity='{$op2}'/><path d='M0 10 H40 M0 30 H40' stroke='{$color2}' stroke-width='2' opacity='{$op2}'/><path d='M10 10 H30 M10 30 H30' stroke='{$color1}' stroke-width='2' opacity='{$op}'/><path d='M10 10 V30 M30 10 V30' stroke='{$color2}' stroke-width='2' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'overlapping-circles':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'><circle cx='20' cy='20' r='14' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><circle cx='40' cy='20' r='14' fill='none' stroke='{$color2}' stroke-width='0.8' opacity='{$op2}'/><circle cx='30' cy='38' r='14' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op3}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'four-point-stars':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 4 L23 17 L36 20 L23 23 L20 36 L17 23 L4 20 L17 17 Z' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><circle cx='20' cy='20' r='2' fill='{$color2}' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'argyle':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'><path d='M30 2 L58 30 L30 58 L2 30 Z' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><path d='M30 2 L30 58 M2 30 L58 30' stroke='{$color2}' stroke-width='0.5' opacity='{$op2}' stroke-dasharray='2 2'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'japanese-seigaiha':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='30' viewBox='0 0 60 30'><path d='M0 30 A15 15 0 0 1 30 30 A15 15 0 0 1 60 30' fill='none' stroke='{$color1}' stroke-width='0.7' opacity='{$op}'/><path d='M5 30 A10 10 0 0 1 25 30 M35 30 A10 10 0 0 1 55 30' fill='none' stroke='{$color2}' stroke-width='0.6' opacity='{$op2}'/><path d='M10 30 A5 5 0 0 1 20 30 M40 30 A5 5 0 0 1 50 30' fill='none' stroke='{$color1}' stroke-width='0.5' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . max(10, round($size/2)) . 'px';
            break;
        case 'leaves':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'><path d='M15 25 C15 10 30 5 30 5 C30 5 45 10 45 25 C45 38 30 45 30 45 C30 45 15 38 15 25 Z' fill='none' stroke='{$color1}' stroke-width='0.8' opacity='{$op}'/><path d='M30 12 L30 40' stroke='{$color2}' stroke-width='0.6' opacity='{$op2}'/><path d='M30 20 L24 15 M30 26 L36 20 M30 32 L24 27' stroke='{$color2}' stroke-width='0.5' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'rosettes':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'><circle cx='30' cy='30' r='4' fill='none' stroke='{$color2}' stroke-width='0.7' opacity='{$op2}'/><circle cx='30' cy='20' r='6' fill='none' stroke='{$color1}' stroke-width='0.7' opacity='{$op}'/><circle cx='39' cy='25' r='6' fill='none' stroke='{$color1}' stroke-width='0.7' opacity='{$op}'/><circle cx='39' cy='35' r='6' fill='none' stroke='{$color1}' stroke-width='0.7' opacity='{$op}'/><circle cx='30' cy='40' r='6' fill='none' stroke='{$color1}' stroke-width='0.7' opacity='{$op}'/><circle cx='21' cy='35' r='6' fill='none' stroke='{$color1}' stroke-width='0.7' opacity='{$op}'/><circle cx='21' cy='25' r='6' fill='none' stroke='{$color1}' stroke-width='0.7' opacity='{$op}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        case 'zigzag-vertical':
            $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M10 0 L20 10 L10 20 L20 30 L10 40' fill='none' stroke='{$color1}' stroke-width='0.9' opacity='{$op}'/><path d='M30 0 L40 10 L30 20 L40 30 L30 40' fill='none' stroke='{$color2}' stroke-width='0.7' opacity='{$op2}'/></svg>";
            $image = "url(\"data:image/svg+xml," . rawurlencode( $svg ) . "\")";
            $bg_size = $size . 'px ' . $size . 'px';
            break;
        default:
            return bd_get_bg_pattern_css( 'balochi', $color1, $color2, $opacity, $size );
    }

    return array( 'image' => $image, 'size' => $bg_size );
}


/**
 * Front-page section keys that support per-section background pattern overrides.
 */
function bd_get_bg_pattern_section_keys() {
    return array(
        'slider'     => __( 'Hero Slider', 'baloch-diamond' ),
        'shop'       => __( 'Shop Showcase', 'baloch-diamond' ),
        'portfolio'  => __( 'Portfolio / Projects', 'baloch-diamond' ),
        'forum'      => __( 'Forum / Community', 'baloch-diamond' ),
        'blog'       => __( 'Blog / Updates', 'baloch-diamond' ),
        'resources'  => __( 'Free Resources', 'baloch-diamond' ),
        'team'       => __( 'Team / Artisans', 'baloch-diamond' ),
        'newsletter' => __( 'Newsletter', 'baloch-diamond' ),
        'members'    => __( 'Members / Community', 'baloch-diamond' ),
        'topics'     => __( 'Latest Topics', 'baloch-diamond' ),
        'tags'       => __( 'Trending Tags', 'baloch-diamond' ),
        'archive'    => __( 'Archives by Date', 'baloch-diamond' ),
    );
}

/**
 * Get resolved per-section pattern settings. Returns null if using global.
 */
function bd_get_bg_pattern_section_settings( $key ) {
    $key = sanitize_key( $key );
    $style = get_theme_mod( "bd_bg_pattern_{$key}_style", 'global' );
    $style = sanitize_key( $style );
    if ( $style === '' || $style === 'global' ) {
        return null;
    }

    $global_primary   = sanitize_hex_color( get_theme_mod( 'bd_primary_color', '#38bdf8' ) ) ?: '#38bdf8';
    $global_secondary = sanitize_hex_color( get_theme_mod( 'bd_secondary_color', '#f97316' ) ) ?: '#f97316';

    $color_mode = get_theme_mod( "bd_bg_pattern_{$key}_color_mode", 'global' );
    if ( ! in_array( $color_mode, array( 'global', 'theme', 'custom' ), true ) ) $color_mode = 'global';

    if ( $color_mode === 'custom' ) {
        $c1 = sanitize_hex_color( get_theme_mod( "bd_bg_pattern_{$key}_color1", '' ) ) ?: $global_primary;
        $c2 = sanitize_hex_color( get_theme_mod( "bd_bg_pattern_{$key}_color2", '' ) ) ?: $global_secondary;
    } elseif ( $color_mode === 'theme' ) {
        $c1 = $global_primary;
        $c2 = $global_secondary;
    } else {
        // global color mode: follow global pattern color mode
        $global_mode = get_theme_mod( 'bd_bg_pattern_color_mode', 'theme' );
        if ( $global_mode === 'custom' ) {
            $c1 = sanitize_hex_color( get_theme_mod( 'bd_bg_pattern_color1', '' ) ) ?: $global_primary;
            $c2 = sanitize_hex_color( get_theme_mod( 'bd_bg_pattern_color2', '' ) ) ?: $global_secondary;
        } else {
            $c1 = $global_primary;
            $c2 = $global_secondary;
        }
    }

    $opacity = get_theme_mod( "bd_bg_pattern_{$key}_opacity", '' );
    $opacity = ( $opacity === '' || $opacity === null ) ? absint( get_theme_mod( 'bd_bg_pattern_opacity', 15 ) ) : absint( $opacity );
    $opacity = max( 0, min( 100, $opacity ) );

    $size = get_theme_mod( "bd_bg_pattern_{$key}_size", '' );
    $size = ( $size === '' || $size === null ) ? absint( get_theme_mod( 'bd_bg_pattern_size', 60 ) ) : absint( $size );
    $size = max( 10, min( 300, $size ) );

    $anim = get_theme_mod( "bd_bg_pattern_{$key}_animation", 'global' );
    if ( ! in_array( $anim, array( 'global', 'on', 'off' ), true ) ) $anim = 'global';
    if ( $anim === 'global' ) {
        $animated = (bool) get_theme_mod( 'bd_animated_patterns', true );
    } else {
        $animated = ( $anim === 'on' );
    }

    $speed = get_theme_mod( "bd_bg_pattern_{$key}_animation_speed", '' );
    $speed = ( $speed === '' || $speed === null ) ? floatval( get_theme_mod( 'bd_bg_pattern_animation_speed', 12 ) ) : floatval( $speed );
    if ( $speed < 1 ) $speed = 1;
    if ( $speed > 60 ) $speed = 60;

    $anim_type = get_theme_mod( "bd_bg_pattern_{$key}_animation_type", 'global' );
    $allowed_anim_types = array( 'stitchPulse', 'stitchPan', 'stitchDrift', 'stitchBreathe', 'stitchFloat' );
    if ( $anim_type === 'global' || ! in_array( $anim_type, $allowed_anim_types, true ) ) {
        $global_anim_type = get_theme_mod( 'bd_bg_pattern_animation_type', 'stitchPulse' );
        $anim_type = in_array( $global_anim_type, $allowed_anim_types, true ) ? $global_anim_type : 'stitchPulse';
    }

    $css = bd_get_bg_pattern_css( $style, $c1, $c2, $opacity, $size );
    return array(
        'style'     => $style,
        'image'     => $css['image'],
        'size'      => $css['size'],
        'animated'  => $animated,
        'speed'     => $speed,
        'anim_type' => $anim_type,
    );
}

/**
 * Estimated reading time for a post
 */
function bd_reading_time( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    $content    = get_post_field( 'post_content', $post_id );
    $clean_content = strip_tags( $content );
    // UTF-8 word counting supporting Persian, Balochi, Arabic, etc.
    $word_count = count( preg_split( '~[^\p{L}\p{N}\']+~u', $clean_content, -1, PREG_SPLIT_NO_EMPTY ) );
    $minutes    = max( 1, ceil( $word_count / 200 ) );

    /* translators: %d: Number of minutes */
    return sprintf( esc_html( _n( '%d min read', '%d min read', $minutes, 'baloch-diamond' ) ), $minutes );
}


/**
 * Get first category of a post
 */
function bd_get_first_category( $post_id = null ) {
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    $categories = get_the_category( $post_id );

    if ( ! empty( $categories ) ) {
        $link = get_category_link( $categories[0]->term_id );
        return array(
            'name' => $categories[0]->name,
            'url'  => is_wp_error( $link ) ? '#' : $link,
        );
    }

    return array(
        'name' => esc_html__( 'Uncategorized', 'baloch-diamond' ),
        'url'  => '#',
    );
}


/**
 * Custom numbered pagination for archives.
 * Uses standard WordPress get_pagenum_link() for URLs.
 * Styled with .pagination class (CSS already in style.css).
 */
function bd_pagination() {
    global $wp_query;

    if ( $wp_query->max_num_pages <= 1 ) {
        return;
    }

    $paged = max( 1, get_query_var( 'paged' ) );
    $max   = intval( $wp_query->max_num_pages );

    echo '<div class="pagination">';

    // Previous arrow
    if ( $paged > 1 ) {
        echo '<a href="' . esc_url( get_pagenum_link( $paged - 1 ) ) . '" class="page-numbers prev pagination-arrow" aria-label="' . esc_attr__( 'Previous page', 'baloch-diamond' ) . '">' . bd_icon( 'arrow-left', 16, 16 ) . '</a>';
    }

    // Page numbers
    for ( $i = 1; $i <= $max; $i++ ) {
        if ( $i === $paged ) {
            echo '<span class="page-numbers current" aria-current="page">' . esc_html( (string) $i ) . '</span>';
        } else {
            echo '<a href="' . esc_url( get_pagenum_link( $i ) ) . '" class="page-numbers">' . esc_html( (string) $i ) . '</a>';
        }
    }

    // Next arrow
    if ( $paged < $max ) {
        echo '<a href="' . esc_url( get_pagenum_link( $paged + 1 ) ) . '" class="page-numbers next pagination-arrow" aria-label="' . esc_attr__( 'Next page', 'baloch-diamond' ) . '">' . bd_icon( 'arrow-right', 16, 16 ) . '</a>';
    }

    echo '</div>';
}


/**
 * Blog archive pagination — DEPRECATED.
 * The theme now uses the standard WordPress the_posts_pagination() function
 * directly in home.php. This function is kept for backward compatibility
 * but simply calls the_posts_pagination().
 *
 * @deprecated 1.2.2 Use the_posts_pagination() directly.
 */
function bd_blog_archive_pagination() {
    _deprecated_function( __FUNCTION__, '1.2.2', 'the_posts_pagination()' );
    the_posts_pagination( array(
        'mid_size'  => 2,
        'prev_text' => bd_icon( 'arrow-left', 18, 18 ) . ' <span class="nav-prev-text">' . esc_html__( 'Newer', 'baloch-diamond' ) . '</span>',
        'next_text' => '<span class="nav-next-text">' . esc_html__( 'Older', 'baloch-diamond' ) . '</span> ' . bd_icon( 'arrow-right', 18, 18 ),
    ) );
}


/**
 * Get customizer setting with default fallback
 */
function bd_get_mod( $key, $default = '' ) {
    return get_theme_mod( 'bd_' . $key, $default );
}


/**
 * Check if a section should be visible.
 *
 * SINGLE SOURCE OF TRUTH: the eye-toggle in
 * Customize → 💎 Baloch Diamond → 📋 Sections Order & Visibility
 * (the bd_sections_layout JSON). The old per-section "Show X Section"
 * checkboxes were removed in 1.5.1; legacy values are migrated once
 * by bd_migrate_visibility_to_sorter().
 *
 * @param string $section Section key (slider, shop, blog, …).
 * @return bool
 */
function bd_is_section_visible( $section ) {
    $raw    = get_theme_mod( 'bd_sections_layout', '' );
    $layout = $raw ? json_decode( $raw, true ) : array();

    if ( is_array( $layout ) ) {
        foreach ( $layout as $item ) {
            if ( isset( $item['key'] ) && $item['key'] === $section ) {
                return ! isset( $item['visible'] ) || (bool) $item['visible'];
            }
        }
    }

    // Key not present in a saved layout (or no layout saved yet):
    // fall back to the shipped defaults — new sections (topics, tags,
    // archive) are hidden by default, everything else is visible.
    $hidden_by_default = array( 'topics', 'tags', 'archive' );
    return ! in_array( $section, $hidden_by_default, true );
}


/**
 * Output section header (badge + title + description)
 * Modified: Removed the geometric dividers under titles as requested.
 */
function bd_section_header( $section, $defaults = array() ) {

    $badge = get_theme_mod( "bd_{$section}_badge", isset( $defaults['badge'] ) ? $defaults['badge'] : '' );
    $title = get_theme_mod( "bd_{$section}_title", isset( $defaults['title'] ) ? $defaults['title'] : '' );
    $desc  = get_theme_mod( "bd_{$section}_desc", isset( $defaults['desc'] ) ? $defaults['desc'] : '' );
    $icon  = isset( $defaults['icon'] ) ? $defaults['icon'] : 'file-text';

    $show_badge = get_theme_mod( "bd_{$section}_show_badge", true );
    $show_title = get_theme_mod( "bd_{$section}_show_title", true );
    $show_desc  = get_theme_mod( "bd_{$section}_show_desc", true );

    echo '<div class="section-header" style="position:relative;z-index:1;margin-bottom:40px;">';

    if ( $show_badge && $badge ) {
        echo '<div class="section-badge">';
        echo bd_icon( $icon, 16, 16 );
        echo esc_html( $badge );
        echo '</div>';
    }

    if ( $show_title && $title ) {
        echo '<h2 class="section-title" style="margin-bottom:12px;">' . esc_html( $title ) . '</h2>';
    }

    if ( $show_desc && $desc ) {
        echo '<p class="section-desc">' . esc_html( $desc ) . '</p>';
    }

    echo '</div>';
}


/**
 * Add custom CSS class to menu items
 */
function bd_nav_menu_link_attributes( $atts, $item, $args, $depth ) {
    if ( isset( $args->theme_location ) && $args->theme_location === 'footer' ) {
        // Footer menu styling handled by CSS
    }
    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'bd_nav_menu_link_attributes', 10, 4 );

/**
 * Get discount badge settings.
 */
function bd_get_discount_badge_settings() {
    $style = get_theme_mod( 'bd_discount_badge_style', 'bookmark' );
    $allowed = array( 'bookmark','ribbon','seal','tag','starburst','pill','corner-fold','ticket','shield','flag','rosette' );
    if ( ! in_array( $style, $allowed, true ) ) $style = 'bookmark';
    $pos = get_theme_mod( 'bd_discount_badge_position', 'top-right' );
    if ( ! in_array( $pos, array( 'top-right', 'top-left' ), true ) ) $pos = 'top-right';
    $size = absint( get_theme_mod( 'bd_discount_badge_size', 52 ) );
    if ( $size < 28 ) $size = 28;
    if ( $size > 140 ) $size = 140;
    $color = sanitize_hex_color( get_theme_mod( 'bd_discount_badge_color', '#e11d48' ) ) ?: '#e11d48';
    $text  = sanitize_hex_color( get_theme_mod( 'bd_discount_badge_text_color', '#ffffff' ) ) ?: '#ffffff';
    $accent = sanitize_hex_color( get_theme_mod( 'bd_discount_badge_accent_color', '#fde68a' ) ) ?: '#fde68a';
    return array(
        'style' => $style,
        'position' => $pos,
        'size' => $size,
        'color' => $color,
        'text' => $text,
        'accent' => $accent,
    );
}


/**
 * Render the discount badge (multiple styles).
 *
 * @param int    $discount Discount percentage (0 = do not render).
 * @param string $size     Legacy size hint ('md'/'sm'). Used as fallback only.
 * @return string HTML markup, or an empty string when there is no discount.
 */
function bd_render_discount_bookmark( $discount, $size = 'md' ) {
    static $bd_bookmark_uid = 0;

    $discount = (int) $discount;
    if ( $discount <= 0 ) {
        return '';
    }

    $bd_bookmark_uid++;
    $uid = 'bdBadge' . $bd_bookmark_uid;
    $s = bd_get_discount_badge_settings();
    $style = $s['style'];
    $pos = $s['position'];
    $sz = $s['size'];
    // legacy fallback: if user never customized size, keep sm smaller
    $customized_size = get_theme_mod( 'bd_discount_badge_size', null );
    if ( $customized_size === null && $size === 'sm' ) {
        $sz = 44;
    }
    $color = $s['color'];
    $textc = $s['text'];
    $accent = $s['accent'];

    $pos_class = ( $pos === 'top-left' ) ? ' bd-badge--left' : ' bd-badge--right';
    $style_class = ' bd-badge--' . esc_attr( $style );

    $label = sprintf( /* translators: %d: Discount percentage */ __( '%d%% off', 'baloch-diamond' ), $discount );
    $pct = '-' . $discount . '%';

    $style_attr = '--bd-badge-size:' . intval( $sz ) . 'px;--bd-badge-color:' . esc_attr( $color ) . ';--bd-badge-text:' . esc_attr( $textc ) . ';--bd-badge-accent:' . esc_attr( $accent ) . ';';

    ob_start();
    ?>
    <div class="bd-discount-badge<?php echo $pos_class . $style_class; ?>" style="<?php echo $style_attr; ?>" role="img" aria-label="<?php echo esc_attr( $label ); ?>" data-bd-badge="<?php echo esc_attr( $style ); ?>">
        <?php if ( $style === 'bookmark' ) : ?>
            <svg viewBox="0 0 52 76" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">
                <defs><linearGradient id="<?php echo esc_attr($uid); ?>g" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="<?php echo esc_attr($color); ?>" stop-opacity="1"/><stop offset="100%" stop-color="<?php echo esc_attr($color); ?>" stop-opacity="0.72"/></linearGradient></defs>
                <path d="M2,0 H50 V70 L26,52 L2,70 Z" fill="url(#<?php echo esc_attr($uid); ?>g)"/>
                <rect x="2" y="0" width="48" height="4" fill="<?php echo esc_attr($accent); ?>"/>
                <path d="M2,0 H50 V70 L26,52 L2,70 Z" fill="none" stroke="<?php echo esc_attr($accent); ?>" stroke-width="1.2" stroke-dasharray="3 2" opacity="0.9"/>
                <g fill="none" stroke="<?php echo esc_attr($accent); ?>" stroke-width="1.1"><path d="M13,10 L16,14 L13,18 L10,14 Z"/><path d="M26,10 L29,14 L26,18 L23,14 Z"/><path d="M39,10 L42,14 L39,18 L36,14 Z"/></g>
                <g fill="<?php echo esc_attr($textc); ?>" fill-opacity="0.7"><circle cx="13" cy="14" r="1.1"/><circle cx="26" cy="14" r="1.1"/><circle cx="39" cy="14" r="1.1"/></g>
                <text x="26" y="38" text-anchor="middle" fill="<?php echo esc_attr($textc); ?>" font-size="14" font-weight="900" font-family="Arial, sans-serif"><?php echo esc_html($pct); ?></text>
                <text x="26" y="47" text-anchor="middle" fill="<?php echo esc_attr($accent); ?>" font-size="6" font-weight="700" letter-spacing="1.2" font-family="Arial, sans-serif"><?php esc_html_e( 'OFF', 'baloch-diamond' ); ?></text>
            </svg>
        <?php elseif ( $style === 'ribbon' ) : ?>
            <span class="bd-badge-ribbon"><span class="bd-badge-ribbon__inner"><?php echo esc_html($pct); ?> <small><?php esc_html_e('OFF','baloch-diamond'); ?></small></span></span>
        <?php elseif ( $style === 'seal' ) : ?>
            <span class="bd-badge-seal"><span class="bd-badge-seal__pct"><?php echo esc_html($pct); ?></span><span class="bd-badge-seal__off"><?php esc_html_e('OFF','baloch-diamond'); ?></span></span>
        <?php elseif ( $style === 'tag' ) : ?>
            <svg viewBox="0 0 64 86" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">
                <path d="M12 18 L32 4 L52 18 V78 L12 78 Z" fill="<?php echo esc_attr($color); ?>"/>
                <circle cx="32" cy="18" r="5" fill="rgba(0,0,0,0.18)" stroke="<?php echo esc_attr($accent); ?>" stroke-width="2"/>
                <path d="M32 4 C32 4 42 -2 48 6" fill="none" stroke="<?php echo esc_attr($accent); ?>" stroke-width="2" stroke-linecap="round"/>
                <text x="32" y="48" text-anchor="middle" fill="<?php echo esc_attr($textc); ?>" font-size="18" font-weight="900" font-family="Arial,sans-serif"><?php echo esc_html($pct); ?></text>
                <text x="32" y="62" text-anchor="middle" fill="<?php echo esc_attr($accent); ?>" font-size="8" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif"><?php esc_html_e('OFF','baloch-diamond'); ?></text>
            </svg>
        <?php elseif ( $style === 'starburst' ) : ?>
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">
                <polygon fill="<?php echo esc_attr($color); ?>" points="50,2 58,20 78,8 72,28 96,30 78,44 94,64 72,62 68,86 52,70 38,92 34,70 12,78 26,58 4,44 24,36 8,18 30,24"/>
                <polygon fill="none" stroke="<?php echo esc_attr($accent); ?>" stroke-width="1.5" opacity="0.6" points="50,10 56,24 72,14 68,30 86,32 72,42 84,58 66,56 64,74 52,62 40,78 38,62 20,68 30,52 14,42 30,36 18,22 34,28"/>
                <text x="50" y="52" text-anchor="middle" fill="<?php echo esc_attr($textc); ?>" font-size="20" font-weight="900" font-family="Arial,sans-serif"><?php echo esc_html($pct); ?></text>
                <text x="50" y="66" text-anchor="middle" fill="<?php echo esc_attr($accent); ?>" font-size="9" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif"><?php esc_html_e('OFF','baloch-diamond'); ?></text>
            </svg>
        <?php elseif ( $style === 'pill' ) : ?>
            <span class="bd-badge-pill"><?php echo esc_html($pct); ?> <span class="bd-badge-pill__off"><?php esc_html_e('OFF','baloch-diamond'); ?></span></span>
        <?php elseif ( $style === 'corner-fold' ) : ?>
            <span class="bd-badge-fold"><span class="bd-badge-fold__txt"><?php echo esc_html($pct); ?></span></span>
        <?php elseif ( $style === 'ticket' ) : ?>
            <span class="bd-badge-ticket"><span class="bd-badge-ticket__inner"><span class="bd-badge-ticket__pct"><?php echo esc_html($pct); ?></span><span class="bd-badge-ticket__off"><?php esc_html_e('OFF','baloch-diamond'); ?></span></span></span>
        <?php elseif ( $style === 'shield' ) : ?>
            <svg viewBox="0 0 64 74" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">
                <path d="M32 4 L56 14 V36 C56 52 44 62 32 70 C20 62 8 52 8 36 V14 Z" fill="<?php echo esc_attr($color); ?>" stroke="<?php echo esc_attr($accent); ?>" stroke-width="2" stroke-opacity="0.5"/>
                <path d="M32 10 L50 18 V36 C50 48 41 56 32 62 C23 56 14 48 14 36 V18 Z" fill="none" stroke="<?php echo esc_attr($accent); ?>" stroke-width="1.2" opacity="0.45"/>
                <text x="32" y="38" text-anchor="middle" fill="<?php echo esc_attr($textc); ?>" font-size="16" font-weight="900" font-family="Arial,sans-serif"><?php echo esc_html($pct); ?></text>
                <text x="32" y="50" text-anchor="middle" fill="<?php echo esc_attr($accent); ?>" font-size="7" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif"><?php esc_html_e('OFF','baloch-diamond'); ?></text>
            </svg>
        <?php elseif ( $style === 'flag' ) : ?>
            <svg viewBox="0 0 58 82" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">
                <path d="M4 0 H54 V68 L29 54 L4 68 Z" fill="<?php echo esc_attr($color); ?>"/>
                <path d="M4 0 H54 V6 H4 Z" fill="rgba(0,0,0,.18)"/>
                <path d="M4 0 H54 V68 L29 54 L4 68 Z" fill="none" stroke="<?php echo esc_attr($accent); ?>" stroke-width="1.2" opacity="0.45"/>
                <text x="29" y="34" text-anchor="middle" fill="<?php echo esc_attr($textc); ?>" font-size="18" font-weight="900" font-family="Arial,sans-serif"><?php echo esc_html($pct); ?></text>
                <text x="29" y="48" text-anchor="middle" fill="<?php echo esc_attr($accent); ?>" font-size="8" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif"><?php esc_html_e('OFF','baloch-diamond'); ?></text>
            </svg>
        <?php elseif ( $style === 'rosette' ) : ?>
            <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">
                <path d="M50 18 L58 6 L66 18 L78 14 L74 28 L90 34 L78 44 L84 58 L70 56 L64 72 L50 62 L36 72 L30 56 L16 58 L22 44 L10 34 L26 28 L22 14 L34 18 Z" fill="<?php echo esc_attr($color); ?>"/>
                <circle cx="50" cy="44" r="20" fill="<?php echo esc_attr($color); ?>" stroke="<?php echo esc_attr($accent); ?>" stroke-width="2" stroke-opacity="0.55"/>
                <circle cx="50" cy="44" r="16" fill="none" stroke="<?php echo esc_attr($accent); ?>" stroke-width="1.2" stroke-dasharray="2 2" opacity="0.45"/>
                <text x="50" y="43" text-anchor="middle" fill="<?php echo esc_attr($textc); ?>" font-size="16" font-weight="900" font-family="Arial,sans-serif"><?php echo esc_html($pct); ?></text>
                <text x="50" y="55" text-anchor="middle" fill="<?php echo esc_attr($accent); ?>" font-size="7" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif"><?php esc_html_e('OFF','baloch-diamond'); ?></text>
                <path d="M40 62 L34 92 L50 82 L66 92 L60 62" fill="<?php echo esc_attr($color); ?>" fill-opacity="0.75"/>
            </svg>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Render a WooCommerce product card.
 *
 * @param array $prod Product data array.
 * @return void
 */
function bd_render_product_card_html( $prod ) {
    ?>
    <div class="project-card product-card" style="height:100%;">
        <div class="project-card-img-wrapper" style="position:relative;height:240px;overflow:hidden;">
            <?php if ( $prod['on_sale'] && $prod['discount'] > 0 ) : ?>
                <?php echo bd_render_discount_bookmark( $prod['discount'], 'sm' ); ?>
            <?php endif; ?>

            <?php if ( $prod['image'] ) : ?>
                <img class="project-card-image" src="<?php echo esc_url( $prod['image'] ); ?>" alt="<?php echo esc_attr( $prod['title'] ); ?>" style="width:100%;height:100%;object-fit:cover;">
            <?php else : ?>
                <div style="width:100%;height:100%;background:var(--bg-alt);display:flex;align-items:center;justify-content:center;opacity:.12;">
                    <?php echo bd_icon( 'tag', 62, 62 ); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="project-card-content" style="padding:22px 20px 24px;text-align:center;">
            <div style="color:#fbbf24;font-size:1rem;margin-bottom:6px;">
                <?php for ( $s = 1; $s <= 5; $s++ ) { echo esc_html( $s <= floor( $prod['rating'] ) ? '★' : '☆' ); } ?>
            </div>

            <h3 class="project-card-title" style="font-size:1.1rem;margin-bottom:8px;">
                <a href="<?php echo esc_url( $prod['link'] ); ?>" style="color:inherit;text-decoration:none;"><?php echo esc_html( $prod['title'] ); ?></a>
            </h3>

            <div style="font-size:1.18rem;font-weight:700;background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:16px;">
                <?php echo wp_kses_post( $prod['price'] ); ?>
            </div>

            <a href="<?php echo esc_url( $prod['link'] ); ?>" class="btn-outline" style="width:100%;justify-content:center;border-radius:10px;">
                <?php esc_html_e( 'View Details', 'baloch-diamond' ); ?>
            </a>
        </div>
    </div>
    <?php
}


/**
 * ============================================
 * COMMENTS
 * ============================================
 */

/**
 * Custom comment renderer used by wp_list_comments() in comments.php.
 *
 * This function was referenced but missing — any post with an approved
 * comment fataled. All dynamic values are escaped; the comment text is
 * printed through comment_text() which applies WordPress's standard
 * kses filtering for untrusted commenters.
 *
 * @param WP_Comment $comment Comment object.
 * @param array      $args    wp_list_comments() arguments.
 * @param int        $depth   Current depth.
 */
if ( ! function_exists( 'bd_comment_callback' ) ) {
    function bd_comment_callback( $comment, $args, $depth ) {
        ?>
        <div <?php comment_class( 'bd-comment', $comment ); ?> id="comment-<?php comment_ID(); ?>" style="display:flex;gap:12px;<?php echo $depth > 1 ? 'margin-left:' . esc_attr( min( 3, $depth - 1 ) * 28 ) . 'px;' : ''; ?>">

            <?php if ( 0 !== (int) $args['avatar_size'] ) : ?>
                <?php echo get_avatar( $comment, $args['avatar_size'], '', '', array( 'class' => 'comment-avatar' ) ); ?>
            <?php endif; ?>

            <div class="comment-body">
                <div class="comment-meta">
                    <span class="comment-author">
                        <?php echo esc_html( get_comment_author( $comment ) ); ?>
                        <?php if ( user_can( $comment->user_id, 'manage_options' ) ) : ?>
                            <span style="font-size:.68rem;font-weight:700;color:var(--color-primary);background:var(--card-bg);border:1px solid var(--border);padding:1px 7px;border-radius:999px;margin-left:6px;vertical-align:middle;">
                                <?php esc_html_e( 'Admin', 'baloch-diamond' ); ?>
                            </span>
                        <?php endif; ?>
                    </span>
                    <span class="comment-date">
                        <?php
                        printf(
                            /* translators: 1: comment date, 2: comment time */
                            esc_html__( '%1$s at %2$s', 'baloch-diamond' ),
                            esc_html( get_comment_date( '', $comment ) ),
                            esc_html( get_comment_time() )
                        );
                        ?>
                    </span>
                </div>

                <?php if ( '0' === $comment->comment_approved ) : ?>
                    <p style="font-size:.8rem;color:var(--color-secondary);margin:0 0 6px;">
                        <?php esc_html_e( 'Your comment is awaiting moderation.', 'baloch-diamond' ); ?>
                    </p>
                <?php endif; ?>

                <div class="comment-text">
                    <?php comment_text( $comment ); ?>
                </div>

                <?php
                comment_reply_link(
                    array_merge(
                        $args,
                        array(
                            'reply_text' => esc_html__( 'Reply', 'baloch-diamond' ),
                            'depth'      => $depth,
                            'max_depth'  => $args['max_depth'],
                            'before'     => '<div style="margin-top:8px;font-size:.8rem;">',
                            'after'      => '</div>',
                        )
                    ),
                    $comment
                );
                ?>
            </div>

        </div>
        <?php
    }
}
