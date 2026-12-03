<?php
/*
 * Registre des actualités RE2020.
 * Les contenus de type « Actualité » sont gérés ici et affichés sur /actualites/.
 * Règle éditoriale : alternance dossier / actualité tous les 3 jours.
 * Sources : privilégier les sources officielles (RT-RE Bâtiment, Legifrance, CSTB, ADEME), puis la presse BTP reconnue pour le contexte.
 */
$legacy = require __DIR__ . '/actualites-archive.php';
$new = [
    [
        'slug'=>'construction-locaux-non-residentiels-octobre-2026-autorisations-sdes',
        'title'=>'Construction de locaux : 36,6 millions de m² autorisés sur douze mois à fin octobre 2026',
        'excerpt'=>'Le SDES constate un recul de 4,4 % des surfaces autorisées de locaux non résidentiels sur douze mois. Ce que montrent les résultats publiés fin novembre pour le tertiaire et les études RE2020.',
        'date'=>'2026-12-03',
        'source_name'=>'SDES, Construction de locaux : résultats à fin octobre 2026, publication du 27 novembre 2026',
        'source_url'=>'https://www.statistiques.developpement-durable.gouv.fr/construction-de-locaux-resultats-fin-octobre-2026-france-entiere',
        'body'=><<<'HTML'
<p><strong>Le Service des données et études statistiques (SDES) a publié le 27 novembre 2026 les chiffres de la construction de locaux non résidentiels à fin octobre.</strong> Sur les douze mois allant de novembre 2025 à octobre 2026, les surfaces autorisées atteignent <strong>36,6 millions de m²</strong>, soit une baisse de <strong>4,4 %</strong> par rapport aux douze mois précédents. Ces résultats éclairent l'activité des projets de bureaux, commerces, locaux industriels et autres bâtiments non résidentiels, mais ne changent pas les règles de la RE2020.</p>
<h2>9,8 millions de m² autorisés sur les trois derniers mois</h2>
<p>Selon le SDES, les autorisations de construire des locaux non résidentiels enregistrées entre août et octobre 2026 représentent <strong>9,8 millions de m²</strong>. Cette surface recule de <strong>2,3 %</strong> par rapport aux mêmes trois mois de 2025. Il s'agit de surfaces de plancher enregistrées dans la statistique de construction, pas d'un nombre de permis ou de projets.</p>
<p>Le recul sur douze mois est plus marqué que celui du dernier trimestre glissant. Ces deux indicateurs ne racontent pas exactement la même chose : le premier donne une tendance plus longue, tandis que le second rend plus perceptibles les changements récents. Aucun des deux ne permet à lui seul de prédire une reprise ou un ralentissement certain des chantiers futurs.</p>
<h2>Quelles catégories de locaux sont concernées ?</h2>
<p>La publication couvre les locaux <strong>non résidentiels</strong> : le périmètre statistique est plus large que les seuls bureaux ou commerces. Il comprend différentes catégories d'activité, qui peuvent avoir des rythmes de construction contrastés. Il ne faut donc pas appliquer le recul global de 4,4 % à chaque catégorie de bâtiments individuellement sans consulter les tableaux détaillés.</p>
<p>Le SDES publie également des séries sur les surfaces de locaux commencés. Il convient de distinguer les <strong>autorisations</strong>, qui concernent les projets autorisés, des <strong>mises en chantier</strong>, qui correspondent à un autre stade de réalisation. Une autorisation peut être modifiée, différée ou ne pas se traduire immédiatement par le début des travaux.</p>
<h2>Quel lien avec les études RE2020 du tertiaire ?</h2>
<p>Depuis l'extension progressive du champ de la RE2020, plusieurs catégories de bâtiments non résidentiels disposent d'exigences environnementales spécifiques. Mais <strong>la statistique SDES n'est pas une liste des bâtiments soumis à la RE2020</strong> : tous les locaux comptabilisés n'obéissent pas automatiquement au même corpus de règles ni aux mêmes dates d'entrée en application.</p>
<p>Avant de lancer une étude, les professionnels doivent identifier la destination exacte du bâtiment, son usage réglementaire, sa surface, sa configuration et la date pertinente du dépôt de permis. Notre <a href="/reglementaire/re2020-tertiaire-specifique-hotels-commerces-industrie/">dossier sur les bâtiments tertiaires spécifiques depuis 2026</a> aide à distinguer les usages et les obligations. Les <a href="/tarifs-etude-thermique-re-2020/collectif-tertiaire/">prestations d'études RE2020 pour le tertiaire et le collectif</a> permettent de préparer les calculs applicables au projet.</p>
<h2>Ce que ces chiffres changent pour un maître d'ouvrage</h2>
<p>Pour un projet de local professionnel en préparation, la baisse observée ne justifie ni de reporter automatiquement les études, ni de modifier les exigences de conception. Elle invite plutôt à anticiper les arbitrages économiques : coût des matériaux, calendrier, usages énergétiques, enveloppe et choix d'équipements. Une optimisation précoce est généralement plus simple qu'une correction imposée juste avant le dépôt du permis ou en cours de chantier.</p>
<p>Les indicateurs réglementaires à examiner dépendent du projet. Sur les bâtiments relevant de la RE2020, il faut notamment vérifier les exigences de besoin bioclimatique, de consommation et d'impact environnemental dans les conditions définies par les textes applicables. Un résultat statistique national ne donne aucune dérogation à ces calculs.</p>
<h2>Comment exploiter la prochaine publication du SDES ?</h2>
<ul>
<li><strong>Suivre le même périmètre :</strong> comparer des surfaces autorisées sur des périodes et catégories de locaux cohérentes.</li>
<li><strong>Distinguer les étapes :</strong> ne pas confondre autorisations, ouvertures de chantier et bâtiments achevés.</li>
<li><strong>Observer les tendances longues :</strong> une variation de trois mois ne suffit pas pour conclure à une évolution durable de la demande.</li>
<li><strong>Revenir au projet concret :</strong> déterminer la réglementation applicable au bâtiment avant toute hypothèse sur l'étude RE2020.</li>
</ul>
<p>Pour le contexte du logement, retrouvez notre précédente <a href="/actualites/construction-logements-septembre-2026-permis-individuel-collectif/">analyse des autorisations de logements en septembre 2026</a>. Les données de locaux professionnels publiées ici portent sur un autre segment de construction.</p>
<p><strong>Source :</strong> <a href="https://www.statistiques.developpement-durable.gouv.fr/construction-de-locaux-resultats-fin-octobre-2026-france-entiere" target="_blank" rel="noopener">SDES, Construction de locaux : résultats à fin octobre 2026, publié le 27 novembre 2026</a>.</p>
HTML
    ],
    [
        'slug'=>'re2020-arrete-radiateurs-numeriques-chaleur-fatale-novembre-2026',
        'title'=>'RE2020 : un arrêté ouvre le calcul aux radiateurs numériques à récupération de chaleur',
        'excerpt'=>'Publié le 15 novembre 2026, un arrêté adapte la méthode Th-BCE 2020 aux radiateurs numériques valorisant la chaleur d’équipements informatiques. Quels systèmes sont concernés et que vérifier en étude ?',
        'date'=>'2026-11-26',
        'source_name'=>'Légifrance, arrêté du 4 novembre 2026 publié au JO du 15 novembre 2026',
        'source_url'=>'https://www.legifrance.gouv.fr/jorf/id/JORFTEXT000055088913',
        'body'=><<<'HTML'
<p><strong>Un arrêté du 4 novembre 2026, publié au Journal officiel du 15 novembre, modifie la méthode de calcul énergétique de la RE2020 pour tenir compte de radiateurs numériques récupérant la chaleur issue d’équipements informatiques.</strong> Le texte intervient dans le cadre des approbations de systèmes, dites « Titre V », et modifie la partie 16.14 de la méthode Th-BCE 2020. Il ne remplace pas les obligations générales de la RE2020.</p>
<h2>Qu’est-ce qu’un radiateur numérique ?</h2>
<p>Un radiateur numérique récupère la chaleur produite par des équipements informatiques qui réalisent des calculs. Cette chaleur est diffusée dans le local chauffé, avec, selon la conception du système, un appoint et des organes de régulation. Le sujet ne concerne donc pas tous les radiateurs électriques classiques : il s’agit de systèmes particuliers dont le fonctionnement doit être représenté par une méthode adaptée.</p>
<p>Le bénéfice énergétique réel dépend notamment de la disponibilité de la chaleur informatique, de sa valorisation pendant les périodes où le bâtiment a besoin de chauffage et du fonctionnement des équipements complémentaires. L’existence d’une source de chaleur fatale ne suffit pas, à elle seule, à démontrer le respect du Cep, du Cep,nr ou des autres indicateurs d’un projet.</p>
<h2>Que change exactement l’arrêté du 4 novembre 2026 ?</h2>
<p>Le texte approuve une évolution de la modélisation réglementaire des <strong>radiateurs numériques à récupération de chaleur fatale</strong>. Là où la méthode citait auparavant le système Q.rad, la rédaction est élargie et précise le périmètre des systèmes concernés. Dans la partie modifiée figurent notamment <strong>Q.rad, développé par Qarnot Computing, et le radiateur RCE de Hestiia</strong>.</p>
<p>C’est une possibilité nouvelle de modélisation des systèmes visés par le texte, pas une règle générale autorisant l’assimilation de n’importe quel émetteur électrique à une solution de récupération de chaleur. Les hypothèses de saisie doivent correspondre à l’équipement réellement prévu.</p>
<h2>Quels contrôles pour le bureau d’études thermiques ?</h2>
<ul>
<li><strong>Vérifier le champ exact de la méthode :</strong> références de produits et configurations admises dans l’annexe réglementaire.</li>
<li><strong>Identifier le système complet :</strong> génération de chaleur, récupération, régulation, émetteurs et appoint éventuel.</li>
<li><strong>Confirmer la compatibilité logicielle :</strong> la version utilisée par le bureau d’études doit intégrer la méthode modifiée avant toute simulation qui prétend s’appuyer sur ces dispositions.</li>
<li><strong>Analyser les résultats réglementaires :</strong> contrôler les indicateurs énergétiques et environnementaux du bâtiment, sans présumer de la conformité du seul fait du choix de l’équipement.</li>
<li><strong>Préparer les justificatifs :</strong> conserver les données techniques et les hypothèses nécessaires à la cohérence entre conception et réalisation.</li>
</ul>
<p>La <a href="https://rt-re-batiment.developpement-durable.gouv.fr/faq-re2020-042-quelle-est-la-version-du-moteur-de-a576.html" target="_blank" rel="noopener">FAQ officielle RE2020 n°042</a> rappelle l’importance de vérifier les versions du moteur de calcul et des logiciels d’application.</p>
<h2>Chauffage classique, chauffage numérique : ne pas confondre les deux</h2>
<p>Un radiateur à inertie ou à effet Joule transforme l’électricité qu’il consomme en chaleur ; un radiateur numérique exploite aussi de la chaleur issue d’un traitement informatique. La méthode réglementaire distingue les caractéristiques de ces équipements. Pour les solutions ordinaires, notre <a href="/equipements-solutions-techniques/radiateurs-electriques-inertie-re2020-conformite-appoint/">dossier sur les radiateurs électriques à inertie en RE2020</a> détaille les difficultés possibles de conformité et les variantes à étudier.</p>
<p>La nouvelle disposition ne crée pas une obligation d’installer un radiateur numérique. Elle n’exonère pas non plus d’étudier l’enveloppe, la ventilation, le confort d’été ni le bilan carbone des composants, qui restent des éléments structurants de la RE2020.</p>
<h2>À retenir avant de choisir un système</h2>
<p><strong>Le texte du 4 novembre 2026 est une évolution ciblée de la méthode de calcul</strong>, et non une réforme globale des seuils RE2020. Pour un projet neuf, il faut confirmer que la solution envisagée figure bien dans le périmètre de l’arrêté, que l’éditeur de logiciel prend en charge la méthode et que le résultat de l’étude demeure conforme dans son ensemble.</p>
<p>Pour vérifier un projet de maison, consultez nos <a href="/tarifs-etude-thermique-re-2020/maison-individuelle-extensions/">études RE2020 pour maisons et extensions</a>. Les opérations plus complexes peuvent être étudiées via nos <a href="/tarifs-etude-thermique-re-2020/collectif-tertiaire/">prestations collectif et tertiaire</a>.</p>
<p><strong>Source :</strong> <a href="https://www.legifrance.gouv.fr/jorf/id/JORFTEXT000055088913" target="_blank" rel="noopener">arrêté du 4 novembre 2026, JO du 15 novembre 2026, Légifrance</a> ; <a href="https://rt-re-batiment.developpement-durable.gouv.fr/faq-re2020-042-quelle-est-la-version-du-moteur-de-a576.html" target="_blank" rel="noopener">portail RT-RE Bâtiment, FAQ n°042</a>.</p>
HTML
    ],
    [
        'slug'=>'construction-logements-septembre-2026-permis-individuel-collectif',
        'title'=>'Construction neuve : les permis de logements progressent de 1,2 % en septembre 2026',
        'excerpt'=>'Selon le SDES, 31 428 logements ont été autorisés en septembre 2026 : +1,2 % sur un mois, avec des évolutions opposées pour l’individuel et le collectif.',
        'date'=>'2026-11-12',
        'source_name'=>'SDES, Construction de logements : résultats à fin septembre 2026, publié le 28 octobre 2026',
        'source_url'=>'https://www.statistiques.developpement-durable.gouv.fr/construction-de-logements-resultats-fin-septembre-2026-france-entiere',
        'body'=><<<'HTML'
<p><strong>Le Service des données et études statistiques (SDES) a publié le 28 octobre 2026 ses résultats de la construction de logements à fin septembre.</strong> En septembre, 31 428 logements ont été autorisés en France, soit une progression de 1,2 % par rapport à août, en données corrigées des variations saisonnières et des jours ouvrables. Derrière cette hausse modérée, les logements individuels et collectifs suivent des trajectoires différentes.</p>
<h2>31 428 autorisations en septembre, mais des contrastes selon les projets</h2>
<p>Le SDES observe une <strong>hausse de 5,3 % des autorisations de logements collectifs</strong>, tandis que les <strong>autorisations de logements individuels diminuent de 5,5 %</strong> sur le mois. Ces pourcentages portent sur les variations mensuelles de séries corrigées, et non sur la part respective de chaque catégorie dans les permis délivrés.</p>
<p>Cette distinction importe pour les professionnels de la construction : une évolution nationale légèrement positive ne signifie pas que tous les segments de marché progressent au même rythme. Les constructeurs de maisons individuelles, les promoteurs et les bureaux d'études peuvent connaître des dynamiques de commandes très différentes.</p>
<h2>Quelle tendance sur douze mois ?</h2>
<p>Sur la période <strong>d'octobre 2025 à septembre 2026</strong>, 377 834 logements ont été autorisés, soit 9,1 % de moins que la moyenne des cinq années précédentes, d'après la publication statistique. Le SDES estime également à 28 682 le nombre de logements mis en chantier pendant le seul mois de septembre 2026.</p>
<p>Les autorisations donnent une indication sur les projets en préparation, mais elles ne sont pas assimilables aux mises en chantier ni aux logements effectivement achevés. Il faut donc éviter d'en déduire mécaniquement un volume immédiat d'études thermiques ou de contrôles réglementaires.</p>
<h2>Quelles conséquences pour les études RE2020 ?</h2>
<p>Ces statistiques <strong>ne modifient aucune exigence de la RE2020</strong>. Elles éclairent plutôt l'activité potentielle des maîtres d'ouvrage et les différences entre les typologies de projets. Pour chaque permis, la réglementation applicable demeure à analyser selon la nature du bâtiment, son usage et les dates réglementaires pertinentes.</p>
<p>En maison individuelle, l'étude de conception permet notamment de vérifier le Bbio et les autres indicateurs applicables, en lien avec l'enveloppe et les systèmes envisagés. Retrouvez notre page <a href="/tarifs-etude-thermique-re-2020/maison-individuelle-extensions/">études RE2020 maison individuelle</a>. Pour les opérations collectives ou tertiaires, consultez les <a href="/tarifs-etude-thermique-re-2020/collectif-tertiaire/">prestations RE2020 collectif et tertiaire</a>.</p>
<h2>Comment utiliser ces chiffres dans une veille professionnelle ?</h2>
<ul><li>Suivre séparément les autorisations de maisons individuelles et celles des logements collectifs.</li><li>Comparer les données mensuelles avec une période plus longue, plutôt que d'interpréter un mois isolé.</li><li>Distinguer permis autorisés, chantiers commencés et opérations terminées.</li><li>Ne pas confondre évolution du marché et modification réglementaire.</li></ul>
<p>Les <a href="/actualites/">actualités RE2020</a> complètent nos <a href="/dossiers-decryptages-re2020/">dossiers techniques</a> pour suivre à la fois la réglementation et le contexte de la construction neuve.</p>
<p><strong>Source :</strong> <a href="https://www.statistiques.developpement-durable.gouv.fr/construction-de-logements-resultats-fin-septembre-2026-france-entiere" target="_blank" rel="noopener">SDES, construction de logements : résultats à fin septembre 2026 (28 octobre 2026)</a>.</p>
HTML
    ],
    [
        'slug'=>'guide-cerema-re2020-version-septembre-2026-tertiaire',
        'title'=>'RE2020 : le guide Cerema actualisé intègre les évolutions de 2026',
        'excerpt'=>'Le guide Cerema mis à jour le 17 septembre 2026 rassemble les évolutions de la RE2020, notamment pour les bâtiments tertiaires spécifiques et industriels.',
        'date'=>'2026-11-05',
        'source_name'=>'Portail officiel RT-RE Bâtiment, 17 septembre 2026',
        'source_url'=>'https://rt-re-batiment.developpement-durable.gouv.fr/re2020-guide-cerema-mise-a-jour-du-17-septembre-a1245.html',
        'body'=><<<'HTML'
<p><strong>Le Cerema a actualisé son guide consacré à la réglementation environnementale RE2020 le 17 septembre 2026.</strong> La nouvelle version intègre les textes publiés en 2026, notamment ceux concernant l'extension de la réglementation à de nouvelles catégories de bâtiments et les premiers ajustements apportés après son évaluation.</p>
<h2>Pourquoi une nouvelle version du guide ?</h2>
<p>La RE2020 a progressivement été étendue au-delà des premiers bâtiments concernés. La mise à jour du Cerema rassemble les éléments nécessaires pour comprendre ces évolutions dans un document d'accompagnement de référence.</p>
<h2>Les bâtiments tertiaires spécifiques et industriels</h2>
<p>Le portail officiel indique que le guide prend en compte les textes de janvier et mars 2026 qui élargissent le champ d'application aux bâtiments ou parties de bâtiments d'activités tertiaires spécifiques, industriels et artisanaux. Pour chaque opération, la catégorie de bâtiment et la date du dépôt restent déterminantes.</p>
<h2>Les ajustements de mars 2026</h2>
<p>Le guide intègre également les mesures prises à la suite du rapport d'évaluation de la RE2020. Elles concernent certains paramètres et situations réglementaires. Il convient de consulter les textes applicables plutôt que d'en déduire un assouplissement général.</p>
<h2>Comment utiliser ce document au stade du permis ?</h2>
<ul><li>Identifier l'usage réglementaire du bâtiment et ses éventuelles parties distinctes.</li><li>Vérifier le calendrier d'application correspondant au projet.</li><li>Contrôler les données à transmettre au bureau d'études : surfaces, plans et systèmes.</li><li>Relire les attestations et résultats dans la version de la méthode applicable.</li></ul>
<h2>Guide pédagogique et textes opposables</h2>
<p>Un guide permet de comprendre les principes et d'illustrer la réglementation ; il ne remplace pas les décrets, arrêtés et méthodes en vigueur. En cas d'écart, les textes officiels prévalent.</p>
<h2>Un enjeu pour le collectif et le tertiaire</h2>
<p>Ces évolutions justifient d'anticiper l'étude énergétique et environnementale avant de figer le projet. KeePlanet accompagne les maîtres d'ouvrage sur les <a href="/tarifs-etude-thermique-re-2020/collectif-tertiaire/">études RE2020 collectives et tertiaires</a>. Retrouvez aussi notre <a href="/reglementaire/re2020-tertiaire-specifique-hotels-commerces-industrie/">dossier sur le tertiaire spécifique</a>.</p>
<p><strong>Source :</strong> <a href="https://rt-re-batiment.developpement-durable.gouv.fr/re2020-guide-cerema-mise-a-jour-du-17-septembre-a1245.html">Portail officiel RT-RE Bâtiment, guide Cerema mis à jour le 17 septembre 2026</a>.</p>
HTML,
    ],
    [
        'slug'=>'re2020-ministere-rappelle-objectifs-page-mise-a-jour-septembre-2026',
        'title'=>'RE2020 : le ministère actualise sa présentation des exigences et objectifs',
        'excerpt'=>'Mise à jour le 18 septembre 2026, la page ministérielle rappelle les trois objectifs structurants de la RE2020 et les points à vérifier selon chaque opération.',
        'date'=>'2026-10-28',
        'source_name'=>'Ministère de la Transition écologique, page mise à jour le 18 septembre 2026',
        'source_url'=>'https://www.ecologie.gouv.fr/politiques-publiques/reglementation-environnementale-re2020',
        'body'=><<<'HTML'
<p><strong>Le ministère de la Transition écologique a mis à jour le 18 septembre 2026 sa page de référence consacrée à la RE2020.</strong> Le texte rappelle que la réglementation environnementale des bâtiments neufs repose sur trois objectifs complémentaires : réduire les consommations, diminuer l'impact carbone et améliorer le confort d'été.</p>
<h2>Trois dimensions à examiner ensemble</h2>
<p>Un projet peut présenter de bonnes consommations tout en étant plus difficile à optimiser sur le carbone des produits et équipements. À l'inverse, un choix constructif favorable à l'ACV peut affecter d'autres paramètres. Une conformité sérieuse examine donc les indicateurs conjointement.</p>
<h2>La performance énergétique</h2>
<p>Le Bbio mesure les besoins bioclimatiques conventionnels. Les indicateurs Cep et Cep,nr caractérisent différentes dimensions de la consommation énergétique. Ils répondent à des règles et à des seuils propres au projet.</p>
<p>Notre dossier sur <a href="/reglementaire/difference-cep-cepnr-calcul-re2020/">le Cep et le Cep,nr</a> présente les principales distinctions.</p>
<h2>Le carbone sur le cycle de vie</h2>
<p>Le volet environnemental tient compte des produits de construction, équipements et autres contributeurs selon la méthode réglementaire. Il repose notamment sur des données environnementales dont il faut vérifier la correspondance avec les solutions réellement prévues.</p>
<h2>Le confort en période chaude</h2>
<p>La réglementation vise également à limiter les surchauffes estivales. Orientation, vitrages, occultations et ventilation peuvent faire varier les degrés-heures. Notre <a href="/equipements-solutions-techniques/protections-solaires-re2020-confort-ete-dh/">dossier consacré aux protections solaires</a> détaille les leviers à étudier.</p>
<h2>Ce que doit vérifier un porteur de projet</h2>
<ul><li>La catégorie de bâtiment concernée et la réglementation applicable à sa date de dépôt.</li><li>La cohérence entre les plans, les équipements choisis et les hypothèses de calcul.</li><li>La conformité simultanée de tous les indicateurs exigés.</li><li>La prise en compte des modifications en cours de chantier.</li></ul>
<p><strong>Source :</strong> <a href="https://www.ecologie.gouv.fr/politiques-publiques/reglementation-environnementale-re2020">ministère de la Transition écologique, page RE2020 mise à jour le 18 septembre 2026</a>.</p>
HTML,
    ],
    [
        'slug'=>'faq-re2020-mise-a-jour-8-octobre-2026',
        'title'=>'RE2020 : plusieurs FAQ officielles mises à jour le 8 octobre 2026',
        'excerpt'=>'Le portail RT-RE Bâtiment a actualisé ses questions fréquentes RE2020 le 8 octobre : un point de repère utile pour la saisie et les contrôles réglementaires.',
        'date'=>'2026-10-20',
        'source_name'=>'Portail officiel RT-RE Bâtiment',
        'source_url'=>'https://rt-re-batiment.developpement-durable.gouv.fr/?page=recherche&recherche=2026&tri=datedesc',
        'body'=><<<'HTML'
<p><strong>Le portail officiel RT-RE Bâtiment a publié ou actualisé plusieurs questions fréquentes RE2020 le 8 octobre 2026.</strong> Ces fiches apportent des précisions utiles aux bureaux d'études et aux acteurs de la construction sur la lecture des exigences et certaines situations de calcul.</p>
<h2>Une nouvelle série de précisions officielles</h2>
<p>La liste des résultats publiés le 8 octobre comprend notamment la FAQ RE2020 n°229 sur la saisie d'un émetteur équivalent dans le calcul réglementaire. D'autres fiches existantes, notamment sur les exigences de moyens et le traitement de certains bâtiments, présentent également une mise à jour à cette date.</p>
<h2>Pourquoi consulter ces FAQ avant de figer une étude ?</h2>
<p>Les règles de la RE2020 reposent sur des textes, des méthodes de calcul et des documents d'accompagnement. Les réponses officielles aux questions fréquentes précisent l'application des conventions à des cas qui ne sont pas toujours intuitifs. Elles sont donc particulièrement utiles lorsqu'une modélisation produit un résultat inattendu.</p>
<h2>Les points de vigilance pour un maître d'ouvrage</h2>
<ul><li>Vérifier que les systèmes réellement prévus sont correctement caractérisés dans l'étude.</li><li>Comparer les hypothèses retenues avec les plans et les fiches techniques disponibles.</li><li>Demander au thermicien si une question officielle récente concerne le cas étudié.</li><li>Conserver la traçabilité des variantes et des données saisies avant la fin du chantier.</li></ul>
<h2>Un document d'aide ne remplace pas les textes réglementaires</h2>
<p>Les FAQ permettent de comprendre des cas d'application mais ne doivent pas être prises pour une dispense générale de conformité. La version des textes applicable dépend notamment de la nature du bâtiment et des dates du projet. Il est prudent de consulter la fiche complète et ses éventuelles références réglementaires.</p>
<h2>Où trouver les FAQ à jour ?</h2>
<p>Le <a href="https://rt-re-batiment.developpement-durable.gouv.fr/?page=recherche&recherche=2026&tri=datedesc">moteur de recherche du portail RT-RE Bâtiment</a> affiche les mises à jour du 8 octobre 2026. Consultez également nos guides sur les <a href="/reglementaire/difference-cep-cepnr-calcul-re2020/">indicateurs Cep et Cep,nr</a> et sur les <a href="/reglementaire/verification-ventilation-re2020-protocole-fin-chantier/">contrôles de ventilation</a> pour préparer votre dossier.</p>
<p><strong>Source :</strong> ministère chargé de la construction, portail RT-RE Bâtiment, résultats et fiches mis à jour le 8 octobre 2026.</p>
HTML,
    ],
    [
        'slug' => 'observatoire-re2020-keeplanet-978-etudes-3e-trimestre-2026',
        'title' => 'RE2020 : ce que révèlent 978 études analysées au 3e trimestre 2026',
        'excerpt' => 'L’Observatoire RE2020 analyse 978 études conformes réalisées entre juillet et septembre 2026 : marges sur le Cep, surfaces, isolation, chauffage et ventilation.',
        'date' => '2026-10-12',
        'source_name' => 'RE Bâtiment — Observatoire RE2020, 3e trimestre 2026',
        'source_url' => 'https://re-batiment.fr/observatoire/re2020-ce-que-revelent-les-978-etudes-analysees-au-3e-trimestre-2026/',
        'secondary_source_url' => 'https://re-batiment.fr/observatoire-reglementation-environnementale/rapports-trimestriels-de-lobservatoire-de-la-re-2020/',
        'body' => <<<'HTML'
<p><strong>Le nouvel Observatoire RE2020 porte sur 978 études thermiques conformes réalisées entre juillet et septembre 2026.</strong> Cette photographie issue des études KeePlanet permet de suivre les solutions réellement retenues dans les projets et les marges observées par rapport aux exigences réglementaires.</p>
<h2>978 études RE2020 analysées au troisième trimestre</h2>
<p>L’échantillon regroupe 978 études conformes réalisées au 3e trimestre 2026. Il ne représente pas l’ensemble du marché français, mais il permet d’observer les tendances d’un volume important de projets étudiés selon une méthodologie homogène.</p>
<h2>Des consommations Cep qui conservent une marge sur les seuils</h2>
<p>Selon les zones climatiques, les consommations Cep observées restent inférieures aux maxima réglementaires de <strong>30,71 % à 35,80 %</strong>. Cette marge moyenne ne signifie pas qu’un projet est automatiquement simple à valider : les résultats dépendent notamment de la géométrie, de l’enveloppe, des systèmes et de la zone climatique.</p>
<p>Pour comprendre la différence entre les indicateurs énergétiques, consultez notre dossier sur le <a href="/reglementaire/difference-cep-cepnr-calcul-re2020/">Cep et le Cep,nr en RE2020</a>.</p>
<h2>La surface moyenne des projets progresse</h2>
<p>La surface habitable moyenne atteint <strong>130,79 m²</strong>, contre 126,56 m² au trimestre précédent, soit une hausse de 3,34 %. La taille d’un projet intervient dans plusieurs modulations réglementaires : elle doit donc être analysée avec les autres caractéristiques du bâtiment plutôt qu’isolément.</p>
<h2>Une isolation élevée des planchers hauts</h2>
<p>Les résistances thermiques moyennes observées sur les planchers hauts se situent entre <strong>9,49 et 9,71 m²·K/W</strong> selon les zones. Ces valeurs illustrent le niveau d’isolation couramment rencontré dans l’échantillon, sans constituer pour autant une valeur réglementaire à reproduire systématiquement.</p>
<h2>Le chauffage thermodynamique reste largement dominant</h2>
<p>Les solutions thermodynamiques représentent <strong>94,64 %</strong> des systèmes de chauffage dans les zones froides et <strong>82,35 %</strong> dans les zones moyennes de l’échantillon. Le choix d’une pompe à chaleur doit toutefois rester cohérent avec l’enveloppe, les besoins, le dimensionnement et les autres indicateurs du projet.</p>
<p>Notre dossier consacré aux <a href="/equipements-solutions-techniques/pompe-a-chaleur-re2020-interdiction-effet-joule/">pompes à chaleur en RE2020</a> revient sur les principaux points de vigilance.</p>
<h2>La double flux progresse dans les zones moyennes</h2>
<p>La part de ventilation double flux observée dans les zones moyennes passe de <strong>5,84 % à 10,38 %</strong> entre le trimestre précédent et le troisième trimestre. Cette progression reste à interpréter projet par projet : une double flux n’est pas automatiquement la meilleure solution et son intérêt dépend notamment de l’enveloppe, des débits, des auxiliaires et de l’usage du bâtiment.</p>
<h2>Ce que ces chiffres peuvent — et ne peuvent pas — dire</h2>
<p>L’Observatoire donne des repères sur les choix constatés dans les études analysées. Il ne remplace pas un calcul réglementaire et ne fournit pas de « recette » universelle : deux bâtiments de surface proche peuvent nécessiter des solutions différentes selon leur orientation, leur compacité, leur zone climatique et leurs équipements.</p>
<p>Pour situer votre projet, KeePlanet réalise les études RE2020 pour les <a href="/tarifs-etude-thermique-re-2020/maison-individuelle-extensions/"><strong>maisons et extensions</strong></a> ainsi que pour les <a href="/tarifs-etude-thermique-re-2020/collectif-tertiaire/"><strong>bâtiments collectifs et tertiaires</strong></a>.</p>
HTML
    ],
    [
        'slug' => 'inies-donnees-fin-vie-emballages-octobre-2026',
        'title' => 'INIES actualise les données de fin de vie des emballages en octobre 2026',
        'excerpt' => 'INIES a annoncé le 2 octobre 2026 la disponibilité de données actualisées sur la fin de vie des emballages et d’un rapport associé, un sujet directement lié aux données environnementales du bâtiment.',
        'date' => '2026-10-04',
        'source_name' => 'INIES — données fin de vie des emballages',
        'source_url' => 'https://www.inies.fr/nouvelles-donnees-fin-de-vie-des-emballages-la-version-actualisee-est-disponible/',
        'secondary_source_url' => 'https://www.inies.fr/ressources-faq/ressources-documentaires/',
        'body' => <<<'HTML'
<p><strong>INIES a annoncé le 2 octobre 2026 la mise à disposition d’une version actualisée des données de fin de vie des emballages.</strong> Le rapport associé a également été mis à jour. Cette publication intéresse directement les acteurs qui produisent et exploitent les données environnementales du bâtiment.</p>
<h2>Que vient de publier INIES ?</h2>
<p>INIES indique que les données de fin de vie des emballages ont été actualisées. Pour obtenir les nouvelles données et le rapport associé, l’organisme demande la transmission des conditions d’utilisation signées selon la procédure indiquée sur son site.</p>
<h2>Pourquoi ce sujet concerne-t-il l’ACV bâtiment ?</h2>
<p>Les déclarations environnementales décrivent les impacts d’un produit ou d’un équipement selon leur périmètre et leurs scénarios de cycle de vie. Les emballages peuvent faire partie des flux pris en compte. La base INIES rassemble notamment les FDES des produits de construction, les PEP des équipements et les autres données utilisées pour le volet environnemental de la RE2020.</p>
<h2>Faut-il recalculer les études RE2020 ?</h2>
<p>L’annonce du 2 octobre ne dit pas qu’une étude déjà réalisée doit être recalculée. Elle porte sur la disponibilité de données actualisées. L’effet éventuel dépendra des déclarations utilisées et de l’intégration de ces données par les acteurs concernés.</p>
<p>Il serait donc incorrect d’attribuer à cette mise à jour un gain carbone identique pour tous les projets. Lorsqu’un projet est proche d’un seuil, il faut vérifier la donnée environnementale réellement sélectionnée, son domaine de validité et les hypothèses du calcul.</p>
<h2>Une donnée environnementale à regarder de près</h2>
<p>Cette actualisation rappelle que l’ACV RE2020 repose sur des données qui évoluent. Le choix d’une FDES ou d’un PEP adapté au produit réellement prévu peut modifier l’analyse. Notre dossier sur une <a href="/equipements-solutions-techniques/pac-conforme-cep-non-conforme-acv-re2020-fluide-frigorigene/">PAC conforme au Cep mais pénalisante en ACV</a> montre pourquoi performance énergétique et performance carbone doivent être analysées séparément.</p>
<h2>Faire analyser l’ACV de votre projet</h2>
<p>KeePlanet réalise les études environnementales RE2020 et analyse les contributeurs de l’Ic construction. Retrouvez nos <a href="/tarifs-etude-thermique-re-2020/maison-individuelle-extensions/"><strong>prestations RE2020 maison</strong></a> ou nos <a href="/tarifs-etude-thermique-re-2020/collectif-tertiaire/"><strong>études collectif et tertiaire</strong></a>.</p>
HTML
    ],
    [
        'slug' => 'construction-neuve-septembre-2026-permis-logements',
        'title' => 'Construction neuve : permis et perspectives restent fragiles en septembre 2026',
        'excerpt' => 'Les derniers indicateurs disponibles montrent une construction neuve toujours fragile à la rentrée 2026, avec des autorisations en baisse en juillet et des perspectives dégradées dans le logement neuf.',
        'date' => '2026-09-28',
        'source_name' => 'SDES — La construction neuve',
        'source_url' => 'https://www.statistiques.developpement-durable.gouv.fr/la-construction-neuve',
        'secondary_source_url' => 'https://www.insee.fr/fr/statistiques/9054797',
        'body' => <<<'HTML'
<p><strong>La rentrée 2026 confirme une situation encore fragile pour la construction neuve.</strong> Les dernières données disponibles montrent des autorisations de logements en baisse en juillet et des perspectives d’activité moins favorables en septembre.</p>
<h2>29 577 logements autorisés en juillet 2026</h2>
<p>Le SDES indique qu’en juillet 2026, <strong>29 577 logements ont été autorisés</strong> en France entière. En données corrigées des variations saisonnières et des jours ouvrables, le volume recule de <strong>2,5 % par rapport à juin</strong>.</p>
<h2>Les perspectives du logement neuf se replient en septembre</h2>
<p>L’Insee indique le 24 septembre que le climat des affaires dans le bâtiment reste à <strong>96</strong>, sous sa moyenne de long terme de 100. Pour le logement neuf, le solde d’opinion sur l’activité prévue passe de <strong>-15,1 en août à -23,1 en septembre</strong>.</p>
<h2>Un recul récent des permis à surveiller</h2>
<p>La Fédération Française du Bâtiment relève dans sa note de conjoncture de septembre un recul de <strong>8,0 % des permis sur les trois derniers mois</strong>, avec une baisse de <strong>16,6 % dans le collectif</strong>. Ces données décrivent une conjoncture et ne modifient pas les exigences RE2020 applicables aux projets.</p>
<h2>Quel impact pour un projet RE2020 ?</h2>
<p>Le ralentissement du marché ne change ni le <a href="/reglementaire/difference-cep-cepnr-calcul-re2020/">Cep et le Cep,nr</a>, ni le Bbio, ni les exigences carbone. Il renforce en revanche l’intérêt de sécuriser les choix techniques tôt afin de limiter les reprises de conception et de maîtriser le budget.</p>
<p>Pour les opérations collectives et tertiaires, consultez aussi notre dossier sur la <a href="/reglementaire/re2020-tertiaire-specifique-hotels-commerces-industrie/">RE2020 des bâtiments tertiaires spécifiques</a>.</p>
<h2>De nouvelles données attendues fin septembre</h2>
<p>Le SDES annonce pour le 29 septembre les résultats de la construction de logements et de locaux à fin août. Ils permettront de voir si le recul observé en juillet se prolonge.</p>
<h2>Faire chiffrer votre étude RE2020</h2>
<p>KeePlanet réalise les études énergétiques et environnementales RE2020. Pour un projet collectif ou tertiaire, vous pouvez <a href="/devis-en-ligne/"><strong>générer votre devis en ligne</strong></a>. Pour une maison ou une extension, consultez nos <a href="/tarifs-etude-thermique-re-2020/maison-individuelle-extensions/">offres dédiées</a>.</p>
HTML
    ],
    [
        'slug' => 'guide-re2020-cerema-mise-a-jour-septembre-2026',
        'title' => 'Guide RE2020 Cerema : nouvelle mise à jour de septembre 2026',
        'excerpt' => 'Le guide RE2020 DHUP/Cerema a été actualisé le 17 septembre 2026. Il intègre l’extension aux bâtiments tertiaires spécifiques et industriels ainsi que les ajustements réglementaires de 2026.',
        'date' => '2026-09-22',
        'source_name' => 'RT-RE Bâtiment — Guide Cerema, mise à jour du 17 septembre 2026',
        'source_url' => 'https://rt-re-batiment.developpement-durable.gouv.fr/re2020-guide-cerema-mise-a-jour-du-17-septembre-a1245.html',
        'secondary_source_url' => 'https://rt-re-batiment.developpement-durable.gouv.fr/textes-en-version-consolidee-a617.html',
        'body' => <<<'HTML'
<p><strong>Le guide RE2020 DHUP/Cerema vient d’être actualisé.</strong> Le portail officiel RT-RE Bâtiment a annoncé le <strong>17 septembre 2026</strong> une nouvelle version du document d’accompagnement de la réglementation environnementale. Cette mise à jour rassemble notamment les évolutions intervenues en 2026 et constitue un point de repère utile pour les maîtres d’ouvrage, architectes, bureaux d’études et entreprises.</p>
<p>Cette publication intervient après plusieurs changements importants : extension de la RE2020 à de nouveaux usages tertiaires, industriels et artisanaux, ajustements issus du retour d’expérience de la réglementation et évolution des textes applicables. Pour KeePlanet, l’intérêt du nouveau guide est surtout opérationnel : disposer d’une lecture actualisée avant de figer les hypothèses d’une étude thermique ou environnementale.</p>
<h2>Une mise à jour qui intègre l’extension de la RE2020 en 2026</h2>
<p>Le portail RT-RE Bâtiment précise que cette version prend en compte les textes ayant étendu le périmètre de la RE2020 aux bâtiments d’activités tertiaires spécifiques ainsi qu’aux bâtiments industriels et artisanaux. Depuis le <strong>1er mai 2026</strong>, la réglementation concerne notamment de nouveaux usages comme les hôtels, restaurants, commerces, établissements de santé, EHPAD, gymnases, bâtiments industriels ou artisanaux et aérogares.</p>
<p>Pour approfondir ce point, KeePlanet a consacré un dossier complet à la <a href="/reglementaire/re2020-tertiaire-specifique-hotels-commerces-industrie/">RE2020 des hôtels, commerces, restaurants et bâtiments industriels</a>.</p>
<h2>Les ajustements RE2020 de 2026 sont également intégrés</h2>
<p>La nouvelle édition du guide tient également compte des textes adoptés à la suite de l’évaluation de la RE2020. L’objectif est de remettre les explications pratiques en cohérence avec le cadre réglementaire actuellement applicable, alors que plusieurs modifications sont intervenues au cours de l’année.</p>
<p>C’est un point important pour les projets dont le permis est déposé en 2026 : la date du dépôt peut déterminer la version des exigences à appliquer. Le portail officiel met d’ailleurs à disposition des textes consolidés par période afin d’identifier le bon cadre réglementaire.</p>
<h2>Pourquoi cette mise à jour est utile aux porteurs de projet ?</h2>
<p>Un guide n’a pas la même valeur juridique que le Code de la construction et de l’habitation, un décret ou un arrêté. Il permet en revanche de mieux comprendre la logique de la RE2020, ses indicateurs et son application concrète. Il complète donc utilement les textes officiels sans s’y substituer.</p>
<p>Pour un projet neuf, cette lecture doit être rapprochée des résultats du calcul réglementaire : <a href="/reglementaire/difference-cep-cepnr-calcul-re2020/">Cep et Cep,nr</a>, Bbio, confort d’été, mais aussi analyse du cycle de vie et indicateurs carbone. Les données environnementales utilisées pour l’ACV restent également un sujet central ; notre dossier explique le rôle des <a href="/reglementaire/fdes-donnees-environnementales-acv-carbone/">FDES dans le calcul carbone RE2020</a>.</p>
<h2>Une réglementation à vérifier à la date du permis</h2>
<p>La succession des évolutions en 2026 rappelle une règle essentielle : il ne faut pas appliquer mécaniquement à un projet les hypothèses utilisées quelques mois auparavant sur une autre opération. Usage du bâtiment, surface, date de dépôt du permis et caractéristiques techniques doivent être vérifiés avant de lancer le calcul.</p>
<p>Cette vigilance est particulièrement importante pour les opérations tertiaires désormais intégrées au périmètre RE2020 et pour les projets situés à proximité d’une date d’évolution réglementaire.</p>
<h2>Faire sécuriser son étude RE2020</h2>
<p>KeePlanet accompagne les maîtres d’ouvrage, architectes et constructeurs dans l’application de la RE2020, de l’étude au permis jusqu’aux vérifications de fin de chantier. Pour une maison ou une extension, consultez nos <a href="/tarifs-etude-thermique-re-2020/maison-individuelle-extensions/"><strong>prestations RE2020 maison individuelle</strong></a>. Pour un immeuble collectif ou un bâtiment tertiaire, demandez une <a href="/tarifs-etude-thermique-re-2020/collectif-tertiaire/"><strong>étude RE2020 collectif / tertiaire</strong></a>.</p>
HTML
    ],
    [
        'slug' => 'fin-gaz-construction-neuve-2027-decret-2026-863',
        'title' => 'Fin du gaz dans la construction neuve : ce que change le décret n° 2026-863 dès 2027',
        'excerpt' => 'Le décret n° 2026-863 du 12 septembre 2026 encadre l’installation d’équipements fortement émetteurs dans les bâtiments neufs. Logements, bâtiments publics, tertiaire : calendrier, seuil de 79 gCO2e/kWh et exemptions à connaître.',
        'date' => '2026-09-16',
        'source_name' => 'RT-RE Bâtiment — Fin du gaz dans la construction neuve',
        'source_url' => 'https://rt-re-batiment.developpement-durable.gouv.fr/fin-du-gaz-dans-la-construction-neuve-a1243.html',
        'secondary_source_url' => 'https://www.legifrance.gouv.fr/jorf/id/JORFTEXT000054834875',
        'body' => <<<'HTML'
<p><strong>Une nouvelle étape de décarbonation de la construction neuve vient d’être fixée par voie réglementaire.</strong> Le décret n° 2026-863 du 12 septembre 2026, publié au Journal officiel, introduit des exigences de performance environnementale pour l’installation des équipements de chauffage, de refroidissement et de production d’eau chaude sanitaire. Pour les logements neufs, les nouvelles dispositions entrent en vigueur dès le <strong>1er janvier 2027</strong>.</p>
<p>Le sujet prolonge directement la trajectoire engagée avec la RE2020. Dans les faits, les chaudières gaz utilisées comme chauffage principal sont déjà devenues très difficiles à intégrer en construction neuve sous l’effet des seuils énergie et carbone. Le nouveau texte va plus loin en traitant explicitement l’installation d’équipements dépassant un niveau d’émissions déterminé, y compris lorsque le gaz n’est utilisé qu’en appoint.</p>
<h2>Un seuil fixé à 79 gCO2e/kWh</h2>
<p>Le décret introduit dans le Code de la construction et de l’habitation une interdiction d’installer certains équipements lorsque leur niveau d’émissions de gaz à effet de serre dépasse <strong>79 gCO2e/kWh</strong>. Le portail officiel RT-RE Bâtiment précise que cette valeur correspond au seuil réglementaire d’émissions retenu pour l’électricité.</p>
<p>Cette évolution ne doit pas être confondue avec un simple changement d’indicateur RE2020. Il s’agit d’une exigence portant directement sur les équipements pouvant être installés dans les constructions concernées. Un projet peut donc devoir intégrer cette contrainte en plus de la vérification habituelle du <a href="/reglementaire/difference-cep-cepnr-calcul-re2020/">Cep et du Cep,nr</a>, de l’impact carbone de l’énergie et des autres exigences RE2020.</p>
<h2>Quel calendrier pour les bâtiments neufs ?</h2>
<p>L’application est progressive selon l’usage du bâtiment. Le portail réglementaire indique une entrée en vigueur au <strong>1er janvier 2027 pour les constructions de logements</strong>, au <strong>1er janvier 2028 pour les bâtiments publics</strong>, puis au <strong>1er janvier 2030 pour les autres bâtiments</strong>.</p>
<p>Pour les maîtres d’ouvrage et concepteurs, cette progressivité rend la date du projet particulièrement importante. Un système envisagé aujourd’hui peut ne plus être admissible pour une opération dont la construction relève de la nouvelle échéance. Les choix énergétiques doivent donc être sécurisés suffisamment tôt, notamment pour les opérations collectives et tertiaires ayant des phases de conception longues.</p>
<h2>Pourquoi parler de « fin du gaz » alors que la RE2020 le pénalisait déjà ?</h2>
<p>La RE2020 a fortement réduit la place des énergies fossiles grâce à ses exigences de consommation et de carbone. Selon RT-RE Bâtiment, les chaudières gaz comme système principal sont déjà interdites en pratique depuis 2022 en maison individuelle et depuis 2025 en logement collectif. En revanche, certains <strong>appoints gaz pour le chauffage ou l’eau chaude sanitaire</strong> restaient possibles.</p>
<p>Le décret de septembre 2026 ferme progressivement cette possibilité dans la construction neuve. Pour une étude thermique, cela renforce l’intérêt d’étudier dès l’amont des solutions compatibles avec la trajectoire réglementaire : pompe à chaleur, réseau de chaleur adapté ou autres systèmes bas carbone selon la configuration du projet.</p>
<h2>Des exemptions sont prévues</h2>
<p>Le texte n’instaure pas une interdiction sans exception. Le portail officiel mentionne notamment des exemptions pour les <strong>systèmes utilisés en secours</strong>, certains systèmes techniques <strong>raccordés à des réseaux de chaleur</strong> et les bâtiments soumis à des servitudes de sol ou de propriété particulières rendant la mesure impossible à mettre en œuvre.</p>
<p>Une dérogation vise également certaines extensions de surface réduite lorsqu’elles sont raccordées au système énergétique existant : le portail RT-RE Bâtiment indique une surface inférieure à <strong>150 m² ou 30 % de la surface initiale du bâtiment</strong>. L’éligibilité doit être vérifiée au cas par cas et ne doit pas être déduite du seul type de projet.</p>
<h2>Le décret supprime aussi une possibilité concernant le fioul</h2>
<p>Le décret modifie également les règles relatives aux chaudières fioul en supprimant la possibilité de recourir à certains systèmes hybrides pour contourner le niveau maximal d’émissions applicable. La logique réglementaire est donc plus large qu’une seule sortie du gaz : elle vise la réduction des équipements fossiles fortement émetteurs dans le bâtiment.</p>
<h2>Quelles conséquences pour une étude RE2020 en 2026-2027 ?</h2>
<p>Pour KeePlanet, la conséquence pratique est claire : le système énergétique doit être choisi en tenant compte non seulement du résultat du calcul RE2020, mais aussi de la date d’application des nouvelles exigences sur les équipements. Sur un projet proche d’une échéance, conserver une chaudière ou un appoint fossile dans les hypothèses peut conduire à devoir revoir la conception technique plus tard.</p>
<p>La solution la plus robuste consiste à comparer les variantes dès l’étude : incidence sur le <a href="/reglementaire/difference-cep-cepnr-calcul-re2020/">Cep et le Cep,nr</a>, impact carbone de l’énergie, puissance nécessaire, production d’eau chaude sanitaire et cohérence avec l’enveloppe. Notre dossier consacré aux <a href="/equipements-solutions-techniques/pompe-a-chaleur-re2020-interdiction-effet-joule/">pompes à chaleur en RE2020</a> détaille les principaux points de vigilance pour les solutions thermodynamiques.</p>
<h2>Faire vérifier votre solution énergétique avant de figer le projet</h2>
<p>KeePlanet accompagne les maîtres d’ouvrage, architectes et constructeurs dans les études énergétiques et environnementales RE2020. Pour une maison individuelle, consultez nos <a href="/tarifs-etude-thermique-re-2020/maison-individuelle-extensions/"><strong>prestations RE2020 maison et extension</strong></a>. Pour un immeuble collectif, un commerce, des bureaux ou un autre bâtiment tertiaire, demandez une <a href="/tarifs-etude-thermique-re-2020/collectif-tertiaire/"><strong>étude RE2020 collectif / tertiaire</strong></a> afin de sécuriser les choix de systèmes avant consultation des entreprises.</p>
HTML
    ],
];
return array_merge($new, $legacy);