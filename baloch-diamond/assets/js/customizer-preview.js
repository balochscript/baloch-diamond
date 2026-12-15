/**
 * Customizer Live Preview
 *
 * @package Baloch_Diamond
 */

( function( $ ) {

    // Primary Color
    wp.customize( 'bd_primary_color', function( value ) {
        value.bind( function( newval ) {
            document.documentElement.style.setProperty( '--color-primary', newval );
            document.documentElement.style.setProperty(
                '--gradient',
                'linear-gradient(135deg, ' + newval + ', ' + wp.customize( 'bd_secondary_color' ).get() + ')'
            );
        } );
    } );

    // Secondary Color
    wp.customize( 'bd_secondary_color', function( value ) {
        value.bind( function( newval ) {
            document.documentElement.style.setProperty( '--color-secondary', newval );
            document.documentElement.style.setProperty(
                '--gradient',
                'linear-gradient(135deg, ' + wp.customize( 'bd_primary_color' ).get() + ', ' + newval + ')'
            );
        } );
    } );

    // Slider: effect
    wp.customize( 'bd_slider_effect', function( value ) {
        value.bind( function( newval ) {
            if ( window.bdSlider && typeof window.bdSlider.applySettings === 'function' ) {
                window.bdSlider.applySettings( { effect: newval } );
                // trigger a visible transition so admin can see the effect immediately
                if ( window.bdSlider.total > 1 ) {
                    window.bdSlider.stopAutoplay();
                    window.bdSlider.goTo( window.bdSlider.current + 1, 1 );
                    if ( window.bdSlider.autoplay ) {
                        window.bdSlider.resetAutoplay();
                    }
                }
            }
        } );
    } );

    // Slider: transition speed
    wp.customize( 'bd_slider_transition_speed', function( value ) {
        value.bind( function( newval ) {
            if ( window.bdSlider && typeof window.bdSlider.applySettings === 'function' ) {
                window.bdSlider.applySettings( { speed: newval } );
            }
        } );
    } );

    // Slider: autoplay delay
    wp.customize( 'bd_slider_autoplay_delay', function( value ) {
        value.bind( function( newval ) {
            if ( window.bdSlider && typeof window.bdSlider.applySettings === 'function' ) {
                window.bdSlider.applySettings( { delay: newval } );
            }
        } );
    } );

    // Slider: autoplay on/off
    wp.customize( 'bd_slider_autoplay', function( value ) {
        value.bind( function( newval ) {
            if ( window.bdSlider && typeof window.bdSlider.applySettings === 'function' ) {
                window.bdSlider.applySettings( { autoplay: !!newval } );
            }
        } );
    } );


    // ---- Card animations live preview ----
    function bdGet(id, fallback) {
        if (!wp.customize || !wp.customize(id)) return fallback;
        var v = wp.customize(id).get();
        return (v === undefined || v === null || v === '') ? fallback : v;
    }
    function bdGetInt(id, fallback) {
        var v = bdGet(id, fallback);
        var n = parseInt(v, 10);
        return isNaN(n) ? fallback : n;
    }
    function bdCardResolve() {
        var mode = bdGet('bd_card_color_mode', 'theme');
        var gstyle = bdGet('bd_card_color_style', 'gradient');
        var gc1 = bdGet('bd_card_color1', '#38bdf8');
        var gc2 = bdGet('bd_card_color2', '#f97316');
        var themeC1 = bdGet('bd_primary_color', '#38bdf8');
        var themeC2 = bdGet('bd_secondary_color', '#f97316');
        if (mode === 'custom' && gstyle === 'single') gc2 = gc1;
        var global = {
            animation: bdGet('bd_card_anim_global', 'none'),
            touch: bdGet('bd_card_touch_global', 'none'),
            speed: bdGetInt('bd_card_speed_global', 800) || 800,
            reaction_speed: bdGetInt('bd_card_reaction_speed_global', 800) || 800,
            color_mode: mode,
            color_style: gstyle,
            color1: (mode === 'theme') ? themeC1 : gc1,
            color2: (mode === 'theme') ? themeC2 : ((gstyle === 'single') ? gc1 : gc2)
        };
        var ctxs = ['blog','related','portfolio','topics','team','shop','forum','resources','members','archive'];
        var config = (window.bdCardConfig && window.bdCardConfig.contexts) ? window.bdCardConfig.contexts : {};
        ctxs.forEach(function(key){
            var anim = bdGet('bd_card_anim_' + key, 'global');
            var touch = bdGet('bd_card_touch_' + key, 'global');
            var speed = bdGetInt('bd_card_speed_' + key, 0);
            var rspeed = bdGetInt('bd_card_reaction_speed_' + key, 0);
            var cmode = bdGet('bd_card_color_mode_' + key, 'global');
            var cstyle = bdGet('bd_card_color_style_' + key, 'global');
            var cc1 = bdGet('bd_card_color1_' + key, '');
            var cc2 = bdGet('bd_card_color2_' + key, '');
            var resolved = {
                animation: (anim && anim !== 'global') ? anim : global.animation,
                touch: (touch && touch !== 'global') ? touch : global.touch,
                speed: (speed >= 100) ? speed : global.speed,
                reaction_speed: (rspeed >= 100) ? rspeed : global.reaction_speed,
                color1: global.color1,
                color2: global.color2
            };
            if (cmode && cmode !== 'global') {
                if (cmode === 'theme') { resolved.color1 = themeC1; resolved.color2 = themeC2; }
                else {
                    var useStyle = (cstyle && cstyle !== 'global') ? cstyle : gstyle;
                    if (cc1) resolved.color1 = cc1;
                    if (useStyle === 'single') { resolved.color2 = resolved.color1; }
                    else if (cc2) { resolved.color2 = cc2; }
                }
            }
            if (!config[key]) config[key] = { selector: '', settings: {} };
            config[key].settings = resolved;
        });
        window.bdCardConfig = window.bdCardConfig || {};
        window.bdCardConfig.contexts = config;
        if (window.bdCardAnimations && typeof window.bdCardAnimations.refresh === 'function') {
            window.bdCardAnimations.refresh();
        }
    }

    var cardSettings = [
        'bd_card_anim_global','bd_card_touch_global','bd_card_speed_global','bd_card_reaction_speed_global','bd_card_color_mode','bd_card_color_style','bd_card_color1','bd_card_color2',
        'bd_primary_color','bd_secondary_color'
    ];
    ['blog','related','portfolio','topics','team','shop','forum','resources','members','archive'].forEach(function(key){
        cardSettings.push('bd_card_anim_' + key);
        cardSettings.push('bd_card_touch_' + key);
        cardSettings.push('bd_card_speed_' + key);
        cardSettings.push('bd_card_reaction_speed_' + key);
        cardSettings.push('bd_card_color_mode_' + key);
        cardSettings.push('bd_card_color_style_' + key);
        cardSettings.push('bd_card_color1_' + key);
        cardSettings.push('bd_card_color2_' + key);
    });
    cardSettings.forEach(function(id){
        wp.customize(id, function(value){
            value.bind(function(){ bdCardResolve(); });
        });
    });

    if (wp.customize && wp.customize.bind) {
        wp.customize.bind('preview-ready', function(){ bdCardResolve(); });
    }
    // Run once on load so the preview reflects saved values immediately.
    bdCardResolve();

} )( jQuery );
