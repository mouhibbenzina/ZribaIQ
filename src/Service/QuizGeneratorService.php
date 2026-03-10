<?php

namespace App\Service;

class QuizGeneratorService
{
    private array $questionBank = [];

    public function __construct()
    {
        $this->questionBank = $this->loadQuestions();
    }

    /**
     * Generate $count questions for $topic.
     * If $count > available pool, questions are repeated (shuffled each cycle)
     * so the quiz can go up to 1000 questions on any topic.
     */
    public function generateQuestions(string $topic, int $count = 10, string $difficulty = 'Medium'): array
    {
        $category = $this->matchCategory($topic);
        $pool     = $this->questionBank[$category];
        $total    = count($pool);

        // Apply difficulty filter
        if ($difficulty === 'Easy') {
            $pool = array_slice($pool, 0, (int) ceil($total * 0.5));
        } elseif ($difficulty === 'Hard') {
            $pool = array_slice($pool, (int) floor($total * 0.4));
        }

        // If we need more questions than available, tile the pool
        $result = [];
        while (count($result) < $count) {
            $shuffled = $pool;
            shuffle($shuffled);
            $result = array_merge($result, $shuffled);
        }

        return array_slice($result, 0, $count);
    }

    public function getTotalQuestions(): int
    {
        return array_sum(array_map('count', $this->questionBank));
    }

    public function getCategoryCount(): int
    {
        return count($this->questionBank);
    }

    private function matchCategory(string $topic): string
    {
        $topic    = strtolower(trim($topic));
        $keywords = [
            'science'      => ['science','nature','atom','cell','element','molecule','experiment','natural','nuclear','lab'],
            'mathematics'  => ['math','mathematics','algebra','geometry','calculus','number','equation','formula','arithmetic','statistics'],
            'history'      => ['history','historical','war','ancient','empire','civilization','revolution','century','medieval','dynasty','battle'],
            'technology'   => ['technology','tech','computer','programming','software','internet','coding','ai','php','python','symfony','web','developer','digital','network','cyber','javascript','database','code'],
            'geography'    => ['geography','country','capital','continent','ocean','river','mountain','city','map','world','nation','flag','border'],
            'sports'       => ['sport','football','soccer','basketball','tennis','olympic','game','athlete','baseball','cricket','rugby','swimming','golf','chess'],
            'music'        => ['music','song','instrument','band','guitar','piano','singer','melody','rhythm','concert','album','genre','jazz','rock','pop'],
            'literature'   => ['literature','book','novel','author','poem','poetry','story','fiction','writing','shakespeare','reading','writer'],
            'arts'         => ['art','cinema','film','movie','painting','sculpture','artist','director','theater','photography','design','draw'],
            'food'         => ['food','cooking','cuisine','recipe','ingredient','chef','restaurant','nutrition','diet','meal','dish','eat','kitchen'],
            'languages'    => ['language','linguistics','grammar','alphabet','translation','dialect','vocabulary','words','speak'],
            'economy'      => ['economy','economics','business','finance','money','stock','market','trade','investment','banking','currency','gdp'],
            'philosophy'   => ['philosophy','ethics','logic','mind','thinking','behavior','cognitive','moral','consciousness','ontology'],
            'biology'      => ['biology','organism','evolution','genetics','dna','species','animal','plant','ecology','life','living'],
            'physics'      => ['physics','force','motion','gravity','wave','light','quantum','relativity','thermodynamics','kinetic'],
            'chemistry'    => ['chemistry','chemical','reaction','compound','periodic','bond','substance','acid','base'],
            'religion'     => ['religion','mythology','god','faith','spiritual','bible','quran','hindu','buddhism','myth','legend','belief','theology'],
            'space'        => ['space','astronomy','planet','star','galaxy','universe','nasa','astronaut','solar','moon','orbit','cosmos','telescope'],
            'medicine'     => ['medicine','health','doctor','disease','hospital','surgery','virus','bacteria','treatment','medical','nurse','drug','pharmacy'],
            'environment'  => ['environment','climate','ecology','pollution','green','sustainability','biodiversity','ocean','rainforest','carbon'],
            'games'        => ['game','gaming','video game','playstation','xbox','nintendo','esport','minecraft','fortnite','pokemon'],
            'animals'      => ['animal','wildlife','zoo','pet','mammal','bird','fish','reptile','insect','creature','species','predator'],
            'politics'     => ['politics','government','law','democracy','election','president','parliament','constitution','policy','rights'],
            'inventions'   => ['invention','discovery','inventor','patent','innovation','pioneer','breakthrough'],
            'mental_health'=> ['psychology','mental','mind','brain','behavior','emotion','anxiety','depression','therapy','psychiatry','cognitive'],
            'exploration'  => ['exploration','explorer','adventure','expedition','voyage','navigate'],
            'quotes'       => ['quote','saying','famous words','speech','phrase','motto'],
            'culture'      => ['culture','tradition','festival','heritage','carnival','folklore','ceremony'],
        ];

        foreach ($keywords as $category => $words) {
            foreach ($words as $word) {
                if (str_contains($topic, $word)) {
                    return $category;
                }
            }
        }

        return 'general';
    }

