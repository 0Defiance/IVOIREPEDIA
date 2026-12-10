<?php

/**
 * Dossiers enrichis : corps rédigé des articles qui dépassent la notice.
 *
 * Un article publié peut être plus qu'un résumé de Wikipédia. Ce fichier porte
 * la version longue, section par section, avec les faits datés et les sources
 * qui les établissent. Il est appliqué par `php artisan articles:enrich-sources`
 * (même commande que les infobox et les références), de façon idempotente :
 * une version de l'ancien corps est enregistrée avant tout remplacement, donc
 * rien ne se perd.
 *
 * Règle de rédaction : chaque fait vient d'une source consultée ; ce qui n'est
 * pas établi est présenté comme tel (« selon », « date parfois donnée en … »)
 * ou laissé de côté. Un article plus long mais faux n'est pas un progrès.
 *
 * Première tranche (séance 221) : trois notices minces (35 à 97 mots) portées
 * à un dossier documenté, pour valider le modèle avant la généralisation.
 */
return [

    'monique-seka' => [
        'summary' => 'Chanteuse ivoirienne née le 22 novembre 1965 à Abidjan, Monique Séka a donné son nom à l’afro-zouk et signé Missounwa (1989), l’un des tubes continentaux des années 1990.',
        'blocks' => [
            ['p', 'Monique Séka est une chanteuse ivoirienne née le 22 novembre 1965 à Abidjan. Elle est désignée, dans la critique ivoirienne et auprès du public, comme la « reine de l’afro-zouk » : un mélange de rythmes traditionnels ivoiriens et de musiques des îles, qu’elle a contribué à fixer à partir du milieu des années 1980. Sa carrière couvre plus de quarante ans, une quinzaine d’albums et de nombreuses tournées en Afrique de l’Ouest, en Afrique centrale, aux Antilles et en Europe.'],
            ['h2', 'Une dynastie de musiciens'],
            ['p', 'Elle naît dans une famille où la musique est un métier depuis deux générations. Son père, Okoi Séka Athanase, est un chanteur réputé des années 1970, passé par l’Orchestre des forces ivoiriennes de Bouaké, Les Grands Colombias du Peuple et le TP Audiorama. Son frère Marcellin Okoi Séka est également musicien. Du côté de ses grandes tantes, le groupe Les Sœurs Comoé compte parmi les pionnières de la musique ivoirienne d’avant l’indépendance.'],
            ['p', 'Cette filiation n’ouvre pourtant pas toutes les portes. Sa mère désapprouve une carrière de chanteuse ; c’est une tante, surnommée Tantie Affoué, qui l’encourage — et qui donnera son nom au premier album. Le père meurt vers 1995 ; en décembre 2012, Monique Séka lui consacre trois concerts d’hommage à Assuédji, dans la sous-préfecture d’Affery, son village familial.'],
            ['h2', 'De l’orchestre de la télévision à l’afro-zouk'],
            ['p', 'Elle entre en 1982 dans le Maya Melodye Band, le groupe de son oncle, puis devient choriste à l’orchestre de la Radio-Télévision ivoirienne (RTI), où chante également Nayanka Bell. Elle y pratique tous les répertoires, du variété au traditionnel. Ses références viennent d’ailleurs : les disques haïtiens que son oncle passait le dimanche, la Togolaise Bella Bello, plus tard les chanteuses de playback indien.'],
            ['p', 'Le genre naît d’un constat simple qu’elle formule elle-même : la musique ivoirienne n’était alors pas jouée en discothèque. Elle fusionne donc les rythmes du pays et les musiques des îles, avec les arrangements du musicien cap-verdien Manu Lima, installé à Paris. Le premier album, Tantie Affoué, paraît en 1985 chez Djouhan Legnanthin Productions. Certaines sources le datent de 1986 ; la version de 1985 est la mieux étayée par les catalogues.'],
            ['p', 'Missounwa, publié en 1989 chez Declic, change d’échelle. Le titre — « les larmes d’une femme » selon la chanteuse — devient un tube continental et vaut à l’album, selon la notice biographique d’AllMusic, un Grand Prix de la musique afro-caribéenne. Aucune source primaire de ce prix n’a été retrouvée : il est donc cité comme une mention de catalogue, pas comme un palmarès officiel.'],
            ['h2', 'Une discographie longue, inégalement documentée'],
            ['p', 'La discographie se lit par décennies. Après Tantie Affoué (1985) viennent Missounwa (1989, arrangements de Manu Lima), Okaman (1995, Declic, l’un de ses plus gros succès), Adéba (1997), puis Yélélé (1999, Globe Music/Sony), qui mêle un titre mandingue, une reprise salsa de Missounwa et un mapouka.'],
            ['p', 'Les années 2000 sont surtout celles des compilations et des rééditions : anthologie et Best of chez Globe Music, 15 ans : 15 succès chez Couleurs Music, deux volumes de « best » chez Flash Laser en 2008, l’un consacré à l’afro-zouk, l’autre aux ballades. La plateforme Qobuz signale également une réédition numérique de Tantie Affoué au 21 novembre 1985. En mai 2025, elle publie Gadé nou fas a fas, un duo avec Valérie Tribord.'],
            ['p', 'Le répertoire de scène ne se confond pas avec les albums : Adéba, Okaman, Missounwa, Amlan, Ameyatchi, 900 kg d’amour, Yayé Dèmin (avec Meiway) et Amiyo, titre enregistré en 1999 pour l’album Racines du collectif Bisso Na Bisso, aux côtés d’Ismaël Lô, Koffi Olomidé, Lokua Kanza, Papa Wemba et Tanya St-Val.'],
            ['h2', 'La scène, des Antilles à l’océan Indien'],
            ['p', 'Les tournées sont nombreuses et souvent mal documentées. Quelques dates sont établies : le 26 juillet 1997, son premier concert en Ouganda, aux jardins du Nile Hotel de Kampala, avec Aurlus Mabélé ; le 13 février 2011, un cabaret de la Saint-Valentin à la Caistab, à Abidjan, avec Prince Eyango et Meiway ; en mars 2016, le concert « Akwaba » du MASA au Palais de la culture d’Abidjan ; en mars 2018, « La nuit de la femme » au Palais de la culture de Treichville, où elle confie à l’AIP s’être lancée dans l’agriculture à cause de la piraterie.'],
            ['p', 'Elle reste active après 2020 : concerts à Maputo en mars 2023, ouverture de la soirée « Générations zouk » au Palais de la culture en novembre 2023, marraine de deux « villages CAN » à Cocody et Songon en janvier 2024, invitée du concert des 35 ans de Meiway en juin 2024, deux représentations à La Réunion en avril 2026 et un concert au Parc des expositions d’Abidjan le 24 mai 2026, avec Antoinette Konan, Chantal Taïba et Mathey, sous le parrainage de la ministre de la Culture.'],
            ['h2', 'Engagements et vie privée'],
            ['p', 'En novembre 2014, elle lance avec d’autres artistes le single caritatif « Plus jamais Ebola », dans le cadre du mouvement « Isolons Ebola ». Elle se rend à Conakry et y est reçue en audience par le président guinéen Alpha Condé en avril 2015. Pendant la pandémie de Covid-19, elle dit avoir réuni une douzaine d’artistes pour une chanson de sensibilisation et préparer une caravane nationale « pour la paix et la cohésion ».'],
            ['p', 'Elle épouse le 31 mars 1995 Dominique Richard, fondateur de Radio Sun à Lyon et son producteur ; le couple se rencontre fin 1992. Leur fille Carolyn naît le 9 février 1998, suivie de deux garçons ; la famille vit à Lyon. Carolyn Richard prépare elle-même un album, annoncé en septembre 2026.'],
            ['h2', 'Distinctions, et une réclamation'],
            ['p', 'En décembre 2021, les Balafon Music Awards de Douala lui décernent un « Balafon spécial » pour l’ensemble de sa carrière. En janvier de la même année, elle avait déclaré publiquement n’avoir reçu, en près de trente-cinq ans, « aucune distinction, aucun prix, ni une médaille » de l’État ivoirien, et demandé à être honorée de son vivant. Aucune décoration nationale la concernant n’a été retrouvée depuis.'],
            ['h2', 'Ce que les sources ne fixent pas'],
            ['p', 'Trois points restent ouverts. L’année de naissance est donnée en 1966 par une dépêche de l’AIP, contre 1965 dans la majorité des sources. La date de Missounwa est parfois placée en 1988. Le chiffre d’un million d’exemplaires vendus pour Okaman provient d’une seule notice de catalogue et n’est corroboré par aucune certification : il doit être lu comme une estimation attribuée, jamais comme un fait.'],
        ],
        'references' => [
            [
                'kind' => 'PRESS',
                'authors' => 'Daily Monitor (Kampala)',
                'title' => 'Queen of Afro-zouk looks back on career',
                'publisher' => 'Daily Monitor',
                'year' => 2022,
                'url' => 'https://www.monitor.co.ug/uganda/lifestyle/entertainment/queen-of-afro-zouk-looks-back-on-career-3944652',
            ],
            [
                'kind' => 'WEB',
                'authors' => 'Frank Bessem',
                'title' => 'Monique Séka — discographie et éléments biographiques',
                'publisher' => 'Musiques d’Afrique',
                'year' => 2026,
                'url' => 'https://musiques-afrique.net/civ/art-seka.html',
            ],
            [
                'kind' => 'PRESS',
                'authors' => 'AIP',
                'title' => 'À cause de la piraterie, l’artiste Monique Séka se lance dans l’agriculture',
                'publisher' => 'Le Râle',
                'year' => 2018,
                'url' => 'https://www.leral.net/A-cause-de-la-piraterie-l-artiste-Monique-Seka-se-lance-dans-l-agriculture_a222108.html',
            ],
            [
                'kind' => 'PRESS',
                'authors' => 'Abidjan.net',
                'title' => 'Musique ivoirienne : ces dynasties aux fortunes diverses',
                'publisher' => 'Abidjan.net',
                'year' => 2014,
                'url' => 'https://news.abidjan.net/articles/486306/musique-ivoirienne-ces-dynasties-aux-fortunes-diverses',
            ],
            [
                'kind' => 'PRESS',
                'authors' => 'Ivoire Matin',
                'title' => '35 ans de carrière, aucune distinction : Monique Séka dit ses vérités',
                'publisher' => 'Ivoire Matin',
                'year' => 2021,
                'url' => 'https://www.ivoirematin.com/fr/news/people/35-ans-de-carriere-aucune-distinction-monique-seka-crache-ses-verites_n_70911.html',
            ],
            [
                'kind' => 'PRESS',
                'authors' => 'Ministère de la Culture et de la Francophonie',
                'title' => 'Concert en prélude de la Fête des mères au Parc des expositions d’Abidjan',
                'publisher' => 'culture.gouv.ci',
                'year' => 2026,
                'url' => 'https://culture.gouv.ci/actualite/311',
            ],
        ],
    ],

    'antoinette-konan' => [
        'summary' => 'Chanteuse baoulé née à Béoumi, Antoinette Konan, dite « reine de l’ahoco », a porté depuis 1984 un instrument traditionnel ivoirien sur les scènes et les disques, jusqu’à une réédition internationale remarquée en 2019.',
        'blocks' => [
            ['p', 'Antoinette Konan est une chanteuse ivoirienne d’origine baoulé, née à Béoumi, dans la vallée du Bandama. Elle est surnommée « la reine de l’ahoco » — ou ahoko —, du nom de l’idiophone traditionnel qu’elle a imposé dans la musique populaire ivoirienne. Sa carrière commence en 1984 et couvre plus de quarante ans, une quinzaine d’albums selon l’AIP, et un retour international inattendu en 2019, quand un label américain réédite son disque de 1986.'],
            ['h2', 'Une famille de musiciens, un instrument appris à la maison'],
            ['p', 'Elle grandit dans une famille de musiciens. Entrée à l’Institut national des arts d’Abidjan — l’actuel INSAAC —, elle veut apprendre la guitare ou le piano ; un encadreur lui conseille plutôt un instrument traditionnel. Elle choisit l’ahoco, que sa mère pratique : pour répéter, elle enregistre le jeu de sa mère et le réécoute. Cet apprentissage familial fonde toute sa manière, fondée sur le rythme plutôt que sur l’harmonie.'],
            ['p', 'Elle enseigne ensuite à l’INSAAC, fonction qu’elle dit avoir arrêtée. Cette double position — interprète et pédagogue — explique une partie de son discours public, où elle demande aux jeunes artistes de se former et de consulter les archives.'],
            ['h2', 'De l’ORTI au premier disque'],
            ['p', 'Ses débuts professionnels sont datés de 1976 : elle accompagne des vedettes à l’orchestre de la Radio-Télévision ivoirienne, dans l’émission Podium de Roger Fulgence Kassy. Vers 1980, elle rejoint le groupe Musicaria du chef d’orchestre burkinabè Boncana Maïga. Une autre version de ses débuts la montre présentée par Fulgence Kassy à Manu Dibango, alors directeur artistique de l’ORTI, qui l’engage comme choriste après l’avoir entendue chanter Help de Sonny Okosun. Les deux récits peuvent se concilier : choriste dès 1976, puis chanteuse accompagnée.'],
            ['p', 'Elle cite comme soutiens de ses débuts Aïcha Koné, Manu Dibango et Boncana Maïga. Son premier titre, Djouman, paraît en 1984 et passe pour son premier succès.'],
            ['h2', 'Le disque de 1986 et l’ahoco'],
            ['p', 'En 1986, elle autoproduit un album éponyme, avec les arrangements de Bamba Yang. Six titres : Kokoloko Tani, M’Ackô, Enfants du monde en version baoulé, Abidjan Adja, Evignen et Yalé. Le disque circule d’abord en cassette en Côte d’Ivoire, puis disparaît des radars.'],
            ['p', 'En novembre 2019, le label américain Awesome Tapes From Africa le réédite en vinyle, en CD et en numérique (ATFA036), à partir d’une cassette retrouvée par Brian Shimkovitz. La critique internationale suit : The Guardian parle d’une « vision du futur » portée par l’ahoco, Bandcamp Daily lui consacre un portrait sous le titre « Queen of the Ahoko ». Pour beaucoup d’auditeurs hors d’Afrique, ce disque de 1986 devient la porte d’entrée vers la musique ivoirienne des années 1980.'],
            ['h2', 'Une discographie dispersée'],
            ['p', 'Le corpus est abondant mais mal inventorié. Après 1984 et 1986 viennent Chants de souvenir (2004), Grande est sa miséricorde (2008), Katchiossa (2010) et Pourquoi pas (2012). Les décomptes divergent : « treizième album » en 2010, « quatorze albums » en 2022, « une quinzaine » en 2025. Une douzaine de références des années 1990, dont un best of daté 1996, ne sont pas documentées de façon fiable.'],
            ['p', 'Ses titres les plus cités sont Petit Quinquin, Katchiossa, Yao Konan, Eyakande, Manhou, Abidjan Dja, Assoman, Kaga Nigo, Tchiman glo et Kpètè Man Mi. Plusieurs reprises et versions coexistent, ce qui rend les datations de composition délicates : Abidjan Adja figure ainsi sur le disque de 1986, alors que certains répertoires la placent en 2007.'],
            ['h2', 'Distinctions : ce qui est établi et ce qui ne l’est pas'],
            ['p', 'Trois décorations sont documentées. En 1991, elle est faite chevalier de l’ordre du Mérite ivoirien. Le 11 janvier 2013, elle est élevée au grade d’officier du même ordre par la Grande chancelière Henriette Dagri Diabaté, dans une promotion nominative. Le 17 février 2022, elle reçoit le grade de commandeur lors de la rentrée du ministère de la Culture, dans une promotion de quatre-vingt-sept acteurs culturels — la presse officielle la classe alors dans l’ordre du Mérite culturel.'],
            ['p', 'Deux récompenses sont plus incertaines. Le prix de la meilleure chanson française du concours Découvertes de RFI, obtenu avec Petit Quinquin, est daté de 1986 par la plupart des sources ; la rétrospective publiée par RFI en 2021 place la Côte d’Ivoire en 1989 et attribue 1986 à une lauréate malgache. Le Kora All Africa Music Awards de 1998, souvent cité, ne figure pas dans le palmarès publié cette année-là. Ces deux points sont donc présentés comme des mentions biographiques, non comme des faits vérifiés.'],
            ['h2', 'Scène, transmission et politique'],
            ['p', 'Elle continue de chanter : Djaka festival de Divo en août 2021, concert des quarante ans de carrière au Palais de la culture d’Abidjan en décembre 2022, prestation à Toumodi en août 2025. En 2026, elle siège au Conseil consultatif pour la Culture installé par la ministre Françoise Remarck, aux côtés de Wêrê-Wêrê Liking, Pathé’O et Yacouba Konaté.'],
            ['p', 'Son engagement politique est ancien et local : conseillère municipale et députée suppléante de Béoumi, elle est candidate aux législatives du 27 décembre 2025 dans la circonscription d’Ando-Kékrénou, Béoumi et Kondrobo, comme co-tête de liste d’un mouvement indépendant, sous le nom « Konan Aya, artiste chanteuse ».'],
            ['h2', 'Un titre disputé'],
            ['p', 'Le surnom de « reine de l’ahoco » a été contesté : en janvier 2014, une querelle publique l’oppose à Antoinette Allany sur la paternité de l’instrument dans la musique moderne. Le différend n’a pas de conclusion documentée, mais il rappelle que l’ahoco appartient d’abord à une pratique familiale et villageoise, que les artistes mettent ensuite sur scène.'],
        ],
        'references' => [
            [
                'kind' => 'PRESS',
                'authors' => 'Pulse Côte d’Ivoire',
                'title' => 'Comment Antoinette Konan a impacté la musique ivoirienne pendant 40 ans',
                'publisher' => 'Pulse.ci',
                'year' => 2024,
                'url' => 'https://www.pulse.ci/article/comment-antoinette-konan-a-t-elle-impacte-la-musique-ivoirienne-pendant-40-ans-2024090510425831293',
            ],
            [
                'kind' => 'WEB',
                'authors' => 'Brian Shimkovitz',
                'title' => 'Antoinette Konan is the Queen of the Ahoko',
                'publisher' => 'Bandcamp Daily',
                'year' => 2019,
                'url' => 'https://daily.bandcamp.com/features/ivorian-singer-antoinette-konan-is-the-queen-of-the-ahoko',
            ],
            [
                'kind' => 'PRESS',
                'authors' => 'The Guardian',
                'title' => 'Antoinette Konan: Antoinette Konan review — ahoko mastery and a vision of the future',
                'publisher' => 'The Guardian',
                'year' => 2019,
                'url' => 'https://www.theguardian.com/music/2019/nov/01/antoinette-konan-antoinette-konan-review-ahoko-masters-vision-of-the-future',
            ],
            [
                'kind' => 'OFFICIAL',
                'authors' => 'AIP',
                'title' => 'Antoinette Konan exhorte la nouvelle génération d’artistes à accepter de se faire former',
                'publisher' => 'Agence ivoirienne de presse',
                'year' => 2025,
                'url' => 'https://www.aip.ci/cote-divoire-aip-antoinette-konan-exhorte-la-nouvelle-generation-dartistes-a-accepter-de-se-faire-former-pour-perenniser-leur-carriere',
            ],
            [
                'kind' => 'PRESS',
                'authors' => 'Fraternité Matin',
                'title' => 'La diversité artistique célébrée par des médailles d’honneur',
                'publisher' => 'Fraternité Matin',
                'year' => 2022,
                'url' => 'https://fratmat.info/article/218754/culture/arts-et-culture-la-diversite-artistique-celebree-par-des-medailles-dhonneur',
            ],
            [
                'kind' => 'OFFICIAL',
                'authors' => 'Commission électorale indépendante',
                'title' => 'Listes de candidats — circonscription 056 (Ando-Kékrénou, Béoumi, Kondrobo)',
                'publisher' => 'CEI',
                'year' => 2025,
                'url' => 'https://cei.ci/wp-content/uploads/2025/11/056.pdf',
            ],
        ],
    ],

    'charles-konan-banny' => [
        'summary' => 'Banquier central devenu Premier ministre de transition (2005-2007), Charles Konan Banny (1942-2021) a conduit la BCEAO pendant la dévaluation du franc CFA, puis présidé la commission Dialogue, Vérité et Réconciliation.',
        'blocks' => [
            ['p', 'Charles Konan Banny, né le 11 novembre 1942 à Divo et mort le 10 septembre 2021 à Neuilly-sur-Seine, est un économiste et homme d’État ivoirien. Gouverneur de la Banque centrale des États de l’Afrique de l’Ouest de 1994 à 2005, il est Premier ministre de transition de Côte d’Ivoire du 4 décembre 2005 au 29 mars 2007, puis président de la commission Dialogue, Vérité et Réconciliation de 2011 à 2014.'],
            ['h2', 'Formation et premières armes'],
            ['p', 'Fils de planteurs baoulés, il obtient son baccalauréat scientifique à Abidjan, puis sort de l’ESSEC à Paris en 1968 avec un diplôme d’études supérieures en sciences économiques. Il commence en 1969 comme chargé de mission à la Caisse de stabilisation et de soutien des prix des productions agricoles, la Caistab, avant de rejoindre en 1970 l’Organisation interafricaine du café, dont il devient secrétaire général adjoint puis secrétaire général.'],
            ['h2', 'La BCEAO, de 1976 au gouvernorat'],
            ['p', 'Il entre à la Banque centrale des États de l’Afrique de l’Ouest en janvier 1976 comme directeur des affaires administratives et sociales. En 1977, il prend la direction des titres, du portefeuille, des emprunts et des prêts, puis devient directeur central des études en 1983 et directeur national pour la Côte d’Ivoire le 12 décembre 1985. À ce titre, il siège comme gouverneur suppléant pour son pays au Fonds monétaire international.'],
            ['p', 'Le 4 décembre 1990, quand Alassane Ouattara quitte la BCEAO pour la Primature ivoirienne, Banny assure le gouvernorat par intérim. Il est nommé gouverneur en titre le 22 novembre 1993, pour compter du 1er janvier 1994. Trois semaines plus tard, le 12 janvier 1994, le franc CFA est dévalué de moitié : l’épisode marque durablement son image, en Côte d’Ivoire et dans la sous-région.'],
            ['p', 'Son mandat est renouvelé le 17 juin 1999 pour six ans. Il couvre l’arrimage du franc CFA à l’euro, au 1er janvier 1999. Il est aussi à l’origine de l’Histoire de l’Union monétaire ouest africaine, en trois tomes publiés par la BCEAO en janvier 2000 : une décision de 1994 avait créé le comité historique chargé de ce travail collectif. En avril 2004, la création du Fonds d’actions communautaires de l’UEMOA, doté de 40 milliards de francs CFA, lui est reprochée par plusieurs États, qui réclament un audit ; l’affaire reste une controverse, non un fait établi.'],
            ['h2', 'Premier ministre de transition'],
            ['p', 'La présidentielle de 2005 ne peut se tenir. Le Conseil de paix et de sécurité de l’Union africaine se prononce le 6 octobre 2005 ; la résolution 1633 du Conseil de sécurité, le 21 octobre, proroge d’un an au plus le mandat de Laurent Gbagbo, échu le 30 octobre, et demande un nouveau Premier ministre aux pouvoirs élargis. Banny est désigné le 4 décembre 2005 par la médiation africaine, nommé par le décret n° 2005-558 du 5 décembre et investi les 7 et 8 décembre, en remplacement de Seydou Diarra.'],
            ['p', 'Son gouvernement, formé le 28 décembre 2005, lui confie aussi l’Économie et les Finances, ainsi que la Communication. Le mandat est consacré à l’identification des populations, au désarmement et à la préparation du scrutin, avec des blocages croissants entre le Premier ministre et le chef de l’État. Dans la nuit du 19 au 20 août 2006, le déversement de déchets toxiques à Abidjan provoque une crise sanitaire ; Banny présente la démission de son gouvernement, que Gbagbo refuse.'],
            ['p', 'La résolution 1721, le 1er novembre 2006, reconduit le dispositif et recommande que le Premier ministre dispose effectivement de pouvoirs élargis. Gbagbo ouvre alors un « dialogue direct » avec les Forces nouvelles, facilité par Blaise Compaoré. L’accord politique de Ouagadougou, signé le 4 mars 2007, prévoit un nouveau gouvernement ; Guillaume Soro est désigné le 24 mars, nommé le 29 mars 2007, et reçoit la Primature le 4 avril. Banny quitte alors ses fonctions.'],
            ['h2', 'Après la Primature'],
            ['p', 'Il soutient Henri Konan Bédié au premier tour de la présidentielle de 2010, puis Alassane Ouattara au second. Pendant la crise post-électorale, il n’exerce aucune fonction institutionnelle. Le 1er mai 2011, le nouveau président annonce son intention de lui confier une commission de vérité et de réconciliation.'],
            ['p', 'La commission Dialogue, Vérité et Réconciliation est créée par l’ordonnance n° 2011-85 du 13 mai 2011 ; Banny en est nommé président par le décret n° 2011-96 du même jour, et présenté publiquement le 30 mai. Il remet son rapport de fin de mandat le 21 novembre 2013, puis obtient en février 2014 une prolongation jusqu’au 28 septembre. Les audiences publiques s’ouvrent le 27 août 2014 à l’Ivoire Golf Club d’Abidjan ; le rapport final paraît en décembre 2014. En juillet 2021, après l’acquittement de Laurent Gbagbo, il publie lui-même les conclusions et recommandations du rapport, expliquant vouloir relancer le débat sur la réconciliation.'],
            ['h2', 'La candidature de 2015'],
            ['p', 'Le 10 décembre 2014, il dépose sa candidature à l’investiture du PDCI pour la présidentielle de 2015, contre la ligne officielle du parti, qui soutient Ouattara. Il se présente finalement en indépendant, à la tête de la Coalition nationale pour le changement, et figure sur la liste définitive du 9 septembre 2015. Le 23 octobre 2015, à quarante-huit heures du scrutin, il retire sa candidature et dénonce un processus électoral non fiable, citant notamment des doublons sur la liste électorale.'],
            ['h2', 'Mort et hommages'],
            ['p', 'Atteint du Covid-19, il est évacué vers Paris le 4 septembre 2021 et meurt le vendredi 10 septembre à l’hôpital américain de Neuilly-sur-Seine, à 78 ans. Sa dépouille arrive à Abidjan le 23 septembre. Le 7 octobre 2021, une cérémonie d’hommage de la Nation est organisée sur l’esplanade de la Primature, présidée par Alassane Ouattara : honneurs militaires, sonnerie aux morts, remise du drapeau national à sa veuve, Henriette Massandjé Banny. Il est inhumé le 1er août 2022 à Morofè, village de Yamoussoukro.'],
            ['h2', 'Distinctions et points à vérifier'],
            ['p', 'Il est fait grand officier dans l’ordre national du Bélier — un ordre du PDCI, non de l’État — en avril 2017, et reçoit en juillet 2012 le Cauri international du mérite et de l’excellence à Cotonou, comme ancien gouverneur de banque centrale. Aucune décoration nationale ivoirienne ni française le concernant n’a été retrouvée.'],
            ['p', 'Deux erreurs circulent à son sujet. Il n’a jamais présidé la Commission électorale indépendante : les présidents documentés sont Robert Beugré Mambé puis Youssouf Bakayoko. Et il n’a pas laissé de mémoires : le seul texte long dont il est l’auteur est le rapport final de la CDVR. Sa date d’entrée en fonction à la Primature varie enfin selon les sources — désigné le 4 décembre 2005, nommé par décret le 5, investi les 7 et 8 : les trois dates sont exactes, mais de nature différente.'],
        ],
        'references' => [
            [
                'kind' => 'OFFICIAL',
                'authors' => 'BCEAO',
                'title' => 'Dates clés de la BCEAO et de l’UMOA',
                'publisher' => 'Banque centrale des États de l’Afrique de l’Ouest',
                'year' => 2026,
                'url' => 'https://www.bceao.int/fr/content/dates-cles',
            ],
            [
                'kind' => 'OFFICIAL',
                'authors' => 'Gouvernement de Côte d’Ivoire',
                'title' => 'Décret n° 2005-558 du 5 décembre 2005 portant nomination du Premier ministre',
                'publisher' => 'Portail officiel du gouvernement',
                'year' => 2005,
                'url' => 'https://www.gouv.ci/uploads/publications/175358906389.pdf',
            ],
            [
                'kind' => 'OFFICIAL',
                'authors' => 'Commission Dialogue, Vérité et Réconciliation',
                'title' => 'Rapport final de la CDVR',
                'publisher' => 'Gouvernement de Côte d’Ivoire',
                'year' => 2014,
                'url' => 'https://www.gouv.ci/uploads/publications/1477496707RAPPORT%20FINAL_CDVR.pdf',
            ],
            [
                'kind' => 'PRESS',
                'authors' => 'Le Monde',
                'title' => 'L’ancien Premier ministre ivoirien Charles Konan Banny est mort',
                'publisher' => 'Le Monde',
                'year' => 2021,
                'url' => 'https://www.lemonde.fr/afrique/article/2021/09/10/l-ancien-premier-ministre-ivoirien-charles-konan-banny-est-mort_6094251_3212.html',
            ],
            [
                'kind' => 'PRESS',
                'authors' => 'Abidjan.net',
                'title' => 'Le chef de l’État a présidé la cérémonie d’hommage de la Nation à feu le Premier ministre Charles Konan Banny',
                'publisher' => 'Abidjan.net',
                'year' => 2021,
                'url' => 'https://news.abidjan.net/articles/698514/le-chef-de-letat-a-preside-la-ceremonie-dhommage-de-la-nation-a-feu-le-premier-ministre-charles-konan-banny',
            ],
            [
                'kind' => 'PRESS',
                'authors' => 'VOA Afrique',
                'title' => 'Charles Konan Banny retire sa candidature à la présidentielle',
                'publisher' => 'Voice of America',
                'year' => 2015,
                'url' => 'https://www.voaafrique.com/a/cote-d-ivoire-charles-konan-banny-retire-sa-candidature-a-la-presidentielle/3020171.html',
            ],
        ],
    ],
];
