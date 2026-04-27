-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 27 avr. 2026 à 23:15
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `bm_shop`
--

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(10) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `admin_email` varchar(255) NOT NULL,
  `admin_pass` varchar(255) NOT NULL,
  `admin_image` text NOT NULL DEFAULT 'profile.png',
  `admin_about` text NOT NULL,
  `admin_contact` varchar(255) NOT NULL,
  `admin_job` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`admin_id`, `admin_name`, `admin_email`, `admin_pass`, `admin_image`, `admin_about`, `admin_contact`, `admin_job`) VALUES
(1, 'Rachid Tounsy', 'RachidTounsy1@gmail.com', '0000', 'RACHID TOUNSY.png', ' Digital Marketing & Full Stack Developer\r\nDéveloppeur Full Stack et spécialiste en marketing digital avec 4 ans d’expérience dans la création et l’optimisation de solutions d’email marketing. Rigoureux, autonome et orienté résultats, je contribue au développement d’outils performants et à l’automatisation des processus.', '0610134497', 'Digital Marketing & Full Stack Developer');

-- --------------------------------------------------------

--
-- Structure de la table `cart`
--

CREATE TABLE `cart` (
  `p_id` int(10) NOT NULL,
  `ip_add` varchar(255) NOT NULL,
  `qty` int(10) NOT NULL,
  `size` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `cart`
--

INSERT INTO `cart` (`p_id`, `ip_add`, `qty`, `size`) VALUES
(14, '::1', 1, '');

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `cat_id` int(10) NOT NULL,
  `cat_title` text NOT NULL,
  `cat_desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`cat_id`, `cat_title`, `cat_desc`) VALUES
(1, 'Men ', 'Men Men Men Men Men Men '),
(2, 'Women', 'Women Women Women Women '),
(3, 'Kids ', 'Kids Kids Kids Kids ');

-- --------------------------------------------------------

--
-- Structure de la table `commentaires`
--

CREATE TABLE `commentaires` (
  `commentaire_id` int(11) NOT NULL,
  `commentaire_name` varchar(255) NOT NULL,
  `commentaire_email` text NOT NULL,
  `commentaire_message` text NOT NULL,
  `Affichage` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `commentaires`
--

INSERT INTO `commentaires` (`commentaire_id`, `commentaire_name`, `commentaire_email`, `commentaire_message`, `Affichage`) VALUES
(69, ' ibrahim', 'ibrahim@gmail.com', ' hi tnx for this good product', 1),
(70, ' rachid tounsy ', 'rtest@gmail.com', ' hi ...', 0);

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `Contact_id` int(10) NOT NULL,
  `Contact_Name_us` text NOT NULL,
  `Contact_Email_us` text NOT NULL,
  `Contact_Subject_us` text NOT NULL,
  `Contact_Message_us` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `contact`
--

INSERT INTO `contact` (`Contact_id`, `Contact_Name_us`, `Contact_Email_us`, `Contact_Subject_us`, `Contact_Message_us`) VALUES
(1, 'Rachid Tounsy', 'Rachidtounsy1@gmail.com', 'test 1 ', 'test  contact test  contact test  contact test  contact test  contact test  contact ');

-- --------------------------------------------------------

--
-- Structure de la table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(10) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_pass` varchar(255) NOT NULL,
  `customer_city` text NOT NULL,
  `customer_contact` varchar(255) NOT NULL,
  `customer_address` text NOT NULL,
  `customer_image` text NOT NULL DEFAULT 'profile.png',
  `customer_ip` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `customers`
--

INSERT INTO `customers` (`customer_id`, `customer_name`, `customer_email`, `customer_pass`, `customer_city`, `customer_contact`, `customer_address`, `customer_image`, `customer_ip`) VALUES
(8, 'rachid', 'rachid@gmail.com', 'rachid@gmail.com', 'tanger', '0610134497', 'tanger ...', 'profile.png', '');

-- --------------------------------------------------------

--
-- Structure de la table `customer_orders`
--

CREATE TABLE `customer_orders` (
  `order_id` int(10) NOT NULL,
  `customer_id` int(10) NOT NULL,
  `due_amount` int(100) NOT NULL,
  `invoice_no` int(100) NOT NULL,
  `qty` int(10) NOT NULL,
  `size` text NOT NULL,
  `order_date` date NOT NULL,
  `order_status` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `customer_orders`
--

INSERT INTO `customer_orders` (`order_id`, `customer_id`, `due_amount`, `invoice_no`, `qty`, `size`, `order_date`, `order_status`) VALUES
(1, 3, 90, 147223448, 3, 'Large', '2021-03-28', 'Complete'),
(2, 3, 150, 1012918740, 1, '', '2021-03-28', 'Complete'),
(3, 1, 150, 774396712, 5, 'Medium', '2021-03-28', 'pending'),
(4, 7, 90, 406198451, 1, '', '2021-03-29', 'Complete'),
(5, 7, 570, 406198451, 3, 'Small', '2021-03-29', 'Complete'),
(6, 1, 190, 2145629680, 1, '', '2021-03-29', 'Complete'),
(7, 1, 150, 1986397637, 1, 'Small', '2025-05-09', 'pending'),
(8, 1, 190, 1986397637, 1, '', '2025-05-09', 'pending'),
(9, 1, 260, 1986397637, 1, '', '2025-05-09', 'pending'),
(10, 1, 90, 373790439, 1, '', '2025-05-09', 'pending'),
(11, 1, 350, 373790439, 1, '', '2025-05-09', 'pending');

-- --------------------------------------------------------

--
-- Structure de la table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(10) NOT NULL,
  `invoice_no` int(10) NOT NULL,
  `amount` int(10) NOT NULL,
  `payment_mode` varchar(100) NOT NULL,
  `ref_no` int(100) NOT NULL,
  `code` int(100) NOT NULL,
  `payment_date` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `payments`
--

INSERT INTO `payments` (`payment_id`, `invoice_no`, `amount`, `payment_mode`, `ref_no`, `code`, `payment_date`) VALUES
(3, 406198451, 90, 'Paypall', 123, 321, '03-28-2021'),
(4, 406198451, 140, 'Payoneer', 123, 2316201, '03/28/2021'),
(5, 2145629680, 140, 'Paypall', 123, 321, '03-28-2021');

-- --------------------------------------------------------

--
-- Structure de la table `pending_orders`
--

CREATE TABLE `pending_orders` (
  `order_id` int(10) NOT NULL,
  `customer_id` int(10) NOT NULL,
  `invoice_no` int(10) NOT NULL,
  `product_id` int(100) NOT NULL,
  `qty` int(10) NOT NULL,
  `size` text NOT NULL,
  `order_status` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `pending_orders`
--

INSERT INTO `pending_orders` (`order_id`, `customer_id`, `invoice_no`, `product_id`, `qty`, `size`, `order_status`) VALUES
(3, 1, 774396712, 13, 5, 'Medium', 'pending');

-- --------------------------------------------------------

--
-- Structure de la table `products`
--

CREATE TABLE `products` (
  `product_id` int(10) NOT NULL,
  `p_cat_id` int(10) NOT NULL,
  `cat_id` int(10) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `product_title` text NOT NULL,
  `product_img1` text NOT NULL,
  `product_img2` text NOT NULL,
  `product_img3` text NOT NULL,
  `product_price` int(10) NOT NULL,
  `product_keywords` text NOT NULL,
  `product_desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `products`
--

INSERT INTO `products` (`product_id`, `p_cat_id`, `cat_id`, `date`, `product_title`, `product_img1`, `product_img2`, `product_img3`, `product_price`, `product_keywords`, `product_desc`) VALUES
(2, 2, 1, '2021-03-27 13:41:41', 'black canvas belt', 'black-canvas-belt-on-white-background 3.jpg', 'brown-canvas-belt-on-white-background.jpg', 'brown-orange-pink-black-canvas-belt-on-white-background.jpg', 60, 'black canvas belt', '&lt;p&gt;New black canvas belt&lt;/p&gt;'),
(3, 2, 1, '2021-03-27 14:03:57', 'black leather belt ', 'black-leather-belt-on-white-background (1).jpg', 'black-leather-belt-on-white-background.jpg', 'brown-orange-pink-black-canvas-belt-on-white-background.jpg', 60, 'black leather belt ', '<p>new&nbsp;black leather belt&nbsp;&nbsp;</p>'),
(4, 1, 1, '2021-03-27 13:48:45', 'Jacket  african ', 'street-fashion-concept-close-up-of-young-handsome-african-man-wearing-sweatshirt-against-white (1).jpg', 'street-fashion-concept-close-up-of-young-handsome-african-man-wearing-sweatshirt-against-white.jpg', 'street-fashion-concept-close-up-of-young-handsome-african-man-wearing-sweatshirt-against-white (1).jpg', 130, 'Jacket  african', '<p>New&nbsp;Jacket&nbsp; african</p>'),
(5, 5, 1, '2021-03-27 13:52:49', 'Grey man T-Shirt', 'grey-man-1.jpg', 'grey-man-2.jpg', 'grey-man-3.jpg', 80, 'Grey man T-Shirt ', '&lt;p&gt;new Grey man T-Shirt&lt;/p&gt;'),
(6, 3, 1, '2021-03-27 14:11:06', 'thai boy student shoes', 'thai-boy-student-shoes-and-live-turtle-on-white-background.jpg', 'thai-boy-student-shoes-on-white-background.jpg', 'thai-boy-student-shoes-and-live-turtle-on-white-background.jpg', 230, 'thai boy student shoes', '&lt;p&gt;new&amp;nbsp;thai boy student shoes&lt;/p&gt;'),
(7, 4, 3, '2021-03-28 10:10:31', 'boys Puffer Coat Detachable', 'J 1.PNG', 'boys-Puffer-Coat-With-Detachable-Hood-2.jpg', 'J2.PNG', 200, 'boys Puffer Coat Detachable', '<p>New&nbsp;boys Puffer Coat Detachable</p>'),
(8, 1, 2, '2021-03-27 14:29:34', 'Mobile Power Jacket ', 'Mobile-Power-Jacket.jpg', 'Mobile-Power-Jacket-2.jpg', 'Mobile-Power-Jacket-3.jpg', 150, 'Mobile Power Jacket ', '&lt;p&gt;new&amp;nbsp;Mobile Power Jacket&amp;nbsp;&lt;/p&gt;'),
(9, 2, 1, '2021-03-27 14:33:35', ' black hat', 'retro-black-hat-isolated-on-white (1).jpg', 'retro-black-hat-isolated-on-white 2.jpg', 'retro-black-hat-isolated-on-white.jpg', 90, ' black hat', '&lt;p&gt;New&amp;nbsp;&amp;nbsp;black hat&lt;/p&gt;'),
(10, 3, 1, '2021-03-27 14:36:07', 'winter boots', 'winter-boots 2.jpg', 'winter-boots.jpg', 'winter-boots 2.jpg', 300, 'winter boots', '&lt;p&gt;New&amp;nbsp;winter boots&lt;/p&gt;'),
(11, 3, 1, '2021-03-27 14:44:34', 'Shoes  Adidas', 'Man-Adidas-Suarez-Slop-On-01.jpg', 'Man-Adidas-Suarez-Slop-On-02.jpg', 'Man-Adidas-Suarez-Slop-On-03.jpg', 350, 'Shoes Man Adidas', '&lt;p&gt;new&amp;nbsp;Shoes&amp;nbsp; Adidas&lt;/p&gt;'),
(12, 3, 2, '2021-03-27 14:57:59', 'High Heels Women ', 'High Heels Women Pantofel Brukat-1.jpg', 'High Heels Women Pantofel Brukat-2.jpg', 'High Heels Women Pantofel Brukat-3.jpg', 190, 'High Heels Women Brukat ', '&lt;p&gt;nwe Shode Women&lt;/p&gt;'),
(13, 2, 1, '2021-03-27 15:34:17', 'black mens socks ', 'black-men-s-socks-in-the-bedroom-near-the-clothes-hanger (1).jpg', 'black-men-s-socks-in-the-bedroom-near-the-clothes-hanger.jpg', 'black-men-s-socks-in-the-bedroom-near-the-clothes-hanger (1).jpg', 30, 'black mens socks ', '&lt;p&gt;black mens socks&amp;nbsp;&lt;/p&gt;'),
(14, 1, 2, '2021-03-28 10:12:00', 'Jacket  Women ', 'J W1.PNG', 'J W3.PNG', 'JW 2.PNG', 260, 'Jacket  Women ', '<p>New&nbsp;Jacket&nbsp; Women&nbsp;</p>');

-- --------------------------------------------------------

--
-- Structure de la table `product_categories`
--

CREATE TABLE `product_categories` (
  `p_cat_id` int(10) NOT NULL,
  `p_cat_title` text NOT NULL,
  `p_cat_desc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `product_categories`
--

INSERT INTO `product_categories` (`p_cat_id`, `p_cat_title`, `p_cat_desc`) VALUES
(1, 'Jackets', 'New Jackets .....'),
(2, 'Accessories ', 'New Accessories........'),
(3, 'Shoes', 'New Shoes ....'),
(4, ' Coats ', 'New Coats New Coats  New Coats'),
(5, 'T-Shirt', 'New  T-Shirt New  T-Shirt '),
(8, '  Trousers  ', 'new  trousers ');

-- --------------------------------------------------------

--
-- Structure de la table `salutations`
--

CREATE TABLE `salutations` (
  `salutation_id` int(10) NOT NULL,
  `salutation_text` text NOT NULL,
  `salutation_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `salutations`
--

INSERT INTO `salutations` (`salutation_id`, `salutation_text`, `salutation_date`) VALUES
(5, '   Welcome to your Bm-Shop, 5% discount on all our products until the end of this month ', '0000-00-00');

-- --------------------------------------------------------

--
-- Structure de la table `slider`
--

CREATE TABLE `slider` (
  `slide_id` int(10) NOT NULL,
  `slide_name` varchar(255) NOT NULL,
  `slide_image` text NOT NULL,
  `slide_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `slider`
--

INSERT INTO `slider` (`slide_id`, `slide_name`, `slide_image`, `slide_url`) VALUES
(5, 'slaider 1', 'slider 1  BM-Shop.jpg', ''),
(6, 'slaider 2', 'slider 2 BM-Shop.jpg', ''),
(7, 'slaider 3', 'slider 3 BM-Shop.jpg', ''),
(8, 'slaider 4', 'slider 4 BM-Shop.jpg', '');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Index pour la table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`p_id`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`cat_id`);

--
-- Index pour la table `commentaires`
--
ALTER TABLE `commentaires`
  ADD PRIMARY KEY (`commentaire_id`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`Contact_id`);

--
-- Index pour la table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Index pour la table `customer_orders`
--
ALTER TABLE `customer_orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Index pour la table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Index pour la table `pending_orders`
--
ALTER TABLE `pending_orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Index pour la table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Index pour la table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`p_cat_id`);

--
-- Index pour la table `salutations`
--
ALTER TABLE `salutations`
  ADD PRIMARY KEY (`salutation_id`);

--
-- Index pour la table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`slide_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `cat_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `commentaires`
--
ALTER TABLE `commentaires`
  MODIFY `commentaire_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT pour la table `contact`
--
ALTER TABLE `contact`
  MODIFY `Contact_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `customer_orders`
--
ALTER TABLE `customer_orders`
  MODIFY `order_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `pending_orders`
--
ALTER TABLE `pending_orders`
  MODIFY `order_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT pour la table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `p_cat_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `salutations`
--
ALTER TABLE `salutations`
  MODIFY `salutation_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `slider`
--
ALTER TABLE `slider`
  MODIFY `slide_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
