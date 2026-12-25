<?php
/**
 * Template Name: About
 */
get_header(); ?>

<style>
    /* Body text font family */
    body,
    p,
    li,
    .about-page-content-section p,
    .about-page-content-section-two p,
    .about-page-research-section p,
    .ab-pg-dt p {
        font-family: 'Manrope', sans-serif !important;
    }

    .about-hero-section .overlay-container .meta {
        gap: 4px !important;
    }
    .about-hero-section .overlay-container h2,
    .about-hero-section .meta h2,
    .about-hero-section .inner-container .overlay-container h2 {
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        line-height: 1.5 !important;
        margin-bottom: 3px !important;
        font-weight: 400 !important;
    }
    .about-hero-section .overlay-container h3,
    .about-hero-section .meta h3,
    .about-hero-section .inner-container .overlay-container h3 {
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        line-height: 1.5 !important;
        margin-bottom: 3px !important;
        font-weight: 400 !important;
    }
    .about-hero-section .overlay-container p,
    .about-hero-section .meta p {
        font-family: 'Manrope', sans-serif !important;
        font-size: 18px !important;
        line-height: 1.5 !important;
        margin-bottom: 0 !important;
    }
    .about-page-content-section .section-title h2,
    .about-page-content-section h2 {
        font-family: 'Inter', sans-serif !important;
        font-size: 35px !important;
    }
    .about-page-content-section-two .section-title-block .title,
    .about-page-content-section-two .ab-pg-dt .section-title-block .title,
    .about-page-content-section-two h2 {
        font-family: 'Manrope', sans-serif !important;
        font-size: 20px !important;
        font-weight: 600 !important;
    }

    /* Gap between Hero Section and Section Below */
    .about-page-content-section-two {
        margin-top: 100px !important;
    }
    
    /* Right Alignment for About Page Hero Image */
    .about-hero-section .inner-container img {
        object-position: right center !important;
    }

    /* Align "Research and Teaching" title with the left column text below */
    .about-page-research-section .research-content .title,
    .about-page-research-section h2.title,
    .about-page-research-section h2 {
        text-align: left !important;
        padding-left: 60px !important;
        margin-bottom: 40px !important;
    }

    @media (min-width: 1800px) {
        .about-page-research-section .research-content .title,
        .about-page-research-section h2.title,
        .about-page-research-section h2 {
            padding-left: 120px !important;
        }
    }

    @media (max-width: 991px) {
        .about-page-research-section .research-content .title,
        .about-page-research-section h2.title,
        .about-page-research-section h2 {
            padding-left: 0 !important;
        }
    }

    /* Gap after Research Paragraph content and image/section below */
    .about-page-research-section .research-content .content-block .text p:not(:last-child) {
        margin-bottom: 24px !important;
    }

    /* Research Section & Publication Logos Spacing - Equal Gap Above & Below Logos */
    .about-page-research-section {
        padding-bottom: 0px !important;
    }

    .about-page-research-section .rc-dt-block {
        margin-top: 65px !important;
        margin-bottom: 90px !important;
    }

    /* Research Publication Logos - Reduced container width & centered with equal 90px bottom gap */
    .about-page-research-section .research-logos-container,
    .page-template-about .about-page-research-section .research-logos-container {
        max-width: 1200px !important;
        width: 100% !important;
        margin-left: auto !important;
        margin-right: auto !important;
        padding-left: 15px !important;
        padding-right: 15px !important;
        margin-top: 0px !important;
        margin-bottom: 90px !important;
    }

    .page-template-about .areas-of-sp-intrest,
    .areas-of-sp-intrest {
        padding-top: 0px !important;
    }

    @media (min-width: 1400px) {
        .about-page-research-section .research-logos-container,
        .page-template-about .about-page-research-section .research-logos-container {
            max-width: 1200px !important;
        }
    }

    @media (max-width: 1199px) and (min-width: 992px) {
        .about-page-research-section .research-logos-container,
        .page-template-about .about-page-research-section .research-logos-container {
            max-width: 960px !important;
        }
    }

    @media (max-width: 991px) and (min-width: 768px) {
        .about-page-research-section .research-logos-container,
        .page-template-about .about-page-research-section .research-logos-container {
            max-width: 720px !important;
        }
    }

    @media (max-width: 991px) {
        .about-page-research-section .rc-dt-block {
            margin-top: 50px !important;
            margin-bottom: 60px !important;
        }
        .about-page-research-section .research-logos-container,
        .page-template-about .about-page-research-section .research-logos-container {
            margin-bottom: 60px !important;
        }
    }

    /* Research Publication Logos - Exact replica of Front Page Research & Publications section */
    .about-page-research-section .research-platform-card {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: #ffffff !important;
        border: 1px solid rgba(0, 0, 0, 0.07) !important;
        border-radius: 16px !important;
        padding: 12px !important;
        height: 145px !important;
        overflow: hidden !important;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.01) !important;
        text-decoration: none !important;
    }

    .about-page-research-section .research-platform-card:hover {
        transform: translateY(-6px) !important;
        border-color: #b06080 !important;
        box-shadow: 0 15px 35px rgba(176, 96, 128, 0.1) !important;
    }

    .about-page-research-section .research-platform-card .logo-wrapper {
        width: 100% !important;
        height: 100% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .about-page-research-section .research-platform-card .research-logo {
        width: 100% !important;
        height: 90px !important;
        max-width: 90% !important;
        object-fit: contain !important;
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }

    .about-page-research-section .research-logo[src*="Pubmed" i] {
        transform: scale(1.6) !important;
    }

    .about-page-research-section .research-logo[src*="Google-Scholar" i] {
        transform: scale(1.3) !important;
    }

    .about-page-research-section .research-logo[src*="ORCHID" i] {
        transform: scale(2.25) !important;
    }

    .about-page-research-section .research-logo[src*="ResearchGate" i] {
        transform: scale(1.95) !important;
    }

    .about-page-research-section .research-platform-card:hover .research-logo[src*="Pubmed" i] {
        transform: scale(1.72) !important;
    }

    .about-page-research-section .research-platform-card:hover .research-logo[src*="Google-Scholar" i] {
        transform: scale(1.4) !important;
    }

    .about-page-research-section .research-platform-card:hover .research-logo[src*="ORCHID" i] {
        transform: scale(2.4) !important;
    }

    .about-page-research-section .research-platform-card:hover .research-logo[src*="ResearchGate" i] {
        transform: scale(2.1) !important;
    }

    @media (max-width: 767px) {
        .about-page-research-section .research-content .title,
        .about-page-research-section h2.title {
            margin-bottom: 16px !important;
        }
        .about-page-research-section .rc-dt-block {
            margin-top: 16px !important;
            margin-bottom: 35px !important;
        }
    }

    @media (min-width: 768px) and (max-width: 1199px) {
        .about-page-content-section-two .ab-pg-dt img {
            height: 480px !important;
            max-height: 500px !important;
            object-fit: cover !important;
            object-position: center top !important;
        }
    }

    @media (max-width: 767px) {
        .about-page-content-section-two .ab-pg-dt img {
            width: 100% !important;
            height: auto !important;
            max-height: none !important;
            object-fit: contain !important;
            object-position: center !important;
            display: block !important;
            margin: 0 auto !important;
        }
    }

    @media (max-width: 1199px) {
        .about-page-content-section-two {
            margin-top: 40px !important;
        }
        .about-hero-section .inner-container {
            position: relative !important;
        }
        .about-hero-section .inner-container img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            object-position: 75% top !important;
        }
        .about-hero-section .inner-container::before {
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.88) 100%) !important;
            z-index: 2 !important;
        }
        .about-hero-section .inner-container .overlay-container {
            padding: 30px 20px 90px 20px !important;
            justify-content: flex-end !important;
            align-items: center !important;
            text-align: center !important;
            z-index: 3 !important;
        }
        .about-hero-section .inner-container .overlay-container .meta {
            align-items: center !important;
            text-align: center !important;
            gap: 6px !important;
            width: 100% !important;
            margin-bottom: 30px !important;
            transform: translateY(-25px) !important;
        }
        .about-hero-section .inner-container .overlay-container h1 {
            font-family: 'Inter', sans-serif !important;
            font-size: 26px !important;
            line-height: 1.25 !important;
            margin-bottom: 4px !important;
            font-weight: 700 !important;
        }
        .about-hero-section .inner-container .overlay-container h2 {
            font-family: 'Manrope', sans-serif !important;
            font-size: 18px !important;
            line-height: 1.5 !important;
            color: #ffffff !important;
            font-weight: 400 !important;
            margin-bottom: 3px !important;
        }
        .about-hero-section .inner-container .overlay-container h3 {
            font-family: 'Manrope', sans-serif !important;
            font-size: 18px !important;
            line-height: 1.5 !important;
            font-weight: 400 !important;
            opacity: 0.9 !important;
            margin-bottom: 3px !important;
        }
        .about-hero-section .inner-container .overlay-container p {
            font-size: 18px !important;
            line-height: 1.5 !important;
            opacity: 0.85 !important;
            margin-bottom: 0 !important;
        }
    }

    @media (max-width: 767px) {
        .about-hero-section .inner-container .overlay-container {
            padding: 20px 16px 110px 16px !important;
        }
        .about-hero-section .inner-container .overlay-container .meta {
            margin-bottom: 45px !important;
            transform: translateY(-40px) !important;
        }
    }

    /* Areas of Special Interest Button Styling */
    .areas-of-sp-intrest .content-block .button-box {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        margin-top: 36px !important;
    }

    .areas-of-sp-intrest .content-block .button-box .link,
    .areas-of-sp-intrest .content-block .button-box .btn-condition-link {
        color: #ffffff !important;
        background-color: transparent !important;
        background: transparent !important;
        border: 1.5px solid #ffffff !important;
        border-radius: 0px !important;
        font-family: 'Manrope', sans-serif !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        min-height: 48px !important;
        padding: 12px 28px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        letter-spacing: 2px !important;
        text-transform: uppercase !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 10px !important;
        box-shadow: none !important;
        transition: all 0.3s ease !important;
    }

    .areas-of-sp-intrest .content-block .button-box .link span,
    .areas-of-sp-intrest .content-block .button-box .btn-condition-link span {
        color: #ffffff !important;
        font-family: 'Manrope', sans-serif !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        letter-spacing: 2px !important;
        text-transform: uppercase !important;
        transition: color 0.3s ease !important;
    }

    .areas-of-sp-intrest .content-block .button-box .link .btn-arrow,
    .areas-of-sp-intrest .content-block .button-box .btn-condition-link .btn-arrow {
        color: #ffffff !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
        font-size: 14px !important;
        transition: transform 0.3s ease, color 0.3s ease !important;
    }

    .areas-of-sp-intrest .content-block .button-box .link .btn-arrow svg,
    .areas-of-sp-intrest .content-block .button-box .btn-condition-link .btn-arrow svg,
    .areas-of-sp-intrest .content-block .button-box .link .btn-arrow i,
    .areas-of-sp-intrest .content-block .button-box .btn-condition-link .btn-arrow i {
        fill: currentColor !important;
        color: inherit !important;
        transition: fill 0.3s ease, color 0.3s ease !important;
    }

    .areas-of-sp-intrest .content-block .button-box .link:hover,
    .areas-of-sp-intrest .content-block .button-box .btn-condition-link:hover {
        background-color: #ffffff !important;
        background: #ffffff !important;
        border-color: #ffffff !important;
        color: #b06080 !important;
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.25) !important;
    }

    .areas-of-sp-intrest .content-block .button-box .link:hover span,
    .areas-of-sp-intrest .content-block .button-box .btn-condition-link:hover span,
    .areas-of-sp-intrest .content-block .button-box .link:hover .btn-arrow,
    .areas-of-sp-intrest .content-block .button-box .btn-condition-link:hover .btn-arrow {
        color: #b06080 !important;
    }

    .areas-of-sp-intrest .content-block .button-box .link:hover .btn-arrow,
    .areas-of-sp-intrest .content-block .button-box .btn-condition-link:hover .btn-arrow {
        transform: translateX(4px) !important;
    }

    /* ── Philosophy of Care: Specialist Procedures Bullet Points (Mobile & Tablet) ── */
    .about-page-philosophy-section .philosophy-of-care-content ul,
    html body .about-page-philosophy-section .philosophy-of-care-content ul {
        display: flex !important;
        flex-direction: column !important;
        gap: 12px !important;
        border: none !important;
        padding: 0 !important;
        margin: 0 0 30px 0 !important;
        text-align: left !important;
        list-style: none !important;
    }

    .about-page-philosophy-section .philosophy-of-care-content ul li,
    html body .about-page-philosophy-section .philosophy-of-care-content ul li {
        position: relative !important;
        font-size: 17px !important;
        line-height: 1.6 !important;
        color: #000000 !important;
        padding-left: 30px !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        border: none !important;
        border-bottom: none !important;
        text-align: left !important;
        text-align-last: left !important;
        display: block !important;
    }

    .about-page-philosophy-section .philosophy-of-care-content ul li a,
    html body .about-page-philosophy-section .philosophy-of-care-content ul li a {
        color: inherit !important;
        text-decoration: none !important;
        transition: color 0.25s ease, padding-left 0.25s ease !important;
        display: inline-block !important;
    }

    .about-page-philosophy-section .philosophy-of-care-content ul li a:hover,
    html body .about-page-philosophy-section .philosophy-of-care-content ul li a:hover {
        color: #b06080 !important;
        text-decoration: none !important;
    }

    .about-page-philosophy-section .philosophy-of-care-content ul li::before,
    html body .about-page-philosophy-section .philosophy-of-care-content ul li::before {
        content: "" !important;
        position: absolute !important;
        left: 0 !important;
        top: 6px !important;
        width: 18px !important;
        height: 18px !important;
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="%23000000" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg>') !important;
        background-repeat: no-repeat !important;
        background-position: center !important;
        background-size: contain !important;
        background-color: transparent !important;
        border-radius: 50% !important;
        display: inline-block !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    @media (max-width: 1199px) {
        .about-page-philosophy-section .philosophy-of-care-content ul,
        html body .about-page-philosophy-section .philosophy-of-care-content ul {
            border: none !important;
            text-align: left !important;
            gap: 12px !important;
            margin: 15px 0 25px 0 !important;
            padding: 0 !important;
        }

        .about-page-philosophy-section .philosophy-of-care-content ul li,
        html body .about-page-philosophy-section .philosophy-of-care-content ul li {
            border: none !important;
            border-bottom: none !important;
            padding: 0 0 0 30px !important;
            font-size: 15px !important;
            line-height: 1.6 !important;
            text-align: left !important;
            text-align-last: left !important;
        }

        .about-page-philosophy-section .philosophy-of-care-content ul li::before,
        html body .about-page-philosophy-section .philosophy-of-care-content ul li::before {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
            left: 0 !important;
            top: 4px !important;
        }
    }

    /* ── Surgical Education Lead Positions: Match Bullet Icon (Desktop & Mobile) ── */
    .about-page-research-section .rc-dt-block .dt-content ul,
    html body .about-page-research-section .rc-dt-block .dt-content ul {
        display: flex !important;
        flex-direction: column !important;
        gap: 12px !important;
        border: none !important;
        padding: 0 !important;
        margin: 20px 0 25px 0 !important;
        text-align: left !important;
        list-style: none !important;
    }

    .about-page-research-section .rc-dt-block .dt-content ul li,
    html body .about-page-research-section .rc-dt-block .dt-content ul li {
        position: relative !important;
        font-size: 17px !important;
        line-height: 1.6 !important;
        color: #000000 !important;
        padding-left: 30px !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        border: none !important;
        border-bottom: none !important;
        text-align: left !important;
        text-align-last: left !important;
        list-style: none !important;
        display: block !important;
    }

    .about-page-research-section .rc-dt-block .dt-content ul li::before,
    html body .about-page-research-section .rc-dt-block .dt-content ul li::before {
        content: "" !important;
        position: absolute !important;
        left: 0 !important;
        top: 6px !important;
        width: 18px !important;
        height: 18px !important;
        background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="%23000000" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/></svg>') !important;
        background-repeat: no-repeat !important;
        background-position: center !important;
        background-size: contain !important;
        background-color: transparent !important;
        border-radius: 50% !important;
        display: inline-block !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    @media (max-width: 1199px) {
        .about-page-research-section .rc-dt-block .dt-content ul,
        html body .about-page-research-section .rc-dt-block .dt-content ul {
            border: none !important;
            text-align: left !important;
            gap: 12px !important;
            margin: 15px 0 20px 0 !important;
            padding: 0 !important;
        }

        .about-page-research-section .rc-dt-block .dt-content ul li,
        html body .about-page-research-section .rc-dt-block .dt-content ul li {
            border: none !important;
            border-bottom: none !important;
            padding: 0 0 0 30px !important;
            font-size: 15px !important;
            line-height: 1.6 !important;
            text-align: left !important;
            text-align-last: left !important;
        }

        .about-page-research-section .rc-dt-block .dt-content ul li::before,
        html body .about-page-research-section .rc-dt-block .dt-content ul li::before {
            display: inline-block !important;
            visibility: visible !important;
            opacity: 1 !important;
            left: 0 !important;
            top: 4px !important;
        }
    }
        /* Page CTA (same style as FAQ / Gallery / Condition) */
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
        font-size: 48px !important;
        font-weight: 600 !important;
        line-height: 1.1 !important;
        margin: 0 0 20px !important;
    }
    .page-cta-content p {
        font-family: 'Manrope', sans-serif !important;
        color: #ffffff !important;
        font-size: 17px !important;
        line-height: 1.6 !important;
        margin: 0 0 28px !important;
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
        margin: 70px 0 0 !important;
        font-size: 16px !important;
        line-height: 1.5 !important;
    }
    @media (max-width: 1100px) {
        .page-cta-content h2 { font-size: 40px !important; }
        .page-cta-content { padding: 40px 40px; }
    }
    @media (max-width: 767px) {
        .page-cta-card { min-height: 480px; border-radius: 20px; }
        .page-cta-card::before {
            background: linear-gradient(180deg, rgba(26,26,26,0.75) 0%, rgba(26,26,26,0.55) 100%);
        }
        .page-cta-content { padding: 32px 24px; }
        .page-cta-content h2 { font-size: 34px !important; }
        .page-cta-content .page-cta-sub { margin-top: 40px !important; }
    }
</style>

<!-- Main Content Start  -->

<main>

    <!-- 1. Hero Section -->
    <section class="container-fluid mainContent about-hero-section" style="padding: 0 !important; margin: 0 !important; max-width: 100% !important; width: 100% !important;">
        <div class="inner-container">
            <?php $hero_img = jajini_get_about_field( 'hero', 'image' ); ?>
            <picture>
                <source srcset="<?php echo esc_url( $hero_img ); ?>" media="(max-width: 576px)">
                <source srcset="<?php echo esc_url( $hero_img ); ?>" media="(max-width: 992px)">
                <img src="<?php echo esc_url( $hero_img ); ?>" alt="Ms Jajini Susan Varghese">
            </picture>

            <div class="overlay-container">
                <div class="meta">
                    <h1><?php echo esc_html( jajini_get_about_field( 'hero', 'name' ) ); ?></h1>
                    <h2><?php echo esc_html( jajini_get_about_field( 'hero', 'sub' ) ); ?></h2>
                    <h3><?php echo esc_html( jajini_get_about_field( 'hero', 'deg' ) ); ?></h3>
                    <p><?php echo nl2br( esc_html( jajini_get_about_field( 'hero', 'aff' ) ) ); ?></p>
                </div>
            </div>
        </div>
    </section>


    <!-- 3. Profile & Dual-Qualification Section -->
    <section class="container-fluid mainContent about-page-content-section-two">
        <div class="container custom-container profile-dual-qual-container">
            <div class="row">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="ab-pg-dt">
                        <img src="<?php echo esc_url( jajini_get_about_field( 'profile', 'image' ) ); ?>" alt="Ms Jajini Varghese Profile" data-aos="fade-up">

                        <div class="section-title-block" data-aos="fade-up">
                            <h2 class="title"><?php echo wp_kses_post( jajini_get_about_field( 'profile', 'title' ) ); ?></h2>
                            <p><?php echo esc_html( jajini_get_about_field( 'profile', 'desc' ) ); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Background & Specialist Training Section -->
    <section class="container-fluid mainContent about-page-content-section-three">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="content-block">
                        <div class="text">
                            <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'background', 'p1' ) ); ?></p>
                        </div>
                        <div class="text">
                            <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'background', 'p2' ) ); ?></p>
                            <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'background', 'p3' ) ); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Philosophy of Care Section -->
    <section class="container-fluid mainContent about-page-philosophy-section">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="philosophy-of-care-content">
                        <div class="text-block">
                            <h2 data-aos="fade-up"><?php echo wp_kses_post( jajini_get_about_field( 'philosophy', 'title' ) ); ?></h2>
                            <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'philosophy', 'p1' ) ); ?></p>
                            <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'philosophy', 'p2' ) ); ?></p>
                        </div>
                        <div class="text-block">
                            <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'philosophy', 'p3' ) ); ?></p>

                            <ul data-aos="fade-up">
                                <?php 
                                $proc_items = jajini_get_about_procedures_items();
                                foreach ( $proc_items as $p_item ) :
                                    $p_title = is_array( $p_item ) ? ( $p_item['title'] ?? '' ) : strval( $p_item );
                                    $p_link  = is_array( $p_item ) ? ( $p_item['link'] ?? '' ) : '';
                                    if ( empty( trim( $p_title ) ) ) continue;
                                ?>
                                    <li>
                                        <?php if ( ! empty( $p_link ) ) : ?>
                                            <a href="<?php echo esc_url( $p_link ); ?>"><?php echo esc_html( $p_title ); ?></a>
                                        <?php else : ?>
                                            <?php echo esc_html( $p_title ); ?>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gallery Images -->
            <div class="row">
                <div class="col-12">
                    <div class="image-gallery popup-gallery">
                        <?php 
                        $img1 = jajini_get_about_field( 'philosophy', 'img1' );
                        $img2 = jajini_get_about_field( 'philosophy', 'img2' );
                        $img3 = jajini_get_about_field( 'philosophy', 'img3' );
                        if ( $img1 ) : ?>
                            <a class="gallery-item" href="<?php echo esc_url( $img1 ); ?>" data-aos="fade-up"><img src="<?php echo esc_url( $img1 ); ?>" alt="Care Gallery 1"></a>
                        <?php endif; ?>
                        <?php if ( $img2 ) : ?>
                            <a class="gallery-item" href="<?php echo esc_url( $img2 ); ?>" data-aos="fade-up"><img src="<?php echo esc_url( $img2 ); ?>" alt="Care Gallery 2"></a>
                        <?php endif; ?>
                        <?php if ( $img3 ) : ?>
                            <a class="gallery-item" href="<?php echo esc_url( $img3 ); ?>" data-aos="fade-up"><img src="<?php echo esc_url( $img3 ); ?>" alt="Care Gallery 3"></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Research and Teaching Section -->
    <section class="container-fluid mainContent about-page-research-section">
        <div class="container custom-container">
            <div class="row mb-0">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="research-content">
                        <h2 class="title" data-aos="fade-up"><?php echo wp_kses_post( jajini_get_about_field( 'research', 'title' ) ); ?></h2>

                        <div class="content-block">
                            <div class="text">
                                <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'research', 'p1' ) ); ?></p>
                                <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'research', 'p2' ) ); ?></p>
                            </div>
                            <div class="text">
                                <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'research', 'p3' ) ); ?></p>
                                <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'research', 'p4' ) ); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="rc-dt-block">
                        <img src="<?php echo esc_url( jajini_get_about_field( 'research', 'bg_img' ) ); ?>" alt="Research and Teaching">

                        <div class="dt-content">
                            <p data-aos="fade-up">She also contributes to surgical education as:</p>
                            <ul>
                                <?php 
                                $res_bullets_raw = jajini_get_about_field( 'research', 'bullets' );
                                $res_bullets = array_filter( array_map( 'trim', explode( "\n", $res_bullets_raw ) ) );
                                foreach ( $res_bullets as $rb ) :
                                ?>
                                    <li data-aos="fade-up"><?php echo esc_html( $rb ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'research', 'close1' ) ); ?></p>
                            <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'research', 'close2' ) ); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Research Publication Logos Container (Centered & Standard Width as in front-page.php) -->
        <div class="container research-logos-container">
            <div class="row g-4 justify-content-center" data-aos="fade-up" data-aos-delay="100">
                <?php
                $res_logos = jajini_get_about_research_logos();
                if ( ! empty( $res_logos ) && is_array( $res_logos ) ) :
                    $logo_count = count( $res_logos );
                    $col_class  = ( $logo_count <= 3 && $logo_count > 0 ) ? 'col-6 col-md-4' : 'col-6 col-md-3';
                    foreach ( $res_logos as $rl ) :
                        $rl_img  = esc_url( $rl['img'] ?? '' );
                        $rl_alt  = esc_attr( $rl['alt'] ?? 'Research Publication' );
                        $rl_link = esc_url( $rl['link'] ?? '#' );
                        if ( empty( $rl_img ) ) continue;
                ?>
                    <div class="<?php echo esc_attr( $col_class ); ?>">
                        <a href="<?php echo $rl_link; ?>" target="_blank" rel="noopener noreferrer" class="research-platform-card" aria-label="<?php echo $rl_alt; ?>">
                            <div class="logo-wrapper">
                                <img src="<?php echo $rl_img; ?>" alt="<?php echo $rl_alt; ?>" class="research-logo" loading="lazy" decoding="async">
                            </div>
                        </a>
                    </div>
                <?php 
                    endforeach;
                endif; 
                ?>
            </div>
        </div>
    </section>

    <!-- 7. Areas of Special Interest Section -->
    <section class="container-fluid mainContent areas-of-sp-intrest">
        <div class="inner-container" data-bg-image="<?php echo esc_url( jajini_get_about_field( 'interests', 'bg_img' ) ); ?>">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="content-block">
                            <h2 class="title" data-aos="fade-up"><?php echo wp_kses_post( jajini_get_about_field( 'interests', 'title' ) ); ?></h2>
                            <p data-aos="fade-up"><?php echo esc_html( jajini_get_about_field( 'interests', 'subtitle' ) ); ?></p>

                            <ul>
                                <?php 
                                $int_items = jajini_get_about_conditions_items();
                                foreach ( $int_items as $citem ) :
                                    $c_title = is_array( $citem ) ? ( $citem['title'] ?? '' ) : strval( $citem );
                                    $c_link  = is_array( $citem ) && ! empty( $citem['link'] ) ? $citem['link'] : home_url( '/conditions/' );
                                    if ( empty( trim( $c_title ) ) ) continue;
                                ?>
                                    <li data-aos="fade-up"><a href="<?php echo esc_url( $c_link ); ?>"><?php echo esc_html( $c_title ); ?></a></li>
                                <?php endforeach; ?>
                            </ul>

                            <p data-aos="fade-up">Find out more about some of these conditions and how you can benefit from Ms Varghese’s expertise. </p>

                            <div class="button-box d-flex justify-content-center mt-5" data-aos="fade-up">
                                <a href="<?php echo esc_url( home_url( '/conditions/' ) ); ?>" class="btn-condition-link link">
                                    <span>Conditions</span>
                                    <span class="btn-arrow">
                                        <svg class="btn-caret-right" width="7" height="11" viewBox="0 0 7 11" fill="currentColor" aria-hidden="true">
                                            <polygon points="1,1 6,5.5 1,10" fill="currentColor"/>
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

       </section>

    <!-- CTA SECTION -->
    <section class="page-cta-wrap" data-aos="fade-up">
        <div class="page-cta-card" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/images/cta-background.jpg' ); ?>');">
            <div class="page-cta-content">
                <h2>Meet<br>Ms&nbsp;Varghese</h2>
                <p>Whether you have a concern about your breast health, a new diagnosis, or are considering surgery, book a consultation to talk through your options in a supportive, unhurried setting.</p>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="page-cta-btn">Book a Consultation</a>
                <p class="page-cta-sub">Send us a message or give us a call.<br>We're here to help.</p>
            </div>
        </div>
    </section>

</main>

<!-- Main Content End  -->

<?php get_footer(); ?>
