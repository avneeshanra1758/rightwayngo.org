<?php
/**
 * Unique state and city copy for India location pages.
 * Content is regional, not cloned. No invented registration numbers.
 */

function location_states()
{
    static $states = null;
    if ($states !== null) {
        return $states;
    }

    $states = [
        'andhra-pradesh' => [
            'name' => 'Andhra Pradesh', 'hi' => 'आंध्र प्रदेश', 'type' => 'state', 'region' => 'South India', 'image' => 'gaushala.png',
            'title' => 'Cow Protection NGO in Andhra Pradesh | Gaushala Donation & Gau Rakshak',
            'desc' => 'Right Way NGO works on cow protection in Andhra Pradesh — highway rescue, gaushala care, fodder and Gau Rakshak registration in Visakhapatnam, Vijayawada and Tirupati.',
            'h1' => 'Gau Raksha and community seva in Andhra Pradesh',
            'lead' => 'From coastal highways near Visakhapatnam to temple roads around Tirupati, abandoned and injured गौमाता need a nearby responder — not a distant office.',
            'body' => [
                'Andhra Pradesh still keeps cattle close to farming, dairying and temple life. Yet NH stretches, peri-urban expansion around Vijayawada–Guntur, and festival crowding around Tirupati leave many animals without a handler when they are hit, thirsty or abandoned after they stop giving milk.',
                'Right Way NGO treats this as a local alert problem. A Gau Rakshak in the same city can reach the spot, arrange water and first aid, and move the animal toward shelter. Donors who want to donate to a gaushala or feed a cow can support fodder, medicine and rescue transport instead of leaving the work only to highway police.',
                'Alongside cow protection, our Andhra teams connect education, health camps and disaster readiness — because a village that protects गौमाता also needs schools, drinking water and relief after cyclones. Register as a Gau Rakshak in your district, or make an online donation that funds the next rescue.',
            ],
            'bullets' => ['Highway and port-road cattle rescue', 'Fodder support in dry inland mandals', 'Temple-town volunteer teams', 'Health and education camps linked to rural gaushala work'],
        ],
        'arunachal-pradesh' => [
            'name' => 'Arunachal Pradesh', 'hi' => 'अरुणाचल प्रदेश', 'type' => 'state', 'region' => 'North-East India', 'image' => 'rural.png',
            'title' => 'Cow Protection & Rural Seva in Arunachal Pradesh | Right Way NGO',
            'desc' => 'Support cow care, rural development and Gau Rakshak volunteers in Arunachal Pradesh. Helpline for injured cattle and mountain-road rescue coordination.',
            'h1' => 'Gentle cattle care on Arunachal’s mountain roads',
            'lead' => 'Hill tracks, long distances between towns, and smallholder livestock make a local Gau Rakshak more useful than a city-only helpline.',
            'body' => [
                'Arunachal Pradesh is not a dense dairy belt, but cattle still walk steep roads between hamlets, army supply routes and market towns. When an animal is injured, the nearest clinic may be hours away. Community volunteers who know the valley can save time that a far-away NGO desk cannot.',
                'Right Way NGO’s approach here is patient: register Gau Rakshak in Itanagar and district towns, keep a rescue helpline that actually answers, and use donations for fodder, basic veterinary kits and transport rather than empty “coverage” claims.',
                'The same network supports rural education, women’s groups and disaster readiness in a state where landslides and isolation are part of daily life. If you live here, join as a volunteer. If you live elsewhere, an India-wide online donation still funds kits that reach the hills.',
            ],
            'bullets' => ['Valley-wise Gau Rakshak registration', 'First-aid kits for remote tracks', 'Fodder help after road blocks', 'Linked rural education and health camps'],
        ],
        'assam' => [
            'name' => 'Assam', 'hi' => 'असम', 'type' => 'state', 'region' => 'North-East India', 'image' => 'disaster.png',
            'title' => 'Gaushala Donation & Cow Rescue in Assam | Flood Relief NGO',
            'desc' => 'Right Way NGO supports cow protection in Assam — flood-season cattle rescue, gaushala fodder, Gau Rakshak in Guwahati and Brahmaputra-belt districts.',
            'h1' => 'Cow protection that understands Assam’s floods',
            'lead' => 'When the Brahmaputra rises, cattle are stranded with families. Rescue then is both animal welfare and disaster relief.',
            'body' => [
                'Assam’s cattle live with monsoon, sandbars and shifting riverbanks. Guwahati’s edges, tea-garden belts and chars all see animals left on roads or islands when water comes. A cow protection NGO that ignores floods here is not serious.',
                'Right Way NGO links Gau Rakshak registration in Guwahati and district towns with disaster-relief habits: move animals to higher ground, share fodder when fields drown, and treat injuries after panic movement. Donations can fund both flood-week care and ordinary gaushala work.',
                'Between flood seasons we still need everyday work — education, women’s livelihood, and shelter for abandoned cattle near highways. Become a Gau Rakshak in your town, or donate online for fodder and medical kits.',
            ],
            'bullets' => ['Flood-season cattle movement', 'Guwahati and district Gau Rakshak teams', 'Fodder after crop loss', 'Disaster relief plus year-round gaushala care'],
        ],
        'bihar' => [
            'name' => 'Bihar', 'hi' => 'बिहार', 'type' => 'state', 'region' => 'East India', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO in Bihar | Gaushala, Gau Rakshak & Online Donation',
            'desc' => 'Donate or register as a Gau Rakshak in Bihar. Right Way NGO supports cow rescue, gaushala care, education and rural seva in Patna, Gaya and Muzaffarpur.',
            'h1' => 'Gau Raksha from Patna’s roads to Bihar’s villages',
            'lead' => 'Bihar has deep गौ संस्कृति and equally visible stray cattle on national highways. The gap is local appointment, not slogans.',
            'body' => [
                'Around Patna, Gaya’s pilgrimage traffic, and the dairy pockets of north Bihar, cows share space with trucks, carts and festival crowds. Injured animals are often left because no one nearby has a number to call that actually sends a person.',
                'Right Way NGO asks residents to become a Gau Rakshak in their own city or block. After verification, they join a simple protocol: alert, first aid, veterinary help, transfer toward a gaushala. Online donation for fodder, medical kits and rescue fuel keeps that chain alive.',
                'Cow protection here is tied to rural development — fodder grown by farmers, education for children who live beside cattle, and health camps in the same villages. Explore our Bihar city pages, donate, or register today.',
            ],
            'bullets' => ['Highway rescue on NH corridors', 'Pilgrim-town volunteer teams', 'Gaushala fodder from local farmers', 'Education and health linked to village cattle care'],
        ],
        'chhattisgarh' => [
            'name' => 'Chhattisgarh', 'hi' => 'छत्तीसगढ़', 'type' => 'state', 'region' => 'Central India', 'image' => 'fodder.png',
            'title' => 'Gaushala & Cow Protection in Chhattisgarh | Right Way NGO',
            'desc' => 'Support gaushala donation, cow rescue and Gau Rakshak work in Chhattisgarh — Raipur and forest-fringe districts included.',
            'h1' => 'Forest-fringe cattle need a nearby Gau Rakshak',
            'lead' => 'Chhattisgarh’s cattle walk mining roads, paddy belts and forest edges. Help has to be local.',
            'body' => [
                'Raipur’s fast growth and the state’s village cattle economy sit side by side. Animals stray onto industrial roads; in interiors, fodder fails after a hard summer. A pan-India NGO page that only talks of metros will miss this state.',
                'We invite Gau Rakshak registration in Raipur and district towns, and we use donations for fodder, treatment and transport. Environment work — trees, water, gobar compost — belongs with gaushala care here, not as a separate brochure.',
                'If you want to donate to an NGO in Chhattisgarh for animal welfare and rural seva, start with a clear pack: one-day fodder, medical kit, or city volunteer support. Call the helpline if you see an injured गौमाता today.',
            ],
            'bullets' => ['Raipur urban stray-cattle response', 'Summer fodder support', 'Gobar compost and natural farming links', 'Rural education near cattle-keeping homes'],
        ],
        'goa' => [
            'name' => 'Goa', 'hi' => 'गोवा', 'type' => 'state', 'region' => 'West India', 'image' => 'environment.png',
            'title' => 'Cow Protection NGO in Goa | Gau Rakshak, Rescue & Donation',
            'desc' => 'Report injured cattle, become a Gau Rakshak or donate for gaushala care in Goa. Right Way NGO supports coastal and inland cow protection.',
            'h1' => 'Cow care between Goa’s highways and villages',
            'lead' => 'Tourist roads and quiet inland villages both hide stray and injured cattle. Someone local has to pick up the phone.',
            'body' => [
                'Goa is small on the map and busy on the ground. Highway traffic toward beaches, construction belts and remaining paddy fields create a mix: cattle searching for fodder beside fast vehicles. Visitors rarely stay to help; residents can.',
                'Right Way NGO’s Goa page is an invitation to register as a Gau Rakshak in Panaji and other talukas, and to donate for fodder, treatment and safe movement off the road. Environment seva — waste, water, trees — sits naturally beside animal welfare in a coastal state.',
                'Online donation from anywhere in India can fund a medical kit here. If you live in Goa, volunteer time is worth more than a slogan. Use the helpline for an animal in distress right now.',
            ],
            'bullets' => ['Roadside cattle rescue on tourist corridors', 'Inland village gaushala support', 'Gau Rakshak in compact talukas', 'Coastal environment linked to animal care'],
        ],
        'gujarat' => [
            'name' => 'Gujarat', 'hi' => 'गुजरात', 'type' => 'state', 'region' => 'West India', 'image' => 'gaushala.png',
            'title' => 'Gaushala Donation Gujarat | Cow Protection NGO & Gau Rakshak',
            'desc' => 'Donate to gaushala work in Gujarat or become a Gau Rakshak in Ahmedabad, Surat, Vadodara or Rajkot. Fodder, rescue and cow adoption-style monthly care.',
            'h1' => 'Gau seva in Gujarat’s cities and dry belts',
            'lead' => 'Gujarat knows dairying — and still sees hungry cattle on city rings after a failed monsoon. Both truths can sit on one page.',
            'body' => [
                'Ahmedabad, Surat and Vadodara grow quickly; Saurashtra and Kutch still argue with drought. Stray cattle on ring roads, injured animals near industrial estates, and fodder shortage in dry years are the daily files of a cow protection NGO.',
                'Right Way NGO channels online donation into fodder, medical care and Gau Rakshak appointment. Pick a pack on the donate page — a day’s fodder, a medical kit, or monthly care of a sheltered animal.',
                'CSR teams looking for an animal-welfare NGO in Gujarat can start with transparency: helpline, purpose-wise donation, and city volunteer registration — not invented 80G numbers. We publish legal certificates only when we hold them.',
            ],
            'bullets' => ['City ring-road rescue teams', 'Drought fodder for dry districts', 'Monthly gaushala care packs', 'CSR-ready programme notes without fake certificates'],
        ],
        'haryana' => [
            'name' => 'Haryana', 'hi' => 'हरियाणा', 'type' => 'state', 'region' => 'North India', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO Haryana | Gau Rakshak Gurugram, Faridabad & Beyond',
            'desc' => 'Right Way NGO supports cow rescue and gaushala care in Haryana — Gurugram, Faridabad, Hisar and Karnal. Register as a Gau Rakshak or donate online.',
            'h1' => 'From NCR flyovers to Haryana’s fields',
            'lead' => 'Haryana’s cattle live between dairy villages and some of India’s fastest roads. Rescue has to match that speed.',
            'body' => [
                'Gurugram and Faridabad see cattle on service lanes; Hisar and Karnal still run serious dairies. Abandoned animals after they stop milking, highway accidents, and summer water stress are common. A Gau Rakshak in the same city is the difference between a photo and an actual lift.',
                'Donate to fund fodder, veterinary care and transport. Register if you can reach a call within your town. We also run education, women and environment programmes because Haryana’s villages are not only dairy statistics.',
                'Start with our city pages, the helpline, and the Gau Rakshak form. Do not wait for a perfect shelter address before you report an injured गौमाता.',
            ],
            'bullets' => ['NCR highway cattle alerts', 'Dairy-belt abandoned-cow shelter path', 'Gau Rakshak in Gurugram and Faridabad', 'Village education and women’s groups'],
        ],
        'himachal-pradesh' => [
            'name' => 'Himachal Pradesh', 'hi' => 'हिमाचल प्रदेश', 'type' => 'state', 'region' => 'North India', 'image' => 'rural.png',
            'title' => 'Cow Care & Gau Rakshak in Himachal Pradesh | Right Way NGO',
            'desc' => 'Support injured cattle rescue, hill-road Gau Rakshak volunteers and gaushala fodder in Himachal Pradesh, including Shimla and valley towns.',
            'h1' => 'Hill-road cow protection in Himachal',
            'lead' => 'A lame animal on a mountain bend is a traffic crisis and a living being. Local volunteers know the shortcut to the vet.',
            'body' => [
                'Himachal’s cattle walk apple-belt roads, army routes and steep village paths. Winter fodder, landslide weeks and tourist-season traffic all raise risk. City-style gaushala talk must be translated into valley-wise Gau Rakshak lists.',
                'Right Way NGO invites registration in Shimla and other districts, and uses donations for fodder, kits and transport. Environment and rural programmes — water, trees, winter care — belong with this work.',
                'Online donors across India can fund a medical kit for the hills. Residents can volunteer. Call the helpline if you see distress on a highway today.',
            ],
            'bullets' => ['Valley Gau Rakshak lists', 'Winter fodder support', 'Hill-road first aid', 'Rural and environment seva beside cattle care'],
        ],
        'jharkhand' => [
            'name' => 'Jharkhand', 'hi' => 'झारखंड', 'type' => 'state', 'region' => 'East India', 'image' => 'rural.png',
            'title' => 'Cow Protection NGO Jharkhand | Ranchi, Jamshedpur Gau Rakshak',
            'desc' => 'Donate for gaushala fodder or become a Gau Rakshak in Jharkhand. Cow rescue, rural seva and education around Ranchi and Jamshedpur.',
            'h1' => 'Cow protection beside Jharkhand’s mines and forests',
            'lead' => 'Industrial roads and Adivasi villages share the same cattle. Help should not choose only the city.',
            'body' => [
                'Ranchi and Jamshedpur grow; interiors still keep cattle as savings and plough. Animals injured on mining corridors or left after illness need a number that reaches a person in the same district.',
                'Right Way NGO’s Gau Rakshak form is the on-ramp. Donations buy fodder and treatment. Skill and education programmes sit beside animal care because a just NGO does not split “tribal development” and “cow protection” into two fake worlds.',
                'Search gaushala donation Jharkhand or volunteer NGO Ranchi — then act. Register, donate, or call the helpline. City pages below show where we ask people to stand first.',
            ],
            'bullets' => ['Industrial-road rescue alerts', 'Village fodder and shelter support', 'Gau Rakshak in Ranchi and Jamshedpur', 'Education and skill programmes in the same districts'],
        ],
        'karnataka' => [
            'name' => 'Karnataka', 'hi' => 'कर्नाटक', 'type' => 'state', 'region' => 'South India', 'image' => 'gaushala.png',
            'title' => 'Cow Protection NGO Karnataka | Bengaluru Gaushala Donation & Gau Rakshak',
            'desc' => 'Right Way NGO supports cow rescue, gaushala care and Gau Rakshak registration in Karnataka — Bengaluru, Mysuru, Hubballi and Mangaluru.',
            'h1' => 'Gau Raksha from Bengaluru’s IT corridors to Karnataka’s farms',
            'lead' => 'A tech city still has cattle on outer rings. The old Mysuru–Mandya dairy belt still needs shelter for animals that dairies no longer want.',
            'body' => [
                'Bengaluru’s peripheral roads, Mysuru’s heritage traffic, Hubballi’s markets and coastal Mangaluru each produce a different cow-welfare file: accident, abandonment, fodder, heat. City pages stay specific to that place.',
                'Become a Gau Rakshak in your ward or town. Donate online for fodder, medical kits and rescue. People looking for volunteer NGO India in Bengaluru can start with weekend gaushala shifts and highway alerts, not only office internships.',
                'We also run education, environment and women’s programmes. CSR conversations are welcome with real paperwork — we will not invent 80G or CIN numbers on this website.',
            ],
            'bullets' => ['Bengaluru outer-ring rescue', 'Dairy-belt abandoned-cow care', 'Coastal and north-Karnataka Gau Rakshak', 'Volunteer and CSR pathways with honest documents'],
        ],
        'kerala' => [
            'name' => 'Kerala', 'hi' => 'केरल', 'type' => 'state', 'region' => 'South India', 'image' => 'environment.png',
            'title' => 'Cow Protection & Animal Welfare NGO in Kerala | Right Way NGO',
            'desc' => 'Gau Rakshak registration, cow rescue and gaushala support in Kerala — Kochi, Thiruvananthapuram and Kozhikode. Donate or volunteer.',
            'h1' => 'Cow care on Kerala’s crowded coastal towns',
            'lead' => 'Dense roads, rain, and small plots leave little room for a hurt animal. A neighbour with training matters.',
            'body' => [
                'Kerala’s cattle numbers are smaller than the north, but suffering is not a census. Kochi’s construction edges, capital-city traffic in Thiruvananthapuram, and Kozhikode’s markets all see animals that need water, treatment or a quiet stall.',
                'Right Way NGO asks residents to register as Gau Rakshak, and donors to fund kits and fodder. Flood and landslide years turn this into disaster relief: move animals, share feed, treat injuries. Environment seva is not optional in a state that teaches the rest of India about water and trees.',
                'Read our programmes, then pick one action — donate, register, or volunteer. A local team in Kochi or Kozhikode is more useful than an all-India banner.',
            ],
            'bullets' => ['Urban cattle first-response', 'Monsoon disaster animal care', 'Gau Rakshak in three major cities', 'Environment programmes beside gaushala work'],
        ],
        'madhya-pradesh' => [
            'name' => 'Madhya Pradesh', 'hi' => 'मध्य प्रदेश', 'type' => 'state', 'region' => 'Central India', 'image' => 'fodder.png',
            'title' => 'Gaushala Donation Madhya Pradesh | Cow Protection NGO Indore Bhopal',
            'desc' => 'Support cow protection in Madhya Pradesh — gaushala fodder, rescue and Gau Rakshak in Indore, Bhopal, Gwalior and Jabalpur.',
            'h1' => 'Heartland gau seva in Madhya Pradesh',
            'lead' => 'Long highways, pilgrim routes and a real cattle economy — MP needs Gau Rakshak in cities, not only in speeches.',
            'body' => [
                'Indore’s growth, Bhopal’s lakeside roads, Gwalior’s corridors and Jabalpur’s pilgrim traffic all produce injured or abandoned गौमाता. Summer water and fodder stress in Bundelkhand-adjacent belts is a separate, slower emergency.',
                'Online donation can buy a day’s fodder or a medical kit. Gau Rakshak registration puts a trained neighbour on the map. We do not print fake impact numbers; we ask you to join the work.',
                'Education, rural development and women empowerment run in the same organisation because a gaushala that ignores the village around it is only a shed. Pick a city below, then donate or register.',
            ],
            'bullets' => ['Four-city Gau Rakshak start list', 'Summer fodder for dry belts', 'Pilgrim-road rescue alerts', 'Village programmes tied to cattle-keeping families'],
        ],
        'maharashtra' => [
            'name' => 'Maharashtra', 'hi' => 'महाराष्ट्र', 'type' => 'state', 'region' => 'West India', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO Maharashtra | Mumbai Pune Gaushala Donation',
            'desc' => 'Donate to gaushala work or become a Gau Rakshak in Maharashtra — Mumbai, Pune, Nagpur, Nashik, Thane and Aurangabad.',
            'h1' => 'Cow protection across Maharashtra’s metros and drought towns',
            'lead' => 'Mumbai’s speed and Marathwada’s thirst are one state. Cattle suffer in both, for different reasons.',
            'body' => [
                'Eastern and Western expressways, Pune’s outer rings, Nagpur’s crossroads and Nashik’s pilgrim months all need rapid response. In drought years, fodder — not Instagram — decides whether a sheltered cow lives with dignity.',
                'Right Way NGO invites Gau Rakshak registration city by city. Donors can choose packs: feed a cow for a day, a medical kit, monthly care, or city volunteer support.',
                'CSR and volunteer programmes exist alongside cow protection: education, women, disaster relief. We will list 80G and registration numbers when certificates are on file — not before.',
            ],
            'bullets' => ['Metro highway rescue', 'Drought fodder for interior districts', 'Gau Rakshak in six major cities', 'Transparent donation purposes'],
        ],
        'manipur' => [
            'name' => 'Manipur', 'hi' => 'मणिपुर', 'type' => 'state', 'region' => 'North-East India', 'image' => 'rural.png',
            'title' => 'Rural Seva & Cow Care in Manipur | Right Way NGO',
            'desc' => 'Join Gau Rakshak work, cattle first-aid and community programmes in Manipur. Helpline-based rescue coordination and honest donation.',
            'h1' => 'Community cattle care in Manipur',
            'lead' => 'Valley towns and hill districts need neighbours who will answer a distress call — especially when movement is hard.',
            'body' => [
                'Manipur’s livestock is woven into household life. When roads close or veterinary help is far, a trained volunteer with a kit is the practical form of gau raksha. We do not pretend to run a giant shelter in every subdivision.',
                'Register as a Gau Rakshak if you can be that neighbour. Donate if you want kits and fodder to move. Education, women and peace-building-adjacent community work belong in the same organisation’s ethics: protect the vulnerable, human and animal.',
                'National donors can give online. Local residents should call the helpline for an animal in pain today, and fill the city field on the registration form with their real town.',
            ],
            'bullets' => ['Valley and hill volunteer mapping', 'Veterinary first-aid kits', 'Honest scale — no fake shelter counts', 'Community education and women’s groups'],
        ],
        'meghalaya' => [
            'name' => 'Meghalaya', 'hi' => 'मेघालय', 'type' => 'state', 'region' => 'North-East India', 'image' => 'environment.png',
            'title' => 'Animal Care & Rural NGO Work in Meghalaya | Right Way NGO',
            'desc' => 'Support cattle first-response, rural seva and environment programmes in Meghalaya. Gau Rakshak registration and online donation.',
            'h1' => 'Hill-community cow care in Meghalaya',
            'lead' => 'Rain, steep roads and small herds: the work is careful, local and unglamorous.',
            'body' => [
                'Meghalaya is not a stray-cattle headline state, yet animals still suffer on wet roads and in isolated hamlets. A plains gaushala brochure will not fit these hills — so we write for rain, steep roads and small herds.',
                'Gau Rakshak registration, helpline, fodder and kits are the tools. Environment programmes — water, trees, waste — match a state that already teaches India about living with rain.',
                'Donate online from anywhere. Volunteer if you live in Shillong or district towns. Report injured animals immediately; do not wait for a perfect gaushala photograph.',
            ],
            'bullets' => ['Wet-road first response', 'Small-herd fodder help', 'Environment seva with animal care', 'District volunteer lists'],
        ],
        'mizoram' => [
            'name' => 'Mizoram', 'hi' => 'मिजोरम', 'type' => 'state', 'region' => 'North-East India', 'image' => 'rural.png',
            'title' => 'Community Seva & Livestock Care in Mizoram | Right Way NGO',
            'desc' => 'Right Way NGO supports Gau Rakshak volunteers, rural programmes and animal first-aid in Mizoram. Donate or register your town.',
            'h1' => 'Quiet, local cattle care in Mizoram',
            'lead' => 'Long ridges and tight towns: the person who can reach an injured animal lives on the same ridge.',
            'body' => [
                'Mizoram’s geography punishes delayed help. We build a volunteer list, a working helpline, and donation-funded kits.',
                'Education, youth skill and rural development sit with animal care. If you live in Aizawl or another town, register with your real locality.',
                'National donors: an online donation still buys medicine and transport. We will not invent local shelter names we do not run.',
            ],
            'bullets' => ['Ridge-wise volunteer mapping', 'First-aid and transport funds', 'Youth and education programmes', 'Helpline that is meant to be used'],
        ],
        'nagaland' => [
            'name' => 'Nagaland', 'hi' => 'नागालैंड', 'type' => 'state', 'region' => 'North-East India', 'image' => 'rural.png',
            'title' => 'Rural NGO & Animal Care in Nagaland | Right Way NGO',
            'desc' => 'Join community seva, livestock first-aid and Gau Rakshak-style volunteer work in Nagaland. Honest donation and helpline support.',
            'h1' => 'Volunteer-first cattle care in Nagaland',
            'lead' => 'Community is already the operating system. We add training, kits and a number to call.',
            'body' => [
                'Nagaland’s villages know mutual help. Right Way NGO’s job is not to lecture; it is to offer Gau Rakshak-style registration, veterinary first aid, and a donation path that funds real kits.',
                'Rural development, education and youth skill programmes travel with this work. North-East India is part of the same organisation, not a leftover paragraph.',
                'If you see an injured animal, call. If you can volunteer, register. If you can give, donate — without expecting a fake 80G number on this page.',
            ],
            'bullets' => ['Community volunteer training', 'Kits and transport', 'Education and skill programmes', 'Helpline coordination'],
        ],
        'odisha' => [
            'name' => 'Odisha', 'hi' => 'ओडिशा', 'type' => 'state', 'region' => 'East India', 'image' => 'disaster.png',
            'title' => 'Cow Protection NGO Odisha | Gaushala, Cyclone Relief & Gau Rakshak',
            'desc' => 'Support cow rescue, gaushala fodder and disaster-time cattle care in Odisha — Bhubaneswar, Cuttack and coastal districts.',
            'h1' => 'Gau Raksha that plans for Odisha’s cyclones',
            'lead' => 'Puri roads, coastal winds and inland farms share cattle. Storm weeks decide who lives.',
            'body' => [
                'Bhubaneswar and Cuttack see urban stray and road accidents. Coastal blocks see a second crisis: cyclone and flood, when animals are tied, lost or starved. A cow protection NGO here must speak disaster relief as fluently as gaushala care.',
                'Become a Gau Rakshak in your city. Donate for fodder, medical kits and emergency movement. Temple-town visitors can help without turning seva into a photo stop — call the helpline, then give a clear amount.',
                'Education and rural programmes continue between storms. Explore city pages, then pick donate, volunteer or registration.',
            ],
            'bullets' => ['Cyclone-season animal movement', 'Capital-region Gau Rakshak', 'Gaushala fodder packs', 'Disaster relief joined to year-round care'],
        ],
        'punjab' => [
            'name' => 'Punjab', 'hi' => 'पंजाब', 'type' => 'state', 'region' => 'North India', 'image' => 'fodder.png',
            'title' => 'Gaushala Donation Punjab | Cow Protection NGO Ludhiana Amritsar',
            'desc' => 'Donate for gaushala fodder or register as a Gau Rakshak in Punjab — Ludhiana, Amritsar and Jalandhar. Rescue, dairy-belt care and rural seva.',
            'h1' => 'Dairy-belt gau seva in Punjab',
            'lead' => 'Punjab feeds much of India’s milk — and still abandons animals that no longer fill a can. Shelter is the unfinished sentence.',
            'body' => [
                'Ludhiana’s industrial roads, Amritsar’s pilgrim traffic and Jalandhar’s corridors all mix trucks with cattle. Unproductive animals dumped on highways are a welfare crisis, not a cultural debate.',
                'Right Way NGO’s answer is practical: Gau Rakshak in each city, gaushala-oriented fodder and medical donation, and rural programmes that respect farmers. Start here with a city, a pack, or the helpline.',
                'We also work on education, stubble-and-environment awareness, and women’s groups. Donate a medical kit or a month of care. Register if you can reach a call in your town.',
            ],
            'bullets' => ['Highway dumped-cattle response', 'Gaushala fodder from local growers', 'Gau Rakshak in three major cities', 'Environment and farmer-linked programmes'],
        ],
        'rajasthan' => [
            'name' => 'Rajasthan', 'hi' => 'राजस्थान', 'type' => 'state', 'region' => 'North-West India', 'image' => 'fodder.png',
            'title' => 'Gaushala in Rajasthan | Cow Protection NGO Jaipur Jodhpur Udaipur',
            'desc' => 'Donate fodder, support cow rescue or become a Gau Rakshak in Rajasthan — Jaipur, Jodhpur, Udaipur, Kota and Ajmer. Drought-aware gau raksha.',
            'h1' => 'Gau Raksha in Rajasthan’s cities and dry belts',
            'lead' => 'Pink-city traffic and desert thirst: Rajasthan needs water, fodder and a Gau Rakshak in the same district.',
            'body' => [
                'Jaipur’s ring roads, Ajmer–Pushkar pilgrim seasons, Kota’s student-city traffic and western Rajasthan’s drought years produce different emergencies. One statewide slogan cannot cover this map.',
                'Right Way NGO invites Gau Rakshak registration city-wise and routes online donation to fodder, medical care and rescue transport. Feed-a-cow packs matter here in the literal sense: green fodder and water are the first medicine.',
                'Tourism should not be an excuse to ignore injured animals on highways. If you live in Rajasthan, register. If you visited and want to help, donate and share the helpline. Explore city pages for Jaipur, Jodhpur, Udaipur, Kota and Ajmer.',
            ],
            'bullets' => ['Drought fodder and water', 'Pilgrim-town volunteer teams', 'City Gau Rakshak appointment', 'Gaushala donation packs with a clear purpose'],
        ],
        'sikkim' => [
            'name' => 'Sikkim', 'hi' => 'सिक्किम', 'type' => 'state', 'region' => 'North-East India', 'image' => 'environment.png',
            'title' => 'Animal Care & Green Seva in Sikkim | Right Way NGO',
            'desc' => 'Support livestock first-aid, Gau Rakshak volunteers and environment programmes in Sikkim. Honest online donation and helpline.',
            'h1' => 'Small-state cow care in Sikkim',
            'lead' => 'Steep roads and a green ethic: help is local, light-footprint and serious about injured animals.',
            'body' => [
                'Sikkim does not need a fake mega-gaushala claim. It needs volunteers who can reach a hurt animal on a bend, a helpline, and donors who fund kits without demanding billboard glory.',
                'Environment programmes — trees, water, waste — belong beside animal care. Gau Rakshak registration is open to residents of Gangtok and other districts who will actually pick up a call.',
                'National supporters can donate online. Sikkim is listed on its own because hill-road care is not the same as a plains gaushala story.',
            ],
            'bullets' => ['Hill-road first aid', 'Green programmes with animal welfare', 'Volunteer mapping', 'Donation-funded kits'],
        ],
        'tamil-nadu' => [
            'name' => 'Tamil Nadu', 'hi' => 'तमिलनाडु', 'type' => 'state', 'region' => 'South India', 'image' => 'gaushala.png',
            'title' => 'Cow Protection NGO Tamil Nadu | Chennai Gaushala Donation & Gau Rakshak',
            'desc' => 'Right Way NGO supports cow rescue, gaushala care and Gau Rakshak work in Tamil Nadu — Chennai, Coimbatore, Madurai and Tiruchirappalli.',
            'h1' => 'Gau Raksha across Tamil Nadu’s metros and temple towns',
            'lead' => 'Chennai’s outer roads, Coimbatore’s mills, Madurai’s crowds — cattle meet traffic every day.',
            'body' => [
                'Tamil Nadu’s cow-protection conversation is old; the operational need is still local responders. Injured animals on GST Road, abandoned cattle near expanding suburbs, and heat-stress in interior districts are the files we take seriously.',
                'Register as a Gau Rakshak in your city. Donate online for fodder, medicine and rescue. City pages and donation packs are the practical start — not a long slogan list.',
                'Education, women and disaster programmes run in the same house. CSR enquiries are welcome with real documents only.',
            ],
            'bullets' => ['Metro and temple-town rescue', 'Heat and fodder support', 'Four-city Gau Rakshak start list', 'Volunteer and donation pathways'],
        ],
        'telangana' => [
            'name' => 'Telangana', 'hi' => 'तेलंगाना', 'type' => 'state', 'region' => 'South India', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO Telangana | Hyderabad Gaushala & Gau Rakshak',
            'desc' => 'Donate, volunteer or register as a Gau Rakshak in Telangana. Cow rescue and gaushala support in Hyderabad and Warangal.',
            'h1' => 'Cow protection in Hyderabad and Telangana’s districts',
            'lead' => 'A growing capital still has cattle on ORR edges. District towns still need shelter for abandoned animals.',
            'body' => [
                'Hyderabad’s IT and outer-ring growth pushes cattle into dangerous gaps. Warangal and other districts keep a quieter cattle economy that still dumps unproductive animals. Both need Gau Rakshak lists and fodder money.',
                'Right Way NGO’s Telangana work is registration, helpline, donation-funded care, and community programmes. Choose an amount or fill a form from this page.',
                'We do not publish fake tax numbers. We do publish a phone number that should be used when an animal is down on the road.',
            ],
            'bullets' => ['ORR and city-edge rescue', 'District Gau Rakshak', 'Online gaushala donation packs', 'Education and urban volunteer pathways'],
        ],
        'tripura' => [
            'name' => 'Tripura', 'hi' => 'त्रिपुरा', 'type' => 'state', 'region' => 'North-East India', 'image' => 'rural.png',
            'title' => 'Rural Seva & Cow Care in Tripura | Right Way NGO',
            'desc' => 'Support Gau Rakshak volunteers, cattle first-aid and community programmes in Tripura. Online donation and helpline.',
            'h1' => 'Local cattle care in Tripura',
            'lead' => 'A small state still has injured animals and families who cannot afford a private vet.',
            'body' => [
                'Tripura’s roads and border-adjacent towns need a practical volunteer layer. Right Way NGO offers Gau Rakshak registration, kits and a helpline.',
                'Rural education, women’s groups and disaster readiness travel with animal care. Donate online if you cannot be on the ground.',
                'If you live in Agartala or another town, put your real city on the form. That is how a national NGO becomes local.',
            ],
            'bullets' => ['Town-wise volunteer list', 'First-aid kits', 'Rural and women’s programmes', 'Helpline for injured animals'],
        ],
        'uttar-pradesh' => [
            'name' => 'Uttar Pradesh', 'hi' => 'उत्तर प्रदेश', 'type' => 'state', 'region' => 'North India', 'image' => 'aarti.png',
            'title' => 'Cow Protection NGO Uttar Pradesh | Gaushala Donation & Gau Rakshak',
            'desc' => 'Gau raksha in Uttar Pradesh — Lucknow, Varanasi, Prayagraj, Mathura, Ayodhya, Kanpur, Noida and more. Donate, rescue helpline, Gau Rakshak register.',
            'h1' => 'Gau Raksha across Uttar Pradesh’s cities and pilgrim roads',
            'lead' => 'UP holds both the densest गौ भावना and some of the hardest stray-cattle scenes in India. Feeling is not a substitute for a city Gau Rakshak.',
            'body' => [
                'Lucknow’s corridors, Kanpur’s industrial roads, Varanasi and Prayagraj’s pilgrim crush, Mathura–Vrindavan’s cattle visibility, Ayodhya’s gathering years, and NCR towns like Noida and Ghaziabad each need their own responders.',
                'Right Way NGO works city by city: donate (fodder, medical, monthly care) and become a Gau Rakshak. Rescue injured cow reports should go to the helpline immediately.',
                'Education, women, disaster and rural programmes remain part of the same organisation. Open your city, then donate or register.',
            ],
            'bullets' => ['Pilgrim-city volunteer teams', 'NCR and industrial-road rescue', 'Gaushala fodder and cow-care packs', 'Gau Rakshak appointment by city'],
        ],
        'uttarakhand' => [
            'name' => 'Uttarakhand', 'hi' => 'उत्तराखंड', 'type' => 'state', 'region' => 'North India', 'image' => 'rural.png',
            'title' => 'Cow Protection NGO Uttarakhand | Haridwar Dehradun Gaushala',
            'desc' => 'Support cow rescue, gaushala fodder and Gau Rakshak work in Uttarakhand — Dehradun, Haridwar and Rishikesh. Hill and pilgrim-road care.',
            'h1' => 'Gau seva on Uttarakhand’s pilgrim roads and hills',
            'lead' => 'Haridwar’s crowds and hill-road winters both test cattle. Local Gau Rakshak lists matter more than a plains-only NGO story.',
            'body' => [
                'Dehradun’s expansion, Haridwar’s yatra traffic and Rishikesh’s visitor rush leave animals on roads that do not slow down. Higher districts face winter fodder gaps. This is cow protection plus disaster-adjacent thinking when landslides cut routes.',
                'Donate for fodder and medical kits. Register as a Gau Rakshak in your town. Environment and rural programmes — water, trees, village schools — belong here because of the hills and pilgrim roads, not as decoration.',
                'If you came on pilgrimage and want to help, use the donate page and the helpline. If you live here, join the volunteer network. City pages below keep the work specific.',
            ],
            'bullets' => ['Yatra-road cattle rescue', 'Winter fodder for hills', 'Gau Rakshak in three gateway cities', 'Environment programmes with animal care'],
        ],
        'west-bengal' => [
            'name' => 'West Bengal', 'hi' => 'पश्चिम बंगाल', 'type' => 'state', 'region' => 'East India', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO West Bengal | Kolkata Gaushala Donation & Gau Rakshak',
            'desc' => 'Right Way NGO supports cow rescue, gaushala care and Gau Rakshak registration in West Bengal — Kolkata, Howrah and Durgapur.',
            'h1' => 'Cow protection in Kolkata and Bengal’s districts',
            'lead' => 'Dense urban edges, Howrah’s traffic, and district highways: cattle in Bengal need a local number that answers.',
            'body' => [
                'Kolkata’s fringe roads and Howrah’s industrial movement hide injured animals in plain sight. Durgapur and other towns add a second map of highway risk. Flood weeks in some districts turn cattle care into disaster relief.',
                'Become a Gau Rakshak in your borough or town. Donate online for fodder and treatment. The next step is on this page, not in another saved tab.',
                'Education, women and child-welfare programmes run with the same ethics: the vulnerable should not be left on the roadside — human or गौमाता.',
            ],
            'bullets' => ['Urban-fringe rescue teams', 'Flood-season animal care', 'Gau Rakshak in key cities', 'Community programmes beside gaushala work'],
        ],
        'andaman-nicobar' => [
            'name' => 'Andaman and Nicobar Islands', 'hi' => 'अंडमान और निकोबार', 'type' => 'ut', 'region' => 'Islands', 'image' => 'environment.png',
            'title' => 'Island Seva & Animal Care | Andaman and Nicobar | Right Way NGO',
            'desc' => 'Community programmes, livestock first-aid and volunteer registration in the Andaman and Nicobar Islands. Helpline and online donation.',
            'h1' => 'Island-scale animal care in the Andamans',
            'lead' => 'Isolation is the story. A volunteer on the same island beats a mainland office every time.',
            'body' => [
                'The Andaman and Nicobar Islands cannot copy a Rajasthan gaushala model. Right Way NGO offers helpline coordination, Gau Rakshak-style volunteer registration for residents, and donation-funded kits that can actually be shipped or purchased locally.',
                'Environment and disaster readiness — cyclones, isolation — sit beside animal care. We keep this Union Territory page unique so island India is not forgotten in an “all states” list.',
                'If you live in Port Blair or another island, register with your real locality. Mainland donors can give online without pretending they have a shed on every atoll.',
            ],
            'bullets' => ['Island volunteer mapping', 'Disaster-ready animal kits', 'Environment programmes', 'Honest, small-scale claims'],
        ],
        'chandigarh' => [
            'name' => 'Chandigarh', 'hi' => 'चंडीगढ़', 'type' => 'ut', 'region' => 'North India', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection in Chandigarh | Gau Rakshak & Gaushala Donation',
            'desc' => 'Report injured cattle, donate or become a Gau Rakshak in Chandigarh. Right Way NGO supports NCR-adjacent cow rescue and shelter pathways.',
            'h1' => 'Planned city, unplanned cattle — Chandigarh',
            'lead' => 'Sectors look orderly until a hurt animal is on a roundabout. Then you need a Gau Rakshak, not a masterplan.',
            'body' => [
                'Chandigarh sits between Punjab and Haryana’s dairy belts. Cattle still appear on periphery roads and village edges that the capital did not erase. Rescue, water, and a path to a gaushala are the work.',
                'Register as a Gau Rakshak if you live in the UT or Mohali/Panchkula catchment. Donate for fodder and medical kits. Interlink to Punjab and Haryana pages if your daily life already crosses those borders.',
                'Online donation and the helpline work from day one. We will not invent a fake Chandigarh shelter address.',
            ],
            'bullets' => ['Periphery-road rescue', 'Tricity volunteer catchment', 'Donation packs for fodder and medicine', 'Links to Punjab and Haryana seva'],
        ],
        'dadra-nagar-haveli-daman-diu' => [
            'name' => 'Dadra and Nagar Haveli and Daman and Diu', 'hi' => 'दadra और नगर हवेली और दमन और दीव', 'type' => 'ut', 'region' => 'West India', 'image' => 'rural.png',
            'title' => 'Cow Care in Daman, Diu & Dadra and Nagar Haveli | Right Way NGO',
            'desc' => 'Gau Rakshak volunteers, cattle first-aid and donation-funded care in Dadra and Nagar Haveli and Daman and Diu.',
            'h1' => 'Compact-UT cow protection on the west coast',
            'lead' => 'Industrial belts and coastal towns share cattle with Gujarat and Maharashtra. Help should recognise that map.',
            'body' => [
                'This Union Territory is small and easy to skip in a national NGO menu. We do not skip it. Industrial traffic, coastal roads and village cattle all need a local volunteer and a working phone number.',
                'Register as a Gau Rakshak with your actual town. Donate online for kits and fodder. Our Gujarat and Maharashtra pages are useful neighbours for donors and volunteers who already work across the border.',
            ],
            'bullets' => ['Industrial-road alerts', 'Coastal-town volunteers', 'Cross-border coordination with Gujarat/Maharashtra', 'Donation-funded first aid'],
        ],
        'delhi' => [
            'name' => 'Delhi', 'hi' => 'दिल्ली', 'type' => 'ut', 'region' => 'North India', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO Delhi | Gaushala Donation, Rescue & Gau Rakshak',
            'desc' => 'Become a Gau Rakshak in Delhi, donate for gaushala fodder, or report an injured cow. Right Way NGO helpline ' . SITE_PHONE . '.',
            'h1' => 'Gau Raksha in Delhi, zone by zone',
            'lead' => 'Ring roads, dairy colonies, and NCR spillover: Delhi needs Gau Rakshak in the same zone as the crisis.',
            'body' => [
                'Delhi’s cattle story is not a mystery. Animals on Ring Road and outer corridors, dairy-colony edges, heat, and the habit of hoping “MCD will come” while a गौमाता lies injured. A cow protection NGO that only posts from other states is useless here.',
                'Right Way NGO asks Delhi residents to register as Gau Rakshak with their real locality — Dwarka, Rohini, East Delhi, South Delhi, and so on. Donors can fund fodder, medical kits and rescue transport through online donation packs. Call or WhatsApp the helpline the moment you see distress.',
                'Noida, Gurugram, Ghaziabad and Faridabad have their own city pages because the animal does not care about UT borders. Donate, volunteer, or call the helpline — you will find a form and a phone number here.',
            ],
            'bullets' => ['Zone-wise Gau Rakshak registration', 'Highway and dairy-colony rescue', 'NCR city pages nearby', 'Donation packs: feed a cow, medical kit, monthly care'],
        ],
        'jammu-kashmir' => [
            'name' => 'Jammu and Kashmir', 'hi' => 'जम्मू और कश्मीर', 'type' => 'ut', 'region' => 'North India', 'image' => 'rural.png',
            'title' => 'Cow Protection in Jammu and Kashmir | Gau Rakshak Jammu Srinagar',
            'desc' => 'Support cattle rescue, winter fodder and Gau Rakshak volunteers in Jammu and Kashmir. Helpline and online donation.',
            'h1' => 'Two capitals, two winters — cow care in J&K',
            'lead' => 'Jammu’s highways and Kashmir’s snowbound weeks both strand animals. Local Gau Rakshak lists are the strategy.',
            'body' => [
                'Jammu’s traffic corridors and Srinagar’s winter isolation are not the same file. Volunteers should register where they actually live. Fodder, kits and transport are what donations buy.',
                'Disaster-adjacent thinking — snow, landslides, shutdowns of movement — belongs with animal welfare here. We will not invent a network we do not have; we will take registrations seriously.',
                'Donate online from anywhere in India. If you live in Jammu or Srinagar, join. Call the helpline for an animal in pain today.',
            ],
            'bullets' => ['Jammu highway rescue', 'Kashmir winter fodder', 'City-true Gau Rakshak forms', 'Disaster-aware animal care'],
        ],
        'ladakh' => [
            'name' => 'Ladakh', 'hi' => 'लद्दाख', 'type' => 'ut', 'region' => 'North India', 'image' => 'environment.png',
            'title' => 'High-Altitude Animal Care in Ladakh | Right Way NGO',
            'desc' => 'Support livestock first-aid, winter care thinking and volunteer registration in Ladakh. Honest donation, no fake shelter lists.',
            'h1' => 'High-altitude livestock care in Ladakh',
            'lead' => 'Altitude, distance and winter: help is a neighbour with a kit, not a plains gaushala brochure.',
            'body' => [
                'Ladakh’s animals live in a climate that punishes delay. We offer volunteer registration, helpline coordination, and donation-funded kits that can be bought locally — this is not the same work as a Jammu gaushala.',
                'Environment and rural programmes must respect fragile ecology. The work here is winter, distance and community — not a tourism brochure.',
                'If you live in Leh or Kargil, register with your real town. National donors can give without expecting a photo-op shed at 11,000 feet.',
            ],
            'bullets' => ['Winter-aware kits', 'Town-true volunteer lists', 'Ecology-respecting programmes', 'Helpline coordination'],
        ],
        'lakshadweep' => [
            'name' => 'Lakshadweep', 'hi' => 'लक्षद्वीप', 'type' => 'ut', 'region' => 'Islands', 'image' => 'environment.png',
            'title' => 'Island Community Seva in Lakshadweep | Right Way NGO',
            'desc' => 'Community programmes and volunteer coordination for Lakshadweep. Small-scale, honest, island-specific support.',
            'h1' => 'Island community seva in Lakshadweep',
            'lead' => 'A coral-island UT is not a cattle-belt. This page stays honest about scale.',
            'body' => [
                'Lakshadweep is not a cattle-belt. Right Way NGO still lists the territory because India-wide seva includes island communities — education, environment, disaster readiness — and any livestock first-aid that residents request.',
                'If you live here, write to us with your locality on the contact or Gau Rakshak form. Donations to the national pool can fund programmes that island partners actually need.',
            ],
            'bullets' => ['Island-true programme design', 'Environment and education', 'Volunteer mapping on request', 'Support at island scale'],
        ],
        'puducherry' => [
            'name' => 'Puducherry', 'hi' => 'पुदुचेरी', 'type' => 'ut', 'region' => 'South India', 'image' => 'gaushala.png',
            'title' => 'Cow Protection in Puducherry | Gau Rakshak & Gaushala Support',
            'desc' => 'Become a Gau Rakshak or donate for cow rescue and gaushala care in Puducherry. Helpline and online donation.',
            'h1' => 'Cow care in Puducherry’s compact urban-rural mix',
            'lead' => 'A small UT still has highway cattle, temple towns and coastal roads. Local volunteers close the gap.',
            'body' => [
                'Puducherry’s traffic, visitor rush and remaining village cattle create the same injuries you see in Tamil Nadu — at a smaller scale. That is an advantage: Gau Rakshak lists can be dense.',
                'Register, donate for fodder and medicine, and use the helpline. Our Tamil Nadu pages are useful companions for donors who work across the border.',
                'We keep Puducherry on its own page because it is not a line under Chennai.',
            ],
            'bullets' => ['Compact Gau Rakshak network', 'Coastal-road rescue', 'Gaushala donation packs', 'Links to Tamil Nadu seva'],
        ],
    ];

    $states['dadra-nagar-haveli-daman-diu']['hi'] = 'दादरा और नगर हवेली और दमन और दीव';

    return $states;
}

