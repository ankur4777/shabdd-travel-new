@extends('layouts.app')

@section('meta')
    <title>Contact SHABDD Travels</title>
    <meta name="description"
        content="Contact SHABDD Travels for curated holiday packages, destination planning, support, and partnership enquiries.">
@endsection

@push('styles')
    <style>
        .contact-page {
            background: #f7f7f7;
            color: #111;
        }

        .contact-hero {
            position: relative;
            overflow: hidden;
            align-items: center;
            min-height: min(560px, 55vh);
            display: flex;
            margin: 0 auto;
            isolation: isolate;
            color: #fff;
            background: linear-gradient(90deg, rgb(17 17 17 / 61%), rgb(17 17 17 / 0%)), url("/images/contact-banner .jpeg") center / cover no-repeat;
        }

        .contact-hero::after {
            content: "";
            position: absolute;
            inset: auto 0 0;
            height: 44%;
            background: linear-gradient(180deg, rgba(17, 17, 17, 0), rgba(17, 17, 17, 0.68));
            z-index: -1;
            align-items: center;
        }

        .contact-hero-inner {
            width: min(100% - 32px, 1320px);
            margin:auto;
          
          
        }

        .contact-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 14px;
            color: rgba(255, 255, 255, 0.86);
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .contact-kicker::before {
            content: "";
            width: 28px;
            height: 2px;
            border-radius: 99px;
            background: #ff3b30;
        }

        .contact-title {
            max-width: 760px;
            margin: 0;
            font-family: var(--font-display, inherit);
            font-size: clamp(2.25rem, 2vw, 5.75rem);
            font-weight: 900;
            line-height: 0.98;
            letter-spacing: 0;
            color: #ffecee;
        }

        .contact-copy {
            max-width: 650px;
            margin: 20px 0 0;
            color: rgba(255, 255, 255, 0.84);
            font-size: clamp(1rem, 1.8vw, 1.2rem);
            line-height: 1.7;
        }

        .contact-shell {
            width: min(100% - 32px, 1180px);
            margin: -34px auto 72px;
            position: relative;
            z-index: 2;
        }

        .contact-quick-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 22px;
        }

        .contact-quick-card,
        .contact-form-panel,
        .contact-info-panel {
            border: 1px solid rgba(17, 17, 17, 0.08);
            background: #fff;
            box-shadow: 0 22px 70px rgba(17, 17, 17, 0.08);
        }

        .contact-quick-card {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 112px;
            padding: 18px;
            border-radius: 8px;
            text-decoration: none;
            color: #111;
        }

        .contact-phone-links {
            display: grid;
            gap: 8px;
            margin-top: 8px;
        }

        .contact-phone-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            color: #111;
            font-size: 13px;
            font-weight: 850;
            line-height: 1.35;
            text-decoration: none;
        }

        .contact-phone-link:hover,
        .contact-phone-link:focus-visible {
            color: #ff3b30;
        }

        .contact-phone-link i {
            color: #ff3b30;
            font-size: 0.95rem;
        }

        .contact-chat-links {
            display: grid;
            gap: 8px;
            margin-top: 8px;
        }

        .contact-chat-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            color: #111;
            font-size: 13px;
            font-weight: 850;
            line-height: 1.35;
            text-decoration: none;
        }

        .contact-chat-link:hover,
        .contact-chat-link:focus-visible {
            color: #25d366;
        }

        .contact-chat-link i {
            color: #25d366;
            font-size: 0.95rem;
        }

        .contact-quick-icon {
            width: 38px;
            height: 38px;
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: rgba(255, 59, 48, 0.1);
            color: #ff3b30;
            font-size: 1.05rem;
        }

        .contact-quick-icon--whatsapp {
            background: rgba(37, 211, 102, 0.12);
            color: #25d366;
        }

        .contact-quick-label {
            display: block;
            color: rgba(17, 17, 17, 0.56);
            font-size: 0.56rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .contact-quick-value {
            display: block;
            margin-top: 4px;
            color: #111;
            font-size: 13px;
            font-weight: 850;
            line-height: 1.35;
        }

        .contact-main-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.12fr) minmax(320px, 0.88fr);
            gap: 22px;
            align-items: start;
        }

        .contact-form-panel,
        .contact-info-panel {
            border-radius: 8px;
            padding: clamp(22px, 4vw, 34px);
        }

        .contact-section-kicker {
            margin: 0 0 10px;
            color: #ff3b30;
            font-size: 0.78rem;
            font-weight: 850;
            text-transform: uppercase;
        }

        .contact-section-title {
            margin: 0 0 10px;
            font-family: var(--font-display, inherit);
            font-size: clamp(1.45rem, 2.4vw, 2rem);
            font-weight: 900;
            letter-spacing: 0;
        }

        .contact-section-text {
            margin: 0 0 24px;
            color: rgba(17, 17, 17, 0.62);
            line-height: 1.7;
        }

        .contact-form {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .contact-field {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .contact-field-full {
            grid-column: 1 / -1;
        }

        .contact-field label {
            color: rgba(17, 17, 17, 0.72);
            font-size: 0.78rem;
            font-weight: 850;
            text-transform: uppercase;
        }

        .contact-field input,
        .contact-field select,
        .contact-field textarea {
            width: 100%;
            border: 1px solid rgba(17, 17, 17, 0.12);
            border-radius: 8px;
            background: #fafafa;
            color: #111;
            font-size: 0.98rem;
            font-weight: 650;
            outline: none;
            padding: 13px 14px;
            transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }

        .contact-field textarea {
            box-sizing: border-box;
            display: block;
            min-width: 0;
            min-height: 156px;
            max-height: 300px;
            field-sizing: content;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.55;
            padding: 14px;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            overflow-x: hidden;
            overflow-y: auto;
            resize: vertical;
        }

        .contact-field input:focus,
        .contact-field select:focus,
        .contact-field textarea:focus {
            border-color: rgba(255, 59, 48, 0.58);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(255, 59, 48, 0.08);
        }

        .contact-submit {
            grid-column: 1 / -1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 50px;
            border: 0;
            border-radius: 8px;
            background: #ff3b30;
            color: #fff;
            font-weight: 900;
            text-transform: uppercase;
            box-shadow: 0 18px 42px rgba(255, 59, 48, 0.24);
        }

        .contact-info-list {
            display: grid;
            gap: 14px;
            margin: 0 0 24px;
        }

        .contact-info-item {
            display: grid;
            grid-template-columns: 42px minmax(0, 1fr);
            gap: 12px;
            align-items: start;
            padding: 14px 0;
            border-bottom: 1px solid rgba(17, 17, 17, 0.07);
        }

        .contact-info-item:last-child {
            border-bottom: 0;
        }

        .contact-info-icon {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: rgba(31, 143, 95, 0.1);
            color: #ff3b30;
            font-size: 1.1rem;
        }

        .contact-info-title {
            margin: 0 0 4px;
            font-weight: 900;
        }

        .contact-info-copy,
        .contact-info-copy a {
            margin: 0;
            color: rgba(17, 17, 17, 0.64);
            line-height: 1.6;
            text-decoration: none;
        }

        .contact-map {
            overflow: hidden;
            border-radius: 12px;
            border: 1px solid rgba(255, 59, 48, 0.13);
            background: linear-gradient(135deg, #fff6f5, #f9fafb);
            padding: clamp(14px, 2vw, 22px);
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
        }

        .contact-map-top {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
            align-items: center;
            gap: 12px;
        }

        .contact-map-copy {
            min-width: 0;
            margin: 0;
            display: grid;
            gap: 12px;
            overflow-wrap: anywhere;
        }

        .contact-map-copy strong {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #172033;
            font-size: 1.15rem;
            font-weight: 900;
        }

        .contact-map-copy strong i {
            color: #ff3b30;
            flex-shrink: 0;
        }

        .contact-map-copy span,
        .contact-map-note {
            color: #475569;
            line-height: 1.6;
        }

        .contact-map a.contact-map-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            min-height: 50px;
            padding: 12px 14px;
            box-sizing: border-box;
            border: 0;
            border-radius: 8px;
            background: #16803c;
            color: #fff;
            font-weight: 900;
            text-align: center;
            text-decoration: none;
            box-shadow: 0 18px 42px rgba(22, 128, 60, 0.24);
        }

        .contact-map a.contact-map-button:hover {
            background: #116530;
            color: #fff;
            box-shadow: 0 18px 42px rgba(22, 128, 60, 0.32);
        }

        .contact-map a.contact-map-button:focus-visible {
            outline: 2px solid #172033;
            outline-offset: 3px;
        }

        .contact-map-image {
            display: block;
            width: 100%;
            min-width: 0;
            height: clamp(170px, 19vw, 250px);
            object-fit: contain;
            object-position: center bottom;
            align-self: end;
        }

        .contact-map-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 0;
            padding-top: 14px;
            border-top: 1px solid rgba(17, 17, 17, 0.08);
            font-size: .9rem;
        }

        .contact-map-note i {
            color: #ff3b30;
            flex-shrink: 0;
        }

        @media (max-width: 575.98px) {
            .contact-map-top {
                grid-template-columns: minmax(0, 1fr);
            }

            .contact-map-image {
                width: min(100%, 240px);
                height: 200px;
                justify-self: center;
            }
        }

        @media (max-width: 991.98px) {

            .contact-quick-grid,
            .contact-main-grid {
                grid-template-columns: 1fr;
            }

            .contact-shell {
                margin-top: -22px;
            }
        }

        @media (max-width: 575.98px) {
            .contact-hero {
                min-height: 500px;
                align-items: center;
            }

            .contact-hero-inner {
                padding-bottom: 44px;
             
            }

            .contact-form {
                grid-template-columns: 1fr;
            }

            .contact-quick-card {
                min-height: 96px;
            }
        }
    </style>
@endpush

@section('content')
    <main class="contact-page">
        <section class="contact-hero">
            <div class="contact-hero-inner">
                <p class="contact-kicker">Contact SHABDD Travels</p>
                <h1 class="contact-title">Tell us where your next journey should begin.</h1>
                <p class="contact-copy">
                    Our travel specialists help with custom holidays, package questions, destination guidance, and
                    partnership enquiries across India and international routes.
                </p>
            </div>
        </section>

        <section class="contact-shell" aria-label="Contact options">
            <div class="contact-quick-grid">
                <div class="contact-quick-card">
                    <span class="contact-quick-icon"><i class="bi bi-telephone"></i></span>
                    <span>
                        <span class="contact-quick-label">Call support</span>
                        <span class="contact-phone-links">
                            <a class="contact-phone-link" href="tel:+917347673924" aria-label="Call +91 73476 73924">
                               
                                <span>+91 73476 73924</span>
                            </a>
                            <a class="contact-phone-link" href="tel:+919643305791" aria-label="Call +91 96433 05791">
                                
                                <span>+91 96433 05791</span>
                            </a>
                        </span>
                    </span>
                </div>
                <a href="mailto:shabddtravel@gmail.com" class="contact-quick-card">
                    <span class="contact-quick-icon"><i class="bi bi-envelope"></i></span>
                    <span>
                        <span class="contact-quick-label">Email us</span>
                        <span class="contact-quick-value">shabddtravel@gmail.com</span>
                    </span>
                </a>
                <div class="contact-quick-card">
                    <span class="contact-quick-icon contact-quick-icon--whatsapp"><i class="bi bi-whatsapp"></i></span>
                    <span>
                        <span class="contact-quick-label">WhatsApp</span>
                        <span class="contact-chat-links">
                            <a class="contact-chat-link" href="https://wa.me/917347673924"
                                aria-label="Chat on WhatsApp with 7347673924">
                              
                                <span>7347673924</span>
                            </a>
                            <a class="contact-chat-link" href="https://wa.me/919643305791"
                                aria-label="Chat on WhatsApp with 9643305791">
                                
                                <span>9643305791</span>
                            </a>
                        </span>
                    </span>
                </div>
            </div>

            <div class="contact-main-grid">
                <section class="contact-form-panel" aria-labelledby="contactFormTitle">
                    <p class="contact-section-kicker">Trip enquiry</p>
                    <h2 class="contact-section-title" id="contactFormTitle">Send your travel request</h2>
                    <p class="contact-section-text">
                        Share a few details and the team will get back with a suitable package plan. Fields marked * are required.
                    </p>

                    <form class="contact-form" action="mailto:shabddtravel@gmail.com" method="POST" enctype="text/plain">
                        <div class="contact-field">
                            <label for="contactName">Full name <span aria-hidden="true" class="text-danger">*</span></label>
                            <input id="contactName" name="name" type="text" placeholder="Your name" required>
                        </div>

                        <div class="contact-field">
                            <label for="contactPhone">Phone number <span aria-hidden="true" class="text-danger">*</span></label>
                            <input id="contactPhone" name="phone" type="tel" inputmode="tel" autocomplete="tel"
                                pattern="(?:[0-9]{10}|\+91[0-9]{10}|\+(?!91)[1-9][0-9]{7,14})"
                                placeholder="10 digits or +country code" title="Enter a 10-digit Indian number or an international number with country code"
                                aria-describedby="contactPhoneError" required>
                            <small id="contactPhoneError" class="text-danger" aria-live="polite" hidden></small>
                        </div>

                        <div class="contact-field">
                            <label for="contactEmail">Email</label>
                            <input id="contactEmail" name="email" type="email" placeholder="you@example.com">
                        </div>

                        <div class="contact-field">
                            <label for="contactInterest">Travel interest <span aria-hidden="true" class="text-danger">*</span></label>
                            <select id="contactInterest" name="interest" required>
                                <option value="">Select interest</option>
                                <option>Domestic tour</option>
                                <option>International tour</option>
                                <option>Honeymoon package</option>
                                <option>Family trip</option>
                                <option>Religious tour</option>
                                <option>Corporate tour</option>
                                <option>Agent or partnership enquiry</option>
                            </select>
                        </div>

                        <div class="contact-field contact-field-full">
                            <label for="contactMessage">Message</label>
                            @php
                                $enquiryQuery = request()->query();
                                $enquirySlug = $enquiryQuery['package'] ?? null;
                                $enquiryTitle = $enquiryQuery['package_title'] ?? null;
                                $enquiryMessage = '';

                                if (is_string($enquirySlug) && trim($enquirySlug) !== '' && strlen($enquirySlug) <= 1024) {
                                    $enquiryTitle = is_string($enquiryTitle) && trim($enquiryTitle) !== '' && strlen($enquiryTitle) <= 1024
                                        ? trim($enquiryTitle) : trim($enquirySlug);
                                    $enquiryMessage = 'I am interested in the package: ' . $enquiryTitle . ' (' . trim($enquirySlug) . ').';
                                } elseif (is_string($enquiryQuery['offer_destination'] ?? null) && is_string($enquiryQuery['offer'] ?? null)) {
                                    $offerDestination = trim($enquiryQuery['offer_destination']);
                                    $offerName = trim($enquiryQuery['offer']);

                                    if ($offerDestination !== '' && $offerName !== '' && strlen($offerDestination) <= 1024 && strlen($offerName) <= 1024) {
                                        $enquiryMessage = 'I would like to enquire about the offer: ' . $offerName . ' (destination: ' . $offerDestination . ').';
                                    }
                                }
                            @endphp
                            <textarea id="contactMessage" name="message"
                                placeholder="Destination, dates, budget, travellers, and anything else we should know">{{ $enquiryMessage }}</textarea>
                        </div>

                        <button class="contact-submit"  type="submit">
                            <i class="bi bi-send"></i>
                            Send enquiry
                        </button>
                    </form>
                </section>

                <aside class="contact-info-panel" aria-label="Contact details">
                    <p class="contact-section-kicker">Office details</p>
                    <h2 class="contact-section-title">Plan with a specialist</h2>
                    <p class="contact-section-text">
                        Reach the SHABDD Travels team for itinerary support, booking help, and custom package planning.
                    </p>

                    <div class="contact-info-list">
                        <div class="contact-info-item">
                            <span class="contact-info-icon"><i class="bi bi-clock"></i></span>
                            <div>
                                <p class="contact-info-title">Working hours</p>
                                <p class="contact-info-copy">Monday to Saturday, 10:00 AM - 7:00 PM</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <span class="contact-info-icon"><i class="bi bi-geo-alt"></i></span>
                            <div>
                                <p class="contact-info-title">Service area</p>
                                <p class="contact-info-copy">India tours, international holidays, group departures, and
                                    curated custom trips.</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <span class="contact-info-icon"><i class="bi bi-envelope-paper"></i></span>
                            <div>
                                <p class="contact-info-title">Support mailbox</p>
                                <p class="contact-info-copy"><a
                                        href="mailto:shabddtravel@gmail.com">shabddtravel@gmail.com</a></p>
                            </div>
                        </div>
                    </div>

                    <div class="contact-map">
                        <div class="contact-map-top">
                            <p class="contact-map-copy">
                                <strong><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Ghaziabad Office</strong>
                                <span>H.No. 232, Gali No. 14, Gulab Vatika, Loni, Ghaziabad, Uttar Pradesh 201102</span>
                            </p>
                            <img class="contact-map-image" src="{{ asset('images/indian-traveller.png') }}" alt="" loading="lazy" width="240" height="250">
                        </div>
                        <a class="contact-map-button" href="https://www.google.com/maps/search/?api=1&amp;query=232%20Gali%2014%20Gulab%20Vatika%20Loni%20Ghaziabad%20201102" target="_blank" rel="noopener noreferrer"><i class="bi bi-geo-alt" aria-hidden="true"></i> View on Google Maps <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                        <p class="contact-map-note"><i class="bi bi-airplane" aria-hidden="true"></i><span>Send the destination, travel month, number of travellers, and preferred budget.</span></p>
                    </div>
                </aside>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const phone = document.getElementById('contactPhone');
            const error = document.getElementById('contactPhoneError');
            if (!phone || !error) return;

            function validatePhone() {
                // Only normalize common phone formatting; never silently remove letters.
                if (/^[+0-9() \t\u00a0-]*$/.test(phone.value)) {
                    const normalized = phone.value.replace(/[() \t\u00a0-]/g, '');
                    if (phone.value !== normalized) phone.value = normalized;
                }
                phone.setCustomValidity('');
                let message = '';
                if (phone.validity.valueMissing) {
                    message = 'Please enter your phone number.';
                } else if (phone.validity.patternMismatch) {
                    message = 'Enter 10 digits for India (with optional +91), or + followed by 8–15 digits for an international number.';
                }
                phone.setCustomValidity(message);
                phone.setAttribute('aria-invalid', message ? 'true' : 'false');
                error.textContent = message;
                error.hidden = !message;
            }

            phone.addEventListener('input', validatePhone);
            phone.addEventListener('blur', validatePhone);
            phone.addEventListener('invalid', validatePhone);
            // Handle restored or autofilled values before a valid form is submitted.
            phone.form.addEventListener('submit', function (event) {
                validatePhone();
                if (!phone.validity.valid) {
                    event.preventDefault();
                    phone.reportValidity();
                }
            });
        });
    </script>
@endpush
