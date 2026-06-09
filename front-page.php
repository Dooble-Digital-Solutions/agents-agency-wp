<?php
/**
 * Front Page Template
 * Agents Agency — All 8 Sections
 *
 * @package agents-agency
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$theme_uri = get_template_directory_uri();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title( '|', true, 'right' ); ?><?php bloginfo( 'name' ); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<!-- ============================================================
     1. NAVBAR
     ============================================================ -->
<header class="site-header">
    <div class="container">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo">
            <img src="<?php echo esc_url( $theme_uri ); ?>/assets/logo.png" alt="Agents Agency" width="146" height="34">
        </a>

        <nav class="site-nav">
            <a href="#home">Home</a>
            <a href="#services">Services</a>
            <a href="#about">About</a>
            <a href="#plans">Plans</a>
            <a href="#contact">Contact</a>
            <a href="#contact" class="btn btn-cyan">Free Trial</a>
        </nav>
    </div>
</header>

<!-- ============================================================
     2. HERO
     ============================================================ -->
<section class="section-hero" id="home">
    <div class="container">
        <div class="hero-inner">
            <div class="hero-left">
                <div class="pill">
                    <span class="pill-dot"></span>
                    🤖&nbsp; Now with Multi-Agent Orchestration
                </div>

                <h1>Custom AI Agents<?php echo "\n"; ?>Built for Your Business</h1>

                <p class="hero-subtext">We design, build and deploy tailored AI agents that automate your workflows, cut costs and accelerate growth.</p>

                <div class="hero-cta-row">
                    <a href="#contact" class="btn btn-cyan">Get Started</a>
                    <a href="#services" class="btn btn-secondary">See How It Works</a>
                </div>
            </div>

            <div class="hero-right"></div>
        </div>
    </div>
</section>

<!-- ============================================================
     3. CUSTOMERS
     ============================================================ -->
<section class="section-customers" id="about-clients">
    <div class="container">
        <div class="section-header">
            <span class="tagline">Our Clients</span>
            <h2>Trusted by Innovative Companies</h2>
            <p>Join 100+ businesses already using AI agents to streamline their operations.</p>
        </div>

        <div class="customers-logos">
            <span>Buzzsnap</span>
            <span>Dashstar</span>
            <span>Editly</span>
            <span>Geoaura</span>
            <span>Nanodea</span>
            <span>Orionbo</span>
            <span>Revahub</span>
            <span>Starlight</span>
        </div>
    </div>
</section>

<!-- ============================================================
     4. SERVICES
     ============================================================ -->
<section class="section-services" id="services">
    <div class="container">
        <div class="section-header">
            <span class="tagline">Services</span>
            <h2>AI Services Tailored to Your Needs</h2>
            <p>From intelligent automation to advanced decision engines &mdash; we build AI agents that work 24/7 for you.</p>
        </div>

        <div class="services-grid">

            <!-- Card 1: Workflow Automation -->
            <div class="service-card">
                <div class="icon-wrapper">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                    </svg>
                </div>
                <h3>Workflow Automation</h3>
                <p>Automate repetitive tasks across your tools and systems. Our AI agents handle routing, approvals and notifications autonomously.</p>
            </div>

            <!-- Card 2: Customer Support Agent -->
            <div class="service-card">
                <div class="icon-wrapper">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                        <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3z"></path>
                        <path d="M3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                    </svg>
                </div>
                <h3>Customer Support Agent</h3>
                <p>Deploy a 24/7 AI support agent trained on your knowledge base &mdash; reducing tickets and improving satisfaction instantly.</p>
            </div>

            <!-- Card 3: Sales Intelligence Agent -->
            <div class="service-card">
                <div class="icon-wrapper">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                </div>
                <h3>Sales Intelligence Agent</h3>
                <p>AI agents that qualify leads, monitor pipelines and surface insights so your team closes deals faster.</p>
            </div>

            <!-- Card 4: Data & Analytics Agent -->
            <div class="service-card">
                <div class="icon-wrapper">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                        <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
                        <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
                    </svg>
                </div>
                <h3>Data &amp; Analytics Agent</h3>
                <p>Transform raw data into decisions. Our agents collect, clean and report insights without manual intervention.</p>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     5. TESTIMONIALS
     ============================================================ -->
<section class="section-testimonials" id="about">
    <div class="container">
        <div class="section-header">
            <span class="tagline">About Us</span>
            <h2>What Our Clients Say</h2>
            <p>See why 100+ businesses trust Agents Agency to power their AI transformation.</p>
        </div>

        <div class="testimonials-grid">

            <!-- Card 1 -->
            <div class="testimonial-card">
                <p class="testimonial-quote">"Agents Agency built us a customer service AI that handles 70% of our support tickets automatically. Our team now focuses on complex issues only."</p>
                <div class="testimonial-attribution">
                    <div class="testimonial-avatar"></div>
                    <div>
                        <div class="testimonial-name">Sarah Chen</div>
                        <div class="testimonial-role">VP Operations, TechFlow</div>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="testimonial-card">
                <p class="testimonial-quote">"The sales intelligence agent they deployed increased our pipeline visibility by 3x. We closed 40% more deals in the first quarter after launch."</p>
                <div class="testimonial-attribution">
                    <div class="testimonial-avatar"></div>
                    <div>
                        <div class="testimonial-name">Marcus Rivera</div>
                        <div class="testimonial-role">Head of Sales, GrowthBase</div>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="testimonial-card">
                <p class="testimonial-quote">"What impressed us most was the speed of deployment. Within two weeks we had a fully operational workflow automation agent running across our entire ops stack."</p>
                <div class="testimonial-attribution">
                    <div class="testimonial-avatar"></div>
                    <div>
                        <div class="testimonial-name">Priya Patel</div>
                        <div class="testimonial-role">CTO, DataPulse Inc.</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     6. PRICING
     ============================================================ -->
<section class="section-pricing" id="plans">
    <div class="container">
        <div class="section-header">
            <span class="tagline">Plans</span>
            <h2 style="font-size:60px;line-height:60px;">Simple, Transparent Pricing</h2>
            <p>Start with a fixed scope, scale to a fully custom enterprise solution. Every plan includes dedicated support.</p>
        </div>

        <div class="pricing-grid">

            <!-- Basic -->
            <div class="pricing-card">
                <div class="pricing-tier-name">Basic</div>
                <div class="pricing-price">$299<span class="price-period">/month</span></div>
                <div class="pricing-description">Perfect for small teams and startups exploring AI automation with up to 3 workflows.</div>
                <a href="#contact" class="btn btn-secondary btn-full">Get Started</a>
                <hr class="pricing-separator">
                <div class="pricing-features-label">Includes:</div>
                <ul class="pricing-features">
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Up to 3 AI agents</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>5GB storage space</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Email support</span>
                    </li>
                </ul>
            </div>

            <!-- Standard -->
            <div class="pricing-card">
                <div class="pricing-tier-name">Standard</div>
                <div class="pricing-price">$799<span class="price-period">/month</span></div>
                <div class="pricing-description">For growing businesses ready to scale with advanced agents and deeper integrations.</div>
                <a href="#contact" class="btn btn-secondary btn-full">Get Started</a>
                <hr class="pricing-separator">
                <div class="pricing-features-label">Includes:</div>
                <ul class="pricing-features">
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Up to 10 AI agents</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>25GB storage space</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Priority support</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Team collaboration</span>
                    </li>
                </ul>
            </div>

            <!-- Custom (HIGHLIGHTED) -->
            <div class="pricing-card pricing-highlighted">
                <div class="pricing-tier-name">Custom</div>
                <div class="pricing-price">Custom</div>
                <div class="pricing-description">Enterprise-grade solution built specifically around your business requirements.</div>
                <a href="#contact" class="btn btn-cyan btn-full">Contact Us</a>
                <hr class="pricing-separator">
                <div class="pricing-features-label">Includes:</div>
                <ul class="pricing-features">
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Unlimited AI agents</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Unlimited storage</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>24/7 priority support</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Custom training &amp; fine-tuning</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Dedicated success manager</span>
                    </li>
                </ul>
            </div>

            <!-- Premium -->
            <div class="pricing-card">
                <div class="pricing-tier-name">Premium</div>
                <div class="pricing-price">$499<span class="price-period">/month</span></div>
                <div class="pricing-description">Ideal for scaling businesses that need enterprise features without the full custom commitment.</div>
                <a href="#contact" class="btn btn-secondary btn-full">Purchase Premium</a>
                <hr class="pricing-separator">
                <div class="pricing-features-label">Includes:</div>
                <ul class="pricing-features">
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Enterprise security</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Unlimited storage</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>24/7 priority support</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Custom training</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Advanced integrations</span>
                    </li>
                    <li class="pricing-feature-item">
                        <svg class="check-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06B6D4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Dedicated success manager</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- ============================================================
     7. CONTACT
     ============================================================ -->
<section class="section-contact" id="contact">
    <div class="container">
        <div class="contact-inner">

            <!-- LEFT -->
            <div class="contact-left">
                <span class="pill">Contact Us</span>
                <h2>Get in Touch</h2>
                <p>Have a project in mind? Tell us about your business and we&rsquo;ll design the perfect AI agent for you.</p>

                <div class="contact-socials">
                    <!-- Facebook -->
                    <a href="#" aria-label="Facebook">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                        </svg>
                    </a>
                    <!-- Instagram -->
                    <a href="#" aria-label="Instagram">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                        </svg>
                    </a>
                    <!-- GitHub -->
                    <a href="#" aria-label="GitHub">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                        </svg>
                    </a>
                    <!-- Dribbble -->
                    <a href="#" aria-label="Dribbble">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <path d="M8.56 2.75c4.37 6.03 6.02 9.42 8.03 17.72m2.54-15.38c-3.72 4.35-8.94 5.66-16.88 5.85m19.5 1.9c-3.5-.93-6.63-.82-8.94 0-2.58.92-5.01 2.86-7.44 6.32"></path>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- RIGHT -->
            <div class="contact-right">

                <!-- Phone -->
                <div class="contact-info-row">
                    <div class="icon-wrapper">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#A1A1AA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.62 3.2 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 8.91a16 16 0 0 0 6 6l.72-.86a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="contact-info-label">Call Us</div>
                        <div class="contact-info-value">+1 400 500 600</div>
                    </div>
                </div>

                <!-- Email -->
                <div class="contact-info-row">
                    <div class="icon-wrapper">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#A1A1AA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                    </div>
                    <div>
                        <div class="contact-info-label">Send an Email</div>
                        <div class="contact-info-value">hello@agentsagency.ai</div>
                    </div>
                </div>

                <!-- Address -->
                <div class="contact-info-row">
                    <div class="icon-wrapper">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#A1A1AA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <div>
                        <div class="contact-info-label">Visit Our Office</div>
                        <div class="contact-info-value">340 Pine Street, Suite 800, San Francisco, CA 94104</div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     8. FOOTER
     ============================================================ -->
<footer class="site-footer">
    <div class="container">

        <!-- Top Row -->
        <div class="footer-top">
            <div class="footer-left">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <img src="<?php echo esc_url( $theme_uri ); ?>/assets/logo.png" alt="Agents Agency" width="146" height="34">
                </a>
                <nav class="footer-nav">
                    <a href="#home">Home</a>
                    <a href="#about">About</a>
                    <a href="#contact">Contact</a>
                    <a href="#">Support</a>
                    <a href="#">FAQ</a>
                </nav>
            </div>

            <div class="footer-newsletter">
                <input type="email" placeholder="Your email address" aria-label="Your email address">
                <button type="button" class="btn btn-cyan">Subscribe</button>
            </div>
        </div>

        <hr class="footer-divider">

        <!-- Bottom Row -->
        <div class="footer-bottom">
            <p class="footer-copyright">Copyright &copy; 2025 Agents Agency. All rights reserved.</p>
            <nav class="footer-legal">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Cookies Settings</a>
            </nav>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
