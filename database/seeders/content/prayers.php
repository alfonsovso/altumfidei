<?php

use App\Enums\PrayerCategory;

/*
 * Traditional prayers of the Church (Compendium of the Catechism, appendix A; Roman Missal;
 * Liturgy of the Hours). Matched by slug: existing prayers are only completed.
 */
return [
    [
        'slug' => 'senal-de-la-cruz',
        'category' => PrayerCategory::Essential,
        'title' => ['es' => 'La señal de la cruz', 'en' => 'The Sign of the Cross'],
        'text' => [
            'es' => "Por la señal de la santa cruz,\nde nuestros enemigos\nlíbranos, Señor, Dios nuestro.\nEn el nombre del Padre,\ny del Hijo,\ny del Espíritu Santo. Amén.",
            'en' => "In the name of the Father,\nand of the Son,\nand of the Holy Spirit. Amen.",
        ],
        'latin_text' => "In nomine Patris,\net Filii,\net Spiritus Sancti. Amen.",
        'note' => ['es' => 'Al «santiguarse» se traza una cruz de la frente al pecho y del hombro izquierdo al derecho. Al «signarse», tres pequeñas cruces en la frente, la boca y el pecho.', 'en' => 'To make the sign of the cross, trace a cross from forehead to chest and from left shoulder to right.'],
    ],
    [
        'slug' => 'yo-confieso',
        'category' => PrayerCategory::Essential,
        'title' => ['es' => 'Yo confieso', 'en' => 'I confess (Confiteor)'],
        'text' => [
            'es' => "Yo confieso ante Dios todopoderoso\ny ante vosotros, hermanos,\nque he pecado mucho\nde pensamiento, palabra, obra y omisión.\nPor mi culpa, por mi culpa,\npor mi gran culpa.\nPor eso ruego a santa María, siempre Virgen,\na los ángeles, a los santos\ny a vosotros, hermanos,\nque intercedáis por mí ante Dios, nuestro Señor.",
            'en' => "I confess to almighty God\nand to you, my brothers and sisters,\nthat I have greatly sinned,\nin my thoughts and in my words,\nin what I have done and in what I have failed to do,\nthrough my fault, through my fault,\nthrough my most grievous fault;\ntherefore I ask blessed Mary ever-Virgin,\nall the Angels and Saints,\nand you, my brothers and sisters,\nto pray for me to the Lord our God.",
        ],
        'latin_text' => "Confiteor Deo omnipotenti\net vobis, fratres,\nquia peccavi nimis\ncogitatione, verbo, opere et omissione:\nmea culpa, mea culpa, mea maxima culpa.\nIdeo precor beatam Mariam semper Virginem,\nomnes Angelos et Sanctos,\net vos, fratres,\norare pro me ad Dominum Deum nostrum.",
        'note' => ['es' => 'Fórmula del acto penitencial de la Misa.', 'en' => 'Formula of the penitential act at Mass.'],
    ],
    [
        'slug' => 'acto-de-contricion',
        'category' => PrayerCategory::Essential,
        'title' => ['es' => 'Acto de contrición', 'en' => 'Act of Contrition'],
        'text' => [
            'es' => "Señor mío Jesucristo,\nDios y hombre verdadero,\nCreador, Padre y Redentor mío;\npor ser vos quien sois, bondad infinita,\ny porque os amo sobre todas las cosas,\nme pesa de todo corazón haberos ofendido;\ntambién me pesa porque podéis castigarme\ncon las penas del infierno.\nAyudado de vuestra divina gracia,\npropongo firmemente nunca más pecar,\nconfesarme y cumplir la penitencia\nque me fuere impuesta. Amén.",
            'en' => "O my God, I am heartily sorry\nfor having offended Thee,\nand I detest all my sins\nbecause of Thy just punishments,\nbut most of all because they offend Thee, my God,\nwho art all good and deserving of all my love.\nI firmly resolve, with the help of Thy grace,\nto sin no more\nand to avoid the near occasion of sin. Amen.",
        ],
        'note' => ['es' => 'Se reza en la confesión, después de decir los pecados, y cada noche en el examen de conciencia (CIC 1451-1453).', 'en' => 'Prayed in confession after telling one’s sins, and every night in the examination of conscience (CCC 1451-1453).'],
    ],
    [
        'slug' => 'credo-niceno-constantinopolitano',
        'category' => PrayerCategory::Essential,
        'title' => ['es' => 'Credo niceno-constantinopolitano', 'en' => 'Nicene Creed'],
        'text' => [
            'es' => "Creo en un solo Dios,\nPadre todopoderoso,\nCreador del cielo y de la tierra,\nde todo lo visible y lo invisible.\nCreo en un solo Señor, Jesucristo,\nHijo único de Dios,\nnacido del Padre antes de todos los siglos:\nDios de Dios, Luz de Luz,\nDios verdadero de Dios verdadero,\nengendrado, no creado,\nde la misma naturaleza del Padre,\npor quien todo fue hecho;\nque por nosotros, los hombres,\ny por nuestra salvación bajó del cielo,\ny por obra del Espíritu Santo\nse encarnó de María, la Virgen,\ny se hizo hombre;\ny por nuestra causa fue crucificado\nen tiempos de Poncio Pilato;\npadeció y fue sepultado,\ny resucitó al tercer día, según las Escrituras,\ny subió al cielo,\ny está sentado a la derecha del Padre;\ny de nuevo vendrá con gloria\npara juzgar a vivos y muertos,\ny su reino no tendrá fin.\nCreo en el Espíritu Santo,\nSeñor y dador de vida,\nque procede del Padre y del Hijo,\nque con el Padre y el Hijo\nrecibe una misma adoración y gloria,\ny que habló por los profetas.\nCreo en la Iglesia,\nque es una, santa, católica y apostólica.\nConfieso que hay un solo bautismo\npara el perdón de los pecados.\nEspero la resurrección de los muertos\ny la vida del mundo futuro. Amén.",
            'en' => "I believe in one God,\nthe Father almighty,\nmaker of heaven and earth,\nof all things visible and invisible.\nI believe in one Lord Jesus Christ,\nthe Only Begotten Son of God,\nborn of the Father before all ages.\nGod from God, Light from Light,\ntrue God from true God,\nbegotten, not made, consubstantial with the Father;\nthrough him all things were made.\nFor us men and for our salvation\nhe came down from heaven,\nand by the Holy Spirit was incarnate of the Virgin Mary,\nand became man.\nFor our sake he was crucified under Pontius Pilate,\nhe suffered death and was buried,\nand rose again on the third day\nin accordance with the Scriptures.\nHe ascended into heaven\nand is seated at the right hand of the Father.\nHe will come again in glory\nto judge the living and the dead\nand his kingdom will have no end.\nI believe in the Holy Spirit, the Lord, the giver of life,\nwho proceeds from the Father and the Son,\nwho with the Father and the Son is adored and glorified,\nwho has spoken through the prophets.\nI believe in one, holy, catholic and apostolic Church.\nI confess one Baptism for the forgiveness of sins\nand I look forward to the resurrection of the dead\nand the life of the world to come. Amen.",
        ],
        'latin_text' => "Credo in unum Deum,\nPatrem omnipotentem,\nfactorem caeli et terrae,\nvisibilium omnium et invisibilium.\nEt in unum Dominum Iesum Christum,\nFilium Dei unigenitum,\net ex Patre natum ante omnia saecula.\nDeum de Deo, lumen de lumine,\nDeum verum de Deo vero,\ngenitum, non factum,\nconsubstantialem Patri:\nper quem omnia facta sunt.\nQui propter nos homines\net propter nostram salutem\ndescendit de caelis.\nEt incarnatus est de Spiritu Sancto\nex Maria Virgine, et homo factus est.\nCrucifixus etiam pro nobis sub Pontio Pilato;\npassus et sepultus est,\net resurrexit tertia die, secundum Scripturas,\net ascendit in caelum,\nsedet ad dexteram Patris.\nEt iterum venturus est cum gloria,\niudicare vivos et mortuos,\ncuius regni non erit finis.\nEt in Spiritum Sanctum, Dominum et vivificantem:\nqui ex Patre Filioque procedit.\nQui cum Patre et Filio simul adoratur et conglorificatur:\nqui locutus est per prophetas.\nEt unam, sanctam, catholicam et apostolicam Ecclesiam.\nConfiteor unum baptisma in remissionem peccatorum.\nEt exspecto resurrectionem mortuorum,\net vitam venturi saeculi. Amen.",
        'note' => ['es' => 'Formulado en los concilios de Nicea (325) y Constantinopla (381). Se reza en la Misa de los domingos y solemnidades. En 2025 se celebró su 1700 aniversario.', 'en' => 'Formulated at the councils of Nicaea (325) and Constantinople (381). Prayed at Mass on Sundays and solemnities. Its 1700th anniversary was celebrated in 2025.'],
    ],
    [
        'slug' => 'angelus',
        'category' => PrayerCategory::Marian,
        'title' => ['es' => 'Ángelus', 'en' => 'The Angelus'],
        'text' => [
            'es' => "V. El ángel del Señor anunció a María.\nR. Y concibió por obra del Espíritu Santo.\nDios te salve, María...\n\nV. He aquí la esclava del Señor.\nR. Hágase en mí según tu palabra.\nDios te salve, María...\n\nV. Y el Verbo se hizo carne.\nR. Y habitó entre nosotros.\nDios te salve, María...\n\nV. Ruega por nosotros, santa Madre de Dios.\nR. Para que seamos dignos de alcanzar\nlas promesas de Cristo.\n\nOremos: Derrama, Señor, tu gracia en nuestros corazones,\npara que los que, por el anuncio del ángel,\nhemos conocido la encarnación de tu Hijo Jesucristo,\npor su pasión y su cruz\nseamos llevados a la gloria de la resurrección.\nPor Jesucristo nuestro Señor. Amén.",
            'en' => "V. The Angel of the Lord declared unto Mary.\nR. And she conceived of the Holy Spirit.\nHail Mary...\n\nV. Behold the handmaid of the Lord.\nR. Be it done unto me according to thy word.\nHail Mary...\n\nV. And the Word was made flesh.\nR. And dwelt among us.\nHail Mary...\n\nV. Pray for us, O holy Mother of God.\nR. That we may be made worthy of the promises of Christ.\n\nLet us pray: Pour forth, we beseech thee, O Lord,\nthy grace into our hearts;\nthat we, to whom the Incarnation of Christ thy Son\nwas made known by the message of an angel,\nmay by his Passion and Cross\nbe brought to the glory of his Resurrection.\nThrough the same Christ our Lord. Amen.",
        ],
        'latin_text' => "V. Angelus Domini nuntiavit Mariae.\nR. Et concepit de Spiritu Sancto.\nAve Maria...\n\nV. Ecce ancilla Domini.\nR. Fiat mihi secundum verbum tuum.\nAve Maria...\n\nV. Et Verbum caro factum est.\nR. Et habitavit in nobis.\nAve Maria...\n\nV. Ora pro nobis, sancta Dei Genetrix.\nR. Ut digni efficiamur promissionibus Christi.\n\nOremus. Gratiam tuam, quaesumus, Domine,\nmentibus nostris infunde;\nut qui, Angelo nuntiante,\nChristi Filii tui incarnationem cognovimus,\nper passionem eius et crucem\nad resurrectionis gloriam perducamur.\nPer eundem Christum Dominum nostrum. Amen.",
        'note' => ['es' => 'Se reza tradicionalmente a las 6, a las 12 y a las 18 horas, recordando la Encarnación. En tiempo de Pascua se sustituye por el Regina caeli.', 'en' => 'Traditionally prayed at 6 am, noon and 6 pm in memory of the Incarnation. In Eastertide it is replaced by the Regina Caeli.'],
    ],
    [
        'slug' => 'regina-caeli',
        'category' => PrayerCategory::Marian,
        'title' => ['es' => 'Regina caeli (Reina del cielo)', 'en' => 'Regina Caeli (Queen of Heaven)'],
        'text' => [
            'es' => "Reina del cielo, alégrate; aleluya.\nPorque el que mereciste llevar en tu seno; aleluya.\nHa resucitado, según predijo; aleluya.\nRuega por nosotros a Dios; aleluya.\n\nV. Gózate y alégrate, Virgen María; aleluya.\nR. Porque en verdad ha resucitado el Señor; aleluya.\n\nOremos: Oh Dios, que por la resurrección de tu Hijo,\nnuestro Señor Jesucristo,\nhas llenado el mundo de alegría,\nconcédenos, por intercesión de su Madre, la Virgen María,\nllegar a los gozos eternos.\nPor Jesucristo nuestro Señor. Amén.",
            'en' => "Queen of Heaven, rejoice, alleluia.\nFor he whom you did merit to bear, alleluia.\nHas risen, as he said, alleluia.\nPray for us to God, alleluia.\n\nV. Rejoice and be glad, O Virgin Mary, alleluia.\nR. For the Lord has truly risen, alleluia.\n\nLet us pray: O God, who gave joy to the world\nthrough the resurrection of thy Son, our Lord Jesus Christ,\ngrant, we beseech thee, that through the intercession\nof the Virgin Mary, his Mother,\nwe may obtain the joys of everlasting life.\nThrough the same Christ our Lord. Amen.",
        ],
        'latin_text' => "Regina caeli, laetare, alleluia.\nQuia quem meruisti portare, alleluia.\nResurrexit, sicut dixit, alleluia.\nOra pro nobis Deum, alleluia.\n\nV. Gaude et laetare, Virgo Maria, alleluia.\nR. Quia surrexit Dominus vere, alleluia.\n\nOremus. Deus, qui per resurrectionem Filii tui,\nDomini nostri Iesu Christi,\nmundum laetificare dignatus es:\npraesta, quaesumus,\nut per eius Genetricem Virginem Mariam,\nperpetuae capiamus gaudia vitae.\nPer eundem Christum Dominum nostrum. Amen.",
        'note' => ['es' => 'Sustituye al Ángelus desde el Domingo de Pascua hasta Pentecostés.', 'en' => 'Replaces the Angelus from Easter Sunday until Pentecost.'],
    ],
    [
        'slug' => 'magnificat',
        'category' => PrayerCategory::Marian,
        'title' => ['es' => 'Magníficat', 'en' => 'Magnificat'],
        'text' => [
            'es' => "Proclama mi alma la grandeza del Señor,\nse alegra mi espíritu en Dios, mi salvador;\nporque ha mirado la humillación de su esclava.\nDesde ahora me felicitarán todas las generaciones,\nporque el Poderoso ha hecho obras grandes por mí:\nsu nombre es santo,\ny su misericordia llega a sus fieles\nde generación en generación.\nÉl hace proezas con su brazo:\ndispersa a los soberbios de corazón,\nderriba del trono a los poderosos\ny enaltece a los humildes,\na los hambrientos los colma de bienes\ny a los ricos los despide vacíos.\nAuxilia a Israel, su siervo,\nacordándose de la misericordia\n—como lo había prometido a nuestros padres—\nen favor de Abrahán y su descendencia por siempre.\n\nGloria al Padre, y al Hijo, y al Espíritu Santo.\nComo era en el principio, ahora y siempre,\npor los siglos de los siglos. Amén.",
            'en' => "My soul proclaims the greatness of the Lord,\nmy spirit rejoices in God my Saviour,\nfor he has looked with favour on his lowly servant.\nFrom this day all generations will call me blessed:\nthe Almighty has done great things for me,\nand holy is his Name.\nHe has mercy on those who fear him\nin every generation.\nHe has shown the strength of his arm,\nhe has scattered the proud in their conceit.\nHe has cast down the mighty from their thrones,\nand has lifted up the lowly.\nHe has filled the hungry with good things,\nand the rich he has sent away empty.\nHe has come to the help of his servant Israel,\nfor he has remembered his promise of mercy,\nthe promise he made to our fathers,\nto Abraham and his children for ever.\n\nGlory to the Father, and to the Son, and to the Holy Spirit:\nas it was in the beginning, is now, and will be for ever. Amen.",
        ],
        'latin_text' => "Magnificat anima mea Dominum,\net exsultavit spiritus meus\nin Deo salutari meo,\nquia respexit humilitatem ancillae suae.\nEcce enim ex hoc beatam me dicent omnes generationes,\nquia fecit mihi magna, qui potens est,\net sanctum nomen eius,\net misericordia eius in progenies et progenies\ntimentibus eum.\nFecit potentiam in brachio suo,\ndispersit superbos mente cordis sui;\ndeposuit potentes de sede\net exaltavit humiles;\nesurientes implevit bonis\net divites dimisit inanes.\nSuscepit Israel puerum suum,\nrecordatus misericordiae,\nsicut locutus est ad patres nostros,\nAbraham et semini eius in saecula.\n\nGloria Patri, et Filio, et Spiritui Sancto.\nSicut erat in principio, et nunc et semper,\net in saecula saeculorum. Amen.",
        'note' => ['es' => 'El cántico de María en la Visitación (Lc 1,46-55). Se reza cada día en Vísperas.', 'en' => 'Mary’s canticle at the Visitation (Lk 1:46-55). Prayed every day at Vespers.'],
    ],
    [
        'slug' => 'bajo-tu-amparo',
        'category' => PrayerCategory::Marian,
        'title' => ['es' => 'Bajo tu amparo', 'en' => 'We fly to thy protection (Sub tuum)'],
        'text' => [
            'es' => "Bajo tu amparo nos acogemos,\nsanta Madre de Dios;\nno deseches las súplicas\nque te dirigimos en nuestras necesidades,\nantes bien, líbranos de todo peligro,\n¡oh Virgen gloriosa y bendita!",
            'en' => "We fly to thy protection,\nO holy Mother of God;\ndespise not our petitions in our necessities,\nbut deliver us always from all dangers,\nO glorious and blessed Virgin.",
        ],
        'latin_text' => "Sub tuum praesidium confugimus,\nSancta Dei Genetrix.\nNostras deprecationes ne despicias\nin necessitatibus,\nsed a periculis cunctis libera nos semper,\nVirgo gloriosa et benedicta.",
        'note' => ['es' => 'La oración mariana más antigua que se conoce: se conserva en un papiro egipcio del siglo III.', 'en' => 'The oldest known Marian prayer: it survives on a 3rd-century Egyptian papyrus.'],
    ],
    [
        'slug' => 'acordaos',
        'category' => PrayerCategory::Marian,
        'title' => ['es' => 'Acordaos (Memorare)', 'en' => 'Memorare'],
        'text' => [
            'es' => "Acordaos, oh piadosísima Virgen María,\nque jamás se ha oído decir\nque ninguno de los que han acudido a vuestra protección,\nimplorando vuestro auxilio,\nhaya sido desamparado.\nAnimado por esta confianza,\na vos también acudo, oh Madre, Virgen de las vírgenes,\ny aunque gimiendo bajo el peso de mis pecados,\nme atrevo a comparecer ante vuestra presencia soberana.\nNo desechéis, oh Madre de Dios, mis humildes súplicas,\nantes bien, escuchadlas y acogedlas benignamente. Amén.",
            'en' => "Remember, O most gracious Virgin Mary,\nthat never was it known\nthat anyone who fled to thy protection,\nimplored thy help, or sought thine intercession\nwas left unaided.\nInspired by this confidence,\nI fly unto thee, O Virgin of virgins, my Mother;\nto thee do I come, before thee I stand, sinful and sorrowful.\nO Mother of the Word Incarnate,\ndespise not my petitions,\nbut in thy mercy hear and answer me. Amen.",
        ],
        'latin_text' => "Memorare, O piissima Virgo Maria,\nnon esse auditum a saeculo,\nquemquam ad tua currentem praesidia,\ntua implorantem auxilia,\ntua petentem suffragia,\nesse derelictum.\nEgo tali animatus confidentia,\nad te, Virgo Virginum, Mater, curro,\nad te venio, coram te gemens peccator assisto.\nNoli, Mater Verbi, verba mea despicere;\nsed audi propitia et exaudi. Amen.",
        'note' => ['es' => 'Atribuida tradicionalmente a san Bernardo de Claraval (s. XII); la difundió el sacerdote Claude Bernard en el siglo XVII.', 'en' => 'Traditionally attributed to Saint Bernard of Clairvaux (12th c.); spread by the priest Claude Bernard in the 17th century.'],
    ],
    [
        'slug' => 'bendita-sea-tu-pureza',
        'category' => PrayerCategory::Marian,
        'title' => ['es' => 'Bendita sea tu pureza', 'en' => 'Blessed be thy purity'],
        'text' => [
            'es' => "Bendita sea tu pureza\ny eternamente lo sea,\npues todo un Dios se recrea\nen tan graciosa belleza.\nA ti, celestial princesa,\nVirgen sagrada María,\nte ofrezco en este día\nalma, vida y corazón.\nMírame con compasión,\nno me dejes, Madre mía.",
            'en' => "Blessed be thy purity,\nand may it be so for ever,\nfor God himself delights\nin such gracious beauty.\nTo thee, heavenly princess,\nsacred Virgin Mary,\nI offer on this day\nmy soul, my life and my heart.\nLook upon me with compassion,\ndo not leave me, my Mother.",
        ],
        'note' => ['es' => 'Oración popular en el mundo hispano, de origen español (s. XVII), para consagrarse a la Virgen cada mañana.', 'en' => 'A popular prayer in the Spanish-speaking world (17th-century Spain), for consecrating oneself to Our Lady each morning.'],
    ],
    [
        'slug' => 'ofrecimiento-de-obras',
        'category' => PrayerCategory::Daily,
        'title' => ['es' => 'Ofrecimiento del día', 'en' => 'Morning Offering'],
        'text' => [
            'es' => "Oh Jesús,\npor medio del Corazón Inmaculado de María,\nte ofrezco las oraciones, obras, alegrías y sufrimientos de este día,\nen reparación de nuestras ofensas\ny por todas las intenciones\npor las que te inmolas continuamente sobre el altar.\nTe los ofrezco, en particular,\npor las intenciones del Santo Padre para este mes. Amén.",
            'en' => "O Jesus,\nthrough the Immaculate Heart of Mary,\nI offer you my prayers, works, joys and sufferings of this day\nin reparation for our offences\nand for all the intentions\nfor which you offer yourself continually on the altar.\nI offer them in particular\nfor the intentions of the Holy Father for this month. Amen.",
        ],
        'note' => ['es' => 'Oración del Apostolado de la Oración, hoy Red Mundial de Oración del Papa (clicktopray.org), que cada mes propone una intención del Papa.', 'en' => 'Prayer of the Apostleship of Prayer, today the Pope’s Worldwide Prayer Network (clicktopray.org), which proposes a papal intention each month.'],
    ],
    [
        'slug' => 'bendicion-de-la-mesa',
        'category' => PrayerCategory::Daily,
        'title' => ['es' => 'Bendición de la mesa', 'en' => 'Grace before meals'],
        'text' => [
            'es' => "Bendícenos, Señor,\ny bendice estos alimentos\nque por tu bondad vamos a recibir,\ny a quienes los han preparado.\nDa pan a los que tienen hambre\ny hambre de ti a los que tienen pan.\nPor Jesucristo nuestro Señor. Amén.",
            'en' => "Bless us, O Lord,\nand these thy gifts,\nwhich we are about to receive from thy bounty,\nthrough Christ our Lord. Amen.",
        ],
        'latin_text' => "Benedic, Domine, nos et haec tua dona\nquae de tua largitate sumus sumpturi.\nPer Christum Dominum nostrum. Amen.",
    ],
    [
        'slug' => 'descanso-eterno',
        'category' => PrayerCategory::Daily,
        'title' => ['es' => 'Oración por los difuntos', 'en' => 'Prayer for the dead (Eternal rest)'],
        'text' => [
            'es' => "Dale, Señor, el descanso eterno.\nY brille para él (ella) la luz perpetua.\nDescanse en paz. Amén.\n\nQue su alma y las almas de todos los fieles difuntos,\npor la misericordia de Dios, descansen en paz. Amén.",
            'en' => "Eternal rest grant unto him (her), O Lord,\nand let perpetual light shine upon him (her).\nMay he (she) rest in peace. Amen.\n\nMay his (her) soul and the souls of all the faithful departed,\nthrough the mercy of God, rest in peace. Amen.",
        ],
        'latin_text' => "Requiem aeternam dona ei, Domine,\net lux perpetua luceat ei.\nRequiescat in pace. Amen.",
        'note' => ['es' => 'Rezar por los difuntos es una obra de misericordia espiritual (CIC 958 y 1032).', 'en' => 'Praying for the dead is a spiritual work of mercy (CCC 958 and 1032).'],
    ],
    [
        'slug' => 'coronilla-de-la-divina-misericordia',
        'category' => PrayerCategory::Daily,
        'title' => ['es' => 'Coronilla de la Divina Misericordia', 'en' => 'Chaplet of Divine Mercy'],
        'text' => [
            'es' => "Se reza con un rosario.\n\nAl comienzo: Padre Nuestro, Ave María y Credo.\n\nEn las cuentas grandes:\nPadre Eterno, te ofrezco el Cuerpo y la Sangre,\nel Alma y la Divinidad de tu amadísimo Hijo,\nnuestro Señor Jesucristo,\ncomo propiciación por nuestros pecados\ny los del mundo entero.\n\nEn las cuentas pequeñas (diez veces):\nPor su dolorosa Pasión,\nten misericordia de nosotros y del mundo entero.\n\nAl final (tres veces):\nSanto Dios, Santo Fuerte, Santo Inmortal,\nten piedad de nosotros y del mundo entero.\n\nJesús, en ti confío.",
            'en' => "It is prayed on rosary beads.\n\nTo begin: Our Father, Hail Mary and the Apostles’ Creed.\n\nOn the large beads:\nEternal Father, I offer you the Body and Blood,\nSoul and Divinity of your dearly beloved Son,\nour Lord Jesus Christ,\nin atonement for our sins\nand those of the whole world.\n\nOn the small beads (ten times):\nFor the sake of his sorrowful Passion,\nhave mercy on us and on the whole world.\n\nTo conclude (three times):\nHoly God, Holy Mighty One, Holy Immortal One,\nhave mercy on us and on the whole world.\n\nJesus, I trust in you.",
        ],
        'note' => ['es' => 'Revelada a santa Faustina Kowalska en 1935. Se reza especialmente a las tres de la tarde, la hora de la muerte de Cristo.', 'en' => 'Revealed to Saint Faustina Kowalska in 1935. It is prayed especially at three in the afternoon, the hour of Christ’s death.'],
    ],
    [
        'slug' => 'comunion-espiritual',
        'category' => PrayerCategory::Eucharistic,
        'title' => ['es' => 'Comunión espiritual', 'en' => 'Act of Spiritual Communion'],
        'text' => [
            'es' => "Creo, Jesús mío,\nque estás realmente presente\nen el Santísimo Sacramento del altar.\nTe amo sobre todas las cosas\ny deseo recibirte en mi alma.\nYa que ahora no puedo recibirte sacramentalmente,\nven al menos espiritualmente a mi corazón.\nComo si ya te hubiese recibido,\nte abrazo y me uno todo a ti.\nNo permitas, Señor,\nque jamás me separe de ti. Amén.",
            'en' => "My Jesus,\nI believe that you are present\nin the Most Holy Sacrament.\nI love you above all things,\nand I desire to receive you into my soul.\nSince I cannot at this moment receive you sacramentally,\ncome at least spiritually into my heart.\nI embrace you as if you were already there\nand unite myself wholly to you.\nNever permit me to be separated from you. Amen.",
        ],
        'note' => ['es' => 'Oración de san Alfonso María de Ligorio, para quien no puede comulgar sacramentalmente.', 'en' => 'Prayer of Saint Alphonsus Liguori, for those who cannot receive Communion sacramentally.'],
    ],
    [
        'slug' => 'adoro-te-devote',
        'category' => PrayerCategory::Eucharistic,
        'title' => ['es' => 'Adoro te devote', 'en' => 'Adoro te devote'],
        'text' => [
            'es' => "Te adoro con devoción, Dios escondido,\noculto verdaderamente bajo estas apariencias.\nA ti se somete mi corazón por completo,\ny se rinde totalmente al contemplarte.\n\nAl juzgar de ti, se equivocan la vista, el tacto, el gusto;\npero basta el oído para creer con firmeza.\nCreo todo lo que ha dicho el Hijo de Dios:\nnada es más verdadero que esta palabra de la Verdad.\n\nEn la cruz se escondía solo la divinidad,\npero aquí se esconde también la humanidad.\nCreo y confieso ambas cosas,\ny pido lo que pidió el ladrón arrepentido.\n\nNo veo las llagas como las vio Tomás,\npero confieso que eres mi Dios.\nHaz que yo crea más y más en ti,\nque en ti espere y que te ame.\n\n¡Oh memorial de la muerte del Señor!\nPan vivo que das vida al hombre:\nconcede a mi alma que de ti viva\ny que siempre saboree tu dulzura.\n\nSeñor Jesús, bondadoso pelícano,\nlímpiame a mí, inmundo, con tu sangre,\nde la que una sola gota puede liberar\nde todos los crímenes al mundo entero.\n\nJesús, a quien ahora veo oculto,\nte ruego que se cumpla lo que tanto ansío:\nque, al mirar tu rostro cara a cara,\nsea yo feliz viendo tu gloria. Amén.",
            'en' => "I adore you devoutly, hidden Godhead,\ntruly concealed beneath these appearances.\nMy whole heart submits to you,\nand in contemplating you it wholly fails.\n\nSight, touch and taste are deceived in you,\nbut hearing alone is safely believed.\nI believe whatever the Son of God has said:\nnothing is truer than this word of Truth.\n\nOn the cross only the Godhead was hidden,\nbut here the humanity too lies hidden.\nYet believing and confessing both,\nI ask for what the repentant thief asked.\n\nI do not see the wounds as Thomas did,\nyet I confess you to be my God.\nMake me believe in you ever more,\nhope in you and love you.\n\nO memorial of the Lord’s death,\nliving bread that gives life to man,\ngrant my soul to live on you\nand always to savour your sweetness.\n\nLord Jesus, loving pelican,\ncleanse me, unclean, with your blood,\none drop of which can save\nthe whole world from all its sin.\n\nJesus, whom I now see veiled,\nI pray that what I so thirst for may come to pass:\nthat, seeing your face unveiled,\nI may be blessed in the vision of your glory. Amen.",
        ],
        'latin_text' => "Adoro te devote, latens Deitas,\nquae sub his figuris vere latitas:\ntibi se cor meum totum subiicit,\nquia te contemplans totum deficit.\n\nVisus, tactus, gustus in te fallitur,\nsed auditu solo tuto creditur;\ncredo quidquid dixit Dei Filius:\nnil hoc verbo Veritatis verius.\n\nIn cruce latebat sola Deitas,\nat hic latet simul et humanitas;\nambo tamen credens atque confitens,\npeto quod petivit latro paenitens.\n\nPlagas, sicut Thomas, non intueor;\nDeum tamen meum te confiteor;\nfac me tibi semper magis credere,\nin te spem habere, te diligere.\n\nO memoriale mortis Domini!\nPanis vivus, vitam praestans homini!\nPraesta meae menti de te vivere\net te illi semper dulce sapere.\n\nPie pellicane, Iesu Domine,\nme immundum munda tuo sanguine,\ncuius una stilla salvum facere\ntotum mundum quit ab omni scelere.\n\nIesu, quem velatum nunc aspicio,\noro, fiat illud quod tam sitio;\nut te revelata cernens facie,\nvisu sim beatus tuae gloriae. Amen.",
        'note' => ['es' => 'Himno eucarístico atribuido a santo Tomás de Aquino (s. XIII). Traducción literal.', 'en' => 'Eucharistic hymn attributed to Saint Thomas Aquinas (13th c.). Literal translation.'],
    ],
    [
        'slug' => 'tantum-ergo',
        'category' => PrayerCategory::Eucharistic,
        'title' => ['es' => 'Tantum ergo', 'en' => 'Tantum ergo'],
        'text' => [
            'es' => "Veneremos, pues, postrados\ntan grande Sacramento;\ny la antigua figura\nceda el puesto al nuevo rito;\nla fe supla\nla incapacidad de los sentidos.\n\nAl Padre y al Hijo\nsean dadas alabanza y júbilo,\nsalud, honor, poder\ny bendición;\nal que procede de ambos\nsea dada igual alabanza. Amén.\n\nV. Les diste pan del cielo.\nR. Que contiene en sí todo deleite.",
            'en' => "Down in adoration falling,\nlo! the sacred Host we hail;\nlo! o’er ancient forms departing,\nnewer rites of grace prevail;\nfaith for all defects supplying,\nwhere the feeble senses fail.\n\nTo the everlasting Father,\nand the Son who reigns on high,\nwith the Holy Ghost proceeding\nforth from Each eternally,\nbe salvation, honour, blessing,\nmight and endless majesty. Amen.\n\nV. You have given them bread from heaven.\nR. Having all sweetness within it.",
        ],
        'latin_text' => "Tantum ergo Sacramentum\nveneremur cernui:\net antiquum documentum\nnovo cedat ritui:\npraestet fides supplementum\nsensuum defectui.\n\nGenitori, Genitoque\nlaus et iubilatio,\nsalus, honor, virtus quoque\nsit et benedictio:\nprocedenti ab utroque\ncompar sit laudatio. Amen.\n\nV. Panem de caelo praestitisti eis.\nR. Omne delectamentum in se habentem.",
        'note' => ['es' => 'Últimas estrofas del himno Pange lingua de santo Tomás de Aquino. Se canta antes de la bendición con el Santísimo.', 'en' => 'Final verses of Saint Thomas Aquinas’s hymn Pange lingua. Sung before Benediction of the Blessed Sacrament.'],
    ],
    [
        'slug' => 'oracion-a-san-jose',
        'category' => PrayerCategory::Saints,
        'title' => ['es' => 'Oración a san José', 'en' => 'Prayer to Saint Joseph'],
        'text' => [
            'es' => "A ti, bienaventurado san José,\nacudimos en nuestra tribulación,\ny después de implorar el auxilio de tu santísima Esposa,\nsolicitamos también confiadamente tu patrocinio.\nPor aquella caridad que con la Inmaculada Virgen María,\nMadre de Dios, te tuvo unido,\ny por el paterno amor con que abrazaste al Niño Jesús,\nhumildemente te suplicamos\nque vuelvas benigno los ojos a la herencia\nque con su Sangre adquirió Jesucristo,\ny con tu poder y auxilio socorras nuestras necesidades.\nProtege, oh providentísimo Custodio de la divina Familia,\nla escogida descendencia de Jesucristo;\naleja de nosotros, oh padre amantísimo,\nla peste de errores y vicios.\nAsístenos propicio desde el cielo\nen esta lucha contra el poder de las tinieblas;\ny como en otro tiempo libraste de la muerte\nla vida amenazada del Niño Jesús,\nasí ahora defiende a la santa Iglesia de Dios\nde las hostiles insidias y de toda adversidad.\nY a cada uno de nosotros protégenos con tu constante patrocinio,\npara que, a ejemplo tuyo y sostenidos por tu auxilio,\npodamos vivir y morir santamente\ny alcanzar en el cielo la eterna bienaventuranza. Amén.",
            'en' => "To you, O blessed Joseph,\ndo we come in our tribulation,\nand having implored the help of your thrice-holy Spouse,\nwe confidently invoke your patronage also.\nThrough that charity which bound you\nto the Immaculate Virgin Mother of God\nand through the paternal love with which you embraced the Child Jesus,\nwe humbly beg you graciously to regard the inheritance\nwhich Jesus Christ has purchased by his Blood,\nand with your power and strength to aid us in our necessities.\nO most watchful guardian of the Holy Family,\ndefend the chosen children of Jesus Christ;\nO most loving father, ward off from us\nevery contagion of error and corrupting influence;\nO our most mighty protector, be propitious to us\nand from heaven assist us in our struggle with the power of darkness;\nas once you rescued the Child Jesus from deadly peril,\nso now protect God’s Holy Church\nfrom the snares of the enemy and from all adversity;\nshield, too, each one of us by your constant protection,\nso that, supported by your example and your aid,\nwe may be able to live piously, to die in holiness,\nand to obtain eternal happiness in heaven. Amen.",
        ],
        'note' => ['es' => 'Compuesta por León XIII en la encíclica Quamquam pluries (1889), para rezarla después del Rosario, sobre todo en octubre.', 'en' => 'Composed by Leo XIII in the encyclical Quamquam pluries (1889), to be prayed after the Rosary, especially in October.'],
    ],
    [
        'slug' => 'instrumento-de-tu-paz',
        'category' => PrayerCategory::Saints,
        'title' => ['es' => 'Señor, hazme un instrumento de tu paz', 'en' => 'Lord, make me an instrument of your peace'],
        'text' => [
            'es' => "Señor, haz de mí un instrumento de tu paz:\ndonde haya odio, ponga yo amor;\ndonde haya ofensa, ponga yo perdón;\ndonde haya discordia, ponga yo unión;\ndonde haya error, ponga yo verdad;\ndonde haya duda, ponga yo la fe;\ndonde haya desesperación, ponga yo esperanza;\ndonde haya tinieblas, ponga yo luz;\ndonde haya tristeza, ponga yo alegría.\n\nOh Maestro, que no busque yo tanto\nser consolado, como consolar;\nser comprendido, como comprender;\nser amado, como amar.\nPorque dando es como se recibe;\nperdonando, como se es perdonado;\ny muriendo, como se resucita a la vida eterna.",
            'en' => "Lord, make me an instrument of your peace:\nwhere there is hatred, let me sow love;\nwhere there is injury, pardon;\nwhere there is discord, union;\nwhere there is error, truth;\nwhere there is doubt, faith;\nwhere there is despair, hope;\nwhere there is darkness, light;\nwhere there is sadness, joy.\n\nO Divine Master, grant that I may not so much seek\nto be consoled as to console;\nto be understood as to understand;\nto be loved as to love.\nFor it is in giving that we receive;\nit is in pardoning that we are pardoned;\nand it is in dying that we are born to eternal life.",
        ],
        'note' => ['es' => 'Conocida como «oración de san Francisco», aunque no es suya: apareció anónima en Francia en 1912. Expresa bien su espíritu.', 'en' => 'Known as the “Prayer of Saint Francis”, though it is not his: it appeared anonymously in France in 1912. It expresses his spirit well.'],
    ],
];
