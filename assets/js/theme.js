( function () {
    'use strict';

    var domReady = function ( callback ) {
        if ( document.readyState === 'loading' ) {
            document.addEventListener( 'DOMContentLoaded', callback );
        } else {
            callback();
        }
    };

    var toggleClass = function ( element, className ) {
        if ( element ) {
            element.classList.toggle( className );
        }
    };

    var openModal = function ( modal ) {
        if ( ! modal ) {
            return;
        }

        modal.classList.remove( 'hidden' );
        modal.setAttribute( 'aria-hidden', 'false' );
        document.body.classList.add( 'digitalpro-modal-open' );
    };

    var closeModal = function ( modal ) {
        if ( ! modal ) {
            return;
        }

        modal.classList.add( 'hidden' );
        modal.setAttribute( 'aria-hidden', 'true' );
        document.body.classList.remove( 'digitalpro-modal-open' );
    };

    var selectBudgetOption = function ( button ) {
        var selectedBudget = button.dataset.budget || '';
        var hiddenInput = document.getElementById( 'input-selected-budget' );
        if ( hiddenInput ) {
            hiddenInput.value = selectedBudget;
        }

        var budgetButtons = document.querySelectorAll( '.btn-budget-option' );
        budgetButtons.forEach( function ( btn ) {
            btn.classList.remove( 'bg-[#FF4E9C]', 'border-[#FF4E9C]', 'text-white' );
            btn.classList.add( 'bg-[#140F24]', 'border-[#2A233A]', 'text-[#A5A5AE]' );
        } );

        button.classList.remove( 'bg-[#140F24]', 'border-[#2A233A]', 'text-[#A5A5AE]' );
        button.classList.add( 'bg-[#FF4E9C]', 'border-[#FF4E9C]', 'text-white' );
    };

    var updateCaseContent = function ( caseData ) {
        var selectors = {
            title: document.getElementById( 'case-client-title' ),
            category: document.getElementById( 'case-client-category' ),
            tags: document.getElementById( 'case-tags-container' ),
            beforeText: document.getElementById( 'case-before-text' ),
            afterText: document.getElementById( 'case-after-text' ),
            quoteText: document.getElementById( 'case-quote-text' ),
            authorText: document.getElementById( 'case-author-text' ),
            trafficBadge: document.getElementById( 'case-traffic-badge' ),
            convBadge: document.getElementById( 'case-conv-badge' ),
        };

        if ( selectors.title ) {
            selectors.title.textContent = caseData.title;
        }

        if ( selectors.category ) {
            selectors.category.textContent = caseData.category;
        }

        if ( selectors.tags ) {
            selectors.tags.innerHTML = '';
            caseData.tags.forEach( function ( tag ) {
                var tagItem = document.createElement( 'span' );
                tagItem.className = 'px-3 py-1 bg-[#1A132C] border border-[#2A233A] text-[10px] font-mono tracking-wider text-[#C8A6FF] rounded';
                tagItem.textContent = tag;
                selectors.tags.appendChild( tagItem );
            } );
        }

        if ( selectors.beforeText ) {
            selectors.beforeText.textContent = caseData.beforeText;
        }

        if ( selectors.afterText ) {
            selectors.afterText.textContent = caseData.afterText;
        }

        if ( selectors.quoteText ) {
            selectors.quoteText.textContent = caseData.quote;
        }

        if ( selectors.authorText ) {
            selectors.authorText.textContent = caseData.author;
        }

        if ( selectors.trafficBadge ) {
            selectors.trafficBadge.textContent = caseData.traffic;
        }

        if ( selectors.convBadge ) {
            selectors.convBadge.textContent = caseData.conversion;
        }
    };

    var initCaseSlider = function () {
        var cases = [
            {
                title: 'ECOLINE',
                category: 'Online store of ecological goods',
                tags: [ 'E-Commerce', 'SEO', 'Paid Media' ],
                beforeText: 'Minimal online visibility and stagnant organic sales',
                afterText: 'Increased website traffic by 120%, increased conversion rate by 80%',
                quote: '"Cooperation with DigitalPro has taken our business to a new level. Now we don\'t just sell products, but also support an eco-friendly trend."',
                author: '— Iryna Nikitina, CEO, Ecoline',
                traffic: 'TRAFFIC: +120%',
                conversion: 'CONVERSION: +80%',
            },
            {
                title: 'NEOM TECH',
                category: 'AI SaaS Platform for Enterprise',
                tags: [ 'AI', 'Enterprise', 'Innovation' ],
                beforeText: 'Low product adoption and limited pipeline velocity',
                afterText: 'Scaled enterprise demand generation with 4.8x sales-qualified leads',
                quote: '"DigitalPro helped us build a coherent AI narrative and convert awareness into qualified enterprise opportunities."',
                author: '— Markus Lee, Founder, Neom Tech',
                traffic: 'TRAFFIC: +220%',
                conversion: 'CONVERSION: +72%',
            },
            {
                title: 'VELO AUDIO',
                category: 'Luxury Acoustic Tech Brand',
                tags: [ 'Design', 'Luxury', 'Retail' ],
                beforeText: 'Brand messaging felt fragmented across channels',
                afterText: 'Turned audience interest into a 94% uplift in premium product demand',
                quote: '"The campaign design was exquisite, and results were immediate. Our premium customers engaged deeply."',
                author: '— Elena Mason, CMO, Velo Audio',
                traffic: 'TRAFFIC: +180%',
                conversion: 'CONVERSION: +64%',
            },
        ];

        var currentIndex = 0;
        var updateButtons = function ( index ) {
            var buttons = document.querySelectorAll( '.btn-select-case' );
            buttons.forEach( function ( button ) {
                if ( parseInt( button.dataset.caseIndex, 10 ) === index ) {
                    button.classList.add( 'border-[#FF4E9C]', 'bg-[#18102B]', 'shadow-[0_0_20px_rgba(255,78,156,0.25)]' );
                } else {
                    button.classList.remove( 'border-[#FF4E9C]', 'bg-[#18102B]', 'shadow-[0_0_20px_rgba(255,78,156,0.25)]' );
                    button.classList.add( 'border-[#2A233A]', 'bg-[#100C1B]' );
                }
            } );
        };

        var prevButton = document.getElementById( 'btn-prev-case' );
        var nextButton = document.getElementById( 'btn-next-case' );
        var selectorButtons = document.querySelectorAll( '.btn-select-case' );
        var counterDisplay = document.getElementById( 'case-counter-display' );

        var updateSlider = function ( index ) {
            currentIndex = index;
            updateCaseContent( cases[ currentIndex ] );
            updateButtons( currentIndex );
            if ( counterDisplay ) {
                counterDisplay.textContent = ( currentIndex + 1 ).toString().padStart( 2, '0' ) + ' / ' + cases.length.toString().padStart( 2, '0' );
            }
        };

        if ( prevButton ) {
            prevButton.addEventListener( 'click', function () {
                var nextIndex = currentIndex <= 0 ? cases.length - 1 : currentIndex - 1;
                updateSlider( nextIndex );
            } );
        }

        if ( nextButton ) {
            nextButton.addEventListener( 'click', function () {
                var nextIndex = currentIndex >= cases.length - 1 ? 0 : currentIndex + 1;
                updateSlider( nextIndex );
            } );
        }

        selectorButtons.forEach( function ( button ) {
            button.addEventListener( 'click', function () {
                var index = parseInt( button.dataset.caseIndex, 10 );
                if ( ! Number.isNaN( index ) ) {
                    updateSlider( index );
                }
            } );
        } );

        updateSlider( currentIndex );
    };

    var initContactForm = function () {
        var form = document.getElementById( 'digitalpro-contact-form' );
        var successWrapper = document.getElementById( 'contact-success-wrapper' );
        var formWrapper = document.getElementById( 'contact-form-wrapper' );

        if ( ! form ) {
            return;
        }

        form.addEventListener( 'submit', function ( event ) {
            event.preventDefault();

            var formData = new FormData( form );
            formData.append( 'action', 'digitalpro_contact_form' );
            formData.append( 'nonce', window.digitalproData ? window.digitalproData.ajaxNonce : '' );

            var submitButton = document.getElementById( 'btn-submit-inquiry' );
            if ( submitButton ) {
                submitButton.disabled = true;
            }

            fetch( window.digitalproData ? window.digitalproData.ajaxUrl : '/wp-admin/admin-ajax.php', {
                method: 'POST',
                credentials: 'same-origin',
                body: formData,
            } )
                .then( function ( response ) {
                    return response.json();
                } )
                .then( function ( data ) {
                    if ( data.success ) {
                        if ( formWrapper && successWrapper ) {
                            formWrapper.classList.add( 'hidden' );
                            successWrapper.classList.remove( 'hidden' );
                        }
                        form.reset();
                    } else {
                        window.alert( data.data.message || 'Submission failed. Please try again.' );
                    }
                } )
                .catch( function () {
                    window.alert( 'Submission failed. Please try again.' );
                } )
                .finally( function () {
                    if ( submitButton ) {
                        submitButton.disabled = false;
                    }
                } );
        } );
    };

    domReady( function () {
        if ( window.lucide && 'createIcons' in window.lucide ) {
            window.lucide.createIcons();
        }

        var mobileToggle = document.getElementById( 'btn-mobile-toggle' );
        var mobileDrawer = document.getElementById( 'mobile-drawer' );
        var openContactButtons = document.querySelectorAll( '.btn-trigger-contact' );
        var openCalculatorButtons = document.querySelectorAll( '#btn-open-calculator-hero, #btn-open-calculator-nav, #btn-open-calculator-mobile' );
        var contactModal = document.getElementById( 'contact-modal' );
        var calculatorModal = document.getElementById( 'calculator-modal' );
        var closeContactModal = document.getElementById( 'btn-close-contact-modal' );
        var closeCalculatorModal = document.getElementById( 'btn-close-calculator-modal' );
        var closeSuccess = document.getElementById( 'btn-close-success' );
        var budgetButtons = document.querySelectorAll( '.btn-budget-option' );
        var serviceContactButtons = document.querySelectorAll( '.btn-trigger-service-contact' );
        var serviceSelect = document.getElementById( 'modal-service-select' );
        var soundToggle = document.getElementById( 'btn-sound-toggle' );
        var soundIconOn = document.getElementById( 'sound-icon-on' );
        var soundIconOff = document.getElementById( 'sound-icon-off' );

        if ( mobileToggle && mobileDrawer ) {
            mobileToggle.addEventListener( 'click', function () {
                toggleClass( mobileDrawer, 'hidden' );
                toggleClass( document.getElementById( 'mobile-menu-icon' ), 'hidden' );
                toggleClass( document.getElementById( 'mobile-close-icon' ), 'hidden' );
            } );
        }

        openContactButtons.forEach( function ( button ) {
            button.addEventListener( 'click', function () {
                openModal( contactModal );
            } );
        } );

        openCalculatorButtons.forEach( function ( button ) {
            button.addEventListener( 'click', function () {
                openModal( calculatorModal );
            } );
        } );

        if ( closeContactModal ) {
            closeContactModal.addEventListener( 'click', function () {
                closeModal( contactModal );
            } );
        }

        if ( closeCalculatorModal ) {
            closeCalculatorModal.addEventListener( 'click', function () {
                closeModal( calculatorModal );
            } );
        }

        if ( closeSuccess ) {
            closeSuccess.addEventListener( 'click', function () {
                if ( contactModal ) {
                    closeModal( contactModal );
                }
            } );
        }

        budgetButtons.forEach( function ( button ) {
            button.addEventListener( 'click', function () {
                selectBudgetOption( button );
            } );
        } );

        serviceContactButtons.forEach( function ( button ) {
            button.addEventListener( 'click', function () {
                var serviceValue = button.dataset.service || '';
                if ( serviceSelect && serviceValue ) {
                    serviceSelect.value = serviceValue;
                }
                openModal( contactModal );
            } );
        } );

        if ( soundToggle && soundIconOn && soundIconOff ) {
            soundToggle.addEventListener( 'click', function () {
                toggleClass( soundIconOn, 'hidden' );
                toggleClass( soundIconOff, 'hidden' );
            } );
        }

        initCaseSlider();
        initContactForm();
    } );
} )();
