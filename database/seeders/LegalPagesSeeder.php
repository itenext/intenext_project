<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class LegalPagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            'privacy-policy' => ['Privacy Policy', 'How we collect, use and protect your personal information.', $this->privacy()],
            'terms-and-conditions' => ['Terms & Conditions', 'The terms that apply when you use this website.', $this->terms()],
        ];

        foreach ($pages as $slug => [$title, $summary, $content]) {
            $page = Page::firstOrCreate(
                ['slug' => $slug],
                ['type' => 'static', 'title' => $title, 'is_active' => false]
            );

            if (blank($page->content)) {
                $page->update(['summary' => $summary, 'content' => $content]);
                $this->command?->info("Draft text added to {$title} (inactive).");
            } else {
                $this->command?->info("{$title} already has content - left unchanged.");
            }
        }
    }

    private function privacy(): string
    {
        return <<<'MD'
[[DRAFT NOTICE: This is a starter draft written for review. Have a lawyer check it, fill in every [[ ]] item, then delete this line before publishing.]]

**Last updated:** [[DATE]]

This Privacy Policy explains how [[LEGAL NAME OF THE COMPANY, for example Intenext Solutions Pvt. Ltd.]] ("Intenext Solutions", "we", "us") collects, uses and protects personal information when you use this website, [[WEBSITE ADDRESS, for example https://intenext.in]].

## Information we collect

**Enquiry and quote forms.** When you use the Contact or Get a Quote form, we collect your name, company name (optional), email address, phone number, district (optional), the service you are interested in, your budget range (optional) and your message. We also record the IP address and time of the submission to help prevent spam and abuse.

**Job applications.** If you apply for a job, we collect your name, email address, phone number, your cover letter (optional) and your resume file.

**Newsletter.** If you subscribe to our newsletter, we collect your email address.

**Cookies and technical information.** The website uses essential cookies that keep forms secure and remember your session. [[ONLY IF GOOGLE ANALYTICS IS SWITCHED ON, keep this sentence, otherwise delete it: We also use Google Analytics to understand how visitors use the website. It uses cookies and collects information such as the pages you view, your device and your approximate location.]]

**Maps and messaging links.** The Contact page shows a Google Map. When it loads, Google may collect information as described in Google's own privacy policy. The WhatsApp button opens WhatsApp, which is governed by WhatsApp's own terms and privacy policy.

## How we use your information

- To reply to your enquiry and to prepare a proposal or quote.
- To consider your job application.
- To send you our newsletter, if you subscribed. [[Describe what the newsletter contains and how often it is sent.]]
- To keep the website secure and to prevent spam and misuse.
- To understand how the website is used and to improve it.
- To meet our legal obligations.

We do not sell your personal information.

## Who we share it with

We share information only with people and services that help us run the website and our business, such as our website hosting provider ([[HOSTING PROVIDER]]), our email service ([[EMAIL PROVIDER]]) and our professional advisers. We may also disclose information when the law requires us to.

## How long we keep it

[[State how long each kind of information is kept, for example: enquiries for X years, job applications for X months, newsletter addresses until you unsubscribe.]]

## Security

Resumes and other submissions are stored in a restricted area of our server and are available only to authorised staff, who must sign in with a password. No online system is completely secure, so we cannot guarantee absolute security.

## Your choices and rights

You may ask us what personal information we hold about you, ask us to correct or delete it, and withdraw your consent to marketing messages at any time. [[Explain how to unsubscribe from the newsletter.]] To make a request, contact us at [[EMAIL ADDRESS]]. [[A lawyer should confirm which rights and duties apply under Indian law, including the Digital Personal Data Protection Act, 2023.]]

## Children

This website is not meant for children, and we do not knowingly collect personal information from them. [[Confirm the age limit.]]

## Links to other websites

This website may link to other websites, including the websites of our brands and partners. We are not responsible for their privacy practices.

## Changes to this policy

We may update this policy from time to time. The "Last updated" date at the top shows when it last changed.

## Contact us

[[LEGAL NAME OF THE COMPANY]]
[[FULL POSTAL ADDRESS]]
Email: [[EMAIL ADDRESS]]
Phone: [[PHONE NUMBER]]

[[If a person is responsible for privacy complaints, add their name and contact details here.]]
MD;
    }

    private function terms(): string
    {
        return <<<'MD'
[[DRAFT NOTICE: This is a starter draft written for review. Have a lawyer check it, fill in every [[ ]] item, then delete this line before publishing.]]

**Last updated:** [[DATE]]

These Terms and Conditions apply to your use of the website [[WEBSITE ADDRESS, for example https://intenext.in]], which is operated by [[LEGAL NAME OF THE COMPANY, for example Intenext Solutions Pvt. Ltd.]] ("Intenext Solutions", "we", "us"). By using the website you agree to these terms. If you do not agree, please do not use the website.

## Using the website

You may use this website for lawful purposes only. You must not try to gain unauthorised access to the website, its servers or its admin area, interfere with how it works, send spam or harmful code through its forms, or use automated tools to collect data from it without our written permission.

## Information on this website

We work to keep the information on this website accurate and up to date, but it is provided for general information only and may change without notice. Descriptions of our services are not an offer and do not form a contract.

## Enquiries, quotes and projects

Sending an enquiry or asking for a quote does not create a contract. Work begins only after the scope, price and timeline have been agreed with you in writing [[for example, in a signed proposal or agreement]]. A quote is valid only for the period stated in it.

## Intellectual property

The design, text, logos, brand names and other content of this website belong to Intenext Solutions or its licensors and are protected by law. Names and logos of other organisations shown on the website belong to their owners. You may not copy, reproduce or reuse our content for commercial purposes without our written permission.

## Third-party links and services

This website links to websites and services run by others, such as the websites of our brands and partners, Google Maps and WhatsApp. We do not control them and are not responsible for their content or practices.

## Disclaimer

The website is provided "as is" and "as available". We do not promise that it will always be available or free of errors.

## Limitation of liability

To the extent the law allows, Intenext Solutions is not liable for any indirect or consequential loss arising from your use of this website. [[A lawyer should review and confirm this clause.]]

## Governing law

These terms are governed by the laws of India. [[A lawyer should confirm which courts have jurisdiction, for example the courts at Patna, Bihar.]]

## Changes to these terms

We may update these terms from time to time. The "Last updated" date at the top shows when they last changed. Continuing to use the website after a change means you accept the new terms.

## Contact us

[[LEGAL NAME OF THE COMPANY]]
[[FULL POSTAL ADDRESS]]
Email: [[EMAIL ADDRESS]]
Phone: [[PHONE NUMBER]]
MD;
    }
}