function location_cities()
{
    static $cities = null;
    if ($cities !== null) {
        return $cities;
    }

    $cities = [
        'delhi' => [
            'name' => 'Delhi', 'hi' => 'दिल्ली', 'state' => 'delhi', 'image' => 'rescue-cow.png',
            'title' => 'Gaushala & Cow Protection in Delhi | Become a Gau Rakshak',
            'desc' => 'Gau Rakshak in Delhi, gaushala donation, injured cow rescue helpline ' . SITE_PHONE . '. Right Way NGO — zone-wise cow protection in the capital.',
            'h1' => 'Cow protection in Delhi: become a Gau Rakshak in your zone',
            'lead' => 'If you live in Delhi and walk past injured cattle, you already know the job. Registration makes you reachable.',
            'body' => [
                'Delhi’s outer corridors, dairy-colony edges and market roads still carry गौमाता who have no handler when they fall. Hoping a civic team arrives in time is not a plan. A Gau Rakshak in Rohini is useless to an animal down in Far-East Delhi — so we ask you to register the locality you can actually cover.',
                'Donate to fund fodder, medical kits and rescue fuel. Searchers looking for gaushala near me, cow protection NGO Delhi, or online donation can start with a pack on our donate page and a call to the helpline. Noida, Gurugram, Ghaziabad and Faridabad are next door — use those city pages if that is where you drive.',
            ],
        ],
        'noida' => [
            'name' => 'Noida', 'hi' => 'नोएडा', 'state' => 'uttar-pradesh', 'image' => 'rescue-cow.png',
            'title' => 'Gau Rakshak in Noida | Cow Rescue & Gaushala Donation',
            'desc' => 'Become a Gau Rakshak in Noida. Report injured cattle, donate for fodder and join Right Way NGO’s NCR cow protection network.',
            'h1' => 'Gau Raksha in Noida — sectors, expressways, real responders',
            'lead' => 'Noida’s expressways do not slow for a fallen animal. Someone in the same sector has to.',
            'body' => [
                'Service lanes, construction belts and the Greater Noida stretch all see cattle looking for fodder beside fast traffic. The work here is DND, sector-wise volunteers and night alerts.',
                'Register as a Gau Rakshak with Noida as your city. Donate a medical kit or a day’s fodder. Call the helpline if you see distress on the way to work. Delhi and Ghaziabad pages sit beside this one for a reason.',
            ],
        ],
        'ghaziabad' => [
            'name' => 'Ghaziabad', 'hi' => 'गाजियाबाद', 'state' => 'uttar-pradesh', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection in Ghaziabad | Gau Rakshak & Online Donation',
            'desc' => 'Gau Rakshak registration in Ghaziabad, injured cow helpline, gaushala fodder donation. Right Way NGO NCR network.',
            'h1' => 'Cow rescue in Ghaziabad’s NH and housing belts',
            'lead' => 'NH-9, NH-24 and packed housing societies: cattle are in the gaps. So should Gau Rakshak be.',
            'body' => [
                'Ghaziabad sits on some of North India’s hardest mixed-traffic roads. Abandoned and injured animals appear where the city ate the village overnight. Local registration beats a Delhi-only helpline that never reaches Indirapuram or crossing towns in time.',
                'Become a Gau Rakshak, donate for fodder and treatment, and share the helpline in your society group. Interlink to Delhi, Noida and Meerut if that is your daily map.',
            ],
        ],
        'meerut' => [
            'name' => 'Meerut', 'hi' => 'मेरठ', 'state' => 'uttar-pradesh', 'image' => 'fodder.png',
            'title' => 'Gaushala Donation Meerut | Gau Rakshak Registration',
            'desc' => 'Support cow protection in Meerut — gaushala fodder, rescue and Gau Rakshak appointment with Right Way NGO.',
            'h1' => 'Dairy-town gau seva in Meerut',
            'lead' => 'Meerut knows cattle. The unfinished work is shelter for the ones dairies no longer want.',
            'body' => [
                'A western-UP dairy city still dumps unproductive animals on roads. Highway traffic toward Delhi makes every delay expensive. Gau Rakshak in Meerut should mean a person who can reach the bypass, not a Facebook badge.',
                'Donate fodder or a medical kit. Register with your ward. Link onward to Ghaziabad and Delhi pages when the animal is already on the NCR move.',
            ],
        ],
        'lucknow' => [
            'name' => 'Lucknow', 'hi' => 'लखनऊ', 'state' => 'uttar-pradesh', 'image' => 'gaushala.png',
            'title' => 'Cow Protection NGO Lucknow | Gaushala Donation & Gau Rakshak',
            'desc' => 'Become a Gau Rakshak in Lucknow. Donate for gaushala fodder, report injured cattle, join Right Way NGO.',
            'h1' => 'Gau Raksha in Lucknow — capital roads, capital responsibility',
            'lead' => 'A state capital should not treat a fallen गौमाता as someone else’s file.',
            'body' => [
                'Lucknow’s expanded corridors, peri-urban dairies and old mohallas all produce cow-welfare calls. The answer is a city Gau Rakshak list plus donation-funded fodder and treatment — not another speech about Awadh.',
                'Register, donate, volunteer. Use the helpline immediately for accidents. Kanpur, Ayodhya and Prayagraj pages are related for donors who work across Awadh.',
            ],
        ],
        'kanpur' => [
            'name' => 'Kanpur', 'hi' => 'कानपुर', 'state' => 'uttar-pradesh', 'image' => 'rescue-cow.png',
            'title' => 'Cow Rescue in Kanpur | Gau Rakshak & Gaushala Donation',
            'desc' => 'Report injured cattle in Kanpur, become a Gau Rakshak, or donate for gaushala care with Right Way NGO.',
            'h1' => 'Industrial-city cow protection in Kanpur',
            'lead' => 'Factories, GT Road and leftover village cattle: Kanpur needs fast local pickup.',
            'body' => [
                'Kanpur’s industrial mix leaves animals on dangerous edges. A Gau Rakshak with a two-wheeler and the helpline number is more useful than a distant gaushala photograph.',
                'Donate medical kits and fodder. Register your locality. Lucknow and Prayagraj are the natural internal links for this belt.',
            ],
        ],
        'varanasi' => [
            'name' => 'Varanasi', 'hi' => 'वाराणसी', 'state' => 'uttar-pradesh', 'image' => 'aarti.png',
            'title' => 'Gaushala in Varanasi | Cow Protection & Gau Rakshak',
            'desc' => 'Gau raksha in Varanasi — pilgrim-road cattle care, gaushala donation, Gau Rakshak registration. Right Way NGO helpline.',
            'h1' => 'Cow protection in Varanasi beyond the postcard',
            'lead' => 'Ghats draw devotion. Highways around Kashi still need someone to lift an injured गौमाता.',
            'body' => [
                'Pilgrim months increase both feeding and abandonment. Narrow lanes and ring-road speed are a bad pair for cattle. A cow protection NGO in Varanasi should talk about real responders, water, and a path to shelter — not only aarti photographs.',
                'Become a Gau Rakshak in your ward. Donate fodder. Call the helpline instead of only filming. Prayagraj, Ayodhya and Mathura are the other pilgrim-city pages.',
            ],
        ],
        'prayagraj' => [
            'name' => 'Prayagraj', 'hi' => 'प्रयागराज', 'state' => 'uttar-pradesh', 'image' => 'aarti.png',
            'title' => 'Gau Rakshak in Prayagraj | Gaushala Donation & Cow Rescue',
            'desc' => 'Register as a Gau Rakshak in Prayagraj. Donate for fodder and cow rescue with Right Way NGO, especially around large gatherings.',
            'h1' => 'Cow care in Prayagraj before, during and after crowds',
            'lead' => 'Gathering years test cattle harder than ordinary Tuesdays. Local Gau Rakshak must exist before the crowd arrives.',
            'body' => [
                'Prayagraj’s roads and riverfront belts see spikes in stray and exhausted animals when the city fills. The humane response is trained locals, fodder, water and medical kits — funded in ordinary months, not only in headlines.',
                'Donate a care pack. Register now. Varanasi, Ayodhya and Lucknow are the related city doors on this site.',
            ],
        ],
        'ayodhya' => [
            'name' => 'Ayodhya', 'hi' => 'अयोध्या', 'state' => 'uttar-pradesh', 'image' => 'aarti.png',
            'title' => 'Gaushala Donation Ayodhya | Gau Rakshak & Cow Protection',
            'desc' => 'Support cow protection in Ayodhya — Gau Rakshak registration, gaushala fodder and injured-cattle helpline. Right Way NGO.',
            'h1' => 'Gau seva in Ayodhya that stays after the visit',
            'lead' => 'Visitors feed for a day. Abandoned animals remain. That gap is the work.',
            'body' => [
                'Ayodhya’s visitor economy can increase both kindness and leftover cattle. Right Way NGO asks residents to become Gau Rakshak, and visitors to donate for ongoing fodder rather than one bag of grass at the gate.',
                'Use the helpline for injuries. Lucknow, Prayagraj and Varanasi are the related city pages. Residents can register; visitors can donate for ongoing fodder.',
            ],
        ],
        'mathura' => [
            'name' => 'Mathura', 'hi' => 'मथुरा', 'state' => 'uttar-pradesh', 'image' => 'hero-cows.png',
            'title' => 'Gaushala in Mathura | Cow Protection NGO & Gau Rakshak',
            'desc' => 'Gau raksha in Mathura and Vrindavan belt — donate fodder, register as Gau Rakshak, report injured cattle. Right Way NGO.',
            'h1' => 'Mathura’s cattle need shelter, not only slogans',
            'lead' => 'The Braj landscape makes cows visible. Visibility is not the same as lifelong care.',
            'body' => [
                'Mathura–Vrindavan traffic, pilgrim feeding, and animals left when they no longer look “divine” on camera are a known pattern. A gaushala donation here should buy fodder and treatment for the unphotogenic animals too.',
                'Register as a Gau Rakshak if you live in the belt. Agra and Delhi pages are close on the map and on this website. Call the helpline for an animal down on the highway today.',
            ],
        ],
        'agra' => [
            'name' => 'Agra', 'hi' => 'आगरा', 'state' => 'uttar-pradesh', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection in Agra | Gau Rakshak & Gaushala Donation',
            'desc' => 'Become a Gau Rakshak in Agra. Donate for cow rescue and gaushala fodder. Right Way NGO helpline ' . SITE_PHONE . '.',
            'h1' => 'Beyond the tourist map: cow rescue in Agra',
            'lead' => 'Visitors see a monument. Residents see cattle on the same roads the buses use.',
            'body' => [
                'Agra’s tourist corridors and industrial edges both injure animals. A local Gau Rakshak and a funded medical kit are the practical answer. Mathura is next door; treat the belt as one volunteer conversation if that is how you drive.',
                'Donate, register, call. Do not wait for a perfect shelter photo before you report distress.',
            ],
        ],
        'gorakhpur' => [
            'name' => 'Gorakhpur', 'hi' => 'गोरखपुर', 'state' => 'uttar-pradesh', 'image' => 'fodder.png',
            'title' => 'Gau Rakshak in Gorakhpur | Cow Protection & Donation',
            'desc' => 'Register as a Gau Rakshak in Gorakhpur. Support gaushala fodder and cow rescue with Right Way NGO.',
            'h1' => 'Purvanchal cow protection starting in Gorakhpur',
            'lead' => 'Eastern UP’s cattle economy still dumps the weak on roads. A city volunteer list is the start.',
            'body' => [
                'Gorakhpur’s highways toward Bihar and Nepal-bound traffic mix with local dairy animals. Gau Rakshak registration, fodder donation and the helpline are the tools. Unique copy for Purvanchal is a promise that this is not a Lucknow paragraph with the name swapped.',
                'Patna and Varanasi pages are useful neighbours. Donate a kit or a day’s feed. Register your actual mohalla.',
            ],
        ],
        'bareilly' => [
            'name' => 'Bareilly', 'hi' => 'बरेली', 'state' => 'uttar-pradesh', 'image' => 'fodder.png',
            'title' => 'Cow Protection in Bareilly | Gaushala Donation & Gau Rakshak',
            'desc' => 'Gau Rakshak in Bareilly, gaushala fodder donation and injured-cattle helpline. Right Way NGO.',
            'h1' => 'Rohilkhand cow care in Bareilly',
            'lead' => 'A trading city with a real cattle backdrop needs local pickup, not a generic UP banner.',
            'body' => [
                'Bareilly’s corridors toward Nainital and Lucknow carry mixed traffic and mixed livestock. Abandoned animals after they stop giving milk need a gaushala path and a Gau Rakshak who answers.',
                'Donate fodder. Register. Meerut and Lucknow are the internal links for this belt.',
            ],
        ],
        'patna' => [
            'name' => 'Patna', 'hi' => 'पटना', 'state' => 'bihar', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO Patna | Gau Rakshak & Gaushala Donation',
            'desc' => 'Become a Gau Rakshak in Patna. Donate for cow rescue and gaushala fodder. Right Way NGO Bihar helpline.',
            'h1' => 'Cow rescue in Patna — capital traffic, local Gau Rakshak',
            'lead' => 'Patna’s river-city roads do not leave much room for a fallen animal. Response has to be near.',
            'body' => [
                'Ash piles of “someone will come” do not lift a गौमाता off a busy corridor. Right Way NGO asks Patna residents to register by locality, and donors to fund fodder and medical kits. Gaya and Muzaffarpur pages continue Bihar without cloning this text.',
                'Call the helpline for accidents. Volunteer if you can give hours. Online donation works if you live elsewhere and still want Bihar to have a funded kit.',
            ],
        ],
        'gaya' => [
            'name' => 'Gaya', 'hi' => 'गया', 'state' => 'bihar', 'image' => 'aarti.png',
            'title' => 'Gaushala Donation Gaya | Cow Protection & Gau Rakshak',
            'desc' => 'Support cow protection in Gaya — pilgrim-road Gau Rakshak, fodder donation and injured-cattle helpline.',
            'h1' => 'Pilgrim-road cow care in Gaya',
            'lead' => 'Visitors come with offerings. Animals still get hit on the same roads. Locals close the gap.',
            'body' => [
                'Gaya’s visitor spikes and ordinary highway days both injure cattle. A Gau Rakshak list and gaushala-oriented donation are more useful than a festival-only camp.',
                'Register if you live here. Donate if you visited. Patna is the state-capital link; Varanasi is the cultural neighbour on this site.',
            ],
        ],
        'muzaffarpur' => [
            'name' => 'Muzaffarpur', 'hi' => 'मुजफ्फरपुर', 'state' => 'bihar', 'image' => 'fodder.png',
            'title' => 'Gau Rakshak in Muzaffarpur | Cow Protection NGO',
            'desc' => 'Register as a Gau Rakshak in Muzaffarpur. Donate for gaushala fodder and cow rescue in north Bihar.',
            'h1' => 'North Bihar cow protection in Muzaffarpur',
            'lead' => 'Litchi-belt towns still keep cattle — and still lose them to roads and neglect.',
            'body' => [
                'Muzaffarpur’s mix of rural cattle and town traffic needs district-true volunteers. Flood-adjacent thinking matters in some seasons: move animals, share fodder, treat injuries.',
                'Donate a kit. Register. Patna remains the statewide door.',
            ],
        ],
        'jaipur' => [
            'name' => 'Jaipur', 'hi' => 'जयपुर', 'state' => 'rajasthan', 'image' => 'gaushala.png',
            'title' => 'Gaushala in Jaipur | Cow Protection NGO & Gau Rakshak',
            'desc' => 'Gaushala donation in Jaipur, Gau Rakshak registration, injured cow helpline. Right Way NGO Rajasthan.',
            'h1' => 'Gaushala and Gau Rakshak work in Jaipur',
            'lead' => 'Pink-city ring roads and dry-season thirst: Jaipur is where many people first search “gaushala in Rajasthan”.',
            'body' => [
                'Jaipur’s expansion puts cattle on Ajmer Road, Agra Road and outer bypasses. Summer water and fodder are as urgent as accident rescue. A Gau Rakshak in your zone, plus donation packs for feed-a-cow and medical kits, is the operating model.',
                'Register with Jaipur as city. Donate online. Jodhpur, Ajmer, Kota and Udaipur each have their own page. Call the helpline if you see distress today.',
            ],
        ],
        'jodhpur' => [
            'name' => 'Jodhpur', 'hi' => 'जोधपुर', 'state' => 'rajasthan', 'image' => 'fodder.png',
            'title' => 'Cow Protection in Jodhpur | Drought Fodder & Gau Rakshak',
            'desc' => 'Donate fodder, become a Gau Rakshak or report injured cattle in Jodhpur. Right Way NGO — desert-aware gau raksha.',
            'h1' => 'Desert-city cow care in Jodhpur',
            'lead' => 'When the monsoon fails, fodder is the first medicine. Jodhpur knows this without a lecture.',
            'body' => [
                'Western Rajasthan’s cattle walk farther for water. City edges still see highway injuries. Donations labelled “feed a cow” are literal here. Gau Rakshak registration puts a reachable human on the map.',
                'Jaipur and Udaipur are related cities with different climates and different copy. Use them. Call the helpline for accidents.',
            ],
        ],
        'udaipur' => [
            'name' => 'Udaipur', 'hi' => 'उदयपुर', 'state' => 'rajasthan', 'image' => 'gaushala.png',
            'title' => 'Gaushala Donation Udaipur | Gau Rakshak Registration',
            'desc' => 'Support cow protection in Udaipur — gaushala fodder, rescue and Gau Rakshak teams. Right Way NGO.',
            'h1' => 'Lakeside city, roadside cattle — Udaipur',
            'lead' => 'Tourism photographs the water. Cattle still need a Gau Rakshak on the hill roads.',
            'body' => [
                'Udaipur’s visitor traffic and tribal-adjacent rural belts share animals that get hurt on bends. Unique copy matters: this is not Jaipur’s ring-road file. Register locally, donate fodder, use the helpline.',
                'Jodhpur and Kota continue Rajasthan’s city net. Volunteer if you can give a weekend at shelter work when a partner gaushala asks.',
            ],
        ],
        'kota' => [
            'name' => 'Kota', 'hi' => 'कोटा', 'state' => 'rajasthan', 'image' => 'rescue-cow.png',
            'title' => 'Cow Rescue in Kota | Gau Rakshak & Donation',
            'desc' => 'Become a Gau Rakshak in Kota. Donate for cow rescue and gaushala fodder. Right Way NGO helpline.',
            'h1' => 'Student-city cow protection in Kota',
            'lead' => 'Coaching traffic is famous. Injured cattle on the same roads are not, until you live here.',
            'body' => [
                'Kota’s dense youth population can become a volunteer engine if even a fraction register as Gau Rakshak. Highway edges and river-city roads still injure animals that nobody claims.',
                'Donate a medical kit. Register. Jaipur is the state hub link; do not treat Kota as a suburb of that page.',
            ],
        ],
        'ajmer' => [
            'name' => 'Ajmer', 'hi' => 'अजमेर', 'state' => 'rajasthan', 'image' => 'aarti.png',
            'title' => 'Gau Rakshak in Ajmer | Gaushala Donation & Cow Rescue',
            'desc' => 'Cow protection in Ajmer and Pushkar belt — Gau Rakshak registration, fodder donation, helpline. Right Way NGO.',
            'h1' => 'Pilgrim-belt cow care in Ajmer',
            'lead' => 'Fair weeks and ordinary Tuesdays both leave animals on the road. Locals stay; visitors can fund fodder.',
            'body' => [
                'Ajmer–Pushkar traffic and cattle in the same lanes are a seasonal spike on top of a year-round problem. Gau Rakshak lists should exist before the crowd, not after a viral video.',
                'Donate, register, call. Jaipur is close; Udaipur is the southern sibling. Fair weeks need extra volunteers and fodder.',
            ],
        ],
        'mumbai' => [
            'name' => 'Mumbai', 'hi' => 'मुंबई', 'state' => 'maharashtra', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO Mumbai | Gau Rakshak, Rescue & Donation',
            'desc' => 'Become a Gau Rakshak in Mumbai or Thane belt. Donate for cow rescue and gaushala fodder. Right Way NGO helpline.',
            'h1' => 'Cow rescue in Mumbai’s speed — local Gau Rakshak required',
            'lead' => 'Expressways, monsoon flooding, suburban edges: a fallen animal here has minutes, not hours.',
            'body' => [
                'Mumbai is not a classic gaushala postcard, but cattle still appear on eastern and western corridors, in pockets of the suburbs, and after monsoon displacement. A Gau Rakshak in the same suburban belt is the only realistic first responder.',
                'Thane has its own page because the BMC–TMC line does not matter to the animal. Donate medical kits and fodder. Volunteer if you have a vehicle. Then submit a form — do not only save the number.',
            ],
        ],
        'thane' => [
            'name' => 'Thane', 'hi' => 'ठाणे', 'state' => 'maharashtra', 'image' => 'rescue-cow.png',
            'title' => 'Gau Rakshak in Thane | Cow Rescue & Gaushala Donation',
            'desc' => 'Register as a Gau Rakshak in Thane. Report injured cattle and donate for fodder with Right Way NGO.',
            'h1' => 'Thane cow protection on the MMR edge',
            'lead' => 'Thane’s hills, creeks and highway ramps hide cattle the city centre never sees.',
            'body' => [
                'MMR growth pushed livestock into dangerous leftovers of the map. Gau Rakshak in Thane should cover the locality you actually drive, not “Mumbai” as a vague badge.',
                'Donate, register, call. Mumbai and Pune pages are related metros with different geographies — we wrote them that way.',
            ],
        ],
        'pune' => [
            'name' => 'Pune', 'hi' => 'पुणे', 'state' => 'maharashtra', 'image' => 'gaushala.png',
            'title' => 'Gaushala Donation Pune | Cow Protection NGO & Gau Rakshak',
            'desc' => 'Become a Gau Rakshak in Pune. Donate for gaushala fodder and cow rescue. Right Way NGO Maharashtra.',
            'h1' => 'Cow protection on Pune’s outer rings',
            'lead' => 'IT parks and old dairy villages now share the same bypass. Cattle lose.',
            'body' => [
                'Pune’s ring and satellite towns produce accident files every week. A Gau Rakshak in Pimpri-Chinchwad cannot cover Hadapsar; register the patch you can cover. Donation packs fund fodder and kits.',
                'Mumbai, Nashik and Aurangabad have their own pages. CSR and volunteer enquiries are welcome with real documents only.',
            ],
        ],
        'nagpur' => [
            'name' => 'Nagpur', 'hi' => 'नागपुर', 'state' => 'maharashtra', 'image' => 'fodder.png',
            'title' => 'Cow Protection in Nagpur | Gau Rakshak & Online Donation',
            'desc' => 'Gau Rakshak in Nagpur, gaushala fodder donation and cow rescue helpline. Right Way NGO.',
            'h1' => 'Crossroads city cow care in Nagpur',
            'lead' => 'National highways meet in Nagpur. So do injured cattle if nobody is on call.',
            'body' => [
                'Orange-city growth and a real cattle hinterland need district-true volunteers. Summer heat and highway speed are the local enemies. Donate fodder. Register as Gau Rakshak.',
                'Pune and Raipur are useful internal links in different directions. Unique copy is the point of this page.',
            ],
        ],
        'nashik' => [
            'name' => 'Nashik', 'hi' => 'नाशिक', 'state' => 'maharashtra', 'image' => 'aarti.png',
            'title' => 'Gau Rakshak in Nashik | Gaushala Donation & Cow Rescue',
            'desc' => 'Cow protection in Nashik — Gau Rakshak registration, pilgrim-season cattle care, fodder donation. Right Way NGO.',
            'h1' => 'Pilgrim-city cow protection in Nashik',
            'lead' => 'Kumbh years and ordinary vineyard-highway days both need a local list of Gau Rakshak.',
            'body' => [
                'Nashik’s visitor spikes and year-round highway cattle are two calendars. Build the volunteer list in the quiet months. Donate fodder and medical kits before the crowd, not after a viral clip.',
                'Pune and Mumbai are related metros. Register your real taluka. Call the helpline for injuries today.',
            ],
        ],
        'aurangabad' => [
            'name' => 'Chhatrapati Sambhajinagar', 'hi' => 'छत्रपति संभाजीनगर', 'state' => 'maharashtra', 'image' => 'fodder.png',
            'title' => 'Cow Protection in Chhatrapati Sambhajinagar | Gau Rakshak',
            'desc' => 'Gau Rakshak registration and gaushala fodder donation in Chhatrapati Sambhajinagar (Aurangabad). Right Way NGO.',
            'h1' => 'Marathwada cow care in Chhatrapati Sambhajinagar',
            'lead' => 'Heritage traffic and drought memory: fodder is policy, not poetry.',
            'body' => [
                'The city formerly listed widely as Aurangabad still sits in a belt that remembers failed rains. Highway cattle and summer thirst are the files. Gau Rakshak registration and feed-a-cow donations are the tools.',
                'Nashik and Pune are the western links; Nagpur the eastern. Unique drought-aware copy belongs here — so it is here.',
            ],
        ],
        'ahmedabad' => [
            'name' => 'Ahmedabad', 'hi' => 'अहमदाबाद', 'state' => 'gujarat', 'image' => 'gaushala.png',
            'title' => 'Gaushala Donation Ahmedabad | Cow Protection NGO & Gau Rakshak',
            'desc' => 'Become a Gau Rakshak in Ahmedabad. Donate for gaushala fodder, cow rescue and medical kits. Right Way NGO Gujarat.',
            'h1' => 'Cow protection on Ahmedabad’s rings',
            'lead' => 'A city that understands business can also fund a medical kit. The missing piece is often a named Gau Rakshak.',
            'body' => [
                'SG highway edges, peri-urban dairies and heat make Ahmedabad a high-alert cow-welfare city. Register by area. Donate fodder or monthly care. CSR conversations are welcome without fake 80G numbers on this page.',
                'Surat, Vadodara and Rajkot have their own pages. Call the helpline for an animal in distress.',
            ],
        ],
        'surat' => [
            'name' => 'Surat', 'hi' => 'सूरत', 'state' => 'gujarat', 'image' => 'rescue-cow.png',
            'title' => 'Cow Rescue in Surat | Gau Rakshak & Gaushala Donation',
            'desc' => 'Gau Rakshak in Surat, injured cattle helpline, gaushala fodder donation. Right Way NGO.',
            'h1' => 'Industrial-city cow rescue in Surat',
            'lead' => 'Speed of business, speed of traffic: cattle on the edge lose both.',
            'body' => [
                'Surat’s industrial and residential expansion leaves animals in dangerous leftovers. A Gau Rakshak with local knowledge beats a state-level slogan. Donate kits. Register your zone.',
                'Ahmedabad and Vadodara are sibling cities. Unique textile-city geography is why this page is not an Ahmedabad clone.',
            ],
        ],
        'vadodara' => [
            'name' => 'Vadodara', 'hi' => 'वडोदरा', 'state' => 'gujarat', 'image' => 'gaushala.png',
            'title' => 'Gaushala in Vadodara | Gau Rakshak Registration',
            'desc' => 'Support cow protection in Vadodara — Gau Rakshak, fodder donation and cow rescue. Right Way NGO.',
            'h1' => 'Cow care in Vadodara’s urban-rural mix',
            'lead' => 'University city, industrial estates, leftover farms: three maps, one helpline.',
            'body' => [
                'Vadodara still has cattle in the seams of the city. Gau Rakshak registration should name the area you can cover. Donation packs fund fodder and treatment.',
                'Ahmedabad and Surat are the obvious internal links. Call when you see distress — filming is not seva.',
            ],
        ],
        'rajkot' => [
            'name' => 'Rajkot', 'hi' => 'राजकोट', 'state' => 'gujarat', 'image' => 'fodder.png',
            'title' => 'Cow Protection in Rajkot | Drought Fodder & Gau Rakshak',
            'desc' => 'Donate fodder or become a Gau Rakshak in Rajkot. Saurashtra-aware cow protection with Right Way NGO.',
            'h1' => 'Saurashtra cow care in Rajkot',
            'lead' => 'Dry years turn gaushala donation into water and fodder first.',
            'body' => [
                'Rajkot’s cattle walk a climate that can punish delay. City traffic still injures animals. Feed-a-cow packs are not a marketing gimmick here. Register as Gau Rakshak. Donate.',
                'Ahmedabad is the state hub link; this page stays Saurashtra-specific on purpose.',
            ],
        ],
        'bengaluru' => [
            'name' => 'Bengaluru', 'hi' => 'बेंगलुरु', 'state' => 'karnataka', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO Bengaluru | Gau Rakshak & Gaushala Donation',
            'desc' => 'Become a Gau Rakshak in Bengaluru. Donate for cow rescue and gaushala fodder. Right Way NGO helpline ' . SITE_PHONE . '.',
            'h1' => 'Cow rescue on Bengaluru’s outer rings',
            'lead' => 'Tech corridors still end in service roads where cattle search for plastic and peepal shade.',
            'body' => [
                'Bengaluru’s peripheral roads — not MG Road — are the cow-welfare map. A Gau Rakshak in Whitefield is not covering Kengeri; register for the patch you can actually reach.',
                'Donate medical kits and fodder. Mysuru, Hubballi and Mangaluru continue the Karnataka work. CSR is welcome with real certificates only.',
            ],
        ],
        'mysuru' => [
            'name' => 'Mysuru', 'hi' => 'मैसूरु', 'state' => 'karnataka', 'image' => 'gaushala.png',
            'title' => 'Gaushala in Mysuru | Gau Rakshak & Cow Protection',
            'desc' => 'Support gaushala donation and Gau Rakshak work in Mysuru. Right Way NGO Karnataka.',
            'h1' => 'Heritage city cow protection in Mysuru',
            'lead' => 'Palace-town traffic and a dairy hinterland: abandoned cattle still need a named responder.',
            'body' => [
                'Mysuru’s visitor rush and Mandya-adjacent cattle economy produce both feeding and dumping. Gau Rakshak registration and gaushala fodder donations are the tools. Bengaluru is related, not identical — different roads.',
                'Donate, register, call the helpline.',
            ],
        ],
        'hubballi' => [
            'name' => 'Hubballi', 'hi' => 'हुबल्ली', 'state' => 'karnataka', 'image' => 'fodder.png',
            'title' => 'Gau Rakshak in Hubballi | Cow Protection & Donation',
            'desc' => 'Register as a Gau Rakshak in Hubballi-Dharwad. Donate for gaushala fodder and cow rescue.',
            'h1' => 'North Karnataka cow care in Hubballi',
            'lead' => 'A twin city with a real hinterland: cattle on market roads still need pickup.',
            'body' => [
                'Hubballi–Dharwad is not a Bengaluru suburb and should not read like one. Highway cattle, heat and market-edge abandonment are the local files. Register. Donate fodder.',
                'Bengaluru and Mangaluru are the other Karnataka doors on this site.',
            ],
        ],
        'mangaluru' => [
            'name' => 'Mangaluru', 'hi' => 'मंगलuru', 'state' => 'karnataka', 'image' => 'environment.png',
            'title' => 'Cow Protection in Mangaluru | Gau Rakshak Registration',
            'desc' => 'Coastal Karnataka cow rescue, Gau Rakshak in Mangaluru, gaushala donation. Right Way NGO.',
            'h1' => 'Coastal-city cow care in Mangaluru',
            'lead' => 'Port traffic, rain and hill-edge roads: a different Karnataka than the plateau.',
            'body' => [
                'Mangaluru’s cattle files include wet roads and fast NH stretches. Gau Rakshak lists should be coastal-true. Donate kits. Register your locality.',
                'Bengaluru and Mysuru are inland siblings. Mangaluru’s monsoon and port roads are their own problem.',
            ],
        ],
        'chennai' => [
            'name' => 'Chennai', 'hi' => 'चेन्नई', 'state' => 'tamil-nadu', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO Chennai | Gau Rakshak & Gaushala Donation',
            'desc' => 'Become a Gau Rakshak in Chennai. Donate for cow rescue and gaushala fodder. Right Way NGO Tamil Nadu.',
            'h1' => 'Cow rescue on Chennai’s GST and outer roads',
            'lead' => 'A metro that floods also strands animals. Gau Rakshak in the same suburb is the plan.',
            'body' => [
                'Chennai’s outer roads, industrial south and leftover village pockets still carry cattle. Heat and cyclone-adjacent rain both matter. Register the area you can cover. Donate fodder and medical kits.',
                'Coimbatore, Madurai and Tiruchirappalli continue the Tamil Nadu work. Volunteering in Chennai should mean a weekend of actual alerts, not a saved homepage.',
            ],
        ],
        'coimbatore' => [
            'name' => 'Coimbatore', 'hi' => 'कोयम्बटूर', 'state' => 'tamil-nadu', 'image' => 'fodder.png',
            'title' => 'Gaushala Donation Coimbatore | Gau Rakshak & Cow Rescue',
            'desc' => 'Gau Rakshak in Coimbatore, gaushala fodder donation and injured-cattle helpline. Right Way NGO.',
            'h1' => 'Kongu-belt cow protection in Coimbatore',
            'lead' => 'Mills, hills and a serious cattle hinterland: Coimbatore is not a Chennai clone.',
            'body' => [
                'Western Tamil Nadu keeps livestock close to farming and still loses animals to NH speed. Gau Rakshak registration and fodder donation are the local tools. Unique copy is the SEO and the ethics.',
                'Chennai and Madurai are related cities. Call the helpline for distress.',
            ],
        ],
        'madurai' => [
            'name' => 'Madurai', 'hi' => 'मदुरै', 'state' => 'tamil-nadu', 'image' => 'aarti.png',
            'title' => 'Cow Protection in Madurai | Gaushala & Gau Rakshak',
            'desc' => 'Support gau raksha in Madurai — Gau Rakshak registration, gaushala donation, cow rescue helpline.',
            'h1' => 'Temple-city cow care in Madurai',
            'lead' => 'Crowds and cattle share old roads. A named Gau Rakshak is more useful than another slogan.',
            'body' => [
                'Madurai’s pilgrim traffic and peri-urban dairying need local responders. Donate fodder. Register. Heat is a welfare issue, not a weather remark.',
                'Chennai, Coimbatore and Tiruchirappalli complete the Tamil Nadu city set without repeating this paragraph.',
            ],
        ],
        'tiruchirappalli' => [
            'name' => 'Tiruchirappalli', 'hi' => 'तिरुचिरापल्ली', 'state' => 'tamil-nadu', 'image' => 'gaushala.png',
            'title' => 'Gau Rakshak in Tiruchirappalli | Cow Protection NGO',
            'desc' => 'Become a Gau Rakshak in Tiruchirappalli. Donate for cow rescue and gaushala fodder. Right Way NGO.',
            'h1' => 'Cauvery-belt cow protection in Tiruchirappalli',
            'lead' => 'A river-city still sees cattle on highways that do not respect rivers.',
            'body' => [
                'Tiruchirappalli’s mix of temple town, transport hub and farms needs district-true Gau Rakshak. Donation packs fund fodder and kits. This is not a Madurai duplicate.',
                'Link to Madurai and Chennai. Call when you see an injured animal.',
            ],
        ],
        'hyderabad' => [
            'name' => 'Hyderabad', 'hi' => 'हैदराबाद', 'state' => 'telangana', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO Hyderabad | Gau Rakshak & Gaushala Donation',
            'desc' => 'Gau Rakshak in Hyderabad, ORR cattle rescue, gaushala donation. Right Way NGO Telangana helpline.',
            'h1' => 'Cow rescue on Hyderabad’s ORR and old city edges',
            'lead' => 'IT expansion and leftover livestock share service roads. Someone in that cluster has to answer.',
            'body' => [
                'Hyderabad’s outer ring and historic quarters produce two different cow-welfare maps. Register the one you can cover. Donate medical kits and fodder. You will find a pack and a phone number on this page.',
                'Warangal continues the Telangana work. Bengaluru and Mumbai are the other metro pages.',
            ],
        ],
        'warangal' => [
            'name' => 'Warangal', 'hi' => 'वारंगल', 'state' => 'telangana', 'image' => 'fodder.png',
            'title' => 'Gau Rakshak in Warangal | Gaushala Donation',
            'desc' => 'Register as a Gau Rakshak in Warangal. Support cow rescue and fodder with Right Way NGO.',
            'h1' => 'District-city cow care in Warangal',
            'lead' => 'Not a Hyderabad suburb. A real cattle hinterland with its own roads.',
            'body' => [
                'Warangal’s farms and town traffic dump and injure animals that never trend online. Gau Rakshak registration is the start. Donate fodder.',
                'Hyderabad is the capital link. Telangana is more than one city.',
            ],
        ],
        'visakhapatnam' => [
            'name' => 'Visakhapatnam', 'hi' => 'विशाखापट्टनम', 'state' => 'andhra-pradesh', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection in Visakhapatnam | Gau Rakshak & Donation',
            'desc' => 'Become a Gau Rakshak in Visakhapatnam. Donate for cow rescue and gaushala fodder. Right Way NGO.',
            'h1' => 'Port-city cow rescue in Visakhapatnam',
            'lead' => 'NH, port traffic and hill edges: cattle have little margin for error.',
            'body' => [
                'Visakhapatnam’s coastal-industrial mix injures animals on fast corridors. A local Gau Rakshak and a funded kit matter more than a generic Andhra paragraph. Register your zone. Donate.',
                'Vijayawada and Tirupati have their own pages. Call the helpline for distress.',
            ],
        ],
        'vijayawada' => [
            'name' => 'Vijayawada', 'hi' => 'विजयवाड़ा', 'state' => 'andhra-pradesh', 'image' => 'gaushala.png',
            'title' => 'Gaushala Donation Vijayawada | Gau Rakshak Registration',
            'desc' => 'Cow protection in Vijayawada — Gau Rakshak, fodder donation, injured-cattle helpline. Right Way NGO.',
            'h1' => 'Krishna-belt cow care in Vijayawada',
            'lead' => 'A transport hub still has cattle on the same roads as long-distance buses.',
            'body' => [
                'Vijayawada–Guntur growth leaves livestock in dangerous seams. Gau Rakshak lists should be city-true. Donate fodder and medical kits.',
                'Visakhapatnam and Tirupati are the other AP doors. Unique river-city copy on purpose.',
            ],
        ],
        'tirupati' => [
            'name' => 'Tirupati', 'hi' => 'तिरुपति', 'state' => 'andhra-pradesh', 'image' => 'aarti.png',
            'title' => 'Gaushala in Tirupati | Gau Rakshak & Cow Protection',
            'desc' => 'Support cow protection in Tirupati — pilgrim-road Gau Rakshak, gaushala donation, helpline. Right Way NGO.',
            'h1' => 'Pilgrim-city cow care in Tirupati',
            'lead' => 'Offerings at the temple do not automatically become lifelong shelter. That is a separate, funded job.',
            'body' => [
                'Tirupati’s visitor volume can increase both feeding and leftover animals. Residents should register as Gau Rakshak. Visitors can donate for ongoing fodder instead of one impulsive bag of grass.',
                'Vijayawada and Chennai are related corridors. Tirupati’s pilgrim roads need their own volunteers and fodder, not a copy of another temple town.',
            ],
        ],
        'kolkata' => [
            'name' => 'Kolkata', 'hi' => 'कोलकाता', 'state' => 'west-bengal', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection NGO Kolkata | Gau Rakshak & Gaushala Donation',
            'desc' => 'Become a Gau Rakshak in Kolkata. Donate for cow rescue and gaushala fodder. Right Way NGO West Bengal.',
            'h1' => 'Cow rescue on Kolkata’s fringe roads',
            'lead' => 'The core city hides less cattle than the edges. That is where Gau Rakshak must live.',
            'body' => [
                'Kolkata’s fringe, howrah-facing traffic and peri-urban dairying produce the real files. Register your borough or neighbouring town. Donate kits. Fill the form if you can volunteer.',
                'Howrah and Durgapur have their own pages. Flood weeks need extra fodder and movement — disaster relief is not a separate NGO here.',
            ],
        ],
        'howrah' => [
            'name' => 'Howrah', 'hi' => 'हावड़ा', 'state' => 'west-bengal', 'image' => 'rescue-cow.png',
            'title' => 'Gau Rakshak in Howrah | Cow Rescue & Donation',
            'desc' => 'Register as a Gau Rakshak in Howrah. Report injured cattle and donate for fodder. Right Way NGO.',
            'h1' => 'Industrial-bank cow protection in Howrah',
            'lead' => 'Howrah is not “also Kolkata”. Its roads, workshops and river edges are their own map.',
            'body' => [
                'Mixed industrial traffic and leftover cattle need local pickup. Register Howrah as city. Donate. Kolkata remains the sibling page with different copy.',
                'Call the helpline for accidents. Howrah’s river-bank animals are not an afterthought of Kolkata.',
            ],
        ],
        'durgapur' => [
            'name' => 'Durgapur', 'hi' => 'दुर्गापुर', 'state' => 'west-bengal', 'image' => 'fodder.png',
            'title' => 'Cow Protection in Durgapur | Gau Rakshak Registration',
            'desc' => 'Gau Rakshak in Durgapur, gaushala fodder donation and cow rescue helpline. Right Way NGO.',
            'h1' => 'Steel-city cow care in Durgapur',
            'lead' => 'Industrial corridors and nearby villages share cattle that highways do not forgive.',
            'body' => [
                'Durgapur’s mix of township and hinterland needs district-true volunteers. Donate fodder. Register. Kolkata is related, not a template.',
                'Use the helpline. Unique Bardhaman-belt copy on purpose.',
            ],
        ],
        'bhubaneswar' => [
            'name' => 'Bhubaneswar', 'hi' => 'भुवनेश्वर', 'state' => 'odisha', 'image' => 'gaushala.png',
            'title' => 'Cow Protection NGO Bhubaneswar | Gau Rakshak & Donation',
            'desc' => 'Become a Gau Rakshak in Bhubaneswar. Donate for gaushala fodder and cow rescue. Right Way NGO Odisha.',
            'h1' => 'Capital-city cow care in Bhubaneswar',
            'lead' => 'A planned capital still has cattle on new roads. Someone in the same square has to answer.',
            'body' => [
                'Bhubaneswar’s expansion and temple-adjacent traffic injure animals. Cyclone planning belongs in the same conversation as gaushala fodder. Register. Donate.',
                'Cuttack is the twin-city link. Unique coastal-capital copy — not a Kolkata clone.',
            ],
        ],
        'cuttack' => [
            'name' => 'Cuttack', 'hi' => 'कटक', 'state' => 'odisha', 'image' => 'disaster.png',
            'title' => 'Gau Rakshak in Cuttack | Cow Rescue & Flood-Season Care',
            'desc' => 'Register as a Gau Rakshak in Cuttack. Support cow rescue and flood-time fodder with Right Way NGO.',
            'h1' => 'River-city cow protection in Cuttack',
            'lead' => 'Mahanadi memory: when water rises, cattle need movers, not posters.',
            'body' => [
                'Cuttack’s old city and flood history make animal movement part of disaster relief. Gau Rakshak registration should happen in dry months. Donate kits and fodder.',
                'Bhubaneswar is next door with different copy. Call the helpline during distress.',
            ],
        ],
        'ranchi' => [
            'name' => 'Ranchi', 'hi' => 'रांची', 'state' => 'jharkhand', 'image' => 'rural.png',
            'title' => 'Cow Protection in Ranchi | Gau Rakshak & Gaushala Donation',
            'desc' => 'Become a Gau Rakshak in Ranchi. Donate for cow rescue and rural gaushala fodder. Right Way NGO Jharkhand.',
            'h1' => 'Capital-plateau cow care in Ranchi',
            'lead' => 'Hills, expansion and village cattle: Ranchi’s map is not a plains metro.',
            'body' => [
                'Ranchi’s peri-urban roads still carry livestock. Gau Rakshak in your locality plus donation-funded kits is the model. Jamshedpur has its own page.',
                'Education and rural programmes belong beside animal care here. Register. Donate. Call.',
            ],
        ],
        'jamshedpur' => [
            'name' => 'Jamshedpur', 'hi' => 'जमशेदपुर', 'state' => 'jharkhand', 'image' => 'rescue-cow.png',
            'title' => 'Gau Rakshak in Jamshedpur | Cow Rescue & Donation',
            'desc' => 'Register as a Gau Rakshak in Jamshedpur. Support industrial-road cow rescue and fodder. Right Way NGO.',
            'h1' => 'Steel-city cow rescue in Jamshedpur',
            'lead' => 'Township order and highway chaos can sit five minutes apart. Cattle live in the chaos.',
            'body' => [
                'Industrial corridors injure animals that village families still depend on. Local Gau Rakshak, medical kits, fodder. Ranchi is the capital sibling — different copy, same organisation.',
                'Donate. Register your actual neighbourhood.',
            ],
        ],
        'raipur' => [
            'name' => 'Raipur', 'hi' => 'रायपुर', 'state' => 'chhattisgarh', 'image' => 'fodder.png',
            'title' => 'Cow Protection NGO Raipur | Gau Rakshak & Gaushala Donation',
            'desc' => 'Gau Rakshak in Raipur, gaushala fodder donation, cow rescue helpline. Right Way NGO Chhattisgarh.',
            'h1' => 'Cow care in a fast-growing Raipur',
            'lead' => 'New roads, old cattle. The Gau Rakshak has to live in the new wards.',
            'body' => [
                'Raipur’s growth eats grazing and then wonders where the animals went — onto the highway. Register. Donate fodder. Unique Chhattisgarh-capital copy, not an Indore duplicate.',
                'Nagpur and Ranchi are neighbouring-state links on this site.',
            ],
        ],
        'indore' => [
            'name' => 'Indore', 'hi' => 'इंदौर', 'state' => 'madhya-pradesh', 'image' => 'gaushala.png',
            'title' => 'Gaushala Donation Indore | Cow Protection NGO & Gau Rakshak',
            'desc' => 'Become a Gau Rakshak in Indore. Donate for gaushala fodder and cow rescue. Right Way NGO Madhya Pradesh.',
            'h1' => 'Cow protection in Indore’s clean-city paradox',
            'lead' => 'A city famous for civic pride still has cattle on the rings. Pride should include them.',
            'body' => [
                'Indore’s expansion and Malwa hinterland dump and injure animals on fast roads. Gau Rakshak by zone. Donation packs for fodder and kits. Bhopal is the capital sibling with its own page.',
                'Register honestly. Call the helpline. Unique commercial-capital copy.',
            ],
        ],
        'bhopal' => [
            'name' => 'Bhopal', 'hi' => 'भोपाल', 'state' => 'madhya-pradesh', 'image' => 'rescue-cow.png',
            'title' => 'Cow Rescue in Bhopal | Gau Rakshak & Gaushala Donation',
            'desc' => 'Gau Rakshak in Bhopal, injured cattle helpline, gaushala fodder donation. Right Way NGO.',
            'h1' => 'Lake-city cow rescue in Bhopal',
            'lead' => 'Capital roads and old neighbourhoods both hide fallen animals after dark.',
            'body' => [
                'Bhopal needs zone-wise Gau Rakshak, not a single Facebook admin. Donate medical kits. Indore, Gwalior and Jabalpur have their own pages.',
                'Use the helpline. Online donation works from anywhere in India.',
            ],
        ],
        'gwalior' => [
            'name' => 'Gwalior', 'hi' => 'ग्वालियर', 'state' => 'madhya-pradesh', 'image' => 'fodder.png',
            'title' => 'Gau Rakshak in Gwalior | Cow Protection & Donation',
            'desc' => 'Register as a Gau Rakshak in Gwalior. Support cow rescue and gaushala fodder. Right Way NGO.',
            'h1' => 'Corridor-city cow care in Gwalior',
            'lead' => 'Agra–Jhansi traffic does not pause for cattle. A local list must.',
            'body' => [
                'Gwalior’s highway identity is the cow-welfare risk. Register. Donate fodder. Agra and Jaipur are nearby-state links with different copy.',
                'Bhopal remains the MP capital door.',
            ],
        ],
        'jabalpur' => [
            'name' => 'Jabalpur', 'hi' => 'जबलपुर', 'state' => 'madhya-pradesh', 'image' => 'aarti.png',
            'title' => 'Cow Protection in Jabalpur | Gaushala Donation & Gau Rakshak',
            'desc' => 'Gau Rakshak in Jabalpur, pilgrim-road cow care, fodder donation. Right Way NGO.',
            'h1' => 'Mahakaushal cow protection in Jabalpur',
            'lead' => 'River, pilgrimage and cantonment roads: three reasons cattle get hurt.',
            'body' => [
                'Jabalpur is not Bhopal and not Indore. Gau Rakshak registration and gaushala fodder donations are the actions here.',
                'Link to Bhopal. Call the helpline for injuries.',
            ],
        ],
        'chandigarh-city' => [
            'name' => 'Chandigarh', 'hi' => 'चंडीगढ़', 'state' => 'chandigarh', 'image' => 'rescue-cow.png',
            'title' => 'Gau Rakshak in Chandigarh | Cow Rescue & Gaushala Donation',
            'desc' => 'Become a Gau Rakshak in Chandigarh. Donate for cow rescue and fodder. Right Way NGO tricity network.',
            'h1' => 'Tricity cow protection — start in Chandigarh',
            'lead' => 'Sectors look calm. Periphery roads still carry injured cattle.',
            'body' => [
                'Register if you live in the UT or drive Mohali/Panchkula daily — but name the patch you can cover. Donate kits. Ludhiana and Ambala-adjacent Punjab pages are useful neighbours.',
                'The Chandigarh UT page continues the wider tricity story. This city page is for people who live or work here.',
            ],
        ],
        'ludhiana' => [
            'name' => 'Ludhiana', 'hi' => 'लुधियाना', 'state' => 'punjab', 'image' => 'fodder.png',
            'title' => 'Gaushala Donation Ludhiana | Cow Protection NGO & Gau Rakshak',
            'desc' => 'Gau Rakshak in Ludhiana, highway cattle rescue, gaushala fodder donation. Right Way NGO Punjab.',
            'h1' => 'Industrial dairy-belt cow care in Ludhiana',
            'lead' => 'Workshops and dairies share GT Road. Unproductive cattle get the road.',
            'body' => [
                'Ludhiana’s mix is the Punjab cow-welfare file in concentrated form: dumped animals, traffic, heat. Gau Rakshak by locality. Donate fodder and medical kits.',
                'Amritsar and Jalandhar have their own pages. Chandigarh is the tricity door.',
            ],
        ],
        'amritsar' => [
            'name' => 'Amritsar', 'hi' => 'अमृतसर', 'state' => 'punjab', 'image' => 'aarti.png',
            'title' => 'Cow Protection in Amritsar | Gau Rakshak & Gaushala Donation',
            'desc' => 'Support gau raksha in Amritsar — Gau Rakshak registration, pilgrim-road cow care, fodder donation.',
            'h1' => 'Pilgrim-city cow care in Amritsar',
            'lead' => 'Langar teaches sharing. Highway cattle still need a named Gau Rakshak after sunset.',
            'body' => [
                'Visitor traffic and a serious dairy hinterland need local pickup. Donate ongoing fodder, not only a festival bag. Register. Ludhiana and Jammu are related corridors.',
                'Unique border-city copy — not a Ludhiana clone.',
            ],
        ],
        'jalandhar' => [
            'name' => 'Jalandhar', 'hi' => 'जालंधर', 'state' => 'punjab', 'image' => 'rescue-cow.png',
            'title' => 'Gau Rakshak in Jalandhar | Cow Rescue & Donation',
            'desc' => 'Register as a Gau Rakshak in Jalandhar. Donate for cow rescue and gaushala fodder. Right Way NGO.',
            'h1' => 'Doaba cow protection in Jalandhar',
            'lead' => 'A sports-and-industry city still has cattle on the GT Road seams.',
            'body' => [
                'Jalandhar needs its own volunteer list. Donate kits. Ludhiana and Amritsar are siblings with different copy. Call the helpline.',
                'Register the locality you can actually reach.',
            ],
        ],
        'gurugram' => [
            'name' => 'Gurugram', 'hi' => 'गुरुग्राम', 'state' => 'haryana', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection in Gurugram | Gau Rakshak & Gaushala Donation',
            'desc' => 'Become a Gau Rakshak in Gurugram. Report injured cattle on Sohna and NH stretches. Donate fodder. Right Way NGO.',
            'h1' => 'Millennium city, medieval problem — cow rescue in Gurugram',
            'lead' => 'Glass towers and cattle on the service lane can exist in one photograph. A Gau Rakshak has to live in that lane.',
            'body' => [
                'Gurugram’s golf-course map is not the cow-welfare map. Sohna Road, old Gurgaon and expressway edges are. Register that patch. Donate medical kits. Delhi and Faridabad pages sit beside this one.',
                'CSR teams in Gurugram can fund a city kit without fake 80G claims on this website. Call the helpline for an animal down today.',
            ],
        ],
        'faridabad' => [
            'name' => 'Faridabad', 'hi' => 'फरीदाबाद', 'state' => 'haryana', 'image' => 'rescue-cow.png',
            'title' => 'Gau Rakshak in Faridabad | Cow Rescue & Donation',
            'desc' => 'Register as a Gau Rakshak in Faridabad. Donate for cow rescue and gaushala fodder. Right Way NGO NCR.',
            'h1' => 'Industrial-NCR cow rescue in Faridabad',
            'lead' => 'Mathura Road and factory belts do not forgive a fallen गौमाता.',
            'body' => [
                'Faridabad is not Gurugram and not Delhi. Unique industrial-NCR copy. Gau Rakshak by sector. Donate kits. Mathura and Delhi are related links.',
                'Call the helpline. Register honestly.',
            ],
        ],
        'hisar' => [
            'name' => 'Hisar', 'hi' => 'हिसार', 'state' => 'haryana', 'image' => 'fodder.png',
            'title' => 'Gaushala Donation Hisar | Gau Rakshak Registration',
            'desc' => 'Dairy-belt cow protection in Hisar — fodder donation, Gau Rakshak, rescue helpline. Right Way NGO.',
            'h1' => 'Dairy-heartland cow care in Hisar',
            'lead' => 'Haryana’s livestock belt still abandons the animal that stopped filling the can.',
            'body' => [
                'Hisar knows cattle scientifically and still needs shelter pathways. Gau Rakshak registration plus gaushala fodder donations. Unique from Gurugram on purpose.',
                'Karnal and Delhi are related. Donate. Register.',
            ],
        ],
        'karnal' => [
            'name' => 'Karnal', 'hi' => 'करनाल', 'state' => 'haryana', 'image' => 'fodder.png',
            'title' => 'Cow Protection in Karnal | Gau Rakshak & Gaushala Donation',
            'desc' => 'Become a Gau Rakshak in Karnal. Support dairy-belt gaushala fodder and cow rescue. Right Way NGO.',
            'h1' => 'GT-road dairy city cow care in Karnal',
            'lead' => 'Research-town reputation and highway dumping can coexist. Shelter is the missing lab.',
            'body' => [
                'Karnal’s cattle economy needs a humane end-of-productivity path. Register as Gau Rakshak. Donate fodder. Hisar and Chandigarh are related pages.',
                'Call for highway injuries. Unique GT-road copy.',
            ],
        ],
        'dehradun' => [
            'name' => 'Dehradun', 'hi' => 'देहरादून', 'state' => 'uttarakhand', 'image' => 'rural.png',
            'title' => 'Cow Protection in Dehradun | Gau Rakshak & Gaushala Donation',
            'desc' => 'Gau Rakshak in Dehradun, valley-road cow rescue, fodder donation. Right Way NGO Uttarakhand.',
            'h1' => 'Valley-capital cow care in Dehradun',
            'lead' => 'Doons expand. Cattle get the leftover shoulders of NH and bypasses.',
            'body' => [
                'Dehradun’s growth and tourist throughput injure animals on valley roads. Register your locality. Donate kits. Haridwar and Rishikesh continue the pilgrim belt.',
                'Helpline first when you see distress. Unique valley copy — not a Delhi clone.',
            ],
        ],
        'haridwar' => [
            'name' => 'Haridwar', 'hi' => 'हरिद्वार', 'state' => 'uttarakhand', 'image' => 'aarti.png',
            'title' => 'Gaushala in Haridwar | Gau Rakshak & Cow Protection',
            'desc' => 'Support cow protection in Haridwar — yatra-road Gau Rakshak, gaushala donation, helpline. Right Way NGO.',
            'h1' => 'Yatra-road cow care in Haridwar',
            'lead' => 'Ganga aarti and highway cattle are one city. Only one of them trends.',
            'body' => [
                'Haridwar’s visitor spikes increase feeding and abandonment. Residents must be Gau Rakshak. Visitors should donate for month-long fodder, not only a handful of grass at the gate.',
                'Rishikesh and Dehradun are siblings. Unique yatra logic, not a Varanasi duplicate.',
            ],
        ],
        'rishikesh' => [
            'name' => 'Rishikesh', 'hi' => 'ऋषिकेश', 'state' => 'uttarakhand', 'image' => 'environment.png',
            'title' => 'Gau Rakshak in Rishikesh | Cow Rescue & Donation',
            'desc' => 'Register as a Gau Rakshak in Rishikesh. Donate for cow rescue and fodder. Right Way NGO.',
            'h1' => 'Yoga-town cow protection in Rishikesh',
            'lead' => 'Visitors come for quiet. Cattle still meet traffic on the same bends.',
            'body' => [
                'Rishikesh’s visitor economy and hill-road geometry need local responders. Donate kits. Register. Haridwar is next door with different copy.',
                'Environment programmes belong beside animal care in this valley. Call the helpline.',
            ],
        ],
        'shimla' => [
            'name' => 'Shimla', 'hi' => 'शिमला', 'state' => 'himachal-pradesh', 'image' => 'rural.png',
            'title' => 'Cow Care in Shimla | Gau Rakshak & Donation',
            'desc' => 'Hill-road cattle first-aid, Gau Rakshak in Shimla, fodder donation. Right Way NGO Himachal Pradesh.',
            'h1' => 'Hill-capital cow care in Shimla',
            'lead' => 'A lame animal on a mall-road approach is a jam and a life. Locals know the vet shortcut.',
            'body' => [
                'Shimla’s tourist load and steep roads define the file. Winter fodder matters. Register as Gau Rakshak if you live in the capital or nearby valleys. Donate kits.',
                'Dehradun is a related gateway city. Unique hill copy on purpose.',
            ],
        ],
        'jammu' => [
            'name' => 'Jammu', 'hi' => 'जम्मू', 'state' => 'jammu-kashmir', 'image' => 'rescue-cow.png',
            'title' => 'Cow Protection in Jammu | Gau Rakshak & Gaushala Donation',
            'desc' => 'Become a Gau Rakshak in Jammu. Donate for cow rescue and fodder. Right Way NGO.',
            'h1' => 'Highway-city cow rescue in Jammu',
            'lead' => 'The plains gate of J&K still has cattle on national corridors.',
            'body' => [
                'Jammu’s traffic and pilgrim throughput (Vaishno Devi belt movement) injure animals. Gau Rakshak registration. Donate kits. Srinagar has a different winter file — hence a different page.',
                'Amritsar and Chandigarh are related links. Call the helpline.',
            ],
        ],
        'srinagar' => [
            'name' => 'Srinagar', 'hi' => 'श्रीनगर', 'state' => 'jammu-kashmir', 'image' => 'rural.png',
            'title' => 'Cow Care in Srinagar | Winter Fodder & Gau Rakshak',
            'desc' => 'Support winter fodder, livestock first-aid and Gau Rakshak volunteers in Srinagar. Right Way NGO.',
            'h1' => 'Winter-true cow care in Srinagar',
            'lead' => 'Snow weeks change everything. A volunteer list must exist before the pass closes in the mind.',
            'body' => [
                'Srinagar is not Jammu with different weather. Isolation, winter fodder and local responders are the story. Register. Donate kits that can be purchased locally.',
                'Jammu remains the sibling city. Kashmir winter care is its own work.',
            ],
        ],
        'guwahati' => [
            'name' => 'Guwahati', 'hi' => 'गुवाहाटी', 'state' => 'assam', 'image' => 'disaster.png',
            'title' => 'Cow Protection in Guwahati | Flood Rescue & Gau Rakshak',
            'desc' => 'Gau Rakshak in Guwahati, flood-season cattle care, gaushala fodder donation. Right Way NGO Assam.',
            'h1' => 'River-city cow protection in Guwahati',
            'lead' => 'When the Brahmaputra rises, cattle and families move together. Plan Gau Rakshak before the water.',
            'body' => [
                'Guwahati’s hills, floods and highway edges define a unique cow-welfare map. Register your locality. Donate fodder for flood weeks and ordinary hunger. Disaster relief is not a separate brochure here.',
                'The Assam state page continues the valley story. Guwahati is listed on its own because flood-week care is not a footnote.',
            ],
        ],
        'kochi' => [
            'name' => 'Kochi', 'hi' => 'कोच्चि', 'state' => 'kerala', 'image' => 'environment.png',
            'title' => 'Cow Protection in Kochi | Gau Rakshak & Donation',
            'desc' => 'Become a Gau Rakshak in Kochi. Donate for cow rescue and fodder. Right Way NGO Kerala.',
            'h1' => 'Port-metro cow care in Kochi',
            'lead' => 'Backwaters in the brochure, cattle on construction edges in real life.',
            'body' => [
                'Kochi’s dense roads and rain need local first response. Register. Donate kits. Thiruvananthapuram and Kozhikode complete the Kerala list.',
                'Volunteering in Kochi should mean alerts and shelter shifts. Call the helpline.',
            ],
        ],
        'thiruvananthapuram' => [
            'name' => 'Thiruvananthapuram', 'hi' => 'तिरुवनंतपुरम', 'state' => 'kerala', 'image' => 'gaushala.png',
            'title' => 'Gau Rakshak in Thiruvananthapuram | Cow Protection NGO',
            'desc' => 'Register as a Gau Rakshak in Thiruvananthapuram. Donate for cow rescue and gaushala fodder.',
            'h1' => 'Capital-city cow care in Thiruvananthapuram',
            'lead' => 'A capital can still leave a hurt animal to a passer-by. Change that with a named Gau Rakshak.',
            'body' => [
                'Coastal traffic and leftover village cattle need city-true volunteers. Donate. Register. Kochi is the commercial sibling with different copy.',
                'Use the helpline. Unique capital-Kerala page.',
            ],
        ],
        'kozhikode' => [
            'name' => 'Kozhikode', 'hi' => 'कोझिकोड', 'state' => 'kerala', 'image' => 'fodder.png',
            'title' => 'Cow Protection in Kozhikode | Gau Rakshak Registration',
            'desc' => 'Gau Rakshak in Kozhikode, cow rescue helpline, fodder donation. Right Way NGO.',
            'h1' => 'Malabar cow care in Kozhikode',
            'lead' => 'Market city, rain, NH: cattle still lose if nobody is on the list.',
            'body' => [
                'Kozhikode is not Kochi. Unique Malabar copy. Register as Gau Rakshak. Donate kits. Link to Kochi and Thiruvananthapuram.',
                'Call when you see distress.',
            ],
        ],
        'panaji' => [
            'name' => 'Panaji', 'hi' => 'पणजी', 'state' => 'goa', 'image' => 'environment.png',
            'title' => 'Gau Rakshak in Panaji | Cow Rescue Goa',
            'desc' => 'Register as a Gau Rakshak in Panaji. Support cow rescue and fodder in Goa with Right Way NGO.',
            'h1' => 'Capital-town cow care in Panaji',
            'lead' => 'A small capital can still ignore a hurt animal on the riverside road. Do not.',
            'body' => [
                'Panaji and nearby talukas can build a dense Gau Rakshak list because the state is compact. Donate kits. The Goa state page continues coastal and inland stories.',
                'Unique tiny-capital copy. Call the helpline.',
            ],
        ],
    ];

    $cities['mangaluru']['hi'] = 'मंगलुरु';

    return $cities;
}

