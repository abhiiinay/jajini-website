    <?php
    /**
     * Template Name: Condition
     */

    global $post;

    // Determine slug and label dynamically from the current page
    $slug  = '';
    $label = '';

    if ( is_a( $post, 'WP_Post' ) ) {
        $slug  = $post->post_name;
        $label = get_the_title( $post->ID );
    }

    if ( empty( $slug ) ) {
        $slug = get_query_var( 'condition' );
    }

    if ( empty( $slug ) ) {
        $slug = get_query_var( 'name' );
    }

    if ( empty( $label ) ) {
        $label = single_post_title( '', false );
    }

    // Fallbacks if not set
    if ( empty( $slug ) ) {
        $slug = 'breast-cancer';
    }
    if ( empty( $label ) ) {
        $label = 'Condition';
    }

    include get_template_directory() . '/header.php';
    ?>

    <style>
    /* Exact Live Server Hero Banner & Breadcrumb Position Matching */
    .pageTitle {
        margin-top: 0 !important;
        padding-top: 62px !important;
        padding-bottom: 15px !important;
        background-color: #ffffff !important;
    }

    @media (max-width: 991.98px) {
        .pageTitle {
            padding-top: 55px !important;
            padding-bottom: 15px !important;
        }
    }

    .pageTitle .breadcrumb {
        padding: 0 !important;
        margin: 0 !important;
        background: transparent !important;
        display: flex !important;
        align-items: center !important;
    }

    .pageTitle .breadcrumb-item {
        font-family: 'Manrope', sans-serif !important;
        font-size: 14px !important;
        color: #444444 !important;
    }

    .pageTitle .breadcrumb-item a {
        color: #444444 !important;
        text-decoration: none !important;
    }

    .pageTitle .breadcrumb-item.active {
        color: rgb(176, 96, 128) !important;
        font-weight: 500 !important;
    }

    /* EXQUISITE CONDITION HERO SECTION (MATCHING SINGLE-PROCEDURE.PHP) */
    @keyframes conditionHeroFadeUp {
        0% {
            opacity: 0;
            transform: translateY(28px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .condition-hero-section {
        background-color: #fbf8f5 !important;
        padding: 70px 0 65px 0 !important;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid #f0ebe4;
        animation: conditionHeroFadeUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) both;
    }

    .condition-hero-section .custom-container {
        max-width: 1700px !important;
        width: 100% !important;
        margin-left: auto !important;
        margin-right: auto !important;
        padding-left: 24px !important;
        padding-right: 24px !important;
        box-sizing: border-box !important;
    }

    @media (min-width: 1400px) {
        .condition-hero-section .custom-container {
            max-width: 1800px !important;
            padding-left: 30px !important;
            padding-right: 30px !important;
        }
    }

    @media (max-width: 1199.98px) {
        .condition-hero-section .custom-container {
            max-width: 100% !important;
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
    }

    .condition-hero-eyebrow {
        color: rgb(176, 96, 128);
        font-family: 'Manrope', sans-serif !important;
        font-size: 11.5px !important;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        margin-bottom: 16px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        animation: conditionHeroFadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) 0.1s both;
    }

    .condition-hero-eyebrow .bullet-dot {
        font-size: 18px;
        line-height: 1;
        color: rgb(176, 96, 128);
    }

    .condition-hero-title {
        font-family: 'Cormorant Garamond', serif !important;
        font-size: clamp(30px, 3.5vw, 44px) !important;
        font-weight: 600 !important;
        color: #1e1e1e !important;
        line-height: 1.18 !important;
        margin: 0 0 20px 0 !important;
        letter-spacing: -0.01em;
        text-transform: none !important;
        animation: conditionHeroFadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.18s both;
    }

    .condition-hero-desc,
    .condition-hero-desc p,
    .condition-hero-desc * {
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        line-height: 1.65 !important;
        color: #4b5563 !important;
        margin: 0 0 16px 0 !important;
        max-width: 520px;
        animation: conditionHeroFadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.26s both;
    }

    .btn-condition-hero-cta {
        background: rgb(176, 96, 128) !important;
        color: #ffffff !important;
        padding: 13px 28px !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.1em !important;
        border-radius: 3px !important;
        border: none !important;
        display: inline-block !important;
        text-decoration: none !important;
        margin-top: 8px !important;
        transition: all 0.3s ease !important;
        box-shadow: 0 4px 15px rgba(176, 96, 128, 0.25) !important;
        animation: conditionHeroFadeUp 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.34s both;
    }

    .btn-condition-hero-cta:hover {
        background: rgb(155, 75, 108) !important;
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(176, 96, 128, 0.35) !important;
    }

    .condition-hero-image-card {
        background: #b58d88;
        border-radius: 12px;
        overflow: hidden;
        width: 100%;
        aspect-ratio: 1 / 0.95;
        min-height: 320px;
        max-height: 460px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        animation: conditionHeroFadeUp 0.9s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
    }

    .condition-hero-image-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 12px;
        display: block;
    }

    .conditions-single-page-content {
        padding: 60px 0 80px !important;
    }

    .conditions-single-page-content .content-block h2,
    .conditions-single-page-content .extra-content-block h2 {
        font-family: 'Manrope', sans-serif !important;
        font-size: 34px !important;
        line-height: 1.3 !important;
        color: rgb(176, 96, 128) !important;
        font-weight: 700 !important;
        margin-top: 40px !important;
        margin-bottom: 24px !important;
    }

    .conditions-single-page-content .content-block > h2:first-child,
    .conditions-single-page-content .extra-content-block > h2:first-child {
        margin-top: 0 !important;
    }

    /* Strict Universal Body Typography Enforcement & Uniform Line Gap */
    .conditions-single-page-content,
    .conditions-single-page-content *,
    .treatment-page-content,
    .treatment-page-content * {
        font-family: 'Manrope', sans-serif !important;
    }

    .conditions-single-page-content *:not(h1):not(h2):not(h3):not(h4):not(h5):not(h6) {
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        line-height: 35px !important;
    }

    .conditions-single-page-content p,
    .conditions-single-page-content li,
    .conditions-single-page-content ul,
    .conditions-single-page-content ol,
    .conditions-single-page-content .content-block p,
    .conditions-single-page-content .extra-content-block p,
    .conditions-single-page-content .content-block li,
    .conditions-single-page-content .extra-content-block li,
    .conditions-single-page-content .content-block ul li p,
    .conditions-single-page-content .extra-content-block ul li p,
    .conditions-single-page-content .content-block ul li span,
    .conditions-single-page-content .extra-content-block ul li span {
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        line-height: 35px !important;
        color: #444444 !important;
        font-weight: 400 !important;
    }

    .conditions-single-page-content .content-block p,
    .conditions-single-page-content .extra-content-block p {
        margin-bottom: 24px !important;
    }

    .conditions-single-page-content .content-block ul,
    .conditions-single-page-content .extra-content-block ul {
        list-style: none !important;
        padding-left: 0 !important;
        margin-top: 20px !important;
        margin-bottom: 30px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 20px !important;
    }

    .conditions-single-page-content .content-block ul li,
    .conditions-single-page-content .extra-content-block ul li {
        position: relative !important;
        padding-left: 32px !important;
        margin-bottom: 0 !important;
        line-height: 35px !important;
    }

    .conditions-single-page-content .content-block ul li b,
    .conditions-single-page-content .extra-content-block ul li b,
    .conditions-single-page-content .content-block ul li strong,
    .conditions-single-page-content .extra-content-block ul li strong,
    .conditions-single-page-content b,
    .conditions-single-page-content strong {
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        line-height: 35px !important;
        font-weight: 700 !important;
        color: #111111 !important;
    }

    .conditions-single-page-content .content-block ul li::before,
    .conditions-single-page-content .extra-content-block ul li::before {
        content: "" !important;
        position: absolute !important;
        left: 0 !important;
        top: 8px !important;
        width: 18px !important;
        height: 18px !important;
        border-radius: 50% !important;
        background-color: #1E1E1E !important;
        background-image: url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTEyIiBoZWlnaHQ9IjUxMiIgdmlld0JveD0iMCAwIDUxMiA1MTIiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxwYXRoIGQ9Ik0xNTEuMTM1IDQwNC41NzVMMzAwLjUxNiAyNTUuMTk0TDE1Mi43OTQgMTA3LjQyNUMxNDEuNzAxIDk2LjMzMTggMTQxLjcwMSA3OC4zMTY5IDE1Mi43OTQgNjcuMTc2MkMxNjMuODg3IDU2LjA4MjkgMTgxLjgwMiA1Ni4wODI5IDE5My4wNDMgNjcuMTc2MkwzNjAuOTEzIDIzNS4wNDZDMzcyLjAwNiAyNDYuMTM5IDM3Mi4wMDYgMjY0LjE1NCAzNjAuOTEzIDI3NS4yOTVMMTkxLjMzNiA0NDQuODI0QzE4MC4yNDMgNDU1LjkxNyAxNjIuMjI4IDQ1NS45MTcgMTUxLjA4NyA0NDQuODI0QzE4MC4yNDMgNDMzLjY4MyAxNDAuMDQxIDQxNS42NjggMTUxLjEzNSA0MDQuNTc1WiIgZmlsbD0id2hpdGUiLz4KPC9zdmc+Cg==) !important;
        background-position: center center !important;
        background-repeat: no-repeat !important;
        background-size: 50% !important;
    }

    /* FAQ Accordion Section Styling with #F9FAFB Background Color (Matching single-procedure.php) */
    .conditions-single-page-content .faq-block {
        width: 100% !important;
        max-width: 1000px !important;
        margin-left: auto !important;
        margin-right: auto !important;
        margin-top: 50px !important;
        margin-bottom: 50px !important;
        text-align: center !important;
    }

    .conditions-single-page-content .faq-block .sub-title {
        text-align: center !important;
        display: block !important;
        margin-left: auto !important;
        margin-right: auto !important;
        margin-bottom: 4px !important;
    }

    .conditions-single-page-content .faq-block .title,
    .conditions-single-page-content .faq-block h3.title,
    .conditions-single-page-content .faq-block h3 {
        text-align: center !important;
        display: block !important;
        margin-left: auto !important;
        margin-right: auto !important;
        margin-top: 6px !important;
        margin-bottom: 30px !important;
    }

    .conditions-single-page-content .faq-block .accordion {
        border: none !important;
        background: transparent !important;
        text-align: left !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-header,
    .conditions-single-page-content .faq-block .accordion h2.accordion-header {
        margin: 0 !important;
        padding: 0 !important;
        line-height: 1 !important;
        font-size: inherit !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-item {
        border-radius: 6px !important;
        border: none !important;
        background-color: #F9FAFB !important;
        margin-bottom: 14px !important;
        overflow: hidden !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-button {
        background-color: #F9FAFB !important;
        font-family: 'Manrope', sans-serif !important;
        padding: 22px 60px 22px 28px !important;
        font-size: 18px !important;
        font-weight: 500 !important;
        color: #000000 !important;
        box-shadow: none !important;
        position: relative !important;
        border: none !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        width: 100% !important;
        text-align: left !important;
        cursor: pointer !important;
        margin: 0 !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-button:not(.collapsed) {
        color: #000000 !important;
        background-color: #F9FAFB !important;
        box-shadow: none !important;
    }

    /* Custom Circular +/- Icon on Right */
    .conditions-single-page-content .faq-block .accordion .accordion-button::after {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 30px !important;
        height: 30px !important;
        border: 1.5px solid rgb(176, 96, 128) !important;
        border-radius: 50% !important;
        background-image: none !important;
        content: "+" !important;
        font-size: 18px !important;
        font-weight: 500 !important;
        color: rgb(176, 96, 128) !important;
        line-height: 1 !important;
        position: absolute !important;
        right: 28px !important;
        top: 50% !important;
        transform: translateY(-50%) rotate(0deg) !important;
        transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease !important;
        pointer-events: none !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-button:hover::after {
        background-color: rgb(176, 96, 128) !important;
        color: #ffffff !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-button:not(.collapsed)::after,
    .conditions-single-page-content .faq-block .accordion .accordion-button[aria-expanded="true"]::after {
        content: "–" !important;
        border-color: rgb(176, 96, 128) !important;
        color: rgb(176, 96, 128) !important;
        transform: translateY(-50%) rotate(180deg) !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-button:not(.collapsed):hover::after,
    .conditions-single-page-content .faq-block .accordion .accordion-button[aria-expanded="true"]:hover::after {
        content: "–" !important;
        background-color: rgb(176, 96, 128) !important;
        border-color: rgb(176, 96, 128) !important;
        color: #ffffff !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-body {
        padding: 0 28px 28px 28px !important;
        background-color: #F9FAFB !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-body p {
        font-family: 'Manrope', sans-serif !important;
        font-size: 16px !important;
        line-height: 28px !important;
        color: #333333 !important;
        margin: 0 !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-body ul {
        list-style: none !important;
        padding-left: 0 !important;
        margin-top: 10px !important;
        margin-bottom: 10px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 8px !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-body ul li {
        position: relative !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 16px !important;
        line-height: 28px !important;
        color: #333333 !important;
        padding-left: 30px !important;
        margin-bottom: 0 !important;
    }

    .conditions-single-page-content .faq-block .accordion .accordion-body ul li::before {
        content: "" !important;
        position: absolute !important;
        left: 0 !important;
        top: 6px !important;
        width: 16px !important;
        height: 16px !important;
        border-radius: 50% !important;
        background-color: #1E1E1E !important;
        background-image: url(data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNTEyIiBoZWlnaHQ9IjUxMiIgdmlld0JveD0iMCAwIDUxMiA1MTIiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxwYXRoIGQ9Ik0xNTEuMTM1IDQwNC41NzVMMzAwLjUxNiAyNTUuMTk0TDE1Mi43OTQgMTA3LjQyNUMxNDEuNzAxIDk2LjMzMTggMTQxLjcwMSA3OC4zMTY5IDE1Mi43OTQgNjcuMTc2MkMxNjMuODg3IDU2LjA4MjkgMTgxLjgwMiA1Ni4wODI5IDE5My4wNDMgNjcuMTc2MkwzNjAuOTEzIDIzNS4wNDZDMzcyLjAwNiAyNDYuMTM5IDM3Mi4wMDYgMjY0LjE1NCAzNjAuOTEzIDI3NS4yOTVMMTkxLjMzNiA0NDQuODI0QzE4MC4yNDMgNDU1LjkxNyAxNjIuMjI4IDQ1NS45MTcgMTUxLjA4NyA0NDQuODI0QzE4MC4yNDMgNDMzLjY4MyAxNDAuMDQxIDQxNS42NjggMTUxLjEzNSA0MDQuNTc1WiIgZmlsbD0id2hpdGUiLz4KPC9zdmc+Cg==) !important;
        background-position: center center !important;
        background-repeat: no-repeat !important;
        background-size: 50% !important;
    }

    /* Bold Words Styling in Main Content & FAQ Accordion */
    .conditions-single-page-content b,
    .conditions-single-page-content strong,
    .faq-block b,
    .faq-block strong,
    .accordion-body b,
    .accordion-body strong {
        font-weight: 700 !important;
        color: #111111 !important;
    }

    @media (max-width: 1799px) {
        .page-title-section.conditions-single-page-title .title-block h1 {
            font-size: 42px !important;
        }
    }

    @media (max-width: 1199px) {
        .page-title-section.conditions-single-page-title {
            min-height: 400px !important;
            height: auto !important;
            padding: 60px 0 !important;
        }
        .page-title-section.conditions-single-page-title .title-block p {
            font-size: 15px !important;
            line-height: 30px !important;
        }
    }

    @media (max-width: 767px) {
        .page-title-section.conditions-single-page-title {
            min-height: 320px !important;
            padding: 40px 0 !important;
        }
        .page-title-section.conditions-single-page-title .title-block h1 {
            font-size: 30px !important;
            line-height: 45px !important;
        }
        .conditions-single-page-content .content-block h2,
        .conditions-single-page-content .extra-content-block h2 {
            font-size: 24px !important;
        }
        .conditions-single-page-content p,
        .conditions-single-page-content li,
        .conditions-single-page-content .content-block p,
        .conditions-single-page-content .extra-content-block p {
            font-size: 15px !important;
            line-height: 25px !important;
            text-align: left !important;
            word-spacing: normal !important;
            letter-spacing: normal !important;
            word-break: normal !important;
        }

        .conditions-single-page-content .faq-block {
            margin-top: 36px !important;
            margin-bottom: 36px !important;
        }

        .conditions-single-page-content .faq-block .sub-title {
            font-size: 13px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            color: #888888 !important;
            display: block !important;
            text-align: center !important;
            margin-bottom: 6px !important;
        }

        .conditions-single-page-content .faq-block > .title,
        .conditions-single-page-content .faq-block h3.title,
        .conditions-single-page-content .faq-block h3 {
            font-size: 22px !important;
            line-height: 1.3 !important;
            font-weight: 700 !important;
            color: #000000 !important;
            letter-spacing: normal !important;
            text-align: center !important;
            margin-top: 0 !important;
            margin-bottom: 24px !important;
            word-break: normal !important;
        }

        .conditions-single-page-content .faq-block .accordion .accordion-header,
        .conditions-single-page-content .faq-block .accordion h2.accordion-header {
            margin: 0 !important;
            padding: 0 !important;
        }

        .conditions-single-page-content .faq-block .accordion .accordion-item {
            margin-bottom: 16px !important;
            border-radius: 8px !important;
            background-color: #F9FAFB !important;
        }

        .conditions-single-page-content .faq-block .accordion .accordion-button {
            padding: 16px 52px 16px 18px !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            font-weight: 600 !important;
            color: #000000 !important;
            text-align: left !important;
        }

        .conditions-single-page-content .faq-block .accordion .accordion-button::after {
            right: 16px !important;
            width: 26px !important;
            height: 26px !important;
            font-size: 16px !important;
        }

        .conditions-single-page-content .faq-block .accordion .accordion-body {
            padding: 0 18px 20px 18px !important;
        }

        .conditions-single-page-content .faq-block .accordion .accordion-body p {
            font-size: 14px !important;
            line-height: 24px !important;
            text-align: left !important;
        }
    }
    /* Page CTA (same style as FAQ / Gallery) */
    .page-cta-wrap {
        padding: 40px 18px 60px;
        background: #ffffff;
    }
    .page-cta-card {
        position: relative;
        max-width: 1830px;
        margin: 0 auto;
        min-height: 580px;
        border-radius: 28px;
        overflow: hidden;
        background-size: cover;
        background-position: center right;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
    }
    .page-cta-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(26,26,26,0.80) 0%, rgba(26,26,26,0.55) 40%, rgba(26,26,26,0.10) 75%, rgba(26,26,26,0) 100%);
    }
    .page-cta-content {
        position: relative;
        z-index: 2;
        padding: 40px 80px;
        max-width: 760px;
        text-align: left;
    }
    .page-cta-content h2 {
        font-family: 'Manrope', sans-serif !important;
        color: #ffffff !important;
        font-size: 48px;
        font-weight: 600;
        line-height: 1.1;
        margin: 0 0 20px;
    }
    .page-cta-content p {
        font-family: 'Manrope', sans-serif !important;
        color: #ffffff !important;
        font-size: 17px;
        line-height: 1.6;
        margin: 0 0 28px;
    }
    .page-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 14px 28px;
        background: transparent;
        border: 1.5px solid #ffffff;
        color: #ffffff !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        text-decoration: none !important;
        transition: all 0.3s ease;
    }
    .page-cta-btn::after {
        content: "";
        border-left: 6px solid currentColor;
        border-top: 4px solid transparent;
        border-bottom: 4px solid transparent;
    }
    .page-cta-btn:hover {
        background: #ffffff;
        color: #b06080 !important;
    }
    .page-cta-content .page-cta-sub {
        margin: 70px 0 0;
        font-size: 16px;
        line-height: 1.5;
    }
    @media (max-width: 767px) {
        .page-cta-card { min-height: 480px; border-radius: 20px; }
        .page-cta-card::before {
            background: linear-gradient(180deg, rgba(26,26,26,0.75) 0%, rgba(26,26,26,0.55) 100%);
        }
        .page-cta-content { padding: 32px 24px; }
        .page-cta-content h2 { font-size: 34px; }
        .page-cta-content .page-cta-sub { margin-top: 40px; }
    }

    /* ─── E-E-A-T Medical Review Trust Bar / Banner Card ─── */
    .condition-hero-review-meta {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        gap: 16px !important;
        margin-top: 24px !important;
        margin-bottom: 0 !important;
        padding: 16px 20px !important;
        background: #ffffff !important;
        border: 1px solid rgba(176, 96, 128, 0.2) !important;
        border-radius: 8px !important;
        box-shadow: 0 4px 18px rgba(176, 96, 128, 0.06), 0 1px 3px rgba(0, 0, 0, 0.02) !important;
        max-width: 580px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    .condition-hero-review-meta-desktop {
        display: flex !important;
    }

    .condition-hero-review-meta-mobile {
        display: none !important;
    }

    .condition-hero-review-meta .review-icon-wrap {
        width: 46px !important;
        height: 46px !important;
        border-radius: 50% !important;
        background: rgba(176, 96, 128, 0.1) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
        color: rgb(176, 96, 128) !important;
        font-size: 21px !important;
    }

    .condition-hero-review-meta .review-icon-wrap i {
        color: rgb(176, 96, 128) !important;
        font-size: 21px !important;
        margin: 0 !important;
        line-height: 1 !important;
    }

    .condition-hero-review-meta .review-text-wrap {
        flex: 1 1 auto !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 13.5px !important;
        line-height: 1.55 !important;
        color: #4b5563 !important;
        min-width: 0 !important;
    }

    .condition-hero-review-meta .review-author-line {
        color: #2b2b2b !important;
        font-weight: 500 !important;
        margin-bottom: 4px !important;
        line-height: 1.5 !important;
        white-space: normal !important;
    }

    .condition-hero-review-meta .review-author-line a {
        color: rgb(176, 96, 128) !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        border-bottom: 1px solid rgba(176, 96, 128, 0.35) !important;
        transition: all 0.2s ease !important;
    }

    .condition-hero-review-meta .review-author-line a:hover {
        color: rgb(140, 60, 95) !important;
        border-bottom-color: rgb(140, 60, 95) !important;
    }

    .condition-hero-review-meta .author-title {
        display: block !important;
        color: #4b5563 !important;
        font-weight: 500 !important;
        font-size: 13px !important;
        line-height: 1.45 !important;
        margin-top: 0 !important;
        margin-bottom: 8px !important;
    }

    .condition-hero-review-meta .review-date-line {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        column-gap: 8px !important;
        row-gap: 6px !important;
        font-size: 12px !important;
        line-height: 1.5 !important;
        color: #6b7280 !important;
    }

    .condition-hero-review-meta .review-date-line .badge-verified {
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        color: #15803d !important;
        background: #f0fdf4 !important;
        border: 1px solid #bbf7d0 !important;
        border-radius: 10px !important;
        padding: 2px 8px !important;
        line-height: 1.4 !important;
    }

    .condition-hero-review-meta .review-date-line .badge-verified i {
        font-size: 10px !important;
        color: #16a34a !important;
        margin: 0 !important;
    }

    .condition-hero-review-meta .review-date-line .meta-sep {
        color: #cbd5e1 !important;
    }

    .condition-hero-review-meta .review-date-line time {
        color: #111827 !important;
        font-weight: 600 !important;
    }

    @media (max-width: 991.98px) {
        .condition-hero-review-meta-desktop {
            display: none !important;
        }
        .condition-hero-review-meta-mobile {
            display: flex !important;
            margin-top: 22px !important;
            max-width: 100% !important;
        }
        .condition-hero-review-meta {
            padding: 14px 16px !important;
            gap: 14px !important;
            max-width: 100% !important;
        }
        .condition-hero-review-meta .review-icon-wrap {
            width: 42px !important;
            height: 42px !important;
            font-size: 18px !important;
        }
        .condition-hero-review-meta .review-icon-wrap i {
            font-size: 18px !important;
        }
        .condition-hero-review-meta .review-author-line {
            margin-bottom: 5px !important;
            line-height: 1.45 !important;
        }
        .condition-hero-review-meta .author-title {
            margin-bottom: 7px !important;
            line-height: 1.4 !important;
        }
        .condition-hero-review-meta .review-date-line {
            column-gap: 6px !important;
            row-gap: 6px !important;
            font-size: 11.5px !important;
            line-height: 1.5 !important;
        }
    }
    </style>
    <main>
        <nav class="pageTitle" aria-label="breadcrumb">
            <div class="custom-container">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/conditions/' ) ); ?>">Conditions</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html( $label ); ?></li>
                </ol>
            </div>
        </nav>

        <?php
        $bg_img     = jajini_get_condition_field( $slug, 'hero', 'bg_image' );
        $main_img   = jajini_get_condition_field( $slug, 'main_image', '' );
        $hero_title = jajini_get_condition_field( $slug, 'hero', 'title', $label . ' in London' );
        
        // Paragraph 1: Subtitle or P1 fallback
        $hero_p1    = jajini_get_condition_field( $slug, 'hero', 'desc_p1', '' );
        if ( empty( $hero_p1 ) ) {
            $hero_p1 = jajini_get_condition_field( $slug, 'hero', 'subtitle', '' );
        }
        if ( empty( $hero_p1 ) ) {
            $hero_p1 = 'Understanding causes, symptoms, and treatment options for ' . strtolower( $label ) . '.';
        }

        // Paragraph 2: P2 fallback
        $hero_p2    = jajini_get_condition_field( $slug, 'hero', 'desc_p2', '' );
        if ( empty( $hero_p2 ) ) {
            $hero_p2 = 'Ms Jajini Varghese leads a multidisciplinary clinical team delivering rapid assessment, personalized surgical oncology, and comprehensive long-term recovery support.';
        }

        $cta_text   = jajini_get_condition_field( $slug, 'hero', 'cta_text', 'BOOK A CONSULTATION' );
        $cta_link   = jajini_get_condition_field( $slug, 'hero', 'cta_link', '/contact' );

        // Resolve the real CPT post for this condition to obtain the accurate modified date
        $real_cond_post = null;
        if ( is_a( $post, 'WP_Post' ) && $post->ID > 0 ) {
            $real_cond_post = $post;
        } else {
            $cpt_query = get_posts( [
                'post_type'   => 'condition',
                'name'        => $slug,
                'post_status' => 'any',
                'numberposts' => 1,
            ] );
            if ( ! empty( $cpt_query ) && $cpt_query[0]->ID > 0 ) {
                $real_cond_post = $cpt_query[0];
            } else {
                global $wpdb;
                $prefix_id = $wpdb->get_var( $wpdb->prepare(
                    "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'condition' AND (post_name = %s OR post_name LIKE %s) ORDER BY post_modified DESC LIMIT 1",
                    $slug,
                    $wpdb->esc_like( $slug ) . '%'
                ) );
                if ( $prefix_id ) {
                    $real_cond_post = get_post( $prefix_id );
                }
            }
        }

        // Medical Review & Updated Dates
        $last_updated_date = '';
        $last_updated_iso  = '';

        if ( $real_cond_post && ! empty( $real_cond_post->post_modified ) && '0000-00-00 00:00:00' !== $real_cond_post->post_modified ) {
            $last_updated_date = get_the_modified_date( 'j F Y', $real_cond_post->ID );
            $last_updated_iso  = get_post_modified_time( 'c', false, $real_cond_post->ID );
        }

        // Allow condition-level custom date override if explicitly entered
        $custom_updated = jajini_get_condition_field( $slug, 'last_updated', '' );
        if ( ! empty( $custom_updated ) ) {
            $last_updated_date = $custom_updated;
            $parsed_time       = strtotime( $custom_updated );
            if ( $parsed_time ) {
                $last_updated_iso = date( 'c', $parsed_time );
            }
        }

        // Dynamic fallback if no modified date is found
        if ( empty( $last_updated_date ) ) {
            $last_updated_date = current_time( 'j F Y' );
        }
        if ( empty( $last_updated_iso ) ) {
            $parsed_time      = strtotime( $last_updated_date );
            $last_updated_iso = $parsed_time ? date( 'c', $parsed_time ) : current_time( 'c' );
        }

        $cond_full = jajini_get_condition_by_slug( $slug );

        // If main_img is empty, fallback to bg_img or default
        if ( empty( $main_img ) ) {
            $main_img = ! empty( $bg_img ) ? $bg_img : get_template_directory_uri() . '/images/about-page-inner-02.jpg';
        }
        ?>

        <section class="container-fluid condition-hero-section" data-aos="fade-up">
            <div class="container custom-container">
                <div class="row">
                    <div class="col-12 col-lg-11 col-xl-10 mx-auto">
                        <div class="row align-items-center g-4 g-lg-5">
                            <!-- Left Column -->
                            <div class="col-12 col-lg-6" data-aos="fade-up" data-aos-duration="850">
                                <div class="condition-hero-eyebrow">
                                    <span class="bullet-dot">•</span> CONDITIONS & SPECIALTIES
                                </div>

                                <h1 class="condition-hero-title">
                                    <?php echo esc_html( $hero_title ); ?>
                                </h1>

                                <div class="condition-hero-desc">
                                    <p><?php echo esc_html( $hero_p1 ); ?></p>
                                    <p><?php echo esc_html( $hero_p2 ); ?></p>
                                </div>

                                <a href="<?php echo esc_url( $cta_link ); ?>" target="_blank" rel="noopener noreferrer" class="btn-condition-hero-cta">
                                    <?php echo esc_html( $cta_text ); ?>
                                </a>

                                <!-- Desktop Medical Review Card (Visible on lg+ screens) -->
                                <div class="condition-hero-review-meta condition-hero-review-meta-desktop">
                                    <div class="review-icon-wrap">
                                        <i class="fas fa-user-md" aria-hidden="true"></i>
                                    </div>
                                    <div class="review-text-wrap">
                                        <div class="review-author-line">
                                            Reviewed by <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Ms Jajini Varghese</a>
                                        </div>
                                        <div class="author-title">
                                            Consultant Oncoplastic Breast Surgeon
                                        </div>
                                        <div class="review-date-line">
                                            <span class="badge-verified"><i class="fas fa-check-circle" aria-hidden="true"></i> Medically Reviewed</span>
                                            <span class="meta-sep">•</span>
                                            <span>Last updated: <time datetime="<?php echo esc_attr( $last_updated_iso ); ?>"><?php echo esc_html( $last_updated_date ); ?></time></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Condition Featured Image Card -->
                            <div class="col-12 col-lg-6" data-aos="fade-up" data-aos-duration="950" data-aos-delay="150">
                                <div class="condition-hero-image-card">
                                    <?php if ( ! empty( $main_img ) ) : ?>
                                        <img src="<?php echo esc_url( $main_img ); ?>" alt="<?php echo esc_attr( $label . ' - Ms Jajini Varghese London' ); ?>">
                                    <?php else : ?>
                                        <span class="placeholder-label">Lead clinical photo</span>
                                    <?php endif; ?>
                                </div>

                                <!-- Mobile Medical Review Card (Visible on screens < 992px, placed AFTER hero image) -->
                                <div class="condition-hero-review-meta condition-hero-review-meta-mobile">
                                    <div class="review-icon-wrap">
                                        <i class="fas fa-user-md" aria-hidden="true"></i>
                                    </div>
                                    <div class="review-text-wrap">
                                        <div class="review-author-line">
                                            Reviewed by <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Ms Jajini Varghese</a>
                                        </div>
                                        <div class="author-title">
                                            Consultant Oncoplastic Breast Surgeon
                                        </div>
                                        <div class="review-date-line">
                                            <span class="badge-verified"><i class="fas fa-check-circle" aria-hidden="true"></i> Medically Reviewed</span>
                                            <span class="meta-sep">•</span>
                                            <span>Last updated: <time datetime="<?php echo esc_attr( $last_updated_iso ); ?>"><?php echo esc_html( $last_updated_date ); ?></time></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="container-fluid mainContent conditions-single-page-content treatment-page-content">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="content-block">
                            <h2><?php echo esc_html( jajini_get_condition_field( $slug, 'content', 'heading', $label ) ); ?></h2>
                            <?php
                            $body = jajini_get_condition_field( $slug, 'content', 'body' );
                            echo wpautop( $body );

                            // Render Additional Content Blocks
                            $extra_blocks = isset( $cond_full['extra_content'] ) && is_array( $cond_full['extra_content'] ) ? $cond_full['extra_content'] : [];
                            if ( ! empty( $extra_blocks ) ) {
                                foreach ( $extra_blocks as $ext ) {
                                    $e_head = isset( $ext['heading'] ) ? $ext['heading'] : '';
                                    $e_body = isset( $ext['body'] ) ? $ext['body'] : '';
                                    if ( ! empty( $e_head ) || ! empty( $e_body ) ) {
                                        echo '<div class="extra-content-block">';
                                        if ( ! empty( $e_head ) ) {
                                            echo '<h2>' . esc_html( $e_head ) . '</h2>';
                                        }
                                        echo wpautop( $e_body );
                                        echo '</div>';
                                    }
                                }
                            }
                            ?>

                        </div>
                    </div>

                    <?php
                    $faq_items = jajini_get_condition_faq_items( $slug );
                    if ( ! empty( $faq_items ) ) :
                    ?>
                    <div class="col-12 d-flex flex-column align-items-center">
                        <div class="faq-block" data-aos="fade-up">
                            <span class="sub-title"><?php echo esc_html( jajini_get_condition_field( $slug, 'faq', 'subtitle' ) ); ?></span>
                            <h2 class="title"><?php echo esc_html( jajini_get_condition_field( $slug, 'faq', 'title' ) ); ?></h2>
                            <div class="accordion" id="faqAccordion">
                                <?php foreach ( $faq_items as $index => $item ) : ?>
                                    <div class="accordion-item">
                                        <h3 class="accordion-header">
                                            <button class="accordion-button <?php echo $index === 0 ? '' : 'collapsed'; ?>" type="button" data-bs-target="#faq-Q<?php echo ( $index + 1 ); ?>" aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-controls="faq-Q<?php echo ( $index + 1 ); ?>">
                                                <?php echo esc_html( stripslashes( $item['question'] ?? '' ) ); ?>
                                            </button>
                                        </h3>
                                        <div id="faq-Q<?php echo ( $index + 1 ); ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>">
                                            <div class="accordion-body">
                                                <?php
                                                $ans      = isset( $item['answer'] ) ? stripslashes( $item['answer'] ) : '';
                                                $ans_html = wpautop( $ans );
                                                $ans_html = preg_replace( '/^(<p>\s*(&nbsp;)?\s*<\/p>\s*)+/i', '', $ans_html );
                                                echo $ans_html;
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </section>

        <!-- CTA SECTION -->
        <section class="page-cta-wrap" data-aos="fade-up">
            <div class="page-cta-card" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/cta-background.jpg' ); ?>');">
                <div class="page-cta-content">
                    <h2>Concerned about a<br>breast symptom?</h2>
                    <p>Book a consultation with Ms Varghese for prompt,<br>expert assessment and clear answers.</p>
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="page-cta-btn">Book a Consultation</a>
                    <p class="page-cta-sub">Send us a message or give us a call.<br>We're here to help.</p>
                </div>
            </div>
        </section>

        <!-- Medical WebPage Schema for Search Engines (E-E-A-T) -->
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "MedicalWebPage",
            "name": <?php echo json_encode( $label ); ?>,
            "headline": <?php echo json_encode( $hero_title ); ?>,
            "url": <?php echo json_encode( get_permalink() ); ?>,
            "description": <?php echo json_encode( wp_strip_all_tags( $hero_p1 ) ); ?>,
            "inLanguage": "en-GB",
            "about": {
                "@type": "MedicalCondition",
                "name": <?php echo json_encode( $label ); ?>
            },
            "author": {
                "@type": "Person",
                "name": "Ms Jajini Varghese",
                "jobTitle": "Consultant Oncoplastic Breast Surgeon",
                "url": <?php echo json_encode( home_url( '/about/' ) ); ?>
            },
            "reviewedBy": {
                "@type": "Person",
                "name": "Ms Jajini Varghese",
                "jobTitle": "Consultant Oncoplastic Breast Surgeon",
                "url": <?php echo json_encode( home_url( '/about/' ) ); ?>
            },
            "dateModified": <?php echo json_encode( $last_updated_iso ); ?>,
            "lastReviewed": <?php echo json_encode( $last_updated_iso ); ?>
        }
        </script>
    </main>

    <?php include get_template_directory() . '/footer.php'; ?>
