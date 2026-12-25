<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trading</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/trading.css') }}?v=trading1">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Trading">

    <header class="td-header edit" rel="global" field="trading_header" id="td-header">
        <div class="td-wrap">
            <a class="td-brand" href="{{ site_url() }}">Trading<span>.</span></a>
            <button class="td-nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="td-nav">
                <span></span><span></span><span></span>
            </button>
            <div class="td-nav" id="td-nav">
                <module type="menu" name="Trading header menu" template="bootstrap"/>
            </div>
            <a class="td-btn" href="{{ site_url() }}contact">Open Account</a>
        </div>
    </header>

    <main>
        <div class="edit main-content" data-layout-container rel="content" field="content">

            <section class="td-hero">
                <div class="td-wrap">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <span class="td-kicker">Trading platform</span>
                            <h1>Access global markets with a market-leading broker</h1>
                            <p class="lede">Trade Forex, CFDs, Stocks and Cryptocurrencies from a single account. Low spreads, fast execution and the tools serious traders rely on.</p>
                            <div class="actions">
                                <a class="td-btn" href="{{ site_url() }}contact">Open account in minutes</a>
                                <a class="td-btn ghost" href="#instruments">View instruments</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="td-hero-card">
                                <div class="td-ticker"><span>EUR / USD</span><span class="up">1.0832 &#9650; 0.3%</span></div>
                                <div class="td-ticker"><span>XAU / USD (Gold)</span><span class="up">$2,336 &#9650; 0.8%</span></div>
                                <div class="td-ticker"><span>BTC / USD</span><span class="up">$64,180 &#9650; 2.4%</span></div>
                                <div class="td-ticker"><span>US OIL (WTI)</span><span class="down">$78.40 &#9660; 0.6%</span></div>
                                <div class="td-ticker"><span>AAPL</span><span class="up">$214.90 &#9650; 1.1%</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="td-stats">
                <div class="td-wrap">
                    <div class="row g-4">
                        <div class="col-6 col-md-3 td-stat"><b>150+</b><span>Tradable markets</span></div>
                        <div class="col-6 col-md-3 td-stat"><b>0.0 pips</b><span>Tight spreads from</span></div>
                        <div class="col-6 col-md-3 td-stat"><b>&lt;10ms</b><span>Order execution</span></div>
                        <div class="col-6 col-md-3 td-stat"><b>24/5</b><span>Multilingual support</span></div>
                    </div>
                </div>
            </section>

            <section class="td-section" id="instruments">
                <div class="td-wrap">
                    <div class="td-section-head">
                        <span class="td-kicker">Trading instruments</span>
                        <h2>Trade the global markets</h2>
                        <p class="td-lead">Forex, CFDs, Stocks and Cryptocurrencies - all from the same account.</p>
                    </div>
                    <div class="row g-4 mt-2">
                        <div class="col-md-6 col-lg-3">
                            <div class="td-card">
                                <div class="ic"><i class="mdi mdi-chart-line"></i></div>
                                <h3>Forex</h3>
                                <p>Trade CFDs on major, minor and exotic currency pairs commission-free with generous leverage.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="td-card">
                                <div class="ic"><i class="mdi mdi-finance"></i></div>
                                <h3>Stocks</h3>
                                <p>Trade international stocks from leading companies around the world in a few clicks.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="td-card">
                                <div class="ic"><i class="mdi mdi-gold"></i></div>
                                <h3>Commodities</h3>
                                <p>Trade gold, silver, oil and more, all from the same powerful trading account.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="td-card">
                                <div class="ic"><i class="mdi mdi-bitcoin"></i></div>
                                <h3>Cryptocurrencies</h3>
                                <p>Trade cryptocurrencies around the clock with transparent pricing and fast fills.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="td-section alt">
                <div class="td-wrap">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <span class="td-kicker">Our platform</span>
                            <h2>An easy-to-use trading platform</h2>
                            <p class="td-lead">Whether you are a seasoned investor or new to trading, our platform is intuitive to use yet packed full of the tools you need to research, execute and manage risk.</p>
                            <p class="td-lead">Keep on top of your positions and the markets, and trade on the go from anywhere on our mobile app.</p>
                            <a class="td-btn" href="{{ site_url() }}about">Learn more</a>
                        </div>
                        <div class="col-lg-6">
                            <img src="{{ template_asset('img/platform-mobile.png') }}" alt="Mobile trading platform" loading="lazy">
                        </div>
                    </div>
                </div>
            </section>

            <section class="td-section">
                <div class="td-wrap">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6 order-lg-2">
                            <span class="td-kicker">Security</span>
                            <h2>Trade in peace with bank-grade security</h2>
                            <p class="td-lead">We offer the highest level of funds security and abide by global AML, CFT and KYC measures. We partner with reliable banking institutions so you can focus on trading.</p>
                            <p class="td-lead">Deposit and withdraw funds using your credit or debit card, or take advantage of our other options - the choice is yours.</p>
                            <a class="td-btn ghost" href="{{ site_url() }}contact">Deposit options</a>
                        </div>
                        <div class="col-lg-6 order-lg-1">
                            <img src="{{ template_asset('img/showcase.jpg') }}" alt="Secure trading dashboard" loading="lazy" style="border-radius:18px;box-shadow:0 24px 60px rgba(33,37,41,.14)">
                        </div>
                    </div>
                </div>
            </section>

            <section class="td-section alt" id="pricing">
                <div class="td-wrap">
                    <div class="td-section-head">
                        <span class="td-kicker">Account types</span>
                        <h2>Available packages</h2>
                        <p class="td-lead">Set up your trading account in minutes and start trading right away.</p>
                    </div>
                    <div class="row g-4 mt-2">
                        <div class="col-md-4">
                            <div class="td-plan">
                                <h3>Standard</h3>
                                <div class="price">$0<small>/mo</small></div>
                                <ul>
                                    <li>Commission-free Forex</li>
                                    <li>Real-time market quotes</li>
                                    <li>Web &amp; mobile platform</li>
                                </ul>
                                <a class="td-btn ghost" href="{{ site_url() }}contact">Open account</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="td-plan featured">
                                <h3>Pro</h3>
                                <div class="price">$29<small>/mo</small></div>
                                <ul>
                                    <li>Everything in Standard</li>
                                    <li>Advanced charting tools</li>
                                    <li>Priority order execution</li>
                                </ul>
                                <a class="td-btn" href="{{ site_url() }}contact">Choose Pro</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="td-plan">
                                <h3>Institutional</h3>
                                <div class="price">Custom</div>
                                <ul>
                                    <li>Dedicated account manager</li>
                                    <li>API &amp; FIX connectivity</li>
                                    <li>24/5 priority support</li>
                                </ul>
                                <a class="td-btn ghost" href="{{ site_url() }}contact">Contact sales</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="td-section" id="insights">
                <div class="td-wrap">
                    <div class="td-section-head">
                        <span class="td-kicker">Market insights</span>
                        <h2>From our research desk</h2>
                        <p class="td-lead">The latest analysis, strategy and market news from our team.</p>
                    </div>
                    <div class="mt-4">
                        <module type="posts" template="skin-1" limit="3"/>
                    </div>
                </div>
            </section>

            <section class="td-section alt">
                <div class="td-wrap">
                    <div class="td-section-head">
                        <span class="td-kicker">Why traders choose us</span>
                        <h2>We're here for you</h2>
                    </div>
                    <div class="row g-4 mt-2">
                        <div class="col-md-4">
                            <div class="td-quote">
                                <p>"The fastest, cleanest trading experience I've used. Fills are instant and the spreads are genuinely tight."</p>
                                <div class="who">Daniel R. <span>Day trader</span></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="td-quote">
                                <p>"Our support team speak multiple languages and are always there. The platform never gets in my way."</p>
                                <div class="who">Priya M. <span>Swing trader</span></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="td-quote">
                                <p>"We moved our whole desk over. The API and institutional support have been first class from day one."</p>
                                <div class="who">Marcus L. <span>Fund manager</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="td-section">
                <div class="td-wrap">
                    <div class="td-cta">
                        <h2>Open an account today</h2>
                        <p>We offer a variety of deposit options so you can start trading right away.</p>
                        <a class="td-btn" href="{{ site_url() }}contact">Create your account</a>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <footer class="td-footer edit" rel="global" field="trading_footer">
        <div class="td-wrap">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a class="td-brand" href="{{ site_url() }}">Trading<span>.</span></a>
                    <p style="margin-top:12px">Access the global markets with a market-leading broker. Forex, CFDs, Stocks and Cryptocurrencies on one platform.</p>
                    <div class="socials">
                        <module type="social_links" template="skin-1"/>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h4>Markets</h4>
                    <a href="{{ site_url() }}">Forex</a>
                    <a href="{{ site_url() }}">Stocks</a>
                    <a href="{{ site_url() }}">Commodities</a>
                    <a href="{{ site_url() }}">Crypto</a>
                </div>
                <div class="col-6 col-lg-2">
                    <h4>Company</h4>
                    <a href="{{ site_url() }}about">About</a>
                    <a href="{{ site_url() }}blog">Insights</a>
                    <a href="{{ site_url() }}contact">Contact</a>
                </div>
                <div class="col-lg-4">
                    <h4>Stay informed</h4>
                    <p>Get weekly market insights and trade ideas in your inbox.</p>
                    <a class="td-btn" href="{{ site_url() }}contact">Subscribe</a>
                </div>
            </div>
            <p class="copy">
                &copy; {{ date('Y') }} Trading. Trading in forex and CFDs involves risk of loss due to the leveraged nature of the products. Consider our Client Agreement carefully and seek independent advice.
            </p>
        </div>
    </footer>

    <script>
    (function () {
        var header = document.getElementById('td-header');
        if (!header) return;
        var btn = header.querySelector('.td-nav-toggle');
        var nav = document.getElementById('td-nav');
        function close() {
            header.classList.remove('is-open');
            if (btn) {
                btn.setAttribute('aria-expanded', 'false');
                btn.setAttribute('aria-label', 'Menu');
            }
        }
        if (btn) {
            btn.addEventListener('click', function () {
                var open = header.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
                btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
            });
        }
        if (nav) {
            nav.addEventListener('click', function (event) {
                if (event.target.closest('a')) close();
            });
        }
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') close();
        });
    })();
    </script>

</body>
</html>
