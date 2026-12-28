<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleRevision;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class EditorialSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Auteur des contenus de démonstration
        |--------------------------------------------------------------------------
        */

        $author = User::query()
            ->whereHas('role', function ($query) {
                $query->whereIn('slug', ['admin', 'editor']);
            })
            ->first();

        $author ??= User::query()->first();

        if (!$author) {
            throw new RuntimeException(
                'Aucun utilisateur trouvé. Crée d’abord un compte administrateur ou éditeur.'
            );
        }

        DB::transaction(function () use ($author) {

            /*
            |--------------------------------------------------------------------------
            | CATÉGORIES
            |--------------------------------------------------------------------------
            */

            $categoriesData = [
                [
                    'name' => 'Culture indépendante',
                    'slug' => 'culture-independante',
                    'description' => 'Culture alternative, création libre, idées et mouvements indépendants.',
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Musique',
                    'slug' => 'musique',
                    'description' => 'Punk, hardcore, rock alternatif, musique indépendante et découvertes.',
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Fanzines',
                    'slug' => 'fanzines',
                    'description' => 'Publications DIY, magazines indépendants et culture imprimée.',
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Arts visuels',
                    'slug' => 'arts-visuels',
                    'description' => 'Illustration, photographie, collage, affiches et création graphique.',
                    'sort_order' => 4,
                ],
                [
                    'name' => 'Littérature',
                    'slug' => 'litterature',
                    'description' => 'Écriture indépendante, poésie, textes libres et littérature alternative.',
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Scène indépendante',
                    'slug' => 'scene-independante',
                    'description' => 'Collectifs, lieux indépendants, initiatives locales et scènes alternatives.',
                    'sort_order' => 6,
                ],
                [
                    'name' => 'Liberté numérique',
                    'slug' => 'liberte-numerique',
                    'description' => 'Internet libre, culture numérique, indépendance et création sur le Web.',
                    'sort_order' => 7,
                ],
            ];

            $categories = [];

            foreach ($categoriesData as $data) {
                $categories[$data['slug']] = Category::firstOrCreate(
                    ['slug' => $data['slug']],
                    [
                        'name' => $data['name'],
                        'description' => $data['description'],
                        'is_active' => true,
                        'sort_order' => $data['sort_order'],
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | ÉTIQUETTES
            |--------------------------------------------------------------------------
            */

            $tagsData = [
                'DIY' => 'diy',
                'Punk' => 'punk',
                'Underground' => 'underground',
                'Indépendance' => 'independance',
                'Création' => 'creation',
                'Liberté' => 'liberte',
                'Culture alternative' => 'culture-alternative',
                'Autoproduction' => 'autoproduction',
                'Photocopie' => 'photocopie',
                'Fanzine' => 'fanzine',
                'Rock alternatif' => 'rock-alternatif',
                'Hardcore' => 'hardcore',
                'Littérature' => 'litterature',
                'Internet libre' => 'internet-libre',
                'Communauté' => 'communaute',
                'Québec' => 'quebec',
                'Art indépendant' => 'art-independant',
                'Contre-culture' => 'contre-culture',
            ];

            $tags = [];

            foreach ($tagsData as $name => $slug) {
                $tags[$slug] = Tag::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => $name,
                        'description' => 'Contenu associé au thème : ' . $name,
                    ]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | ARTICLES
            |--------------------------------------------------------------------------
            */

            $articles = [

                [
                    'title' => 'Le DIY n’est pas une esthétique. C’est une attitude.',
                    'slug' => 'le-diy-nest-pas-une-esthetique',
                    'subtitle' => 'Créer avec ce qu’on a. Faire avec ce qu’on est.',
                    'excerpt' => 'Le DIY ne commence pas avec un filtre, une typographie ou une affiche photocopiée. Il commence avec une envie de faire, sans attendre la permission de qui que ce soit.',
                    'category' => 'culture-independante',
                    'tags' => ['diy', 'creation', 'independance', 'contre-culture'],
                    'days' => 30,
                    'featured' => true,
                    'body' => <<<'TEXT'
Le DIY est souvent réduit à une image. Du noir, du rouge, des photocopies imparfaites, des lettres découpées dans des journaux et des affiches collées sur des murs. C’est une esthétique reconnaissable, presque devenue une recette.

Mais le DIY n’a jamais été une question de décoration.

À la base, c’est une manière de faire. Une manière de refuser l’attente, les barrières et les excuses. Tu veux publier un texte ? Publie-le. Tu veux monter un groupe ? Trouve quelques personnes et commence à répéter. Tu veux organiser un événement ? Trouve un endroit, contacte les gens et fais-le exister.

Pas besoin d’une grosse structure pour commencer. Pas besoin d’une validation extérieure. Pas besoin que quelqu’un décide que ton projet mérite d’exister.

Le mouvement indépendant s’est construit avec des moyens limités, mais avec une quantité impressionnante d’énergie. Des gens ont imprimé leurs propres magazines, distribué leurs propres disques, organisé leurs propres spectacles et créé leurs propres réseaux.

Tout n’était pas parfait. Les pages étaient parfois de travers. Les enregistrements étaient bruts. Les affiches étaient imparfaites. Mais il y avait quelque chose de réel derrière tout ça.

Aujourd’hui, les outils ont changé. Un ordinateur, une caméra, un téléphone ou une connexion Internet peuvent devenir un atelier de création. Les possibilités sont nombreuses, mais le principe reste le même.

Faire plutôt qu’attendre.

Créer plutôt que consommer passivement.

Partager plutôt que garder pour soi.

Le DIY n’a pas besoin d’être beau selon les standards. Il doit être vivant, honnête et libre.

Fais-le toi-même. Fais-le avec les autres. Fais-le à ta façon.

Et surtout, commence.
TEXT
                ],

                [
                    'title' => 'Le punk n’est pas mort. Il a simplement changé de forme.',
                    'slug' => 'le-punk-na-pas-disparu',
                    'subtitle' => 'Une culture qui dépasse largement la musique.',
                    'excerpt' => 'Le punk ne se limite pas à un son, une époque ou une apparence. C’est aussi une façon de penser, de créer et de remettre les choses en question.',
                    'category' => 'musique',
                    'tags' => ['punk', 'underground', 'contre-culture', 'liberte'],
                    'days' => 26,
                    'featured' => true,
                    'body' => <<<'TEXT'
On associe souvent le punk à une époque précise, à des groupes historiques, à des vestes couvertes d’écussons et à une certaine manière de porter ses cheveux.

Cette image fait partie de son histoire. Mais elle ne raconte pas toute l’histoire.

Le punk est aussi une réaction. Une envie de contester les règles établies, de sortir des cadres et de ne pas attendre qu’une industrie donne son feu vert.

Dans la musique, cela s’est traduit par des groupes qui ont choisi de jouer malgré leurs limites techniques. Des salles modestes sont devenues des lieux de rencontre. Des labels indépendants ont permis à des artistes de diffuser leur travail autrement.

Mais cette attitude ne s’arrête pas aux amplificateurs.

Elle existe dans les ateliers, les studios, les publications, les collectifs et les projets numériques. Elle existe chaque fois qu’une personne décide de créer quelque chose sans chercher à reproduire exactement ce qui existe déjà.

Le punk peut être bruyant. Il peut être minimaliste. Il peut être politique, artistique, introspectif ou simplement drôle.

Il n’a pas besoin d’un uniforme.

Il n’a pas besoin d’un certificat d’authenticité.

Ce qui compte, c’est l’espace qu’il laisse à l’expression personnelle et à la liberté de faire autrement.

Le punk n’est pas une pièce de musée. C’est une culture qui continue d’évoluer avec les personnes qui la font vivre.

Tant qu’il restera des gens pour créer, questionner, bricoler et refuser de rentrer parfaitement dans le moule, il restera quelque chose de cet esprit.

Pas besoin de prétendre vivre dans une autre époque.

Il suffit de garder l’attitude.
TEXT
                ],

                [
                    'title' => 'Pourquoi les fanzines ont encore quelque chose à dire',
                    'slug' => 'pourquoi-les-fanzines-existent-encore',
                    'subtitle' => 'Le plaisir de publier sans demander la permission.',
                    'excerpt' => 'À l’heure des plateformes numériques, les fanzines conservent une force particulière : celle de donner une forme concrète aux idées et aux communautés.',
                    'category' => 'fanzines',
                    'tags' => ['fanzine', 'photocopie', 'diy', 'autoproduction'],
                    'days' => 23,
                    'featured' => true,
                    'body' => <<<'TEXT'
Un fanzine peut commencer avec quelques feuilles, une imprimante et une idée qui refuse de rester dans un tiroir.

Il n’a pas besoin d’une rédaction professionnelle, d’un budget publicitaire ou d’un plan de distribution complexe. Il a besoin de quelqu’un qui veut raconter quelque chose.

C’est probablement ce qui rend cette forme de publication aussi intéressante.

Un fanzine peut parler de musique, de cinéma, de photographie, de littérature, de politique culturelle ou d’un sujet complètement personnel. Il peut être soigneusement composé ou volontairement chaotique.

Il peut être distribué dans une salle de spectacle, échangé entre amis, vendu quelques dollars ou partagé gratuitement.

Sa valeur ne dépend pas du nombre de personnes qui le consultent.

À une époque où presque tout est mesuré par les vues, les abonnés et les statistiques, le fanzine propose une autre relation avec le lecteur. Une relation plus directe, plus lente et souvent plus personnelle.

On prend le temps de lire. On garde parfois le document. On découvre une personne derrière les textes et les images.

Le numérique a évidemment changé les possibilités. Il permet de distribuer des publications à grande échelle, de conserver des archives et de rejoindre des gens éloignés.

Mais le support papier possède encore une présence particulière. Il existe physiquement. Il peut être annoté, plié, prêté et collectionné.

Les deux formes peuvent coexister.

Le fanzine n’a pas besoin de lutter contre Internet. Il peut simplement continuer à offrir une manière différente de publier.

Alors, si tu as une idée, un texte, une série de photos ou une obsession culturelle que tu veux partager, commence quelque part.

Quelques pages peuvent suffire.

Le reste appartient à celles et ceux qui auront envie de les lire.
TEXT
                ],

                [
                    'title' => 'La culture indépendante ne devrait pas être un produit de luxe',
                    'slug' => 'culture-independante-accessible',
                    'subtitle' => 'Créer des espaces où les idées circulent librement.',
                    'excerpt' => 'La culture gagne à être accessible, diversifiée et portée par les personnes qui la font vivre, pas uniquement par les grandes structures.',
                    'category' => 'culture-independante',
                    'tags' => ['culture-alternative', 'independance', 'communaute', 'liberte'],
                    'days' => 19,
                    'featured' => false,
                    'body' => <<<'TEXT'
La culture indépendante ne devrait pas être réservée à celles et ceux qui possèdent les bons contacts, le bon budget ou les bonnes plateformes.

Elle devrait pouvoir circuler librement.

Une petite exposition dans un local communautaire, un concert organisé dans une salle modeste, une publication imprimée à quelques exemplaires ou un projet artistique réalisé entre amis ont tous leur place dans le paysage culturel.

La valeur d'une initiative ne se mesure pas uniquement à son financement ou à sa visibilité.

Pourtant, les créateurs indépendants doivent souvent composer avec des ressources limitées. Trouver un lieu, payer l'impression, acheter du matériel, promouvoir un événement et rejoindre un public demandent du temps et de l'énergie.

Les réseaux de solidarité deviennent alors essentiels.

Partager une affiche, prêter du matériel, recommander un artiste, accueillir une exposition ou acheter une publication sont de petits gestes qui peuvent avoir un effet réel.

Une scène culturelle ne se construit pas uniquement avec des artistes. Elle existe grâce aux personnes qui organisent, documentent, distribuent, accueillent et participent.

L'indépendance ne signifie pas nécessairement travailler seul. Au contraire, elle peut devenir beaucoup plus forte lorsqu'elle s'appuie sur des communautés ouvertes et solidaires.

L'objectif n'est pas de remplacer une industrie par une autre.

C'est de multiplier les possibilités.

Plus de lieux. Plus de voix. Plus de rencontres. Plus de façons de créer.

La culture appartient aussi à celles et ceux qui la font vivre au quotidien.
TEXT
                ],

                [
                    'title' => 'Une affiche, quelques photocopies et beaucoup trop d’idées',
                    'slug' => 'une-affiche-et-beaucoup-trop-idees',
                    'subtitle' => 'L’art imparfait possède parfois la meilleure énergie.',
                    'excerpt' => 'Le collage, la photocopie et les affiches artisanales rappellent qu’une création n’a pas besoin d’être parfaitement lisse pour être expressive.',
                    'category' => 'arts-visuels',
                    'tags' => ['creation', 'photocopie', 'art-independant', 'diy'],
                    'days' => 16,
                    'featured' => false,
                    'body' => <<<'TEXT'
Une feuille froissée. Une image découpée. Un titre écrit au marqueur. Une photocopieuse qui transforme les nuances en gros blocs de noir.

Il y a quelque chose de particulier dans cette manière de fabriquer une image.

Le collage et la photocopie ont longtemps été des outils accessibles aux personnes qui voulaient créer sans disposer d'un atelier sophistiqué. Ils permettent de travailler avec des matériaux déjà existants et de leur donner une nouvelle signification.

Une photographie peut devenir une texture. Une page de journal peut devenir un arrière-plan. Une lettre découpée peut prendre une place complètement différente dans une composition.

Le résultat n'est pas toujours propre. Les contours débordent. Les contrastes sont violents. Les éléments semblent parfois avoir été déposés au hasard.

Mais cette imperfection peut devenir un langage.

Elle donne une impression de mouvement, d'urgence et de proximité. On voit les traces du travail, les décisions et parfois les accidents qui ont participé à la création.

Les outils numériques permettent aujourd'hui de reproduire ces effets et d'explorer de nouvelles techniques. Rien n'empêche de mélanger les méthodes.

Une composition peut commencer sur papier, passer par un scanner, être retravaillée sur ordinateur et revenir sous forme imprimée.

L'important n'est pas de respecter une recette.

L'important est de trouver une manière de faire qui correspond à ce qu'on veut exprimer.

Alors garde tes ciseaux, ton marqueur et tes vieilles feuilles.

Les bonnes idées n'ont pas toujours besoin d'une finition parfaite.
TEXT
                ],

                [
                    'title' => 'Faire vivre une scène locale, ça commence par participer',
                    'slug' => 'faire-vivre-une-scene-locale',
                    'subtitle' => 'Une communauté existe grâce aux personnes qui s’y impliquent.',
                    'excerpt' => 'Une scène indépendante ne se construit pas toute seule. Elle grandit avec les artistes, les organisateurs, les bénévoles et le public.',
                    'category' => 'scene-independante',
                    'tags' => ['communaute', 'quebec', 'underground', 'independance'],
                    'days' => 13,
                    'featured' => false,
                    'body' => <<<'TEXT'
On parle souvent de la scène locale comme si elle était un endroit précis.

Une salle, un quartier, une ville ou une région.

Mais une scène est surtout un réseau de personnes.

Il y a les groupes qui répètent dans un sous-sol, les artistes qui préparent une exposition, les personnes qui impriment des affiches, les organisateurs qui cherchent un lieu et les spectateurs qui prennent le temps de se déplacer.

Chacun participe à sa manière.

Il n'est pas nécessaire d'être musicien ou artiste pour contribuer à une scène. Aller à un spectacle, acheter un disque, partager une publication ou recommander un projet peut déjà aider une initiative à rejoindre de nouvelles personnes.

Les petites structures ont souvent besoin de cette visibilité directe.

Les algorithmes ne remplacent pas toujours le bouche-à-oreille. Une recommandation personnelle possède encore une valeur importante, surtout lorsqu'elle vient de quelqu'un qui connaît réellement le projet.

Il faut aussi accepter qu'une scène évolue. Des groupes arrêtent, de nouveaux projets apparaissent, des lieux ferment et d'autres ouvrent.

Cette évolution n'est pas nécessairement un signe de faiblesse.

Elle fait partie de la vie culturelle.

Le plus important est de conserver des espaces où les gens peuvent se rencontrer, expérimenter et faire circuler leurs idées.

Une scène indépendante n'appartient pas à une seule personne.

Elle appartient à toutes celles et ceux qui choisissent d'y prendre part.
TEXT
                ],

                [
                    'title' => 'Internet devrait encore être un terrain de création',
                    'slug' => 'internet-terrain-de-creation',
                    'subtitle' => 'Le Web peut être plus qu’une succession de plateformes commerciales.',
                    'excerpt' => 'Le Web indépendant rappelle qu’Internet peut aussi servir à publier, expérimenter, apprendre et bâtir des communautés.',
                    'category' => 'liberte-numerique',
                    'tags' => ['internet-libre', 'liberte', 'creation', 'independance'],
                    'days' => 10,
                    'featured' => true,
                    'body' => <<<'TEXT'
Internet a commencé comme un immense espace de circulation des informations et des idées. Au fil du temps, une grande partie de notre expérience numérique s'est concentrée autour de quelques plateformes.

On y publie, on y discute, on y découvre des artistes et on y partage des projets.

Mais il existe une différence entre utiliser un espace et posséder son propre espace.

Un site personnel, un blogue, une publication indépendante ou une archive numérique permettent de construire une présence qui ne dépend pas entièrement des règles d'une plateforme extérieure.

Cette autonomie demande un peu plus de travail. Il faut choisir un hébergement, maintenir un site, organiser les contenus et assurer leur accessibilité.

Mais elle apporte aussi une liberté intéressante.

Tu peux décider de la présentation de tes publications, de leur organisation, de leur durée de vie et de la manière dont les visiteurs les découvrent.

Tu peux créer un espace qui ressemble réellement à ton projet.

Le Web indépendant n'a pas besoin de devenir gigantesque pour être utile. Un petit site consacré à une scène locale, à un collectif ou à une passion peut avoir une véritable importance pour les personnes qui le consultent.

Il ne s'agit pas de rejeter tous les réseaux sociaux.

Il s'agit de ne pas leur confier toute notre existence numérique.

Publier ailleurs. Construire chez soi. Garder des archives. Partager des liens.

Internet peut encore être un atelier.

À nous de continuer à nous en servir comme tel.
TEXT
                ],

                [
                    'title' => 'Écrire pour soi, publier pour les autres',
                    'slug' => 'ecrire-pour-soi-publier-pour-les-autres',
                    'subtitle' => 'Un texte n’a pas besoin de plaire à tout le monde pour avoir sa place.',
                    'excerpt' => 'L’écriture indépendante laisse de la place aux voix personnelles, aux expériences singulières et aux idées qui ne rentrent pas toujours dans les formats habituels.',
                    'category' => 'litterature',
                    'tags' => ['litterature', 'creation', 'liberte', 'independance'],
                    'days' => 7,
                    'featured' => false,
                    'body' => <<<'TEXT'
Il y a des textes qui commencent sans plan précis.

Quelques phrases dans un carnet. Une idée qui revient souvent. Une observation faite pendant une journée ordinaire. Une émotion difficile à expliquer.

L'écriture permet parfois de donner une forme à ce qui reste autrement confus.

On écrit d'abord pour comprendre, pour se souvenir ou simplement pour sortir quelque chose de sa tête.

Puis vient parfois l'envie de partager.

Publier un texte, c'est accepter qu'il quitte notre espace personnel pour rencontrer celui des autres. Certaines personnes s'y reconnaîtront. D'autres ne comprendront pas. Quelques-unes auront peut-être une lecture complètement différente de celle qu'on imaginait.

C'est aussi ce qui rend la publication intéressante.

L'écriture indépendante n'a pas besoin de suivre toutes les conventions. Elle peut être directe, imparfaite, drôle, inconfortable ou très personnelle.

Elle peut prendre la forme d'une chronique, d'une lettre, d'un récit, d'une réflexion ou d'un texte très court.

L'important est de trouver une voix.

Pas nécessairement une voix spectaculaire. Une voix honnête, reconnaissable et capable de dire quelque chose avec ses propres mots.

Il ne faut pas attendre d'avoir tout compris pour commencer à écrire.

On peut commencer avec une seule idée.

Et parfois, une seule idée suffit à ouvrir une conversation.
TEXT
                ],

                [
                    'title' => 'Autoproduire sa musique : commencer petit, rester libre',
                    'slug' => 'autoproduire-sa-musique',
                    'subtitle' => 'Les moyens limités ne devraient pas empêcher les projets de prendre forme.',
                    'excerpt' => 'Enregistrer, produire et diffuser sa musique de manière indépendante demande de l’organisation, mais ouvre de nombreuses possibilités.',
                    'category' => 'musique',
                    'tags' => ['autoproduction', 'punk', 'rock-alternatif', 'underground'],
                    'days' => 4,
                    'featured' => false,
                    'body' => <<<'TEXT'
Tout le monde n'a pas accès à un studio professionnel, à une équipe de production ou à un budget important.

Cela ne signifie pas qu'il faut attendre.

L'autoproduction permet à des musiciens de prendre en charge une partie importante de leur démarche. Enregistrement maison, répétitions documentées, maquettes, petites séries physiques et diffusion numérique sont autant de possibilités.

Il faut apprendre à utiliser les outils disponibles, accepter les essais et comprendre que chaque projet possède ses propres besoins.

Une première démo n'a pas besoin de ressembler à un album enregistré dans un studio haut de gamme.

Elle doit surtout permettre de faire entendre une idée.

L'indépendance offre aussi un contrôle sur les décisions. Le groupe peut choisir son identité visuelle, sa manière de communiquer, ses formats de diffusion et les personnes avec lesquelles il souhaite travailler.

Cette liberté implique des responsabilités. Il faut organiser les fichiers, planifier les sorties, gérer les droits et prendre soin des collaborations.

Mais le processus peut devenir une expérience collective enrichissante.

On apprend à enregistrer, à concevoir une pochette, à organiser une petite sortie et à faire circuler sa musique.

Il n'existe pas une seule bonne manière de commencer.

Certains projets débutent avec une guitare et un enregistreur. D'autres avec un ordinateur et quelques idées de sons.

L'essentiel est de transformer une intention en quelque chose qu'on peut partager.

Commence avec les moyens disponibles.

Améliore le reste en avançant.
TEXT
                ],

                [
                    'title' => 'Créer sans chercher à devenir viral',
                    'slug' => 'creer-sans-chercher-a-devenir-viral',
                    'subtitle' => 'La valeur d’un projet ne se résume pas à ses statistiques.',
                    'excerpt' => 'La visibilité peut aider un projet, mais elle ne devrait pas devenir sa seule raison d’exister.',
                    'category' => 'culture-independante',
                    'tags' => ['creation', 'independance', 'internet-libre', 'liberte'],
                    'days' => 2,
                    'featured' => false,
                    'body' => <<<'TEXT'
Aujourd'hui, il est facile de mesurer presque tout.

Le nombre de vues, les réactions, les abonnements, les clics et le temps passé sur une publication deviennent des indicateurs omniprésents.

Ces chiffres peuvent être utiles. Ils permettent de comprendre si un contenu rejoint son public et d'améliorer certaines décisions.

Mais ils peuvent aussi prendre trop de place.

Lorsqu'un projet est constamment pensé pour obtenir davantage de réactions, il risque de perdre une partie de ce qui le rend intéressant.

On finit par choisir les sujets les plus faciles à promouvoir, les formats les plus prévisibles et les idées qui semblent avoir le plus de chances de fonctionner.

Créer devient alors une course à la visibilité.

Pourtant, un projet peut avoir de la valeur même s'il rejoint peu de personnes.

Un article lu attentivement par vingt personnes peut provoquer une conversation importante. Une petite publication peut devenir une référence pour une communauté. Une chanson peut accompagner quelqu'un pendant des années sans jamais atteindre un grand public.

La portée n'est pas le seul indicateur de réussite.

Il existe aussi la qualité du travail, la liberté de création, les liens établis et la satisfaction de faire exister quelque chose qui n'existait pas avant.

La visibilité est un outil.

Elle ne devrait pas devenir une obligation permanente.

Créer, publier, recommencer.

Et laisser le travail trouver son chemin.
TEXT
                ],

            ];

            /*
            |--------------------------------------------------------------------------
            | CRÉATION DES ARTICLES
            |--------------------------------------------------------------------------
            */

            foreach ($articles as $data) {

                $publishedAt = now()->subDays($data['days']);

                $article = Article::firstOrCreate(
                    ['slug' => $data['slug']],
                    [
                        'author_id' => $author->id,
                        'category_id' => $categories[$data['category']]->id,
                        'title' => $data['title'],
                        'subtitle' => $data['subtitle'],
                        'excerpt' => $data['excerpt'],
                        'body' => $data['body'],
                        'status' => Article::STATUS_PUBLISHED,
                        'published_at' => $publishedAt,
                        'is_featured' => $data['featured'],
                        'allow_comments' => true,
                        'views_count' => 0,
                        'seo_title' => $data['title'] . ' | INDOCILE',
                        'seo_description' => $data['excerpt'],
                    ]
                );

                /*
                 * Associer les étiquettes sans supprimer
                 * les éventuelles associations déjà présentes.
                 */

                $tagIds = [];

                foreach ($data['tags'] as $tagSlug) {
                    if (isset($tags[$tagSlug])) {
                        $tagIds[] = $tags[$tagSlug]->id;
                    }
                }

                $article->tags()->syncWithoutDetaching($tagIds);

                /*
                 * Enregistrer une première révision.
                 */

                ArticleRevision::firstOrCreate(
                    [
                        'article_id' => $article->id,
                        'change_summary' => 'Version initiale',
                    ],
                    [
                        'user_id' => $author->id,
                        'title' => $article->title,
                        'excerpt' => $article->excerpt,
                        'body' => $article->body,
                    ]
                );
            }
        });

        $this->command->info('La bibliothèque éditoriale INDOCILE a été créée.');
        $this->command->info('Catégories : ' . Category::count());
        $this->command->info('Étiquettes : ' . Tag::count());
        $this->command->info('Articles : ' . Article::count());
        $this->command->info('Révisions : ' . ArticleRevision::count());
    }
}
