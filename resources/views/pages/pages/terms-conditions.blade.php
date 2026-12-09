@extends('layouts.app')

@section('title', 'Terms & Conditions - Bismillah Computer & Technology')
@section('description', 'The terms and conditions for using Bismillah Computer & Technology’s website and services, including payments, domains, acceptable use, backups and liability.')

@section('content')

    @include('partials.page-hero', ['pageTitle' => 'Terms & Conditions', 'eyebrow' => 'Legal'])

    <section class="py-20 bg-white">
        <div class="max-w-365 mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-[300px_1fr] gap-12 items-start">
            {{-- Table of contents --}}
            <aside class="hidden lg:block lg:sticky lg:top-28 bg-brand-light-bg rounded-2xl p-6">
                <h2 class="font-bold text-heading mb-4">On this page</h2>
                <ul class="space-y-2 text-sm">
                    @foreach ([
            'acceptance' => '1. Acceptance of Terms',
            'accounts' => '2. Eligibility and Accounts',
            'payments' => '3. Orders, Payments and Billing',
            'domains' => '4. Domain Registration and Renewal',
            'refunds' => '5. Refunds',
            'acceptable-use' => '6. Acceptable Use',
            'resources' => '7. Resource Usage',
            'suspension' => '8. Suspension and Termination',
            'backups' => '9. Backups and Data Responsibility',
            'ip' => '10. Intellectual Property',
            'availability' => '11. Service Availability',
            'support' => '12. Support and Communication',
            'liability' => '13. Limitation of Liability',
            'indemnity' => '14. Indemnification',
            'force-majeure' => '15. Force Majeure',
            'changes' => '16. Changes to These Terms',
            'law' => '17. Governing Law and Disputes',
            'contact' => '18. Contact Information',
        ] as $anchor => $label)
                        <li><a href="#{{ $anchor }}"
                                class="text-body-muted hover:text-brand-blue transition-colors">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </aside>

            {{-- Terms content --}}
            <div class="min-w-0 space-y-10 text-body-muted leading-relaxed">
                <p class="text-sm font-medium text-body-muted">Last updated: 9 December 2026</p>

                {{-- 1 --}}
                <div id="acceptance" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">1. Acceptance of Terms</h2>
                    <p>These Terms &amp; Conditions (“Terms”) govern the use of the website <a href="{{ url('/') }}"
                            class="text-brand-blue font-semibold hover:underline">bct.com.bd</a> and the services
                        offered by Bismillah Computer &amp; Technology (“BCT”, “we”, “us”, “our”) to customers (“you”,
                        “your”), including IT managed services, telecommunications, internet, cloud, web and software,
                        domain and hosting, and cyber security services (together, the “Services”).</p>
                    <p class="mt-3">By accessing this website, creating an account, placing an order or using our
                        Services, you agree to be bound by these Terms and by our <a
                            href="{{ route('pages.privacy-policy') }}"
                            class="text-brand-blue font-semibold hover:underline">Privacy Policy</a> and <a
                            href="{{ route('pages.refund-policy') }}"
                            class="text-brand-blue font-semibold hover:underline">Refund Policy</a>. If you do not agree
                        with these Terms, please do not use our website or Services.</p>
                    <p class="mt-3">In these Terms, “Client”, “You” and “Your” refer to the person or business using our
                        website or Services, and “Company”, “Ourselves”, “We”, “Our” and “Us” refer to BCT. Singular,
                        plural, capitalization and gender variants are interchangeable and refer to the same.</p>
                </div>

                {{-- 2 --}}
                <div id="accounts" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">2. Eligibility and Accounts</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>You must be at least 18 years old and legally capable of entering into a binding agreement
                            to create an account and use the Services.</li>
                        <li>You must provide accurate, complete and verifiable information during registration, and
                            keep it up to date. Accounts registered with false names, addresses or contact details may
                            be suspended or terminated without notice.</li>
                        <li>You are responsible for keeping your login credentials secure. BCT is not liable for any
                            loss resulting from a compromised password.</li>
                        <li>One person or business may not create multiple accounts to exploit promotions, discounts
                            or abuse policies.</li>
                        <li>Where required, you must complete identity verification (KYC) within the time we request.
                            Services may be suspended if KYC information is not provided.</li>
                    </ul>
                </div>

                {{-- 3 --}}
                <div id="payments" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">3. Orders, Payments and Billing</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>All prices are shown in Bangladeshi Taka (BDT) unless stated otherwise, and must be paid in
                            advance. Accepted payment methods include bKash, Nagad, Rocket, bank transfer, and cards or
                            other methods supported by our payment gateways.</li>
                        <li>Payments are processed by appointed payment gateways. We receive limited transaction details
                            and do not store your full card information.</li>
                        <li>The price at the time of purchase will remain valid until the delivery date. Later price
                            increases will not affect your order, and later price decreases will not result in a
                            refund of the difference.</li>
                        <li>Once you place an order and complete payment, services are activated electronically, and
                            you may not cancel the order. All orders are delivered electronically.
                        </li>
                        <li>Payment gateway fees and other payment-related charges are borne by you.</li>
                        <li>Invoices must be paid by the due date. Overdue services may be suspended, and late fees may
                            apply. We do not activate new orders for customers with a negative or insufficient
                            balance.</li>
                        <li>Initiating a chargeback without contacting us first may result in account suspension or
                            permanent termination.</li>
                        <li>We reserve the right to modify prices, plans and these Terms at any time. Changes affecting
                            existing services will be communicated as described in <a href="#changes"
                                class="text-brand-blue font-semibold hover:underline">section 16</a>.</li>
                    </ul>
                </div>

                {{-- 4 --}}
                <div id="domains" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">4. Domain Registration and Renewal
                    </h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>Domain registration and renewal are subject to ICANN policies and the rules of the
                            relevant registry (for example .com, .net, .org and .bd).</li>
                        <li>Domains are the property of the registered owner (the client). You must keep your WHOIS
                            contact information accurate and current.</li>
                        <li>Renewal reminders are sent as a courtesy only. They are not guaranteed, and failure to
                            receive one does not exempt you from renewing on time. You are solely responsible for
                            monitoring expiry dates and renewing your domains.</li>
                        <li>A domain that is not renewed may enter a grace period, then a redemption period (with
                            additional recovery fees), and may finally be deleted and released for registration by
                            anyone. BCT is not responsible or liable for any loss arising from an expired, suspended,
                            deleted or lost domain.</li>
                        <li>Any registry or renewal issue must be reported to us immediately and no later than 30 days
                            from the scheduled renewal date. Reports made after this window may not be processed due to
                            registry timelines outside our control.</li>
                        <li>Domain transfers are subject to registry rules, including transfer locks and authorization
                            codes. BCT is not responsible for failed transfers caused by locks, unpaid invoices,
                            incorrect authorization codes or client errors.</li>
                        <li>Domain registrations, transfers and renewals are non-refundable.</li>
                    </ul>
                </div>

                {{-- 5 --}}
                <div id="refunds" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">5. Refunds</h2>
                    <p>Refunds are governed by our <a href="{{ route('pages.refund-policy') }}"
                            class="text-brand-blue font-semibold hover:underline">Refund Policy</a>, which forms part of
                        these Terms. Eligible shared hosting purchases may qualify for a 30-day money-back guarantee.
                        Domains, SSL certificates, licenses, setup fees and renewal payments are non-refundable. Refunds
                        will not be provided where the account was suspended or terminated for misuse or a violation of
                        these Terms.</p>
                </div>

                {{-- 6 --}}
                <div id="acceptable-use" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">6. Acceptable Use</h2>
                    <h3 class="text-lg font-bold text-heading mt-6 mb-2">Prohibited content</h3>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>Adult content, pornography, escort services, or sexually explicit material.</li>
                        <li>Child exploitation or abuse material.</li>
                        <li>Betting, gambling, lottery or casino websites of any kind, whether or not they have
                            government approval.</li>
                        <li>Political propaganda against the state, terrorism-related content, or hateful content.</li>
                        <li>Piracy, warez, or the distribution of nulled or cracked software.</li>
                        <li>Fake bank or mobile financial service login pages, phishing, or fraud.</li>
                        <li>Drugs, alcohol, weapons, or arms sales in violation of Bangladeshi law.</li>
                    </ul>
                    <h3 class="text-lg font-bold text-heading mt-6 mb-2">Prohibited activities</h3>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>Spamming (email, SMS or WhatsApp), or sending bulk or unsolicited messages.</li>
                        <li>Hosting malware, botnets or backdoors.</li>
                        <li>Sending DDoS attacks or using our Services as attack infrastructure.</li>
                        <li>Unauthorized cryptocurrency mining.</li>
                        <li>Using hosting for “storage only” purposes, such as file-sharing, movie hosting or backup
                            archives unrelated to your website.</li>
                        <li>Hosting proxy servers, or attempting to breach the security of any system or account that
                            does not belong to you.</li>
                    </ul>
                    <h3 class="text-lg font-bold text-heading mt-6 mb-2">Conduct</h3>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>You must not harass or abuse BCT staff through support tickets, phone, WhatsApp or social
                            media. Abusive language, threats or defamation may lead to immediate termination.</li>
                        <li>You are responsible for all activity on your account and for ensuring that your use of the
                            Services complies with all applicable laws.</li>
                    </ul>
                </div>

                {{-- 7 --}}
                <div id="resources" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">7. Resource Usage</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>Hosting resources (CPU, RAM, bandwidth, inodes, email) are shared. Excessive usage that
                            disrupts other users may result in limits, suspension or a request to upgrade.</li>
                        <li>“Unlimited” hosting is subject to fair usage and is not intended for file-sharing sites,
                            video streaming libraries or backup archives.</li>
                        <li>Bulk email sending is forbidden unless approved in advance, and only for businesses with
                            opt-in subscribers.</li>
                        <li>You are liable for any damage caused to BCT or other customers by spamming or other abuse,
                            and BCT reserves the right to pursue legal action to recover such damages.</li>
                    </ul>
                </div>

                {{-- 8 --}}
                <div id="suspension" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">8. Suspension and Termination</h2>
                    <p class="mb-3">BCT reserves the right to suspend or terminate your Services if:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>Payment is not received after the due date.</li>
                        <li>You violate these Terms or our acceptable use rules.</li>
                        <li>Your account is used for illegal or harmful purposes, including malware, phishing, spam,
                            copyright infringement, adult content or betting.</li>
                        <li>Resource usage impacts other customers or server performance.</li>
                        <li>KYC information is not provided when requested, or the information you provided is false or
                            misleading.</li>
                    </ul>
                    <p class="mt-3">Suspended accounts cannot be reactivated until all outstanding bills are paid and
                        the cause of the suspension is resolved. Terminated accounts lose all stored data permanently,
                        and BCT is not responsible for data recovery after termination. No refund will be provided for
                        accounts terminated for misuse or abuse.</p>
                </div>

                {{-- 9 --}}
                <div id="backups" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">9. Backups and Data Responsibility
                    </h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>BCT may provide automated backups on a best-effort basis, depending on your plan, but we do
                            not guarantee the availability, integrity or completeness of backups.</li>
                        <li>You are solely responsible for maintaining your own backups of all files, databases, emails
                            and content. This is especially important for critical or high-value websites.</li>
                        <li>BCT is not liable for data loss caused by hacking, accidental deletion, software
                            corruption, hardware failure or any other cause.</li>
                        <li>You must keep your CMS and applications (for example WordPress) updated and secured with
                            strong passwords and security best practices.</li>
                    </ul>
                </div>

                {{-- 10 --}}
                <div id="ip" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">10. Intellectual Property</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>The BCT name, logo, website design, software, documentation and related materials are the
                            exclusive property of BCT and its licensors. You may not copy, reproduce, modify, distribute
                            or create derivative works from BCT materials without prior written consent.</li>
                        <li>You retain full ownership of the content, data and materials you upload to or create on our
                            servers. By using the Services, you grant BCT a limited, non-exclusive license to host,
                            store, transmit and display your content solely for the purpose of providing the Services.
                            This license ends when your content is deleted or your account is closed.</li>
                        <li>You represent that you have all necessary rights to the content you upload and that it does
                            not infringe any third-party intellectual property rights.</li>
                    </ul>
                </div>

                {{-- 11 --}}
                <div id="availability" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">11. Service Availability</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>We target 99.9% monthly uptime for hosting services. This does not include scheduled or
                            emergency maintenance, force majeure events, network failures outside our control, or
                            outages caused by you.</li>
                        <li>SLA credits (account credit) may be provided if uptime falls below the target, excluding
                            the events above. Credits are applied as account balance and are not refundable as cash.
                            Claims must be submitted within 30 days of the incident.</li>
                        <li>Planned maintenance will be notified in advance where possible.</li>
                    </ul>
                </div>

                {{-- 12 --}}
                <div id="support" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">12. Support and Communication</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>Email is our primary and official method of communication for invoices, renewal notices,
                            suspension notices and account updates. You are responsible for keeping your registered
                            email active and for reading messages sent to it, including spam folders.</li>
                        <li>Support is provided by phone, email, live chat and WhatsApp. Support does not include
                            coding, fixing client-side errors, or custom third-party software development.</li>
                        <li>Failure to receive or read an email does not relieve you of payment deadlines or other
                            obligations under these Terms.</li>
                    </ul>
                </div>

                {{-- 13 --}}
                <div id="liability" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">13. Limitation of Liability</h2>
                    <p class="mb-3">To the maximum extent permitted by law, BCT is not liable for:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>Any indirect, incidental, consequential, special, or punitive damages, including lost
                            profits, lost sales, lost data, lost advertising spend or development costs.</li>
                        <li>Financial losses due to downtime, hacking, misconfiguration, or third-party software
                            vulnerabilities.</li>
                        <li>Content hosted by clients or their use of the Services for illegal purposes.</li>
                        <li>Loss of domains, data or files resulting from expiry, transfers, termination or client
                            negligence.</li>
                    </ul>
                    <p class="mt-3">BCT’s total aggregate liability for any claim arising out of or related to the
                        Services shall not exceed the total fees paid by you for the affected service during the 3
                        months immediately preceding the event giving rise to the claim. The Services are provided on
                        an “as is” and “as available” basis, without warranties of any kind to the fullest extent
                        permitted by law.</p>
                </div>

                {{-- 14 --}}
                <div id="indemnity" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">14. Indemnification</h2>
                    <p>You agree to indemnify, defend and hold harmless BCT, its officers, employees, agents and
                        affiliates from any claims, losses, liabilities, damages, costs and expenses (including
                        reasonable legal fees) arising from your use of the Services, the content you host or
                        transmit, your violation of these Terms, or your infringement of any third-party rights.</p>
                </div>

                {{-- 15 --}}
                <div id="force-majeure" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">15. Force Majeure</h2>
                    <p>BCT is not liable for any failure or delay caused by circumstances beyond our reasonable
                        control, including acts of God, natural disasters, pandemics, power outages, network failures,
                        DDoS attacks, government actions, civil unrest, or failures of third-party providers. We will
                        make reasonable efforts to resume service as soon as practicable.</p>
                </div>

                {{-- 16 --}}
                <div id="changes" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">16. Changes to These Terms</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>We may modify, update or replace these Terms at any time. Material changes will be
                            communicated by email, website announcement or dashboard notification at least 15 days
                            before they take effect where practicable.</li>
                        <li>Continued use of the Services after the new Terms take effect constitutes acceptance. If
                            you do not agree, you must stop using the Services before the effective date.</li>
                        <li>Non-material changes (formatting, clarifications) may be made without prior notice. The
                            current version is always available on this page.</li>
                    </ul>
                </div>

                {{-- 17 --}}
                <div id="law" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">17. Governing Law and Disputes</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>These Terms are governed by the laws of Bangladesh.</li>
                        <li>Before filing any legal claim, both parties agree to attempt informal resolution through
                            direct communication for at least 30 days. If that fails, the parties may try mediation
                            before going to court.</li>
                        <li>Any dispute is subject to the exclusive jurisdiction of the courts of Dhaka, Bangladesh.</li>
                        <li>BCT reserves the right to cooperate with legal authorities in cases of misuse or criminal
                            activity.</li>
                    </ul>
                </div>

                {{-- 18 --}}
                <div id="contact" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">18. Contact Information</h2>
                    <p class="mb-3">For questions about these Terms, contact us:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong class="text-heading">Email:</strong> <a href="mailto:contact@bct.com.bd"
                                class="text-brand-blue font-semibold hover:underline">contact@bct.com.bd</a></li>
                        <li><strong class="text-heading">Phone:</strong> <a href="tel:+8801972721388"
                                class="text-brand-blue font-semibold hover:underline">+880 1972-721388</a>, <a
                                href="tel:+8809666777100"
                                class="text-brand-blue font-semibold hover:underline">+880 9666-777100</a></li>
                        <li><strong class="text-heading">Head Office:</strong> House# 86, Road# Lake Drive, Sector#7,
                            Uttara, Dhaka, Bangladesh</li>
                        <li><strong class="text-heading">Branch Office:</strong> House#6, Road# Shera Bangal Avenue,
                            Block#B, Dolipara Uttara Dhaka-1230</li>
                    </ul>
                </div>

                {{-- Related policies --}}
                <div class="border-t border-slate-200 pt-8">
                    <h2 class="text-lg font-bold text-heading mb-4">Related policies</h2>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('pages.privacy-policy') }}"
                            class="inline-flex items-center gap-2 bg-brand-light-bg hover:bg-brand-blue hover:text-white text-heading font-semibold rounded-full px-5 py-2.5 transition-colors">Privacy
                            Policy</a>
                        <a href="{{ route('pages.refund-policy') }}"
                            class="inline-flex items-center gap-2 bg-brand-light-bg hover:bg-brand-blue hover:text-white text-heading font-semibold rounded-full px-5 py-2.5 transition-colors">Refund
                            Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
