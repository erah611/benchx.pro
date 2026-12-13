<?php
declare(strict_types=1);

$currentPage = $currentPage ?? 'home';

$siteConfig = [
    'name'         => 'BENCHX',
    'logo'         => 'assets/images/logo.png',
    'logoAlt'      => 'BENCHX — Direct Prime Vendor Access',
    'tagline'      => 'Direct Prime Vendor Access • Zero Middle Layers',
    'description'  => 'Connect directly with Prime Vendors. Secure projects without multiple layers or bench cashflow drag.',
    'contactEmail' => 'hello@benchx.pro',
    'webmailUrl'   => 'https://md-ht-6.webhostbox.net:2096/',
    'year'         => date('Y'),
];

$heroBanners = [
    'home' => [
        'local'    => 'assets/images/banner-home.jpg',
        'url'      => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1920&q=80',
        'fallback' => 'https://images.pexels.com/photos/380769/pexels-photo-380769.jpeg?auto=compress&cs=tinysrgb&w=1920',
        'alt'      => 'Modern glass technology office workspace representing direct Prime Vendor IT placement',
    ],
    'employer' => [
        'local'    => 'assets/images/banner-employer.jpg',
        'url'      => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1920&q=80',
        'fallback' => 'https://images.pexels.com/photos/3183150/pexels-photo-3183150.jpeg?auto=compress&cs=tinysrgb&w=1920',
        'alt'      => 'Corporate leadership and IT staffing partners collaborating around a glass boardroom table',
    ],
    'job-seeker' => [
        'local'    => 'assets/images/banner-jobseeker.jpg',
        'url'      => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1920&q=80',
        'fallback' => 'https://images.pexels.com/photos/1181406/pexels-photo-1181406.jpeg?auto=compress&cs=tinysrgb&w=1920',
        'alt'      => 'Software engineers and IT consultants collaborating in a bright modern workspace',
    ],
    'about' => [
        'local'    => 'assets/images/banner-about.jpg',
        'url'      => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1920&q=80',
        'fallback' => 'https://images.pexels.com/photos/323705/pexels-photo-323705.jpeg?auto=compress&cs=tinysrgb&w=1920',
        'alt'      => 'Modern glass corporate skyscraper architecture representing BenchX national reach',
    ],
    'contact' => [
        'local'    => 'assets/images/banner-contact.jpg',
        'url'      => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=1920&q=80',
        'fallback' => 'https://images.pexels.com/photos/7688336/pexels-photo-7688336.jpeg?auto=compress&cs=tinysrgb&w=1920',
        'alt'      => 'Smiling client support and IT placement coordinator in a modern office',
    ],
];

$navItems = [
    ['key' => 'home',       'label' => 'Home',              'href' => 'index.php'],
    ['key' => 'employer',   'label' => "Employer's Gain",   'href' => 'employer.php'],
    ['key' => 'job-seeker', 'label' => "Job Seeker's Gain", 'href' => 'jobseekers.php'],
    ['key' => 'about',      'label' => 'About Us',          'href' => 'about.php'],
    ['key' => 'contact',    'label' => 'Contact Us',        'href' => 'contact.php'],
    ['key' => 'webmail',    'label' => 'Webmail',           'href' => 'https://md-ht-6.webhostbox.net:2096/', 'target' => '_blank'],
];

$metricsStrip = [
    '40K+ Daily Inbound Emails',
    '100s Daily Inbound Calls',
    '0% Middle Layers',
    'Guaranteed Results',
];

$valuePillars = [
    [
        'step'        => '01 / WHO WE ARE',
        'title'       => 'Direct Prime Vendor Agency',
        'description' => "We are a specialized marketing agency connecting employers directly with Buyers and Prime Vendors. Results guaranteed through our 'Pay Only After Placement' model.",
        'linkText'    => 'Learn about us',
        'modalType'   => 'about',
        'icon'        => 'monitor',
    ],
    [
        'step'        => '02 / WHAT WE DO',
        'title'       => 'Eliminating Middle Layers',
        'description' => 'Decades of industry experience lining up interviews directly with Prime Vendors. Avoid immigration complications and secure significantly higher rates.',
        'linkText'    => 'Our approach',
        'modalType'   => 'approach',
        'icon'        => 'network',
    ],
    [
        'step'        => '03 / HOW WE DO IT',
        'title'       => 'Custom Inbound Engine',
        'description' => 'Proprietary engines driving 40K+ daily inbound opportunities and hundreds of inbound calls. Expert team fast-tracks benched candidates with 100% transparency.',
        'linkText'    => 'See how it works',
        'modalType'   => 'engine',
        'icon'        => 'rocket',
    ],
];

