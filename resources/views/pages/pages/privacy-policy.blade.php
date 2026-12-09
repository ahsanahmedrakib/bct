@extends('layouts.app')

@section('title', 'Privacy Policy - Bismillah Computer & Technology')
@section('description', 'How Bismillah Computer & Technology collects, uses, shares and protects your personal information when you visit our website or use our services.')

@section('content')

    @include('partials.page-hero', ['pageTitle' => 'Privacy Policy', 'eyebrow' => 'Legal'])

    <section class="py-20 bg-white">
        <div class="max-w-365 mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-[300px_1fr] gap-12 items-start">
            {{-- Table of contents --}}
            <aside class="hidden lg:block lg:sticky lg:top-28 bg-brand-light-bg rounded-2xl p-6">
                <h2 class="font-bold text-heading mb-4">On this page</h2>
                <ul class="space-y-2 text-sm">
                    @foreach ([
            'information-we-collect' => '1. Information We Collect',
            'how-we-use' => '2. How We Use Your Information',
            'cookies' => '3. Cookies and Similar Technologies',
            'sharing' => '4. Sharing Your Information',
            'hosted-data' => '5. Data Hosted on Our Servers',
            'retention' => '6. Data Retention',
            'security' => '7. Data Security',
            'rights' => '8. Your Rights and Choices',
            'children' => '9. Children’s Privacy',
            'third-party' => '10. Third-Party Websites',
            'changes' => '11. Changes to This Policy',
            'contact' => '12. Contact Us',
        ] as $anchor => $label)
                        <li><a href="#{{ $anchor }}"
                                class="text-body-muted hover:text-brand-blue transition-colors">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </aside>

            {{-- Policy content --}}
            <div class="min-w-0 space-y-10 text-body-muted leading-relaxed">
                <p class="text-sm font-medium text-body-muted">Last updated: 9 December 2026</p>

                <div class="space-y-4">
                    <p>Bismillah Computer &amp; Technology (“BCT”, “we”, “our”, or “us”) respects your privacy. This
                        Privacy Policy explains how we collect, use, share and protect personal information when you
                        visit our website at <a href="{{ url('/') }}"
                            class="text-brand-blue font-semibold hover:underline">bct.com.bd</a>, contact us, or use our
                        IT managed services, telecommunications, internet, cloud, web and software, domain and hosting,
                        and cyber security services (together, the “Services”).</p>
                    <p>This policy should be read together with our <a href="{{ route('pages.terms-conditions') }}"
                            class="text-brand-blue font-semibold hover:underline">Terms &amp; Conditions</a> and <a
                            href="{{ route('pages.refund-policy') }}"
                            class="text-brand-blue font-semibold hover:underline">Refund Policy</a>. By using our website
                        or Services, you agree to the collection and use of information as described in this policy.</p>
                </div>

                {{-- 1 --}}
                <div id="information-we-collect" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">1. Information We Collect</h2>
                    <h3 class="text-lg font-bold text-heading mt-6 mb-2">A. Information you give us</h3>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong class="text-heading">Account and order details:</strong> when you register or place an
                            order, we collect your name, email address, phone number, postal address, company name (if
                            any) and the details of the services you order.</li>
                        <li><strong class="text-heading">Identity verification (KYC):</strong> where required by our Terms
                            &amp; Conditions or by law, we collect the information and documents needed to verify your
                            identity.</li>
                        <li><strong class="text-heading">Domain registration details:</strong> when you register or
                            transfer a domain, we collect the registrant, administrative and technical contact details
                            required by the domain registry.</li>
                        <li><strong class="text-heading">Payment information:</strong> payments are processed by our
                            payment gateway partners. We receive confirmation of your payment and limited transaction
                            details (such as the amount, date and transaction number). We do not store your full card
                            details on our servers.</li>
                        <li><strong class="text-heading">Messages to us:</strong> when you use our contact form, open a
                            support ticket, call us, email us or message us on WhatsApp, we keep a record of that
                            conversation and the details you choose to share.</li>
                    </ul>

                    <h3 class="text-lg font-bold text-heading mt-6 mb-2">B. Information collected automatically</h3>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong class="text-heading">Server logs:</strong> like most websites, our web servers
                            automatically record technical information for each visit, such as your IP address, browser
                            type, the pages you request, the referring page, and the date and time of the request.</li>
                        <li><strong class="text-heading">Service usage:</strong> for the Services you use, our systems
                            record technical data such as resource usage (CPU, memory, disk and bandwidth), login
                            activity and security events, so that we can operate the Services and enforce our resource
                            and abuse policies.</li>
                        <li><strong class="text-heading">Analytics and advertising data:</strong> our public website uses
                            tools from Google and Meta that collect information about your visit, such as your IP
                            address, device and browser, the pages you view, how you arrived, and actions such as clicks,
                            scrolling and form use. See <a href="#cookies"
                                class="text-brand-blue font-semibold hover:underline">section 3</a>.</li>
                        <li><strong class="text-heading">Live chat:</strong> if you use the chat on our website, we receive
                            the messages and any details you send there.</li>
                    </ul>
                </div>

                {{-- 2 --}}
                <div id="how-we-use" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">2. How We Use Your Information</h2>
                    <p class="mb-3">We use personal information for the following purposes:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>To create and manage your account, and to provide, renew and support the Services you order.
                        </li>
                        <li>To process payments, issue invoices and keep accounting records.</li>
                        <li>To register, renew and transfer domain names on your behalf.</li>
                        <li>To verify your identity and prevent fraud, abuse, spam and other illegal activity.</li>
                        <li>To answer your questions and support requests.</li>
                        <li>To send you service-related messages, such as invoices, payment and renewal reminders,
                            suspension notices, security alerts and important updates.</li>
                        <li>To keep our website, servers and network secure, and to monitor and improve their
                            performance.</li>
                        <li>To understand how visitors use our website, and to measure and improve our marketing and
                            advertising, including on Google and Meta services.</li>
                        <li>To comply with our legal obligations and to respond to lawful requests from authorities.</li>
                    </ul>
                    <p class="mt-3">We do not sell your personal information. The analytics and advertising tools we use
                        are described in <a href="#cookies"
                            class="text-brand-blue font-semibold hover:underline">section 3</a>.</p>
                </div>

                {{-- 3 --}}
                <div id="cookies" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">3. Cookies and Similar Technologies
                    </h2>
                    <p class="mb-3">Our public website uses cookies and similar technologies, including analytics and
                        advertising tools from other companies.</p>

                    <h3 class="text-lg font-bold text-heading mt-6 mb-2">A. Analytics and advertising</h3>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong class="text-heading">Google Analytics:</strong> helps us understand how visitors find
                            and use our website. It uses cookies and similar technologies, and can automatically measure
                            actions such as page views, scrolling, outbound clicks, downloads and form use.</li>
                        <li><strong class="text-heading">Meta Pixel:</strong> helps us measure and improve our advertising
                            on Facebook and Instagram, and may be used to show ads to people who have visited our
                            website. Meta uses cookies and similar technologies, and may connect this information to
                            your Meta account.</li>
                        <li><strong class="text-heading">Information entered in forms:</strong> these tools may collect
                            information you enter into forms on our website, such as your email address or phone number,
                            for measurement and advertising.</li>
                    </ul>
                    <p class="mt-3">Google and Meta handle this information under their own terms and privacy policies:
                        see the <a href="https://policies.google.com/privacy" target="_blank"
                            rel="noopener noreferrer" class="text-brand-blue font-semibold hover:underline">Google Privacy
                            Policy</a> and the <a href="https://www.facebook.com/privacy/policy" target="_blank"
                            rel="noopener noreferrer" class="text-brand-blue font-semibold hover:underline">Meta Privacy
                            Policy</a>. They may process it outside Bangladesh.</p>

                    <h3 class="text-lg font-bold text-heading mt-6 mb-2">B. Needed for the website to work</h3>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong class="text-heading">Session cookies:</strong> keep forms secure and limit how many
                            messages can be sent in a short time. They are deleted when you close your browser.</li>
                        <li><strong class="text-heading">Preference storage:</strong> your browser’s local storage may
                            remember choices such as dismissed banners or prompts. This information never leaves your
                            device.</li>
                        <li><strong class="text-heading">Live chat:</strong> the chat widget may store information in
                            your browser so that your conversation can continue.</li>
                        <li><strong class="text-heading">Admin area cookies:</strong> cookies that are necessary to keep
                            staff signed in and to protect the admin account.</li>
                    </ul>

                    <h3 class="text-lg font-bold text-heading mt-6 mb-2">C. Your choices</h3>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>You can block or delete cookies in your browser settings, but parts of the website may then
                            stop working correctly.</li>
                        <li>You can opt out of Google Analytics with the <a
                                href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener noreferrer"
                                class="text-brand-blue font-semibold hover:underline">Google Analytics opt-out add-on</a>,
                            and manage Google ads in your <a href="https://adssettings.google.com" target="_blank"
                                rel="noopener noreferrer" class="text-brand-blue font-semibold hover:underline">Google ad
                                settings</a>.</li>
                        <li>You can manage the ads you see from Meta in your <a
                                href="https://www.facebook.com/adpreferences" target="_blank" rel="noopener noreferrer"
                                class="text-brand-blue font-semibold hover:underline">Meta ad preferences</a>.</li>
                    </ul>
                </div>

                {{-- 4 --}}
                <div id="sharing" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">4. Sharing Your Information</h2>
                    <p class="mb-3">We share personal information with:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong class="text-heading">Domain registries and registrars:</strong> to register and
                            manage your domains, we must pass your contact details to the relevant registry. Some
                            registries publish certain registration details in public WHOIS databases, according to
                            their own rules.</li>
                        <li><strong class="text-heading">Payment gateways and banks:</strong> to process your payments and
                            refunds.</li>
                        <li><strong class="text-heading">Software and license providers:</strong> when you buy a license,
                            we share the details the provider needs to issue and manage it.</li>
                        <li><strong class="text-heading">Analytics and advertising providers:</strong> Google and Meta
                            receive information through the tools described in <a href="#cookies"
                                class="text-brand-blue font-semibold hover:underline">section 3</a>.</li>
                        <li><strong class="text-heading">Communication providers:</strong> we use email providers to
                            deliver our messages, and the WhatsApp Business Platform provided by Meta to send and receive
                            WhatsApp messages.</li>
                        <li><strong class="text-heading">Authorities:</strong> when required by the laws of Bangladesh, a
                            court order or another lawful request, or when necessary to investigate fraud, abuse or
                            security incidents, or to protect the rights and safety of BCT, our customers or others.</li>
                        <li><strong class="text-heading">A successor business:</strong> if BCT is involved in a merger,
                            acquisition or sale of assets, customer information may be transferred as part of that
                            transaction, subject to this policy.</li>
                    </ul>
                    <p class="mt-3">Except for Google and Meta, which handle information under their own terms as
                        described in <a href="#cookies"
                            class="text-brand-blue font-semibold hover:underline">section 3</a>, the companies we share
                        information with may use it only for the purpose it was shared for. We never sell your personal
                        data.</p>
                </div>

                {{-- 5 --}}
                <div id="hosted-data" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">5. Data Hosted on Our Servers</h2>
                    <p>The websites, files, emails, databases and other content you store on our hosting, cloud or
                        managed IT Services belong to you. We do not access, use or disclose that content, except when
                        needed to provide technical support you request, to keep our servers secure (for example malware
                        scanning and spam filtering), to investigate a violation of our <a
                            href="{{ route('pages.terms-conditions') }}"
                            class="text-brand-blue font-semibold hover:underline">Terms &amp; Conditions</a>, or when
                        required by law.</p>
                    <p class="mt-3">If your website collects personal information from your own visitors or customers,
                        you are responsible for that information and for publishing your own privacy policy. You remain
                        responsible for keeping your own copies of your data, as described in our Terms &amp; Conditions.
                    </p>
                </div>

                {{-- 6 --}}
                <div id="retention" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">6. Data Retention</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>We keep account, billing and service records for as long as your account is active, and
                            afterwards for as long as needed for accounting, tax, legal and dispute-resolution purposes.
                        </li>
                        <li>Contact form messages, support tickets and other correspondence are kept as long as needed
                            to handle your request and keep a record of our support.</li>
                        <li>Server logs are kept for a limited time for security and troubleshooting, and are then
                            deleted.</li>
                        <li>Analytics and advertising data held by Google and Meta is kept according to their own
                            policies and the settings of our accounts with them.</li>
                        <li>Website data stored on our servers is deleted after your service is terminated, as described
                            in our Terms &amp; Conditions.</li>
                    </ul>
                </div>

                {{-- 7 --}}
                <div id="security" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">7. Data Security</h2>
                    <p class="mb-3">We use reasonable technical and organizational measures to protect your information,
                        including:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>Encrypted HTTPS connections on our website.</li>
                        <li>Firewalls, malware scanning and monitoring on our servers.</li>
                        <li>Access to personal information limited to staff who need it for their work.</li>
                    </ul>
                    <p class="mt-3">No method of storage or transmission over the Internet is completely secure, so we
                        cannot guarantee absolute security. Please keep your passwords private, use a strong unique
                        password, and tell us immediately if you notice any unauthorized use of your account.</p>
                </div>

                {{-- 8 --}}
                <div id="rights" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">8. Your Rights and Choices</h2>
                    <p class="mb-3">Subject to applicable law, you may:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>Ask for a copy of the personal information we hold about you.</li>
                        <li>Correct or update your information. Most account details can be updated directly.</li>
                        <li>Ask us to delete your personal information, where we are not required to keep it for legal,
                            accounting or security reasons.</li>
                        <li>Close your account by cancelling your services, as described in our Terms &amp; Conditions.
                        </li>
                        <li>Limit analytics, advertising and other optional tools using the choices in <a
                                href="#cookies" class="text-brand-blue font-semibold hover:underline">section 3</a>.</li>
                    </ul>
                    <p class="mt-3">To make a request, email us at <a href="mailto:contact@bct.com.bd"
                            class="text-brand-blue font-semibold hover:underline">contact@bct.com.bd</a> or call our
                        support line. We may ask you to confirm your identity before acting on your request.
                        Service-related messages (such as invoices and suspension notices) are part of providing the
                        Services and cannot be turned off while your services are active.</p>
                </div>

                {{-- 9 --}}
                <div id="children" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">9. Children’s Privacy</h2>
                    <p>Our Services are intended for adults and businesses. We do not knowingly collect personal
                        information from children under 18. If you believe a child has given us personal information,
                        please contact us and we will delete it.</p>
                </div>

                {{-- 10 --}}
                <div id="third-party" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">10. Third-Party Websites</h2>
                    <p>Our website contains links to other websites, such as Google Maps for our office locations and
                        the websites of software providers. We are not responsible for the privacy practices of those
                        websites. Please read their privacy policies before giving them any personal information.</p>
                </div>

                {{-- 11 --}}
                <div id="changes" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">11. Changes to This Policy</h2>
                    <p>We may update this Privacy Policy from time to time. The “Last updated” date at the top of this
                        page shows when it was last changed. If we make significant changes, we will let you know by
                        email or through a notice on our website. Continuing to use our website or Services after a
                        change means you accept the updated policy.</p>
                </div>

                {{-- 12 --}}
                <div id="contact" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">12. Contact Us</h2>
                    <p class="mb-3">If you have any questions about this Privacy Policy or how we handle your
                        information, please contact us:</p>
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
                        <a href="{{ route('pages.terms-conditions') }}"
                            class="inline-flex items-center gap-2 bg-brand-light-bg hover:bg-brand-blue hover:text-white text-heading font-semibold rounded-full px-5 py-2.5 transition-colors">Terms
                            &amp; Conditions</a>
                        <a href="{{ route('pages.refund-policy') }}"
                            class="inline-flex items-center gap-2 bg-brand-light-bg hover:bg-brand-blue hover:text-white text-heading font-semibold rounded-full px-5 py-2.5 transition-colors">Refund
                            Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