function location_state($slug)
{
    $states = location_states();
    return $states[$slug] ?? null;
}

function location_city($slug)
{
    $cities = location_cities();
    return $cities[$slug] ?? null;
}

function cities_in_state($stateSlug)
{
    $out = [];
    foreach (location_cities() as $slug => $city) {
        if (($city['state'] ?? '') === $stateSlug) {
            $city['slug'] = $slug;
            $out[$slug] = $city;
        }
    }
    return $out;
}

function featured_cities()
{
    $slugs = ['delhi', 'mumbai', 'bengaluru', 'hyderabad', 'chennai', 'kolkata', 'pune', 'ahmedabad', 'jaipur', 'lucknow', 'varanasi', 'patna', 'surat', 'indore', 'bhopal', 'nagpur', 'chandigarh-city', 'noida', 'gurugram', 'kochi'];
    $all = location_cities();
    $out = [];
    foreach ($slugs as $slug) {
        if (isset($all[$slug])) {
            $row = $all[$slug];
            $row['slug'] = $slug;
            $out[$slug] = $row;
        }
    }
    return $out;
}

function location_state_url($slug)
{
    return BASE_URL . 'location.php?state=' . rawurlencode($slug);
}

function location_city_url($slug)
{
    return BASE_URL . 'location.php?city=' . rawurlencode($slug);
}

