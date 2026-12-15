@extends('layouts.frontend')

@section('title', 'Privacy Policy — Villa Fabulosa')
@section('description', 'How Villa Fabulosa collects, uses and protects the personal information of guests and website visitors, including bookings, payments, analytics and cookies.')

@section('head_extra')
<style>
    .policy_section { max-width: 52rem; margin: 0 auto; }
    .policy_section h2 { font-size: 1.5rem; margin-top: 2.25rem; margin-bottom: .9rem; }
    .policy_section p, .policy_section li { line-height: 1.7; }
    .policy_section ul { padding-left: 1.25rem; }
</style>
@endsection

@section('content')

<div class="site_subheader">
    <div class="container">
        <div class="col-lg-12">
            <h1 class="mb-0">Privacy Policy</h1>
        </div>
    </div>
</div>

<section class="site_section_wrapper py-5" style="height:auto">
    <div class="container policy_section">
        <p><strong>Effective date: 15 December 2026</strong></p>
        <p>This policy explains what personal information Villa Fabulosa collects when you visit villafabulosa.com, contact us or book a stay, how we use it, who we share it with and the choices you have. Villa Fabulosa is a vacation rental at 39575 Camino Del Vino, Temecula, CA 92592.</p>

        <h2>Information you give us</h2>
        <ul>
            <li><strong>When you book:</strong> your name, email address, phone number, stay dates, number of guests and any note you add to the booking.</li>
            <li><strong>Payment:</strong> card payments are handled by our payment processor, Stripe. We do not see or store your full card number. We keep the references Stripe gives us for your customer record and payment method so that, if you choose to pay a deposit, the remaining balance can be charged automatically on the date shown when you book. We may see your card brand and its last four digits so we can tell you which card will be charged.</li>
            <li><strong>When you contact us:</strong> your first and last name, email address, phone number, the reason for your message and the message itself. We also record the IP address and browser details sent with the form to help us block spam.</li>
        </ul>

        <h2>Information collected automatically</h2>
        <ul>
            <li><strong>Google Analytics:</strong> we use Google Analytics to understand how the website is used, such as which pages are visited, the type of device and browser, the approximate location derived from your IP address, how you arrived at the site, and actions such as starting a booking, sending the contact form or completing a booking.</li>
            <li><strong>Pinterest tag:</strong> we use the Pinterest tag to measure the results of our Pinterest activity. It records page visits, completed bookings (including the booking amount) and contact form submissions. Pinterest may use this information to show our content or ads on Pinterest to people who have visited our website.</li>
            <li><strong>Google reCAPTCHA:</strong> the contact form is protected by Google reCAPTCHA, which collects information about your device and how you use the page to tell people from automated spam. Its use is subject to Google's Privacy Policy and Terms of Service.</li>
            <li><strong>Server logs:</strong> like most websites, our hosting provider keeps standard logs of requests, including IP addresses, for security and troubleshooting.</li>
        </ul>

        <h2>Cookies</h2>
        <p>We use a small number of cookies and similar technologies:</p>
        <ul>
            <li><strong>Necessary cookies</strong> keep the website working and secure, for example a session cookie and a security token that protects forms.</li>
            <li><strong>Analytics and advertising cookies</strong> are set by Google Analytics and Pinterest as described above.</li>
            <li><strong>Payment cookies</strong> may be set by Stripe on the booking page to help prevent fraud.</li>
        </ul>
        <p>Our property video is loaded from YouTube's privacy-enhanced service only when you press play. You can block or delete cookies in your browser settings; the site will still work, although some features may not.</p>

        <h2>How we use your information</h2>
        <ul>
            <li>To take and manage your booking, process payments and charge any remaining balance.</li>
            <li>To send booking confirmations, payment receipts, balance reminders and messages about your stay.</li>
            <li>To reply to your enquiries.</li>
            <li>To protect the website, our guests and our business from fraud and spam.</li>
            <li>To understand how the website is used, improve it and measure our marketing.</li>
            <li>To meet our legal, tax and accounting obligations.</li>
        </ul>

        <h2>Who we share it with</h2>
        <p>We do not sell your personal information. We share it only with service providers who help us run the website and our bookings, and only as far as they need it:</p>
        <ul>
            <li>Stripe, for payments;</li>
            <li>Google, for Google Analytics and reCAPTCHA;</li>
            <li>Pinterest, for the Pinterest tag;</li>
            <li>our website hosting and email delivery providers.</li>
        </ul>
        <p>We may also disclose information if the law requires it, to protect our rights or the safety of our guests, or as part of a sale or transfer of the business.</p>

        <h2>How long we keep it</h2>
        <p>We keep booking and payment records for as long as we need them to provide your stay and to meet our tax, accounting and legal obligations. We keep contact form messages for as long as needed to deal with your enquiry and any follow-up. Analytics information is kept according to the retention settings of the services above.</p>

        <h2>Your choices</h2>
        <ul>
            <li>You can ask us for a copy of the personal information we hold about you, or ask us to correct or delete it, using the contact details below. We may need to keep some records where the law requires it.</li>
            <li>You can opt out of Google Analytics with Google's <a href="https://tools.google.com/dlpage/gaoptout" rel="noopener" target="_blank">browser add-on</a>.</li>
            <li>You can control personalised ads on Pinterest in your Pinterest privacy and data settings.</li>
            <li>Our website does not currently respond to "Do Not Track" browser signals.</li>
        </ul>

        <h2>Children</h2>
        <p>Our website is not directed at children under 13, and bookings must be made by an adult. We do not knowingly collect personal information from children.</p>

        <h2>Security</h2>
        <p>The website is served over an encrypted connection, payments are handled by Stripe, and access to booking records is limited to the people who manage the property. No method of transmission or storage is completely secure, but we take reasonable steps to protect your information.</p>

        <h2>Changes to this policy</h2>
        <p>If we change this policy, we will post the new version on this page and update the effective date at the top.</p>

        <h2>Contact us</h2>
        <p>For any question about this policy or your personal information, call us on <a href="tel:619-578-4013">619-578-4013</a> or send us a message through the contact form on our <a href="{{ route('home') }}">home page</a>.</p>
    </div>
</section>

@endsection
