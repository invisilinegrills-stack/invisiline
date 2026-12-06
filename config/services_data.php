<?php
declare(strict_types=1);

/**
 * Complete SEO-optimized catalog for all 8 Invisiline service verticals across India.
 * Note: Technical specifications and warranty options depend on selected material grade
 * (e.g., Garware HDPE/Nylon or SS 316/304) and site conditions, confirmed per quotation.
 */
function nivas_services(): array
{
    return [
        'safety-nets' => [
            'slug' => 'safety-nets',
            'name' => 'Safety Nets',
            'short_name' => 'Safety Nets',
            'icon' => 'shield',
            'image' => 'assets/images/service-safety-nets.jpg',
            'image_alt' => 'High-rise residential balcony protected with knotted nylon child safety net and anchored border rope',
            'seo_title' => 'Balcony & Children Safety Nets — Supply & Fitting | Invisiline',
            'seo_description' => 'Heavy-duty Garware nylon balcony safety nets, children & pet protection, duct & construction catch nets across India (Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala). Call +91 63092 48353.',
            'keywords' => 'balcony safety nets, children safety nets, pet safety net, monkey safety net, safety nets Bengaluru, safety nets Hyderabad, safety nets Chennai, safety nets Pune, safety nets Mumbai, Garware safety net',
            'headline' => 'Balcony, Children & Building Safety Nets',
            'tagline' => 'Practical perimeter netting solutions designed to add an extra layer of protection for balconies, stairs, ducts and work sites.',
            'summary' => 'High-rise living demands reliable perimeter caution for families with young children, pets and open utility voids. Invisiline installs and supplies heavy-duty Garware nylon and HDPE safety netting customized to your property structure.',
            'overview_paragraphs' => [
                'Standard balcony railings and wide stairwells in apartments often leave vertical gaps or climbable ledges that worry families with toddlers and pets. Similarly, deep service ducts and multi-storey construction perimeters require containment against dropped objects and accidental slips.',
                'We match twine thickness, knot strength, border rope diameter and anchor spacing specifically to the intended residential, institutional or construction requirement.'
            ],
            'highlights' => [
                'High-tenacity knotted nylon and braided HDPE options',
                'Heavy-duty perimeter border ropes & corrosion-resistant anchors',
                'Options tailored for children, pets, ducts and work sites',
                'Clear specification guidance — honest product grade matching',
            ],
            'sub_services' => [
                ['title' => 'Children Safety Nets', 'desc' => 'Tightly tensioned, closely spaced balcony and corridor safety nets providing added peace of mind for families.'],
                ['title' => 'Balcony Safety Nets', 'desc' => 'Full-height balcony netting shielding against accidental falls of toys, household items or pets.'],
                ['title' => 'Window & Staircase Safety Nets', 'desc' => 'Protective infill netting for open stair railings, duplex voids and low-sill apartment windows.'],
                ['title' => 'Duct & Shaft Safety Nets', 'desc' => 'Strong horizontal and vertical shaft nets covering open internal utility wells and skylight voids.'],
                ['title' => 'Terrace & Parapet Nets', 'desc' => 'Extended perimeter netting raised above low terrace parapets for apartments, hostels and schools.'],
                ['title' => 'Construction & Debris Safety Nets', 'desc' => 'Heavy-duty perimeter containment netting to help catch tools and debris on active building sites.'],
                ['title' => 'Monkey Safety Nets', 'desc' => 'Reinforced thicker-gauge netting engineered to deter monkeys from entering open balconies and terraces.'],
            ],
            'materials' => [
                ['name' => 'Garware Twisted Nylon Safety Net', 'spec' => 'High-tenacity knotted nylon in multiple twine thicknesses (e.g. 1.5mm–2.5mm+ options)', 'best_for' => 'Balcony, children & staircase safety applications'],
                ['name' => 'Heavy-Duty Braided HDPE Net', 'spec' => 'Weather-resistant UV-treated braided cord with high abrasion resistance', 'best_for' => 'Terraces, monkey deterrence & exposed facades'],
                ['name' => 'Construction Debris / Catch Net', 'spec' => 'Layered HDPE mesh + braided safety rope border', 'best_for' => 'Building scaffolding & construction perimeters'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Site & Structural Check', 'desc' => 'We inspect wall concrete strength, railing height, anchor points and intended load exposure.'],
                ['step' => '02', 'title' => 'Grade Selection', 'desc' => 'Appropriate twine gauge, mesh opening size and border rope thickness are finalized with you.'],
                ['step' => '03', 'title' => 'Heavy Anchor Fixing', 'desc' => 'Expansion fasteners and stainless eye hooks are anchored at calculated intervals around the opening.'],
                ['step' => '04', 'title' => 'Perimeter Tensioning & Review', 'desc' => 'The net is laced cleanly onto the border rope, tensioned evenly and inspected across every tie point.'],
            ],
            'faqs' => [
                ['q' => 'What is the difference between a pigeon net and a balcony safety net?', 'a' => 'Pigeon nets use lighter, thinner twine optimized for low visibility against birds, whereas safety nets use significantly thicker knotted nylon or braided HDPE twine with heavier perimeter ropes and denser anchoring.'],
                ['q' => 'Are residential balcony safety nets the same as certified industrial fall-arrest equipment?', 'a' => 'No. Standard residential balcony and child safety nets are protective enclosures and should not automatically be treated as certified industrial OSHA/IS fall-arrest systems. If a commercial project requires certified fall-arrest testing, specify that upfront so suitable certified systems can be discussed.'],
                ['q' => 'Can safety nets also keep pigeons out at the same time?', 'a' => 'Yes, when selected with an appropriate mesh size (typically 35–40 mm or finer depending on bird species), a balcony safety net provides dual child-safety and bird-exclusion functionality.'],
                ['q' => 'How is warranty handled on safety nets?', 'a' => 'Warranty coverage varies by the chosen Garware or nylon/HDPE product grade, UV exposure and installation conditions. Exact applicable warranty terms are clearly stated on your quotation.'],
            ],
            'related' => ['invisible-grills', 'pigeon-nets', 'sports-nets', 'bird-nets'],
        ],
        'pigeon-nets' => [
            'slug' => 'pigeon-nets',
            'name' => 'Pigeon Nets',
            'short_name' => 'Pigeon Nets',
            'icon' => 'pigeon',
            'image' => 'assets/images/service-pigeon-nets.jpg',
            'image_alt' => 'Modern apartment balcony fitted with clean UV-stabilized pigeon protection netting',
            'seo_title' => 'Pigeon Nets for Balcony, AC & Ducts | Free Quote — Invisiline',
            'seo_description' => 'Garware UV-stabilized pigeon net installation & material supply for balconies, windows, AC units & ducts all over India (Bengaluru, Hyderabad, Chennai, Pune, Mumbai & Kerala). Call +91 63092 48353.',
            'keywords' => 'pigeon nets, balcony pigeon net installation, pigeon nets near me, pigeon nets Bengaluru, pigeon nets Hyderabad, pigeon nets Chennai, pigeon nets Pune, pigeon nets Mumbai, pigeon nets Kerala, Garware pigeon net',
            'headline' => 'Pigeon Net Installation & Material Supply',
            'tagline' => 'Keep pigeons out of balconies, windows, AC units and utility ducts while preserving sunlight and airflow.',
            'summary' => 'Pigeons nesting in balconies, AC ledges and ventilation ducts create persistent hygiene, odour and maintenance issues. Invisiline supplies and installs UV-stabilized Garware HDPE and nylon pigeon nets tailored to apartment openings without blocking natural light.',
            'overview_paragraphs' => [
                'Open residential balconies, utility spaces and outdoor AC platforms quickly become sheltered roosting spots for pigeons. Over time, droppings stain tiles, corrode metal AC brackets, clog drain outlets and trigger respiratory discomfort for residents.',
                'Our pigeon protection netting forms a clean, unobtrusive physical barrier across your opening. Depending on architectural clearance and sun exposure, we offer transparent-look monofilament HDPE or braided knotted netting options anchored neatly with stainless hooks and perimeter rope.'
            ],
            'highlights' => [
                'Maintains natural daylight and cross-ventilation',
                'Garware UV-stabilized HDPE & nylon grade options',
                'Non-harmful bird exclusion — keeps birds out safely',
                'Material supply, installation-only, or turnkey options',
            ],
            'sub_services' => [
                ['title' => 'Balcony Pigeon Nets', 'desc' => 'Custom-measured perimeter netting anchored cleanly from slab soffit to balcony parapet without drilling excess holes.'],
                ['title' => 'Window & Ventilator Nets', 'desc' => 'Fine-mesh window netting allowing windows to remain open for fresh air while keeping pigeons and crows outside.'],
                ['title' => 'AC Outdoor Unit Pigeon Nets', 'desc' => 'Removable or hinged-access netting around split-AC compressors so technicians can service units effortlessly.'],
                ['title' => 'Duct & Shaft Area Nets', 'desc' => 'Vertical and horizontal shaft sealing for apartment utility ducts, preventing nesting across multi-floor voids.'],
                ['title' => 'Terrace & Open Area Nets', 'desc' => 'Large-span overhead netting for open terraces, setbacks, pergolas and courtyard cutouts.'],
                ['title' => 'Building-Covering Pigeon Nets', 'desc' => 'Facade and elevation exclusion nets for commercial complexes, hospitals, warehouses and institutions.'],
            ],
            'materials' => [
                ['name' => 'Garware HDPE Monofilament Net', 'spec' => 'UV-stabilized virgin HDPE, lightweight & low visibility', 'best_for' => 'Sunny residential balconies & windows'],
                ['name' => 'Braided Nylon / HDPE Knotted Net', 'spec' => 'High-tenacity twisted twine options in custom mesh sizes', 'best_for' => 'Duct shafts, commercial ledges & windy terraces'],
                ['name' => 'Perimeter Anchor Hardware', 'spec' => 'Marine-grade border rope, rust-resistant screw hooks & nylon ties', 'best_for' => 'Secure tensioning across concrete & UPVC frames'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Opening Assessment', 'desc' => 'Share photos or schedule a site visit to check balcony geometry, AC access and sun exposure.'],
                ['step' => '02', 'title' => 'Mesh & Material Selection', 'desc' => 'Choose the appropriate Garware HDPE or nylon mesh thickness and colour to blend with your facade.'],
                ['step' => '03', 'title' => 'Clean Anchoring', 'desc' => 'Hooks and perimeter cord are aligned cleanly along concrete edges and secured at uniform tension.'],
                ['step' => '04', 'title' => 'Tension & Gap Check', 'desc' => 'Every corner and AC pipe pass-through is inspected to ensure zero gaps remain for bird entry.'],
            ],
            'faqs' => [
                ['q' => 'Does a pigeon net block sunlight or breeze on my balcony?', 'a' => 'No. Fine-gauge UV-stabilized pigeon nets are engineered with open mesh spacing that lets natural daylight and breeze pass freely while stopping birds.'],
                ['q' => 'Can I access my AC outdoor unit after net installation?', 'a' => 'Yes. We can configure detachable fasteners or neat access edges around outdoor AC units so routine AC servicing remains easy.'],
                ['q' => 'Do you supply pigeon net material without installation?', 'a' => 'Yes. Invisiline offers material-only supply, installation-only labour support, and complete material-plus-installation packages across India.'],
                ['q' => 'How is pigeon net installation priced?', 'a' => 'Pricing depends on total square footage, mesh grade (such as Garware HDPE vs heavier knotted twine), site height and accessibility. Contact us for a tailored quote.'],
            ],
            'related' => ['bird-nets', 'bird-spikes', 'safety-nets', 'invisible-grills'],
        ],
        'invisible-grills' => [
            'slug' => 'invisible-grills',
            'name' => 'Invisible Grills',
            'short_name' => 'Invisible Grills',
            'icon' => 'grill',
            'image' => 'assets/images/service-invisible-grills.jpg',
            'image_alt' => 'Close-up of tensioned stainless steel invisible grill cables in dark architectural aluminium track',
            'seo_title' => 'Invisible Grills (SS 316 & 304) for Balconies | Invisiline',
            'seo_description' => 'Sleek SS 316 marine & 304 stainless steel invisible grills for balconies, windows & staircases across India (Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala). Free quote: +91 63092 48353.',
            'keywords' => 'Invisiline invisible grills, balcony invisible grill, window invisible grill, invisible grill Bengaluru, invisible grill Hyderabad, invisible grill Chennai, invisible grill Pune, invisible grill Mumbai, 316 stainless steel invisible grill',
            'headline' => 'Modern Stainless-Steel Invisible Grills',
            'tagline' => 'Architectural stainless-steel cable barriers that preserve unobstructed views, ventilation and contemporary apartment aesthetics.',
            'summary' => 'Traditional iron box grills can make modern balconies feel caged and spoil apartment elevations. Invisiline installs slim, tensioned stainless-steel cable invisible grills housed in precision aluminium mounting tracks.',
            'overview_paragraphs' => [
                'Invisible grills use thin yet high-tensile multi-strand stainless-steel cables (commonly nylon-coated for smooth touch and corrosion resistance) spaced cleanly at 2-inch or 3-inch intervals inside heavy-duty aluminium profiles.',
                'Ideal for upscale apartments, villas and commercial facades where HOA/society elevation rules restrict bulky MS grills, invisible grills offer open sightlines, easy cleaning and quick emergency release options where required.'
            ],
            'highlights' => [
                'Unobstructed skyline & garden views with modern aesthetics',
                'SS 316 marine-grade & SS 304 stainless cable options',
                'Powder-coated aluminium tracks in white, black or bronze',
                'Vertical or horizontal cable layouts with optional stiffener wire',
            ],
            'sub_services' => [
                ['title' => 'Balcony Invisible Grills', 'desc' => 'Floor-to-ceiling or parapet-to-ceiling vertical cable grills preserving panoramic apartment views.'],
                ['title' => 'Window Invisible Grills', 'desc' => 'Slim window frames with horizontal or vertical SS cables keeping rooms bright and airy without iron bars.'],
                ['title' => 'Staircase & Mezzanine Grills', 'desc' => 'Clean linear cable balustrades for duplex indoor staircases and double-height gallery spaces.'],
                ['title' => 'Open-Area & French Door Grills', 'desc' => 'Custom-fitted tracks for wide sliding glass openings, sit-outs and terrace openings.'],
                ['title' => 'Commercial & Hotel Facade Grills', 'desc' => 'Consistent architectural safety railings across offices, serviced apartments and commercial corridors.'],
            ],
            'materials' => [
                ['name' => 'SS 316 Marine-Grade Cable', 'spec' => '7x7 or 7x19 strand stainless core with clear/black nylon protective jacket (2.0mm–2.5mm+ options)', 'best_for' => 'Coastal & monsoon cities (Mumbai, Chennai, Kerala, Visakhapatnam) & high-humidity zones'],
                ['name' => 'SS 304 Grade Cable', 'spec' => 'High-tensile stainless steel cable with protective outer coating', 'best_for' => 'Inland residential apartments & dry indoor staircases'],
                ['name' => 'Heavy-Duty Aluminium Track', 'spec' => 'Extruded anodized/powder-coated aluminium channel with concealed fasteners & end caps', 'best_for' => 'Clean architectural finish matching UPVC/aluminium frames'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Laser Measurement', 'desc' => 'Exact height, width, parapet slope and ceiling slab alignment are measured on-site.'],
                ['step' => '02', 'title' => 'Track & Cable Spec', 'desc' => 'Confirm SS 316 vs 304 cable thickness, 2" or 3" spacing, and vertical/horizontal orientation.'],
                ['step' => '03', 'title' => 'Channel Anchoring', 'desc' => 'Aluminium tracks are anchored securely with stainless fasteners into concrete/masonry substrate.'],
                ['step' => '04', 'title' => 'Uniform Tensioning & Capping', 'desc' => 'Cables are tensioned evenly, fitted with cross-stiffeners if tall spans require, and sealed with neat cover strips.'],
            ],
            'faqs' => [
                ['q' => 'Can invisible grills also stop pigeons?', 'a' => 'Standard 2-inch cable spacing blocks large pigeons from squeezing through most spans, though very small gaps near corners or sides may still allow small birds. Where total bird exclusion is priority, combining or choosing fine pigeon netting may be recommended.'],
                ['q' => 'Should I choose SS 316 or SS 304 cables?', 'a' => 'For coastal and heavy-monsoon regions like Mumbai, Chennai, Kerala or Visakhapatnam — or exposed balconies facing rain — SS 316 offers superior rust resistance. For sheltered inland balconies in Bengaluru, Hyderabad or Pune, SS 304 is a cost-effective option.'],
                ['q' => 'Do tall balconies shake or bend when pushed?', 'a' => 'For spans taller than 7–8 feet, we incorporate subtle horizontal cross-stiffener wires to minimize cable deflection and maintain firm tension.'],
                ['q' => 'Will apartment associations allow invisible grills?', 'a' => 'Most modern gated communities prefer invisible grills over bulky MS grills because they maintain uniform exterior facade appearance from street level.'],
            ],
            'related' => ['safety-nets', 'pigeon-nets', 'cloth-hangers', 'shade-nets'],
        ],
        'cloth-hangers' => [
            'slug' => 'cloth-hangers',
            'name' => 'Cloth Hangers',
            'short_name' => 'Cloth Hangers',
            'icon' => 'hanger',
            'image' => 'assets/images/service-cloth-hangers.jpg',
            'image_alt' => 'Modern apartment utility area with ceiling-mounted stainless steel pulley cloth drying hanger',
            'seo_title' => 'Ceiling & Balcony Cloth Hangers — Supply & Setup | Invisiline',
            'seo_description' => 'Space-saving stainless steel ceiling pulley cloth hangers, balcony overhead dryers & wall racks supplied & installed across India (Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala). Call +91 63092 48353.',
            'keywords' => 'ceiling cloth hangers, balcony cloth hanger, pulley cloth dryer, cloth hangers Bengaluru, cloth hangers Hyderabad, cloth hangers Chennai, cloth hangers Pune, cloth hangers Mumbai, stainless steel cloth drying rack',
            'headline' => 'Space-Saving Ceiling & Balcony Cloth Hangers',
            'tagline' => 'Reclaim balcony floor space with smooth-gliding ceiling pulley drying rods, wall-mounted racks and custom utility hangers.',
            'summary' => 'Floor drying stands clutter compact apartment balconies and trip walkways. Invisiline supplies and installs rust-resistant ceiling pulley cloth hangers and wall-mounted drying systems that lift laundry neatly up out of the way.',
            'overview_paragraphs' => [
                'Our ceiling-mounted pulley systems allow you to lower each stainless-steel drying pipe individually to waist height, hang wet laundry effortlessly, and raise it cleanly toward the ceiling where warm air circulates fastest.',
                'Available in multiple pipe lengths (4 ft to 8 ft+) and configurations (3-pipe, 6-pipe or custom spans), we install neatly onto concrete ceilings, utility passages or side walls without damaging false ceilings.'
            ],
            'highlights' => [
                'Frees up 100% of balcony & utility floor area',
                'Independent pulley-operated stainless steel / aluminium rods',
                'Individual lowering & locking cleat for effortless lifting',
                'Smooth nylon/braided cords & corrosion-resistant brackets',
            ],
            'sub_services' => [
                ['title' => 'Ceiling Pulley Cloth Hangers', 'desc' => '6-pipe or custom ceiling-hung rods with individual rope controls and neat wall-mounted locking cleats.'],
                ['title' => 'Balcony Overhead Dryers', 'desc' => 'Tailored overhead racks mounted securely along narrow residential balconies above eye level.'],
                ['title' => 'Wall-Mounted Folding Racks', 'desc' => 'Compact accordion or drop-down wall racks ideal where overhead ceiling mounting isn’t feasible.'],
                ['title' => 'Utility Area Clothes Dryers', 'desc' => 'Heavy-duty multi-rod drying stations installed right above washing machines in utility corridors.'],
                ['title' => 'Motorised / Smart Dryers (On Request)', 'desc' => 'Remote-operated ceiling drying units subject to electrical provision and product availability.'],
            ],
            'materials' => [
                ['name' => 'Stainless Steel (202 / 304) Pipes', 'spec' => 'Rust-resistant hollow rods engineered to hold heavy wet laundry without sagging', 'best_for' => 'Long-term utility balconies & humid coastal homes'],
                ['name' => 'Anodised Aluminium Alloy Channels', 'spec' => 'Lightweight powder-coated brackets & smooth pulley wheels', 'best_for' => 'Corrosion-free overhead tracks & sleek interior look'],
                ['name' => 'High-Strength Braided Pulley Cord', 'spec' => 'UV & friction-resistant rope routed via dual wall cleats', 'best_for' => 'Smooth daily raising & lowering of heavy loads'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Ceiling & Clearance Check', 'desc' => 'Measure utility width, wall depth, door swing clearance and check for false ceilings.'],
                ['step' => '02', 'title' => 'Pipe Length & Count Selection', 'desc' => 'Pick 4 ft, 5 ft, 6 ft, 7 ft or 8 ft rods and 3-pipe or 6-pipe spacing based on family laundry volume.'],
                ['step' => '03', 'title' => 'Bracket & Pulley Fixing', 'desc' => 'Overhead pulley brackets and the side-wall locking cleat are drilled and anchored cleanly.'],
                ['step' => '04', 'title' => 'Load & Balance Test', 'desc' => 'Each rod is tested for smooth level travel, cleat locking security and tangle-free operation.'],
            ],
            'faqs' => [
                ['q' => 'Can ceiling cloth hangers be installed if I have a POP or gypsum false ceiling?', 'a' => 'Yes, provided anchor rods can reach the structural RCC slab above, or by opting for a wall-mounted folding dryer attached directly to load-bearing masonry walls.'],
                ['q' => 'How much weight can each rod carry?', 'a' => 'Standard stainless steel pulley rods are designed for typical daily wet family laundry distributed evenly across the pipe. Exact pipe gauge and capacity specs are provided with your selected model.'],
                ['q' => 'What sizes are available for small utility balconies?', 'a' => 'We offer compact 4-foot and 5-foot lengths as well as larger 6-foot to 8-foot installations, or staggered layouts around beams and doors.'],
            ],
            'related' => ['pigeon-nets', 'invisible-grills', 'shade-nets', 'safety-nets'],
        ],
        'sports-nets' => [
            'slug' => 'sports-nets',
            'name' => 'Sports Nets',
            'short_name' => 'Sports Nets',
            'icon' => 'sports',
            'image' => 'assets/images/service-sports-nets.jpg',
            'image_alt' => 'Outdoor box cricket practice net enclosure with green turf and taut high-density netting',
            'seo_title' => 'Cricket Practice & Box Cricket Sports Nets | Invisiline',
            'seo_description' => 'Custom Garware cricket practice nets, box cricket turf enclosures, ball-stop & volleyball nets all over India (Bengaluru, Hyderabad, Chennai, Pune, Mumbai, Kerala). Quote: +91 63092 48353.',
            'keywords' => 'cricket practice nets, box cricket nets, box cricket setup, sports nets Bengaluru, sports nets Hyderabad, sports nets Chennai, sports nets Pune, sports nets Mumbai, Garware cricket net',
            'headline' => 'Cricket Practice, Box Cricket & Sports Netting',
            'tagline' => 'High-impact sports enclosures, practice lanes and perimeter ball-stop netting for academies, schools, turfs and private grounds.',
            'summary' => 'Whether building a commercial box-cricket turf, school practice lane or residential terrace sports corner, Invisiline supplies and installs UV-stabilized Garware sports netting engineered to absorb repeated high-velocity ball impact.',
            'overview_paragraphs' => [
                'Sports netting faces constant kinetic shock from leather cricket balls, tennis balls, footballs and outdoor sun exposure. Choosing the wrong mesh size or low-grade twine leads to rapid tearing, sagging roofs and runaway balls.',
                'We supply both raw net material and complete turnkey pole-and-cable installations with high-tensile wire ropes, turnbuckles and reinforced corner gussets.'
            ],
            'highlights' => [
                'High-impact Garware HDPE & knotted nylon sports grades',
                'Custom dimensions for box cricket, academies & rooftops',
                'Heavy galvanized tension wires & perimeter borders',
                'Supplied as net rolls/panels or full turnkey installation',
            ],
            'sub_services' => [
                ['title' => 'Cricket Practice Nets', 'desc' => 'Dedicated single-lane or multi-lane batting and bowling practice cages with overhead roof coverage.'],
                ['title' => 'Box Cricket Turf Enclosures', 'desc' => 'Full commercial roof-and-wall box cricket netting designed for high-traffic rooftop and ground turfs.'],
                ['title' => 'Perimeter Ball-Stop Nets', 'desc' => 'High-elevation boundary netting behind goalposts and pitches to protect neighboring windows and roads.'],
                ['title' => 'Football & Futsal Nets', 'desc' => 'Heavy-cord boundary and goal nets resisting high-energy football strikes outdoors.'],
                ['title' => 'Volleyball & Badminton Nets', 'desc' => 'Regulation court nets and surrounding practice enclosure barriers for schools and residential clubs.'],
            ],
            'materials' => [
                ['name' => 'Garware Twisted HDPE Cricket Net', 'spec' => 'UV-treated knotted HDPE (2.0mm–3.0mm+ twine options, 40–48mm mesh)', 'best_for' => 'Cricket practice cages & box cricket roofs/walls'],
                ['name' => 'Heavy Nylon Impact Net', 'spec' => 'High elasticity knot-locked nylon absorbing hard leather-ball impact', 'best_for' => 'Professional cricket academies & indoor bowling bays'],
                ['name' => 'Galvanized Tension Cable & Turnbuckles', 'spec' => 'GI wire ropes with eye bolts, pulleys & steel pole clamps', 'best_for' => 'Keeping large commercial turf spans taut without mid-span sag'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Ground & Pole Layout', 'desc' => 'Measure pitch length, bay width, pole height and sun/wind direction across the turf or terrace.'],
                ['step' => '02', 'title' => 'Mesh Impact Specification', 'desc' => 'Select appropriate twine thickness and mesh aperture for leather balls, tennis balls or footballs.'],
                ['step' => '03', 'title' => 'GI Cable Rigging', 'desc' => 'Steel perimeter wire ropes are stretched between poles with turnbuckles to prevent sagging.'],
                ['step' => '04', 'title' => 'Net Hanging & Bottom Skirt', 'desc' => 'Side walls and roof panels are clipped cleanly along cables with weighted bottom skirts to prevent ball bounce-outs.'],
            ],
            'faqs' => [
                ['q' => 'What mesh size works best for cricket practice nets?', 'a' => 'A 40 mm to 45 mm square/diamond mesh reliably stops standard cricket and tennis balls while keeping airflow unobstructed across the enclosure.'],
                ['q' => 'Can you install box cricket nets on a commercial building rooftop?', 'a' => 'Yes. Rooftop box cricket setups use custom steel columns anchored safely without compromising waterproofing, paired with tall overhead roof netting.'],
                ['q' => 'Do you sell cricket net material directly to schools or contractors?', 'a' => 'Yes, we supply custom-cut and finished sports net panels across India, or provide complete on-site installation.'],
            ],
            'related' => ['shade-nets', 'safety-nets', 'bird-nets', 'pigeon-nets'],
        ],
        'bird-nets' => [
            'slug' => 'bird-nets',
            'name' => 'Bird Nets',
            'short_name' => 'Bird Nets',
            'icon' => 'bird',
            'image' => 'assets/images/service-bird-nets.jpg',
            'image_alt' => 'Apartment ventilation shaft cleanly sealed with black UV-treated HDPE bird exclusion netting',
            'seo_title' => 'Anti-Bird Nets for Ducts, Warehouses & Balconies | Invisiline',
            'seo_description' => 'Custom-mesh anti-bird netting for sparrows, pigeons & crows across utility ducts, warehouses, solar panels & balconies across India. Call +91 63092 48353.',
            'keywords' => 'bird nets, anti bird net, bird netting service, duct bird net, warehouse bird net, sparrow net, solar panel bird netting, bird net installation AP',
            'headline' => 'All-Species Bird Exclusion Netting',
            'tagline' => 'Tailored mesh apertures to block pigeons, sparrows, crows and mynas across residential ducts, roofs, warehouses and commercial spaces.',
            'summary' => 'While standard pigeon netting uses ~38–50 mm mesh, smaller birds like sparrows or bats require tighter 19–25 mm apertures. Invisiline selects exact bird-net grades matched to the nuisance species and opening size.',
            'overview_paragraphs' => [
                'Commercial warehouses, food processing bays, hospital courtyards, apartment pipe shafts and attic eaves often face nesting by diverse bird species beyond pigeons alone.',
                'Selecting the right mesh aperture, colour (black for minimum visual glare against dark shafts, white/stone for light ceilings) and UV treatment ensures clean, humane exclusion over years of outdoor weather.'
            ],
            'highlights' => [
                'Species-matched mesh sizes (from fine sparrow mesh to crow/pigeon mesh)',
                'UV-stabilized HDPE & nylon options for harsh Indian summers',
                'Ideal for factories, godowns, solar panels & deep shafts',
                'Available in black, translucent, green or stone-grey hues',
            ],
            'sub_services' => [
                ['title' => 'Ventilation Duct & Shaft Bird Nets', 'desc' => 'Full multi-storey vertical or top-cap shaft sealing protecting plumbing and exhaust risers.'],
                ['title' => 'Warehouse & Factory Shed Bird Nets', 'desc' => 'Under-truss and skylight bird exclusion keeping industrial inventory and cleanrooms hygienic.'],
                ['title' => 'Solar Panel Perimeter Bird Screening', 'desc' => 'Restricting birds from nesting underneath rooftop solar arrays without shading photovoltaic cells.'],
                ['title' => 'Sparrow & Small-Bird Fine Nets', 'desc' => 'Tighter 19–25 mm aperture netting tailored where sparrows or smaller birds enter balconies and eaves.'],
                ['title' => 'Balcony, Terrace & Courtyard Bird Nets', 'desc' => 'Clean everyday architectural protection for apartments, villas and commercial atriums.'],
            ],
            'materials' => [
                ['name' => 'Fine-Aperture HDPE Bird Net', 'spec' => 'Smaller mesh geometry (e.g. 20mm–25mm) for sparrows & small birds', 'best_for' => 'Food facilities, utility ducts & eaves'],
                ['name' => 'Standard Garware Bird Control Net', 'spec' => '38mm–50mm knotted/monofilament UV-treated HDPE', 'best_for' => 'Crows, pigeons & large architectural voids'],
                ['name' => 'Stainless Cable & Hog-Ring Rigging', 'spec' => 'Perimeter steel support wire for wide commercial spans', 'best_for' => 'Factories, godowns & long building setbacks'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Species & Entry Mapping', 'desc' => 'Identify whether sparrows, pigeons or crows are nesting and locate every roosting gap.'],
                ['step' => '02', 'title' => 'Aperture & Color Matching', 'desc' => 'Match mesh aperture to the smallest target bird and choose low-glare black or neutral twine.'],
                ['step' => '03', 'title' => 'Perimeter Wire Framing', 'desc' => 'Wide spans receive tensioned stainless/GI support lines along perimeter beams.'],
                ['step' => '04', 'title' => 'Zipper Access & Sealing', 'desc' => 'Optional maintenance zippers or access clips are added near pipes, valves or HVAC units.'],
            ],
            'faqs' => [
                ['q' => 'How is a Bird Net different from a Pigeon Net?', 'a' => 'Pigeon nets specifically target pigeons (typically ~40–50 mm mesh), whereas Bird Nets cover broader species such as sparrows, mynas or crows using tighter or specialized mesh sizes and heavier commercial rigging where needed.'],
                ['q' => 'Will birds get trapped inside the net?', 'a' => 'No. Proper taut installation with zero slack pockets ensures birds bounce away safely and cannot roost or become entangled.'],
                ['q' => 'Can bird nets be installed in industrial sheds and warehouses?', 'a' => 'Yes. We supply and install overhead under-truss bird exclusion systems for commercial godowns, parking bays and institutional buildings.'],
            ],
            'related' => ['pigeon-nets', 'bird-spikes', 'safety-nets', 'shade-nets'],
        ],
        'bird-spikes' => [
            'slug' => 'bird-spikes',
            'name' => 'Bird Spikes',
            'short_name' => 'Bird Spikes',
            'icon' => 'spike',
            'image' => 'assets/images/service-bird-spikes.jpg',
            'image_alt' => 'Clean stainless steel and polycarbonate bird deterrent spikes neatly installed on building ledge',
            'seo_title' => 'Bird Spikes for Parapets, AC & Ledges | Invisiline',
            'seo_description' => 'Humane UV-resistant polycarbonate & SS pin bird spikes for ledges, parapets, AC units & shop boards. Material supply & installation all over India: +91 63092 48353.',
            'keywords' => 'bird spikes, pigeon spikes, polycarbonate bird spikes, stainless steel bird spikes, ledge bird deterrent, AC unit bird spikes, bird spikes India',
            'headline' => 'Polycarbonate & Stainless-Steel Bird Spikes',
            'tagline' => 'Prevent pigeons and crows from perching on parapet walls, window sills, signage boards and AC compressors.',
            'summary' => 'Where netting isn’t practical — such as narrow compound walls, exterior AC ledges, roof ridges or shop signboards — bird spikes make landing uncomfortable without injuring birds, keeping ledges spotless.',
            'overview_paragraphs' => [
                'Birds naturally seek flat elevated ledges where they can perch and scout below. Installing clean rows of blunt-tipped polycarbonate or stainless-steel spikes removes their foothold immediately.',
                'Important honest guidance: bird spikes are targeted surface deterrents for ledges and projections. For enclosed areas like deep balconies or AC recesses where complete exclusion is needed, netting remains the recommended solution.'
            ],
            'highlights' => [
                'Blunt-tipped humane deterrent — prevents landing without injury',
                'UV-stabilized polycarbonate base & stainless steel pin options',
                'Adhesive or screw mounting for stone, metal, UPVC & concrete',
                'Available for DIY material supply or rapid technician installation',
            ],
            'sub_services' => [
                ['title' => 'Balcony Parapet & Ledge Spikes', 'desc' => 'Keeps exterior parapet tops clean where you want an open sky view without netting.'],
                ['title' => 'Window Sill & Sunshade Chajja Spikes', 'desc' => 'Prevents noisy early-morning perching and staining right outside bedroom windows.'],
                ['title' => 'AC Unit & Pipe Rack Spikes', 'desc' => 'Protects flat outdoor compressor tops and exposed conduit shelves from bird droppings.'],
                ['title' => 'Signage, Beam & Roof Ridge Spikes', 'desc' => 'Keeps commercial shop boards, CCTV brackets, solar edges and beams spotless.'],
            ],
            'materials' => [
                ['name' => 'Full Polycarbonate Bird Spikes', 'spec' => 'Transparent UV-resistant virgin polycarbonate strip with multi-angle pins', 'best_for' => 'Residential ledges, window sills & subtle low-visibility installation'],
                ['name' => 'SS Pin on Polycarbonate Base', 'spec' => '304 stainless steel flexible wires anchored into weatherproof polycarbonate track', 'best_for' => 'Long-term commercial ledges, signage & high sun exposure'],
                ['name' => 'Weatherproof Mounting Adhesive / Screws', 'spec' => 'Exterior polyurethane/silicone adhesive or corrosion-resistant anchors', 'best_for' => 'Zero-drill tile/granite surfaces or textured concrete'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Ledge Width Measurement', 'desc' => 'Measure ledge depth (wide ledges may need two parallel rows to avoid rear landing gaps).'],
                ['step' => '02', 'title' => 'Surface Cleaning', 'desc' => 'Clean dust and old droppings thoroughly so adhesives or fasteners bond cleanly.'],
                ['step' => '03', 'title' => 'Strip Alignment', 'desc' => 'Snap or bond polycarbonate/SS spike strips edge-to-edge along the outer landing line.'],
                ['step' => '04', 'title' => 'Adhesion & Gap Check', 'desc' => 'Verify firm bonding on corners and brackets so birds cannot perch between strips.'],
            ],
            'faqs' => [
                ['q' => 'Do bird spikes harm pigeons or other birds?', 'a' => 'No. Quality bird spikes have blunt-ended tips designed solely to remove flat landing space, encouraging birds to fly to natural trees instead.'],
                ['q' => 'Should I choose bird spikes or pigeon netting for my balcony?', 'a' => 'If birds are entering inside your balcony to nest on the floor or AC unit, netting provides full exclusion. Bird spikes work best on narrow outer parapets, roof cornices and shop boards where netting cannot be enclosed.'],
                ['q' => 'Can spikes be installed on granite or painted ledges without drilling?', 'a' => 'Yes, clean stone, metal and smooth painted surfaces can be fitted using exterior-grade structural silicone/polyurethane adhesive or cable ties on pipes.'],
            ],
            'related' => ['pigeon-nets', 'bird-nets', 'shade-nets', 'invisible-grills'],
        ],
        'shade-nets' => [
            'slug' => 'shade-nets',
            'name' => 'Shade Nets',
            'short_name' => 'Shade Nets',
            'icon' => 'shade',
            'image' => 'assets/images/service-shade-nets.jpg',
            'image_alt' => 'Rooftop terrace canopy fitted with taut UV-resistant green HDPE shade netting on steel framing',
            'seo_title' => 'Terrace, Car Parking & Garden HDPE Shade Nets | Invisiline',
            'seo_description' => 'UV-stabilized 50%–90% HDPE shade nets for terraces, car parking bays, gardens & outdoor yards across India. Custom supply & rigging quote: +91 63092 48353.',
            'keywords' => 'shade nets, terrace shade net, car parking shade net, green shade net India, UV shade net Hyderabad, Chennai shade nets, Bengaluru shade net, garden shade net',
            'headline' => 'UV-Resistant Terrace, Parking & Garden Shade Nets',
            'tagline' => 'Cool down sunlit terraces, protect parked vehicles and shield rooftop gardens with breathable UV-stabilized HDPE shade netting.',
            'summary' => 'Harsh summer sun across India quickly turns open terraces, car porches and terrace gardens unusable by midday. Invisiline supplies and installs breathable UV-treated HDPE shade nets across custom residential and commercial spans.',
            'overview_paragraphs' => [
                'Unlike solid metal or plastic sheets that trap stagnant heat underneath, woven HDPE shade netting blocks intense solar glare while letting hot air rise and escape upward — creating noticeably cooler shaded zones below.',
                'Depending on your sunlight goal (terrace seating and car parking vs kitchen gardens that need filtered light), we supply multiple shade percentages (typically 50%, 75%, and 90% options) in green, black or beige finishes.'
            ],
            'highlights' => [
                'Breathable UV-stabilized HDPE — reduces glare without trapping heat',
                'Available in 50%, 75% & 90% shade density options',
                'Green, black, beige & dual-tone colour choices',
                'Supplied as custom-stitched sheets or rigged with steel/rope frames',
            ],
            'sub_services' => [
                ['title' => 'Terrace & Sit-Out Shade Nets', 'desc' => 'Turn hot concrete roofs into pleasant evening lounging or laundry drying areas while lowering top-floor heat gain.'],
                ['title' => 'Car & Two-Wheeler Parking Shade Nets', 'desc' => 'Protect vehicle paint, dashboards and seats from harsh UV radiation across apartment & commercial bays.'],
                ['title' => 'Terrace Garden & Nursery Nets', 'desc' => 'Filtered 50%–75% sunlight protection shielding potted plants, vegetables and saplings from leaf scorch.'],
                ['title' => 'Commercial & Outdoor Workspace Shading', 'desc' => 'Durable overhead canopies for outdoor workshops, storage yards, school assembly grounds and play areas.'],
            ],
            'materials' => [
                ['name' => '75% & 90% HDPE Terrace / Parking Shade Net', 'spec' => 'High-density UV-stabilized polyethylene fabric with reinforced grommet edges', 'best_for' => 'Car parks, hot roof decks & outdoor work bays'],
                ['name' => '50% Garden / Agro Shade Net', 'spec' => 'Balanced diffused-light HDPE mesh preserving photosynthesis airflow', 'best_for' => 'Terrace vegetable gardens, nurseries & patios'],
                ['name' => 'GI Wire / Steel Frame & Nylon Tension Cord', 'spec' => 'Galvanized perimeter lines, eye bolts & stitched webbing loops', 'best_for' => 'Neat wind-resistant overhead tensioning'],
            ],
            'process' => [
                ['step' => '01', 'title' => 'Sun Path & Frame Check', 'desc' => 'Evaluate span dimensions, existing parapet heights or pipe posts, and local wind exposure.'],
                ['step' => '02', 'title' => 'Shade Percentage Choice', 'desc' => 'Select 50% (garden), 75% (balanced patio) or 90% (maximum cooling/parking) HDPE fabric.'],
                ['step' => '03', 'title' => 'Edge Reinforcement & Rigging', 'desc' => 'Perimeter support cables are stretched across anchor columns to prevent billowing.'],
                ['step' => '04', 'title' => 'Tension Clip Installation', 'desc' => 'Shade cloth is clipped or laced neatly with slight slope/crown for wind stability and rain run-off.'],
            ],
            'faqs' => [
                ['q' => 'Which shade percentage should I pick for a terrace vs terrace garden?', 'a' => 'For car parking and cooling a living terrace, 75% to 90% shade density offers stronger heat relief. For terrace plants and vegetables that still need daylight, 50% to 75% is usually preferred.'],
                ['q' => 'Does rain collect on top of a shade net?', 'a' => 'No. Shade netting is porous, allowing rainwater to pass through rather than pooling dangerously, while still breaking heavy glare and light wind.'],
                ['q' => 'Can you supply custom-stitched shade net panels only?', 'a' => 'Yes. We provide material-only supply cut to size as well as complete tensioned rigging and installation.'],
            ],
            'related' => ['sports-nets', 'pigeon-nets', 'cloth-hangers', 'bird-nets'],
        ],
    ];
}

function nivas_get_service(string $slug): ?array
{
    $services = nivas_services();
    return $services[$slug] ?? null;
}
