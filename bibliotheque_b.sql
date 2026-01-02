-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 02 jan. 2026 à 14:21
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `bibliotheque_b`
--

-- --------------------------------------------------------

--
-- Structure de la table `lecteurs`
--

CREATE TABLE `lecteurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `liste_lectures(emprunt)`
--

CREATE TABLE `liste_lectures(emprunt)` (
  `id_livre` int(11) DEFAULT NULL,
  `id_lecture` int(11) DEFAULT NULL,
  `date_emprunt` date NOT NULL,
  `date_retour` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `livres`
--

CREATE TABLE `livres` (
  `id` int(20) NOT NULL,
  `titre` varchar(100) NOT NULL,
  `auteur` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `maison_edition` varchar(100) NOT NULL,
  `nombre_exemplaire` int(50) NOT NULL,
  `image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `livres`
--

INSERT INTO `livres` (`id`, `titre`, `auteur`, `description`, `maison_edition`, `nombre_exemplaire`, `image_url`) VALUES
(1, 'Le monde s\'effondre ', 'Chinua Achebe', 'Le roman, chef-d\'œuvre de la littérature africaine moderne, offre une perspective interne sur une société africaine précoloniale complexe, avec ses propres lois, coutumes et systèmes de valeurs, avant qu\'elle ne soit irrémédiablement transformée par l\'influence occidentale. L\'intrigue suit le parcours tragique d\'Okonkwo, un homme respecté et travailleur, dont la vie et le statut social reposent sur le respect de ces traditions. L\'arrivée des missionnaires chrétiens et de l\'administration coloniale sème la discorde, divisant la communauté et érodant les structures sociales ancestrales, menant finalement à la destruction du monde d\'Okonkwo et à sa chute personnelle', 'Présence Africaine', 1, 'images/6941af4aa38b3_3719da7bd54eb5e7e1a46a15d336f47f.jpg'),
(3, 'Le Rêve du pêcheur', 'Hemley Boum (Cameroun)', 'Lauréat du Grand Prix Afrique 2025, ce roman tisse une fresque familiale entre le Cameroun colonial et la France contemporaine. Il explore la quête d\'identité d\'un psychologue parisien qui retourne sur les traces de son grand-père, un pêcheur dont la vie fut bouleversée par les changements brutaux du monde.', 'Gallimard (Collection Blanche)', 1, 'images/6941a7a016712_REVE DU PECHEUR.jpg'),
(4, 'Les Impatientes', 'Djaïli Amadou Amal (Cameroun)', 'Ce roman bouleversant brise le tabou sur la condition féminine au Sahel en suivant le destin de trois femmes liées par le mariage et les traditions. Il traite avec force du mariage forcé, des violences conjugales et de la polygamie sous l\'injonction sociale de la « patience ».', 'Emmanuelle Collas (Grand format) / J\'ai lu (Poche)', 2, 'images/6941ae55794cf_Les impatientes – DJAÏLI Amadou Amal – 2020 Ed_ Emmanuelle COLLAS.jpg'),
(5, 'La Plus Secrète Mémoire des hommes', 'Mohamed Mbougar Sarr (Sénégal)', 'Prix Goncourt 2021, ce livre est une enquête littéraire fascinante. Un jeune écrivain sénégalais découvre à Paris un livre mythique publié en 1938 par un auteur mystérieux, le « Rimbaud nègre ». C’est une réflexion profonde sur le lien entre l’Afrique et l’Occident', 'Philippe Rey / Jimsaan', 1, 'images/6941adef58e9a_La plus secrète mémoire des hommes par Mohamed Mbougar Sarr couverture souple _ Indigo Chapters.jpg'),
(6, 'Une si longue lettre', 'Mariama Bâ (Sénégal)', 'Ce roman épistolaire est un pilier de la littérature féministe africaine. Ramatoulaye, qui vient de perdre son mari, écrit à sa meilleure amie Aïssatou. Elle y confie son amertume face à la polygamie et sa réflexion sur le rôle des femmes dans une société en pleine mutation.', 'Présence Africaine', 2, 'images/6941b5f7df2b5_Une si longue lettre.jpg'),
(7, 'Le Soleil des indépendances', 'Ahmadou Kourouma (Côte d\'Ivoire)', 'Chef-d\'œuvre de la satire politique, ce roman raconte les désillusions de Fama, un prince malinké déchu, face aux nouvelles administrations post-indépendance. Kourouma y utilise une langue française « malinkisée », pleine d\'images et de proverbes, pour dénoncer la corruption.', 'Seuil', 1, 'images/6941ae8bd8b99_Ahmadou-Kourouma - Les soleils des independances.jpg'),
(8, 'Ville cruelle', ' Eza Boto (Alexandre Biyidi, alias Mongo Beti) (Cameroun)', ' Situé à l\'époque coloniale, le récit suit Banda, un jeune homme qui tente de vendre son cacao en ville pour payer la dot de sa future épouse. Il se retrouve confronté à la violence, au racisme et à l\'exploitation du système colonial urbain. ', 'Présence Africaine', 2, 'images/6941ae24a4e01_Ville cruelle.jpg'),
(9, 'Le Tour du monde en quatre-vingts jours', 'Jules Verne (écrivain français, 1828-1905)', 'C\'est un roman d\'aventures et d\'anticipation qui raconte le défi fou de Phileas Fogg, un gentleman londonien rigide et méthodique. Suite à un pari de 20 000 livres avec les membres de son club, il s\'engage à faire le tour de la Terre en 80 jours, une prouesse rendue possible par l\'ouverture du canal de Suez et le développement des chemins de fer.Accompagné de son valet français Passepartout, il traverse l\'Égypte, l\'Inde, la Chine, le Japon et l\'Amérique, tout en étant poursuivi par l\'inspecteur Fix, qui le prend pour un braqueur de banque. Le récit est célèbre pour son suspense, son humour et son dénouement lié au décalage horaire.', 'Pierre-Jules Hetzel', 3, 'images/80jrs.jpg'),
(10, ' L\'Étranger', 'Albert Camus', 'Aujourd\'hui, maman est morte. Ou peut-être hier, je ne sais pas. J\'ai reçu un télégramme de l\'orphelinat : \'Mère décédée. Enterrement demain. Sentiments distingués.\' Cela ne veut rien dire. C\'était peut-être hier.', ' Gallimard (Collection Folio)', 4, 'uploads/1766513489_etranger.jpg'),
(11, 'Jamais plus (It Ends with Us)', 'Colleen Hoover', ' Lily Blossom Bloom a toujours travaillé dur pour la vie qu\'elle veut. Elle a ouvert sa propre boutique de fleurs et rencontre Ryle Kincaid, un neurochirurgien brillant et têtu. Alors qu\'elle tombe amoureuse, son premier amour, Atlas Corrigan, réapparaît soudainement, mettant en péril sa relation actuelle et la forçant à prendre des décisions impossibles pour son avenir.', ' Hugo Roman (pour l\'édition française)', 3, 'uploads/1766515458_Livre Jamais Plus - Colleen Hoover.jpg'),
(12, 'Dune (Premier tome du cycle de Dune)', 'Frank Herbert', ' L\'histoire suit Paul Atréides, un jeune homme doué dont le destin dépasse l\'entendement. Sa famille accepte la gestion de la planète Arrakis, une terre désertique et hostile qui est l\'unique source de \"l\'Épice\", la substance la plus précieuse de l\'univers. Trahi par ses ennemis, Paul doit survivre parmi les redoutables indigènes du désert, les Fremen, tout en faisant face à ses visions prophétiques qui pourraient changer l\'avenir de l\'humanité.', 'Éditions Robert Laffont (Collection Ailleurs et Demain) ou Pocket pour le format poche.', 2, 'uploads/1766933066_Le cycle de Dune _ Quelle influence a pu avoir ce monument de la science-fiction _ (Frank Herbert).jpg'),
(13, 'Kolkhoze', 'Emmanuel Carrère', 'Un récit brut qui explore les réalités humaines avec la précision caractéristique de Carrère, considéré comme l\'un des titres phares de la rentrée 2025.', 'P.O.L', 5, 'uploads/1766933315_Kolkhoze, d’Emmanuel Carrère _ Entre Tolstoï et Dostoïevski.jpg'),
(14, 'L\'Appel : Histoire d\'une femme argentine', 'Leila Guerriero', 'Prix du meilleur livre étranger 2025 (catégorie non-fiction), cet ouvrage retrace un destin argentin poignant à travers une enquête journalistique et littéraire.', 'Rivages', 3, 'uploads/1766933445_L\' appel by LEILA GUERRIERO _ Indigo Chapters.jpg'),
(15, 'Onyx Storm (Série The Empyrean, Tome 3)', 'Rebecca Yarros', 'Suite de la saga phénomène entamée avec Fourth Wing. Ce mélange de fantasy épique et de romance militaire reste l\'un des livres les plus populaires et discutés fin 2024 et début 2025.', 'Hugo Roman', 1, 'uploads/1766933537_Onyx Storm Book 3_ The Epic Finale of Power, Betrayal, and Redemption.jpg'),
(16, 'La Femme de ménage', 'Freida McFadden', 'Un thriller psychologique addictif devenu un succès mondial massif, dominant les ventes en 2024 et restant un incontournable des clubs de lecture en 2025. ', 'City Edition', 1, 'uploads/1766933692_téléchargement.jpg'),
(17, 'L\'Inventaire des rêves', 'Chimamanda Ngozi Adichie', 'L\'une des sorties les plus attendues du printemps 2025 par la célèbre autrice de Half of a Yellow Sun. ', 'Gallimard', 2, 'uploads/1766933793_L\'inventaire des rêves.jpg');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `lecteurs`
--
ALTER TABLE `lecteurs`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `liste_lectures(emprunt)`
--
ALTER TABLE `liste_lectures(emprunt)`
  ADD UNIQUE KEY `id_livre` (`id_livre`),
  ADD UNIQUE KEY `id_livre_2` (`id_livre`),
  ADD KEY `id_lecture` (`id_lecture`);

--
-- Index pour la table `livres`
--
ALTER TABLE `livres`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `lecteurs`
--
ALTER TABLE `lecteurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `livres`
--
ALTER TABLE `livres`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
