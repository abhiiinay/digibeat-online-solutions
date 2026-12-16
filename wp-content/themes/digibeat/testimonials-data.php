<?php
/**
 * testimonials-data.php — Single source of truth for all client testimonials
 *
 * Adding, modifying, or reordering testimonials here automatically updates both:
 * 1. The Homepage ("What People Say" slider & drawer in front-page.php)
 * 2. The Testimonials Page (grid & drawer in testimonials.php)
 */

if (!function_exists('youtube_id')) {
    function youtube_id($url) {
        if ($url && preg_match('/(?:youtube\.com\/embed\/|youtu\.be\/|v=)([A-Za-z0-9_-]{11})/', $url, $m)) {
            return $m[1];
        }
        return null;
    }
}

if (!function_exists('youtube_id_t')) {
    function youtube_id_t($url) {
        return youtube_id($url);
    }
}

$theme_uri = function_exists('get_template_directory_uri') ? get_template_directory_uri() : '';

$testimonials = [
    [
        'id'         => 'saji-mathew',
        'photo'      => $theme_uri . '/assets/testimonials/saji.webp',
        'hero_image' => $theme_uri . '/assets/works/bmh-testimonial-banner.webp',
        'quote'      => 'Digibeat has been providing web hosting and related services for Baby Memorial Hospitals for many years. We are highly satisfied with their professionalism, technical expertise, and commitment to delivering reliable services. Their team is responsive, dependable, and always willing to support our requirements promptly. We appreciate their consistent service quality and look forward to our continued association.',
        'name'       => 'Mr. Saji Mathew',
        'title'      => 'Group CTO, Baby Memorial Hospitals',
        'tag'        => 'IT Support',
        'tagline'    => '',
        'accent'     => 'purple',
        'video'      => '',
        'site'       => 'https://babymemorialhospital.in',
    ],
    [
        'id'         => 'dr-alk',
        'photo'      => $theme_uri . '/assets/testimonials/dralk-card.webp',
        'hero_image' => $theme_uri . '/assets/works/dr-alk-website.webp',
        'quote'      => 'We used the services of Digibeat for website development and I\'m really glad with the outcome. They clearly understood what I needed, gave cutting edge suggestions, and delivered high quality service, certainly in time and within our budget. I highly recommend Digibeat Online Solutions to anyone looking for web development services.',
        'name'       => 'Dr. Abdul Latheef Kiliyanni',
        'title'      => 'Founder, Alk Academy',
        'tag'        => 'Web Development',
        'tagline'    => 'A seamless website experience built on trust, speed, and precision.',
        'accent'     => 'purple',
        'video'      => '',
        'site'       => 'https://dralk.com',
    ],
    [
        'id'         => 'mr-ajith',
        'photo'      => $theme_uri . '/assets/testimonials/ajith.webp',
        'hero_image' => $theme_uri . '/assets/case-studies/snims-homep.webp',
        'quote'      => 'Very satisfied with the work done by DigiBeat Online Solutions. The team redesigned our website to be faster, mobile-friendly, and more modern. They listened to our requirements, delivered on time, and were very responsive during the process. Highly recommended for reliable web development.',
        'name'       => 'Mr. Ajith',
        'title'      => 'Head, IT Department, SNIMS Ernakulam',
        'tag'        => 'Website Redesign',
        'tagline'    => 'A faster, modern web presence for a leading multi-specialty hospital.',
        'accent'     => 'navy',
        'video'      => '',
        'site'       => 'https://snims.org',
    ],
    [
        'id'         => 'dr-sameeha',
        'photo'      => $theme_uri . '/assets/testimonials/drs.webp',
        'hero_image' => '', // Falls back to photo in drawer
        'quote'      => 'I\'m truly impressed by the outstanding work done by Digibeat Online Solutions in creating my website. Their team was highly professional, creative, and responsive to every detail I envisioned.',
        'name'       => 'Dr. Sameeha N',
        'title'      => 'Chief Consultant, Dr. Sameeha\'s Homoeo Home',
        'tag'        => 'Web Design',
        'tagline'    => 'A polished, professional digital home for a leading homoeopathic practice.',
        'accent'     => 'mint',
        'video'      => '',
        'site'       => 'https://drsameeha.com',
    ],
    [
        'id'         => 'mr-kamal',
        'photo'      => $theme_uri . '/assets/testimonials/kamal.webp',
        'hero_image' => $theme_uri . '/assets/works/bmh-a-website.webp',
        'quote'      => 'Efficient and responsive web support provided by DigiBeat for Baby Memorial Hospital for past many years. Always quick to resolve issues and maintain smooth digital operations.',
        'name'       => 'Mr. Kamal K',
        'title'      => 'Senior Manager, Baby Memorial Hospitals',
        'tag'        => 'IT Support',
        'tagline'    => 'Years of reliable digital operations and rapid-response support.',
        'accent'     => 'purple',
        'video'      => '',
        'site'       => 'https://babymemorialhospital.in',
    ],
    [
        'id'         => 'dinoop',
        'photo'      => $theme_uri . '/assets/testimonials/dinoop-elite.webp',
        'hero_image' => $theme_uri . '/assets/works/elite-mission-website.webp',
        'quote'      => 'As a representative of Elite Mission Hospital, I am pleased to share my appreciation for the professionalism, commitment, and quality of service demonstrated by the team. Their organised approach, effective coordination, responsiveness, and dedication to maintaining high standards are truly commendable',
        'name'       => 'Mr. Dinoop',
        'title'      => 'Manager - Operations, Elite Mission Hospital',
        'tag'        => 'Website Development',
        'tagline'    => '',
        'accent'     => 'purple',
        'video'      => '',
        'site'       => 'https://elitemissionhospital.com',
    ],
    [
        'id'         => 'dr-balagopal-venugopal',
        'photo'      => $theme_uri . '/assets/testimonials/dr_balagopal.webp',
        'hero_image' => $theme_uri . '/assets/works/cac-website.webp',
        'quote'     => 'We have had a wonderful experience working with Digibeat Solutions. Our very first website for Coimbatore Ayurvedic Centre was developed by their team, and we once again trusted them with its recent redesign and relaunch.<br><br>
                        A special appreciation to Mr. Rashid, who led the team with great dedication and professionalism. They patiently understood our requirements, ideas, and suggestions while also contributing their own valuable recommendations to bring out the best possible result.<br><br>
                        Although we are based in Oman and their team operates from India, distance was never a barrier. Their prompt communication, round-the-clock availability, and continuous support made us feel as though they were right here with us. This is exactly why we chose to work with them again, despite having options closer to home.<br><br>
                        They also extended valuable technical support for our web application, showing the same commitment and willingness to help. What we appreciate most is that their responsibility doesn\'t end with project delivery. They genuinely care about their work and their clients.<br><br>
                        Highly recommended without hesitation! A dedicated, trustworthy, and hardworking team that truly deserves five stars. Special thanks to Mr. Rashid and the entire Digibeat Solutions team for their excellent work and continued support!',        
        'name'       => 'Dr. Balagopal Venugopal',
        'title'      => 'Chief Consultant, Coimbatore Ayurvedic Centre',
        'tag'        => 'Website Development',
        'tagline'    => '',
        'accent'     => 'purple',
        'video'      => '',
        'site'       => 'https://coimbatoreayurvediccentre.com/',
    ],
    [
        'id'         => 'junaid-pulluthodi',
        'photo'      => $theme_uri . '/assets/testimonials/junaid-pulluthodi.jpg',
        'hero_image' => $theme_uri . '/assets/works/archibay.webp',
        'quote'      => 'I had a great experience working with DigiBeat Online Solutions. The team is very professional, quick to respond, and really understands what a business needs online. They helped us with website development and digital marketing, and the results were better than expected. The designs are clean, the process was transparent, and they delivered on time. Highly recommend them if you’re looking for a reliable digital partner',
        'name'       => 'Mr.Junaid Pulluthodi',
        'title'      => 'Founder, Archibay Architects',
        'tag'        => 'Website Development',
        'tagline'    => '',
        'accent'     => 'purple',
        'video'      => '',
        'site'       => 'https://archibayarchitects.com/',
    ],
    [
        'id'         => 'shoukath-ali',
        'photo'      => $theme_uri . '/assets/testimonials/shoukath-ali.jpg',
        'hero_image' => $theme_uri . '/assets/works/markaz-awis.webp',
        'quote'      => 'Highly satisfied with DigiBeat Online Solutions! I had 2-3 websites built by them, and their work was brilliant. Excellent team and top-quality service!',
        'name'       => 'Mr.Shoukath Ali',
        'title'      => 'Administrative Officer - Markaz AWIS',
        'tag'        => 'Website Development',
        'tagline'    => '',
        'accent'     => 'purple',
        'video'      => '',
        'site'       => 'https://markazawis.in/',
    ],
    [
        'id'         => 'afsal',
        'photo'      => $theme_uri . '/assets/testimonials/afsal.jpg',
        'hero_image' => $theme_uri . '/assets/works/harvay.webp',
        'quote'      => 'Excellent institution for your web business need\'s.',
        'name'       => 'Mr.Afsal Kunnath',
        'title'      => 'Co-founder - Harvay International Medical Supplies LLC, UAE',
        'tag'        => 'Website Development',
        'tagline'    => '',
        'accent'     => 'purple',
        'video'      => '',
        'site'       => 'https://harvay.ae/',
    ],
    [
        'id'         => 'sharaj-ek',
        'photo'      => $theme_uri . '/assets/testimonials/sharaj-ek.jpg',
        'hero_image' => $theme_uri . '/assets/works/tree-health-care.webp',
        'quote'      => 'Great experience working with the team. They delivered a clean, fast, and professional website exactly as we wanted.',
        'name'       => 'Mr.Muhammed Shahraj EK',
        'title'      => 'Managing Partner - Tree Health Care',
        'tag'        => 'Website Development',
        'tagline'    => '',
        'accent'     => 'purple',
        'video'      => '',
        'site'       => 'https://www.treehealthcentre.com/',
    ],
     [
        'id'         => 'fajar',
        'photo'      => $theme_uri . '/assets/testimonials/fajar.jpg',
        'hero_image' => $theme_uri . '/assets/works/hulul-tech.webp',
        'quote'      => 'We had an excellent experience working with this company. From the very beginning, they were incredibly supportive and took the time to understand our company’s requirements before creating an outstanding website that perfectly matched our expectations.<br><br>
                        What makes them truly exceptional is their continued support even after the website was completed. They are always available whenever we need assistance, and they regularly help us with updates, including adding promotional posters and making necessary changes to the website.<br><br>
                        Their professionalism, dedication, responsiveness, and commitment to customer satisfaction are truly commendable.<br><br>
                        I would highly recommend this company without a second thought. 100% recommended!<br>
                        Keep up the excellent work!',
        'name'       => 'Mr.Fajar Pantheerpadam',
        'title'      => 'Managing Partner - Hulul Tech, Saudi Arabia',
        'tag'        => 'Website Development',
        'tagline'    => '',
        'accent'     => 'purple',
        'video'      => '',
        'site'       => 'https://hululkitchen.sa/',
    ],
    [
        'id'         => 'vijeesh',
        'photo'      => $theme_uri . '/assets/testimonials/vijeesh.jpg',
        'hero_image' => $theme_uri . '/assets/works/primeston.webp',
        'quote'      => 'Digibeat has been providing online services to us at Prime Ston since 2022, and we’re very happy with their excellent service and continued support. We truly appreciate their dedication and value our association with them. Highly recommended!',
        'name'       => 'Mr. Vijeesh Sasidharan',
        'title'      => 'Founder, Prime Ston',
        'tag'        => 'Website Development',
        'tagline'    => '',
        'accent'     => 'purple',
        'video'      => '',
        'site'       => 'https://primestone.co.in/',
    ],
    [
        'id'         => 'swadeque',
        'photo'      => $theme_uri . '/assets/testimonials/swadeque.webp',
        'hero_image' => $theme_uri . '/assets/case-studies/rcfi.webp',
        'quote'      => 'Our experience working with DigiBeats for the development and implementation of the Management Information System (MIS) for our organization has been extremely positive and satisfactory.<br><br>
                        As an organization managing multiple projects, programmes, beneficiaries, and operational activities, we required a comprehensive, reliable, and user-friendly MIS solution. DigiBeats has played an important role in streamlining our organizational processes through its customized MIS solutions.<br><br>
                        The team has developed and delivered various modules tailored to our specific organizational requirements, helping us improve project management, data management, monitoring, reporting, and overall operational efficiency. Their ability to understand our complex workflows and translate them into practical digital solutions has been particularly impressive.<br><br>
                        One of the most appreciable aspects of DigiBeats is their professional approach, technical expertise, commitment, and willingness to understand our requirements in detail. The team has been responsive to our feedback and consistently worked towards improving the system to meet our evolving organizational needs.<br><br>
                        Their solutions have significantly enhanced our ability to manage information, monitor project progress, maintain accurate records, and make informed decisions. We particularly appreciate their attention to detail, timely support, and dedication to delivering quality solutions.<br><br>
                        We highly recommend DigiBeats to organizations looking for reliable, customized software development, MIS solutions, and digital transformation services. We look forward to continuing our association with them.',
        'name'       => 'Mr.Swadeque E K',
        'title'      => 'Chief Operating Officer (COO), RCFI India',
        'tag'        => 'Custom Website Development',
        'tagline'    => '',
        'accent'     => 'purple',
        'video'      => '',
        
    ],
];

if (!function_exists('digibeat_get_testimonials')) {
    function digibeat_get_testimonials() {
        global $testimonials;
        return $testimonials;
    }
}

