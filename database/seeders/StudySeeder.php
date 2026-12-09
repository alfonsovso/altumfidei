<?php

namespace Database\Seeders;

use App\Enums\PrayerCategory;
use App\Enums\ResourceKind;
use App\Models\ConscienceQuestion;
use App\Models\GlossaryTerm;
use App\Models\LearningResource;
use App\Models\Prayer;
use App\Models\Question;
use App\Models\Reflection;
use App\Models\Saint;
use Illuminate\Database\Seeder;

/**
 * Starter content for the journal and the study library. Idempotent: records are matched by
 * slug (or by text for resources and examination questions), so nothing edited in Filament
 * is ever overwritten.
 */
class StudySeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSaintFeasts();
        $this->seedPrayers();
        $this->seedGlossary();
        $this->seedQuestions();
        $this->seedResources();
        $this->seedExamination();
        $this->seedExampleReflection();
    }

    /**
     * Month and day of the feasts of the example saints (for the "saint of the day").
     */
    private function seedSaintFeasts(): void
    {
        $feasts = [
            'san-agustin' => [8, 28],
            'santa-teresa-de-calcuta' => [9, 5],
            'san-juan-pablo-ii' => [10, 22],
            'san-francisco-de-asis' => [10, 4],
        ];

        foreach ($feasts as $slug => [$month, $day]) {
            Saint::query()->where('slug', $slug)->whereNull('feast_month')
                ->update(['feast_month' => $month, 'feast_day_number' => $day]);
        }
    }

    private function seedPrayers(): void
    {
        $prayers = [
            [
                'slug' => 'padre-nuestro',
                'category' => PrayerCategory::Essential,
                'title' => ['es' => 'Padre nuestro', 'en' => 'Our Father'],
                'text' => [
                    'es' => "Padre nuestro, que estás en el cielo,\nsantificado sea tu Nombre;\nvenga a nosotros tu reino;\nhágase tu voluntad\nen la tierra como en el cielo.\nDanos hoy nuestro pan de cada día;\nperdona nuestras ofensas,\ncomo también nosotros perdonamos\na los que nos ofenden;\nno nos dejes caer en la tentación,\ny líbranos del mal. Amén.",
                    'en' => "Our Father, who art in heaven,\nhallowed be thy name;\nthy kingdom come,\nthy will be done\non earth as it is in heaven.\nGive us this day our daily bread,\nand forgive us our trespasses,\nas we forgive those who trespass against us;\nand lead us not into temptation,\nbut deliver us from evil. Amen.",
                ],
                'latin_text' => "Pater noster, qui es in caelis,\nsanctificetur nomen tuum.\nAdveniat regnum tuum.\nFiat voluntas tua,\nsicut in caelo et in terra.\nPanem nostrum quotidianum da nobis hodie,\net dimitte nobis debita nostra,\nsicut et nos dimittimus debitoribus nostris.\nEt ne nos inducas in tentationem,\nsed libera nos a malo. Amen.",
                'note' => ['es' => 'La oración que Jesús enseñó a sus discípulos (Mt 6, 9-13). El Catecismo la comenta en los números 2759-2865.', 'en' => 'The prayer Jesus taught his disciples (Mt 6:9-13). The Catechism comments on it in paragraphs 2759-2865.'],
            ],
            [
                'slug' => 'ave-maria',
                'category' => PrayerCategory::Essential,
                'title' => ['es' => 'Ave María', 'en' => 'Hail Mary'],
                'text' => [
                    'es' => "Dios te salve, María, llena eres de gracia,\nel Señor es contigo.\nBendita tú eres entre todas las mujeres,\ny bendito es el fruto de tu vientre, Jesús.\nSanta María, Madre de Dios,\nruega por nosotros, pecadores,\nahora y en la hora de nuestra muerte. Amén.",
                    'en' => "Hail Mary, full of grace,\nthe Lord is with thee.\nBlessed art thou among women,\nand blessed is the fruit of thy womb, Jesus.\nHoly Mary, Mother of God,\npray for us sinners,\nnow and at the hour of our death. Amen.",
                ],
                'latin_text' => "Ave Maria, gratia plena,\nDominus tecum.\nBenedicta tu in mulieribus,\net benedictus fructus ventris tui, Iesus.\nSancta Maria, Mater Dei,\nora pro nobis peccatoribus,\nnunc et in hora mortis nostrae. Amen.",
            ],
            [
                'slug' => 'gloria',
                'category' => PrayerCategory::Essential,
                'title' => ['es' => 'Gloria', 'en' => 'Glory Be'],
                'text' => [
                    'es' => "Gloria al Padre, y al Hijo, y al Espíritu Santo.\nComo era en el principio, ahora y siempre,\npor los siglos de los siglos. Amén.",
                    'en' => "Glory be to the Father, and to the Son, and to the Holy Spirit,\nas it was in the beginning, is now, and ever shall be,\nworld without end. Amen.",
                ],
                'latin_text' => "Gloria Patri, et Filio, et Spiritui Sancto.\nSicut erat in principio, et nunc, et semper,\net in saecula saeculorum. Amen.",
            ],
            [
                'slug' => 'credo-de-los-apostoles',
                'category' => PrayerCategory::Essential,
                'title' => ['es' => 'Credo de los Apóstoles', 'en' => 'Apostles’ Creed'],
                'text' => [
                    'es' => "Creo en Dios, Padre todopoderoso,\nCreador del cielo y de la tierra.\nCreo en Jesucristo, su único Hijo, nuestro Señor,\nque fue concebido por obra y gracia del Espíritu Santo,\nnació de Santa María Virgen,\npadeció bajo el poder de Poncio Pilato,\nfue crucificado, muerto y sepultado,\ndescendió a los infiernos,\nal tercer día resucitó de entre los muertos,\nsubió a los cielos\ny está sentado a la derecha de Dios, Padre todopoderoso.\nDesde allí ha de venir a juzgar a vivos y muertos.\nCreo en el Espíritu Santo,\nla santa Iglesia católica,\nla comunión de los santos,\nel perdón de los pecados,\nla resurrección de la carne\ny la vida eterna. Amén.",
                    'en' => "I believe in God, the Father almighty,\nCreator of heaven and earth,\nand in Jesus Christ, his only Son, our Lord,\nwho was conceived by the Holy Spirit,\nborn of the Virgin Mary,\nsuffered under Pontius Pilate,\nwas crucified, died and was buried;\nhe descended into hell;\non the third day he rose again from the dead;\nhe ascended into heaven,\nand is seated at the right hand of God the Father almighty;\nfrom there he will come to judge the living and the dead.\nI believe in the Holy Spirit,\nthe holy catholic Church,\nthe communion of saints,\nthe forgiveness of sins,\nthe resurrection of the body,\nand life everlasting. Amen.",
                ],
                'latin_text' => "Credo in Deum Patrem omnipotentem,\nCreatorem caeli et terrae.\nEt in Iesum Christum, Filium eius unicum, Dominum nostrum,\nqui conceptus est de Spiritu Sancto,\nnatus ex Maria Virgine,\npassus sub Pontio Pilato,\ncrucifixus, mortuus, et sepultus,\ndescendit ad inferos,\ntertia die resurrexit a mortuis,\nascendit ad caelos,\nsedet ad dexteram Dei Patris omnipotentis,\ninde venturus est iudicare vivos et mortuos.\nCredo in Spiritum Sanctum,\nsanctam Ecclesiam catholicam,\nsanctorum communionem,\nremissionem peccatorum,\ncarnis resurrectionem,\nvitam aeternam. Amen.",
                'note' => ['es' => 'El Catecismo está construido sobre este Credo: su primera parte lo explica artículo por artículo.', 'en' => 'The Catechism is built on this Creed: its first part explains it article by article.'],
            ],
            [
                'slug' => 'salve',
                'category' => PrayerCategory::Marian,
                'title' => ['es' => 'Salve', 'en' => 'Hail, Holy Queen'],
                'text' => [
                    'es' => "Dios te salve, Reina y Madre de misericordia,\nvida, dulzura y esperanza nuestra; Dios te salve.\nA ti llamamos los desterrados hijos de Eva;\na ti suspiramos, gimiendo y llorando,\nen este valle de lágrimas.\nEa, pues, Señora, abogada nuestra,\nvuelve a nosotros esos tus ojos misericordiosos;\ny después de este destierro muéstranos a Jesús,\nfruto bendito de tu vientre.\n¡Oh clementísima, oh piadosa, oh dulce Virgen María!\nRuega por nosotros, santa Madre de Dios,\npara que seamos dignos de alcanzar\nlas promesas de nuestro Señor Jesucristo. Amén.",
                    'en' => "Hail, holy Queen, Mother of mercy,\nour life, our sweetness and our hope.\nTo thee do we cry, poor banished children of Eve;\nto thee do we send up our sighs,\nmourning and weeping in this valley of tears.\nTurn then, most gracious advocate,\nthine eyes of mercy toward us;\nand after this our exile,\nshow unto us the blessed fruit of thy womb, Jesus.\nO clement, O loving, O sweet Virgin Mary.\nPray for us, O holy Mother of God,\nthat we may be made worthy of the promises of Christ. Amen.",
                ],
                'latin_text' => "Salve, Regina, Mater misericordiae,\nvita, dulcedo, et spes nostra, salve.\nAd te clamamus exsules filii Hevae,\nad te suspiramus, gementes et flentes\nin hac lacrimarum valle.\nEia, ergo, advocata nostra,\nillos tuos misericordes oculos ad nos converte;\net Iesum, benedictum fructum ventris tui,\nnobis post hoc exsilium ostende.\nO clemens, O pia, O dulcis Virgo Maria.",
            ],
            [
                'slug' => 'ven-espiritu-santo',
                'category' => PrayerCategory::Daily,
                'title' => ['es' => 'Ven, Espíritu Santo', 'en' => 'Come, Holy Spirit'],
                'text' => [
                    'es' => "Ven, Espíritu Santo,\nllena los corazones de tus fieles\ny enciende en ellos el fuego de tu amor.\nV. Envía tu Espíritu y serán creados.\nR. Y renovarás la faz de la tierra.",
                    'en' => "Come, Holy Spirit,\nfill the hearts of your faithful\nand kindle in them the fire of your love.\nV. Send forth your Spirit and they shall be created.\nR. And you shall renew the face of the earth.",
                ],
                'latin_text' => "Veni, Sancte Spiritus,\nreple tuorum corda fidelium,\net tui amoris in eis ignem accende.\nV. Emitte Spiritum tuum et creabuntur.\nR. Et renovabis faciem terrae.",
                'note' => ['es' => 'Una buena oración para rezar antes de estudiar el Catecismo.', 'en' => 'A good prayer before studying the Catechism.'],
            ],
            [
                'slug' => 'alma-de-cristo',
                'category' => PrayerCategory::Eucharistic,
                'title' => ['es' => 'Alma de Cristo', 'en' => 'Soul of Christ'],
                'text' => [
                    'es' => "Alma de Cristo, santifícame.\nCuerpo de Cristo, sálvame.\nSangre de Cristo, embriágame.\nAgua del costado de Cristo, lávame.\nPasión de Cristo, confórtame.\n¡Oh buen Jesús, óyeme!\nDentro de tus llagas, escóndeme.\nNo permitas que me aparte de ti.\nDel maligno enemigo, defiéndeme.\nEn la hora de mi muerte, llámame\ny mándame ir a ti,\npara que con tus santos te alabe\npor los siglos de los siglos. Amén.",
                    'en' => "Soul of Christ, sanctify me.\nBody of Christ, save me.\nBlood of Christ, inebriate me.\nWater from the side of Christ, wash me.\nPassion of Christ, strengthen me.\nO good Jesus, hear me.\nWithin thy wounds hide me.\nSuffer me not to be separated from thee.\nFrom the malicious enemy defend me.\nIn the hour of my death call me\nand bid me come to thee,\nthat with thy saints I may praise thee\nfor ever and ever. Amen.",
                ],
                'latin_text' => "Anima Christi, sanctifica me.\nCorpus Christi, salva me.\nSanguis Christi, inebria me.\nAqua lateris Christi, lava me.\nPassio Christi, conforta me.\nO bone Iesu, exaudi me.\nIntra tua vulnera absconde me.\nNe permittas me separari a te.\nAb hoste maligno defende me.\nIn hora mortis meae voca me.\nEt iube me venire ad te,\nut cum Sanctis tuis laudem te\nin saecula saeculorum. Amen.",
                'note' => ['es' => 'Tradicionalmente se reza después de comulgar.', 'en' => 'Traditionally prayed after receiving Holy Communion.'],
            ],
            [
                'slug' => 'angel-de-la-guarda',
                'category' => PrayerCategory::Saints,
                'title' => ['es' => 'Ángel de la guarda', 'en' => 'Guardian Angel Prayer'],
                'text' => [
                    'es' => "Ángel de la guarda, dulce compañía,\nno me desampares ni de noche ni de día,\nhasta que me pongas en paz y alegría\ncon todos los santos, Jesús, José y María.",
                    'en' => "Angel of God, my guardian dear,\nto whom God’s love commits me here,\never this day be at my side,\nto light and guard, to rule and guide. Amen.",
                ],
                'latin_text' => "Angele Dei,\nqui custos es mei,\nme, tibi commissum pietate superna,\nillumina, custodi,\nrege et guberna. Amen.",
                'note' => ['es' => 'La versión española tradicional no es una traducción literal del latín.', 'en' => 'The traditional English version is a rhymed paraphrase of the Latin.'],
            ],
            [
                'slug' => 'san-miguel-arcangel',
                'category' => PrayerCategory::Saints,
                'title' => ['es' => 'Oración a san Miguel Arcángel', 'en' => 'Prayer to Saint Michael the Archangel'],
                'text' => [
                    'es' => 'San Miguel Arcángel, defiéndenos en la lucha. Sé nuestro amparo contra la perversidad y asechanzas del demonio. Reprímale Dios, pedimos suplicantes, y tú, Príncipe de la milicia celestial, arroja al infierno con el divino poder a Satanás y a los otros espíritus malignos que andan dispersos por el mundo para la perdición de las almas. Amén.',
                    'en' => 'Saint Michael the Archangel, defend us in battle. Be our protection against the wickedness and snares of the devil. May God rebuke him, we humbly pray; and do thou, O Prince of the heavenly host, by the power of God, cast into hell Satan and all the evil spirits who prowl about the world seeking the ruin of souls. Amen.',
                ],
                'latin_text' => 'Sancte Michael Archangele, defende nos in proelio; contra nequitiam et insidias diaboli esto praesidium. Imperet illi Deus, supplices deprecamur: tuque, Princeps militiae caelestis, Satanam aliosque spiritus malignos, qui ad perditionem animarum pervagantur in mundo, divina virtute in infernum detrude. Amen.',
                'note' => ['es' => 'Compuesta por el papa León XIII a finales del siglo XIX.', 'en' => 'Composed by Pope Leo XIII at the end of the 19th century.'],
            ],
        ];

        foreach ($prayers as $position => $data) {
            Prayer::withTrashed()->firstOrCreate(['slug' => $data['slug']], [...$data, 'position' => $position + 1, 'is_published' => true]);
        }
    }

    private function seedGlossary(): void
    {
        $terms = [
            ['fe', 'Fe', 'Faith', 'Respuesta personal del hombre a Dios que se revela: adhesión de la inteligencia y la voluntad a todo lo que Dios ha dicho.', 'Man’s personal response to God who reveals himself: the assent of mind and will to everything God has said.', [142, 143, 150]],
            ['revelacion', 'Revelación', 'Revelation', 'Acción por la que Dios se da a conocer a sí mismo y su plan de salvación, culminada en Jesucristo.', 'The act by which God makes himself and his plan of salvation known, fulfilled in Jesus Christ.', [50, 51, 52, 53]],
            ['tradicion', 'Tradición', 'Tradition', 'Transmisión viva del Evangelio, por obra del Espíritu Santo, que la Iglesia recibe de los Apóstoles junto con la Sagrada Escritura.', 'The living transmission of the Gospel, by the Holy Spirit, received by the Church from the Apostles together with Sacred Scripture.', [78, 80, 81, 82, 83]],
            ['magisterio', 'Magisterio', 'Magisterium', 'Oficio de enseñar de la Iglesia, confiado a los obispos en comunión con el Papa, para interpretar auténticamente la Palabra de Dios.', 'The teaching office of the Church, entrusted to the bishops in communion with the Pope, to interpret the Word of God authentically.', [85, 86, 87]],
            ['trinidad', 'Trinidad', 'Trinity', 'Misterio central de la fe: un solo Dios en tres Personas distintas, Padre, Hijo y Espíritu Santo.', 'The central mystery of the faith: one God in three distinct Persons, Father, Son and Holy Spirit.', [232, 233, 234, 253]],
            ['encarnacion', 'Encarnación', 'Incarnation', 'El Hijo de Dios asumió una naturaleza humana para realizar en ella nuestra salvación: Jesús es verdadero Dios y verdadero hombre.', 'The Son of God assumed a human nature to accomplish our salvation in it: Jesus is true God and true man.', [461, 462, 463, 464]],
            ['gracia', 'Gracia', 'Grace', 'Favor, auxilio gratuito que Dios nos da para responder a su llamada y participar de su vida divina.', 'The free and undeserved help God gives us to respond to his call and share in his divine life.', [1996, 1997]],
            ['sacramento', 'Sacramento', 'Sacrament', 'Signo eficaz de la gracia, instituido por Cristo y confiado a la Iglesia, por el cual se nos da la vida divina.', 'An efficacious sign of grace, instituted by Christ and entrusted to the Church, by which divine life is given to us.', [1131]],
            ['eucaristia', 'Eucaristía', 'Eucharist', 'Sacramento del Cuerpo y la Sangre de Cristo; fuente y culmen de toda la vida cristiana.', 'The sacrament of the Body and Blood of Christ; the source and summit of the whole Christian life.', [1322, 1323, 1324]],
            ['transubstanciacion', 'Transubstanciación', 'Transubstantiation', 'Conversión de toda la sustancia del pan y del vino en la sustancia del Cuerpo y la Sangre de Cristo en la consagración.', 'The change of the whole substance of bread and wine into the substance of the Body and Blood of Christ at the consecration.', [1376]],
            ['pecado', 'Pecado', 'Sin', 'Falta contra la razón, la verdad y la conciencia recta; una ofensa a Dios que hiere la naturaleza del hombre y la solidaridad humana.', 'An offence against reason, truth and right conscience; an offence against God that wounds human nature and human solidarity.', [1849, 1850]],
            ['conciencia', 'Conciencia moral', 'Moral conscience', 'Juicio de la razón por el que la persona reconoce la cualidad moral de un acto que va a realizar o ha realizado.', 'A judgement of reason by which a person recognises the moral quality of an act they are going to perform or have performed.', [1776, 1777, 1778]],
            ['virtud', 'Virtud', 'Virtue', 'Disposición habitual y firme a hacer el bien.', 'A habitual and firm disposition to do the good.', [1803]],
            ['bienaventuranzas', 'Bienaventuranzas', 'Beatitudes', 'Promesas de Jesús en el Sermón de la Montaña que describen el rostro de Cristo y responden al deseo de felicidad del corazón humano.', 'Jesus’ promises in the Sermon on the Mount that depict the face of Christ and answer the human heart’s desire for happiness.', [1716, 1717, 1718]],
            ['iglesia', 'Iglesia', 'Church', 'Pueblo que Dios convoca y reúne de todos los confines de la tierra; Cuerpo de Cristo y templo del Espíritu Santo.', 'The people God gathers from the ends of the earth; the Body of Christ and temple of the Holy Spirit.', [751, 752]],
            ['oracion', 'Oración', 'Prayer', 'Elevación del alma a Dios o petición a Dios de bienes convenientes; relación viva y personal con Él.', 'The raising of one’s mind and heart to God or the requesting of good things from God; a living, personal relationship with him.', [2558, 2559]],
        ];

        foreach ($terms as [$slug, $es, $en, $defEs, $defEn, $refs]) {
            GlossaryTerm::withTrashed()->firstOrCreate(['slug' => $slug], [
                'term' => ['es' => $es, 'en' => $en],
                'definition' => ['es' => $defEs, 'en' => $defEn],
                'catechism_refs' => $refs,
            ]);
        }
    }

    private function seedQuestions(): void
    {
        $questions = [
            [
                'slug' => 'por-que-confesarse-con-un-sacerdote',
                'question' => ['es' => '¿Por qué confesarse con un sacerdote y no directamente con Dios?', 'en' => 'Why confess to a priest and not directly to God?'],
                'answer' => [
                    'es' => '<p>Solo Dios perdona los pecados, pero Cristo quiso que ese perdón llegara a través de la Iglesia: dio a los Apóstoles el poder de perdonar en su nombre (Jn 20, 22-23). En la confesión no hablo con un hombre en lugar de Dios, sino con Dios a través de un ministro que actúa en la persona de Cristo, y que además me reconcilia con la Iglesia, a la que también hiere el pecado.</p>',
                    'en' => '<p>Only God forgives sins, but Christ willed that forgiveness to reach us through the Church: he gave the Apostles the power to forgive in his name (Jn 20:22-23). In confession I do not speak to a man instead of God, but to God through a minister acting in the person of Christ, who also reconciles me with the Church, which sin also wounds.</p>',
                ],
                'catechism_refs' => [1441, 1442, 1461, 1462],
            ],
            [
                'slug' => 'adoramos-a-maria-y-a-los-santos',
                'question' => ['es' => '¿Los católicos adoran a María y a los santos?', 'en' => 'Do Catholics worship Mary and the saints?'],
                'answer' => [
                    'es' => '<p>No. La adoración se debe solo a Dios. A María y a los santos se les venera: se les honra como amigos de Dios y se les pide que intercedan por nosotros, como pedimos a un amigo que rece por nosotros. El honor que se da a una imagen se dirige a la persona que representa.</p>',
                    'en' => '<p>No. Worship is due to God alone. Mary and the saints are venerated: they are honoured as friends of God and asked to intercede for us, just as we ask a friend to pray for us. The honour given to an image is directed to the person it represents.</p>',
                ],
                'catechism_refs' => [971, 2132, 2683],
            ],
            [
                'slug' => 'biblia-y-tradicion',
                'question' => ['es' => '¿Qué relación hay entre la Biblia y la Tradición?', 'en' => 'How are the Bible and Tradition related?'],
                'answer' => [
                    'es' => '<p>Ambas brotan de la misma fuente: la Revelación de Dios en Cristo. La Sagrada Escritura es la Palabra de Dios puesta por escrito; la Tradición transmite esa misma Palabra de forma viva en la Iglesia. Por eso la Iglesia no saca su certeza solo de la Escritura, y ambas se reciben con el mismo respeto.</p>',
                    'en' => '<p>Both flow from the same source: God’s Revelation in Christ. Sacred Scripture is the Word of God put down in writing; Tradition hands on that same Word in a living way in the Church. That is why the Church does not draw her certainty from Scripture alone, and both are received with the same reverence.</p>',
                ],
                'catechism_refs' => [80, 81, 82],
            ],
            [
                'slug' => 'presencia-real-en-la-eucaristia',
                'question' => ['es' => '¿Jesús está realmente presente en la Eucaristía o es un símbolo?', 'en' => 'Is Jesus really present in the Eucharist or is it a symbol?'],
                'answer' => [
                    'es' => '<p>La Iglesia cree que en la Eucaristía Cristo está presente verdadera, real y sustancialmente: su Cuerpo y su Sangre, con su alma y su divinidad. Se apoya en las palabras de Jesús («esto es mi cuerpo») y en el discurso del pan de vida (Jn 6). Lo que parece pan y vino ya no lo es: es Cristo mismo.</p>',
                    'en' => '<p>The Church believes that in the Eucharist Christ is truly, really and substantially present: his Body and Blood, together with his soul and divinity. She relies on Jesus’ words (“this is my body”) and the Bread of Life discourse (Jn 6). What looks like bread and wine no longer is: it is Christ himself.</p>',
                ],
                'catechism_refs' => [1374, 1375, 1376],
            ],
            [
                'slug' => 'fe-y-ciencia',
                'question' => ['es' => '¿Se puede ser católico y aceptar la ciencia?', 'en' => 'Can one be Catholic and accept science?'],
                'answer' => [
                    'es' => '<p>Sí. Fe y razón vienen del mismo Dios, que no puede contradecirse. La investigación científica, hecha con honradez, nunca se opone realmente a la fe; al contrario, las preguntas de la ciencia sobre el origen del mundo invitan a admirar más al Creador.</p>',
                    'en' => '<p>Yes. Faith and reason come from the same God, who cannot contradict himself. Scientific research, carried out honestly, never truly conflicts with faith; on the contrary, science’s questions about the origin of the world invite us to admire the Creator all the more.</p>',
                ],
                'catechism_refs' => [159, 283],
            ],
            [
                'slug' => 'que-es-el-purgatorio',
                'question' => ['es' => '¿Qué es el purgatorio?', 'en' => 'What is purgatory?'],
                'answer' => [
                    'es' => '<p>Es la purificación final de quienes mueren en gracia de Dios pero aún no están del todo purificados. Ya tienen asegurada la salvación, y se preparan así para la alegría del cielo. Por eso la Iglesia reza por los difuntos.</p>',
                    'en' => '<p>It is the final purification of those who die in God’s grace but are not yet fully purified. Their salvation is already assured, and in this way they are prepared for the joy of heaven. That is why the Church prays for the dead.</p>',
                ],
                'catechism_refs' => [1030, 1031, 1032],
            ],
        ];

        foreach ($questions as $position => $data) {
            Question::withTrashed()->firstOrCreate(['slug' => $data['slug']], [...$data, 'position' => $position + 1, 'is_published' => true]);
        }
    }

    private function seedResources(): void
    {
        $resources = [
            [ResourceKind::Document, ['es' => 'Catecismo de la Iglesia Católica', 'en' => 'Catechism of the Catholic Church'], 'Santa Sede', 'https://www.vatican.va/archive/catechism_sp/index_sp.html', ['es' => 'El texto completo, en la web oficial del Vaticano. La base de todo este diario.', 'en' => 'The full text, on the official Vatican website. The basis of this whole journal.']],
            [ResourceKind::Document, ['es' => 'Compendio del Catecismo', 'en' => 'Compendium of the Catechism'], 'Santa Sede', 'https://www.vatican.va/archive/compendium_ccc/documents/archive_2005_compendium-ccc_sp.html', ['es' => 'El Catecismo resumido en 598 preguntas y respuestas.', 'en' => 'The Catechism summarised in 598 questions and answers.']],
            [ResourceKind::Document, ['es' => 'Dei Verbum', 'en' => 'Dei Verbum'], 'Concilio Vaticano II', 'https://www.vatican.va/archive/hist_councils/ii_vatican_council/documents/vat-ii_const_19651118_dei-verbum_sp.html', ['es' => 'Constitución sobre la divina Revelación: Escritura, Tradición y Magisterio.', 'en' => 'Constitution on divine Revelation: Scripture, Tradition and Magisterium.']],
            [ResourceKind::Book, ['es' => 'YOUCAT', 'en' => 'YOUCAT'], null, 'https://www.youcat.org', ['es' => 'El catecismo para jóvenes, con preguntas y respuestas breves.', 'en' => 'The youth catechism, with short questions and answers.']],
            [ResourceKind::Book, ['es' => 'Confesiones', 'en' => 'Confessions'], 'San Agustín', null, ['es' => 'La historia de una conversión contada a Dios. Un clásico para cualquier buscador.', 'en' => 'The story of a conversion told to God. A classic for every seeker.']],
            [ResourceKind::Website, ['es' => 'Vatican News', 'en' => 'Vatican News'], null, 'https://www.vaticannews.va', ['es' => 'Noticias de la Iglesia y el Evangelio de cada día.', 'en' => 'Church news and the Gospel of the day.']],
        ];

        foreach ($resources as $position => [$kind, $title, $author, $url, $description]) {
            if (LearningResource::withTrashed()->where('title->es', $title['es'])->exists()) {
                continue;
            }

            LearningResource::query()->create([
                'kind' => $kind,
                'title' => $title,
                'author' => $author,
                'url' => $url,
                'description' => $description,
                'position' => $position + 1,
                'is_published' => true,
            ]);
        }
    }

    private function seedExamination(): void
    {
        if (ConscienceQuestion::withTrashed()->exists()) {
            return;
        }

        $questions = [
            1 => [
                ['¿Dedico tiempo a la oración cada día?', 'Do I make time for prayer every day?'],
                ['¿He puesto mi confianza en supersticiones, horóscopos o cosas que ocupan el lugar de Dios?', 'Have I put my trust in superstitions, horoscopes or things that take the place of God?'],
                ['¿Busco conocer mejor mi fe?', 'Do I seek to know my faith better?'],
            ],
            2 => [
                ['¿He usado el nombre de Dios, de Jesús, de la Virgen o de los santos sin respeto?', 'Have I used the name of God, Jesus, Our Lady or the saints without respect?'],
                ['¿He cumplido las promesas y los juramentos que hice?', 'Have I kept the promises and oaths I made?'],
            ],
            3 => [
                ['¿He faltado a Misa el domingo o en las fiestas de precepto sin un motivo grave?', 'Have I missed Mass on Sunday or holy days of obligation without a serious reason?'],
                ['¿Dedico el domingo al descanso, a Dios y a la familia?', 'Do I devote Sunday to rest, to God and to my family?'],
            ],
            4 => [
                ['¿Honro y ayudo a mis padres y a mi familia?', 'Do I honour and help my parents and my family?'],
                ['¿Cumplo con mis responsabilidades en casa, en el estudio y en el trabajo?', 'Do I fulfil my responsibilities at home, at school and at work?'],
            ],
            5 => [
                ['¿He guardado rencor o me he negado a perdonar?', 'Have I held a grudge or refused to forgive?'],
                ['¿He cuidado mi salud y mi vida, y respetado la de los demás?', 'Have I taken care of my health and life, and respected those of others?'],
                ['¿He herido a alguien con palabras o con mi indiferencia?', 'Have I hurt anyone with my words or my indifference?'],
            ],
            6 => [
                ['¿Vivo la pureza en mis actos y en mis relaciones?', 'Do I live purity in my actions and relationships?'],
                ['¿Respeto mi cuerpo y el de los demás como templo del Espíritu Santo?', 'Do I respect my body and others’ as a temple of the Holy Spirit?'],
            ],
            7 => [
                ['¿He tomado algo que no es mío o no he devuelto lo prestado?', 'Have I taken something that is not mine or failed to return what I borrowed?'],
                ['¿Comparto lo que tengo con quienes lo necesitan?', 'Do I share what I have with those in need?'],
            ],
            8 => [
                ['¿He mentido, exagerado o hablado mal de alguien?', 'Have I lied, exaggerated or spoken badly of someone?'],
                ['¿He revelado secretos o juzgado a otros sin motivo?', 'Have I revealed secrets or judged others without reason?'],
            ],
            9 => [
                ['¿He consentido pensamientos o deseos impuros?', 'Have I consented to impure thoughts or desires?'],
                ['¿Cuido lo que veo y consumo en internet y en los medios?', 'Do I take care of what I watch and consume online and in the media?'],
            ],
            10 => [
                ['¿Tengo envidia de lo que otros tienen?', 'Am I envious of what others have?'],
                ['¿Vivo con un corazón desprendido o apegado a las cosas materiales?', 'Do I live with a detached heart or one attached to material things?'],
            ],
        ];

        foreach ($questions as $commandment => $items) {
            foreach ($items as $position => [$es, $en]) {
                ConscienceQuestion::query()->create([
                    'commandment' => $commandment,
                    'question' => ['es' => $es, 'en' => $en],
                    'position' => $position + 1,
                ]);
            }
        }
    }

    /**
     * A private (unpublished) example entry that shows how the journal works.
     */
    private function seedExampleReflection(): void
    {
        Reflection::withTrashed()->firstOrCreate(['slug' => 'ejemplo-el-deseo-de-dios'], [
            'title' => ['es' => 'Ejemplo: el deseo de Dios', 'en' => 'Example: the desire for God'],
            'excerpt' => ['es' => 'Una nota privada de ejemplo. Edítala o bórrala desde el panel.', 'en' => 'A private example note. Edit or delete it from the panel.'],
            'body' => [
                'es' => '<p>Esta es una reflexión de ejemplo y solo la ves tú, porque no está publicada. Así puedes usar el diario:</p><ul><li>Escribe lo que aprendiste de uno o varios números del Catecismo y añádelos en «Números del Catecismo» (por ejemplo, 27). Aparecerán enlazados en el índice del Catecismo.</li><li>Añade las citas bíblicas que te ayudaron, como Sal 42, 2.</li><li>Relaciónala con un tema de la ruta si quieres.</li><li>Déjala sin publicar para que sea una nota privada, o publícala para compartirla y recibir comentarios.</li></ul>',
                'en' => '<p>This is an example reflection and only you can see it, because it is not published. This is how to use the journal:</p><ul><li>Write what you learned from one or more paragraphs of the Catechism and add them under “Catechism paragraphs” (for example, 27). They will be linked from the Catechism index.</li><li>Add the Bible references that helped you, such as Ps 42:2.</li><li>Link it to a topic of the path if you like.</li><li>Leave it unpublished as a private note, or publish it to share it and receive comments.</li></ul>',
            ],
            'catechism_refs' => [27],
            'scripture_refs' => 'Sal 42, 2',
            'is_published' => false,
        ]);
    }
}
