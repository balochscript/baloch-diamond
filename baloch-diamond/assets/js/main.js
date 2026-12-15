/**
 * Baloch Diamond Theme - Main JavaScript
 *
 * @package Baloch_Diamond
 * @version 1.1.2
 */

( function() {
    'use strict';

    // ================================================================
    //  UTILITY: DOM Ready
    // ================================================================
    function domReady( fn ) {
        if ( document.readyState === 'loading' ) {
            document.addEventListener( 'DOMContentLoaded', fn );
        } else {
            fn();
        }
    }

    // ================================================================
    //  UTILITY: Get Element
    // ================================================================
    function $( selector ) {
        return document.querySelector( selector );
    }

    // ================================================================
    //  UTILITY: Get Elements
    // ================================================================
    function $$( selector ) {
        return document.querySelectorAll( selector );
    }

    // ================================================================
    //  UTILITY: Build the Balochi-embroidered "bookmark" sale ribbon
    // ================================================================
    var bdBookmarkUidCounter = 0;
    function bdBuildBookmarkHTML( discount, size ) {
        bdBookmarkUidCounter++;
        var cfg = (window.bdData && window.bdData.discountBadge) ? window.bdData.discountBadge : {};
        var style = cfg.style || 'bookmark';
        var pos = cfg.position || 'top-right';
        var sz = parseInt(cfg.size, 10) || 52;
        if (size === 'sm' && !cfg.size) sz = 44;
        var color = cfg.color || '#e11d48';
        var textc = cfg.text || '#ffffff';
        var accent = cfg.accent || '#fde68a';
        var uid = 'bdBM' + bdBookmarkUidCounter;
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
            inner = '<svg viewBox="0 0 64 86" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">' +
                '<path d="M12 18 L32 4 L52 18 V78 L12 78 Z" fill="' + color + '"/>' +
                '<circle cx="32" cy="18" r="5" fill="rgba(0,0,0,0.18)" stroke="' + accent + '" stroke-width="2"/>' +
                '<path d="M32 4 C32 4 42 -2 48 6" fill="none" stroke="' + accent + '" stroke-width="2" stroke-linecap="round"/>' +
                '<text x="32" y="48" text-anchor="middle" fill="' + textc + '" font-size="18" font-weight="900" font-family="Arial,sans-serif">' + pct + '</text>' +
                '<text x="32" y="62" text-anchor="middle" fill="' + accent + '" font-size="8" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif">OFF</text>' +
            '</svg>';
        } else if (style === 'starburst') {
            inner = '<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">' +
                '<polygon fill="' + color + '" points="50,2 58,20 78,8 72,28 96,30 78,44 94,64 72,62 68,86 52,70 38,92 34,70 12,78 26,58 4,44 24,36 8,18 30,24"/>' +
                '<polygon fill="none" stroke="' + accent + '" stroke-width="1.5" opacity="0.6" points="50,10 56,24 72,14 68,30 86,32 72,42 84,58 66,56 64,74 52,62 40,78 38,62 20,68 30,52 14,42 30,36 18,22 34,28"/>' +
                '<text x="50" y="52" text-anchor="middle" fill="' + textc + '" font-size="20" font-weight="900" font-family="Arial,sans-serif">' + pct + '</text>' +
                '<text x="50" y="66" text-anchor="middle" fill="' + accent + '" font-size="9" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif">OFF</text>' +
            '</svg>';
        } else if (style === 'pill') {
            inner = '<span class="bd-badge-pill">' + pct + ' <span class="bd-badge-pill__off">OFF</span></span>';
        } else if (style === 'corner-fold') {
            inner = '<span class="bd-badge-fold"><span class="bd-badge-fold__txt">' + pct + '</span></span>';
        } else if (style === 'ticket') {
            inner = '<span class="bd-badge-ticket"><span class="bd-badge-ticket__inner"><span class="bd-badge-ticket__pct">' + pct + '</span><span class="bd-badge-ticket__off">OFF</span></span></span>';
        } else if (style === 'shield') {
            inner = '<svg viewBox="0 0 64 74" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">' +
                '<path d="M32 4 L56 14 V36 C56 52 44 62 32 70 C20 62 8 52 8 36 V14 Z" fill="' + color + '" stroke="' + accent + '" stroke-width="2" stroke-opacity="0.5"/>' +
                '<path d="M32 10 L50 18 V36 C50 48 41 56 32 62 C23 56 14 48 14 36 V18 Z" fill="none" stroke="' + accent + '" stroke-width="1.2" opacity="0.45"/>' +
                '<text x="32" y="38" text-anchor="middle" fill="' + textc + '" font-size="16" font-weight="900" font-family="Arial,sans-serif">' + pct + '</text>' +
                '<text x="32" y="50" text-anchor="middle" fill="' + accent + '" font-size="7" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif">OFF</text>' +
            '</svg>';
        } else if (style === 'flag') {
            inner = '<svg viewBox="0 0 58 82" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">' +
                '<path d="M4 0 H54 V68 L29 54 L4 68 Z" fill="' + color + '"/>' +
                '<path d="M4 0 H54 V6 H4 Z" fill="rgba(0,0,0,.18)"/>' +
                '<path d="M4 0 H54 V68 L29 54 L4 68 Z" fill="none" stroke="' + accent + '" stroke-width="1.2" opacity="0.45"/>' +
                '<text x="29" y="34" text-anchor="middle" fill="' + textc + '" font-size="18" font-weight="900" font-family="Arial,sans-serif">' + pct + '</text>' +
                '<text x="29" y="48" text-anchor="middle" fill="' + accent + '" font-size="8" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif">OFF</text>' +
            '</svg>';
        } else if (style === 'rosette') {
            inner = '<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" focusable="false" aria-hidden="true">' +
                '<path d="M50 18 L58 6 L66 18 L78 14 L74 28 L90 34 L78 44 L84 58 L70 56 L64 72 L50 62 L36 72 L30 56 L16 58 L22 44 L10 34 L26 28 L22 14 L34 18 Z" fill="' + color + '"/>' +
                '<circle cx="50" cy="44" r="20" fill="' + color + '" stroke="' + accent + '" stroke-width="2" stroke-opacity="0.55"/>' +
                '<circle cx="50" cy="44" r="16" fill="none" stroke="' + accent + '" stroke-width="1.2" stroke-dasharray="2 2" opacity="0.45"/>' +
                '<text x="50" y="43" text-anchor="middle" fill="' + textc + '" font-size="16" font-weight="900" font-family="Arial,sans-serif">' + pct + '</text>' +
                '<text x="50" y="55" text-anchor="middle" fill="' + accent + '" font-size="7" font-weight="800" letter-spacing="1.5" font-family="Arial,sans-serif">OFF</text>' +
                '<path d="M40 62 L34 92 L50 82 L66 92 L60 62" fill="' + color + '" fill-opacity="0.75"/>' +
            '</svg>';
        }
        return '<div class="bd-discount-badge' + posClass + ' bd-badge--' + style + '" style="' + styleAttr + '" role="img" aria-label="' + discount + '% off" data-bd-badge="' + style + '">' + inner + '</div>';
    }
    window.bdBuildDiscountBadgeHTML = bdBuildBookmarkHTML;
    // ================================================================
    var notifyTimer = null;

    function showNotify( text ) {
        var el   = $( '#notification' );
        var txt  = $( '#notificationText' );

        if ( ! el || ! txt ) return;

        txt.textContent = text;
        el.classList.add( 'show' );

        if ( notifyTimer ) {
            clearTimeout( notifyTimer );
        }

        notifyTimer = setTimeout( function() {
            el.classList.remove( 'show' );
        }, 3000 );
    }

    // Make globally available
    window.bdShowNotify = showNotify;


    // ================================================================
    //  2. HERO SLIDER
    // ================================================================
    var slider = {
        current: 0,
        total: 0,
        interval: null,
        delay: 5000,
        speed: 800,
        autoplay: true,
        effect: 'fade',
        _cleanup: null,

        init: function() {
            var heroSlider = $( '#heroSlider' );
            if ( ! heroSlider ) return;

            this.total = parseInt( heroSlider.getAttribute( 'data-total' ) ) || 0;
            if ( this.total <= 0 ) return;

            this.effect   = heroSlider.getAttribute( 'data-effect' ) || 'fade';
            this.speed    = parseInt( heroSlider.getAttribute( 'data-speed' ), 10 ) || 800;
            this.delay    = parseInt( heroSlider.getAttribute( 'data-delay' ), 10 ) || 5000;
            this.autoplay = heroSlider.getAttribute( 'data-autoplay' ) !== '0';

            // Expose for Customizer live preview
            this._hero = heroSlider;

            // Ensure first slide is active
            var slides = $$( '.slide' );
            if ( slides.length && ! heroSlider.querySelector( '.slide.active' ) ) {
                slides[0].classList.add( 'active' );
            }

            // Start autoplay
            this.startAutoplay();

            // Arrow buttons
            var prevBtn = $( '#sliderPrev' );
            var nextBtn = $( '#sliderNext' );

            if ( prevBtn ) {
                prevBtn.addEventListener( 'click', function() {
                    slider.change( -1 );
                } );
            }

            if ( nextBtn ) {
                nextBtn.addEventListener( 'click', function() {
                    slider.change( 1 );
                } );
            }

            // Dot buttons
            var dots = $$( '.slider-dot' );
            dots.forEach( function( dot ) {
                dot.addEventListener( 'click', function() {
                    var slideIndex = parseInt( this.getAttribute( 'data-slide' ), 10 );
                    var dir = slideIndex > slider.current ? 1 : -1;
                    slider.goTo( slideIndex, dir );
                    slider.resetAutoplay();
                } );
            } );

            // Touch + Mouse drag (Pointer Events API covers both)
            var pointerStartX = 0;
            var pointerMoved  = false;

            heroSlider.addEventListener( 'pointerdown', function( e ) {
                pointerStartX = e.clientX;
                pointerMoved  = false;
                heroSlider.setPointerCapture( e.pointerId );
            }, { passive: true } );

            heroSlider.addEventListener( 'pointermove', function( e ) {
                if ( Math.abs( e.clientX - pointerStartX ) > 8 ) {
                    pointerMoved = true;
                }
            }, { passive: true } );

            heroSlider.addEventListener( 'pointerup', function( e ) {
                if ( ! pointerMoved ) return;
                var diff = pointerStartX - e.clientX;
                if ( Math.abs( diff ) > 40 ) {
                    slider.change( diff > 0 ? 1 : -1 );
                    slider.resetAutoplay();
                }
            }, { passive: true } );

            // Prevent image ghost drag
            heroSlider.addEventListener( 'dragstart', function( e ) {
                e.preventDefault();
            } );

            // Pause on hover
            heroSlider.addEventListener( 'mouseenter', function() {
                slider.stopAutoplay();
            } );

            heroSlider.addEventListener( 'mouseleave', function() {
                slider.startAutoplay();
            } );
        },

        goTo: function( n, dir ) {
            var slides = $$( '.slide' );
            var dots   = $$( '.slider-dot' );

            if ( slides.length === 0 ) return;

            var total = this.total;
            var prevIndex = this.current;

            // Wrap around
            if ( n >= total ) n = 0;
            if ( n < 0 ) n = total - 1;

            if ( n === prevIndex ) return;

            var direction = dir || ( n > prevIndex ? 1 : -1 );
            // wrap detection
            if ( prevIndex === total - 1 && n === 0 ) direction = 1;
            if ( prevIndex === 0 && n === total - 1 ) direction = -1;
            var dirClass = direction === -1 ? 'is-prev' : 'is-next';

            this.current = n;

            // clean classes
            slides.forEach( function( s ) {
                s.classList.remove( 'is-prev', 'is-next', 'no-trans' );
                // keep was-active only for the previous one
                if ( s !== slides[ prevIndex ] ) {
                    s.classList.remove( 'was-active' );
                }
            } );

            // prepare incoming slide for prev direction
            if ( direction === -1 ) {
                slides[ n ].classList.add( 'no-trans', 'is-prev' );
                // force reflow
                void slides[ n ].offsetHeight;
                slides[ n ].classList.remove( 'no-trans' );
            } else {
                slides[ n ].classList.add( 'is-next' );
            }

            // mark previous
            slides[ prevIndex ].classList.remove( 'active' );
            slides[ prevIndex ].classList.add( 'was-active', dirClass );

            // activate new
            slides[ n ].classList.add( 'active', dirClass );

            // dots
            dots.forEach( function( d ) { d.classList.remove( 'active' ); } );
            if ( dots[ this.current ] ) {
                dots[ this.current ].classList.add( 'active' );
            }

            // cleanup
            clearTimeout( this._cleanup );
            var speed = this.speed || 800;
            var newIndex = n;
            this._cleanup = setTimeout( function() {
                slides.forEach( function( s, idx ) {
                    if ( idx !== newIndex ) {
                        s.classList.remove( 'was-active', 'is-prev', 'is-next', 'no-trans' );
                    } else {
                        s.classList.remove( 'is-prev', 'is-next', 'no-trans' );
                    }
                } );
            }, speed + 120 );
        },

        change: function( dir ) {
            this.goTo( this.current + dir, dir );
            this.resetAutoplay();
        },

        startAutoplay: function() {
            var self = this;
            if ( this.total <= 1 ) return;
            if ( ! this.autoplay ) return;
            this.stopAutoplay();
            this.interval = setInterval( function() {
                self.goTo( self.current + 1, 1 );
            }, this.delay );
        },

        stopAutoplay: function() {
            if ( this.interval ) {
                clearInterval( this.interval );
                this.interval = null;
            }
        },

        resetAutoplay: function() {
            this.stopAutoplay();
            this.startAutoplay();
        },

        applySettings: function( opts ) {
            if ( ! this._hero ) return;
            if ( opts.effect ) {
                var fxClasses = ['bd-fx-fade','bd-fx-slide','bd-fx-slidev','bd-fx-zoom','bd-fx-book','bd-fx-cube','bd-fx-cards','bd-fx-cover','bd-fx-parallax','bd-fx-ken'];
                fxClasses.forEach( function( c ) { slider._hero.classList.remove( c ); } );
                this._hero.classList.add( 'bd-fx-' + opts.effect );
                this._hero.setAttribute( 'data-effect', opts.effect );
                this.effect = opts.effect;
            }
            if ( typeof opts.speed !== 'undefined' ) {
                this.speed = parseInt( opts.speed, 10 ) || 800;
                this._hero.style.setProperty( '--bd-slider-speed', this.speed + 'ms' );
                this._hero.setAttribute( 'data-speed', String( this.speed ) );
            }
            if ( typeof opts.delay !== 'undefined' ) {
                this.delay = parseInt( opts.delay, 10 ) || 5000;
                this._hero.setAttribute( 'data-delay', String( this.delay ) );
                this.resetAutoplay();
            }
            if ( typeof opts.autoplay !== 'undefined' ) {
                this.autoplay = !!opts.autoplay;
                this._hero.setAttribute( 'data-autoplay', this.autoplay ? '1' : '0' );
                if ( this.autoplay ) { this.startAutoplay(); } else { this.stopAutoplay(); }
            }
        }
    };

    // Expose for Customizer live preview
    window.bdSlider = slider;

    // ================================================================
    //  3. MOBILE MENU
    // ================================================================
    var mobileMenu = {

        init: function() {
            var openBtn    = $( '#menuOpen' );
            var closeBtn   = $( '#menuClose' );
            var overlay    = $( '#menuOverlay' );

            if ( openBtn ) {
                openBtn.addEventListener( 'click', function() {
                    mobileMenu.open();
                } );
            }

            if ( closeBtn ) {
                closeBtn.addEventListener( 'click', function() {
                    mobileMenu.close();
                } );
            }

            if ( overlay ) {
                overlay.addEventListener( 'click', function() {
                    mobileMenu.close();
                } );
            }

            // Close menu on menu item click (smooth scroll links)
            var menuItems = $$( '.mobile-menu .menu-item' );
            menuItems.forEach( function( item ) {
                item.addEventListener( 'click', function() {
                    var href = this.getAttribute( 'href' );
                    // Only close if it's a hash link on same page
                    if ( href && href.indexOf( '#' ) !== -1 ) {
                        mobileMenu.close();
                    }
                } );
            } );
        },

        open: function() {
            var menu    = $( '#mobileMenu' );
            var overlay = $( '#menuOverlay' );

            if ( menu ) menu.classList.add( 'active' );
            if ( overlay ) overlay.classList.add( 'active' );
            document.body.style.overflow = 'hidden';
        },

        close: function() {
            var menu    = $( '#mobileMenu' );
            var overlay = $( '#menuOverlay' );

            if ( menu ) menu.classList.remove( 'active' );
            if ( overlay ) overlay.classList.remove( 'active' );
            document.body.style.overflow = '';
        }
    };


    // ================================================================
    //  4. SEARCH OVERLAY
    // ================================================================
    var search = {

        debounceTimer: null,

        init: function() {
            var openBtn  = $( '#searchOpen' );
            var closeBtn = $( '#searchClose' );
            var input    = $( '#searchInput' );
            var form     = $( '#bdSearchForm' );

            if ( openBtn ) {
                openBtn.addEventListener( 'click', function() {
                    search.open();
                } );
            }

            if ( closeBtn ) {
                closeBtn.addEventListener( 'click', function() {
                    search.close();
                } );
            }

            // AJAX Search on typing
            if ( input ) {
                input.addEventListener( 'input', function() {
                    var query = this.value;
                    search.debounceSearch( query );
                } );
            }

            // Form submit (fallback to WordPress search)
            if ( form ) {
                form.addEventListener( 'submit', function( e ) {
                    var input = $( '#searchInput' );
                    if ( input && input.value.trim().length < 2 ) {
                        e.preventDefault();
                    }
                } );
            }
        },

        open: function() {
            var overlay = $( '#searchOverlay' );
            var input   = $( '#searchInput' );

            if ( overlay ) overlay.classList.add( 'active' );
            document.body.style.overflow = 'hidden';

            setTimeout( function() {
                if ( input ) input.focus();
            }, 300 );
        },

        close: function() {
            var overlay = $( '#searchOverlay' );
            var input   = $( '#searchInput' );
            var results = $( '#searchResults' );

            if ( overlay ) overlay.classList.remove( 'active' );
            document.body.style.overflow = '';

            if ( input ) input.value = '';
            if ( results ) results.innerHTML = '';
        },

        debounceSearch: function( query ) {
            var self = this;

            if ( this.debounceTimer ) {
                clearTimeout( this.debounceTimer );
            }

            this.debounceTimer = setTimeout( function() {
                self.doSearch( query );
            }, 300 );
        },

        doSearch: function( query ) {
            var results = $( '#searchResults' );

            if ( ! results ) return;

            if ( query.length < 2 ) {
                results.innerHTML = '';
                return;
            }

            // Check if bdData exists (WordPress localized data)
            if ( typeof bdData === 'undefined' ) {
                results.innerHTML = '<p style="text-align:center;color:var(--text-muted);padding:30px 0;font-size:0.9rem">Press Enter to search...</p>';
                return;
            }

            // Show loading
            results.innerHTML = '<p style="text-align:center;color:var(--text-muted);padding:30px 0"><span style="display:inline-block;width:20px;height:20px;border:2px solid var(--border);border-top-color:var(--color-primary);border-radius:50%;animation:spin 0.6s linear infinite"></span></p>';

            // AJAX request
            var formData = new FormData();
            formData.append( 'action', 'bd_search' );
            formData.append( 'nonce', bdData.nonce );
            formData.append( 'query', query );

            fetch( bdData.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            } )
            .then( function( response ) { return response.json(); } )
            .then( function( data ) {
                if ( data.success && data.data.length > 0 ) {
                    var html = '';
                    data.data.forEach( function( item ) {
                        // Defense-in-depth: URL comes from get_permalink() server-side,
                        // but escape it anyway and reject non-http(s) schemes.
                        var safeUrl = String( item.url || '' );
                        if ( ! /^https?:\/\//i.test( safeUrl ) ) {
                            safeUrl = '#';
                        }
                        html += '<a href="' + search.escapeHtml( safeUrl ) + '" class="search-result-item" style="text-decoration:none;color:var(--text)">';
                        html += '<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:4px">';
                        html += '<strong style="font-size:0.95rem">' + search.escapeHtml( item.title ) + '</strong>';
                        html += '<span style="font-size:0.7rem;padding:3px 8px;border-radius:6px;background:var(--bg-alt);color:var(--text-muted)">' + search.escapeHtml( item.type ) + '</span>';
                        html += '</div>';
                        html += '<p style="font-size:0.85rem;color:var(--text-muted);margin:0">' + search.escapeHtml( item.desc ) + '</p>';
                        html += '</a>';
                    } );
                    results.innerHTML = html;
                } else {
                    var noResultsText = ( typeof bdData !== 'undefined' && bdData.i18n && bdData.i18n.noResults ) ? bdData.i18n.noResults : 'No results found for';
                    results.innerHTML = '<p style="text-align:center;color:var(--text-muted);padding:40px 0">' + noResultsText + ' "' + search.escapeHtml( query ) + '"</p>';
                }
            } )
            .catch( function() {
                results.innerHTML = '<p style="text-align:center;color:var(--text-muted);padding:30px 0">Search error. Press Enter to use standard search.</p>';
            } );
        },

        escapeHtml: function( str ) {
            var div = document.createElement( 'div' );
            div.appendChild( document.createTextNode( str ) );
            return div.innerHTML;
        }
    };


    // ================================================================
    //  5. THEME TOGGLE (Dark / Light)
    // ================================================================
    var themeToggle = {

        init: function() {
            var btn = $( '#themeToggle' );

            if ( ! btn ) return;

            // The actual mode was already applied by the inline <head>
            // script (saved choice → admin default → auto). Just make
            // sure the toggle icon matches whatever is active now.
            var current = document.documentElement.getAttribute( 'data-theme' ) || 'light';
            this.updateIcons( current );

            var self = this;
            btn.addEventListener( 'click', function() {
                self.toggle();
            } );
        },

        toggle: function() {
            var html    = document.documentElement;
            var isDark  = html.getAttribute( 'data-theme' ) === 'dark';
            var newMode = isDark ? 'light' : 'dark';

            html.setAttribute( 'data-theme', newMode );
            localStorage.setItem( 'bd_theme', newMode );

            this.updateIcons( newMode );
        },

        updateIcons: function( mode ) {
            var sun  = $( '#sunIcon' );
            var moon = $( '#moonIcon' );

            if ( ! sun || ! moon ) return;

            if ( mode === 'dark' ) {
                sun.style.display  = 'inline-flex';
                moon.style.display = 'none';
            } else {
                sun.style.display  = 'none';
                moon.style.display = 'inline-flex';
            }
        }
    };


    // ================================================================
    //  6. HEADER SCROLL EFFECT
    // ================================================================
    var headerScroll = {

        init: function() {
            var header = $( '#siteHeader' );

            if ( ! header ) return;

            window.addEventListener( 'scroll', function() {
                var scrollY = window.pageYOffset || document.documentElement.scrollTop;

                // Add/remove scrolled class
                if ( scrollY > 50 ) {
                    header.classList.add( 'scrolled' );
                } else {
                    header.classList.remove( 'scrolled' );
                }
            }, { passive: true } );
        }
    };


    // ================================================================
    //  8. NEWSLETTER FORM (AJAX)
    // ================================================================
    var newsletter = {

        init: function() {
            var form = $( '#newsletterForm' );

            if ( ! form ) return;

            form.addEventListener( 'submit', function( e ) {
                e.preventDefault();
                newsletter.submit();
            } );
        },

        submit: function() {
            var emailInput = $( '#newsletterEmail' );
            var btn        = $( '#newsletterBtn' );

            if ( ! emailInput || ! btn ) return;

            var email = emailInput.value.trim();

            if ( ! email || ! newsletter.isValidEmail( email ) ) {
                showNotify( 'Please enter a valid email address.' );
                return;
            }

            // Check if bdData exists
            if ( typeof bdData === 'undefined' ) {
                showNotify( 'Thanks for subscribing!' );
                emailInput.value = '';
                return;
            }

            // Disable button
            var originalText = btn.textContent;
            btn.textContent = '...';
            btn.disabled = true;

            // AJAX request
            var formData = new FormData();
            formData.append( 'action', 'bd_subscribe' );
            formData.append( 'nonce', bdData.nonce );
            formData.append( 'email', email );

            fetch( bdData.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            } )
            .then( function( response ) { return response.json(); } )
            .then( function( data ) {
                if ( data.success ) {
                    showNotify( data.data );
                    emailInput.value = '';
                } else {
                    showNotify( data.data || 'Something went wrong.' );
                }
            } )
            .catch( function() {
                showNotify( 'Network error. Please try again.' );
            } )
            .finally( function() {
                btn.textContent = originalText;
                btn.disabled = false;
            } );
        },

        isValidEmail: function( email ) {
            var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test( email );
        }
    };


    // ================================================================
    //  9. SCROLL ANIMATIONS (Intersection Observer)
    // ================================================================
    var scrollAnimations = {

        init: function() {
            if ( ! ( 'IntersectionObserver' in window ) ) return;

            var options = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            var observer = new IntersectionObserver( function( entries ) {
                entries.forEach( function( entry ) {
                    if ( entry.isIntersecting ) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                        observer.unobserve( entry.target );
                    }
                } );
            }, options );

            var animatedElements = $$(
                '.project-card, .post-card, .doc-card, .team-card'
            );

            animatedElements.forEach( function( el, i ) {
                el.style.opacity = '0';
                el.style.transform = 'translateY(30px)';
                el.style.transition = 'opacity 0.6s ease ' + ( i % 4 * 0.1 ) + 's, transform 0.6s ease ' + ( i % 4 * 0.1 ) + 's';
                observer.observe( el );
            } );
        }
    };


    // ================================================================
    //  10. KEYBOARD SHORTCUTS
    // ================================================================
    var keyboard = {

        init: function() {
            document.addEventListener( 'keydown', function( e ) {

                // ESC key
                if ( e.key === 'Escape' ) {
                    search.close();
                    mobileMenu.close();
                }

                // "/" key to open search (when not in input)
                if ( e.key === '/' && ! keyboard.isInputFocused() ) {
                    var searchOverlay = $( '#searchOverlay' );
                    if ( searchOverlay && ! searchOverlay.classList.contains( 'active' ) ) {
                        e.preventDefault();
                        search.open();
                    }
                }

            } );
        },

        isInputFocused: function() {
            var active = document.activeElement;
            if ( ! active ) return false;

            var tag = active.tagName.toLowerCase();
            return ( tag === 'input' || tag === 'textarea' || tag === 'select' || active.isContentEditable );
        }
    };


    // ================================================================
    //  11. SMOOTH SCROLL FOR ANCHOR LINKS
    // ================================================================
    var smoothScroll = {

        init: function() {
            var links = $$( 'a[href*="#"]' );

            links.forEach( function( link ) {
                link.addEventListener( 'click', function( e ) {
                    var href = this.getAttribute( 'href' );

                    // Only handle hash links on same page
                    if ( ! href || href === '#' ) return;

                    // Check if it's same page
                    var hashIndex = href.indexOf( '#' );
                    if ( hashIndex === -1 ) return;

                    var hash = href.substring( hashIndex );
                    var path = href.substring( 0, hashIndex );

                    // If path is empty or matches current page
                    if ( path === '' || path === window.location.pathname || path === window.location.href.split( '#' )[0] ) {
                        var target = document.querySelector( hash );

                        if ( target ) {
                            e.preventDefault();

                            var headerHeight = 80;
                            var targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;

                            window.scrollTo( {
                                top: targetPosition,
                                behavior: 'smooth'
                            } );
                        }
                    }
                } );
            } );
        }
    };


    // ================================================================
    //  12. LOADING ANIMATION (Add spin keyframe)
    // ================================================================
    function addSpinKeyframe() {
        var style = document.createElement( 'style' );
        style.textContent = '@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }';
        document.head.appendChild( style );
    }


    // ================================================================
    //  13. ACCESSIBILITY: Focus Trap for Modals
    // ================================================================
    var focusTrap = {

        trapElement: null,

        trap: function( element ) {
            this.trapElement = element;

            var focusable = element.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), textarea:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
            );

            if ( focusable.length === 0 ) return;

            var first = focusable[0];
            var last  = focusable[ focusable.length - 1 ];

            element.addEventListener( 'keydown', function( e ) {
                if ( e.key !== 'Tab' ) return;

                if ( e.shiftKey ) {
                    if ( document.activeElement === first ) {
                        e.preventDefault();
                        last.focus();
                    }
                } else {
                    if ( document.activeElement === last ) {
                        e.preventDefault();
                        first.focus();
                    }
                }
            } );

            first.focus();
        }
    };


    // ================================================================
    //  14. LAZY LOAD ENHANCEMENT
    // ================================================================
    var lazyLoad = {

        init: function() {
            // Add loading="lazy" to images that don't have it
            var images = $$( 'img:not([loading])' );

            images.forEach( function( img ) {
                // Skip small images and slider images
                if ( img.closest( '.slide' ) || img.closest( '.site-header' ) ) return;
                img.setAttribute( 'loading', 'lazy' );
            } );
        }
    };


    // ================================================================
    //  15. SKELETON SHIMMER LOADING
    // ================================================================
    var skeletonLoader = {
        init: function() {
            var enabled = document.body.classList.contains( 'skeleton-enabled' );
            if ( ! enabled ) return;

            var cards = $$( '.project-card, .post-card, .doc-card, .team-card, .shop-product-card' );

            cards.forEach( function( card, i ) {
                if ( card.querySelector( 'img' ) && ! card.dataset.forceSkeleton ) return;

                card.classList.add( 'skeleton-card' );

                var shimmer = document.createElement( 'div' );
                shimmer.className = 'skeleton-shimmer';
                shimmer.style.cssText = 'position:absolute;top:0;left:0;width:100%;height:100%;z-index:2;pointer-events:none;border-radius:20px;';

                card.style.position = 'relative';
                card.appendChild( shimmer );

                setTimeout( function() {
                    if ( shimmer && shimmer.parentNode ) shimmer.parentNode.removeChild( shimmer );
                    card.classList.remove( 'skeleton-card' );
                }, 900 + ( i * 120 ) );
            } );
        }
    };


    // ================================================================
    //  16. BACK TO TOP (Optional Enhancement)
    // ================================================================
    var backToTop = {

        init: function() {
            var logo = $( '.site-logo' );

            if ( logo && document.body.classList.contains( 'is-front-page' ) ) {
                logo.addEventListener( 'click', function() {
                    // Smooth scroll top fallback handled by anchor standard
                } );
            }
        }
    };


    // ================================================================
    //  17. SINGLE FEATURED PRODUCT MULTI-SLIDER (WooCommerce Single Mode)
    // ================================================================
    var singleProductSlider = {
        init: function() {
            var prevBtn = $( '#singlePrev' );
            var nextBtn = $( '#singleNext' );
            var container = $( '#shopSingleShowcase' );

            if ( ! prevBtn || ! nextBtn || ! container ) return;

            // Load products from JSON tag
            var jsonEl = $( '#bd-single-products-json' );
            if ( ! jsonEl ) return;

            try {
                var products = JSON.parse( jsonEl.textContent );
                if ( ! products || products.length <= 1 ) return;

                var currentIndex = 0;

                function updateCard(index) {
                    var prod = products[index];

                    // Select elements
                    var imgCol = container.querySelector( 'div:first-child' );
                    var infoCol = container.querySelector( 'div:last-child' );

                    if ( ! imgCol || ! infoCol ) return;

                    // Update Image
                    if ( prod.image ) {
                        imgCol.innerHTML = '';
                        var img = document.createElement( 'img' );
                        img.src = prod.image;
                        img.alt = prod.title;
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'cover';
                        imgCol.appendChild( img );
                    } else {
                        imgCol.innerHTML = '<div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center;"><div style="opacity:0.15; transform:scale(2);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="48" height="48"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg></div></div>';
                    }

                    // Add the Balochi-embroidered bookmark sale badge back if applicable
                    if ( prod.on_sale && prod.discount > 0 ) {
                        imgCol.insertAdjacentHTML( 'beforeend', bdBuildBookmarkHTML( prod.discount, 'md' ) );
                    }

                    // Update Title
                    var titleEl = infoCol.querySelector( 'h3' );
                    if ( titleEl ) titleEl.textContent = prod.title;

                    // Update Desc
                    var descEl = infoCol.querySelector( 'p' );
                    if ( descEl ) descEl.textContent = prod.desc;

                    // Update Price
                    var priceEl = infoCol.querySelector( 'div:nth-child(4)' );
                    if ( priceEl ) priceEl.innerHTML = prod.price;

                    // Update Rating Stars
                    var ratingEl = infoCol.querySelector( 'div:first-child' );
                    if ( ratingEl ) {
                        ratingEl.innerHTML = '';
                        var fullStars = Math.floor( prod.rating );
                        for ( var s = 1; s <= 5; s++ ) {
                            ratingEl.innerHTML += s <= fullStars ? '★' : '☆';
                        }
                    }

                    // Update Buy Link
                    var linkBtn = infoCol.querySelector( '.btn-gradient' );
                    if ( linkBtn ) linkBtn.href = prod.link;
                }

                nextBtn.addEventListener( 'click', function() {
                    currentIndex = ( currentIndex + 1 ) % products.length;
                    updateCard( currentIndex );
                } );

                prevBtn.addEventListener( 'click', function() {
                    currentIndex = ( currentIndex - 1 + products.length ) % products.length;
                    updateCard( currentIndex );
                } );

            } catch ( e ) {
                console.error( "JSON Parse error on single mode slider", e );
            }
        }
    };


    // ================================================================
    //  18. BLOG LOAD MORE (AJAX)
    // ================================================================
    var blogLoadMore = {
        init: function() {
            var btn = document.getElementById( 'bd-loadmore-btn' );
            if ( ! btn ) return;
            btn.addEventListener( 'click', function() { blogLoadMore.load(); } );
        },
        load: function() {
            var btn    = document.getElementById( 'bd-loadmore-btn' );
            var grid   = document.getElementById( 'bd-blog-grid' );
            var status = document.querySelector( '.bd-loadmore-status' );
            if ( ! btn || ! grid || typeof bdData === 'undefined' ) return;

            var page         = parseInt( btn.getAttribute( 'data-page' ) ) || 1;
            var perPage      = parseInt( btn.getAttribute( 'data-per-page' ) ) || 6;
            var initialCount = parseInt( btn.getAttribute( 'data-initial-count' ) ) || 6;
            var loadingText  = btn.getAttribute( 'data-loading-text' ) || 'Loading...';
            var nomoreText   = btn.getAttribute( 'data-nomore-text' ) || 'No more posts';
            var archiveUrl   = btn.getAttribute( 'data-archive-url' ) || '';
            var originalHTML = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<span style="opacity:0">' + loadingText + '</span><span style="position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:20px;height:20px;border:2.5px solid rgba(255,255,255,0.3);border-top-color:#fff;border-radius:50%;animation:bd-spin 0.6s linear infinite"></span>';

            var fd = new FormData();
            fd.append( 'action',         'bd_loadmore' );
            fd.append( 'nonce',          bdData.nonce );
            fd.append( 'page',           page );
            fd.append( 'per_page',       perPage );
            fd.append( 'initial_count',  initialCount );

            fetch( bdData.ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' } )
            .then( function( r ) { return r.json(); } )
            .then( function( data ) {
                if ( data.success && data.data.html ) {
                    grid.insertAdjacentHTML( 'beforeend', data.data.html );
                    btn.setAttribute( 'data-page', page + 1 );

                    if ( status ) {
                        status.style.display = 'block';
                        status.textContent = ( data.data.shown || 0 ) + ' / ' + ( data.data.total || 0 );
                    }

                    if ( ! data.data.has_more ) {
                        var wrap = btn.parentNode;
                        btn.remove();
                        var msg = document.createElement( 'div' );
                        msg.className = 'bd-nomore-msg';
                        msg.textContent = nomoreText;
                        wrap.appendChild( msg );
                        if ( archiveUrl ) {
                            var link = document.createElement( 'a' );
                            link.href = archiveUrl;
                            link.className = 'bd-blog-archive-link';
                            link.textContent = bdData.i18n && bdData.i18n.viewArchive ? bdData.i18n.viewArchive : 'View Full Archive';
                            wrap.appendChild( link );
                        }
                        if ( status ) status.style.display = 'none';
                    } else {
                        btn.disabled = false;
                        btn.innerHTML = originalHTML;
                    }
                } else {
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                }
            } )
            .catch( function() {
                btn.disabled = false;
                btn.innerHTML = originalHTML;
                if ( status ) { status.style.display = 'block'; status.textContent = 'Error. Try again.'; }
            } );
        }
    };


    // ================================================================
    //  INITIALIZE EVERYTHING
    // ================================================================
    domReady( function() {

        // Add spin animation
        addSpinKeyframe();

        // Initialize all modules
        slider.init();
        mobileMenu.init();
        search.init();
        themeToggle.init();
        headerScroll.init();
        newsletter.init();
        scrollAnimations.init();
        keyboard.init();
        smoothScroll.init();
        lazyLoad.init();
        backToTop.init();
        skeletonLoader.init();
        singleProductSlider.init();
        blogLoadMore.init();
    } );

} )();
