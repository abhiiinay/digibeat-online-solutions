<?php
// case-studies-data.php
// Single source of truth for case studies content
//
// Optional hero fields (used by case-studies-detail.php):
//   'heroImageMobile' => portrait banner for phones (recommended 1080 x 1350 webp).
//                        Leave '' to reuse 'heroImage'.
//   'heroFocus'       => object-position for the desktop hero, e.g. 'center 30%'.
//   'heroFocusMobile' => object-position on phones, e.g. '70% center', so the
//                        important part of a wide image stays in frame.

$caseStudies = [
    'baby-memorial-hospital' => [
        'id'           => 'baby-memorial-hospital',
        'industry'     => 'Healthcare, Hospitals & Wellness',
        'title'        => 'Baby Memorial Hospitals',
        'shortName'    => 'BMH',
        'client'       => 'Baby Memorial Hospital (BMH), Kozhikode',
        'about'        => 'Multi-specialty hospital founded in 1987, with about 500 beds, 40+ departments, and nursing and allied health colleges',
        'aboutLabel'   => 'About BMH',
        'since'        => '2015',
        'services'     => 'Website design and development, maintenance, domain management, hosting, business email',
        'platform'     => 'WordPress, Cpanel Linux Hosting, Laravel,',
        'subtitle'     => 'Website Design, Hosting & Infrastructure | Kozhikode, Kerala | Multi-Specialty Healthcare & Colleges',
        'tag'          => 'Healthcare · Hospital & Colleges',
        'tagline'      => '4 websites, 300+ email accounts and 150+ domains, looked after by one team.',
        'site'         => 'https://babymemorialcollegeofnursing.org',
        'liveSites'    => [
            ['title' => 'College of Nursing', 'url' => 'https://babymemorialcollegeofnursing.org/', 'domain' => 'babymemorialcollegeofnursing.org'],
            ['title' => 'Nursing Alumni Association', 'url' => 'https://alabmcon.org/', 'domain' => 'alabmcon.org'],
            ['title' => 'BMH Academy', 'url' => 'http://bmhacademy.org', 'domain' => 'bmhacademy.org'],
            ['title' => 'BMH Medical Journal', 'url' => 'https://babymhospital.org/BMH_MJ/', 'domain' => 'babymhospital.org/BMH_MJ/']
        ],
        'photo'        => get_template_directory_uri() . '/assets/images/bmh-logo.webp',
        'cardImage'    => get_template_directory_uri() . '/assets/images/bmh-logo.webp',
        'heroImage'    => get_template_directory_uri() . '/assets/case-studies/bmhn1.webp',
        'heroImageMobile' => get_template_directory_uri() . '/assets/case-studies/bmh-mobile.webp',
        'heroFocus'       => 'center center',
        'heroFocusMobile' => 'center center',
        'stats'        => [
            ['value' => '4', 'label' => 'websites built and maintained'],
            ['value' => '300+', 'label' => 'email accounts hosted on our servers'],
            ['value' => '150+', 'label' => 'domains bought, renewed and managed'],
            ['value' => 'Since 2015', 'label' => 'working with BMH (as Digibeat since 2020)']
        ],
        'intro'        => 'Digibeat builds and looks after websites for Baby Memorial Hospital’s institutions in Kozhikode: the College of Nursing, BMH Academy, the nursing alumni association and the doctors’ journal portal. We also manage the domains, hosting and business email for every BMH institution. Our founder, Rashid U, first worked on BMH’s websites in 2015, and Digibeat has looked after the group since 2020',
        'storySections' => [
            'relationship' => [
                'heading' => 'How the relationship started',
                'body'    => 'Rashid U, Digibeat’s founder, started his career in 2015 working with BMH on its web projects as an outside developer. He kept working with the BMH team through later roles at other organisations. When he set up Digibeat in Kozhikode in 2020, BMH brought its websites, domains and email to the new company. Because of that history, we know how each institution works and whose approval each change needs.'
            ],
            'group' => [
                'heading' => 'When BMH joined a larger group',
                'body'    => 'In late 2024, Baby Memorial Hospital became part of a larger healthcare group, which has since grown to many hospitals in Kerala and more in Tamil Nadu. The group moved the main hospital website to its own agency, and we handed over the files, logins and DNS settings within 5 days. BMH kept Digibeat for everything else: the college, academy, alumni and journal websites, the hosting, every domain and all the email.'
            ],
            'institutions' => [
                'heading' => 'What we look after today',
                'items'   => [
                    [
                        'name'    => 'Baby Memorial College of Nursing',
                        'desc'    => "The college offers B.Sc., M.Sc., Post Basic B.Sc. and PhD Nursing, and its website is where students and parents come for admissions. It carries the prospectus, rank and allotment lists, news and events, faculty pages and issues of the college’s Pulse newsletter. College staff post news and allotment lists themselves.",
                        'url'     => 'https://babymemorialcollegeofnursing.org/',
                        'btnText' => 'Visit the site'
                    ],
                    [
                        'name'    => 'BMH Medical Journal (ISSN 2348–392X)',
                        'desc'    => "BMH Medical Journal is Baby Memorial Hospital’s quarterly medical journal, now in its 13th volume. Doctors publish original articles, case reports and reviews in it, on topics such as liver transplantation, perioperative anaphylaxis and cerebral venous thrombosis. The journal is listed in the NLM Catalog of the US National Library of Medicine.\n\nWe built and maintain the journal portal on Open Journal Systems, the open-source publishing platform used by academic journals worldwide. Authors register and submit articles online, the editorial team manages review and publication from the same system, and readers can open every article in HTML or PDF and browse the full archive of past issues.",
                        'url'     => 'https://babymhospital.org/BMH_MJ/index.php/BMHMJ',
                        'btnText' => 'Visit the journal'
                    ],
                    [
                        'name'    => 'BMH Academy',
                        'desc'    => "We built and maintained the academy’s website. It has a page for each programme, an online application for Basic Surgical Training, a downloadable prospectus, and contact details for every part of the academy.",
                        'url'     => 'http://bmhacademy.org',
                        'btnText' => 'Visit the site'
                    ],
                    [
                        'name'    => 'ALABMCON, the nursing alumni association',
                        'desc'    => "ALABMCON, the Alumni Association of Baby Memorial College of Nursing, was formed in December 2018 to keep graduates connected to the college and to each other. We built and maintain its website, where nurses apply for membership online, download research grant and scholarship applications, and follow the association’s newsletter, announcements and gallery.",
                        'url'     => 'https://alabmcon.org/',
                        'btnText' => 'Visit the site'
                    ]
                ]
            ],
            'infrastructure' => [
                'heading'     => '150+ domains and 300+ email accounts',
                'domains'     => 'We buy, renew and manage more than 150 domains for the BMH institutions. Every renewal date sits in one calendar, and we renew well before expiry, so no site or email address goes down because a domain lapsed. All domains stay registered in BMH’s name.',
                'email'       => 'More than 300 BMH email accounts run on our servers, for doctors, nurses, faculty and office staffl. We also keep the domain’s SPF, DKIM and DMARC records in order, so BMH emails reach inboxes and nobody can easily fake a BMH address.',
                'ctaLinkText' => 'Learn more about our business email and hosting service.',
                'ctaLinkUrl'  => '/services/hosting-email/',
                'comparisons' => [
                    'hospital' => [
                        'title'   => 'Hospital',
                        'before' => [
                            'badge' => 'Before',
                            'image' => get_template_directory_uri() . '/assets/case-studies/bmh/babymhospitalorg-2014.webp'
                        ],
                        'after' => [
                            'badge' => 'After',
                            'image' => get_template_directory_uri() . '/assets/case-studies/bmh/babymhospital-old.webp'
                        ]
                    ],
                    'nursing' => [
                        'title'   => 'Nursing College',
                        'before' => [
                            'badge' => 'Before',
                            'image' => get_template_directory_uri() . '/assets/case-studies/bmh/babymemorialcollegeofnursing-org-old.webp'
                        ],
                        'after' => [
                            'badge' => 'After',
                            'image' => get_template_directory_uri() . '/assets/case-studies/bmh/babymemorialcollegeofnursing-org-now.webp'
                        ]
                    ]
                ]
            ]
        ],
        'cta' => [
            'heading' => 'Running websites, email and domains for more than one institution?',
            'body'    => 'Hospital groups with colleges, academies and branches often have a different vendor for each site, and nobody tracking when the domains expire. We can look after all of it, starting with a free check of every site and domain you run.',
            'btnText' => 'Get a free website check',
            'btnUrl'  => '/website-health-check/',
            'secText' => 'Talk to us about your hospital group',
            'secUrl'  => '/contact/'
        ],
        'gallery'      => [
            get_template_directory_uri() . '/assets/case-studies/bmh-college.webp',
            get_template_directory_uri() . '/assets/case-studies/bmh-alumni.webp',
            get_template_directory_uri() . '/assets/case-studies/bmh-academy.webp',
            get_template_directory_uri() . '/assets/case-studies/bmh-journal.webp'
        ],
        'galleryUrls'  => [
            'babymemorialcollegeofnursing.org',
            'alabmcon.org',
            'bmhacademy.org',
            'babymhospital.org/BMH_MJ/'
        ],
        'galleryTitles' => [
            'Baby Memorial College of Nursing',
            'Nursing Alumni Association (ALABMCON)',
            'BMH Academy',
            'BMH Medical Journal'
        ]
    ],
    'hulul-kitchen' => [
        'id'           => 'hulul-kitchen',
        'industry'     => 'Hospitality & Commercial Equipment',
        'title'        => 'Hulul Kitchen',
        'shortName'    => 'Hulul Kitchen',
        'client'       => 'Hulul Kitchen',
        'about'        => 'Hulul Tech Kitchen Equipment in Dammam, Saudi Arabia, specializes in high-quality commercial restaurant supplies. They provide heavy-duty copper pots, industrial kitchen appliances, and essential spare parts for professional food establishments.',
        'aboutLabel'   => 'About Hulul Kitchen',
        'services'     => 'Website design and development, maintenance, domain management, hosting, business email',
        'platform'     => 'WordPress, cPanel Hosting, PHP',
        'subtitle'     => 'E-commerce Website | Saudi Arabia | Commercial Kitchen Equipment',
        'tag'          => 'E-commerce · Equipment',
        'tagline'      => 'From a local equipment store to a trusted kitchen solutions brand.',
        'site'         => 'https://hululkitchen.sa/',
        'liveSites'    => [
            ['title' => 'Hulul Kitchen', 'url' => 'https://hululkitchen.sa/', 'domain' => 'hululkitchen.sa']
        ],
        'photo'        => get_template_directory_uri() . '/assets/images/hulul-cardd.webp',
        'cardImage'    => get_template_directory_uri() . '/assets/images/hulul-cardd.webp',
        'heroImage'    => get_template_directory_uri() . '/assets/images/hulul-case.webp',
        'heroImageMobile' => '',
        'heroFocus'       => 'center center',
        'heroFocusMobile' => 'center center',
        'gallery'      => [
             get_template_directory_uri() . '/assets/case-studies/hulul-home.webp',
            get_template_directory_uri() . '/assets/images/hulul-prod.webp',
            get_template_directory_uri() . '/assets/images/hulul-serv.webp'
        ],
        'galleryUrls'  => [
            'hululkitchen.sa/products',
            'hululkitchen.sa/services'
        ],
        'galleryTitles' => [
            'Product Showcase',
            'Kitchen Equipment & Services'
        ],
        'challenge'    => 'Hulul Kitchen, a supplier of commercial and home kitchen equipment, needed a professional online presence to match the scale of their growing business. Their previous website lacked structure, product clarity, and strong branding — making it hard for customers to browse equipment or understand the range on offer.',
        'intro'        => 'Hulul Kitchen supplies commercial and home kitchen equipment to restaurants, hotels and households. DigiBeat designed and built a brand-focused e-commerce website that organises their full equipment range into clear categories and presents it professionally on every device.',
        'requirements' => [
            'A professional online presence that matches the scale of a growing equipment business',
            'A clear structure so customers can browse the full equipment range without getting lost',
            '<b>Product clarity</b> — every item presented with images and details customers can understand at a glance',
            'Strong, consistent branding across every page',
            'A layout that works seamlessly on mobile, tablet and desktop'
        ],
        'technologies' => 'PHP, Laravel, JavaScript, Custom CRM & E-commerce',
        'solution'     => [
            'A dedicated <b>product gallery</b> showcasing kitchen equipment',
            'Organized <b>equipment categories</b> for easy navigation',
            'A professional <b>brand-focused design</b> with consistent colors and layout',
            'A <b>responsive structure</b> for seamless viewing on any device'
        ],
        'results'      => [
            'Stronger digital presence &amp; improved brand perception',
            'Increased product inquiries through better visibility',
            'Enhanced customer experience with faster, clearer navigation',
            'Better engagement from clean presentation &amp; optimized layout'
        ]
    ],
    'snims-hospital' => [
        'id'           => 'snims-hospital',
        'industry'     => 'Healthcare, Hospitals & Wellness',
        'title'        => 'SNIMS Hospital',
        'shortName'    => 'SNIMS',
        'client'       => 'Sree Narayana Institute of Medical Sciences',
        'about'        => 'Sree Narayana Institute of Medical Sciences is a prominent medical college hospital in Ernakulam, Kerala. The institution provides comprehensive healthcare services, advanced diagnostics, and academic programs across multiple specialized departments.',
        'aboutLabel'   => 'About SNIMS',
        'services'     => 'Website design and development, maintenance, domain management, hosting, business email',
        'platform'     => 'WordPress, cPanel Hosting, PHP, Laravel',
        'subtitle'     => 'Website Development | Kerala, India | Healthcare & Medical College',
        'tag'          => 'Healthcare · Medical College Hospital',
        'tagline'      => 'Turning a complex multi-specialty institution into a simple, fast digital front door.',
        'site'         => 'https://snims.org/',
        'liveSites'    => [
            ['title' => 'SNIMS Hospital', 'url' => 'https://snims.org/', 'domain' => 'snims.org'],
            ['title' => 'SNIMS Medical College', 'url' => 'https://academy.snims.org/', 'domain' => 'academy.snims.org'],
            ['title' => 'SNIMS Nursing College', 'url' => 'https://nursing.snims.org/', 'domain' => 'nursing.snims.org'],
            ['title' => 'SNIMS Careers', 'url' => 'https://careers.snims.org/', 'domain' => 'careers.snims.org'],
            ['title' => 'SNIMS Trust', 'url' => 'https://gct.snims.org/', 'domain' => 'gct.snims.org']
        ],
        'photo'        => get_template_directory_uri() . '/assets/images/sreena.webp',
        'cardImage'    => get_template_directory_uri() . '/assets/images/sreena.webp',
        'heroImage'    => get_template_directory_uri() . '/assets/images/snims.webp',
        'heroImageMobile' => get_template_directory_uri() . '/assets/case-studies/snims-mobile.webp',
        'heroFocus'       => 'center center',
        'heroFocusMobile' => 'center center',
        'gallery'      => [
            get_template_directory_uri() . '/assets/works/snims-homep.webp',
            get_template_directory_uri() . '/assets/case-studies/academy-snims-home.webp',
            get_template_directory_uri() . '/assets/case-studies/nursing-snims.webp',
            get_template_directory_uri() . '/assets/case-studies/careers-snims.png',
            get_template_directory_uri() . '/assets/case-studies/gct-snims-home.webp',
            get_template_directory_uri() . '/assets/images/snimsdoctor.webp',
            get_template_directory_uri() . '/assets/images/snimsapp.webp'
        ],
        'galleryUrls'  => [
            'snims.org/doctors',
            'snims.org/appointment'
        ],
        'galleryTitles' => [
            'Doctor Directory & Search',
            'Appointment Booking Flow'
        ],
        'intro'        => 'SNIMS (Sree Narayana Institute of Medical Sciences) is a multi-specialty medical college hospital in Ernakulam, Kerala, running 25+ departments across super-specialities and specialities. DigiBeat built their website from the ground up — engineered to handle a large doctor directory, appointment bookings, and multiple linked institutions (medical college, nursing college, careers portal) under one connected digital ecosystem.',
        'sections'     => [
            [
                'heading' => 'Built for a Hospital That Never Stops Running',
                'body'    => 'A hospital website isn\'t a brochure — it\'s the first point of contact for someone trying to find the right doctor, book an appointment, or reach emergency care. We designed SNIMS\'s site around that reality: fast search, clear department navigation, and zero friction between a visitor and a confirmed appointment.'
            ],
            [
                'heading' => 'Turning a Complex Institution into a Simple Digital Front Door',
                'body'    => 'SNIMS runs across multiple linked platforms — the main hospital site, a medical college, a nursing college, a careers portal, and election micro-sites for governance. We built the core WordPress site to tie all of it together cleanly, without making visitors feel lost between subdomains.'
            ]
        ],
        'requirements' => [
            'A fast, searchable way to find doctors by specialty or name across 25+ departments',
            'A frictionless appointment booking flow that reduces phone-call dependency',
            'A structure that could host and link a medical college, nursing college, and careers portal without confusing visitors',
            'Fast load times on both mobile and desktop — critical for anxious visitors searching in urgent situations',
            'A credible, trustworthy design befitting a medical college hospital'
        ],
        'solution'     => [
            'A <b>"Find Doctor" system</b> with dual search — by speciality and by doctor name — across 150+ doctor profiles',
            'An <b>integrated online appointment booking system</b>, replacing reliance on phone-only bookings',
            '<b>25+ dedicated department pages</b> covering super-specialities (Cardiology, Neurology, Neurosurgery, Nephrology, Gastroenterology) and specialities (General Medicine, Paediatrics, Orthopaedics, and more)',
            '<b>WhatsApp click-to-chat</b> integration for instant patient queries',
            'A <b>connected multi-portal structure</b> linking the medical college, nursing college, careers, and GCT election portals under one brand experience',
            'A <b>blog and news module</b> to keep patients updated on hospital programmes and outreach camps',
            '<b>Multi-location contact &amp; Google Maps integration</b> for easy navigation to the facility',
            'Performance-first WordPress build with <b>image optimisation &amp; server-side caching</b> for fast load times on any device'
        ],
        'technologies' => 'Built on WordPress with a performance-first approach — optimised theme architecture, custom post types for doctor and department management, and caching/image optimisation tuned specifically for PageSpeed performance on both mobile and desktop.',
        'stats'        => [
            ['value' => '90+',    'label' => 'Google PageSpeed score, mobile & desktop'],
            ['value' => '10,000+', 'label' => 'Website visitors in the first 28 days post-launch'],
            ['value' => '150+',   'label' => 'Appointment bookings generated through the website every month']
        ],
        'results'      => [
            '<b>90+</b> Google PageSpeed score on both mobile and desktop',
            '<b>10,000+</b> website visitors in the first 28 days post-launch',
            '<b>150+</b> appointment bookings generated through the website every month',
            'Zero friction between a visitor and a confirmed appointment — fast search, clear navigation',
            'All linked institutions (medical college, nursing college, careers) unified under one seamless brand'
        ]
    ],
    'elite-mission-hospital' => [
        'id'           => 'elite-mission-hospital',
        'industry'     => 'Healthcare, Hospitals & Wellness',
        'title'        => 'Elite Mission Hospital',
        'shortName'    => 'Elite Mission Hospital',
        'client'       => 'Elite Mission Hospital',
        'about'        => 'Elite Mission Hospital has been serving Thrissur and central Kerala since 1979 — running 30+ specialities, 80+ consulting doctors, and NABH-accredited care.',
        'aboutLabel'   => 'About Elite Mission Hospital',
        'services'     => 'Website design and development, maintenance, domain management, hosting, business email',
        'platform'     => 'WordPress, cPanel Hosting, PHP, Laravel',
        'subtitle'     => 'Website Development | Thrissur, Kerala | Multi-Specialty Hospital',
        'tag'          => 'Healthcare · Multi-Specialty Hospital',
        'tagline'      => 'Organising 30+ specialities and 80+ doctors into a website a patient can navigate in seconds.',
        'site'         => 'https://elitemissionhospital.com/',
        'liveSites'    => [
            ['title' => 'Elite Mission Hospital', 'url' => 'https://elitemissionhospital.com/', 'domain' => 'elitemissionhospital.com']
        ],
        'photo'        => get_template_directory_uri() . '/assets/images/elite.webp',
        'cardImage'    => get_template_directory_uri() . '/assets/images/elite.webp',
        'heroImage'    => get_template_directory_uri() . '/assets/images/elitee.webp',
        'heroImageMobile' => get_template_directory_uri() . '/assets/case-studies/elite-mobile.webp',
        'heroFocus'       => 'center center',
        'heroFocusMobile' => 'center center',
        'gallery'      => [ 
            get_template_directory_uri() . '/assets/case-studies/elite-mission-hosp.webp',
            get_template_directory_uri() . '/assets/images/elitedr.webp',
            get_template_directory_uri() . '/assets/images/elitesp.webp'
        ],
        'galleryUrls'  => [
            'elitemissionhospital.com/doctors',
            'elitemissionhospital.com/departments'
        ],
        'galleryTitles' => [
            'Find Your Doctor Portal',
            'Speciality & Department Directory'
        ],
        'intro'        => 'Elite Mission Hospital has been serving Thrissur and central Kerala since 1979 — today running 30+ specialities, 80+ consulting doctors, and NABH-accredited care. A hospital with this much depth needed a website that could organise all of it without overwhelming the patient trying to find one doctor, one department, one answer. DigiBeat built that site from the ground up on WordPress.',
        'sections'     => [
            [
                'heading' => 'A Legacy Hospital Needed a Website That Matched Its Scale',
                'body'    => 'Elite Mission isn\'t a single-department clinic — it\'s a full-scale multi-specialty hospital with an academy, a nursing college, international patient services, and a hospital-wide accreditation story (NABH, ISO 9001:2015) to tell. The challenge wasn\'t just building pages — it was structuring 30+ specialities and 80+ doctor profiles so a first-time visitor could still find what they need in seconds.'
            ],
            [
                'heading' => 'Structure Over Clutter',
                'body'    => 'The real engineering problem on a hospital this size isn\'t the number of pages — it\'s making sure none of them feel buried. We built the navigation and speciality architecture specifically so a patient landing on any page is never more than two clicks from booking an appointment or finding the right doctor.'
            ]
        ],
        'requirements' => [
            'Organise 30+ medical specialities and subspecialities into a navigable structure without a cluttered menu',
            'Give every doctor a discoverable, searchable profile — by name and by speciality',
            'Build a dedicated appointment and enquiry flow to reduce dependency on phone bookings',
            'Present accreditation and credibility signals (NABH, ISO, Intertek) prominently for trust-building',
            'Support an active content engine — blog and health guides — for ongoing SEO and patient education',
            'Link satellite services (International Patients, Health Packages, Careers, Elite Academy) under one cohesive experience'
        ],
        'solution'     => [
            'A <b>structured speciality architecture</b> covering 30+ departments — from Cardiology and Neurosurgery to Rheumatology and Clinical Psychology — each with its own dedicated page',
            'A searchable <b>"Find Your Doctor" system</b> spanning 80+ doctor profiles, filterable by name and speciality',
            'A dedicated <b>"Get an Appointment" flow</b> alongside a "Make an Enquiry" path for non-urgent queries',
            'A <b>Health Care Packages module</b> for pre-priced checkup bundles — a conversion path most competitor hospital sites skip entirely',
            '<b>Accreditation and credibility placement</b> (NABH, ISO 9001:2015, Intertek) built into the homepage and About section',
            'A <b>content-ready blog architecture</b> already publishing patient-education articles on a consistent schedule',
            '<b>International Patient and Health Insurance sections</b> tailored to two distinct visitor intents',
            '<b>WhatsApp click-to-chat, video testimonials, and multi-line contact routing</b> (general enquiry vs. doctor\'s booking) for faster patient response',
            'Integrated satellite links to <b>Elite Academy and the hospital\'s careers portal</b>, kept visually consistent with the core brand'
        ],
        'technologies' => 'Built on WordPress with a custom speciality/doctor content structure, optimised for scale across 30+ department pages and 80+ profiles, with a content architecture designed to support ongoing blog publishing and SEO growth.',
        'stats'        => [
            ['value' => '30+',  'label' => 'Medical specialities & subspecialities, each with a dedicated page'],
            ['value' => '80+',  'label' => 'Doctor profiles, searchable by name and speciality'],
            ['value' => '1979', 'label' => 'Year established — a legacy hospital with a modern digital presence']
        ],
        'results'      => [
            'A patient can find any doctor or department in <b>two clicks or fewer</b> from any page',
            '<b>30+ speciality pages</b> live at launch — each optimised for search and patient discovery',
            '<b>80+ doctor profiles</b> fully searchable by name and speciality',
            'Appointment and enquiry flows live and generating bookings at launch',
            'NABH, ISO 9001:2015, and Intertek accreditations prominently communicated for instant trust',
            'International Patient and Health Package sections serving two high-intent visitor segments'
        ]
    ]
];