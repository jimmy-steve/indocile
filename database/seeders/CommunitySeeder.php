<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CommunityRoom;
use App\Models\CommunityPost;
use App\Models\CommunityComment;
use App\Models\CommunityReaction;
use App\Models\CommunityReport;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // --------------------------------------------------
            // 1. SALONS
            // --------------------------------------------------

            $this->call(CommunityRoomSeeder::class);

            $rooms = CommunityRoom::whereIn('slug', [
                'culture-libre',
                'musique',
                'creation-diy',
                'discussions-libres',
            ])->get()->keyBy('slug');

            // --------------------------------------------------
            // 2. MEMBRES FICTIFS
            // --------------------------------------------------

            $membersData = [
                ['Alexandre', 'Bouchard', 'alexandre'],
                ['Camille', 'Gagnon', 'camille'],
                ['Mélanie', 'Roy', 'melanie'],
                ['Thomas', 'Côté', 'thomas'],
                ['Émilie', 'Lavoie', 'emilie'],
                ['Maxime', 'Tremblay', 'maxime'],
                ['Sarah', 'Morin', 'sarah'],
                ['Julien', 'Fortin', 'julien'],
                ['Laurence', 'Pelletier', 'laurence'],
                ['Nicolas', 'Bergeron', 'nicolas'],
                ['Audrey', 'Simard', 'audrey'],
                ['Gabriel', 'Gauthier', 'gabriel'],
            ];

            $members = [];

            foreach ($membersData as [$firstName, $lastName, $username]) {

                $email = $username . '@example.com';

                $member = User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $firstName . ' ' . $lastName,
                        'password' => Hash::make(Str::random(48)),
                    ]
                );

                $members[] = $member;
            }

            // --------------------------------------------------
            // 3. PUBLICATIONS
            // --------------------------------------------------

            $postsData = [

                // CULTURE LIBRE

                [
                    'room' => 'culture-libre',
                    'author' => 0,
                    'title' => 'Et si on reprenait Internet en main ?',
                    'body' => 'Je trouve qu’on a tranquillement perdu le contrôle de notre propre Internet. Tout passe par trois ou quatre grosses plateformes. Les mêmes algorithmes, les mêmes contenus, les mêmes tendances. Est-ce qu’il reste de la place pour les petits sites personnels, les forums et les communautés indépendantes ?',
                    'pinned' => true,
                ],
                [
                    'room' => 'culture-libre',
                    'author' => 2,
                    'title' => 'La culture indépendante ne devrait pas coûter une fortune',
                    'body' => 'Entre les billets de spectacle, les vinyles, les livres et les abonnements, encourager la culture devient parfois un luxe. Comment garder une scène accessible sans demander aux créateurs de travailler gratuitement ?',
                    'pinned' => false,
                ],
                [
                    'room' => 'culture-libre',
                    'author' => 4,
                    'title' => 'Vos meilleurs médias indépendants du Québec ?',
                    'body' => 'Je cherche des médias, blogues, revues et sites québécois qui parlent de culture autrement. Pas nécessairement les plus connus. Au contraire, faites-moi découvrir vos petites trouvailles.',
                    'pinned' => false,
                ],
                [
                    'room' => 'culture-libre',
                    'author' => 7,
                    'title' => 'Créer sans chercher à devenir viral',
                    'body' => 'On dirait qu’il faut maintenant penser à l’algorithme avant même de créer quelque chose. J’aimerais retrouver le plaisir de faire un projet simplement parce qu’il nous intéresse. Vous ressentez ça aussi ?',
                    'pinned' => false,
                ],
                [
                    'room' => 'culture-libre',
                    'author' => 10,
                    'title' => 'La contre-culture existe-t-elle encore ?',
                    'body' => 'Le mot contre-culture est partout, mais est-ce qu’on a encore des mouvements qui dérangent réellement ? Ou est-ce que tout finit par devenir une esthétique vendue sur des chandails ?',
                    'pinned' => false,
                ],
                [
                    'room' => 'culture-libre',
                    'author' => 11,
                    'title' => 'Un site Web personnel en 2026 : pourquoi pas ?',
                    'body' => 'Je travaille sur mon petit site personnel. Pas de publicité, pas de statistiques publiques, pas de course aux abonnés. Juste mes projets, mes textes et mes découvertes. Ça fait du bien.',
                    'pinned' => false,
                ],

                // MUSIQUE

                [
                    'room' => 'musique',
                    'author' => 1,
                    'title' => 'Qu’est-ce qui joue dans vos écouteurs aujourd’hui ?',
                    'body' => 'Je cherche de nouvelles découvertes musicales. Punk, hardcore, post-punk, rock alternatif, expérimental ou complètement inclassable. Envoyez vos découvertes du moment.',
                    'pinned' => true,
                ],
                [
                    'room' => 'musique',
                    'author' => 3,
                    'title' => 'Les petites salles de spectacle ont besoin de nous',
                    'body' => 'Les grandes tournées attirent les foules, mais les petites salles font vivre les scènes locales. Quel est votre dernier spectacle dans une petite salle ?',
                    'pinned' => false,
                ],
                [
                    'room' => 'musique',
                    'author' => 5,
                    'title' => 'Le vinyle est-il encore un objet musical ou décoratif ?',
                    'body' => 'J’adore les pochettes, les éditions limitées et le rituel de mettre un disque. Mais je me demande parfois si on achète encore pour écouter ou pour collectionner.',
                    'pinned' => false,
                ],
                [
                    'room' => 'musique',
                    'author' => 6,
                    'title' => 'Vos groupes québécois indépendants préférés',
                    'body' => 'Je veux découvrir des groupes d’ici qui ne passent pas à la radio commerciale. Peu importe la langue ou le style. Faites circuler les noms.',
                    'pinned' => false,
                ],
                [
                    'room' => 'musique',
                    'author' => 8,
                    'title' => 'Un album qui vous a complètement marqué ?',
                    'body' => 'Pas nécessairement le meilleur album de tous les temps. Celui qui est arrivé au bon moment dans votre vie et que vous n’avez jamais oublié.',
                    'pinned' => false,
                ],
                [
                    'room' => 'musique',
                    'author' => 9,
                    'title' => 'Mon premier spectacle punk : souvenir mémorable',
                    'body' => 'Une petite salle, un son beaucoup trop fort et une énergie incroyable. C’est ce genre de soirée qui m’a donné envie de suivre la scène indépendante.',
                    'pinned' => false,
                ],

                // CRÉATION DIY

                [
                    'room' => 'creation-diy',
                    'author' => 2,
                    'title' => 'Tu fabriques quelque chose ? Montre-nous.',
                    'body' => 'Illustration, photographie, sérigraphie, collage, musique, couture, bricolage ou projet complètement étrange. Ici, pas besoin d’avoir un portfolio professionnel. Montrez ce que vous faites.',
                    'pinned' => true,
                ],
                [
                    'room' => 'creation-diy',
                    'author' => 4,
                    'title' => 'Je commence mon premier fanzine',
                    'body' => 'J’ai envie de faire un petit fanzine papier avec des textes, des illustrations et des entrevues. Je pars de zéro. Est-ce que certains ici ont déjà fait ça ? Des conseils pour commencer ?',
                    'pinned' => false,
                ],
                [
                    'room' => 'creation-diy',
                    'author' => 6,
                    'title' => 'La photocopieuse est toujours notre meilleure amie',
                    'body' => 'Je viens de ressortir mes vieux collages et mes essais de mise en page. Il y a quelque chose de magique dans les imperfections de l’impression et les découpes faites à la main.',
                    'pinned' => false,
                ],
                [
                    'room' => 'creation-diy',
                    'author' => 8,
                    'title' => 'Un projet créatif abandonné qui mérite de revenir',
                    'body' => 'On a tous un projet qui dort dans un dossier ou une boîte depuis des années. Quel est le vôtre ? Peut-être qu’en en parlant, on va trouver la motivation de le reprendre.',
                    'pinned' => false,
                ],
                [
                    'room' => 'creation-diy',
                    'author' => 9,
                    'title' => 'Est-ce que le matériel fait vraiment la différence ?',
                    'body' => 'Je vois souvent des gens attendre d’avoir le meilleur appareil, le meilleur logiciel ou le meilleur équipement avant de commencer. Et si on faisait simplement avec ce qu’on a ?',
                    'pinned' => false,
                ],
                [
                    'room' => 'creation-diy',
                    'author' => 10,
                    'title' => 'Partagez vos outils gratuits de création',
                    'body' => 'Logiciels libres, banques de ressources, outils de dessin, montage audio ou vidéo. Quels outils utilisez-vous pour créer sans vous ruiner ?',
                    'pinned' => false,
                ],

                // DISCUSSIONS LIBRES

                [
                    'room' => 'discussions-libres',
                    'author' => 3,
                    'title' => 'On peut encore avoir des discussions sans algorithme ?',
                    'body' => 'Je m’ennuie des forums où les conversations pouvaient durer des semaines. Pas besoin de publier une vidéo de quinze secondes pour exister. Juste discuter. Vous aussi ?',
                    'pinned' => false,
                ],
                [
                    'room' => 'discussions-libres',
                    'author' => 5,
                    'title' => 'Quel est votre petit plaisir complètement inutile ?',
                    'body' => 'Question sérieuse et absolument pas sérieuse. Collectionner des billets de spectacle, acheter des livres que vous ne lirez jamais, garder des vieux magazines... On veut savoir.',
                    'pinned' => false,
                ],
                [
                    'room' => 'discussions-libres',
                    'author' => 7,
                    'title' => 'La dernière chose qui vous a vraiment inspiré',
                    'body' => 'Un livre, une conversation, une chanson, une personne croisée dans la rue ou une idée qui vous est venue à trois heures du matin. Racontez.',
                    'pinned' => false,
                ],
                [
                    'room' => 'discussions-libres',
                    'author' => 0,
                    'title' => 'Votre définition d’une communauté vivante ?',
                    'body' => 'Pour moi, c’est un endroit où les gens ne font pas que regarder. Ils participent, partagent, s’entraident et prennent le temps de répondre. Qu’en pensez-vous ?',
                    'pinned' => false,
                ],
                [
                    'room' => 'discussions-libres',
                    'author' => 11,
                    'title' => 'Une recommandation pour décrocher des écrans ?',
                    'body' => 'Paradoxalement, je pose la question sur Internet. Mais je cherche des idées pour passer une soirée sans téléphone. Lecture, promenade, musique, bricolage... Vos suggestions ?',
                    'pinned' => false,
                ],
                [
                    'room' => 'discussions-libres',
                    'author' => 1,
                    'title' => 'Pourquoi avez-vous rejoint INDOCILE ?',
                    'body' => 'Je suis curieux de savoir ce qui vous attire ici. La musique, la culture indépendante, le DIY, les discussions ou simplement l’envie d’un espace différent ?',
                    'pinned' => false,
                ],
            ];

            $posts = [];

            foreach ($postsData as $index => $data) {

                $room = $rooms->get($data['room']);

                if (! $room) {
                    continue;
                }

                $author = $members[$data['author']];

                $post = CommunityPost::firstOrCreate(
                    [
                        'community_room_id' => $room->id,
                        'user_id' => $author->id,
                        'title' => $data['title'],
                    ],
                    [
                        'body' => $data['body'],
                        'status' => CommunityPost::STATUS_PUBLISHED,
                        'is_pinned' => $data['pinned'],
                        'allow_comments' => true,
                    ]
                );

                $posts[] = $post;
            }

            // --------------------------------------------------
            // 4. COMMENTAIRES ET RÉPONSES
            // --------------------------------------------------

            $commentBanks = [
                'culture-libre' => [
                    'Je pense exactement la même chose. On a besoin de retrouver des espaces indépendants.',
                    'C’est une excellente réflexion. Il faudrait commencer par encourager les initiatives locales.',
                    'Merci d’avoir lancé cette discussion. Ça fait du bien de lire autre chose que des réactions rapides.',
                    'Je partage ça avec quelques personnes. Ça mérite d’être discuté davantage.',
                ],
                'musique' => [
                    'Belle découverte ! Je ne connaissais pas du tout.',
                    'Je note ça dans ma liste. Merci pour la recommandation !',
                    'La scène indépendante a vraiment besoin de plus de visibilité.',
                    'J’ajouterais quelques groupes locaux à cette liste.',
                ],
                'creation-diy' => [
                    'J’adore l’idée. Il faut absolument nous montrer le résultat !',
                    'Commence petit et publie tes essais. C’est comme ça qu’on apprend.',
                    'Le DIY, c’est justement de faire avec ce qu’on a.',
                    'Ça me donne envie de ressortir mes vieux projets.',
                ],
                'discussions-libres' => [
                    'Bonne question. Je pense qu’on est plusieurs à ressentir ça.',
                    'C’est exactement le genre de discussion qui manque ailleurs.',
                    'Je suis curieux de lire les autres réponses.',
                    'Merci pour cette discussion. Ça change des fils habituels.',
                ],
            ];

            $replyBanks = [
                'Je suis d’accord avec toi. Il faut faire vivre ces espaces.',
                'C’est une bonne façon de voir les choses !',
                'Tu soulèves un point intéressant.',
                'On devrait en faire une discussion à part entière.',
            ];

            $createdComments = [];

            foreach ($posts as $index => $post) {

                $roomSlug = $post->room()->value('slug');

                $bank = $commentBanks[$roomSlug] ?? $commentBanks['culture-libre'];

                // Trois commentaires principaux par publication
                for ($i = 0; $i < 3; $i++) {

                    $commentAuthor = $members[($index + $i + 2) % count($members)];

                    $comment = CommunityComment::firstOrCreate(
                        [
                            'community_post_id' => $post->id,
                            'user_id' => $commentAuthor->id,
                            'parent_id' => null,
                            'body' => $bank[($index + $i) % count($bank)],
                        ],
                        [
                            'status' => 'published',
                        ]
                    );

                    $createdComments[] = $comment;

                    // Une réponse à chaque commentaire
                    $replyAuthor = $members[($index + $i + 5) % count($members)];

                    CommunityComment::firstOrCreate(
                        [
                            'community_post_id' => $post->id,
                            'user_id' => $replyAuthor->id,
                            'parent_id' => $comment->id,
                            'body' => $replyBanks[($index + $i) % count($replyBanks)],
                        ],
                        [
                            'status' => 'published',
                        ]
                    );
                }
            }

            // --------------------------------------------------
            // 5. RÉACTIONS
            // --------------------------------------------------

            $reactionTypes = [
                'like',
                'love',
                'fire',
                'idea',
            ];

            foreach ($posts as $index => $post) {

                // Entre 5 et 8 réactions par publication
                $reactionCount = 5 + ($index % 4);

                for ($i = 0; $i < $reactionCount; $i++) {

                    $member = $members[($index + $i + 3) % count($members)];

                    CommunityReaction::updateOrCreate(
                        [
                            'community_post_id' => $post->id,
                            'user_id' => $member->id,
                        ],
                        [
                            'type' => $reactionTypes[($index + $i) % count($reactionTypes)],
                        ]
                    );
                }
            }

            // --------------------------------------------------
            // 6. SIGNALEMENTS DE DÉMONSTRATION
            // --------------------------------------------------

            $reportSamples = [
                [
                    'post_index' => 1,
                    'member_index' => 6,
                    'reason' => 'other',
                    'details' => 'Signalement fictif pour tester le traitement administratif.',
                    'status' => 'pending',
                ],
                [
                    'post_index' => 8,
                    'member_index' => 7,
                    'reason' => 'spam',
                    'details' => 'Exemple de signalement de démonstration.',
                    'status' => 'resolved',
                ],
                [
                    'post_index' => 15,
                    'member_index' => 9,
                    'reason' => 'inappropriate',
                    'details' => 'Signalement fictif pour tester les filtres.',
                    'status' => 'dismissed',
                ],
            ];

            foreach ($reportSamples as $sample) {

                $post = $posts[$sample['post_index']] ?? null;

                if (! $post) {
                    continue;
                }

                CommunityReport::firstOrCreate(
                    [
                        'user_id' => $members[$sample['member_index']]->id,
                        'community_post_id' => $post->id,
                        'community_comment_id' => null,
                        'reason' => $sample['reason'],
                    ],
                    [
                        'details' => $sample['details'],
                        'status' => $sample['status'],
                    ]
                );
            }

            // --------------------------------------------------
            // 7. RÉSUMÉ
            // --------------------------------------------------

            $this->command->info('Communauté INDOCILE initialisée.');
            $this->command->info('Membres fictifs : ' . count($members));
            $this->command->info('Publications créées : ' . count($posts));
            $this->command->info('Commentaires et réponses : ' . CommunityComment::count());
            $this->command->info('Réactions : ' . CommunityReaction::count());
            $this->command->info('Signalements : ' . CommunityReport::count());
        });
    }
}