$employerData = [
    'eyebrow' => "EMPLOYER'S GAIN • ZERO CTC LAYER",
    'intro'   => 'We are not a Staffing Agency and will not be a CTC layer between you and the prime vendor/client. Rather, we are a Marketing Agency specialized in IT Staffing with a unique approach backed with custom built engines for effective & prompt digital marketing.',
    'expectations' => [
        'Always represent you as the Employer',
        'Resume prep, to meet the Market & VMS/MSP acceptance',
        'Train your candidate on call/email handling',
        'Notify you immediately on each client submissions',
        'Keep your HR in loop on RTR, NCA/NDA and all agreements',
    ],
    'andMore' => [
        'Expert Team dedicated to Rally your Bench',
        'Separate team to coordinate interviews & follow ups',
        'Advanced tools to reach buyers on real-time marketing',
        "Custom built Systems to handle 1000's of daily emails & calls",
        'Regular reports on all activities and trace points',
    ],
];

$jobSeekerData = [
    'eyebrow' => "JOB SEEKER'S GAIN • ZERO MIDDLE LAYERS",
    'intro'   => 'We are not a Staffing Agency and will not be a CTC layer between you and your employer. Rather, we are a Marketing Agency specialised in attaining project for you by connecting your employer directly with the buyers/prime vendors.',
    'expectations' => [
        'Without multiple layers, your immigration concerns are simplified',
        'Yes, your rate increases without layers in between',
        'No more nonsense of representing layer companies',
        'Yes, we will always represent your Employer',
    ],
    'andMore' => [
        'Resume prep, to meet the Market & VMS/MSP acceptance',
        'Notify you immediately on each client submissions',
        'Advanced tools to speed the submission, to beat the competition',
        'Expert Team to coordinate interviews & follow ups',
    ],
];

$aboutData = [
    'eyebrow' => 'ABOUT US • INDUSTRY-FIRST MODEL',
    'intro'   => 'Our "Bench X Approach" is centered around 100% client satisfaction! While the typical RPO companies say this, Bench X delivers on this promise with its "Pay Only After Placement Model", an Industry-First!',
    'cards'   => [
        [
            'theme' => 'dark',
            'step'  => '01 / OUR MISSION',
            'text'  => 'Bench X is formed to ease the process & eliminate the unnecessary parts in IT Staffing. We are a specialized Marketing Agency to attain projects for benched candidates, by connecting Employers directly with the Buyers/Prime Vendors.',
        ],
        [
            'theme' => 'light',
            'step'  => '02 / OUR EXPERIENCE',
            'text'  => 'Through our innovative marketing approach coupled with decades of industry experience, we line up interviews for the benched candidates directly with the prime vendors without middle layers to gain higher rates and avoid complications on immigrations.',
        ],
        [
            'theme' => 'crimson',
            'step'  => '03 / NATIONAL GROWTH',
            'text'  => 'We are good at what we do, thus our Unique business model coupled with "Pay Only After Placement" has quickly become successful enabling rapid growth nationally with clients large and small.',
        ],
    ],
    'ctaText' => 'Send us your bench report and let us handle the marketing and quickly assign your candidates into projects without middle layers.',
];

$contactData = [
    'eyebrow'      => 'CONTACT US • DIRECT ROUTING',
    'phone'        => '+1 609 960 0800',
    'welcome'      => 'Welcome to BENCH X and thank you for your interest in our services. Please provide the following information to help us serve you better. This information will enable us to route your request to the appropriate person.',
    'addressLines' => [
        '100 Overlook Center, 2nd Floor',
        'Princeton, NJ-08540',
        'United States',
    ],
    'hqImageLocal'    => 'assets/images/hq-campus.jpg',
    'hqImageUrl'      => 'https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=640&q=80',
    'hqImageFallback' => 'https://images.pexels.com/photos/323780/pexels-photo-323780.jpeg?auto=compress&cs=tinysrgb&w=640',
];