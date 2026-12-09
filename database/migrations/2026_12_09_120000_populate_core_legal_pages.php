<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Create missing legal pages and replace only the original placeholder copy.
    public function up(): void
    {
        $pages = [
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'meta_title' => 'Privacy Policy | Trinity Mabati',
                'meta_description' => 'Learn how Trinity Mabati collects, uses, protects and manages personal information when you use our website and services.',
                'content' => <<<'HTML'
<h2>1. Introduction</h2>
<p>Trinity Mabati respects your privacy. This Privacy Policy explains how information may be collected and used when you visit our website, create an account, request information, or place an order.</p>
<h2>2. Information We May Collect</h2>
<ul>
<li><strong>Contact and account information:</strong> such as your name, email address, telephone number and account details that you choose to provide.</li>
<li><strong>Order and delivery information:</strong> such as products ordered, quantities, selected product options, delivery county, delivery location and any street-level directions you provide.</li>
<li><strong>Communications:</strong> information you include when contacting our team, making an enquiry, submitting a review or requesting support.</li>
<li><strong>Technical information:</strong> information generated when you use the website, which may include browser, device, log and cookie information.</li>
</ul>
<h2>3. How We Use Information</h2>
<p>We may use the information above to operate the website, manage accounts, respond to enquiries, process and coordinate orders, arrange delivery, provide customer support, maintain security, prevent misuse, improve our services and meet applicable legal obligations.</p>
<h2>4. Sharing Information</h2>
<p>We do not sell personal information. Information may be shared with service providers who help us operate the website or fulfil a request, including relevant payment, communications, hosting and delivery providers. We may also disclose information where required by law or where reasonably necessary to protect our rights, customers or services.</p>
<h2>5. Storage and Security</h2>
<p>We use reasonable safeguards intended to protect information against unauthorised access, loss, misuse or alteration. No internet transmission or electronic storage method can be guaranteed to be completely secure. Information is retained for as long as reasonably necessary for the purposes described in this Policy, including order records, support, security and legal or business requirements.</p>
<h2>6. Cookies and Similar Technologies</h2>
<p>Our website may use cookies and similar technologies to support essential site functions, remember preferences, maintain sessions and understand website usage. Please read our <a href="/cookie-policy">Cookies Policy</a> for more information.</p>
<h2>7. Your Choices and Requests</h2>
<p>You may update information in your account where those controls are available. You may also contact us through the website to request access to or correction of personal information, or to raise a privacy concern. We may need to verify your identity and may retain certain records where required or permitted by law.</p>
<h2>8. Third-Party Services and Links</h2>
<p>Our website may link to third-party websites or services. Their privacy practices are governed by their own policies. We encourage you to review those policies before providing information to them.</p>
<h2>9. Children</h2>
<p>Our website and services are intended for people able to enter into transactions under applicable law. We do not knowingly seek personal information from children in circumstances where parental or guardian involvement is required.</p>
<h2>10. Changes to This Policy</h2>
<p>We may update this Policy when our services or legal requirements change. The current version will be published on this page with its latest update date.</p>
<h2>11. Contact Us</h2>
<p>For questions or requests relating to this Privacy Policy, please contact Trinity Mabati through the contact details published on our website.</p>
HTML,
            ],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-and-conditions',
                'meta_title' => 'Terms & Conditions | Trinity Mabati',
                'meta_description' => 'Read the terms governing access to the Trinity Mabati website, product enquiries, orders, payments and delivery.',
                'content' => <<<'HTML'
<h2>1. About These Terms</h2>
<p>These Terms and Conditions apply to your use of the Trinity Mabati website and the products and services presented through it. By using the website or placing an order, you agree to these Terms. If you do not agree, please discontinue use of the website.</p>
<h2>2. Product Information</h2>
<p>We aim to keep product descriptions, images, specifications, available options and prices accurate. Colours and appearance may vary slightly between screens and physical products. Product availability, specifications and options should be confirmed with our team where clarification is needed.</p>
<h2>3. Prices and Orders</h2>
<p>Prices displayed on the website are subject to change. The price and product options applicable to an order are those confirmed at the time the order is accepted. Submitting an order or contacting us through WhatsApp is a request to purchase and does not, by itself, guarantee acceptance, stock availability or a confirmed delivery date. We may contact you to clarify product selections, quantities, pricing or delivery details before confirming an order.</p>
<h2>4. Payment</h2>
<p>Available payment methods are shown during checkout or communicated by our team. Orders may be subject to payment verification before processing. Do not send payment to an account or number unless it has been provided through our official website or confirmed by an authorised Trinity Mabati representative.</p>
<h2>5. Delivery</h2>
<p>Delivery availability, charges and estimated timelines depend on the selected delivery county and location, the order and operational conditions. Any delivery estimate is indicative and may change. You are responsible for providing accurate delivery location details and any useful street address, building or landmark directions.</p>
<h2>6. Changes, Cancellations and Returns</h2>
<p>If you need to change or cancel an order, contact us as soon as possible and before dispatch where possible. Whether a change, cancellation, return or refund can be accepted depends on the order status, product condition and applicable law. Please also review the Refund Policy published on our website.</p>
<h2>7. Website Use</h2>
<p>You agree not to misuse the website, interfere with its operation, attempt unauthorised access, submit misleading information, or use the website for unlawful purposes. We may restrict access where reasonably necessary to protect the website, users or our business.</p>
<h2>8. Intellectual Property</h2>
<p>Website text, branding, graphics, photographs and other content are owned by or used with permission by their respective rights holders. You may not reproduce or commercially use website content without prior permission, except where permitted by law.</p>
<h2>9. Third-Party Services</h2>
<p>The website may link to or rely on third-party services. We are not responsible for the independent content, availability or policies of third-party services. Your use of those services may be subject to their own terms.</p>
<h2>10. Liability</h2>
<p>Nothing in these Terms excludes a right or liability that cannot lawfully be excluded. To the extent permitted by law, we are not responsible for indirect loss arising from use of the website or temporary interruption of online services. Product and order matters will be handled in accordance with the confirmed order details and applicable law.</p>
<h2>11. Governing Law</h2>
<p>These Terms are governed by the laws of Kenya. Any dispute will be handled by a court or other competent forum with jurisdiction under applicable law.</p>
<h2>12. Updates and Contact</h2>
<p>We may update these Terms from time to time by publishing a revised version on this page. For questions about an order or these Terms, contact Trinity Mabati using the contact details published on our website.</p>
HTML,
            ],
            [
                'title' => 'Cookies Policy',
                'slug' => 'cookie-policy',
                'meta_title' => 'Cookies Policy | Trinity Mabati',
                'meta_description' => 'Find out how Trinity Mabati uses cookies and similar technologies to operate and improve its website.',
                'content' => <<<'HTML'
<h2>1. What Are Cookies?</h2>
<p>Cookies are small text files that a website may store on your browser or device. Similar technologies may store or read information to support website functions and understand how visitors use a site.</p>
<h2>2. How We May Use Cookies</h2>
<ul>
<li><strong>Essential cookies:</strong> help the website operate, maintain secure sessions and support features such as account access and checkout.</li>
<li><strong>Preference cookies:</strong> may remember choices or settings to make repeat visits more convenient.</li>
<li><strong>Analytics and performance cookies:</strong> may help us understand visits, page performance and how the website is used so we can improve it.</li>
<li><strong>Third-party cookies:</strong> may be set by external services or content integrated into the website, subject to the relevant provider's practices.</li>
</ul>
<h2>3. Managing Cookies</h2>
<p>You can usually control or delete cookies through your browser settings. Blocking all cookies may affect features that rely on a secure session or saved preferences, and some parts of the website may not work as intended.</p>
<h2>4. Third-Party Services</h2>
<p>Some website features may rely on third-party providers. Those providers may use cookies or similar technologies under their own privacy and cookie policies. Please review the relevant provider information when using an external service.</p>
<h2>5. Changes to This Policy</h2>
<p>We may update this Cookies Policy to reflect changes in website functionality, technology or legal requirements. The latest version will be available on this page.</p>
<h2>6. Contact Us</h2>
<p>If you have questions about our use of cookies, please contact Trinity Mabati through the contact details published on our website.</p>
HTML,
            ],
        ];

        DB::transaction(function () use ($pages): void {
            foreach ($pages as $page) {
                $existing = DB::table('su_pages')->where('slug', $page['slug'])->first();

                if (!$existing) {
                    DB::table('su_pages')->insert($page + [
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    continue;
                }

                $currentContent = strtolower(trim(strip_tags((string) ($existing->content ?? ''))));
                $isOriginalPlaceholder = $currentContent === ''
                    || str_contains($currentContent, 'edit this')
                    || str_contains($currentContent, 'replace this content');

                // Preserve any legal text that has already been customised in the admin panel.
                if ($isOriginalPlaceholder) {
                    DB::table('su_pages')->where('id', $existing->id)->update([
                        'title' => $page['title'],
                        'content' => $page['content'],
                        'meta_title' => $page['meta_title'],
                        'meta_description' => $page['meta_description'],
                        'is_active' => 1,
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        // Legal page content is intentionally retained to avoid deleting admin edits.
    }
};
