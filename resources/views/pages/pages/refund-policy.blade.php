@extends('layouts.app')

@section('title', 'Refund Policy - Bismillah Computer & Technology')
@section('description', 'Refund eligibility, exclusions, processing times and how to request a refund from Bismillah Computer & Technology.')

@section('content')

    @include('partials.page-hero', ['pageTitle' => 'Refund Policy', 'eyebrow' => 'Legal'])

    <section class="py-20 bg-white">
        <div class="max-w-365 mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-[300px_1fr] gap-12 items-start">
            {{-- Table of contents --}}
            <aside class="hidden lg:block lg:sticky lg:top-28 bg-brand-light-bg rounded-2xl p-6">
                <h2 class="font-bold text-heading mb-4">On this page</h2>
                <ul class="space-y-2 text-sm">
                    @foreach ([
            'overview' => '1. Overview',
            'eligibility' => '2. 30-Day Money-Back Guarantee',
            'non-refundable' => '3. Non-Refundable Services',
            'exclusions' => '4. Exclusions',
            'deductions' => '5. Deductions',
            'process' => '6. Refund Process and Timelines',
            'requesting' => '7. Requesting a Refund',
            'special-cases' => '8. Special Cases',
            'availability' => '9. Service Availability',
            'force-majeure' => '10. Force Majeure',
            'backups' => '11. Backups and Data Responsibility',
            'liability' => '12. Limitation of Liability',
            'law' => '13. Governing Law',
            'contact' => '14. Contact Us',
        ] as $anchor => $label)
                        <li><a href="#{{ $anchor }}"
                                class="text-body-muted hover:text-brand-blue transition-colors">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </aside>

            {{-- Refund content --}}
            <div class="min-w-0 space-y-10 text-body-muted leading-relaxed">
                <p class="text-sm font-medium text-body-muted">Last updated: 9 December 2026</p>

                {{-- 1 --}}
                <div id="overview" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">1. Overview</h2>
                    <p>At BCT, we are committed to customer satisfaction. Eligible shared hosting purchases may qualify
                        for a refund within 30 calendar days of initial activation, subject to the eligibility rules,
                        exclusions and deductions below. This policy forms part of our <a
                            href="{{ route('pages.terms-conditions') }}"
                            class="text-brand-blue font-semibold hover:underline">Terms &amp; Conditions</a>.</p>
                    <ul class="list-disc pl-6 space-y-2 mt-3">
                        <li>The 30-day guarantee applies only to eligible shared-type hosting services. VPS, dedicated
                            servers and reseller hosting are excluded.</li>
                        <li>Refunds apply to qualifying new purchases only. Renewal payments are not covered.</li>
                        <li>Each request is reviewed under this policy. Approval and the refund amount depend on
                            eligibility, usage, exclusions and applicable deductions.</li>
                        <li>Any SLA-approved compensation is issued as BCT account credit, not cash.</li>
                    </ul>
                </div>

                {{-- 2 --}}
                <div id="eligibility" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">2. 30-Day Money-Back Guarantee</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>New purchases of eligible shared-type hosting services are covered by our 30-day
                            money-back guarantee, regardless of billing term.</li>
                        <li>Eligible services include shared web hosting plans and other shared-type hosting products.
                            VPS, dedicated servers and reseller hosting are excluded.</li>
                        <li>The 30-day period begins from the date your service was first activated.</li>
                        <li>The guarantee applies to initial purchases only. Renewal payments are not eligible.</li>
                        <li>Requests must comply with our Terms &amp; Conditions, acceptable use rules, and the
                            conditions in this policy.</li>
                    </ul>
                </div>

                {{-- 3 --}}
                <div id="non-refundable" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">3. Non-Refundable Services</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong class="text-heading">Domain names:</strong> new registrations, transfers and
                            renewals, including any recovery or reactivation fees.</li>
                        <li><strong class="text-heading">SSL certificates, dedicated IPs and software licenses</strong>
                            once issued or activated.</li>
                        <li><strong class="text-heading">VPS and dedicated server setup fees</strong>, and VPS or
                            dedicated services themselves.</li>
                        <li><strong class="text-heading">Reseller hosting.</strong></li>
                        <li><strong class="text-heading">Web design, development, SEO and other custom or professional
                                services</strong> once work has started.</li>
                        <li><strong class="text-heading">Support fees</strong> unrelated to the purchased service, and
                            third-party services.</li>
                        <li><strong class="text-heading">Renewals, upgrades and add-ons</strong> once processed.</li>
                    </ul>
                </div>

                {{-- 4 --}}
                <div id="exclusions" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">4. Exclusions</h2>
                    <p class="mb-3">A refund may be denied if:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>The service was suspended or terminated for misuse, abuse or a violation of our Terms,
                            acceptable use rules or applicable law.</li>
                        <li>You initiated a chargeback without first contacting us.</li>
                        <li>You have engaged in aggressive, threatening or unlawful behavior toward our staff.</li>
                        <li>You have already received a refund for a previous purchase on the same account (refunds are
                            processed once per customer account).</li>
                    </ul>
                </div>

                {{-- 5 --}}
                <div id="deductions" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">5. Deductions</h2>
                    <p class="mb-3">Where applicable, the following may be deducted from the refund amount:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>Discounts, promotional offers or affiliate earnings applied at the time of purchase.</li>
                        <li>The price of any free domain included with the plan.</li>
                        <li>Payment gateway or processing fees incurred by the transaction.</li>
                        <li>Charges for usage, add-ons or services already delivered.</li>
                    </ul>
                </div>

                {{-- 6 --}}
                <div id="process" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">6. Refund Process and Timelines
                    </h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong class="text-heading">bKash / Nagad / Rocket:</strong> typically processed within 24
                            hours to 3 business days, credited to the original account.</li>
                        <li><strong class="text-heading">Bank transfers:</strong> processed within 3 to 7 business days,
                            depending on the bank. We are not responsible for delays caused by banks.</li>
                        <li><strong class="text-heading">Credit/debit cards:</strong> typically take up to 7 working
                            days, depending on the payment gateway and issuing bank.</li>
                        <li><strong class="text-heading">Other payment partners:</strong> typically 3 to 7 working days,
                            depending on the partner’s procedures.</li>
                    </ul>
                    <p class="mt-3">If the refunded money is not claimed by the customer, it may be added to the
                        customer’s BCT account balance, which can be used to purchase or renew any BCT product.</p>
                </div>

                {{-- 7 --}}
                <div id="requesting" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">7. Requesting a Refund</h2>
                    <p class="mb-3">To request a refund:</p>
                    <ul class="list-disc pl-6 space-y-2">
                        <li>Submit your request to <a href="mailto:contact@bct.com.bd"
                                class="text-brand-blue font-semibold hover:underline">contact@bct.com.bd</a> or through
                            our support channels within 30 calendar days of the initial service activation.</li>
                        <li>Include the reason for the request and transaction details (such as order or invoice
                            number, transaction number, domain name and date of purchase).</li>
                        <li>The service must be cancelled before the refund can be processed. Once terminated, you may
                            not be able to claim a backup.</li>
                        <li>Submitting a request does not guarantee approval. Refunds will be issued to the original
                            payment method or as BCT account credit.</li>
                    </ul>
                </div>

                {{-- 8 --}}
                <div id="special-cases" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">8. Special Cases</h2>
                    <ul class="list-disc pl-6 space-y-2">
                        <li><strong class="text-heading">Upgrades and downgrades:</strong> payments for upgrades,
                            add-ons or resource increases are non-refundable once activated or provisioned. Refunds for
                            downgrades are not provided; any approved amount is calculated from the original plan minus
                            usage fees.</li>
                        <li><strong class="text-heading">Promotional offers:</strong> refunds are adjusted according to
                            the promotion terms.</li>
                        <li><strong class="text-heading">Partial refunds:</strong> may be granted depending on service
                            usage or circumstances.</li>
                        <li><strong class="text-heading">Chargebacks:</strong> initiating a chargeback may result in
                            refund denial and account termination.</li>
                    </ul>
                </div>

                {{-- 9 --}}
                <div id="availability" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">9. Service Availability</h2>
                    <p>BCT targets 99.9% monthly uptime for hosting services. This does not include scheduled or
                        emergency maintenance, force majeure events, network failures outside our control, or outages
                        caused by you. No financial compensation is provided beyond the SLA credits described in our
                        <a href="{{ route('pages.terms-conditions') }}"
                            class="text-brand-blue font-semibold hover:underline">Terms &amp; Conditions</a>.</p>
                </div>

                {{-- 10 --}}
                <div id="force-majeure" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">10. Force Majeure</h2>
                    <p>BCT is not liable for any failure or delay caused by circumstances beyond our reasonable
                        control, including acts of God, natural disasters, power outages, network failures, DDoS
                        attacks, government actions or third-party provider failures.</p>
                </div>

                {{-- 11 --}}
                <div id="backups" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">11. Backups and Data Responsibility
                    </h2>
                    <p>BCT performs backups on a best-effort basis but does not guarantee their availability, integrity
                        or completeness. Customers are solely responsible for maintaining their own copies of data. BCT
                        is not liable for any data loss, corruption or restoration delays, including after a refund or
                        termination.</p>
                </div>

                {{-- 12 --}}
                <div id="liability" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">12. Limitation of Liability</h2>
                    <p>To the maximum extent permitted by law, BCT’s total aggregate liability for any claim arising out
                        of or related to the Services shall not exceed the total fees paid by the customer for the
                        affected service during the 3 months immediately preceding the event giving rise to the claim.
                        BCT is not liable for indirect, consequential, incidental, special or punitive damages,
                        including lost profits, lost sales, lost advertising spend or development costs.</p>
                </div>

                {{-- 13 --}}
                <div id="law" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">13. Governing Law</h2>
                    <p>This policy is governed by the laws of Bangladesh. Any disputes arising from it are subject to
                        the exclusive jurisdiction of the courts of Dhaka, Bangladesh.</p>
                </div>

                {{-- 14 --}}
                <div id="contact" class="scroll-mt-32">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-heading mb-4">14. Contact Us</h2>
                    <p class="mb-3">Our team is available to answer any questions about refunds:</p>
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
                        <a href="{{ route('pages.terms-conditions') }}"
                            class="inline-flex items-center gap-2 bg-brand-light-bg hover:bg-brand-blue hover:text-white text-heading font-semibold rounded-full px-5 py-2.5 transition-colors">Terms
                            &amp; Conditions</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
