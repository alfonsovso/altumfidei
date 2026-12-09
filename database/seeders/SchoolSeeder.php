<?php

namespace Database\Seeders;

use App\Enums\Authority;
use App\Enums\ChurchCategory;
use App\Enums\DocumentKind;
use App\Enums\RiteFamily;
use App\Models\ChurchEntity;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Milestone;
use App\Models\PapalDocument;
use App\Models\Pope;
use Illuminate\Database\Seeder;

/**
 * Starter content for the school: courses with lessons and quizzes, the Catholic family of
 * Churches, orders and movements, and a selection of popes with some of their documents.
 * Everything is idempotent (keyed by slug) and can be edited from the panel afterwards.
 */
class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        $this->courses();
        $this->churches();
        $this->popes();
        $this->milestones();
    }

    /**
     * @return array{es: string, en: string}
     */
    private static function t(string $es, string $en): array
    {
        return ['es' => $es, 'en' => $en];
    }

    /**
     * @param  array{es: string, en: string}  $question
     * @param  array<int, array{0: array{es: string, en: string}, 1: bool}>  $options
     * @param  array{es: string, en: string}  $explanation
     * @return array<string, mixed>
     */
    private static function q(array $question, array $options, array $explanation): array
    {
        return [
            'question' => $question,
            'options' => array_map(fn (array $option): array => ['text' => $option[0], 'correct' => $option[1]], $options),
            'explanation' => $explanation,
        ];
    }

    private function courses(): void
    {
        $t = self::t(...);
        $q = self::q(...);

        $courses = [
            [
                'slug' => 'la-biblia-en-la-iglesia',
                'title' => $t('La Biblia, leída en la Iglesia', 'The Bible, read in the Church'),
                'summary' => $t('Qué es la Sagrada Escritura, cómo se formó y cómo leerla con la mente de la Iglesia.', 'What Sacred Scripture is, how it came to be and how to read it with the mind of the Church.'),
                'lessons' => [
                    [
                        'slug' => 'que-es-la-biblia',
                        'title' => $t('Qué es la Biblia', 'What the Bible is'),
                        'summary' => $t('Una biblioteca de 73 libros con un solo Autor principal.', 'A library of 73 books with one principal Author.'),
                        'refs' => '101-108, 120',
                        'scripture' => '2 Tm 3,16-17; Hb 1,1-2',
                        'content' => $t(
                            '<p>La Biblia no es un libro caído del cielo, sino la Palabra de Dios <strong>en palabras humanas</strong>. Dios es su autor, y a la vez se sirvió de autores humanos que escribieron como verdaderos autores, con su lengua, su cultura y su estilo (CIC 106).</p><p>La Iglesia católica reconoce <strong>73 libros</strong>: 46 del Antiguo Testamento y 27 del Nuevo. A la lista de libros inspirados se le llama <em>canon</em>, y fue la Tradición apostólica la que permitió a la Iglesia discernirla (CIC 120).</p><p>Por eso la Escritura y la Iglesia no compiten: la Iglesia nació antes que el Nuevo Testamento escrito, lo custodia y lo proclama.</p>',
                            '<p>The Bible did not fall from heaven: it is the Word of God <strong>in human words</strong>. God is its author, and he also made use of human authors who wrote as true authors, with their language, culture and style (CCC 106).</p><p>The Catholic Church recognises <strong>73 books</strong>: 46 in the Old Testament and 27 in the New. The list of inspired books is called the <em>canon</em>, and it was apostolic Tradition that allowed the Church to discern it (CCC 120).</p><p>That is why Scripture and the Church do not compete: the Church existed before the written New Testament, keeps it and proclaims it.</p>',
                        ),
                        'quiz' => [
                            $q($t('¿Cuántos libros tiene la Biblia católica?', 'How many books are in the Catholic Bible?'), [
                                [$t('66', '66'), false], [$t('73', '73'), true], [$t('81', '81'), false],
                            ], $t('46 del Antiguo Testamento y 27 del Nuevo (CIC 120).', '46 in the Old Testament and 27 in the New (CCC 120).')),
                            $q($t('¿Quién es el autor de la Sagrada Escritura?', 'Who is the author of Sacred Scripture?'), [
                                [$t('Solo los hombres que la escribieron', 'Only the men who wrote it'), false],
                                [$t('Dios, que se sirvió de autores humanos verdaderos', 'God, who made use of true human authors'), true],
                                [$t('Un concilio de la Edad Media', 'A medieval council'), false],
                            ], $t('Dios es el autor y los hagiógrafos escribieron como verdaderos autores (CIC 105-106).', 'God is the author and the sacred writers wrote as true authors (CCC 105-106).')),
                        ],
                    ],
                    [
                        'slug' => 'interpretar-la-escritura',
                        'title' => $t('Cómo interpretar la Escritura', 'How to interpret Scripture'),
                        'summary' => $t('Los tres criterios del Catecismo y los sentidos de la Escritura.', 'The three criteria of the Catechism and the senses of Scripture.'),
                        'refs' => '109-119',
                        'scripture' => 'Lc 24,27; 2 Pe 1,20-21',
                        'content' => $t(
                            '<p>Para leer bien la Biblia hay que buscar lo que los autores quisieron decir y lo que Dios quiso manifestar con sus palabras. El Catecismo propone <strong>tres criterios</strong>: atender al contenido y la unidad de toda la Escritura, leerla en la Tradición viva de toda la Iglesia y tener en cuenta la analogía de la fe (CIC 112-114).</p><p>La Tradición distingue el <strong>sentido literal</strong> —lo que el texto dice, base de todos los demás— y el <strong>sentido espiritual</strong>, que puede ser alegórico (cómo apunta a Cristo), moral (cómo vivir) y anagógico (hacia dónde vamos, la vida eterna) (CIC 115-118).</p><p>Leer «en la Iglesia» no apaga la oración personal: la orienta, como hizo Jesús con los discípulos de Emaús.</p>',
                            '<p>To read the Bible well we must look for what the authors meant and what God wanted to reveal through their words. The Catechism offers <strong>three criteria</strong>: attend to the content and unity of the whole of Scripture, read it within the living Tradition of the whole Church, and keep the analogy of faith in mind (CCC 112-114).</p><p>Tradition distinguishes the <strong>literal sense</strong> — what the text says, the basis of all the others — and the <strong>spiritual sense</strong>, which can be allegorical (how it points to Christ), moral (how to live) and anagogical (where we are going: eternal life) (CCC 115-118).</p><p>Reading “in the Church” does not stifle personal prayer: it guides it, as Jesus did with the disciples on the road to Emmaus.</p>',
                        ),
                        'quiz' => [
                            $q($t('¿Cuál es el sentido en que se apoyan todos los demás?', 'Which sense do all the others rest on?'), [
                                [$t('El sentido literal', 'The literal sense'), true], [$t('El sentido anagógico', 'The anagogical sense'), false], [$t('El sentido moral', 'The moral sense'), false],
                            ], $t('Todos los sentidos de la Escritura se fundan en el literal (CIC 116).', 'All the senses of Scripture are based on the literal (CCC 116).')),
                            $q($t('¿Cuál de estos NO es uno de los tres criterios del Catecismo?', 'Which of these is NOT one of the three criteria of the Catechism?'), [
                                [$t('Leer en la Tradición viva de la Iglesia', 'Reading within the living Tradition of the Church'), false],
                                [$t('La unidad de toda la Escritura', 'The unity of the whole of Scripture'), false],
                                [$t('Quedarse con lo que a cada uno le parezca', 'Keeping whatever seems right to each person'), true],
                            ], $t('Los criterios son la unidad de la Escritura, la Tradición viva y la analogía de la fe (CIC 112-114).', 'The criteria are the unity of Scripture, living Tradition and the analogy of faith (CCC 112-114).')),
                        ],
                    ],
                    [
                        'slug' => 'antiguo-y-nuevo-testamento',
                        'title' => $t('Antiguo y Nuevo Testamento', 'Old and New Testament'),
                        'summary' => $t('«El Nuevo está escondido en el Antiguo, y el Antiguo se hace claro en el Nuevo.»', '“The New is hidden in the Old, and the Old is made clear in the New.”'),
                        'refs' => '121-130',
                        'scripture' => 'Mt 5,17; Lc 24,44',
                        'content' => $t(
                            '<p>El Antiguo Testamento es parte <strong>indispensable</strong> de la Escritura: sus libros son divinamente inspirados y conservan un valor permanente, porque la Antigua Alianza nunca ha sido revocada (CIC 121).</p><p>La Iglesia lee el Antiguo Testamento a la luz de Cristo muerto y resucitado: es la <em>tipología</em>, que descubre en las obras de Dios de la Antigua Alianza prefiguraciones de lo que cumplió en la plenitud de los tiempos (CIC 128-130). Así, el paso del Mar Rojo anuncia el Bautismo y el maná la Eucaristía.</p><p>Los cuatro Evangelios ocupan un lugar central, porque Cristo Jesús es su centro (CIC 139).</p>',
                            '<p>The Old Testament is an <strong>indispensable</strong> part of Scripture: its books are divinely inspired and keep a permanent value, for the Old Covenant has never been revoked (CCC 121).</p><p>The Church reads the Old Testament in the light of Christ who died and rose: this is <em>typology</em>, which discerns in God’s works of the Old Covenant prefigurations of what he accomplished in the fullness of time (CCC 128-130). Thus the crossing of the Red Sea announces Baptism, and the manna the Eucharist.</p><p>The four Gospels hold a central place, because Christ Jesus is their centre (CCC 139).</p>',
                        ),
                        'quiz' => [
                            $q($t('¿Qué es la tipología?', 'What is typology?'), [
                                [$t('Leer en el Antiguo Testamento prefiguraciones de lo que Dios cumplió en Cristo', 'Reading in the Old Testament prefigurations of what God fulfilled in Christ'), true],
                                [$t('Una forma de clasificar los manuscritos', 'A way of classifying manuscripts'), false],
                                [$t('Descartar el Antiguo Testamento', 'Discarding the Old Testament'), false],
                            ], $t('CIC 128-130.', 'CCC 128-130.')),
                            $q($t('¿El Antiguo Testamento sigue teniendo valor para los cristianos?', 'Does the Old Testament still have value for Christians?'), [
                                [$t('Sí, valor permanente', 'Yes, permanent value'), true], [$t('No, quedó superado', 'No, it was superseded'), false],
                            ], $t('La Antigua Alianza nunca ha sido revocada (CIC 121).', 'The Old Covenant has never been revoked (CCC 121).')),
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'tradicion-y-magisterio',
                'title' => $t('Tradición y Magisterio', 'Tradition and Magisterium'),
                'summary' => $t('Cómo nos llega la Revelación: Escritura, Tradición y el servicio del Magisterio.', 'How Revelation reaches us: Scripture, Tradition and the service of the Magisterium.'),
                'lessons' => [
                    [
                        'slug' => 'la-tradicion-apostolica',
                        'title' => $t('La Tradición apostólica', 'Apostolic Tradition'),
                        'summary' => $t('Lo que los Apóstoles recibieron de Cristo y transmitieron, también fuera de lo escrito.', 'What the Apostles received from Christ and handed on, also beyond what was written.'),
                        'refs' => '75-83',
                        'scripture' => '2 Ts 2,15; 1 Co 11,23',
                        'content' => $t(
                            '<p>Cristo mandó a los Apóstoles predicar el Evangelio. Ellos lo transmitieron <strong>de palabra</strong> —con su predicación, su ejemplo y las instituciones que crearon— y <strong>por escrito</strong>. Esta transmisión viva es la <em>Tradición</em> (CIC 75-79).</p><p>Tradición y Escritura «brotan de la misma fuente divina» y forman un único depósito de la fe. Por eso la Iglesia no saca solo de la Escritura la certeza de todo lo revelado (CIC 80-82).</p><p>No hay que confundir la Tradición con las <em>tradiciones</em> eclesiales (costumbres, devociones, disciplinas), que pueden cambiar bajo la guía del Magisterio (CIC 83).</p>',
                            '<p>Christ commanded the Apostles to preach the Gospel. They handed it on <strong>orally</strong> — by their preaching, example and the institutions they established — and <strong>in writing</strong>. This living transmission is <em>Tradition</em> (CCC 75-79).</p><p>Tradition and Scripture “flow out of the same divine well-spring” and make up a single deposit of faith. That is why the Church does not derive her certainty about all revealed truths from Scripture alone (CCC 80-82).</p><p>Tradition must not be confused with ecclesial <em>traditions</em> (customs, devotions, disciplines), which can change under the guidance of the Magisterium (CCC 83).</p>',
                        ),
                        'quiz' => [
                            $q($t('Tradición y Escritura…', 'Tradition and Scripture…'), [
                                [$t('brotan de la misma fuente y forman un único depósito', 'flow from the same source and form a single deposit'), true],
                                [$t('se oponen entre sí', 'oppose each other'), false],
                                [$t('son lo mismo que las costumbres locales', 'are the same as local customs'), false],
                            ], $t('CIC 80-84.', 'CCC 80-84.')),
                            $q($t('Una devoción popular concreta, ¿es Tradición con mayúscula?', 'Is a particular popular devotion Tradition with a capital T?'), [
                                [$t('No: es una tradición eclesial que puede cambiar', 'No: it is an ecclesial tradition that can change'), true],
                                [$t('Sí, siempre', 'Yes, always'), false],
                            ], $t('CIC 83.', 'CCC 83.')),
                        ],
                    ],
                    [
                        'slug' => 'el-magisterio',
                        'title' => $t('El Magisterio de la Iglesia', 'The Magisterium of the Church'),
                        'summary' => $t('El servicio de interpretar auténticamente la Palabra de Dios.', 'The service of authentically interpreting the Word of God.'),
                        'refs' => '85-87, 888-892',
                        'scripture' => 'Lc 10,16; Mt 28,19-20',
                        'content' => $t(
                            '<p>El oficio de interpretar auténticamente la Palabra de Dios, escrita o transmitida, ha sido confiado al <strong>Magisterio</strong>: los obispos en comunión con el sucesor de Pedro, el obispo de Roma (CIC 85).</p><p>El Magisterio <strong>no está por encima</strong> de la Palabra de Dios, sino a su servicio: enseña solo lo que ha sido transmitido, lo escucha con piedad, lo guarda y lo expone con fidelidad (CIC 86).</p><p>Hay grados: el Magisterio extraordinario (definiciones solemnes del Papa o de un concilio ecuménico) y el ordinario, al que los fieles prestan un asentimiento religioso aun cuando no se proponga de modo definitivo (CIC 891-892).</p>',
                            '<p>The task of authentically interpreting the Word of God, written or handed on, has been entrusted to the <strong>Magisterium</strong>: the bishops in communion with the successor of Peter, the Bishop of Rome (CCC 85).</p><p>The Magisterium is <strong>not above</strong> the Word of God but serves it: it teaches only what has been handed on, listens to it devoutly, guards it and expounds it faithfully (CCC 86).</p><p>There are degrees: the extraordinary Magisterium (solemn definitions by the Pope or an ecumenical council) and the ordinary Magisterium, to which the faithful give religious assent even when it is not proposed definitively (CCC 891-892).</p>',
                        ),
                        'quiz' => [
                            $q($t('¿El Magisterio está por encima de la Palabra de Dios?', 'Is the Magisterium above the Word of God?'), [
                                [$t('No, está a su servicio', 'No, it serves it'), true], [$t('Sí', 'Yes'), false],
                            ], $t('CIC 86.', 'CCC 86.')),
                            $q($t('¿Quiénes forman el Magisterio?', 'Who make up the Magisterium?'), [
                                [$t('Los obispos en comunión con el Papa', 'The bishops in communion with the Pope'), true],
                                [$t('Los teólogos más conocidos', 'The best-known theologians'), false],
                                [$t('Cada fiel por su cuenta', 'Each believer on their own'), false],
                            ], $t('CIC 85.', 'CCC 85.')),
                        ],
                    ],
                    [
                        'slug' => 'dogmas-y-jerarquia-de-verdades',
                        'title' => $t('Dogmas y jerarquía de verdades', 'Dogmas and the hierarchy of truths'),
                        'summary' => $t('Luces en el camino de la fe, y no todas las verdades pesan igual.', 'Lights along the path of faith, and not all truths weigh the same.'),
                        'refs' => '88-90, 234',
                        'scripture' => 'Jn 8,31-32',
                        'content' => $t(
                            '<p>Un <strong>dogma</strong> es una verdad contenida en la Revelación que la Iglesia propone de modo definitivo, obligando al pueblo cristiano a una adhesión irrevocable de fe (CIC 88).</p><p>Los dogmas no son muros sino <strong>luces</strong> en el camino: iluminan y dan seguridad a la fe (CIC 89).</p><p>Existe además un orden o <em>jerarquía de verdades</em>, según su nexo con el fundamento de la fe. El misterio central es la Santísima Trinidad (CIC 90, 234). Saberlo ayuda a no poner en el mismo plano una devoción y el Credo.</p>',
                            '<p>A <strong>dogma</strong> is a truth contained in Revelation that the Church proposes definitively, binding the Christian people to an irrevocable adherence of faith (CCC 88).</p><p>Dogmas are not walls but <strong>lights</strong> along the path: they illuminate faith and make it secure (CCC 89).</p><p>There is also an order or <em>hierarchy of truths</em>, according to their connection with the foundation of the faith. The central mystery is the Most Holy Trinity (CCC 90, 234). Knowing this helps not to place a devotion on the same level as the Creed.</p>',
                        ),
                        'quiz' => [
                            $q($t('¿Cuál es el misterio central de la fe cristiana?', 'What is the central mystery of the Christian faith?'), [
                                [$t('La Santísima Trinidad', 'The Most Holy Trinity'), true], [$t('La infalibilidad papal', 'Papal infallibility'), false], [$t('El purgatorio', 'Purgatory'), false],
                            ], $t('CIC 234.', 'CCC 234.')),
                            $q($t('Según el Catecismo, los dogmas son…', 'According to the Catechism, dogmas are…'), [
                                [$t('luces en el camino de la fe', 'lights along the path of faith'), true], [$t('opiniones teológicas', 'theological opinions'), false],
                            ], $t('CIC 89.', 'CCC 89.')),
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'el-papa-y-su-ensenanza',
                'title' => $t('El Papa y su enseñanza', 'The Pope and his teaching'),
                'summary' => $t('Pedro y sus sucesores, los tipos de documentos y qué significa la infalibilidad.', 'Peter and his successors, the kinds of documents and what infallibility means.'),
                'lessons' => [
                    [
                        'slug' => 'el-sucesor-de-pedro',
                        'title' => $t('El sucesor de Pedro', 'The successor of Peter'),
                        'summary' => $t('Principio perpetuo y visible de unidad.', 'Perpetual and visible source of unity.'),
                        'refs' => '880-882, 552-553',
                        'scripture' => 'Mt 16,18-19; Jn 21,15-17',
                        'content' => $t(
                            '<p>Jesús puso a Simón como <strong>Pedro</strong>, la roca, y le confió las llaves del Reino y el pastoreo de sus ovejas (CIC 552-553). El Papa, obispo de Roma y sucesor de Pedro, es «principio y fundamento perpetuo y visible de unidad» de los obispos y de los fieles (CIC 882).</p><p>El Papa no actúa solo: junto con él, el <strong>colegio de los obispos</strong> es también sujeto de la potestad suprema sobre toda la Iglesia (CIC 883).</p>',
                            '<p>Jesus made Simon <strong>Peter</strong>, the rock, and entrusted him with the keys of the Kingdom and the shepherding of his sheep (CCC 552-553). The Pope, Bishop of Rome and Peter’s successor, is “the perpetual and visible source and foundation of the unity” of the bishops and of the faithful (CCC 882).</p><p>The Pope does not act alone: together with him, the <strong>college of bishops</strong> is also the subject of supreme power over the whole Church (CCC 883).</p>',
                        ),
                        'quiz' => [
                            $q($t('El Papa es, ante todo…', 'The Pope is, above all…'), [
                                [$t('el obispo de Roma, sucesor de Pedro', 'the Bishop of Rome, successor of Peter'), true],
                                [$t('un jefe de Estado sin función pastoral', 'a head of state with no pastoral role'), false],
                            ], $t('CIC 882.', 'CCC 882.')),
                            $q($t('¿El colegio de los obispos tiene potestad sobre toda la Iglesia?', 'Does the college of bishops hold power over the whole Church?'), [
                                [$t('Sí, siempre unido a su cabeza, el Papa', 'Yes, always united with its head, the Pope'), true], [$t('No, nunca', 'No, never'), false],
                            ], $t('CIC 883.', 'CCC 883.')),
                        ],
                    ],
                    [
                        'slug' => 'tipos-de-documentos',
                        'title' => $t('Encíclicas, exhortaciones y otros documentos', 'Encyclicals, exhortations and other documents'),
                        'summary' => $t('No todos los textos del Papa tienen la misma forma ni el mismo peso.', 'Not every papal text has the same form or the same weight.'),
                        'refs' => '892',
                        'scripture' => '1 Pe 5,1-4',
                        'content' => $t(
                            '<p>Los papas enseñan de muchas maneras. Algunas formas frecuentes:</p><ul><li><strong>Constitución apostólica</strong>: el documento más solemne; se usa, por ejemplo, para promulgar el Catecismo o erigir estructuras.</li><li><strong>Encíclica</strong>: una carta a toda la Iglesia (y a veces a «todos los hombres de buena voluntad») sobre la fe, la moral o la cuestión social.</li><li><strong>Exhortación apostólica</strong>: anima y orienta, muchas veces después de un Sínodo.</li><li><strong>Carta apostólica</strong> y <strong>motu proprio</strong>: textos más breves; el motu proprio se da «por propia iniciativa», a menudo con disposiciones prácticas.</li></ul><p>A todos ellos, aun cuando no definen dogmas, el fiel les presta un asentimiento religioso (CIC 892), distinguiendo con sencillez lo que se enseña y lo que se aplica a circunstancias concretas.</p>',
                            '<p>Popes teach in many ways. Some frequent forms:</p><ul><li><strong>Apostolic constitution</strong>: the most solemn document; used, for example, to promulgate the Catechism or erect structures.</li><li><strong>Encyclical</strong>: a letter to the whole Church (and sometimes to “all people of good will”) on faith, morals or the social question.</li><li><strong>Apostolic exhortation</strong>: encourages and guides, often after a Synod.</li><li><strong>Apostolic letter</strong> and <strong>motu proprio</strong>: shorter texts; a motu proprio is given “on his own initiative”, often with practical provisions.</li></ul><p>To all of them, even when they define no dogma, the faithful give religious assent (CCC 892), simply distinguishing what is taught from what is applied to concrete circumstances.</p>',
                        ),
                        'quiz' => [
                            $q($t('¿Qué tipo de documento promulgó el Catecismo (Fidei depositum, 1992)?', 'What kind of document promulgated the Catechism (Fidei depositum, 1992)?'), [
                                [$t('Una constitución apostólica', 'An apostolic constitution'), true], [$t('Una homilía', 'A homily'), false], [$t('Una entrevista', 'An interview'), false],
                            ], $t('Fidei depositum es una constitución apostólica de san Juan Pablo II.', 'Fidei depositum is an apostolic constitution of Saint John Paul II.')),
                            $q($t('Una exhortación apostólica suele…', 'An apostolic exhortation usually…'), [
                                [$t('animar y orientar, a menudo después de un Sínodo', 'encourage and guide, often after a Synod'), true],
                                [$t('definir un dogma nuevo', 'define a new dogma'), false],
                            ], $t('Por ejemplo, Evangelii gaudium o Verbum Domini.', 'For example, Evangelii gaudium or Verbum Domini.')),
                        ],
                    ],
                    [
                        'slug' => 'la-infalibilidad',
                        'title' => $t('Qué es (y qué no es) la infalibilidad', 'What infallibility is (and is not)'),
                        'summary' => $t('Un don para custodiar la fe, con condiciones muy precisas.', 'A gift to safeguard the faith, under very precise conditions.'),
                        'refs' => '889-891',
                        'scripture' => 'Lc 22,32; Jn 16,13',
                        'content' => $t(
                            '<p>La infalibilidad <strong>no significa</strong> que el Papa no peque, ni que acierte en todo lo que opina. Es un carisma para que la Iglesia permanezca en la verdad (CIC 889-890).</p><p>El Papa goza de ella cuando, como pastor supremo, proclama <strong>por un acto definitivo</strong> una doctrina de fe o de moral. También la goza el cuerpo de los obispos cuando ejerce el Magisterio supremo con el sucesor de Pedro, sobre todo en un concilio ecuménico (CIC 891).</p><p>Ejemplos de definiciones solemnes son la Inmaculada Concepción (1854) y la Asunción de María (1950).</p>',
                            '<p>Infallibility <strong>does not mean</strong> that the Pope does not sin, or that he is right in everything he thinks. It is a charism so that the Church remains in the truth (CCC 889-890).</p><p>The Pope enjoys it when, as supreme pastor, he proclaims <strong>by a definitive act</strong> a doctrine of faith or morals. The body of bishops also enjoys it when it exercises the supreme Magisterium with Peter’s successor, above all in an ecumenical council (CCC 891).</p><p>Examples of solemn definitions are the Immaculate Conception (1854) and the Assumption of Mary (1950).</p>',
                        ),
                        'quiz' => [
                            $q($t('La infalibilidad significa que el Papa…', 'Infallibility means that the Pope…'), [
                                [$t('no puede pecar', 'cannot sin'), false],
                                [$t('no se equivoca al definir de modo definitivo una doctrina de fe o moral', 'does not err when definitively defining a doctrine of faith or morals'), true],
                                [$t('acierta en sus opiniones personales', 'is right in his personal opinions'), false],
                            ], $t('CIC 891.', 'CCC 891.')),
                            $q($t('¿Cuál de estos es un dogma definido solemnemente?', 'Which of these is a solemnly defined dogma?'), [
                                [$t('La Asunción de María (1950)', 'The Assumption of Mary (1950)'), true], [$t('El horario de las misas', 'Mass times'), false],
                            ], $t('Definido por Pío XII en Munificentissimus Deus.', 'Defined by Pius XII in Munificentissimus Deus.')),
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'una-iglesia-muchos-ritos',
                'title' => $t('Una Iglesia, muchos ritos y carismas', 'One Church, many rites and charisms'),
                'summary' => $t('La diversidad católica: Iglesias orientales, órdenes religiosas y movimientos.', 'Catholic diversity: Eastern Churches, religious orders and movements.'),
                'lessons' => [
                    [
                        'slug' => 'iglesia-latina-e-iglesias-orientales',
                        'title' => $t('Iglesia latina e Iglesias orientales', 'The Latin Church and the Eastern Churches'),
                        'summary' => $t('24 Iglesias sui iuris en plena comunión con el Papa.', '24 Churches sui iuris in full communion with the Pope.'),
                        'refs' => '1200-1203, 832-835',
                        'scripture' => 'Ef 4,4-6',
                        'content' => $t(
                            '<p>Ser católico no es sinónimo de ser «latino». La Iglesia católica es una <strong>comunión de 24 Iglesias sui iuris</strong> («de derecho propio»): la Iglesia latina y 23 Iglesias orientales católicas, todas en plena comunión con el obispo de Roma.</p><p>Comparten la misma fe y los mismos sacramentos, pero celebran según distintas <strong>tradiciones litúrgicas</strong>: latina, bizantina, alejandrina, antioquena, armenia y caldea (CIC 1203). «La diversidad litúrgica puede ser fuente de riquezas» (CIC 1201).</p><p>Por eso un católico maronita o ucraniano es tan católico como uno de rito romano.</p>',
                            '<p>Being Catholic does not mean being “Latin”. The Catholic Church is a <strong>communion of 24 Churches sui iuris</strong> (“of their own right”): the Latin Church and 23 Eastern Catholic Churches, all in full communion with the Bishop of Rome.</p><p>They share the same faith and sacraments but celebrate according to different <strong>liturgical traditions</strong>: Latin, Byzantine, Alexandrian, Antiochene, Armenian and Chaldean (CCC 1203). “Liturgical diversity can be a source of enrichment” (CCC 1201).</p><p>That is why a Maronite or Ukrainian Catholic is just as Catholic as one of the Roman rite.</p>',
                        ),
                        'quiz' => [
                            $q($t('¿Cuántas Iglesias sui iuris forman la Iglesia católica?', 'How many Churches sui iuris make up the Catholic Church?'), [
                                [$t('1', '1'), false], [$t('24', '24'), true], [$t('7', '7'), false],
                            ], $t('La latina y 23 orientales.', 'The Latin and 23 Eastern Churches.')),
                            $q($t('Un católico de rito bizantino…', 'A Byzantine-rite Catholic…'), [
                                [$t('está en plena comunión con el Papa', 'is in full communion with the Pope'), true], [$t('no es católico', 'is not Catholic'), false],
                            ], $t('Las Iglesias orientales católicas están en plena comunión con Roma.', 'The Eastern Catholic Churches are in full communion with Rome.')),
                        ],
                    ],
                    [
                        'slug' => 'ordenes-y-vida-consagrada',
                        'title' => $t('Órdenes religiosas y vida consagrada', 'Religious orders and consecrated life'),
                        'summary' => $t('Benedictinos, franciscanos, dominicos, jesuitas… caminos para seguir a Cristo más de cerca.', 'Benedictines, Franciscans, Dominicans, Jesuits… ways to follow Christ more closely.'),
                        'refs' => '914-933',
                        'scripture' => 'Mt 19,21; Mc 10,28-30',
                        'content' => $t(
                            '<p>La <strong>vida consagrada</strong> se caracteriza por la profesión de los consejos evangélicos —pobreza, castidad y obediencia— en un estado de vida estable reconocido por la Iglesia (CIC 915).</p><p>A lo largo de la historia, el Espíritu ha suscitado muchas familias: la vida monástica (san Benito), las órdenes mendicantes (san Francisco, santo Domingo), los clérigos regulares (san Ignacio de Loyola), las congregaciones dedicadas a la educación, la caridad o las misiones (CIC 917-927).</p><p>Cada carisma muestra un rostro de Cristo: el que ora en el monte, el que anuncia el Reino, el que sana y sirve.</p>',
                            '<p><strong>Consecrated life</strong> is characterised by the profession of the evangelical counsels — poverty, chastity and obedience — in a stable state of life recognised by the Church (CCC 915).</p><p>Throughout history the Spirit has raised up many families: monastic life (Saint Benedict), the mendicant orders (Saint Francis, Saint Dominic), clerks regular (Saint Ignatius of Loyola), congregations devoted to education, charity or missions (CCC 917-927).</p><p>Each charism shows a face of Christ: the one who prays on the mountain, who proclaims the Kingdom, who heals and serves.</p>',
                        ),
                        'quiz' => [
                            $q($t('¿Cuáles son los consejos evangélicos?', 'What are the evangelical counsels?'), [
                                [$t('Pobreza, castidad y obediencia', 'Poverty, chastity and obedience'), true], [$t('Ayuno, limosna y oración', 'Fasting, almsgiving and prayer'), false],
                            ], $t('CIC 915.', 'CCC 915.')),
                            $q($t('¿Quién fundó la Compañía de Jesús?', 'Who founded the Society of Jesus?'), [
                                [$t('San Ignacio de Loyola', 'Saint Ignatius of Loyola'), true], [$t('San Benito', 'Saint Benedict'), false], [$t('Santo Domingo', 'Saint Dominic'), false],
                            ], $t('Aprobada por Pablo III en 1540.', 'Approved by Paul III in 1540.')),
                        ],
                    ],
                    [
                        'slug' => 'movimientos-y-carismas',
                        'title' => $t('Movimientos y carismas', 'Movements and charisms'),
                        'summary' => $t('Dones del Espíritu para la edificación de la Iglesia.', 'Gifts of the Spirit for building up the Church.'),
                        'refs' => '799-801, 951',
                        'scripture' => '1 Co 12,4-11',
                        'content' => $t(
                            '<p>Los <strong>carismas</strong> son gracias del Espíritu Santo que, directa o indirectamente, tienen una utilidad eclesial: se ordenan a la edificación de la Iglesia y al bien de los hombres (CIC 799).</p><p>En el siglo XX surgieron numerosos <strong>movimientos eclesiales</strong> y nuevas comunidades —los Focolares, Comunión y Liberación, el Camino Neocatecumenal, la Renovación Carismática, Sant\'Egidio y tantos otros— que ayudan a laicos, familias y consagrados a vivir el Evangelio en el mundo.</p><p>El criterio para acogerlos es la caridad y la comunión: el discernimiento de los carismas corresponde siempre a los pastores de la Iglesia (CIC 801).</p>',
                            '<p><strong>Charisms</strong> are graces of the Holy Spirit which, directly or indirectly, benefit the Church: they are ordered to her building up and to the good of all (CCC 799).</p><p>The twentieth century saw many <strong>ecclesial movements</strong> and new communities arise — the Focolare, Communion and Liberation, the Neocatechumenal Way, the Charismatic Renewal, Sant\'Egidio and many others — that help lay people, families and consecrated persons live the Gospel in the world.</p><p>The criterion for welcoming them is charity and communion: the discernment of charisms always belongs to the Church’s pastors (CCC 801).</p>',
                        ),
                        'quiz' => [
                            $q($t('¿Para qué son los carismas?', 'What are charisms for?'), [
                                [$t('Para la edificación de la Iglesia y el bien de los hombres', 'For building up the Church and the good of all'), true],
                                [$t('Para distinguirse de los demás', 'To stand out from others'), false],
                            ], $t('CIC 799.', 'CCC 799.')),
                            $q($t('¿A quién corresponde el discernimiento de los carismas?', 'Who is responsible for discerning charisms?'), [
                                [$t('A los pastores de la Iglesia', 'The Church’s pastors'), true], [$t('A cada grupo por su cuenta', 'Each group on its own'), false],
                            ], $t('CIC 801.', 'CCC 801.')),
                        ],
                    ],
                ],
            ],
        ];

        foreach ($courses as $position => $data) {
            $course = Course::withTrashed()->updateOrCreate(['slug' => $data['slug']], [
                'title' => $data['title'],
                'summary' => $data['summary'],
                'position' => $position + 1,
                'is_published' => true,
            ]);

            foreach ($data['lessons'] as $index => $lesson) {
                Lesson::withTrashed()->updateOrCreate(['slug' => $lesson['slug']], [
                    'course_id' => $course->id,
                    'title' => $lesson['title'],
                    'summary' => $lesson['summary'],
                    'content' => $lesson['content'],
                    'authority' => Authority::Teaching,
                    'catechism_refs' => $lesson['refs'],
                    'scripture_refs' => $lesson['scripture'],
                    'quiz' => $lesson['quiz'],
                    'position' => $index + 1,
                    'is_published' => true,
                ]);
            }
        }
    }

    private function churches(): void
    {
        $t = self::t(...);

        // The 24 Churches sui iuris, by liturgical tradition.
        $churches = [
            RiteFamily::Latin->value => [
                ['latina', $t('Iglesia latina', 'Latin Church'), $t('La más numerosa; celebra sobre todo en el rito romano, y también en otros ritos latinos como el ambrosiano o el hispano-mozárabe.', 'The largest; it mainly celebrates the Roman rite, and also other Latin rites such as the Ambrosian or the Hispano-Mozarabic.')],
            ],
            RiteFamily::Alexandrian->value => [
                ['copta-catolica', $t('Iglesia católica copta', 'Coptic Catholic Church'), $t('Egipto. Patriarcado de Alejandría.', 'Egypt. Patriarchate of Alexandria.')],
                ['etiope-catolica', $t('Iglesia católica etíope', 'Ethiopian Catholic Church'), $t('Etiopía. Rito ge\'ez.', 'Ethiopia. Ge\'ez rite.')],
                ['eritrea-catolica', $t('Iglesia católica eritrea', 'Eritrean Catholic Church'), $t('Eritrea. Erigida como Iglesia metropolitana en 2015.', 'Eritrea. Erected as a metropolitan Church in 2015.')],
            ],
            RiteFamily::Antiochene->value => [
                ['maronita', $t('Iglesia maronita', 'Maronite Church'), $t('Líbano y diáspora. Nunca rompió la comunión con Roma.', 'Lebanon and diaspora. It never broke communion with Rome.')],
                ['siro-catolica', $t('Iglesia católica siria', 'Syriac Catholic Church'), $t('Siria, Irak, Líbano. Liturgia en siríaco y árabe.', 'Syria, Iraq, Lebanon. Liturgy in Syriac and Arabic.')],
                ['siro-malankar', $t('Iglesia siro-malankar', 'Syro-Malankara Church'), $t('Kerala (India). Rito antioqueno.', 'Kerala (India). Antiochene rite.')],
            ],
            RiteFamily::Armenian->value => [
                ['armenia-catolica', $t('Iglesia católica armenia', 'Armenian Catholic Church'), $t('Patriarcado de Cilicia, con sede en Beirut.', 'Patriarchate of Cilicia, based in Beirut.')],
            ],
            RiteFamily::Chaldean->value => [
                ['caldea', $t('Iglesia católica caldea', 'Chaldean Catholic Church'), $t('Irak y diáspora. Patriarcado de Babilonia de los caldeos.', 'Iraq and diaspora. Patriarchate of Babylon of the Chaldeans.')],
                ['siro-malabar', $t('Iglesia siro-malabar', 'Syro-Malabar Church'), $t('Kerala (India). Tradición de los «cristianos de santo Tomás».', 'Kerala (India). Tradition of the “Saint Thomas Christians”.')],
            ],
            RiteFamily::Byzantine->value => [
                ['greco-catolica-ucraniana', $t('Iglesia greco-católica ucraniana', 'Ukrainian Greek Catholic Church'), $t('La mayor de las Iglesias orientales católicas.', 'The largest of the Eastern Catholic Churches.')],
                ['melquita', $t('Iglesia greco-melquita católica', 'Melkite Greek Catholic Church'), $t('Siria, Líbano y diáspora. Patriarcado de Antioquía.', 'Syria, Lebanon and diaspora. Patriarchate of Antioch.')],
                ['rumana', $t('Iglesia greco-católica rumana', 'Romanian Greek Catholic Church'), $t('Rumanía. Perseguida bajo el comunismo.', 'Romania. Persecuted under communism.')],
                ['rutena', $t('Iglesia bizantina rutena', 'Ruthenian Byzantine Catholic Church'), $t('Ucrania transcarpática y Estados Unidos.', 'Transcarpathian Ukraine and the United States.')],
                ['eslovaca', $t('Iglesia greco-católica eslovaca', 'Slovak Greek Catholic Church'), $t('Eslovaquia.', 'Slovakia.')],
                ['hungara', $t('Iglesia greco-católica húngara', 'Hungarian Greek Catholic Church'), $t('Hungría.', 'Hungary.')],
                ['italo-albanesa', $t('Iglesia ítalo-albanesa', 'Italo-Albanian Catholic Church'), $t('Sur de Italia y Sicilia.', 'Southern Italy and Sicily.')],
                ['bielorrusa', $t('Iglesia greco-católica bielorrusa', 'Belarusian Greek Catholic Church'), $t('Bielorrusia.', 'Belarus.')],
                ['bulgara', $t('Iglesia greco-católica búlgara', 'Bulgarian Greek Catholic Church'), $t('Bulgaria.', 'Bulgaria.')],
                ['croata-serbia', $t('Iglesia greco-católica de Croacia y Serbia', 'Greek Catholic Church of Croatia and Serbia'), $t('Eparquía de Križevci y de san Nicolás de Ruski Krstur.', 'Eparchies of Križevci and Saint Nicholas of Ruski Krstur.')],
                ['griega', $t('Iglesia greco-católica helénica', 'Greek Byzantine Catholic Church'), $t('Grecia y Turquía.', 'Greece and Turkey.')],
                ['macedonia', $t('Iglesia greco-católica macedonia', 'Macedonian Greek Catholic Church'), $t('Macedonia del Norte.', 'North Macedonia.')],
                ['rusa', $t('Iglesia greco-católica rusa', 'Russian Greek Catholic Church'), $t('Comunidades dispersas, sin jerarquía propia hoy.', 'Scattered communities, today without its own hierarchy.')],
                ['albanesa', $t('Iglesia greco-católica albanesa', 'Albanian Greek Catholic Church'), $t('Albania.', 'Albania.')],
            ],
        ];

        $position = 0;
        foreach ($churches as $tradition => $items) {
            foreach ($items as [$slug, $name, $summary]) {
                ChurchEntity::withTrashed()->updateOrCreate(['slug' => 'iglesia-'.$slug], [
                    'category' => ChurchCategory::Church,
                    'tradition' => $tradition,
                    'name' => $name,
                    'summary' => $summary,
                    'position' => ++$position,
                    'is_published' => true,
                ]);
            }
        }

        $orders = [
            ['benedictinos', $t('Orden de San Benito (benedictinos)', 'Order of Saint Benedict (Benedictines)'), '529', $t('«Ora et labora». La Regla de san Benito dio forma al monacato de Occidente.', '“Ora et labora”. The Rule of Saint Benedict shaped Western monasticism.')],
            ['franciscanos', $t('Orden de Frailes Menores (franciscanos)', 'Order of Friars Minor (Franciscans)'), '1209', $t('San Francisco de Asís: pobreza, fraternidad y alegría del Evangelio.', 'Saint Francis of Assisi: poverty, fraternity and the joy of the Gospel.')],
            ['dominicos', $t('Orden de Predicadores (dominicos)', 'Order of Preachers (Dominicans)'), '1216', $t('Santo Domingo de Guzmán: estudio y predicación de la verdad.', 'Saint Dominic: study and preaching of the truth.')],
            ['carmelitas', $t('Orden del Carmen (carmelitas)', 'Carmelite Order'), 's. XII', $t('Oración contemplativa; santa Teresa de Jesús y san Juan de la Cruz la reformaron.', 'Contemplative prayer; reformed by Saint Teresa of Ávila and Saint John of the Cross.')],
            ['jesuitas', $t('Compañía de Jesús (jesuitas)', 'Society of Jesus (Jesuits)'), '1540', $t('San Ignacio de Loyola: Ejercicios Espirituales, misión y educación.', 'Saint Ignatius of Loyola: Spiritual Exercises, mission and education.')],
            ['salesianos', $t('Salesianos de Don Bosco', 'Salesians of Don Bosco'), '1859', $t('San Juan Bosco: educación de los jóvenes con razón, religión y cariño.', 'Saint John Bosco: educating the young with reason, religion and loving kindness.')],
            ['misioneras-caridad', $t('Misioneras de la Caridad', 'Missionaries of Charity'), '1950', $t('Santa Teresa de Calcuta: servir a Cristo en los más pobres de los pobres.', 'Saint Teresa of Calcutta: serving Christ in the poorest of the poor.')],
        ];

        foreach ($orders as $index => [$slug, $name, $founded, $summary]) {
            ChurchEntity::withTrashed()->updateOrCreate(['slug' => 'orden-'.$slug], [
                'category' => ChurchCategory::Order,
                'tradition' => null,
                'name' => $name,
                'summary' => $summary,
                'founded' => $founded,
                'position' => 100 + $index,
                'is_published' => true,
            ]);
        }

        $movements = [
            ['schoenstatt', $t('Movimiento de Schoenstatt', 'Schoenstatt Movement'), '1914', $t('Alianza de amor con María; P. José Kentenich.', 'Covenant of love with Mary; Fr Joseph Kentenich.')],
            ['opus-dei', $t('Opus Dei', 'Opus Dei'), '1928', $t('San Josemaría Escrivá: santificarse en el trabajo y la vida ordinaria.', 'Saint Josemaría Escrivá: holiness in work and ordinary life.')],
            ['focolares', $t('Movimiento de los Focolares', 'Focolare Movement'), '1943', $t('Chiara Lubich: la unidad, «que todos sean uno».', 'Chiara Lubich: unity, “that all may be one”.')],
            ['comunion-y-liberacion', $t('Comunión y Liberación', 'Communion and Liberation'), '1954', $t('Mons. Luigi Giussani: la fe como encuentro que abarca toda la vida.', 'Mgr Luigi Giussani: faith as an encounter embracing all of life.')],
            ['camino-neocatecumenal', $t('Camino Neocatecumenal', 'Neocatechumenal Way'), '1964', $t('Kiko Argüello y Carmen Hernández: itinerario de iniciación cristiana en comunidades.', 'Kiko Argüello and Carmen Hernández: a path of Christian initiation in communities.')],
            ['renovacion-carismatica', $t('Renovación Carismática Católica', 'Catholic Charismatic Renewal'), '1967', $t('Oración de alabanza y apertura a los dones del Espíritu Santo.', 'Prayer of praise and openness to the gifts of the Holy Spirit.')],
            ['sant-egidio', $t('Comunidad de Sant\'Egidio', 'Community of Sant\'Egidio'), '1968', $t('Oración, los pobres y la paz.', 'Prayer, the poor and peace.')],
        ];

        foreach ($movements as $index => [$slug, $name, $founded, $summary]) {
            ChurchEntity::withTrashed()->updateOrCreate(['slug' => 'movimiento-'.$slug], [
                'category' => ChurchCategory::Movement,
                'tradition' => null,
                'name' => $name,
                'summary' => $summary,
                'founded' => $founded,
                'position' => 200 + $index,
                'is_published' => true,
            ]);
        }
    }

    private function popes(): void
    {
        $t = self::t(...);

        $popes = [
            ['leon-xiii', $t('León XIII', 'Leo XIII'), 'Vincenzo Gioacchino Pecci', 1878, 1903, $t('El papa de la cuestión social y del renacer del estudio de santo Tomás.', 'The pope of the social question and of the revival of the study of Saint Thomas.'), [
                ['aeterni-patris', DocumentKind::Encyclical, 1879, $t('Aeterni Patris', 'Aeterni Patris'), $t('La filosofía cristiana y santo Tomás de Aquino', 'Christian philosophy and Saint Thomas Aquinas'), $t('<p>Invita a renovar el estudio de la filosofía a la luz de santo Tomás, mostrando que fe y razón se ayudan mutuamente.</p>', '<p>Calls for a renewal of philosophy in the light of Saint Thomas, showing that faith and reason help each other.</p>'), null, '159'],
                ['rerum-novarum', DocumentKind::Encyclical, 1891, $t('Rerum novarum', 'Rerum novarum'), $t('La condición de los obreros', 'The condition of workers'), $t('<p>Primera gran encíclica social: defiende la dignidad del trabajador, el salario justo, el derecho de asociación y la propiedad privada con función social. Inicia la Doctrina Social de la Iglesia.</p>', '<p>The first great social encyclical: it defends the dignity of the worker, a just wage, the right of association and private property with a social function. It opens the Social Doctrine of the Church.</p>'), null, '2419-2425'],
            ]],
            ['juan-xxiii', $t('San Juan XXIII', 'Saint John XXIII'), 'Angelo Giuseppe Roncalli', 1958, 1963, $t('El «papa bueno», que convocó el Concilio Vaticano II.', 'The “good pope”, who convoked the Second Vatican Council.'), [
                ['humanae-salutis', DocumentKind::Constitution, 1961, $t('Humanae salutis', 'Humanae salutis'), $t('Convocatoria del Concilio Vaticano II', 'Convocation of the Second Vatican Council'), $t('<p>Constitución apostólica con la que convoca el Concilio Vaticano II, para que la Iglesia anuncie el Evangelio al mundo moderno.</p>', '<p>Apostolic constitution convoking the Second Vatican Council, so that the Church might proclaim the Gospel to the modern world.</p>'), null, null],
                ['pacem-in-terris', DocumentKind::Encyclical, 1963, $t('Pacem in terris', 'Pacem in terris'), $t('La paz entre todos los pueblos', 'Peace among all peoples'), $t('<p>Dirigida también a «todos los hombres de buena voluntad»: la paz se funda en la verdad, la justicia, el amor y la libertad, y en el respeto de los derechos y deberes de la persona.</p>', '<p>Addressed also to “all men of good will”: peace rests on truth, justice, love and freedom, and on respect for the rights and duties of the person.</p>'), null, '2304-2306'],
            ]],
            ['pablo-vi', $t('San Pablo VI', 'Saint Paul VI'), 'Giovanni Battista Montini', 1963, 1978, $t('Llevó a término el Concilio y lo aplicó con paciencia.', 'He brought the Council to completion and patiently implemented it.'), [
                ['dei-verbum', DocumentKind::Constitution, 1965, $t('Dei Verbum', 'Dei Verbum'), $t('La divina Revelación (Concilio Vaticano II)', 'Divine Revelation (Second Vatican Council)'), $t('<p>Constitución dogmática del Concilio, promulgada por Pablo VI: Escritura, Tradición y Magisterio están unidos de tal modo que ninguno se sostiene sin los otros.</p>', '<p>Dogmatic constitution of the Council, promulgated by Paul VI: Scripture, Tradition and Magisterium are so linked that none stands without the others.</p>'), null, '74-95'],
                ['humanae-vitae', DocumentKind::Encyclical, 1968, $t('Humanae vitae', 'Humanae vitae'), $t('La transmisión de la vida humana', 'The transmission of human life'), $t('<p>Sobre el amor conyugal y la paternidad responsable: la unión inseparable de los significados unitivo y procreador del acto conyugal.</p>', '<p>On married love and responsible parenthood: the inseparable union of the unitive and procreative meanings of the conjugal act.</p>'), null, '2366-2370'],
                ['evangelii-nuntiandi', DocumentKind::Exhortation, 1975, $t('Evangelii nuntiandi', 'Evangelii nuntiandi'), $t('La evangelización en el mundo contemporáneo', 'Evangelisation in the modern world'), $t('<p>La Iglesia existe para evangelizar; el testimonio de vida es el primer medio de evangelización.</p>', '<p>The Church exists in order to evangelise; the witness of life is the first means of evangelisation.</p>'), null, '849-856'],
            ]],
            ['juan-pablo-ii', $t('San Juan Pablo II', 'Saint John Paul II'), 'Karol Józef Wojtyła', 1978, 2005, $t('«¡No tengáis miedo! ¡Abrid las puertas a Cristo!» Promulgó el Catecismo de la Iglesia Católica.', '“Be not afraid! Open the doors to Christ!” He promulgated the Catechism of the Catholic Church.'), [
                ['redemptor-hominis', DocumentKind::Encyclical, 1979, $t('Redemptor hominis', 'Redemptor hominis'), $t('Cristo, Redentor del hombre', 'Christ, Redeemer of man'), $t('<p>Su primera encíclica: el hombre solo se comprende plenamente a la luz de Cristo.</p>', '<p>His first encyclical: man is fully understood only in the light of Christ.</p>'), $t('El Redentor del hombre, Jesucristo, es el centro del cosmos y de la historia.', 'The Redeemer of man, Jesus Christ, is the centre of the universe and of history.'), '1701'],
                ['fidei-depositum', DocumentKind::Constitution, 1992, $t('Fidei depositum', 'Fidei depositum'), $t('Promulgación del Catecismo de la Iglesia Católica', 'Promulgation of the Catechism of the Catholic Church'), $t('<p>Presenta el Catecismo como «norma segura para la enseñanza de la fe», fruto del Concilio Vaticano II.</p>', '<p>Presents the Catechism as “a sure norm for teaching the faith”, a fruit of the Second Vatican Council.</p>'), null, '11-12'],
                ['veritatis-splendor', DocumentKind::Encyclical, 1993, $t('Veritatis splendor', 'Veritatis splendor'), $t('Fundamentos de la enseñanza moral', 'Foundations of moral teaching'), $t('<p>La libertad y la verdad no se oponen; hay actos intrínsecamente malos. Parte del diálogo de Jesús con el joven rico.</p>', '<p>Freedom and truth are not opposed; there are intrinsically evil acts. It starts from Jesus’ dialogue with the rich young man.</p>'), null, '1749-1761'],
                ['fides-et-ratio', DocumentKind::Encyclical, 1998, $t('Fides et ratio', 'Fides et ratio'), $t('Las relaciones entre fe y razón', 'The relationship between faith and reason'), $t('<p>Fe y razón no compiten: ambas buscan la verdad y se necesitan.</p>', '<p>Faith and reason do not compete: both seek the truth and need each other.</p>'), $t('La fe y la razón son como las dos alas con las cuales el espíritu humano se eleva hacia la contemplación de la verdad.', 'Faith and reason are like two wings on which the human spirit rises to the contemplation of truth.'), '159'],
            ]],
            ['benedicto-xvi', $t('Benedicto XVI', 'Benedict XVI'), 'Joseph Ratzinger', 2005, 2013, $t('Teólogo de la fe razonable y del amor de Dios.', 'Theologian of a reasonable faith and of the love of God.'), [
                ['deus-caritas-est', DocumentKind::Encyclical, 2005, $t('Deus caritas est', 'Deus caritas est'), $t('El amor cristiano', 'Christian love'), $t('<p>Eros y agapé, el amor de Dios y el amor al prójimo, y la caridad como tarea de la Iglesia.</p>', '<p>Eros and agape, love of God and love of neighbour, and charity as a task of the Church.</p>'), $t('No se comienza a ser cristiano por una decisión ética o una gran idea, sino por el encuentro con un acontecimiento, con una Persona.', 'Being Christian is not the result of an ethical choice or a lofty idea, but the encounter with an event, a person.'), '1822-1829'],
                ['spe-salvi', DocumentKind::Encyclical, 2007, $t('Spe salvi', 'Spe salvi'), $t('La esperanza cristiana', 'Christian hope'), $t('<p>«En esperanza fuimos salvados» (Rm 8,24): la esperanza que no defrauda es Dios mismo.</p>', '<p>“In hope we were saved” (Rom 8:24): the hope that does not disappoint is God himself.</p>'), null, '1817-1821'],
                ['verbum-domini', DocumentKind::Exhortation, 2010, $t('Verbum Domini', 'Verbum Domini'), $t('La Palabra de Dios en la vida y misión de la Iglesia', 'The Word of God in the life and mission of the Church'), $t('<p>Fruto del Sínodo sobre la Palabra de Dios: anima la lectio divina y la lectura orante de la Escritura.</p>', '<p>Fruit of the Synod on the Word of God: it encourages lectio divina and the prayerful reading of Scripture.</p>'), null, '2653-2654'],
            ]],
            ['francisco', $t('Francisco', 'Francis'), 'Jorge Mario Bergoglio', 2013, 2025, $t('El primer papa americano: misericordia, alegría del Evangelio y cuidado de la casa común.', 'The first pope from the Americas: mercy, the joy of the Gospel and care for our common home.'), [
                ['evangelii-gaudium', DocumentKind::Exhortation, 2013, $t('Evangelii gaudium', 'Evangelii gaudium'), $t('El anuncio del Evangelio en el mundo actual', 'The proclamation of the Gospel in today’s world'), $t('<p>Una Iglesia «en salida», misionera, que anuncia con alegría el amor salvador de Dios.</p>', '<p>A Church that “goes forth”, missionary, joyfully proclaiming God’s saving love.</p>'), $t('La alegría del Evangelio llena el corazón y la vida entera de los que se encuentran con Jesús.', 'The joy of the Gospel fills the hearts and lives of all who encounter Jesus.'), '849-856'],
                ['laudato-si', DocumentKind::Encyclical, 2015, $t('Laudato si\'', 'Laudato si\''), $t('El cuidado de la casa común', 'Care for our common home'), $t('<p>Ecología integral: todo está conectado; el clamor de la tierra y el clamor de los pobres.</p>', '<p>Integral ecology: everything is connected; the cry of the earth and the cry of the poor.</p>'), null, '2415-2418'],
                ['fratelli-tutti', DocumentKind::Encyclical, 2020, $t('Fratelli tutti', 'Fratelli tutti'), $t('La fraternidad y la amistad social', 'Fraternity and social friendship'), $t('<p>A partir de la parábola del buen samaritano, propone una fraternidad abierta a todos.</p>', '<p>Starting from the parable of the Good Samaritan, it proposes a fraternity open to all.</p>'), null, '1939-1942'],
                ['dilexit-nos', DocumentKind::Encyclical, 2024, $t('Dilexit nos', 'Dilexit nos'), $t('El amor humano y divino del Corazón de Jesús', 'The human and divine love of the Heart of Jesus'), $t('<p>Una invitación a volver al Corazón de Cristo como centro de la fe y fuente de la misión.</p>', '<p>An invitation to return to the Heart of Christ as the centre of faith and the source of mission.</p>'), null, '478'],
            ]],
            ['leon-xiv', $t('León XIV', 'Leo XIV'), 'Robert Francis Prevost', 2025, null, $t('Agustino, misionero en el Perú, elegido el 8 de mayo de 2025.', 'Augustinian, missionary in Peru, elected on 8 May 2025.'), [
                ['dilexi-te', DocumentKind::Exhortation, 2025, $t('Dilexi te', 'Dilexi te'), $t('El amor a los pobres', 'Love for the poor'), $t('<p>Su primera exhortación apostólica: el amor a los pobres pertenece al corazón del Evangelio.</p>', '<p>His first apostolic exhortation: love for the poor belongs to the heart of the Gospel.</p>'), null, '2443-2449'],
            ]],
        ];

        foreach ($popes as [$slug, $name, $birthName, $start, $end, $summary, $documents]) {
            $pope = Pope::withTrashed()->updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'birth_name' => $birthName,
                'start_year' => $start,
                'end_year' => $end,
                'summary' => $summary,
                'is_published' => true,
            ]);

            foreach ($documents as [$docSlug, $kind, $year, $title, $subject, $docSummary, $quote, $refs]) {
                PapalDocument::withTrashed()->updateOrCreate(['slug' => $docSlug], [
                    'pope_id' => $pope->id,
                    'kind' => $kind,
                    'year' => $year,
                    'title' => $title,
                    'subject' => $subject,
                    'summary' => $docSummary,
                    'quote' => $quote,
                    'catechism_refs' => $refs,
                    'is_published' => true,
                ]);
            }
        }
    }

    /**
     * Placeholders for the author's own timeline. They stay unpublished until written.
     */
    private function milestones(): void
    {
        if (Milestone::withTrashed()->exists()) {
            return;
        }

        $t = self::t(...);

        $milestones = [
            [$t('Infancia', 'Childhood'), $t('Mis primeros pasos en la fe', 'My first steps in faith')],
            [$t('Años evangélicos', 'Evangelical years'), $t('Lo que aprendí y lo que me dejó preguntas', 'What I learned and what left me with questions')],
            [$t('La noche', 'The night'), $t('Cuando perdí la fe y tuve miedo', 'When I lost my faith and was afraid')],
            [$t('El regreso', 'The return'), $t('Mi camino hacia la Iglesia católica', 'My path into the Catholic Church')],
            [$t('Hoy', 'Today'), $t('Lo que Dios me sigue enseñando', 'What God keeps teaching me')],
        ];

        foreach ($milestones as $index => [$period, $title]) {
            Milestone::query()->create([
                'period' => $period['es'],
                'title' => $title,
                'body' => $t('Escribe aquí este momento de tu camino (Panel → Diario y estudio → Hitos).', 'Write this moment of your path here (Panel → Journal & study → Milestones).'),
                'position' => $index + 1,
                'is_published' => false,
            ]);
        }
    }
}
