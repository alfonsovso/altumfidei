<?php

namespace Database\Seeders;

use App\Enums\NodeType;
use App\Models\KnowledgeNode;
use App\Models\NodeConnection;
use App\Models\Saint;
use App\Models\Stage;
use App\Models\Topic;
use Illuminate\Database\Seeder;

/**
 * "Ruta de la fe católica": seven stages. Idempotent: matches records by slug,
 * so content edited in Filament is never overwritten on re-seed.
 */
class FormationSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->stages() as $position => $data) {
            $stage = Stage::withTrashed()->firstOrCreate(['slug' => $data['slug']], [
                'title' => $data['title'],
                'subtitle' => $data['subtitle'],
                'catechism_part' => $data['catechism_part'] ?? null,
                'description' => $data['description'] ?? null,
                'position' => $position + 1,
                'is_published' => true,
            ]);

            foreach ($data['topics'] as $index => [$slug, $es, $en]) {
                Topic::withTrashed()->firstOrCreate(['slug' => $slug], [
                    'stage_id' => $stage->id,
                    'title' => ['es' => $es, 'en' => $en],
                    'position' => $index + 1,
                    'is_published' => true,
                ]);
            }
        }

        $this->seedTopicContent();
        $this->seedNodes();
        $this->seedSources();
        $this->seedSaints();
    }

    /**
     * Example bibliography so the "Sources" block is visible from day one.
     */
    private function seedSources(): void
    {
        $topic = Topic::query()->where('slug', 'existe-dios-fe-y-razon')->first();

        if ($topic && empty($topic->sources)) {
            $topic->update(['sources' => [
                [
                    'title' => 'Catecismo de la Iglesia Católica, nn. 27–49',
                    'author' => 'Santa Sede',
                    'url' => 'https://www.vatican.va/archive/catechism_sp/index_sp.html',
                    'note' => ['es' => 'El hombre es «capaz» de Dios.', 'en' => 'Man’s capacity for God.'],
                ],
                [
                    'title' => 'Fides et Ratio',
                    'author' => 'San Juan Pablo II',
                    'url' => 'https://www.vatican.va/content/john-paul-ii/es/encyclicals/documents/hf_jp-ii_enc_14091998_fides-et-ratio.html',
                    'note' => ['es' => 'Encíclica sobre las relaciones entre fe y razón (1998).', 'en' => 'Encyclical on faith and reason (1998).'],
                ],
            ]]);
        }
    }

    /**
     * Example saints for the gallery. Each one is revealed by reading its topics.
     */
    private function seedSaints(): void
    {
        $saints = [
            [
                'slug' => 'san-agustin',
                'name' => ['es' => 'San Agustín de Hipona', 'en' => 'Saint Augustine of Hippo'],
                'epithet' => ['es' => 'Obispo y Doctor de la Iglesia', 'en' => 'Bishop and Doctor of the Church'],
                'patronage' => ['es' => 'Teólogos, impresores y quienes buscan la verdad', 'en' => 'Theologians, printers and seekers of truth'],
                'quote' => ['es' => 'Nos hiciste, Señor, para ti, y nuestro corazón está inquieto hasta que descanse en ti', 'en' => 'You have made us for yourself, O Lord, and our heart is restless until it rests in you'],
                'biography' => ['es' => '<p>Nació en Tagaste (norte de África) en el año 354. Tras una juventud inquieta y una larga búsqueda intelectual, se convirtió gracias a las lágrimas de su madre, santa Mónica, y a la predicación de san Ambrosio en Milán. Fue obispo de Hipona y uno de los pensadores más influyentes de la historia de la Iglesia.</p>', 'en' => '<p>Born in Thagaste (North Africa) in 354. After a restless youth and a long intellectual search, he was converted thanks to the tears of his mother, Saint Monica, and the preaching of Saint Ambrose in Milan. He became bishop of Hippo and one of the most influential thinkers in the history of the Church.</p>'],
                'feast_day' => '28 de agosto',
                'lifespan' => '354 – 430',
                'topics' => ['existe-dios-fe-y-razon'],
            ],
            [
                'slug' => 'santa-teresa-de-calcuta',
                'name' => ['es' => 'Santa Teresa de Calcuta', 'en' => 'Saint Teresa of Calcutta'],
                'epithet' => ['es' => 'Fundadora de las Misioneras de la Caridad', 'en' => 'Founder of the Missionaries of Charity'],
                'patronage' => ['es' => 'Misioneros y voluntarios', 'en' => 'Missionaries and volunteers'],
                'biography' => ['es' => '<p>Nacida en Skopie en 1910, dedicó su vida a servir a los más pobres entre los pobres en Calcuta, viendo en cada uno de ellos el rostro de Cristo. Recibió el Premio Nobel de la Paz en 1979 y fue canonizada en 2016.</p>', 'en' => '<p>Born in Skopje in 1910, she devoted her life to serving the poorest of the poor in Calcutta, seeing in each of them the face of Christ. She received the Nobel Peace Prize in 1979 and was canonised in 2016.</p>'],
                'feast_day' => '5 de septiembre',
                'lifespan' => '1910 – 1997',
                'topics' => ['el-kerigma'],
            ],
            [
                'slug' => 'san-juan-pablo-ii',
                'name' => ['es' => 'San Juan Pablo II', 'en' => 'Saint John Paul II'],
                'epithet' => ['es' => 'Papa', 'en' => 'Pope'],
                'patronage' => ['es' => 'Las familias y la Jornada Mundial de la Juventud', 'en' => 'Families and World Youth Day'],
                'quote' => ['es' => '¡No tengáis miedo! ¡Abrid de par en par las puertas a Cristo!', 'en' => 'Do not be afraid! Open wide the doors for Christ!'],
                'biography' => ['es' => '<p>Karol Wojtyła nació en Wadowice (Polonia) en 1920. Elegido Papa en 1978, su pontificado de casi 27 años estuvo marcado por los viajes apostólicos, la defensa de la dignidad humana y la promulgación del Catecismo de la Iglesia Católica. Fue canonizado en 2014.</p>', 'en' => '<p>Karol Wojtyła was born in Wadowice (Poland) in 1920. Elected Pope in 1978, his pontificate of nearly 27 years was marked by apostolic journeys, the defence of human dignity and the promulgation of the Catechism of the Catholic Church. He was canonised in 2014.</p>'],
                'feast_day' => '22 de octubre',
                'lifespan' => '1920 – 2005',
                'topics' => ['la-revelacion', 'que-es-la-iglesia'],
            ],
            [
                'slug' => 'san-francisco-de-asis',
                'name' => ['es' => 'San Francisco de Asís', 'en' => 'Saint Francis of Assisi'],
                'epithet' => ['es' => 'Fundador de la Orden franciscana', 'en' => 'Founder of the Franciscan Order'],
                'patronage' => ['es' => 'Italia, la ecología y los animales', 'en' => 'Italy, ecology and animals'],
                'biography' => ['es' => '<p>Hijo de un rico comerciante de Asís, renunció a todo para vivir el Evangelio en pobreza radical. Fundó la Orden de los Frailes Menores y recibió los estigmas en el monte Alverna.</p>', 'en' => '<p>The son of a wealthy merchant of Assisi, he gave up everything to live the Gospel in radical poverty. He founded the Order of Friars Minor and received the stigmata on Mount La Verna.</p>'],
                'feast_day' => '4 de octubre',
                'lifespan' => '1181 – 1226',
                'topics' => [],
            ],
        ];

        foreach ($saints as $position => $data) {
            $topics = $data['topics'];
            unset($data['topics']);

            $saint = Saint::withTrashed()->firstOrCreate(['slug' => $data['slug']], [...$data, 'position' => $position + 1]);

            if ($saint->wasRecentlyCreated) {
                $saint->topics()->sync(Topic::query()->whereIn('slug', $topics)->pluck('id'));
            }
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function stages(): array
    {
        return [
            [
                'slug' => 'primeras-preguntas',
                'title' => ['es' => 'Primeras preguntas', 'en' => 'First questions'],
                'subtitle' => ['es' => 'El primer anuncio: ¿hay algo, Alguien, ahí?', 'en' => 'The first proclamation: is there something, Someone, out there?'],
                'description' => ['es' => 'El punto de partida: las grandes preguntas del corazón humano y la respuesta del Evangelio.', 'en' => 'The starting point: the great questions of the human heart and the answer of the Gospel.'],
                'topics' => [
                    ['existe-dios-fe-y-razon', '¿Existe Dios? Fe y razón', 'Does God exist? Faith and reason'],
                    ['quien-fue-jesus-de-nazaret', '¿Quién fue Jesús de Nazaret?', 'Who was Jesus of Nazareth?'],
                    ['el-kerigma', 'El kerigma: Dios te ama y te salva', 'The kerygma: God loves you and saves you'],
                    ['el-pecado-y-la-salvacion', 'El pecado y la necesidad de salvación', 'Sin and the need for salvation'],
                    ['que-es-la-iglesia', '¿Qué es la Iglesia?', 'What is the Church?'],
                    ['primeras-oraciones', 'Primeras oraciones: señal de la cruz, Padre Nuestro, Ave María', 'First prayers: the Sign of the Cross, Our Father, Hail Mary'],
                ],
            ],
            [
                'slug' => 'lo-que-creemos',
                'title' => ['es' => 'Lo que creemos', 'en' => 'What we believe'],
                'subtitle' => ['es' => 'El Credo, frase por frase', 'en' => 'The Creed, phrase by phrase'],
                'catechism_part' => ['es' => 'Catecismo, parte 1', 'en' => 'Catechism, part 1'],
                'topics' => [
                    ['la-revelacion', 'La Revelación: Escritura, Tradición y Magisterio', 'Revelation: Scripture, Tradition and Magisterium'],
                    ['la-santisima-trinidad', 'La Santísima Trinidad', 'The Most Holy Trinity'],
                    ['creacion-angeles-y-caida', 'Creación, ángeles y caída', 'Creation, angels and the Fall'],
                    ['la-encarnacion', 'La Encarnación', 'The Incarnation'],
                    ['pasion-muerte-y-resurreccion', 'Pasión, muerte y resurrección', 'Passion, death and resurrection'],
                    ['el-espiritu-santo', 'El Espíritu Santo', 'The Holy Spirit'],
                    ['la-iglesia-una-santa-catolica-apostolica', 'La Iglesia: una, santa, católica y apostólica', 'The Church: one, holy, catholic and apostolic'],
                    ['maria-madre-de-dios', 'María, Madre de Dios', 'Mary, Mother of God'],
                    ['la-comunion-de-los-santos', 'La comunión de los santos', 'The communion of saints'],
                    ['las-realidades-ultimas', 'Muerte, juicio, cielo, purgatorio e infierno', 'Death, judgement, heaven, purgatory and hell'],
                ],
            ],
            [
                'slug' => 'la-biblia',
                'title' => ['es' => 'La Biblia', 'en' => 'The Bible'],
                'subtitle' => ['es' => 'Aprender a leer la Palabra de Dios', 'en' => 'Learning to read the Word of God'],
                'topics' => [
                    ['como-esta-formada-la-biblia', 'Cómo está formada: 73 libros', 'How it is made up: 73 books'],
                    ['antiguo-testamento', 'Antiguo Testamento: la historia de la salvación', 'Old Testament: the history of salvation'],
                    ['los-cuatro-evangelios', 'Los cuatro Evangelios', 'The four Gospels'],
                    ['hechos-cartas-y-apocalipsis', 'Hechos, cartas y Apocalipsis', 'Acts, letters and Revelation'],
                    ['leer-la-biblia-como-catolico', 'Cómo leer la Biblia como católico', 'How to read the Bible as a Catholic'],
                    ['lectio-divina', 'Lectio divina', 'Lectio divina'],
                ],
            ],
            [
                'slug' => 'lo-que-celebramos',
                'title' => ['es' => 'Lo que celebramos', 'en' => 'What we celebrate'],
                'subtitle' => ['es' => 'Liturgia y sacramentos', 'en' => 'Liturgy and sacraments'],
                'catechism_part' => ['es' => 'Catecismo, parte 2', 'en' => 'Catechism, part 2'],
                'topics' => [
                    ['que-es-la-liturgia', '¿Qué es la liturgia?', 'What is the liturgy?'],
                    ['la-misa-parte-por-parte', 'La Misa, parte por parte', 'The Mass, part by part'],
                    ['el-ano-liturgico', 'El año litúrgico', 'The liturgical year'],
                    ['sacramentos-de-iniciacion', 'Sacramentos de iniciación: Bautismo, Confirmación, Eucaristía', 'Sacraments of initiation: Baptism, Confirmation, Eucharist'],
                    ['sacramentos-de-curacion', 'Sacramentos de curación: Confesión y Unción de los enfermos', 'Sacraments of healing: Confession and Anointing of the Sick'],
                    ['sacramentos-de-servicio', 'Sacramentos de servicio: Orden sacerdotal y Matrimonio', 'Sacraments of service: Holy Orders and Matrimony'],
                    ['sacramentales', 'Sacramentales: agua bendita, medallas, bendiciones', 'Sacramentals: holy water, medals, blessings'],
                ],
            ],
            [
                'slug' => 'como-vivimos',
                'title' => ['es' => 'Cómo vivimos', 'en' => 'How we live'],
                'subtitle' => ['es' => 'La vida moral en Cristo', 'en' => 'The moral life in Christ'],
                'catechism_part' => ['es' => 'Catecismo, parte 3', 'en' => 'Catechism, part 3'],
                'topics' => [
                    ['dignidad-y-libertad', 'Dignidad de la persona y libertad', 'Dignity of the person and freedom'],
                    ['la-conciencia', 'La conciencia', 'Conscience'],
                    ['virtudes-teologales-y-cardinales', 'Virtudes teologales y cardinales', 'Theological and cardinal virtues'],
                    ['pecado-mortal-y-venial', 'Pecado mortal y venial; la gracia', 'Mortal and venial sin; grace'],
                    ['los-diez-mandamientos', 'Los Diez Mandamientos', 'The Ten Commandments'],
                    ['las-bienaventuranzas', 'Las Bienaventuranzas', 'The Beatitudes'],
                    ['doctrina-social', 'Doctrina social de la Iglesia', 'Social doctrine of the Church'],
                    ['moral-de-la-vida-y-la-familia', 'Moral de la vida, la familia y la sexualidad', 'Morality of life, family and sexuality'],
                ],
            ],
            [
                'slug' => 'como-oramos',
                'title' => ['es' => 'Cómo oramos', 'en' => 'How we pray'],
                'subtitle' => ['es' => 'Una relación viva con Dios', 'en' => 'A living relationship with God'],
                'catechism_part' => ['es' => 'Catecismo, parte 4', 'en' => 'Catechism, part 4'],
                'topics' => [
                    ['que-es-orar', 'Qué es orar y sus formas', 'What prayer is and its forms'],
                    ['el-padre-nuestro-a-fondo', 'El Padre Nuestro a fondo', 'The Our Father in depth'],
                    ['el-santo-rosario', 'El Santo Rosario', 'The Holy Rosary'],
                    ['liturgia-de-las-horas', 'Liturgia de las Horas', 'Liturgy of the Hours'],
                    ['adoracion-eucaristica', 'Adoración eucarística', 'Eucharistic adoration'],
                    ['examen-de-conciencia', 'Examen de conciencia diario', 'Daily examination of conscience'],
                ],
            ],
            [
                'slug' => 'vida-y-mision',
                'title' => ['es' => 'Vida y misión', 'en' => 'Life and mission'],
                'subtitle' => ['es' => 'De discípulo a testigo', 'en' => 'From disciple to witness'],
                'topics' => [
                    ['vocacion', 'Vocación: laico, matrimonio, sacerdocio, vida consagrada', 'Vocation: laity, marriage, priesthood, consecrated life'],
                    ['discernimiento', 'Discernimiento', 'Discernment'],
                    ['los-santos-como-modelos', 'Los santos como modelos', 'The saints as models'],
                    ['historia-de-la-iglesia', 'Historia de la Iglesia en 2.000 años', 'History of the Church in 2,000 years'],
                    ['ortodoxos-y-protestantes', 'Ortodoxos y protestantes: lo común y lo distinto', 'Orthodox and Protestants: what we share and what differs'],
                    ['milagros-y-apariciones', 'Milagros y apariciones: cómo discierne la Iglesia', 'Miracles and apparitions: how the Church discerns'],
                    ['evangelizar-en-la-vida-diaria', 'Evangelizar en la vida diaria', 'Evangelising in daily life'],
                ],
            ],
        ];
    }

    /**
     * Example content for the first stage; the rest is filled in from Filament.
     */
    private function seedTopicContent(): void
    {
        $content = [
            'existe-dios-fe-y-razon' => [
                'summary' => [
                    'es' => 'La razón humana puede conocer a Dios a partir de la creación; la fe no contradice a la razón, la eleva.',
                    'en' => 'Human reason can know God from creation; faith does not contradict reason, it elevates it.',
                ],
                'content' => [
                    'es' => '<p>El deseo de Dios está inscrito en el corazón del hombre. Desde la contemplación del mundo y de la propia conciencia, la razón puede llegar a reconocer la existencia de un Creador.</p><blockquote>La fe y la razón son como las dos alas con las cuales el espíritu humano se eleva hacia la contemplación de la verdad.</blockquote><p>La fe no es un salto a ciegas: es la respuesta razonable a Alguien que se revela.</p>',
                    'en' => '<p>The desire for God is written in the human heart. By contemplating the world and one\'s own conscience, reason can come to recognise the existence of a Creator.</p><blockquote>Faith and reason are like two wings on which the human spirit rises to the contemplation of truth.</blockquote><p>Faith is not a blind leap: it is the reasonable response to Someone who reveals himself.</p>',
                ],
            ],
            'el-kerigma' => [
                'summary' => [
                    'es' => 'El corazón del Evangelio: Dios te ama, Cristo murió y resucitó por ti, y vive para darte su Espíritu.',
                    'en' => 'The heart of the Gospel: God loves you, Christ died and rose for you, and lives to give you his Spirit.',
                ],
                'content' => [
                    'es' => '<p>El kerigma es el primer anuncio, el que debe resonar una y otra vez: <em>Jesucristo te ama, dio su vida para salvarte, y ahora está vivo a tu lado cada día</em>.</p>',
                    'en' => '<p>The kerygma is the first proclamation, which must ring out again and again: <em>Jesus Christ loves you; he gave his life to save you; and now he is living at your side every day</em>.</p>',
                ],
            ],
        ];

        foreach ($content as $slug => $attributes) {
            $topic = Topic::query()->where('slug', $slug)->first();

            if ($topic && blank($topic->summary)) {
                $topic->update($attributes);
            }
        }
    }

    /**
     * Example knowledge nodes connected to topics and to each other.
     */
    private function seedNodes(): void
    {
        $nodes = [
            ['cic-27', NodeType::Catechism, 'CIC 27', ['es' => 'El deseo de Dios', 'en' => 'The desire for God'], ['es' => 'El deseo de Dios está inscrito en el corazón del hombre, porque el hombre ha sido creado por Dios y para Dios.', 'en' => 'The desire for God is written in the human heart, because man is created by God and for God.'], ['existe-dios-fe-y-razon']],
            ['fides-et-ratio', NodeType::Document, 'Juan Pablo II, 1998', ['es' => 'Fides et Ratio', 'en' => 'Fides et Ratio'], ['es' => 'Encíclica sobre las relaciones entre fe y razón.', 'en' => 'Encyclical on the relationship between faith and reason.'], ['existe-dios-fe-y-razon']],
            ['rom-1-20', NodeType::Verse, 'Rm 1,20', ['es' => 'Lo invisible de Dios se hace visible', 'en' => 'God\'s invisible qualities made visible'], ['es' => 'Lo invisible de Dios, su eterno poder y su divinidad, se hace visible a la inteligencia a través de sus obras.', 'en' => 'His eternal power and divine nature, invisible though they are, have been understood through the things he has made.'], ['existe-dios-fe-y-razon']],
            ['vias-santo-tomas', NodeType::Idea, 'Suma Teológica I, q.2', ['es' => 'Las cinco vías', 'en' => 'The five ways'], ['es' => 'Argumentos de santo Tomás de Aquino para mostrar racionalmente la existencia de Dios.', 'en' => 'Saint Thomas Aquinas\'s arguments showing the existence of God by reason.'], ['existe-dios-fe-y-razon']],
            ['jn-3-16', NodeType::Verse, 'Jn 3,16', ['es' => 'Tanto amó Dios al mundo', 'en' => 'God so loved the world'], ['es' => 'Tanto amó Dios al mundo que entregó a su Hijo único, para que todo el que crea en él no perezca, sino que tenga vida eterna.', 'en' => 'For God so loved the world that he gave his only Son, so that everyone who believes in him may not perish but may have eternal life.'], ['el-kerigma', 'quien-fue-jesus-de-nazaret']],
            ['christus-vivit', NodeType::Document, 'Francisco, 2019', ['es' => 'Christus Vivit', 'en' => 'Christus Vivit'], ['es' => 'Exhortación apostólica que formula el gran anuncio para todos los jóvenes.', 'en' => 'Apostolic exhortation that sets out the great proclamation for all young people.'], ['el-kerigma']],
            ['rom-3-23', NodeType::Verse, 'Rm 3,23', ['es' => 'Todos pecaron', 'en' => 'All have sinned'], ['es' => 'Todos pecaron y están privados de la gloria de Dios.', 'en' => 'All have sinned and fall short of the glory of God.'], ['el-pecado-y-la-salvacion']],
            ['mt-16-18', NodeType::Verse, 'Mt 16,18', ['es' => 'Sobre esta piedra', 'en' => 'On this rock'], ['es' => 'Tú eres Pedro, y sobre esta piedra edificaré mi Iglesia.', 'en' => 'You are Peter, and on this rock I will build my church.'], ['que-es-la-iglesia', 'la-iglesia-una-santa-catolica-apostolica']],
            ['padre-nuestro', NodeType::Prayer, 'Mt 6,9-13', ['es' => 'Padre Nuestro', 'en' => 'Our Father'], ['es' => 'La oración que el Señor enseñó a sus discípulos; resumen de todo el Evangelio.', 'en' => 'The prayer the Lord taught his disciples; a summary of the whole Gospel.'], ['primeras-oraciones', 'el-padre-nuestro-a-fondo']],
            ['ave-maria', NodeType::Prayer, 'Lc 1,28.42', ['es' => 'Ave María', 'en' => 'Hail Mary'], ['es' => 'Oración mariana que une el saludo del ángel y de Isabel con la súplica de la Iglesia.', 'en' => 'Marian prayer joining the greeting of the angel and Elizabeth to the Church\'s petition.'], ['primeras-oraciones', 'maria-madre-de-dios', 'el-santo-rosario']],
            ['dei-verbum', NodeType::Document, 'Concilio Vaticano II, 1965', ['es' => 'Dei Verbum', 'en' => 'Dei Verbum'], ['es' => 'Constitución dogmática sobre la divina Revelación.', 'en' => 'Dogmatic constitution on divine Revelation.'], ['la-revelacion', 'leer-la-biblia-como-catolico']],
            ['mt-28-19', NodeType::Verse, 'Mt 28,19', ['es' => 'En el nombre del Padre, del Hijo y del Espíritu Santo', 'en' => 'In the name of the Father, the Son and the Holy Spirit'], ['es' => 'Id y haced discípulos a todos los pueblos, bautizándolos en el nombre del Padre y del Hijo y del Espíritu Santo.', 'en' => 'Go and make disciples of all nations, baptising them in the name of the Father and of the Son and of the Holy Spirit.'], ['la-santisima-trinidad', 'sacramentos-de-iniciacion', 'evangelizar-en-la-vida-diaria']],
            ['san-agustin', NodeType::Saint, '354–430', ['es' => 'San Agustín de Hipona', 'en' => 'Saint Augustine of Hippo'], ['es' => '«Nos hiciste, Señor, para ti, y nuestro corazón está inquieto hasta que descanse en ti».', 'en' => '"You have made us for yourself, O Lord, and our heart is restless until it rests in you."'], ['existe-dios-fe-y-razon', 'los-santos-como-modelos']],
            ['milagro-de-lanciano', NodeType::Miracle, 'Lanciano, s. VIII', ['es' => 'Milagro eucarístico de Lanciano', 'en' => 'Eucharistic miracle of Lanciano'], ['es' => 'Según la tradición, un monje que dudaba de la presencia real vio cómo la hostia se convertía en carne y el vino en sangre durante la consagración.', 'en' => 'According to tradition, a monk who doubted the real presence saw the host turn into flesh and the wine into blood during the consecration.'], ['sacramentos-de-iniciacion', 'milagros-y-apariciones']],
            ['conversion-de-agustin', NodeType::Testimony, 'Confesiones VIII, 12', ['es' => 'La conversión de Agustín', 'en' => 'The conversion of Augustine'], ['es' => '«Toma y lee»: el relato en primera persona del momento en que Agustín abrió la Escritura y encontró la paz.', 'en' => '"Take up and read": Augustine’s first-person account of the moment he opened Scripture and found peace.'], ['existe-dios-fe-y-razon', 'el-kerigma']],
            ['deus-caritas-est-1', NodeType::Papal, 'Benedicto XVI, Deus caritas est 1', ['es' => 'El encuentro con una Persona', 'en' => 'The encounter with a Person'], ['es' => '«No se comienza a ser cristiano por una decisión ética o una gran idea, sino por el encuentro con un acontecimiento, con una Persona».', 'en' => '"Being Christian is not the result of an ethical choice or a lofty idea, but the encounter with an event, a person."'], ['el-kerigma']],
            ['catecismo', NodeType::Book, 'CIC, 1992', ['es' => 'Catecismo de la Iglesia Católica', 'en' => 'Catechism of the Catholic Church'], ['es' => 'Exposición orgánica de la fe en cuatro partes: lo que creemos, celebramos, vivimos y oramos.', 'en' => 'Organic presentation of the faith in four parts: what we believe, celebrate, live and pray.'], ['la-revelacion']],
        ];

        foreach ($nodes as [$slug, $type, $reference, $title, $description, $topics]) {
            $node = KnowledgeNode::withTrashed()->firstOrCreate(['slug' => $slug], [
                'type' => $type,
                'reference' => $reference,
                'title' => $title,
                'description' => $description,
            ]);

            $node->topics()->syncWithoutDetaching(Topic::query()->whereIn('slug', $topics)->pluck('id'));
        }

        $ids = KnowledgeNode::query()->pluck('id', 'slug');

        $connections = [
            ['rom-1-20', 'cic-27', ['es' => 'fundamenta', 'en' => 'grounds']],
            ['fides-et-ratio', 'vias-santo-tomas', ['es' => 'retoma', 'en' => 'draws on']],
            ['san-agustin', 'cic-27', ['es' => 'citado en', 'en' => 'quoted in']],
            ['cic-27', 'catecismo', ['es' => 'forma parte de', 'en' => 'part of']],
            ['jn-3-16', 'christus-vivit', ['es' => 'anunciado en', 'en' => 'proclaimed in']],
            ['rom-3-23', 'jn-3-16', ['es' => 'encuentra respuesta en', 'en' => 'is answered by']],
            ['padre-nuestro', 'catecismo', ['es' => 'comentado en la parte 4', 'en' => 'commented in part 4']],
            ['dei-verbum', 'catecismo', ['es' => 'inspira', 'en' => 'inspires']],
            ['mt-28-19', 'mt-16-18', ['es' => 'misión de la Iglesia', 'en' => 'mission of the Church']],
            ['ave-maria', 'padre-nuestro', ['es' => 'se reza junto a', 'en' => 'prayed together with']],
            ['conversion-de-agustin', 'san-agustin', ['es' => 'testimonio de', 'en' => 'testimony of']],
            ['deus-caritas-est-1', 'jn-3-16', ['es' => 'comenta', 'en' => 'comments on']],
        ];

        foreach ($connections as [$source, $target, $relation]) {
            // Nodes may have been renamed or deleted from Filament: skip missing ones.
            if (! $ids->has($source) || ! $ids->has($target)) {
                continue;
            }

            NodeConnection::withTrashed()->firstOrCreate(
                ['source_id' => $ids->get($source), 'target_id' => $ids->get($target)],
                ['relation' => $relation],
            );
        }
    }
}
