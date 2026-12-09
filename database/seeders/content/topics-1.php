<?php

// Stage 1 «Primeras preguntas» and stage 2 «Lo que creemos».
return [
    'existe-dios-fe-y-razon' => [
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 27–49', 'Santa Sede', $cic, 'El hombre es «capaz» de Dios.', 'Man’s capacity for God.'),
            $src('Fides et ratio', 'San Juan Pablo II', $jp2.'encyclicals/documents/hf_jp-ii_enc_14091998_fides-et-ratio.html', 'Encíclica sobre las relaciones entre fe y razón (1998).', 'Encyclical on faith and reason (1998).'),
            $src('Suma Teológica I, q. 2, a. 3', 'Santo Tomás de Aquino', 'https://www.newadvent.org/summa/1002.htm', 'Las cinco vías para mostrar la existencia de Dios.', 'The five ways of showing the existence of God.'),
        ],
    ],

    'quien-fue-jesus-de-nazaret' => [
        'summary' => [
            'es' => 'Jesús es una figura histórica bien documentada; la fe de la Iglesia confiesa que ese judío de Nazaret es el Cristo, el Hijo de Dios hecho hombre.',
            'en' => 'Jesus is a well-documented historical figure; the faith of the Church confesses that this Jew from Nazareth is the Christ, the Son of God made man.',
        ],
        'content' => [
            'es' => '<p>Jesús nació en Belén hacia el año 6-4 a. C., creció en Nazaret y fue crucificado en Jerusalén bajo Poncio Pilato hacia el año 30. Además de los Evangelios, lo mencionan autores no cristianos como Flavio Josefo, Tácito y Plinio el Joven. Ningún historiador serio duda hoy de su existencia.</p><p>La pregunta decisiva es la que él mismo hizo a sus discípulos: <em>«Y vosotros, ¿quién decís que soy yo?»</em> (Mt 16,15). Jesús perdonaba pecados, se presentaba como Señor del sábado y hablaba con una autoridad que solo pertenece a Dios. Sus contemporáneos no podían quedarse indiferentes: o era un impostor, o era quien decía ser.</p><blockquote>Tú eres el Mesías, el Hijo de Dios vivo (Mt 16,16).</blockquote><p>La Iglesia confiesa que Jesús es <strong>verdadero Dios y verdadero hombre</strong>: el Hijo eterno del Padre que asumió nuestra carne para salvarnos. Su resurrección es la confirmación de todo lo que hizo y enseñó (CIC 422-455).</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 422–455', 'Santa Sede', $cic, '«Creo en Jesucristo, Hijo único de Dios».', '“I believe in Jesus Christ, the only Son of God”.'),
            $src('Jesús de Nazaret (3 vols.)', 'Joseph Ratzinger – Benedicto XVI', null, 'Una lectura histórica y teológica de la figura de Jesús.', 'A historical and theological reading of the figure of Jesus.'),
            $src('Antigüedades judías XVIII, 63-64; Anales XV, 44', 'Flavio Josefo; Tácito', null, 'Testimonios no cristianos del siglo I sobre Jesús.', 'First-century non-Christian testimonies about Jesus.'),
        ],
    ],

    'el-kerigma' => [
        'sources' => [
            $src('Evangelii gaudium, nn. 164-165', 'Francisco', $fra.'apost_exhortations/documents/papa-francesco_esortazione-ap_20131124_evangelii-gaudium.html', 'El primer anuncio debe ocupar el centro de la evangelización.', 'The first proclamation must be at the centre of evangelisation.'),
            $src('Christus vivit, nn. 111-133', 'Francisco', $fra.'apost_exhortations/documents/papa-francesco_esortazione-ap_20190325_christus-vivit.html', '«Un gran anuncio para todos los jóvenes».', '“A great message for all young people”.'),
            $src('Hechos de los Apóstoles 2,14-41', null, null, 'El primer discurso de Pedro en Pentecostés, modelo del kerigma.', 'Peter’s first speech at Pentecost, the model of the kerygma.'),
        ],
    ],

    'el-pecado-y-la-salvacion' => [
        'summary' => [
            'es' => 'El pecado es una ruptura con Dios que hiere al hombre y al mundo; Cristo vino a salvarnos de él y a devolvernos la amistad con el Padre.',
            'en' => 'Sin is a break with God that wounds man and the world; Christ came to save us from it and restore our friendship with the Father.',
        ],
        'content' => [
            'es' => '<p>Basta mirar el mundo y nuestro propio corazón para descubrir que algo no está bien: hacemos el mal que no queremos y dejamos de hacer el bien que deseamos (Rm 7,19). La Revelación da nombre a esa herida: el <strong>pecado</strong>, un abuso de la libertad que Dios nos dio para amarle.</p><p>Desde el pecado original, la naturaleza humana está herida e inclinada al mal, aunque no totalmente corrompida. Cada pecado personal es «una falta contra la razón, la verdad y la conciencia recta» (CIC 1849) y, sobre todo, una ofensa a Dios que rompe la comunión con Él.</p><blockquote>Donde abundó el pecado, sobreabundó la gracia (Rm 5,20).</blockquote><p>La buena noticia es que Dios no nos abandonó. Envió a su Hijo, que cargó con nuestros pecados en la cruz y resucitó para darnos una vida nueva. La salvación es un don: se recibe por la fe y el Bautismo, y se renueva en la Confesión cada vez que volvemos a caer.</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 385–421 y 1846–1876', 'Santa Sede', $cic, 'El pecado original y la misericordia de Dios ante el pecado.', 'Original sin and God’s mercy towards sinners.'),
            $src('Dives in misericordia', 'San Juan Pablo II', $jp2.'encyclicals/documents/hf_jp-ii_enc_30111980_dives-in-misericordia.html', 'Encíclica sobre la misericordia divina (1980).', 'Encyclical on divine mercy (1980).'),
        ],
    ],

    'que-es-la-iglesia' => [
        'summary' => [
            'es' => 'La Iglesia es el pueblo que Dios reúne en Cristo: su Cuerpo, la familia de los hijos de Dios y el sacramento de salvación para el mundo.',
            'en' => 'The Church is the people God gathers in Christ: his Body, the family of God’s children and the sacrament of salvation for the world.',
        ],
        'content' => [
            'es' => '<p>La palabra «Iglesia» viene del griego <em>ekklesía</em>: «asamblea convocada». No es un club de perfectos ni una simple organización humana, sino el pueblo que Dios convoca de todos los rincones de la tierra para hacerlo su familia.</p><p>Jesús la fundó sobre los Apóstoles, con Pedro a la cabeza (Mt 16,18), y le dio el Espíritu Santo en Pentecostés. La Escritura la describe con muchas imágenes: <strong>Cuerpo de Cristo</strong>, del que él es la cabeza; <strong>Pueblo de Dios</strong>; <strong>Esposa</strong> de Cristo; <strong>Templo</strong> del Espíritu.</p><blockquote>La Iglesia es en Cristo como un sacramento, o sea, signo e instrumento de la unión íntima con Dios y de la unidad de todo el género humano (Lumen gentium 1).</blockquote><p>En la Iglesia recibimos la Palabra de Dios, los sacramentos y la comunión con los hermanos. Está formada por pecadores en camino de santidad; por eso es a la vez santa y necesitada de purificación.</p>',
        ],
        'sources' => [
            $src('Lumen gentium', 'Concilio Vaticano II', $council.'vat-ii_const_19641121_lumen-gentium_sp.html', 'Constitución dogmática sobre la Iglesia (1964).', 'Dogmatic constitution on the Church (1964).'),
            $src('Catecismo de la Iglesia Católica, nn. 748–810', 'Santa Sede', $cic, '«Creo en la santa Iglesia católica».', '“I believe in the holy catholic Church”.'),
        ],
    ],

    'primeras-oraciones' => [
        'summary' => [
            'es' => 'La señal de la cruz, el Padre Nuestro, el Ave María y el Gloria son las primeras palabras con las que un cristiano aprende a hablar con Dios.',
            'en' => 'The Sign of the Cross, the Our Father, the Hail Mary and the Glory Be are the first words with which a Christian learns to speak with God.',
        ],
        'content' => [
            'es' => '<p>Orar es hablar con Dios como con un amigo. Para empezar no hacen falta palabras complicadas: la Iglesia nos regala unas oraciones sencillas que contienen toda la fe.</p><ul><li><strong>La señal de la cruz</strong>: «En el nombre del Padre, y del Hijo, y del Espíritu Santo». Resume la Trinidad y la Redención; con ella empezamos y terminamos la oración.</li><li><strong>El Padre Nuestro</strong>: la oración que enseñó el mismo Jesús (Mt 6,9-13). Tertuliano lo llamó «resumen de todo el Evangelio».</li><li><strong>El Ave María</strong>: une el saludo del ángel Gabriel y de Isabel (Lc 1,28.42) a la súplica de la Iglesia.</li><li><strong>El Gloria</strong>: alabanza breve a la Santísima Trinidad.</li></ul><blockquote>Señor, enséñanos a orar (Lc 11,1).</blockquote><p>Rezarlas despacio, por la mañana y por la noche, es la forma más sencilla de empezar una vida de oración.</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 2759–2865', 'Santa Sede', $cic, 'Comentario al Padre Nuestro.', 'Commentary on the Our Father.'),
            $src('Compendio del Catecismo, Apéndice A: oraciones comunes', 'Santa Sede', $compendio, 'Texto oficial de las oraciones básicas.', 'Official text of the basic prayers.'),
        ],
    ],

    'la-revelacion' => [
        'summary' => [
            'es' => 'Dios se da a conocer a sí mismo y su plan de amor; esa Revelación culmina en Cristo y nos llega por la Escritura y la Tradición, interpretadas por el Magisterio.',
            'en' => 'God makes himself and his loving plan known; this Revelation culminates in Christ and reaches us through Scripture and Tradition, interpreted by the Magisterium.',
        ],
        'content' => [
            'es' => '<p>La razón puede conocer que Dios existe, pero no puede descubrir por sí sola quién es Él por dentro ni qué planes tiene. Por eso Dios ha querido <strong>revelarse</strong>: hablar a los hombres como amigos para invitarlos a la comunión con Él (Dei Verbum 2).</p><p>Lo hizo progresivamente: con Adán y Eva, con Noé, con Abrahán, con Moisés y los profetas. Y lo hizo de modo definitivo en Jesucristo, Palabra hecha carne: «después de Él no hay que esperar otra revelación pública» (CIC 66).</p><blockquote>La Tradición y la Escritura constituyen un único depósito sagrado de la Palabra de Dios, confiado a la Iglesia (Dei Verbum 10).</blockquote><p>Esa Palabra nos llega por dos cauces unidos: la <strong>Sagrada Escritura</strong> y la <strong>Tradición</strong> apostólica. El <strong>Magisterio</strong> —el Papa y los obispos en comunión con él— no está por encima de la Palabra, sino a su servicio, para interpretarla auténticamente.</p>',
        ],
        'sources' => [
            $src('Dei Verbum', 'Concilio Vaticano II', $council.'vat-ii_const_19651118_dei-verbum_sp.html', 'Constitución dogmática sobre la divina Revelación (1965).', 'Dogmatic constitution on divine Revelation (1965).'),
            $src('Catecismo de la Iglesia Católica, nn. 50–141', 'Santa Sede', $cic, 'Dios al encuentro del hombre.', 'God comes to meet man.'),
            $src('Verbum Domini', 'Benedicto XVI', $b16.'apost_exhortations/documents/hf_ben-xvi_exh_20100930_verbum-domini.html', 'La Palabra de Dios en la vida y misión de la Iglesia (2010).', 'The Word of God in the life and mission of the Church (2010).'),
        ],
    ],

    'la-santisima-trinidad' => [
        'summary' => [
            'es' => 'Un solo Dios en tres Personas distintas —Padre, Hijo y Espíritu Santo—: el misterio central de la fe cristiana.',
            'en' => 'One God in three distinct Persons —Father, Son and Holy Spirit—: the central mystery of the Christian faith.',
        ],
        'content' => [
            'es' => '<p>El misterio de la Santísima Trinidad es «el misterio central de la fe y de la vida cristiana» (CIC 234). No es una teoría inventada por teólogos: es lo que Jesús nos reveló al hablarnos de su Padre y prometernos el Espíritu Santo.</p><p>Creemos en <strong>un solo Dios</strong>, no en tres dioses. Pero ese único Dios es <strong>tres Personas</strong> realmente distintas por sus relaciones: el Padre engendra al Hijo, el Hijo es engendrado, y el Espíritu Santo procede del Padre y del Hijo. Las tres son igualmente Dios, eternas y omnipotentes.</p><blockquote>Dios es amor (1 Jn 4,8).</blockquote><p>Que Dios sea Trinidad significa que en su interior es comunión, intercambio eterno de amor. Y fuimos creados a su imagen: por eso solo nos realizamos amando. Los concilios de Nicea (325) y Constantinopla (381) formularon esta fe en el Credo que rezamos cada domingo.</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 232–267', 'Santa Sede', $cic, 'El Padre, el Hijo y el Espíritu Santo.', 'The Father, the Son and the Holy Spirit.'),
            $src('In unitate fidei', 'León XIV', 'https://www.vatican.va/content/leo-xiv/es/apost_letters/documents/20251123-in-unitate-fidei.html', 'Carta apostólica en el 1700 aniversario del Concilio de Nicea (2025).', 'Apostolic letter on the 1700th anniversary of the Council of Nicaea (2025).'),
            $src('De Trinitate', 'San Agustín', 'https://www.newadvent.org/fathers/1301.htm', 'La gran obra patrística sobre la Trinidad.', 'The great patristic work on the Trinity.'),
        ],
    ],

    'creacion-angeles-y-caida' => [
        'summary' => [
            'es' => 'Dios creó por amor todo lo visible y lo invisible; los ángeles y el hombre recibieron la libertad, y algunos la usaron para rechazarle.',
            'en' => 'God created all things visible and invisible out of love; angels and man received freedom, and some used it to reject him.',
        ],
        'content' => [
            'es' => '<p>«En el principio creó Dios el cielo y la tierra» (Gn 1,1). La fe afirma que el mundo no es fruto del azar ni de una necesidad ciega, sino de la <strong>libre voluntad de Dios</strong>, que quiso compartir su bondad. Dios crea de la nada, sostiene todo en el ser y lo conduce con su providencia.</p><p>Además del mundo visible, Dios creó seres espirituales, los <strong>ángeles</strong>: criaturas personales e inmortales que sirven a Dios y nos acompañan. Algunos, guiados por Satanás, rechazaron a Dios de modo irrevocable: son los demonios.</p><p>El hombre fue creado <strong>a imagen y semejanza de Dios</strong>, varón y mujer, en amistad con Él. Pero, tentado por el diablo, desconfió de su Creador y desobedeció: es el <strong>pecado original</strong>, cuyas consecuencias —sufrimiento, muerte, inclinación al mal— heredamos todos.</p><blockquote>Vio Dios todo lo que había hecho, y era muy bueno (Gn 1,31).</blockquote><p>El relato del Génesis usa un lenguaje simbólico, pero afirma verdades reales. Y ya tras la caída Dios promete un Salvador (Gn 3,15).</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 279–421', 'Santa Sede', $cic, 'El Creador, el cielo y la tierra, el hombre y la caída.', 'The Creator, heaven and earth, man and the Fall.'),
            $src('Laudato si’, cap. 2', 'Francisco', $fra.'encyclicals/documents/papa-francesco_20150524_enciclica-laudato-si.html', 'El Evangelio de la creación.', 'The Gospel of creation.'),
        ],
    ],

    'la-encarnacion' => [
        'summary' => [
            'es' => 'El Hijo eterno de Dios se hizo hombre en el seno de la Virgen María por obra del Espíritu Santo: Jesús es verdadero Dios y verdadero hombre.',
            'en' => 'The eternal Son of God became man in the womb of the Virgin Mary by the power of the Holy Spirit: Jesus is true God and true man.',
        ],
        'content' => [
            'es' => '<p>«El Verbo se hizo carne y habitó entre nosotros» (Jn 1,14). La Encarnación es el acontecimiento que divide la historia: Dios no se quedó lejos, sino que entró en ella haciéndose uno de nosotros.</p><p>¿Por qué? El Credo responde: <em>«por nosotros los hombres y por nuestra salvación»</em>. El Verbo se encarnó para reconciliarnos con Dios, para que conociéramos su amor, para ser nuestro modelo de santidad y para hacernos «partícipes de la naturaleza divina» (2 Pe 1,4).</p><p>Jesús tiene <strong>dos naturalezas</strong>, divina y humana, unidas sin confusión en <strong>una sola Persona</strong>, la del Hijo de Dios. Así lo definieron los concilios de Éfeso (431) y Calcedonia (451). Tiene un cuerpo y un alma humanos, una inteligencia y una voluntad humanas, y un corazón humano que nos ama.</p><blockquote>El Hijo de Dios se hizo hombre para que el hombre se hiciera hijo de Dios (san Atanasio).</blockquote><p>La Iglesia celebra este misterio en la Anunciación (25 de marzo) y en la Navidad.</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 456–483', 'Santa Sede', $cic, 'El Hijo de Dios se hizo hombre.', 'The Son of God became man.'),
            $src('Sobre la Encarnación del Verbo', 'San Atanasio', 'https://www.newadvent.org/fathers/2802.htm', 'Clásico patrístico (s. IV).', 'Patristic classic (4th c.).'),
            $src('Gaudium et spes, n. 22', 'Concilio Vaticano II', $council.'vat-ii_const_19651207_gaudium-et-spes_sp.html', 'Cristo revela el hombre al propio hombre.', 'Christ reveals man to himself.'),
        ],
    ],

    'pasion-muerte-y-resurreccion' => [
        'summary' => [
            'es' => 'Jesús murió en la cruz por nuestros pecados y resucitó al tercer día: el misterio pascual es el corazón de la fe.',
            'en' => 'Jesus died on the cross for our sins and rose on the third day: the paschal mystery is the heart of the faith.',
        ],
        'content' => [
            'es' => '<p>La cruz no fue un accidente. Jesús la aceptó libremente: «nadie me quita la vida, sino que yo la entrego» (Jn 10,18). En la Última Cena anticipó su entrega instituyendo la Eucaristía, y en el Calvario ofreció su vida como sacrificio por los pecados de todos los hombres.</p><p>La muerte de Cristo es el sacrificio único y definitivo que nos reconcilia con el Padre. Él tomó sobre sí nuestro pecado y lo venció con el amor: <strong>la obediencia del Hijo repara la desobediencia de Adán</strong>.</p><p>Al tercer día resucitó. La <strong>Resurrección</strong> no es la vuelta a la vida de un cadáver ni un mito: es un acontecimiento real, atestiguado por el sepulcro vacío y por las apariciones a muchos testigos (1 Cor 15,3-8), que inaugura una vida nueva, gloriosa, que ya no muere.</p><blockquote>Si Cristo no ha resucitado, vana es vuestra fe (1 Cor 15,17).</blockquote><p>Este misterio pascual se celebra cada año en el Triduo Pascual y cada domingo, «el día del Señor».</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 571–658', 'Santa Sede', $cic, 'Padeció, murió, descendió a los infiernos y resucitó.', 'He suffered, died, descended into hell and rose again.'),
            $src('Jesús de Nazaret, vol. II', 'Benedicto XVI', null, 'Desde la entrada en Jerusalén hasta la Resurrección.', 'From the entrance into Jerusalem to the Resurrection.'),
            $src('Primera carta a los Corintios 15', null, null, 'El testimonio más antiguo de la Resurrección (hacia el año 55).', 'The earliest testimony to the Resurrection (around AD 55).'),
        ],
    ],

    'el-espiritu-santo' => [
        'summary' => [
            'es' => 'El Espíritu Santo es la tercera Persona de la Trinidad, Señor y dador de vida; habita en la Iglesia y en cada bautizado.',
            'en' => 'The Holy Spirit is the third Person of the Trinity, the Lord and giver of life; he dwells in the Church and in every baptised person.',
        ],
        'content' => [
            'es' => '<p>El Espíritu Santo no es una fuerza impersonal: es <strong>una Persona divina</strong>, igual al Padre y al Hijo, que «con el Padre y el Hijo recibe una misma adoración y gloria» (Credo niceno-constantinopolitano).</p><p>Estaba presente en la creación, habló por los profetas, cubrió con su sombra a María y descendió sobre Jesús en el Jordán. En <strong>Pentecostés</strong> fue derramado sobre los Apóstoles y desde entonces es el alma de la Iglesia: la santifica, la guía hacia la verdad completa y la impulsa a la misión.</p><p>En nosotros, el Espíritu nos hace hijos de Dios, ora en nuestro interior y nos da sus <strong>siete dones</strong> (sabiduría, entendimiento, consejo, fortaleza, ciencia, piedad y temor de Dios) y sus <strong>frutos</strong>: amor, alegría, paz, paciencia, afabilidad, bondad, fidelidad, mansedumbre, dominio de sí (Gal 5,22-23).</p><blockquote>Nadie puede decir «Jesús es Señor» sino por el Espíritu Santo (1 Cor 12,3).</blockquote><p>Lo recibimos en el Bautismo y, de modo pleno, en la Confirmación.</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 683–747', 'Santa Sede', $cic, '«Creo en el Espíritu Santo».', '“I believe in the Holy Spirit”.'),
            $src('Dominum et vivificantem', 'San Juan Pablo II', $jp2.'encyclicals/documents/hf_jp-ii_enc_18051986_dominum-et-vivificantem.html', 'Encíclica sobre el Espíritu Santo (1986).', 'Encyclical on the Holy Spirit (1986).'),
        ],
    ],

    'la-iglesia-una-santa-catolica-apostolica' => [
        'summary' => [
            'es' => 'Las cuatro notas de la Iglesia —una, santa, católica y apostólica— expresan su origen en Cristo y su misión universal.',
            'en' => 'The four marks of the Church —one, holy, catholic and apostolic— express her origin in Christ and her universal mission.',
        ],
        'content' => [
            'es' => '<p>En el Credo confesamos una Iglesia con cuatro notas inseparables, que no son conquistas humanas sino dones de Cristo:</p><ul><li><strong>Una</strong>: tiene un solo Señor, una sola fe, un solo Bautismo (Ef 4,5). Su unidad se manifiesta en la misma fe, los mismos sacramentos y la sucesión apostólica.</li><li><strong>Santa</strong>: porque Cristo, su cabeza, es santo y la santifica. Sus miembros son pecadores, pero en ella está la plenitud de los medios de salvación.</li><li><strong>Católica</strong>: es decir, universal. Posee la plenitud de la fe y es enviada a todos los pueblos.</li><li><strong>Apostólica</strong>: está edificada sobre los Apóstoles, conserva su enseñanza y es guiada por sus sucesores, los obispos, en comunión con el sucesor de Pedro.</li></ul><blockquote>La única Iglesia de Cristo subsiste en la Iglesia católica, gobernada por el sucesor de Pedro y por los obispos en comunión con él (Lumen gentium 8).</blockquote><p>Elementos de santificación y de verdad existen también fuera de sus límites visibles, en otras comunidades cristianas, y empujan hacia la unidad.</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 811–870', 'Santa Sede', $cic, 'Las cuatro notas de la Iglesia.', 'The four marks of the Church.'),
            $src('Lumen gentium, nn. 8, 18-29', 'Concilio Vaticano II', $council.'vat-ii_const_19641121_lumen-gentium_sp.html', 'La constitución jerárquica de la Iglesia.', 'The hierarchical constitution of the Church.'),
            $src('Carta a los esmirniotas 8', 'San Ignacio de Antioquía', 'https://www.newadvent.org/fathers/0109.htm', 'Primer uso conocido de la expresión «Iglesia católica» (hacia el año 107).', 'The first known use of the expression “Catholic Church” (around AD 107).'),
        ],
    ],

    'maria-madre-de-dios' => [
        'summary' => [
            'es' => 'María es la Madre de Jesús y, por eso, Madre de Dios; la Iglesia la honra como la primera discípula y Madre de los creyentes.',
            'en' => 'Mary is the Mother of Jesus and therefore Mother of God; the Church honours her as the first disciple and Mother of believers.',
        ],
        'content' => [
            'es' => '<p>Lo que la Iglesia cree sobre María se basa en lo que cree sobre Cristo. Como Jesús es una sola Persona divina, quien es su madre es verdaderamente <strong>Madre de Dios</strong> (<em>Theotokos</em>), como definió el Concilio de Éfeso en el año 431.</p><p>La Iglesia ha proclamado cuatro dogmas marianos:</p><ul><li><strong>Maternidad divina</strong> (Éfeso, 431).</li><li><strong>Virginidad perpetua</strong>: antes, durante y después del parto.</li><li><strong>Inmaculada Concepción</strong>: preservada del pecado original desde el primer instante (Pío IX, 1854).</li><li><strong>Asunción</strong>: llevada en cuerpo y alma a la gloria del cielo (Pío XII, 1950).</li></ul><blockquote>He aquí la esclava del Señor; hágase en mí según tu palabra (Lc 1,38).</blockquote><p>María no ocupa el lugar de Cristo: siempre conduce a Él («Haced lo que él os diga», Jn 2,5). Al pie de la cruz, Jesús nos la dio como Madre (Jn 19,27). Por eso los católicos la veneran —no la adoran— y le piden que interceda por ellos.</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 484–511 y 963–975', 'Santa Sede', $cic, 'María, Madre de Cristo, Madre de la Iglesia.', 'Mary, Mother of Christ, Mother of the Church.'),
            $src('Lumen gentium, cap. VIII', 'Concilio Vaticano II', $council.'vat-ii_const_19641121_lumen-gentium_sp.html', 'La Virgen María en el misterio de Cristo y de la Iglesia.', 'The Virgin Mary in the mystery of Christ and the Church.'),
            $src('Redemptoris Mater', 'San Juan Pablo II', $jp2.'encyclicals/documents/hf_jp-ii_enc_25031987_redemptoris-mater.html', 'Encíclica sobre la Virgen María en la vida de la Iglesia (1987).', 'Encyclical on the Blessed Virgin Mary in the life of the Church (1987).'),
        ],
    ],

    'la-comunion-de-los-santos' => [
        'summary' => [
            'es' => 'Todos los que pertenecen a Cristo —en la tierra, en el purgatorio y en el cielo— forman una sola familia unida por la caridad y la oración.',
            'en' => 'All who belong to Christ —on earth, in purgatory and in heaven— form one family united by charity and prayer.',
        ],
        'content' => [
            'es' => '<p>«Creo en la comunión de los santos». Esta frase del Credo tiene dos sentidos unidos: la comunión en las <strong>cosas santas</strong> (la fe, los sacramentos, los carismas, la caridad) y la comunión entre las <strong>personas santas</strong>, es decir, entre todos los que pertenecen a Cristo.</p><p>La Iglesia vive en tres estados: los que <strong>peregrinamos</strong> en la tierra, los que se <strong>purifican</strong> después de la muerte y los que ya <strong>gozan</strong> de Dios en el cielo. La muerte no rompe los lazos: los santos interceden por nosotros, y nosotros podemos ayudar con nuestra oración a los difuntos.</p><blockquote>Pasaré mi cielo haciendo el bien en la tierra (santa Teresa de Lisieux).</blockquote><p>Por eso tiene sentido pedir a un santo que rece por nosotros, ofrecer la Misa por un difunto o unir nuestros sufrimientos a los de Cristo por otros. Nadie se salva solo: el bien que hace uno beneficia a todos.</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 946–962', 'Santa Sede', $cic, 'La comunión de los santos.', 'The communion of saints.'),
            $src('Lumen gentium, cap. VII', 'Concilio Vaticano II', $council.'vat-ii_const_19641121_lumen-gentium_sp.html', 'Índole escatológica de la Iglesia peregrinante y su unión con la Iglesia celestial.', 'The eschatological nature of the pilgrim Church and her union with the Church in heaven.'),
            $src('Gaudete et exsultate', 'Francisco', $fra.'apost_exhortations/documents/papa-francesco_esortazione-ap_20180319_gaudete-et-exsultate.html', 'La llamada a la santidad en el mundo actual (2018).', 'The call to holiness in today’s world (2018).'),
        ],
    ],

    'las-realidades-ultimas' => [
        'summary' => [
            'es' => 'Tras la muerte llega el juicio; el destino eterno puede ser el cielo (quizá tras una purificación) o el infierno. Al final, Cristo volverá y los muertos resucitarán.',
            'en' => 'After death comes judgement; one’s eternal destiny may be heaven (perhaps after purification) or hell. At the end, Christ will return and the dead will rise.',
        ],
        'content' => [
            'es' => '<p>Los «novísimos» o realidades últimas responden a la pregunta que todos nos hacemos: ¿qué hay después de la muerte?</p><ul><li><strong>Muerte</strong>: es el fin de la peregrinación terrena. Por Cristo, deja de ser una maldición y se convierte en paso hacia la vida.</li><li><strong>Juicio particular</strong>: inmediatamente después de morir, cada uno recibe la retribución eterna según sus obras y su fe.</li><li><strong>Cielo</strong>: la comunión plena de vida y de amor con la Trinidad, con la Virgen, los ángeles y los santos. Es la felicidad sin fin.</li><li><strong>Purgatorio</strong>: purificación de quienes mueren en gracia de Dios pero imperfectamente purificados.</li><li><strong>Infierno</strong>: la autoexclusión definitiva de la comunión con Dios, consecuencia de morir en pecado mortal sin arrepentimiento. Dios no predestina a nadie al infierno.</li></ul><blockquote>Al atardecer de la vida te examinarán en el amor (san Juan de la Cruz).</blockquote><p>Al fin de los tiempos, Cristo vendrá en gloria, los muertos <strong>resucitarán</strong> y tendrá lugar el <strong>juicio final</strong>. Dios hará «un cielo nuevo y una tierra nueva» (Ap 21,1).</p>',
        ],
        'sources' => [
            $src('Catecismo de la Iglesia Católica, nn. 988–1060', 'Santa Sede', $cic, 'La resurrección de la carne y la vida eterna.', 'The resurrection of the body and life everlasting.'),
            $src('Spe salvi', 'Benedicto XVI', $b16.'encyclicals/documents/hf_ben-xvi_enc_20071130_spe-salvi.html', 'Encíclica sobre la esperanza cristiana; habla del juicio y del purgatorio (2007).', 'Encyclical on Christian hope; it speaks of judgement and purgatory (2007).'),
        ],
    ],
];
