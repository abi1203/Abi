<?php
/**
 * Single source of truth for all site content.
 * Components consume these arrays via render helpers.
 */

return [

    'features' => [
        'testimonials' => false,
    ],

    'profile' => [
        'name'       => 'Abirami V',
        'role'       => 'Web Developer · Digital Marketer · ECE Undergraduate',
        'tagline'    => 'Websites that work and marketing that reaches — by one dedicated freelancer.',
        'location'   => 'India · Remote',
        'email'      => 'itsabibizz@gmail.com',
        'phone'      => '+91 90800 66346',
        'whatsapp'   => 'https://wa.me/919080066346',
        'linkedin'   => 'https://www.linkedin.com/in/abirami-vg-207120280',
        'github'     => 'https://github.com/abi1203',
        'available'  => true,
        'response'   => 'Replies within a day',
    ],

    'nav' => [
        ['label' => 'Highlights', 'href' => '#impact'],
        ['label' => 'Skills',     'href' => '#stack'],
        ['label' => 'Work',       'href' => '#work'],
        ['label' => 'Services',   'href' => '#services'],
        ['label' => 'Process',    'href' => '#process'],
        ['label' => 'Contact',    'href' => '#contact'],
    ],

    'hero' => [
        'eyebrow'   => 'Web Development · Digital Marketing',
        'headline'  => 'I build websites and grow brands online.',
        'subhead'   => 'A final-year ECE student and freelance web developer & digital marketer — turning ideas into clean, responsive websites and content that actually reaches people.',
        'primaryCta'   => ['label' => 'Hire Me',     'href' => '#contact'],
        'secondaryCta' => ['label' => 'See My Work', 'href' => '#work'],
        'metrics' => [
            ['value' => 'MERN', 'label' => 'Full-stack capable'],
            ['value' => '2',    'label' => 'Services in one place'],
            ['value' => 'ECE',  'label' => '3rd-year undergraduate'],
            ['value' => 'Open', 'label' => 'Freelance availability'],
        ],
    ],

    'impact' => [
        'title'    => 'What I bring to the table',
        'subtitle' => 'Two complementary skill sets — development and digital marketing — under one reliable, hands-on freelancer.',
        'items' => [
            [
                'metric' => 'Full-stack',
                'label'  => 'Web development',
                'detail' => 'Comfortable across the stack — React on the front end, Node.js and PHP on the back, MongoDB for data.',
            ],
            [
                'metric' => 'Multi-channel',
                'label'  => 'Digital marketing',
                'detail' => 'Social media, SEO, content creation and poster design — built to grow reach and engagement.',
            ],
            [
                'metric' => 'Hands-on',
                'label'  => 'Real project shipped',
                'detail' => 'Built Fixify, a full booking platform connecting customers with plumbers and electricians.',
            ],
            [
                'metric' => 'Reliable',
                'label'  => 'Single point of contact',
                'detail' => 'Clear communication, quick replies and a genuine commitment to getting your project done right.',
            ],
        ],
    ],

    'stack' => [
        'title'    => 'My toolbox',
        'subtitle' => 'A focused set of skills across development, data and digital marketing.',
        'groups' => [
            'Frontend' => [
                ['name' => 'HTML'],
                ['name' => 'CSS'],
                ['name' => 'JavaScript'],
                ['name' => 'React'],
            ],
            'Backend & Data' => [
                ['name' => 'PHP'],
                ['name' => 'Node.js'],
                ['name' => 'MongoDB'],
            ],
            'Marketing & Design' => [
                ['name' => 'SEO'],
                ['name' => 'Social Media'],
                ['name' => 'Content Creation'],
                ['name' => 'Poster Designing'],
            ],
        ],
    ],

    'projects' => [
        'title'    => 'Featured work',
        'subtitle' => 'A project I built end-to-end — solving a real, everyday problem for real people.',
        'items' => [
            [
                'name'     => 'Fixify',
                'problem'  => 'Finding a trustworthy plumber or electrician on short notice is hard — bookings happen over scattered phone calls with no easy way to compare or schedule.',
                'solution' => 'Built a connection and booking platform where customers can find, book and schedule verified plumbers and electricians through a clean, responsive web app.',
                'tech'     => ['React', 'Node.js', 'MongoDB'],
                'result'   => 'A working booking platform that brings service professionals and customers together in one place.',
                'demo'     => '',
                'repo'     => 'https://github.com/abi1203',
                'tag'      => 'Service Booking · MERN',
            ],
        ],
    ],

    'services' => [
        'title'    => 'Two tracks, one freelancer',
        'subtitle' => 'Web development and digital marketing — choose one or combine both. Same dedication, one point of contact.',
        'tracks' => [
            [
                'name'    => 'Web Development',
                'tagline' => 'Clean, responsive websites that work',
                'items'   => [
                    [
                        'title'   => 'Responsive Websites',
                        'detail'  => 'Fast, mobile-friendly websites built with HTML, CSS and JavaScript — looking great on every screen.',
                        'deliver' => 'Built mobile-first',
                    ],
                    [
                        'title'   => 'React Web Apps',
                        'detail'  => 'Interactive front-end applications with React — clean components and smooth user experiences.',
                        'deliver' => 'Modern UI',
                    ],
                    [
                        'title'   => 'Full-stack Development',
                        'detail'  => 'End-to-end web apps with React, Node.js and MongoDB — from interface to database.',
                        'deliver' => 'MERN stack',
                    ],
                    [
                        'title'   => 'PHP Websites',
                        'detail'  => 'Dynamic, server-rendered websites and simple back-ends built with PHP.',
                        'deliver' => 'Custom-built',
                    ],
                ],
            ],
            [
                'name'    => 'Digital Marketing',
                'tagline' => 'Reach the right people online',
                'items'   => [
                    [
                        'title'   => 'Social Media',
                        'detail'  => 'Planning, posting and growing your presence across social platforms with consistent, on-brand content.',
                        'deliver' => 'Ongoing or per-campaign',
                    ],
                    [
                        'title'   => 'SEO',
                        'detail'  => 'On-page optimisation and keyword-focused content so the right people find your site on search.',
                        'deliver' => 'Built to rank',
                    ],
                    [
                        'title'   => 'Content Creation',
                        'detail'  => 'Engaging captions, posts and copy written to connect with your audience and drive action.',
                        'deliver' => 'On-brand & consistent',
                    ],
                    [
                        'title'   => 'Poster Designing',
                        'detail'  => 'Eye-catching posters and creatives for promotions, events and social campaigns.',
                        'deliver' => 'Quick turnaround',
                    ],
                ],
            ],
        ],
    ],

    'trust' => [
        'title'    => 'Why work with me',
        'subtitle' => 'The things that matter when you trust a freelancer with your project.',
        'items' => [
            [
                'title'  => 'Clear communication',
                'detail' => 'Regular updates and quick replies — you always know where your project stands.',
            ],
            [
                'title'  => 'Two skills, one person',
                'detail' => 'Development and digital marketing together — no juggling multiple freelancers.',
            ],
            [
                'title'  => 'Genuine dedication',
                'detail' => 'I treat every project like it is my own and see it through to the finish.',
            ],
            [
                'title'  => 'Clean, modern code',
                'detail' => 'Readable, responsive and built with current tools like React and Node.js.',
            ],
            [
                'title'  => 'Fast learner',
                'detail' => 'An engineering background means I pick up new tools and requirements quickly.',
            ],
            [
                'title'  => 'Honest & flexible',
                'detail' => 'Friendly, student-budget-friendly rates and an honest scope from day one.',
            ],
        ],
    ],

    'process' => [
        'title'    => 'How we work together',
        'subtitle' => 'A simple, predictable four-step process — clear for you, smooth for both of us.',
        'steps' => [
            [
                'step'   => '01',
                'title'  => 'Understand',
                'detail' => 'We talk through your goal, your audience and what success looks like for you.',
            ],
            [
                'step'   => '02',
                'title'  => 'Plan',
                'detail' => 'You get a clear scope, timeline and a fair quote — no surprises later.',
            ],
            [
                'step'   => '03',
                'title'  => 'Build',
                'detail' => 'I build and share progress along the way, so you can give feedback early.',
            ],
            [
                'step'   => '04',
                'title'  => 'Launch',
                'detail' => 'We go live, and I stay available for tweaks and any support you need next.',
            ],
        ],
    ],

    'testimonials' => [
        'title'    => 'What clients say',
        'subtitle' => 'Feedback from people I have worked with.',
        'items' => [],
    ],

    'contact' => [
        'eyebrow' => 'Let’s talk',
        'title'   => 'Need a website or help growing online?',
        'subtitle'=> 'Tell me about your project — what you need and the result you are after. I will get back to you soon.',
        'cta'     => ['label' => 'Email me directly', 'href' => 'mailto:itsabibizz@gmail.com'],
        'channels' => [
            ['label' => 'Email',    'value' => 'Click here', 'href' => 'mailto:itsabibizz@gmail.com'],
            ['label' => 'WhatsApp', 'value' => 'Click here', 'href' => 'https://wa.me/919080066346'],
            ['label' => 'Phone',    'value' => 'Click here', 'href' => 'tel:+919080066346'],
            ['label' => 'LinkedIn', 'value' => 'Click here', 'href' => 'https://www.linkedin.com/in/abirami-vg-207120280'],
            ['label' => 'GitHub',   'value' => 'Click here', 'href' => 'https://github.com/abi1203'],
        ],
    ],
];