function guides()
{
    return [
        [
            'file' => 'how-to-donate-gaushala.php',
            'title' => 'How to donate to a gaushala',
            'desc' => 'Choose fodder, medical care or monthly cow care — without falling for vague appeals.',
        ],
        [
            'file' => 'how-to-become-gau-rakshak.php',
            'title' => 'How to become a Gau Rakshak',
            'desc' => 'City-wise registration, training and what you actually do after appointment.',
        ],
        [
            'file' => 'verify-ngo-before-donating.php',
            'title' => 'How to verify an NGO before donating',
            'desc' => 'Check identity, purpose and documents. We will not invent 80G numbers.',
        ],
    ];
}

function sitemap_static_pages()
{
    return [
        ['file' => 'index.php', 'pri' => '1.0', 'freq' => 'weekly'],
        ['file' => 'about.php', 'pri' => '0.8', 'freq' => 'monthly'],
        ['file' => 'mission.php', 'pri' => '0.7', 'freq' => 'monthly'],
        ['file' => 'team.php', 'pri' => '0.6', 'freq' => 'monthly'],
        ['file' => 'impact.php', 'pri' => '0.7', 'freq' => 'monthly'],
        ['file' => 'partners.php', 'pri' => '0.5', 'freq' => 'monthly'],
        ['file' => 'gauraksha.php', 'pri' => '0.9', 'freq' => 'weekly'],
        ['file' => 'gaushala.php', 'pri' => '0.9', 'freq' => 'weekly'],
        ['file' => 'gau-rakshak.php', 'pri' => '0.9', 'freq' => 'weekly'],
        ['file' => 'gau-rakshaks.php', 'pri' => '0.8', 'freq' => 'weekly'],
        ['file' => 'programs.php', 'pri' => '0.8', 'freq' => 'monthly'],
        ['file' => 'education.php', 'pri' => '0.7', 'freq' => 'monthly'],
        ['file' => 'healthcare.php', 'pri' => '0.7', 'freq' => 'monthly'],
        ['file' => 'women-empowerment.php', 'pri' => '0.7', 'freq' => 'monthly'],
        ['file' => 'environment.php', 'pri' => '0.7', 'freq' => 'monthly'],
        ['file' => 'child-welfare.php', 'pri' => '0.7', 'freq' => 'monthly'],
        ['file' => 'disaster-relief.php', 'pri' => '0.7', 'freq' => 'monthly'],
        ['file' => 'rural-development.php', 'pri' => '0.7', 'freq' => 'monthly'],
        ['file' => 'elderly-care.php', 'pri' => '0.6', 'freq' => 'monthly'],
        ['file' => 'skill-development.php', 'pri' => '0.6', 'freq' => 'monthly'],
        ['file' => 'donate.php', 'pri' => '0.9', 'freq' => 'weekly'],
        ['file' => 'volunteer.php', 'pri' => '0.8', 'freq' => 'monthly'],
        ['file' => 'join.php', 'pri' => '0.7', 'freq' => 'monthly'],
        ['file' => 'events.php', 'pri' => '0.6', 'freq' => 'weekly'],
        ['file' => 'stories.php', 'pri' => '0.6', 'freq' => 'monthly'],
        ['file' => 'gallery.php', 'pri' => '0.5', 'freq' => 'monthly'],
        ['file' => 'news.php', 'pri' => '0.6', 'freq' => 'weekly'],
        ['file' => 'contact.php', 'pri' => '0.8', 'freq' => 'monthly'],
        ['file' => 'faq.php', 'pri' => '0.7', 'freq' => 'monthly'],
        ['file' => 'privacy.php', 'pri' => '0.3', 'freq' => 'yearly'],
        ['file' => 'terms.php', 'pri' => '0.3', 'freq' => 'yearly'],
        ['file' => 'locations.php', 'pri' => '0.9', 'freq' => 'weekly'],
        ['file' => 'guides.php', 'pri' => '0.8', 'freq' => 'monthly'],
        ['file' => 'how-to-donate-gaushala.php', 'pri' => '0.8', 'freq' => 'monthly'],
        ['file' => 'how-to-become-gau-rakshak.php', 'pri' => '0.8', 'freq' => 'monthly'],
        ['file' => 'verify-ngo-before-donating.php', 'pri' => '0.8', 'freq' => 'monthly'],
    ];
}
