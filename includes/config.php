<?php
// Global site configuration
$site = [
  'name'    => 'srinivasa services pvt ltd',
  'short'   => 'Srinivasa Service',
  'tagline' => 'Trained Manpower. Trusted Performance.',
  'phone'   => '+91 98484 81741',
  'email'   => 'srinivasasvs548@gmail.com',
  'address' => 'H.No. 13-5, Yadava Nagar, Malkajgiri, Backside Sairam Theatre, Hyderabad - 500 047.',
  'hours'   => 'Mon - Sat, 9:00 AM - 7:00 PM',
  'contacts' => [
    ['name' => 'Suthari Vijay Kumar', 'role' => 'Co-Founder & Director', 'phone' => '+91 98484 81741', 'image' => 'assets/images/Suthari Vijay Kumar.jpeg'],
    ['name' => 'Suthari Radhika', 'role' => 'Founder & Managing Director', 'phone' => '+91 98484 81743', 'image' => 'assets/images/Suthari Radhika.jpeg'],
  ],
];

$services = [
  [
    'icon'  => 'broom',
    'image' => 'assets/images/House keeping services.png',
    'title' => 'House Keeping Services',
    'desc'  => 'Trained housekeeping teams for offices, malls, hospitals, factories and residential complexes with daily audits and supervisor oversight.',
    'points'=> ['Daily / deep cleaning', 'Trained & uniformed staff', 'Eco-friendly consumables'],
  ],
  [
    'icon'  => 'shield',
    'image' => 'assets/images/Security guard services.png',
    'title' => 'Security Guard Services',
    'desc'  => 'Licensed, background-verified security guards deployed round the clock with strict post orders and shift discipline.',
    'points'=> ['24x7 shift coverage', 'PSARA compliant staffing', 'Incident reporting'],
  ],
  [
    'icon'  => 'user',
    'image' => 'assets/images/care taker.png',
    'title' => 'Care Taker Services',
    'desc'  => 'Reliable caretakers for apartments, villas, guest houses and commercial premises handling upkeep and day-to-day facility needs.',
    'points'=> ['Residential & commercial', 'Verified profiles', 'Flexible duty hours'],
  ],
  [
    'icon'  => 'badge',
    'image' => 'assets/images/Manned guarding.png',
    'title' => 'Manned Guarding',
    'desc'  => 'Structured manned guarding programs including access control, patrolling, gate management and emergency response.',
    'points'=> ['Access & visitor control', 'Patrol beat systems', 'Supervisory audits'],
  ],
  [
    'icon'  => 'layers',
    'image' => 'assets/images/House keeping services.png',
    'title' => 'House Keeping Integration',
    'desc'  => 'Single-window integrated facility management combining housekeeping, pantry, technical help and material management.',
    'points'=> ['Integrated FM model', 'Consumables management', 'SLA driven delivery'],
  ],
  [
    'icon'  => 'cctv',
    'image' => 'assets/images/System support & CCTV.png',
    'title' => 'System Support & CCTV',
    'desc'  => 'CCTV installation, monitoring and IT/system support to keep your surveillance and desktop infrastructure always live.',
    'points'=> ['CCTV supply & install', 'Central monitoring', 'On-site IT support'],
  ],
  [
    'icon'  => 'star',
    'image' => 'assets/images/Events services.png',
    'title' => 'Events Services',
    'desc'  => 'End-to-end event manpower — ushers, crowd control, registration desks, housekeeping and post-event cleanup.',
    'points'=> ['Corporate & social events', 'Crowd management', 'Same-day mobilisation'],
  ],
  [
    'icon'  => 'muscle',
    'image' => 'assets/images/Bouncers providing.png',
    'title' => 'Bouncers Providing',
    'desc'  => 'Physically trained, well-groomed bouncers for clubs, pubs, concerts, weddings and VIP protection duties.',
    'points'=> ['Trained & disciplined', 'Club / concert duty', 'VIP escort available'],
  ],
  [
    'icon'  => 'briefcase',
    'image' => 'assets/images/Non IT jobs providing.png',
    'title' => 'Non-IT Jobs Providing',
    'desc'  => 'Recruitment and staffing for non-IT roles across facility, retail, logistics, hospitality and industrial sectors.',
    'points'=> ['Bulk hiring support', 'Screened candidates', 'Payroll compliance'],
  ],
];

function icon($name) {
  $s = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">';
  $p = [
    'broom'    => '<path d="M19 4 9 14"/><path d="M6 11l7 7"/><path d="M4 20c1-4 2-6 5-7l3 3c-1 3-3 4-7 5z"/>',
    'shield'   => '<path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/><path d="M9.5 12l2 2 3.5-4"/>',
    'user'     => '<circle cx="12" cy="8" r="3.5"/><path d="M5 20c1.2-3.6 3.8-5.4 7-5.4S17.8 16.4 19 20"/>',
    'badge'    => '<circle cx="12" cy="9" r="5"/><path d="M8.5 13.5 7 21l5-2.5L17 21l-1.5-7.5"/>',
    'layers'   => '<path d="M12 3 3 8l9 5 9-5z"/><path d="m3 13 9 5 9-5"/>',
    'cctv'     => '<path d="M3 7h12l4 3-1.5 4H5z"/><path d="M8 14v3a3 3 0 0 0 3 3"/><circle cx="19" cy="19" r="2"/>',
    'star'     => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1-5.4-2.9L6.6 20l1-6.1L3.2 9.5l6.1-.9z"/>',
    'muscle'   => '<path d="M4 20v-4a5 5 0 0 1 5-5h2V7a3 3 0 0 1 6 0v3a6 6 0 0 1-6 6H9"/><path d="M4 20h10"/>',
    'briefcase'=> '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/><path d="M3 12h18"/>',
    'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2.2 2A16 16 0 0 1 3 6.2 2 2 0 0 1 5 4z"/>',
    'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
    'pin'      => '<path d="M12 21s7-5.5 7-11a7 7 0 1 0-14 0c0 5.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
    'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'check'    => '<path d="m5 12 4.5 4.5L19 7"/>',
  ];
  return $s . ($p[$name] ?? '') . '</svg>';
}
