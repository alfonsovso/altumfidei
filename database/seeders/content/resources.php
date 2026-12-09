<?php

use App\Enums\ResourceKind;

// [kind, title, author, url, description]. Matched by Spanish title.
$t = fn (string $es, ?string $en = null): array => ['es' => $es, 'en' => $en ?? $es];

return [
    // Existing record: only the missing link is completed.
    [ResourceKind::Book, $t('Confesiones', 'Confessions'), 'San Agustín', 'https://www.newadvent.org/fathers/1101.htm', $t('La historia de una conversión contada a Dios.')],

    // Documents
    [ResourceKind::Document, $t('La Sagrada Biblia (versión oficial de la CEE)', 'The Holy Bible (Spanish Bishops’ Conference)'), 'Conferencia Episcopal Española', 'https://www.conferenciaepiscopal.es/biblia/', $t('Texto bíblico oficial usado en la liturgia en España, con introducciones y notas.', 'The official biblical text used in the liturgy in Spain, with introductions and notes.')],
    [ResourceKind::Document, $t('Documentos del Concilio Vaticano II', 'Documents of the Second Vatican Council'), 'Santa Sede', 'https://www.vatican.va/archive/hist_councils/ii_vatican_council/index_sp.htm', $t('Las 4 constituciones, 9 decretos y 3 declaraciones del Concilio.', 'The Council’s 4 constitutions, 9 decrees and 3 declarations.')],
    [ResourceKind::Document, $t('Compendio de la Doctrina Social de la Iglesia', 'Compendium of the Social Doctrine of the Church'), 'Pontificio Consejo Justicia y Paz', 'https://www.vatican.va/roman_curia/pontifical_councils/justpeace/documents/rc_pc_justpeace_doc_20060526_compendio-dott-soc_sp.html', $t('Síntesis completa de la enseñanza social de la Iglesia.', 'A complete synthesis of the Church’s social teaching.')],
    [ResourceKind::Document, $t('Código de Derecho Canónico', 'Code of Canon Law'), 'Santa Sede', 'https://www.vatican.va/archive/cod-iuris-canonici/cic_index_sp.html', $t('La ley de la Iglesia latina (1983).', 'The law of the Latin Church (1983).')],
    [ResourceKind::Document, $t('Magnifica humanitas', 'Magnifica humanitas'), 'León XIV', 'https://www.vatican.va/content/leo-xiv/es/encyclicals/documents/20260515-magnifica-humanitas.html', $t('Primera encíclica de León XIV: la persona humana en el tiempo de la inteligencia artificial (2026).', 'Leo XIV’s first encyclical: the human person in the age of artificial intelligence (2026).')],

    // Books
    [ResourceKind::Book, $t('Introducción al cristianismo', 'Introduction to Christianity'), 'Joseph Ratzinger', null, $t('Lecciones sobre el Credo apostólico (1968). Un clásico para entender la fe con la cabeza.', 'Lectures on the Apostles’ Creed (1968). A classic for understanding the faith with the mind.')],
    [ResourceKind::Book, $t('Jesús de Nazaret', 'Jesus of Nazareth'), 'Benedicto XVI', null, $t('Trilogía sobre la figura y el mensaje de Jesús, desde la infancia hasta la Resurrección.', 'A trilogy on the figure and message of Jesus, from the infancy to the Resurrection.')],
    [ResourceKind::Book, $t('Historia de un alma', 'Story of a Soul'), 'Santa Teresa de Lisieux', null, $t('La autobiografía espiritual del «caminito» de la confianza.', 'The spiritual autobiography of the “little way” of trust.')],
    [ResourceKind::Book, $t('Introducción a la vida devota', 'Introduction to the Devout Life'), 'San Francisco de Sales', null, $t('La santidad al alcance de cualquier persona en medio del mundo (1609).', 'Holiness within reach of anyone in the midst of the world (1609).')],
    [ResourceKind::Book, $t('Las moradas del castillo interior', 'The Interior Castle'), 'Santa Teresa de Jesús', null, $t('El alma como un castillo con siete moradas: el camino de la oración (1577).', 'The soul as a castle with seven mansions: the path of prayer (1577).')],
    [ResourceKind::Book, $t('Imitación de Cristo', 'The Imitation of Christ'), 'Tomás de Kempis', null, $t('El libro de espiritualidad más leído después de la Biblia (s. XV).', 'The most widely read spiritual book after the Bible (15th c.).')],
    [ResourceKind::Book, $t('Ortodoxia', 'Orthodoxy'), 'G. K. Chesterton', null, $t('El relato, lleno de humor y paradojas, de cómo un escritor descubrió que el cristianismo es verdad (1908).', 'The humorous, paradoxical account of how a writer discovered that Christianity is true (1908).')],
    [ResourceKind::Book, $t('Mero cristianismo', 'Mere Christianity'), 'C. S. Lewis', null, $t('Lo esencial de la fe cristiana explicado con lógica y sencillez por un converso anglicano.', 'The essentials of Christian faith explained with logic and simplicity by an Anglican convert.')],
    [ResourceKind::Book, $t('DOCAT', 'DOCAT'), 'Fundación YOUCAT', 'https://www.youcat.org', $t('La Doctrina Social de la Iglesia para jóvenes, en preguntas y respuestas.', 'The Church’s social doctrine for young people, in questions and answers.')],

    // Websites
    [ResourceKind::Website, $t('La Santa Sede', 'The Holy See'), 'Santa Sede', 'https://www.vatican.va', $t('Web oficial: documentos de los papas, Catecismo, Biblia y Concilio.', 'Official website: papal documents, Catechism, Bible and Council.')],
    [ResourceKind::Website, $t('Evangelio del día', 'Daily Gospel'), null, 'https://evangeliodeldia.org', $t('Las lecturas de la Misa de cada día con un comentario de los Padres o de los santos.', 'Each day’s Mass readings with a commentary from the Fathers or the saints.')],
    [ResourceKind::Website, $t('ACI Prensa', 'ACI Prensa'), null, 'https://www.aciprensa.com', $t('Agencia católica de noticias en español, con santoral, oraciones y enciclopedia.', 'Catholic news agency in Spanish, with saints, prayers and an encyclopedia.')],
    [ResourceKind::Website, $t('New Advent', 'New Advent'), null, 'https://www.newadvent.org', $t('La Suma Teológica, los Padres de la Iglesia y la Enciclopedia Católica (en inglés).', 'The Summa Theologiae, the Church Fathers and the Catholic Encyclopedia.')],
    [ResourceKind::Website, $t('Dicasterio para las Causas de los Santos', 'Dicastery for the Causes of Saints'), 'Santa Sede', 'https://www.causesanti.va', $t('Información oficial sobre beatificaciones y canonizaciones.', 'Official information on beatifications and canonisations.')],

    // Apps
    [ResourceKind::App, $t('iBreviary', 'iBreviary'), null, 'https://www.ibreviary.com', $t('Liturgia de las Horas, lecturas de la Misa y oraciones, gratis y en varios idiomas.', 'Liturgy of the Hours, Mass readings and prayers, free and in several languages.')],
    [ResourceKind::App, $t('Click To Pray', 'Click To Pray'), 'Red Mundial de Oración del Papa', 'https://www.clicktopray.org', $t('La app oficial para rezar cada día con las intenciones del Papa.', 'The official app to pray each day with the Pope’s intentions.')],
    [ResourceKind::App, $t('Hallow', 'Hallow'), null, 'https://hallow.com', $t('Oraciones guiadas, meditaciones, Rosario y lectio divina en audio.', 'Guided prayers, meditations, the Rosary and lectio divina in audio.')],

    // Podcasts and video
    [ResourceKind::Podcast, $t('La Biblia en un año', 'The Bible in a Year'), 'Ascension', 'https://ascensionpress.com', $t('Un episodio diario para leer toda la Biblia en 365 días, con comentario.', 'A daily episode to read the whole Bible in 365 days, with commentary.')],
    [ResourceKind::Video, $t('Word on Fire', 'Word on Fire'), 'Obispo Robert Barron', 'https://www.wordonfire.org', $t('Vídeos, cursos y artículos para presentar la fe en la cultura actual.', 'Videos, courses and articles presenting the faith in today’s culture.')],
    [ResourceKind::Video, $t('Vatican News en YouTube', 'Vatican News on YouTube'), 'Dicasterio para la Comunicación', 'https://www.youtube.com/@VaticanNewsES', $t('Celebraciones del Papa en directo y noticias de la Iglesia.', 'Live papal celebrations and Church news.')],
];