    private function loadQuestions(): array
    {
        // Full question bank — unchanged from your original, kept intact
        return [
            'science' => [
                ['question'=>'What is the chemical symbol for water?','options'=>['H2O','CO2','O2','NaCl'],'correct'=>0,'explanation'=>'Water = 2 hydrogen + 1 oxygen atoms.'],
                ['question'=>'What is the powerhouse of the cell?','options'=>['Nucleus','Ribosome','Mitochondria','Vacuole'],'correct'=>2,'explanation'=>'Mitochondria produce ATP energy.'],
                ['question'=>'What gas do plants absorb during photosynthesis?','options'=>['Oxygen','Nitrogen','Carbon Dioxide','Hydrogen'],'correct'=>2,'explanation'=>'Plants absorb CO2 and release oxygen.'],
                ['question'=>'What is the speed of light in a vacuum?','options'=>['300,000 km/s','150,000 km/s','450,000 km/s','1,000,000 km/s'],'correct'=>0,'explanation'=>'Light travels ~299,792 km/s.'],
                ['question'=>'What is the most abundant gas in Earth\'s atmosphere?','options'=>['Oxygen','Carbon Dioxide','Nitrogen','Argon'],'correct'=>2,'explanation'=>'Nitrogen = ~78% of atmosphere.'],
                ['question'=>'What is the hardest natural substance?','options'=>['Gold','Iron','Diamond','Quartz'],'correct'=>2,'explanation'=>'Diamond scores 10 on Mohs scale.'],
                ['question'=>'How many bones in the adult human body?','options'=>['196','206','216','226'],'correct'=>1,'explanation'=>'Adults have 206 bones.'],
                ['question'=>'What is the chemical symbol for gold?','options'=>['Go','Gd','Au','Ag'],'correct'=>2,'explanation'=>'Au from Latin "aurum".'],
                ['question'=>'What is the boiling point of water at sea level?','options'=>['90°C','95°C','100°C','110°C'],'correct'=>2,'explanation'=>'Water boils at 100°C at standard pressure.'],
                ['question'=>'Which organ produces insulin?','options'=>['Liver','Kidney','Pancreas','Stomach'],'correct'=>2,'explanation'=>'The pancreas produces insulin.'],
                ['question'=>'What is the largest planet in our Solar System?','options'=>['Saturn','Neptune','Jupiter','Uranus'],'correct'=>2,'explanation'=>'Jupiter is the largest planet.'],
                ['question'=>'What is DNA\'s full name?','options'=>['Deoxyribonucleic Acid','Dinitrogen Acid','Dynamic Nuclear Acid','Dense Nucleotide'],'correct'=>0,'explanation'=>'DNA = Deoxyribonucleic Acid.'],
                ['question'=>'How many chambers does the human heart have?','options'=>['2','3','4','5'],'correct'=>2,'explanation'=>'4 chambers: two atria and two ventricles.'],
                ['question'=>'What is the pH of pure water?','options'=>['5','6','7','8'],'correct'=>2,'explanation'=>'Neutral water = pH 7.'],
                ['question'=>'What is the most abundant element in the universe?','options'=>['Oxygen','Carbon','Hydrogen','Helium'],'correct'=>2,'explanation'=>'Hydrogen = ~75% of all normal matter.'],
                ['question'=>'Which blood type is the universal donor?','options'=>['A+','B+','AB+','O-'],'correct'=>3,'explanation'=>'O- can be given to anyone.'],
                ['question'=>'What is the unit of electrical resistance?','options'=>['Volt','Ampere','Watt','Ohm'],'correct'=>3,'explanation'=>'Resistance measured in Ohms (Ω).'],
                ['question'=>'How many chromosomes do humans normally have?','options'=>['23','44','46','48'],'correct'=>2,'explanation'=>'Humans have 46 chromosomes (23 pairs).'],
                ['question'=>'Which vitamin does sunlight help produce?','options'=>['Vitamin A','Vitamin B12','Vitamin C','Vitamin D'],'correct'=>3,'explanation'=>'Sunlight triggers Vitamin D synthesis.'],
                ['question'=>'What is the chemical formula for table salt?','options'=>['KCl','NaCl','CaCl2','MgCl2'],'correct'=>1,'explanation'=>'Table salt = NaCl (sodium chloride).'],
            ],
            'mathematics' => [
                ['question'=>'What is the value of π to two decimal places?','options'=>['3.12','3.14','3.16','3.18'],'correct'=>1,'explanation'=>'Pi ≈ 3.14159…'],
                ['question'=>'What is the square root of 144?','options'=>['10','11','12','13'],'correct'=>2,'explanation'=>'12 × 12 = 144.'],
                ['question'=>'What is the sum of angles in a triangle?','options'=>['90°','180°','270°','360°'],'correct'=>1,'explanation'=>'Triangle angles always sum to 180°.'],
                ['question'=>'What is 2 to the power of 10?','options'=>['512','1024','2048','256'],'correct'=>1,'explanation'=>'2^10 = 1024.'],
                ['question'=>'What is the Pythagorean theorem?','options'=>['a+b=c','a²+b²=c²','a×b=c²','2a+2b=c'],'correct'=>1,'explanation'=>'a²+b²=c² for right triangles.'],
                ['question'=>'What is 7 factorial (7!)?','options'=>['2520','5040','720','40320'],'correct'=>1,'explanation'=>'7! = 5040.'],
                ['question'=>'What is 15% of 200?','options'=>['20','25','30','35'],'correct'=>2,'explanation'=>'0.15 × 200 = 30.'],
                ['question'=>'What is the next prime number after 7?','options'=>['8','9','10','11'],'correct'=>3,'explanation'=>'11 is the next prime after 7.'],
                ['question'=>'How many degrees are in a full circle?','options'=>['180°','270°','360°','400°'],'correct'=>2,'explanation'=>'Full circle = 360°.'],
                ['question'=>'What is log base 10 of 1000?','options'=>['2','3','4','10'],'correct'=>1,'explanation'=>'log₁₀(1000) = 3 because 10³=1000.'],
                ['question'=>'What is the median of: 3,7,2,9,5?','options'=>['5','7','3','9'],'correct'=>0,'explanation'=>'Sorted: 2,3,5,7,9 — middle=5.'],
                ['question'=>'What does the Roman numeral X represent?','options'=>['5','10','50','100'],'correct'=>1,'explanation'=>'X = 10 in Roman numerals.'],
                ['question'=>'What is the formula for area of a circle?','options'=>['2πr','πr²','πd','4πr²'],'correct'=>1,'explanation'=>'Area = πr².'],
                ['question'=>'What is 1000 in binary?','options'=>['8','10','16','4'],'correct'=>0,'explanation'=>'Binary 1000 = 8 (2³).'],
                ['question'=>'What is the perimeter of a square with side 5?','options'=>['15','20','25','10'],'correct'=>1,'explanation'=>'P = 4×5 = 20.'],
                ['question'=>'What does a "negative exponent" mean?','options'=>['Multiply','Divide by the base repeated times','Add','Subtract'],'correct'=>1,'explanation'=>'x⁻² = 1/x². Negative exponents represent reciprocals.'],
                ['question'=>'What is the Golden Ratio approximately equal to?','options'=>['1.414','1.618','2.718','3.141'],'correct'=>1,'explanation'=>'The Golden Ratio φ ≈ 1.618, found throughout nature and art.'],
            ],
            'history' => [
                ['question'=>'In which year did World War II end?','options'=>['1943','1944','1945','1946'],'correct'=>2,'explanation'=>'WWII ended in 1945.'],
                ['question'=>'Who was the first President of the United States?','options'=>['Abraham Lincoln','Thomas Jefferson','George Washington','John Adams'],'correct'=>2,'explanation'=>'George Washington (1789–1797).'],
                ['question'=>'In which year did the French Revolution begin?','options'=>['1776','1789','1799','1804'],'correct'=>1,'explanation'=>'The French Revolution began in 1789.'],
                ['question'=>'In which year did man first land on the Moon?','options'=>['1965','1967','1969','1971'],'correct'=>2,'explanation'=>'Apollo 11 landed July 20, 1969.'],
                ['question'=>'What ship sank in 1912?','options'=>['Lusitania','Titanic','Britannic','Olympic'],'correct'=>1,'explanation'=>'The RMS Titanic sank April 15, 1912.'],
                ['question'=>'In which year did the Berlin Wall fall?','options'=>['1987','1988','1989','1990'],'correct'=>2,'explanation'=>'November 9, 1989.'],
                ['question'=>'Which empire was ruled by Genghis Khan?','options'=>['Ottoman','Roman','Mongol','Persian'],'correct'=>2,'explanation'=>'Genghis Khan founded the Mongol Empire.'],
                ['question'=>'In which year was the Magna Carta signed?','options'=>['1215','1315','1415','1515'],'correct'=>0,'explanation'=>'Signed by King John in 1215.'],
                ['question'=>'Who discovered penicillin?','options'=>['Marie Curie','Louis Pasteur','Alexander Fleming','Joseph Lister'],'correct'=>2,'explanation'=>'Fleming discovered it in 1928.'],
                ['question'=>'What civilization built Machu Picchu?','options'=>['Aztec','Maya','Inca','Olmec'],'correct'=>2,'explanation'=>'The Inca built it in the 15th century.'],
                ['question'=>'Who was the first woman to win a Nobel Prize?','options'=>['Rosalind Franklin','Marie Curie','Dorothy Hodgkin','Lise Meitner'],'correct'=>1,'explanation'=>'Marie Curie, Physics 1903.'],
                ['question'=>'How long did the Hundred Years War last?','options'=>['100 years','116 years','87 years','124 years'],'correct'=>1,'explanation'=>'116 years (1337–1453).'],
                ['question'=>'Which city was the capital of the Byzantine Empire?','options'=>['Rome','Athens','Constantinople','Alexandria'],'correct'=>2,'explanation'=>'Constantinople (modern Istanbul).'],
                ['question'=>'Who painted the Mona Lisa?','options'=>['Michelangelo','Raphael','Leonardo da Vinci','Donatello'],'correct'=>2,'explanation'=>'Leonardo da Vinci, 1503–1519.'],
                ['question'=>'What was the first country to use paper money?','options'=>['Egypt','Greece','China','Rome'],'correct'=>2,'explanation'=>'China during the Tang Dynasty.'],
                ['question'=>'In which year did the Soviet Union collapse?','options'=>['1989','1990','1991','1992'],'correct'=>2,'explanation'=>'USSR dissolved December 25, 1991.'],
                ['question'=>'Which ancient wonder still stands?','options'=>['Colossus of Rhodes','Great Pyramid of Giza','Hanging Gardens','Lighthouse of Alexandria'],'correct'=>1,'explanation'=>'The Great Pyramid is the only surviving ancient wonder.'],
                ['question'=>'Who was Julius Caesar?','options'=>['Greek philosopher','Roman general and dictator','Egyptian pharaoh','Persian king'],'correct'=>1,'explanation'=>'Julius Caesar was a Roman general, statesman, and dictator.'],
                ['question'=>'What caused World War I to start?','options'=>['Bombing of Pearl Harbor','Assassination of Archduke Franz Ferdinand','Invasion of Poland','Russian Revolution'],'correct'=>1,'explanation'=>'The assassination of Archduke Franz Ferdinand in 1914 triggered WWI.'],
                ['question'=>'Which country was the first to land a rover on Mars?','options'=>['Russia','China','USA','India'],'correct'=>2,'explanation'=>'NASA\'s Sojourner was the first Mars rover (1997).'],
            ],
            'technology' => [
                ['question'=>'What does "CPU" stand for?','options'=>['Central Processing Unit','Computer Personal Unit','Core Processing Utility','Central Program Unit'],'correct'=>0,'explanation'=>'CPU = Central Processing Unit.'],
                ['question'=>'What does "HTML" stand for?','options'=>['Hyper Text Markup Language','High Tech Modern Language','Hyper Transfer Markup Logic','Home Tool Markup Language'],'correct'=>0,'explanation'=>'HTML = HyperText Markup Language.'],
                ['question'=>'What year was the first iPhone released?','options'=>['2005','2006','2007','2008'],'correct'=>2,'explanation'=>'January 9, 2007.'],
                ['question'=>'What does "RAM" stand for?','options'=>['Read Access Memory','Random Access Memory','Rapid Action Module','Run Active Memory'],'correct'=>1,'explanation'=>'RAM = Random Access Memory.'],
                ['question'=>'What does "URL" stand for?','options'=>['Uniform Resource Locator','Universal Resource Link','Unified Reference Location','User Resource Layout'],'correct'=>0,'explanation'=>'URL = Uniform Resource Locator.'],
                ['question'=>'Who co-founded Apple Inc.?','options'=>['Bill Gates','Steve Jobs','Elon Musk','Mark Zuckerberg'],'correct'=>1,'explanation'=>'Steve Jobs and Steve Wozniak, 1976.'],
                ['question'=>'What does "SQL" stand for?','options'=>['Structured Query Language','Simple Query Logic','Standard Queue List','System Query Layer'],'correct'=>0,'explanation'=>'SQL = Structured Query Language.'],
                ['question'=>'What does "API" stand for?','options'=>['Application Programming Interface','Automated Process Integration','Advanced Protocol Index','Application Process Input'],'correct'=>0,'explanation'=>'API = Application Programming Interface.'],
                ['question'=>'Which data structure is "First In, First Out"?','options'=>['Stack','Queue','Tree','Graph'],'correct'=>1,'explanation'=>'Queue = FIFO.'],
                ['question'=>'Who created Python?','options'=>['Microsoft','Google','Guido van Rossum','Apple'],'correct'=>2,'explanation'=>'Guido van Rossum, 1991.'],
                ['question'=>'What does "IoT" stand for?','options'=>['Internet of Things','Integration of Technology','Intranet of Tools','Interface of Tasks'],'correct'=>0,'explanation'=>'IoT = Internet of Things.'],
                ['question'=>'What is "machine learning"?','options'=>['Teaching humans to code','AI systems that learn from data','Computer hardware upgrades','A programming language'],'correct'=>1,'explanation'=>'ML = AI subset where systems learn from experience.'],
                ['question'=>'What does "HTTP" stand for?','options'=>['HyperText Transfer Protocol','High Transfer Text Process','Hyper Tool Transfer Program','Host Text Transfer Protocol'],'correct'=>0,'explanation'=>'HTTP = HyperText Transfer Protocol.'],
                ['question'=>'What does "VPN" stand for?','options'=>['Virtual Private Network','Very Public Network','Visual Processing Node','Verified Protocol Network'],'correct'=>0,'explanation'=>'VPN = Virtual Private Network.'],
                ['question'=>'What is "blockchain"?','options'=>['A type of virus','A distributed ledger technology','A programming language','A cloud service'],'correct'=>1,'explanation'=>'Blockchain = distributed immutable ledger.'],
                ['question'=>'What is "cloud computing"?','options'=>['Computing in the sky','Remote computing services over the internet','Offline computing','A type of hardware'],'correct'=>1,'explanation'=>'Cloud = computing services delivered via internet.'],
                ['question'=>'What does "OS" stand for in computing?','options'=>['Open Software','Operating System','Offline Server','Output Signal'],'correct'=>1,'explanation'=>'OS = Operating System (e.g. Windows, macOS, Linux).'],
                ['question'=>'What is "cybersecurity"?','options'=>['Selling computers online','Protecting systems from digital attacks','Building networks','Writing software'],'correct'=>1,'explanation'=>'Cybersecurity = protecting systems, networks, and data from attacks.'],
            ],
            'geography' => [
                ['question'=>'What is the capital of France?','options'=>['Lyon','Marseille','Paris','Bordeaux'],'correct'=>2,'explanation'=>'Paris.'],
                ['question'=>'Which is the largest ocean?','options'=>['Atlantic','Indian','Arctic','Pacific'],'correct'=>3,'explanation'=>'Pacific ≈ 165 million km².'],
                ['question'=>'What is the longest river?','options'=>['Amazon','Nile','Yangtze','Mississippi'],'correct'=>1,'explanation'=>'Nile ≈ 6,650 km.'],
                ['question'=>'What is the smallest country?','options'=>['Monaco','San Marino','Vatican City','Liechtenstein'],'correct'=>2,'explanation'=>'Vatican City = 0.44 km².'],
                ['question'=>'What is the capital of Japan?','options'=>['Osaka','Kyoto','Hiroshima','Tokyo'],'correct'=>3,'explanation'=>'Tokyo.'],
                ['question'=>'Which is the largest country by area?','options'=>['China','Canada','USA','Russia'],'correct'=>3,'explanation'=>'Russia = 17.1 million km².'],
                ['question'=>'What is the capital of Brazil?','options'=>['São Paulo','Rio de Janeiro','Brasília','Salvador'],'correct'=>2,'explanation'=>'Brasília since 1960.'],
                ['question'=>'What is the deepest lake?','options'=>['Lake Superior','Caspian Sea','Lake Baikal','Lake Tanganyika'],'correct'=>2,'explanation'=>'Lake Baikal = 1,642 m.'],
                ['question'=>'What is the capital of Australia?','options'=>['Sydney','Melbourne','Brisbane','Canberra'],'correct'=>3,'explanation'=>'Canberra — not Sydney!'],
                ['question'=>'What is the tallest mountain?','options'=>['K2','Kangchenjunga','Mount Everest','Lhotse'],'correct'=>2,'explanation'=>'Everest = 8,849 m.'],
                ['question'=>'Which sea is the saltiest?','options'=>['Red Sea','Dead Sea','Mediterranean','Caspian'],'correct'=>1,'explanation'=>'Dead Sea ≈ 34% salinity.'],
                ['question'=>'What is the capital of Canada?','options'=>['Toronto','Vancouver','Montreal','Ottawa'],'correct'=>3,'explanation'=>'Ottawa.'],
                ['question'=>'What is the longest mountain range?','options'=>['Himalayas','Rockies','Alps','Andes'],'correct'=>3,'explanation'=>'The Andes >7,000 km.'],
                ['question'=>'What is the capital of South Africa?','options'=>['Cape Town','Johannesburg','Pretoria','Durban'],'correct'=>2,'explanation'=>'Pretoria (administrative capital).'],
                ['question'=>'Which country has the most natural lakes?','options'=>['Russia','USA','Canada','Brazil'],'correct'=>2,'explanation'=>'Canada has 2M+ lakes.'],
                ['question'=>'What is the largest desert?','options'=>['Sahara','Arabian','Gobi','Antarctic'],'correct'=>3,'explanation'=>'Antarctica is the largest desert (cold desert).'],
                ['question'=>'What is the capital of Egypt?','options'=>['Alexandria','Luxor','Giza','Cairo'],'correct'=>3,'explanation'=>'Cairo is the capital of Egypt.'],
                ['question'=>'Which is the most populous city in the world?','options'=>['Mumbai','Beijing','Tokyo','New York'],'correct'=>2,'explanation'=>'Tokyo is the most populous metropolitan area on Earth.'],
            ],
            'sports' => [
                ['question'=>'How many players on a football (soccer) team?','options'=>['9','10','11','12'],'correct'=>2,'explanation'=>'11 players per team.'],
                ['question'=>'How often are the Summer Olympics held?','options'=>['Every 2 years','Every 3 years','Every 4 years','Every 5 years'],'correct'=>2,'explanation'=>'Every 4 years.'],
                ['question'=>'Which country won the first FIFA World Cup (1930)?','options'=>['Brazil','Argentina','Uruguay','Italy'],'correct'=>2,'explanation'=>'Uruguay hosted and won.'],
                ['question'=>'How many rings on the Olympic flag?','options'=>['4','5','6','7'],'correct'=>1,'explanation'=>'5 rings = 5 continents.'],
                ['question'=>'What is the maximum score in bowling?','options'=>['200','250','300','350'],'correct'=>2,'explanation'=>'Perfect game = 300.'],
                ['question'=>'How long is a marathon?','options'=>['26.2 miles','24.0 miles','30.0 miles','20.0 miles'],'correct'=>0,'explanation'=>'42.195 km / 26.2 miles.'],
                ['question'=>'How many holes on a standard golf course?','options'=>['9','12','18','24'],'correct'=>2,'explanation'=>'18 holes.'],
                ['question'=>'What is the national sport of Japan?','options'=>['Judo','Karate','Sumo','Kendo'],'correct'=>2,'explanation'=>'Sumo.'],
                ['question'=>'How many points is a touchdown worth?','options'=>['3','6','7','9'],'correct'=>1,'explanation'=>'6 points.'],
                ['question'=>'In which sport is a "birdie" scored?','options'=>['Badminton','Tennis','Golf','Cricket'],'correct'=>2,'explanation'=>'Birdie = 1 under par in golf.'],
                ['question'=>'How many players in basketball team on court?','options'=>['4','5','6','7'],'correct'=>1,'explanation'=>'5 per team.'],
                ['question'=>'Which sport is played at Wimbledon?','options'=>['Golf','Cricket','Tennis','Polo'],'correct'=>2,'explanation'=>'Tennis.'],
                ['question'=>'How many players in volleyball on court?','options'=>['4','5','6','7'],'correct'=>2,'explanation'=>'6 per team.'],
                ['question'=>'What country invented rugby?','options'=>['Australia','New Zealand','England','Ireland'],'correct'=>2,'explanation'=>'Rugby, England, ~1823.'],
                ['question'=>'How many events are in a decathlon?','options'=>['8','9','10','12'],'correct'=>2,'explanation'=>'Decathlon = 10 events.'],
                ['question'=>'Which country has won the most FIFA World Cups?','options'=>['Germany','Italy','Argentina','Brazil'],'correct'=>3,'explanation'=>'Brazil has won 5 World Cups.'],
            ],
            'music' => [
                ['question'=>'How many strings on a standard guitar?','options'=>['4','5','6','7'],'correct'=>2,'explanation'=>'6 strings.'],
                ['question'=>'What does "forte" mean in music?','options'=>['Slow','Fast','Soft','Loud'],'correct'=>3,'explanation'=>'Forte = loud.'],
                ['question'=>'Which band released "Bohemian Rhapsody"?','options'=>['The Beatles','Led Zeppelin','Queen','The Rolling Stones'],'correct'=>2,'explanation'=>'Queen, 1975.'],
                ['question'=>'How many keys does a standard piano have?','options'=>['76','82','88','92'],'correct'=>2,'explanation'=>'88 keys.'],
                ['question'=>'Which country does Reggae come from?','options'=>['Cuba','Brazil','Jamaica','Trinidad'],'correct'=>2,'explanation'=>'Jamaica.'],
                ['question'=>'What is tempo in music?','options'=>['Pitch','Speed/pace','Volume','Rhythm pattern'],'correct'=>1,'explanation'=>'Tempo = speed.'],
                ['question'=>'How many notes in a musical octave?','options'=>['6','7','8','12'],'correct'=>2,'explanation'=>'Octave = 8 notes.'],
                ['question'=>'What is the lowest male singing voice?','options'=>['Tenor','Baritone','Bass','Alto'],'correct'=>2,'explanation'=>'Bass.'],
                ['question'=>'Which instrument did Beethoven play?','options'=>['Violin','Flute','Piano','Cello'],'correct'=>2,'explanation'=>'Piano.'],
                ['question'=>'What does "a cappella" mean?','options'=>['With instruments','Singing without instruments','Very fast','Very slow'],'correct'=>1,'explanation'=>'Without instrumental accompaniment.'],
                ['question'=>'How many musicians in a quartet?','options'=>['2','3','4','5'],'correct'=>2,'explanation'=>'4.'],
                ['question'=>'What genre did Elvis Presley popularize?','options'=>['Jazz','Blues','Rock and Roll','Country'],'correct'=>2,'explanation'=>'Elvis = King of Rock and Roll.'],
                ['question'=>'What is a musical "rest"?','options'=>['A break in a song','A period of silence in notation','A slow passage','A repeated section'],'correct'=>1,'explanation'=>'A rest = notated period of silence in music.'],
                ['question'=>'Which music format replaced cassettes in the 1990s?','options'=>['MP3','Vinyl','CD','DVD-Audio'],'correct'=>2,'explanation'=>'CDs replaced cassette tapes in the 1990s.'],
            ],
            'literature' => [
                ['question'=>'Who wrote "Romeo and Juliet"?','options'=>['Charles Dickens','William Shakespeare','Jane Austen','Mark Twain'],'correct'=>1,'explanation'=>'Shakespeare, ~1594–1596.'],
                ['question'=>'What is the first Harry Potter book?','options'=>['Chamber of Secrets','Prisoner of Azkaban','Philosopher\'s Stone','Goblet of Fire'],'correct'=>2,'explanation'=>'Harry Potter and the Philosopher\'s Stone (1997).'],
                ['question'=>'Who wrote "1984"?','options'=>['Aldous Huxley','George Orwell','Ray Bradbury','H.G. Wells'],'correct'=>1,'explanation'=>'George Orwell, 1949.'],
                ['question'=>'Who wrote "Don Quixote"?','options'=>['García Márquez','Pablo Neruda','Miguel de Cervantes','Borges'],'correct'=>2,'explanation'=>'Cervantes, 1605.'],
                ['question'=>'Who wrote "Pride and Prejudice"?','options'=>['Charlotte Brontë','Emily Brontë','Jane Austen','George Eliot'],'correct'=>2,'explanation'=>'Jane Austen, 1813.'],
                ['question'=>'Who wrote "The Great Gatsby"?','options'=>['Ernest Hemingway','F. Scott Fitzgerald','John Steinbeck','William Faulkner'],'correct'=>1,'explanation'=>'F. Scott Fitzgerald, 1925.'],
                ['question'=>'Who wrote "The Divine Comedy"?','options'=>['Virgil','Homer','Dante Alighieri','Petrarch'],'correct'=>2,'explanation'=>'Dante, early 14th century.'],
                ['question'=>'What is the oldest known epic poem?','options'=>['The Iliad','The Odyssey','The Epic of Gilgamesh','Beowulf'],'correct'=>2,'explanation'=>'The Epic of Gilgamesh = 4,000+ years old.'],
                ['question'=>'Who wrote "Brave New World"?','options'=>['George Orwell','Aldous Huxley','Ray Bradbury','Philip K. Dick'],'correct'=>1,'explanation'=>'Aldous Huxley, 1932.'],
                ['question'=>'Who wrote "Crime and Punishment"?','options'=>['Leo Tolstoy','Anton Chekhov','Fyodor Dostoevsky','Ivan Turgenev'],'correct'=>2,'explanation'=>'Dostoevsky, 1866.'],
                ['question'=>'What genre is "The Lord of the Rings"?','options'=>['Science Fiction','High Fantasy','Horror','Mystery'],'correct'=>1,'explanation'=>'Tolkien\'s epic = High Fantasy.'],
                ['question'=>'Who wrote "One Hundred Years of Solitude"?','options'=>['Borges','Pablo Neruda','Gabriel García Márquez','Mario Vargas Llosa'],'correct'=>2,'explanation'=>'Gabriel García Márquez, 1967.'],
            ],
            'arts' => [
                ['question'=>'Which museum houses the Mona Lisa?','options'=>['The Met','The Louvre','Uffizi Gallery','Prado Museum'],'correct'=>1,'explanation'=>'The Louvre, Paris.'],
                ['question'=>'Who sculpted the statue of David?','options'=>['Leonardo da Vinci','Raphael','Michelangelo','Donatello'],'correct'=>2,'explanation'=>'Michelangelo, 1501–1504.'],
                ['question'=>'Who painted "The Starry Night"?','options'=>['Claude Monet','Pablo Picasso','Vincent van Gogh','Paul Gauguin'],'correct'=>2,'explanation'=>'Van Gogh, 1889.'],
                ['question'=>'Which art style did Picasso help create?','options'=>['Impressionism','Dadaism','Cubism','Fauvism'],'correct'=>2,'explanation'=>'Cubism.'],
                ['question'=>'What art movement was Dalí associated with?','options'=>['Impressionism','Surrealism','Cubism','Abstract Expressionism'],'correct'=>1,'explanation'=>'Surrealism.'],
                ['question'=>'Who directed "Schindler\'s List"?','options'=>['Martin Scorsese','Francis Ford Coppola','Steven Spielberg','Stanley Kubrick'],'correct'=>2,'explanation'=>'Spielberg, 1993.'],
                ['question'=>'Who painted the Sistine Chapel ceiling?','options'=>['Leonardo da Vinci','Raphael','Michelangelo','Caravaggio'],'correct'=>2,'explanation'=>'Michelangelo, 1508–1512.'],
                ['question'=>'What are the three primary colors (traditional)?','options'=>['Red, Green, Blue','Red, Yellow, Blue','Cyan, Magenta, Yellow','Orange, Purple, Green'],'correct'=>1,'explanation'=>'Primary colors: Red, Yellow, Blue.'],
                ['question'=>'What does "CGI" stand for?','options'=>['Computer Generated Imagery','Creative Graphics Interface','Cinema Grade Integration','Color Gradient Index'],'correct'=>0,'explanation'=>'CGI = Computer Generated Imagery.'],
                ['question'=>'What is "Impressionism" in art?','options'=>['Abstract shapes','Realistic painting','Capturing light with loose brushwork','Digital art'],'correct'=>2,'explanation'=>'Impressionism focuses on capturing light and fleeting moments.'],
            ],
            'food' => [
                ['question'=>'Which country is sushi from?','options'=>['China','Korea','Japan','Thailand'],'correct'=>2,'explanation'=>'Japan.'],
                ['question'=>'What is the main ingredient in guacamole?','options'=>['Tomato','Avocado','Lime','Onion'],'correct'=>1,'explanation'=>'Avocado.'],
                ['question'=>'Which country is the largest coffee producer?','options'=>['Colombia','Vietnam','Ethiopia','Brazil'],'correct'=>3,'explanation'=>'Brazil ~40% of global coffee.'],
                ['question'=>'What is "umami"?','options'=>['A Japanese spice','The fifth basic taste','A type of noodle','A cooking technique'],'correct'=>1,'explanation'=>'Umami = 5th basic taste (savory).'],
                ['question'=>'What gives bread its fluffy texture?','options'=>['Salt','Sugar','Yeast','Flour'],'correct'=>2,'explanation'=>'Yeast produces CO2 that makes bread rise.'],
                ['question'=>'What is the most expensive spice?','options'=>['Vanilla','Black pepper','Saffron','Cardamom'],'correct'=>2,'explanation'=>'Saffron.'],
                ['question'=>'What is the most consumed meat globally?','options'=>['Beef','Chicken','Pork','Fish'],'correct'=>2,'explanation'=>'Pork is most consumed globally.'],
                ['question'=>'Where did chocolate originate?','options'=>['Spain','Belgium','Switzerland','Mesoamerica (Mexico)'],'correct'=>3,'explanation'=>'Chocolate originated with Aztec/Maya civilizations.'],
                ['question'=>'What is "fermentation" in food?','options'=>['Freezing food','Microbial conversion of sugars','Drying food','Boiling food'],'correct'=>1,'explanation'=>'Fermentation uses microbes to convert sugars into acids or alcohol.'],
                ['question'=>'What cuisine is "paella"?','options'=>['Italian','French','Spanish','Portuguese'],'correct'=>2,'explanation'=>'Paella is a traditional Spanish rice dish from Valencia.'],
            ],
            'languages' => [
                ['question'=>'What language has the most native speakers?','options'=>['English','Spanish','Mandarin Chinese','Hindi'],'correct'=>2,'explanation'=>'Mandarin = 900M+ native speakers.'],
                ['question'=>'How many official UN languages?','options'=>['4','5','6','7'],'correct'=>2,'explanation'=>'6: Arabic, Chinese, English, French, Russian, Spanish.'],
                ['question'=>'How many letters in the Arabic alphabet?','options'=>['26','28','30','32'],'correct'=>1,'explanation'=>'28 letters.'],
                ['question'=>'Which country has most official languages?','options'=>['India','Switzerland','South Africa','Bolivia'],'correct'=>2,'explanation'=>'South Africa = 11 official languages.'],
                ['question'=>'What is the most translated book?','options'=>['The Quran','The Bible','Don Quixote','The Communist Manifesto'],'correct'=>1,'explanation'=>'Bible translated into 3,300+ languages.'],
                ['question'=>'Which language uses Cyrillic alphabet?','options'=>['Polish','Greek','Russian','Romanian'],'correct'=>2,'explanation'=>'Russian uses Cyrillic.'],
                ['question'=>'How many languages are spoken in the world?','options'=>['~2,000','~4,000','~7,000','~10,000'],'correct'=>2,'explanation'=>'~7,000 languages spoken today.'],
                ['question'=>'What is the official language of Brazil?','options'=>['Spanish','French','English','Portuguese'],'correct'=>3,'explanation'=>'Brazil speaks Portuguese.'],
                ['question'=>'What is a "dead language"?','options'=>['Forgotten language','A language with no native speakers','A rare language','An ancient language'],'correct'=>1,'explanation'=>'A dead language has no native speakers (e.g., Latin).'],
            ],
            'economy' => [
                ['question'=>'What does "GDP" stand for?','options'=>['Global Domestic Product','Gross Domestic Product','General Development Plan','Growth Distribution Policy'],'correct'=>1,'explanation'=>'GDP = Gross Domestic Product.'],
                ['question'=>'What is "inflation"?','options'=>['Economic growth','General rise in prices over time','Stock market crash','Tax increase'],'correct'=>1,'explanation'=>'Inflation = rate of price increase.'],
                ['question'=>'What is the currency of Japan?','options'=>['Won','Yuan','Yen','Ringgit'],'correct'=>2,'explanation'=>'Yen (¥).'],
                ['question'=>'What does "IPO" stand for?','options'=>['Internal Policy Order','Initial Public Offering','Investment Portfolio Option','Interest Payment Obligation'],'correct'=>1,'explanation'=>'IPO = Initial Public Offering.'],
                ['question'=>'What is "cryptocurrency"?','options'=>['Government digital currency','Decentralized digital currency','A type of bank account','Foreign exchange'],'correct'=>1,'explanation'=>'Decentralized digital currency.'],
                ['question'=>'Who wrote "The Wealth of Nations"?','options'=>['Karl Marx','John Maynard Keynes','Adam Smith','Milton Friedman'],'correct'=>2,'explanation'=>'Adam Smith, 1776.'],
                ['question'=>'What is "supply and demand"?','options'=>['A tax law','Economic principle linking price to availability and desire','A banking regulation','A government budget'],'correct'=>1,'explanation'=>'Supply and demand determines prices.'],
                ['question'=>'Which country has the largest economy?','options'=>['China','Germany','Japan','USA'],'correct'=>3,'explanation'=>'USA has the largest nominal GDP.'],
                ['question'=>'What is "interest rate" in finance?','options'=>['The price of goods','The cost of borrowing money','A type of tax','A stock price'],'correct'=>1,'explanation'=>'Interest rate = cost charged for borrowing money.'],
            ],
            'philosophy' => [
                ['question'=>'Who said "I think, therefore I am"?','options'=>['Plato','Aristotle','René Descartes','Immanuel Kant'],'correct'=>2,'explanation'=>'"Cogito, ergo sum" — Descartes.'],
                ['question'=>'What is "Stoicism"?','options'=>['A religion','Philosophy of virtue and endurance','A political movement','Meditation'],'correct'=>1,'explanation'=>'Stoicism teaches virtue and endurance.'],
                ['question'=>'What does "cognitive dissonance" mean?','options'=>['Strong memory','Discomfort from contradictory beliefs','High intelligence','Lack of focus'],'correct'=>1,'explanation'=>'Mental discomfort from holding contradictory beliefs.'],
                ['question'=>'Who founded psychoanalysis?','options'=>['Carl Jung','B.F. Skinner','Sigmund Freud','William James'],'correct'=>2,'explanation'=>'Sigmund Freud.'],
                ['question'=>'What is the "Trolley Problem"?','options'=>['A transport issue','Moral dilemma: sacrifice one to save many','A logic puzzle','A resource problem'],'correct'=>1,'explanation'=>'A thought experiment in ethics.'],
                ['question'=>'Who wrote "The Republic"?','options'=>['Aristotle','Socrates','Plato','Epicurus'],'correct'=>2,'explanation'=>'Plato (~375 BC).'],
                ['question'=>'What is "existentialism"?','options'=>['Belief in God','Philosophy that individuals create their own meaning','A political ideology','Study of animals'],'correct'=>1,'explanation'=>'Individuals must create their own meaning.'],
                ['question'=>'What is "utilitarianism"?','options'=>['A religious belief','The ethics of maximizing total happiness','Rule by the wealthy','A type of government'],'correct'=>1,'explanation'=>'Utilitarianism = greatest good for the greatest number.'],
                ['question'=>'Who was Plato\'s most famous student?','options'=>['Socrates','Pythagoras','Aristotle','Epicurus'],'correct'=>2,'explanation'=>'Aristotle was Plato\'s most famous student.'],
            ],
            'biology' => [
                ['question'=>'What is the process by which cells divide?','options'=>['Mitosis','Photosynthesis','Osmosis','Respiration'],'correct'=>0,'explanation'=>'Mitosis = 2 identical daughter cells.'],
                ['question'=>'What carries oxygen in the blood?','options'=>['White blood cells','Platelets','Hemoglobin','Plasma'],'correct'=>2,'explanation'=>'Hemoglobin in red blood cells.'],
                ['question'=>'What is the basic unit of life?','options'=>['Atom','Molecule','Cell','Organ'],'correct'=>2,'explanation'=>'The cell.'],
                ['question'=>'What is "natural selection"?','options'=>['Artificial breeding','Random mutation','Survival of best-adapted organisms','Migration'],'correct'=>2,'explanation'=>'Best-adapted organisms survive and reproduce.'],
                ['question'=>'What is the role of white blood cells?','options'=>['Carry oxygen','Fight infections','Clot blood','Digest food'],'correct'=>1,'explanation'=>'Immune system soldiers.'],
                ['question'=>'What is "osmosis"?','options'=>['Cell division','Water movement through semi-permeable membrane','Energy production','Protein synthesis'],'correct'=>1,'explanation'=>'Water moving across a membrane.'],
                ['question'=>'What is the study of fungi called?','options'=>['Botany','Zoology','Mycology','Entomology'],'correct'=>2,'explanation'=>'Mycology.'],
                ['question'=>'What is an ecosystem?','options'=>['Only animals in area','Organisms interacting with environment','Only plants','Climate of region'],'correct'=>1,'explanation'=>'All organisms + their physical environment.'],
                ['question'=>'What is the function of ribosomes?','options'=>['Store DNA','Produce energy','Synthesize proteins','Control cell division'],'correct'=>2,'explanation'=>'Ribosomes are the protein factories of the cell.'],
                ['question'=>'What is "evolution"?','options'=>['Change in a single organism','Changes in inherited traits across generations','Rapid adaptation','Human development'],'correct'=>1,'explanation'=>'Evolution = changes in inherited characteristics across generations.'],
            ],
            'physics' => [
                ['question'=>'What is Newton\'s first law?','options'=>['F=ma','Objects in motion stay in motion unless acted on','Every action has a reaction','Energy cannot be destroyed'],'correct'=>1,'explanation'=>'Law of inertia.'],
                ['question'=>'What is the formula for force?','options'=>['F=mv','F=ma','F=mc²','F=mgh'],'correct'=>1,'explanation'=>'F = ma (Newton\'s Second Law).'],
                ['question'=>'What is absolute zero?','options'=>['-100°C','-200°C','-273.15°C','-300°C'],'correct'=>2,'explanation'=>'0 Kelvin = -273.15°C.'],
                ['question'=>'What type of wave is light?','options'=>['Mechanical','Sound','Electromagnetic','Seismic'],'correct'=>2,'explanation'=>'Electromagnetic wave.'],
                ['question'=>'What does E=mc² represent?','options'=>['Force formula','Energy-mass equivalence','Gravity formula','Wave equation'],'correct'=>1,'explanation'=>'Einstein: E = mass × speed of light².'],
                ['question'=>'What is the unit of energy?','options'=>['Newton','Watt','Joule','Pascal'],'correct'=>2,'explanation'=>'SI unit = Joule (J).'],
                ['question'=>'What causes a rainbow?','options'=>['Reflection only','Refraction and dispersion through water droplets','Magnetic fields','Atmospheric pressure'],'correct'=>1,'explanation'=>'Sunlight refracting through water droplets.'],
                ['question'=>'What is "terminal velocity"?','options'=>['Max CPU speed','Speed where drag equals gravity','Speed of sound','Escape velocity'],'correct'=>1,'explanation'=>'Air resistance balances gravity.'],
                ['question'=>'What is "friction"?','options'=>['A type of wave','Resistance between two surfaces in contact','A form of light','Magnetic force'],'correct'=>1,'explanation'=>'Friction is the resistance force between two surfaces.'],
            ],
            'chemistry' => [
                ['question'=>'How many elements in the periodic table?','options'=>['108','112','118','124'],'correct'=>2,'explanation'=>'118 elements.'],
                ['question'=>'What is the chemical symbol for iron?','options'=>['Ir','Io','Fe','In'],'correct'=>2,'explanation'=>'Fe from Latin "ferrum".'],
                ['question'=>'What type of reaction releases heat?','options'=>['Endothermic','Exothermic','Catalytic','Photochemical'],'correct'=>1,'explanation'=>'Exothermic.'],
                ['question'=>'What is a "catalyst"?','options'=>['Slows reactions','Speeds reactions without being consumed','A type of acid','A type of element'],'correct'=>1,'explanation'=>'Speeds up a reaction without being used up.'],
                ['question'=>'What is an "isotope"?','options'=>['Type of molecule','Same element different neutrons','Charged atom','Type of bond'],'correct'=>1,'explanation'=>'Same protons, different neutrons.'],
                ['question'=>'What is the chemical symbol for silver?','options'=>['Si','Sl','Ag','Sv'],'correct'=>2,'explanation'=>'Ag from "argentum".'],
                ['question'=>'What is the most reactive group of metals?','options'=>['Transition metals','Noble metals','Alkali metals','Alkaline earth metals'],'correct'=>2,'explanation'=>'Alkali metals (Group 1) are most reactive.'],
                ['question'=>'What does "pH" measure?','options'=>['Temperature','Acidity or alkalinity','Density','Pressure'],'correct'=>1,'explanation'=>'pH measures how acidic or basic a solution is (0–14).'],
                ['question'=>'What is "oxidation"?','options'=>['Gaining electrons','Losing electrons','Gaining protons','Losing protons'],'correct'=>1,'explanation'=>'Oxidation = loss of electrons (OIL RIG: Oxidation Is Loss).'],
            ],
            'religion' => [
                ['question'=>'What is the holy book of Islam?','options'=>['Bible','Torah','Quran','Vedas'],'correct'=>2,'explanation'=>'The Quran.'],
                ['question'=>'Who is the king of the Greek gods?','options'=>['Poseidon','Hades','Apollo','Zeus'],'correct'=>3,'explanation'=>'Zeus.'],
                ['question'=>'Who is the Norse god of thunder?','options'=>['Odin','Loki','Thor','Freyr'],'correct'=>2,'explanation'=>'Thor.'],
                ['question'=>'What is the holiest city in Islam?','options'=>['Medina','Jerusalem','Mecca','Cairo'],'correct'=>2,'explanation'=>'Mecca.'],
                ['question'=>'How many pillars of Islam are there?','options'=>['3','4','5','6'],'correct'=>2,'explanation'=>'5 pillars: Shahada, Salat, Zakat, Sawm, Hajj.'],
                ['question'=>'What is the sacred text of Hinduism?','options'=>['Torah','Tripitaka','Vedas','Talmud'],'correct'=>2,'explanation'=>'The Vedas.'],
                ['question'=>'In Greek mythology, who is the god of the sea?','options'=>['Ares','Hermes','Poseidon','Apollo'],'correct'=>2,'explanation'=>'Poseidon.'],
                ['question'=>'What is "karma"?','options'=>['A meditation type','The law of cause and effect','A sacred river','A type of prayer'],'correct'=>1,'explanation'=>'Karma = actions have consequences.'],
                ['question'=>'What religion has the most followers worldwide?','options'=>['Islam','Hinduism','Buddhism','Christianity'],'correct'=>3,'explanation'=>'Christianity has the most followers (~2.4 billion).'],
            ],
            'space' => [
                ['question'=>'How long does sunlight take to reach Earth?','options'=>['1 minute','8 minutes','20 minutes','1 hour'],'correct'=>1,'explanation'=>'~8 minutes 20 seconds.'],
                ['question'=>'What is a black hole?','options'=>['A dead star','Region where nothing can escape gravity','A type of nebula','A distant galaxy'],'correct'=>1,'explanation'=>'Gravity so extreme even light cannot escape.'],
                ['question'=>'How many moons does Mars have?','options'=>['0','1','2','4'],'correct'=>2,'explanation'=>'Phobos and Deimos.'],
                ['question'=>'What is the name of our galaxy?','options'=>['Andromeda','Triangulum','Milky Way','Centaurus'],'correct'=>2,'explanation'=>'The Milky Way.'],
                ['question'=>'What is a "light year"?','options'=>['How long light lasts','Distance light travels in one year','Age of a star','Unit of time'],'correct'=>1,'explanation'=>'~9.46 trillion km.'],
                ['question'=>'Which planet has the most moons?','options'=>['Jupiter','Saturn','Uranus','Neptune'],'correct'=>1,'explanation'=>'Saturn has 140+ moons.'],
                ['question'=>'What is a "supernova"?','options'=>['A new star forming','A massive stellar explosion','A type of galaxy','A comet'],'correct'=>1,'explanation'=>'Explosion of a massive star at end of its life.'],
                ['question'=>'What is the Big Bang Theory?','options'=>['How life began','Origin of the universe','How stars form','Black hole theory'],'correct'=>1,'explanation'=>'Universe began 13.8 billion years ago.'],
                ['question'=>'Which is the hottest planet?','options'=>['Mercury','Venus','Mars','Jupiter'],'correct'=>1,'explanation'=>'Venus ~465°C due to greenhouse effect.'],
                ['question'=>'What is the Hubble Space Telescope used for?','options'=>['Communicating with astronauts','Observing the universe from orbit','Tracking satellites','Monitoring weather'],'correct'=>1,'explanation'=>'The Hubble observes the universe from Earth orbit.'],
            ],
            'medicine' => [
                ['question'=>'What does the Hippocratic Oath relate to?','options'=>['Politics','Medical ethics','Legal practice','Scientific research'],'correct'=>1,'explanation'=>'Ethical pledge taken by physicians.'],
                ['question'=>'What is a "virus"?','options'=>['A living organism','A non-living infectious particle','A type of bacteria','A protein'],'correct'=>1,'explanation'=>'Viruses hijack host cells to replicate.'],
                ['question'=>'What is the function of the kidneys?','options'=>['Pump blood','Filter waste from blood','Produce hormones','Digest food'],'correct'=>1,'explanation'=>'Kidneys filter blood and produce urine.'],
                ['question'=>'What does "MRI" stand for?','options'=>['Medical Radio Imaging','Magnetic Resonance Imaging','Molecular Radiation Index','Manual Radiology Inspection'],'correct'=>1,'explanation'=>'MRI = Magnetic Resonance Imaging.'],
                ['question'=>'What is the leading cause of death worldwide?','options'=>['Cancer','Diabetes','Cardiovascular disease','Respiratory disease'],'correct'=>2,'explanation'=>'Heart disease/stroke = #1 cause of death globally.'],
                ['question'=>'What is normal human body temperature?','options'=>['36.5°C','37°C','38°C','35°C'],'correct'=>1,'explanation'=>'~37°C / 98.6°F.'],
                ['question'=>'What does the liver do?','options'=>['Pump blood','Filter toxins and produce bile','Control breathing','Regulate temperature'],'correct'=>1,'explanation'=>'Liver detoxifies and metabolizes.'],
                ['question'=>'What is "vaccination"?','options'=>['Treatment for disease','Prevention by introducing weakened pathogen','Surgical procedure','Blood transfusion'],'correct'=>1,'explanation'=>'Trains immune system to fight pathogens.'],
                ['question'=>'Which vitamin prevents scurvy?','options'=>['Vitamin A','Vitamin B','Vitamin C','Vitamin D'],'correct'=>2,'explanation'=>'Vitamin C deficiency causes scurvy.'],
                ['question'=>'What is "antibiotic resistance"?','options'=>['Allergy to medicine','When bacteria evolve to survive antibiotics','A new drug','A surgical technique'],'correct'=>1,'explanation'=>'Antibiotic resistance = bacteria that no longer respond to antibiotic treatment.'],
            ],
            'environment' => [
                ['question'=>'What is "climate change"?','options'=>['Daily weather shifts','Long-term shifts in global temperatures','A natural cycle only','A local phenomenon'],'correct'=>1,'explanation'=>'Long-term shifts driven primarily by human activities.'],
                ['question'=>'What is the "greenhouse effect"?','options'=>['Growing food indoors','Trapping heat in Earth\'s atmosphere','Ozone depletion','Acid rain'],'correct'=>1,'explanation'=>'Greenhouse gases trap heat in the atmosphere.'],
                ['question'=>'What percentage of Earth\'s surface is water?','options'=>['51%','61%','71%','81%'],'correct'=>2,'explanation'=>'~71%.'],
                ['question'=>'What is "biodiversity"?','options'=>['Same species in one area','Variety of life in an ecosystem','A type of pollution','Climate measurement'],'correct'=>1,'explanation'=>'Variety of life forms in an ecosystem.'],
                ['question'=>'What is the largest rainforest?','options'=>['Congo','Daintree','Amazon','Tongass'],'correct'=>2,'explanation'=>'Amazon Rainforest.'],
                ['question'=>'What gas is most responsible for global warming?','options'=>['Oxygen','Nitrogen','Carbon Dioxide','Argon'],'correct'=>2,'explanation'=>'CO2 is the primary greenhouse gas.'],
                ['question'=>'What is the "ozone layer"?','options'=>['A layer of oxygen','Layer protecting Earth from UV rays','A type of pollution','A cloud layer'],'correct'=>1,'explanation'=>'The ozone layer absorbs harmful UV radiation.'],
                ['question'=>'What is "renewable energy"?','options'=>['Coal-based energy','Energy from naturally replenishing sources','Nuclear energy','Oil-based energy'],'correct'=>1,'explanation'=>'Solar, wind, water — naturally replenishing sources.'],
                ['question'=>'What does "carbon footprint" mean?','options'=>['Footprints on the ground','Total greenhouse gas emissions by an individual or organization','Size of a factory','Land used for farming'],'correct'=>1,'explanation'=>'Carbon footprint = total greenhouse gas emissions caused by a person or organization.'],
            ],
            'games' => [
                ['question'=>'Which company created Mario?','options'=>['Sega','Sony','Nintendo','Atari'],'correct'=>2,'explanation'=>'Nintendo, 1981.'],
                ['question'=>'What is the best-selling video game of all time?','options'=>['Tetris','Minecraft','GTA V','Wii Sports'],'correct'=>1,'explanation'=>'Minecraft = 300M+ copies.'],
                ['question'=>'What year was the first PlayStation released?','options'=>['1992','1994','1996','1998'],'correct'=>1,'explanation'=>'PlayStation 1 launched in Japan in 1994.'],
                ['question'=>'Which game features "Master Chief"?','options'=>['Call of Duty','Halo','Doom','Gears of War'],'correct'=>1,'explanation'=>'Master Chief = Halo protagonist.'],
                ['question'=>'What is the highest-grossing franchise?','options'=>['Call of Duty','Mario','Pokémon','FIFA'],'correct'=>2,'explanation'=>'Pokémon = world\'s highest-grossing media franchise.'],
                ['question'=>'What is a "battle royale" game mode?','options'=>['1v1 matches','100 players fight until one survives','Team vs team','Story mode'],'correct'=>1,'explanation'=>'Last player/team standing wins.'],
                ['question'=>'What is "esports"?','options'=>['Outdoor video games','Competitive professional video gaming','Sports video games','Fitness apps'],'correct'=>1,'explanation'=>'Professional competitive video gaming.'],
                ['question'=>'What year did Minecraft release?','options'=>['2007','2009','2011','2013'],'correct'=>2,'explanation'=>'Minecraft officially released November 18, 2011.'],
            ],
            'animals' => [
                ['question'=>'What is the fastest land animal?','options'=>['Lion','Horse','Cheetah','Greyhound'],'correct'=>2,'explanation'=>'Cheetah can reach 110–120 km/h.'],
                ['question'=>'How many hearts does an octopus have?','options'=>['1','2','3','4'],'correct'=>2,'explanation'=>'3 hearts.'],
                ['question'=>'What is the largest land animal?','options'=>['Hippopotamus','Giraffe','African Elephant','White Rhinoceros'],'correct'=>2,'explanation'=>'African Elephant.'],
                ['question'=>'Which bird cannot fly?','options'=>['Albatross','Eagle','Ostrich','Hawk'],'correct'=>2,'explanation'=>'The ostrich is the world\'s largest bird but can\'t fly.'],
                ['question'=>'What do bats use to navigate?','options'=>['Sight','Smell','Echolocation','Touch'],'correct'=>2,'explanation'=>'Echolocation — sound waves.'],
                ['question'=>'How many legs does a spider have?','options'=>['6','7','8','10'],'correct'=>2,'explanation'=>'8 legs (arachnid, not insect).'],
                ['question'=>'What is the only mammal that can truly fly?','options'=>['Flying squirrel','Sugar glider','Bat','Flying lemur'],'correct'=>2,'explanation'=>'Bats are the only flying mammals.'],
                ['question'=>'What is a group of lions called?','options'=>['Pack','Herd','Pride','Flock'],'correct'=>2,'explanation'=>'A pride.'],
                ['question'=>'How do sharks detect prey?','options'=>['Vision only','Smell only','Electroreception and lateral line','Sound only'],'correct'=>2,'explanation'=>'Sharks detect electrical fields and water movement.'],
                ['question'=>'What is the largest fish in the world?','options'=>['Great White Shark','Bluefin Tuna','Whale Shark','Manta Ray'],'correct'=>2,'explanation'=>'The whale shark (up to 18m) is the largest fish.'],
            ],
            'politics' => [
                ['question'=>'What is "democracy"?','options'=>['Rule by one','Rule by military','Citizens vote','Rule by religion'],'correct'=>2,'explanation'=>'Government by the people.'],
                ['question'=>'What does UN stand for?','options'=>['Universal Nations','United Nations','Unified Network','Union of Nations'],'correct'=>1,'explanation'=>'United Nations, founded 1945.'],
                ['question'=>'How many permanent members does the UN Security Council have?','options'=>['3','5','7','10'],'correct'=>1,'explanation'=>'5: USA, UK, France, Russia, China.'],
                ['question'=>'What does "NATO" stand for?','options'=>['North Atlantic Treaty Organization','National Army Treaty Office','Northern Alliance Trade Organization','North American Treaty Operations'],'correct'=>0,'explanation'=>'NATO = North Atlantic Treaty Organization.'],
                ['question'=>'What is "capitalism"?','options'=>['Government owns all production','Private ownership and free markets','Equal wealth distribution','Government controls all business'],'correct'=>1,'explanation'=>'Private ownership + free market competition.'],
                ['question'=>'What is the "rule of law"?','options'=>['Rulers do anything','Laws apply equally to everyone','Only military follows laws','Laws only for citizens'],'correct'=>1,'explanation'=>'No one is above the law.'],
                ['question'=>'What is "separation of powers"?','options'=>['Division of wealth','Division into legislative, executive, judicial','Church and state separation','Military division'],'correct'=>1,'explanation'=>'Divides government to prevent concentration of power.'],
                ['question'=>'What is "human rights"?','options'=>['Laws for corporations','Basic rights belonging to all people','Employment law','Tax law'],'correct'=>1,'explanation'=>'Fundamental rights inherent to all human beings.'],
                ['question'=>'What is a "constitution"?','options'=>['A type of law','A country\'s fundamental set of governing principles','A government budget','A political party'],'correct'=>1,'explanation'=>'A constitution establishes the basic principles and laws of a country.'],
            ],
            'inventions' => [
                ['question'=>'Who invented the telephone?','options'=>['Thomas Edison','Nikola Tesla','Alexander Graham Bell','Guglielmo Marconi'],'correct'=>2,'explanation'=>'Bell patented it in 1876.'],
                ['question'=>'Who invented the light bulb?','options'=>['Nikola Tesla','Benjamin Franklin','Thomas Edison','Michael Faraday'],'correct'=>2,'explanation'=>'Edison, 1879.'],
                ['question'=>'Who invented the World Wide Web?','options'=>['Bill Gates','Steve Jobs','Tim Berners-Lee','Vint Cerf'],'correct'=>2,'explanation'=>'Tim Berners-Lee, 1989.'],
                ['question'=>'When was the printing press invented?','options'=>['~1200s','~1350s','~1440s','~1500s'],'correct'=>2,'explanation'=>'Gutenberg\'s press ~1440.'],
                ['question'=>'Who invented the airplane?','options'=>['Nikola Tesla','The Wright Brothers','Henry Ford','Leonardo da Vinci'],'correct'=>1,'explanation'=>'Wright Brothers, 1903.'],
                ['question'=>'What did Alfred Nobel invent?','options'=>['The telephone','The car','Dynamite','The radio'],'correct'=>2,'explanation'=>'Dynamite, 1867.'],
                ['question'=>'Who invented the steam engine?','options'=>['Nikola Tesla','James Watt','Thomas Edison','Eli Whitney'],'correct'=>1,'explanation'=>'James Watt, 1760s–1780s.'],
                ['question'=>'What did Marie Curie discover?','options'=>['Penicillin','X-rays','Radioactivity','DNA'],'correct'=>2,'explanation'=>'Radioactivity, plus polonium and radium.'],
                ['question'=>'Who invented the radio?','options'=>['Thomas Edison','Alexander Bell','Nikola Tesla / Guglielmo Marconi','James Watt'],'correct'=>2,'explanation'=>'Both Tesla and Marconi are credited with early radio development.'],
                ['question'=>'What did Galileo invent?','options'=>['The telescope','The printing press','The compass','The barometer'],'correct'=>0,'explanation'=>'Galileo improved the telescope in 1609.'],
            ],
            'mental_health' => [
                ['question'=>'What is "anxiety"?','options'=>['A form of happiness','A feeling of worry or unease','A type of physical pain','A sleep disorder'],'correct'=>1,'explanation'=>'Anxiety = worry or fear, ranging from mild to severe.'],
                ['question'=>'What does "IQ" stand for?','options'=>['Individual Quotient','Intellectual Quality','Intelligence Quotient','Internal Quality'],'correct'=>2,'explanation'=>'IQ = Intelligence Quotient.'],
                ['question'=>'What is "depression"?','options'=>['Feeling sad occasionally','Mental disorder causing persistent sadness','Being tired','Work stress'],'correct'=>1,'explanation'=>'Depression is a serious mental health condition.'],
                ['question'=>'What is the "placebo effect"?','options'=>['A drug side effect','Improvement from a treatment with no active ingredient','A surgical outcome','A therapy technique'],'correct'=>1,'explanation'=>'Improvement caused by belief in treatment.'],
                ['question'=>'What is "empathy"?','options'=>['Feeling happy for others','Understanding and sharing feelings of others','Not caring','Being sympathetic'],'correct'=>1,'explanation'=>'Understanding another\'s emotional experience.'],
                ['question'=>'What is "mindfulness"?','options'=>['Memorizing facts','Being aware of the present moment','Planning for future','Avoiding problems'],'correct'=>1,'explanation'=>'Full attention to the present moment.'],
                ['question'=>'What is "PTSD"?','options'=>['A physical injury','Post-Traumatic Stress Disorder','A sleep condition','A learning disability'],'correct'=>1,'explanation'=>'PTSD = Post-Traumatic Stress Disorder.'],
                ['question'=>'What is "classical conditioning"?','options'=>['Physical exercise','Learning by association (Pavlov\'s dogs)','Cognitive therapy','Memory technique'],'correct'=>1,'explanation'=>'Pavlov\'s conditioning = learning through association.'],
                ['question'=>'What is "OCD"?','options'=>['Obsessive Compulsive Disorder','Occasional Control Disorder','Over-Cognitive Dilemma','Organic Chemical Dependency'],'correct'=>0,'explanation'=>'OCD = Obsessive Compulsive Disorder.'],
            ],
            'exploration' => [
                ['question'=>'Who was first to circumnavigate the globe?','options'=>['Columbus','Vasco da Gama','Ferdinand Magellan','Francis Drake'],'correct'=>2,'explanation'=>'Magellan\'s expedition 1519–1522.'],
                ['question'=>'Who was first to reach the South Pole?','options'=>['Robert Falcon Scott','Roald Amundsen','Ernest Shackleton','Edmund Hillary'],'correct'=>1,'explanation'=>'Amundsen, December 14, 1911.'],
                ['question'=>'Who first climbed Mount Everest?','options'=>['Reinhold Messner','George Mallory','Edmund Hillary and Tenzing Norgay','Chris Bonington'],'correct'=>2,'explanation'=>'Hillary and Norgay, May 29, 1953.'],
                ['question'=>'Who was the first human in space?','options'=>['Neil Armstrong','Buzz Aldrin','Yuri Gagarin','Alan Shepard'],'correct'=>2,'explanation'=>'Yuri Gagarin, April 12, 1961.'],
                ['question'=>'What was the first satellite in space?','options'=>['Explorer 1','Sputnik 1','Vostok 1','Apollo 1'],'correct'=>1,'explanation'=>'Sputnik 1 (USSR), October 4, 1957.'],
                ['question'=>'Who was the first woman in space?','options'=>['Sally Ride','Valentina Tereshkova','Mae Jemison','Christa McAuliffe'],'correct'=>1,'explanation'=>'Valentina Tereshkova (USSR), 1963.'],
                ['question'=>'Which ocean did Magellan cross first?','options'=>['Atlantic','Indian','Pacific','Arctic'],'correct'=>2,'explanation'=>'Magellan named and crossed the Pacific Ocean.'],
            ],
            'quotes' => [
                ['question'=>'Who said "Be the change you wish to see in the world"?','options'=>['Nelson Mandela','Martin Luther King Jr.','Mahatma Gandhi','Albert Einstein'],'correct'=>2,'explanation'=>'Attributed to Mahatma Gandhi.'],
                ['question'=>'Who said "Imagination is more important than knowledge"?','options'=>['Isaac Newton','Nikola Tesla','Albert Einstein','Stephen Hawking'],'correct'=>2,'explanation'=>'Albert Einstein.'],
                ['question'=>'Who wrote "To be or not to be"?','options'=>['Dante','Chaucer','Shakespeare','Marlowe'],'correct'=>2,'explanation'=>'From Hamlet by Shakespeare.'],
                ['question'=>'Who said "I have a dream"?','options'=>['Malcolm X','Nelson Mandela','Barack Obama','Martin Luther King Jr.'],'correct'=>3,'explanation'=>'MLK Jr., August 28, 1963.'],
                ['question'=>'Who said "Give me liberty or give me death"?','options'=>['George Washington','Benjamin Franklin','Patrick Henry','Thomas Jefferson'],'correct'=>2,'explanation'=>'Patrick Henry, 1775.'],
                ['question'=>'Who said "Float like a butterfly, sting like a bee"?','options'=>['Joe Frazier','Mike Tyson','Muhammad Ali','George Foreman'],'correct'=>2,'explanation'=>'Muhammad Ali\'s famous quote.'],
                ['question'=>'Who said "The only thing we have to fear is fear itself"?','options'=>['Abraham Lincoln','Winston Churchill','Franklin D. Roosevelt','John F. Kennedy'],'correct'=>2,'explanation'=>'FDR\'s 1933 inaugural address.'],
                ['question'=>'Who said "That\'s one small step for man, one giant leap for mankind"?','options'=>['Buzz Aldrin','Yuri Gagarin','Neil Armstrong','John Glenn'],'correct'=>2,'explanation'=>'Neil Armstrong upon landing on the Moon, 1969.'],
            ],
            'culture' => [
                ['question'=>'Where did the Olympic Games originate?','options'=>['Rome','Athens','Sparta','Olympia, Greece'],'correct'=>3,'explanation'=>'Ancient Olympics started in Olympia, 776 BC.'],
                ['question'=>'What is "Carnival" most associated with?','options'=>['Japan','India','Brazil','China'],'correct'=>2,'explanation'=>'Rio de Janeiro\'s Carnival is the world\'s most famous.'],
                ['question'=>'What country is Bollywood from?','options'=>['Pakistan','Bangladesh','India','Sri Lanka'],'correct'=>2,'explanation'=>'India\'s Hindi-language film industry, Mumbai.'],
                ['question'=>'What is "UNESCO"?','options'=>['A military alliance','UN Educational, Scientific and Cultural Organization','An economic union','A trade organization'],'correct'=>1,'explanation'=>'UNESCO promotes peace through education, science, culture.'],
                ['question'=>'What is the most visited art museum?','options'=>['The Met','The British Museum','The Louvre','Uffizi Gallery'],'correct'=>2,'explanation'=>'The Louvre in Paris.'],
                ['question'=>'What is "folklore"?','options'=>['Written laws','Traditional stories, customs, beliefs of a community','Scientific study','Government records'],'correct'=>1,'explanation'=>'Traditional culture passed down through generations.'],
                ['question'=>'What is the origin of the word "theatre"?','options'=>['Latin','Arabic','Ancient Greek','French'],'correct'=>2,'explanation'=>'From Greek "theatron" (place for viewing).'],
                ['question'=>'What is "cultural appropriation"?','options'=>['Learning about other cultures','Adopting elements of another culture without proper understanding or respect','Traveling internationally','Learning a new language'],'correct'=>1,'explanation'=>'Cultural appropriation = borrowing cultural elements, often without respect.'],
            ],
            'general' => [
                ['question'=>'How many colors are in a rainbow?','options'=>['5','6','7','8'],'correct'=>2,'explanation'=>'7: red, orange, yellow, green, blue, indigo, violet.'],
                ['question'=>'What is the largest animal on Earth?','options'=>['African Elephant','Blue Whale','Giant Squid','Giraffe'],'correct'=>1,'explanation'=>'Blue whale.'],
                ['question'=>'How many hours are in a week?','options'=>['148','158','168','178'],'correct'=>2,'explanation'=>'7 × 24 = 168.'],
                ['question'=>'How many faces does a cube have?','options'=>['4','5','6','8'],'correct'=>2,'explanation'=>'6 faces.'],
                ['question'=>'What is the rarest blood type?','options'=>['A-','B-','AB-','O-'],'correct'=>2,'explanation'=>'AB- < 1% of people.'],
                ['question'=>'What is the world\'s oldest university?','options'=>['Oxford','Cambridge','University of Bologna','Harvard'],'correct'=>2,'explanation'=>'University of Bologna, founded 1088.'],
                ['question'=>'How many sides does a pentagon have?','options'=>['4','5','6','7'],'correct'=>1,'explanation'=>'5 sides.'],
                ['question'=>'What is the tallest animal on Earth?','options'=>['Elephant','Horse','Giraffe','Camel'],'correct'=>2,'explanation'=>'Giraffes reach 5.5–6 m.'],
                ['question'=>'How many weeks in a year?','options'=>['50','51','52','53'],'correct'=>2,'explanation'=>'52 weeks.'],
                ['question'=>'What is the most spoken language (including non-native)?','options'=>['Spanish','English','French','Arabic'],'correct'=>1,'explanation'=>'English.'],
            ],
        ];
    }
}
