-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2025 at 10:16 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `foodfusiondb`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `user_id`, `recipe_id`, `comment_text`, `created_at`) VALUES
(1, 2, 1, 'Hello', '2025-03-17 09:35:37'),
(2, 3, 2, 'Hello', '2025-03-17 10:00:10'),
(3, 3, 1, 'Hello', '2025-03-17 10:06:53'),
(5, 10, 15, 'Hello', '2025-04-04 09:16:21'),
(6, 10, 1, 'hi..', '2025-04-04 09:17:24'),
(7, 10, 13, 'hi', '2025-04-04 09:18:33'),
(8, 3, 3, 'hello...', '2025-04-04 13:25:22'),
(9, 3, 8, 'hi', '2025-04-04 13:27:20'),
(10, 3, 13, 'hello', '2025-04-04 13:28:07'),
(11, 3, 15, 'hi', '2025-04-04 13:33:25'),
(12, 3, 7, 'hello', '2025-04-04 13:34:35'),
(13, 3, 5, 'hi', '2025-04-04 13:35:08'),
(14, 3, 2, 'hi', '2025-04-04 13:40:04'),
(15, 3, 6, 'hello', '2025-04-04 13:47:44'),
(16, 3, 11, 'hello', '2025-04-04 13:48:03'),
(17, 3, 12, 'hello', '2025-04-04 13:49:25'),
(18, 6, 12, 'hello', '2025-04-04 13:57:26'),
(19, 6, 11, 'hi', '2025-04-04 13:58:20'),
(20, 6, 13, 'hello', '2025-04-04 14:05:40'),
(21, 6, 10, 'good recipe', '2025-04-04 14:06:50'),
(22, 6, 8, 'hello', '2025-04-04 14:08:38'),
(23, 6, 9, 'amazing..', '2025-04-04 14:22:59'),
(24, 6, 15, 'I love it..', '2025-04-04 14:46:17'),
(25, 6, 7, 'must try this recipe', '2025-04-04 14:47:00'),
(27, 2, 12, 'hello', '2025-04-06 02:59:41'),
(28, 2, 12, 'hello', '2025-04-06 04:14:16'),
(29, 1, 26, 'Hello...', '2025-04-12 13:49:41'),
(30, 1, 27, 'Hello...', '2025-04-14 12:06:12'),
(31, 15, 27, 'hi...', '2025-04-19 04:50:32'),
(32, 15, 3, 'hi...', '2025-04-19 04:50:59'),
(33, 15, 25, 'hello', '2025-04-19 04:51:15'),
(34, 15, 23, 'hello...', '2025-04-19 04:53:19'),
(35, 15, 22, 'hi....', '2025-04-19 04:58:29'),
(36, 15, 30, 'hi', '2025-04-19 05:04:08'),
(37, 16, 33, 'hi', '2025-04-19 11:56:40'),
(38, 16, 10, 'hello', '2025-04-19 11:58:32'),
(39, 1, 35, 'hi', '2025-04-24 07:44:56'),
(40, 1, 27, 'testing', '2025-04-26 07:28:03');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `phone` text NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `email`, `phone`, `message`, `submitted_at`) VALUES
(1, 'Thet Htar', 'th123@gmail.com', '+95 091234567', 'Hello', '2025-03-18 03:40:48'),
(2, 'John Smith', 'johnsmith@gmail.com', '+1 01234567', 'Hello....', '2025-03-28 09:10:04'),
(3, 'Rachel Green', 'rachelg@gmail.com', '+1 017777777', 'Hello. I would like to join a cooking event.', '2025-04-12 06:39:43'),
(4, 'Elle Woods', 'ellewoods@gmail.com', '+1 014444444', 'Hello.', '2025-04-12 06:42:15'),
(5, 'Willy Wonka', 'willyw@gmail.com', '+1 01 55555555', 'Hello. How can I join a cooking event?', '2025-04-12 06:45:57'),
(6, 'Thet Htar', 'thethtar1@gmail.com', '+95 9 111-111-111', 'Hello....', '2025-04-14 13:38:59'),
(7, 'Tom Holland', 'tomh1@gmail.com', '+1 01 222-222-222', 'Hello', '2025-04-19 11:59:14'),
(8, 'Test Test', 'test@gmail.com', '+95 9 111-111-111', 'testing', '2025-04-26 07:25:53');

-- --------------------------------------------------------

--
-- Table structure for table `cooking_events`
--

CREATE TABLE `cooking_events` (
  `event_id` int(11) NOT NULL,
  `event_name` text NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `location` text NOT NULL,
  `event_description` text DEFAULT NULL,
  `max_participants` int(11) DEFAULT NULL,
  `event_image` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cooking_events`
--

INSERT INTO `cooking_events` (`event_id`, `event_name`, `event_date`, `event_time`, `location`, `event_description`, `max_participants`, `event_image`, `created_at`, `updated_at`) VALUES
(1, 'Italian Pasta Masterclass', '2025-04-10', '18:00:00', 'Downtown Cooking Studio, London', 'Learn to make authentic Italian pasta from scratch with a professional chef.', 20, 'images/FF16.jpg', '2025-03-27 09:03:23', '2025-03-27 09:42:52'),
(2, 'Sushi Rolling Night', '2025-04-20', '19:00:00', 'Sakura Sushi Academy, Birmingham', 'Hands-on sushi-making experience with fresh ingredients and expert guidance.', 25, 'images/FF17.jpg', '2025-03-27 09:03:23', '2025-03-27 09:43:17'),
(3, 'BBQ Grill Techniques', '2025-05-05', '16:00:00', 'Riverside Park, Leeds', 'Master the art of grilling with BBQ experts in this outdoor event.', 30, 'images/FF5.jpg', '2025-03-27 09:03:23', '2025-03-27 09:43:38'),
(4, 'French Pastry Perfection', '2025-05-12', '10:00:00', 'Le Petit Pâtisserie, Edinburgh', 'Create classic French pastries like croissants and éclairs.', 12, 'images/FF31.webp', '2025-03-27 09:03:23', '2025-03-27 09:42:13');

-- --------------------------------------------------------

--
-- Table structure for table `culinary_resources`
--

CREATE TABLE `culinary_resources` (
  `culinary_id` int(11) NOT NULL,
  `culinary_title` text NOT NULL,
  `culinary_type` enum('CookingTutorial','RecipeCard','Instructional','') NOT NULL,
  `culinary_file` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `culinary_resources`
--

INSERT INTO `culinary_resources` (`culinary_id`, `culinary_title`, `culinary_type`, `culinary_file`) VALUES
(1, 'Mastering Knife Skills: The Guide to Chopping Like a Pro', 'Instructional', 'video/CR1.mp4'),
(2, 'Effortless Recipe of Chicken Adobo: Filipino Comfort Food', 'CookingTutorial', 'video/ChickenAdobo.mp4'),
(3, 'Brown and Grey Delicate Modern English Toffee Recipe Card', 'RecipeCard', 'images/RC4.png'),
(4, 'Simple Chicken Recipe Card', 'RecipeCard', 'images/RC1.png'),
(5, 'Creamy Fruit Salad Recipe Card', 'RecipeCard', 'images/RC2.png'),
(6, 'Traditional Christmas Pudding Recipe Card', 'RecipeCard', 'images/RC3.png'),
(7, 'Easy Homemade Recipe of Classic Chocolate Chip Cookies', 'CookingTutorial', 'video/ChocolateChipCookies.mp4'),
(8, 'How to Slice Salmon for Sushi & Sashimi', 'Instructional', 'video/CR2.mp4'),
(9, 'How to Sharpen Dull Knives - An Easy Way', 'Instructional', 'video/CR3.mp4'),
(10, 'Making Tanghulu: A Chinese snack where fresh fruit is coated in melted sugar', 'CookingTutorial', 'video/TanghuluRecipe.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `culinary_trends`
--

CREATE TABLE `culinary_trends` (
  `trend_id` int(11) NOT NULL,
  `trend_name` text NOT NULL,
  `trend_description` text NOT NULL,
  `trend_image` text DEFAULT NULL,
  `popularity` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `culinary_trends`
--

INSERT INTO `culinary_trends` (`trend_id`, `trend_name`, `trend_description`, `trend_image`, `popularity`, `is_active`, `created_at`) VALUES
(1, 'Climate-Conscious Cuisine', 'Dishes designed with carbon footprint in mind - featuring locally-sourced ingredients, regenerative agriculture produce, and climate-positive proteins. Menus now commonly display CO2 emissions alongside prices.', 'images/carbon.jpg', 85, 1, '2025-03-31 11:15:03'),
(2, 'Zero-Waste Fermentation', 'Hyper-local fermentation labs transforming food scraps into gourmet ingredients. Think kimchi from carrot tops, kombucha from apple peels, and miso from spent grain.', 'images/zero-waste.webp', 76, 1, '2025-03-31 14:03:37'),
(3, '3D-Printed Personalized Nutrition', 'Restaurants offering meals printed based on your DNA profile and microbiome analysis. Custom vitamin-enriched shapes and textures tailored to individual dietary needs.', 'images/3D.jpeg', 76, 1, '2025-03-31 14:04:32'),
(4, 'AI-Generated Flavor Pairings', 'Chefs using machine learning algorithms to discover unprecedented flavor combinations. Recent hits include strawberry-basil-black garlic desserts and coffee-infused savory dishes with umami mushrooms.', 'images/flavor.jpg', 88, 1, '2025-03-31 14:05:00');

-- --------------------------------------------------------

--
-- Table structure for table `educational_resources`
--

CREATE TABLE `educational_resources` (
  `education_id` int(11) NOT NULL,
  `education_title` text NOT NULL,
  `education_type` enum('Resource','Video','Infographic','') NOT NULL,
  `education_file` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `educational_resources`
--

INSERT INTO `educational_resources` (`education_id`, `education_title`, `education_type`, `education_file`) VALUES
(1, 'The Ultimate Guide to Solar Energy', 'Resource', 'resource/Basics_solar_cooking_manual.pdf'),
(2, 'Solar Cooking Manual - Basics', 'Resource', 'resource/Guide_to_Solor_Energy.pdf'),
(3, 'Solar Cooking Pack', 'Resource', 'resource/solar-cooking-pack.pdf'),
(4, 'Benefits of Renewable Energy', 'Infographic', 'images/FF30.png'),
(5, 'Solar Cooking: Get to Know About Cooking with Solar Energy', 'Video', 'video/SolarCooking.mp4'),
(6, 'Foodcycler - Converting food waste into nutrient-rich soil amendment in just hours', 'Video', 'video/Foodcycler.mp4'),
(7, 'Solar Oven', 'Infographic', 'images/FF33.jpg'),
(8, 'Reducing Food Waste', 'Infographic', 'images/FF35.png');

-- --------------------------------------------------------

--
-- Table structure for table `event_user`
--

CREATE TABLE `event_user` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `joined_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_user`
--

INSERT INTO `event_user` (`id`, `user_id`, `event_id`, `joined_at`) VALUES
(1, 1, 4, '2025-04-14 22:34:28'),
(2, 1, 2, '2025-04-14 22:54:38'),
(3, 16, 3, '2025-04-19 18:30:05');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipe_id` int(11) NOT NULL,
  `rating_value` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `user_id`, `recipe_id`, `rating_value`, `created_at`) VALUES
(1, 3, 1, 5, '2025-03-18 08:43:49'),
(2, 2, 6, 5, '2025-03-18 13:02:18'),
(3, 1, 6, 5, '2025-03-18 09:01:26'),
(4, 3, 6, 4, '2025-03-18 09:08:55'),
(5, 3, 5, 5, '2025-03-18 09:12:46'),
(6, 3, 3, 4, '2025-03-18 09:16:10'),
(7, 3, 2, 5, '2025-03-18 09:17:19'),
(8, 2, 3, 5, '2025-03-18 13:09:04'),
(9, 2, 5, 4, '2025-03-18 13:16:49'),
(10, 2, 2, 3, '2025-03-22 02:45:23'),
(11, 10, 15, 5, '2025-04-04 09:15:03'),
(12, 3, 13, 4, '2025-04-04 13:28:23'),
(13, 6, 15, 4, '2025-04-04 14:28:30'),
(14, 6, 12, 5, '2025-04-04 14:33:58'),
(15, 6, 11, 4, '2025-04-04 14:19:08'),
(16, 6, 7, 4, '2025-04-04 14:19:37'),
(17, 6, 8, 4, '2025-04-04 14:20:42'),
(18, 6, 13, 5, '2025-04-04 14:28:45'),
(19, 6, 10, 4, '2025-04-04 14:34:55'),
(20, 6, 2, 4, '2025-04-04 14:38:25'),
(21, 6, 9, 5, '2025-04-04 14:44:31'),
(22, 1, 15, 5, '2025-04-05 11:41:08'),
(23, 1, 12, 4, '2025-04-05 11:41:23'),
(24, 1, 27, 3, '2025-04-26 07:28:11'),
(25, 15, 27, 4, '2025-04-19 04:50:26'),
(26, 15, 3, 4, '2025-04-19 04:50:42'),
(27, 16, 33, 3, '2025-04-19 11:56:45'),
(28, 16, 6, 4, '2025-04-19 11:58:18'),
(29, 1, 35, 3, '2025-04-24 07:44:51');

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

CREATE TABLE `recipes` (
  `recipe_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipe_title` varchar(255) NOT NULL,
  `recipe_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `recipe_image` varchar(300) DEFAULT NULL,
  `cuisine_type` text DEFAULT NULL,
  `dietary_preference` text DEFAULT NULL,
  `difficulty` text DEFAULT NULL,
  `ingredients` text NOT NULL,
  `instructions` text NOT NULL,
  `recipe_video` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `recipes`
--

INSERT INTO `recipes` (`recipe_id`, `user_id`, `recipe_title`, `recipe_description`, `created_at`, `updated_at`, `recipe_image`, `cuisine_type`, `dietary_preference`, `difficulty`, `ingredients`, `instructions`, `recipe_video`) VALUES
(1, 1, 'Tiramisu', 'A classic Italian dessert made with layers of coffee-soaked ladyfingers and a rich mascarpone cream, topped with cocoa powder.', '2025-03-14 08:40:48', '2025-04-03 08:57:32', 'images/FF25.jpg', 'Italian', 'Vegetarian', 'Medium', '250g mascarpone cheese\r\n¾ cup heavy cream\r\n3 tablespoons sugar\r\n1 teaspoon vanilla extract\r\n1 cup strong brewed coffee (cooled)\r\n2 tablespoons coffee liqueur (optional)\r\n12-14 ladyfinger biscuits\r\n2 tablespoons cocoa powder', '1. In a bowl, whisk mascarpone, heavy cream, sugar, and vanilla until smooth and thick.\r\n2. In a shallow dish, mix coffee and liqueur (if using).\r\n3. Dip ladyfingers quickly into the coffee mixture and layer them in a dish.\r\n4. Spread half of the mascarpone mixture over the ladyfingers.\r\n5. Repeat the layers with remaining ladyfingers and mascarpone.\r\n6. Dust the top with cocoa powder.\r\n7. Refrigerate for at least 4 hours before serving.\r\nCooking Tip: Since Tiramisu is a no-bake dessert, the flavors of the ingredients really stand out. Use high-quality mascarpone cheese, fresh eggs, real vanilla extract, and good espresso for the best taste.', 'https://www.youtube.com/embed/7VTtenyKRg4?si=gEgtuX6FT0Rl8qtm'),
(2, 1, 'Mango Smoothie', 'A refreshing and creamy mango smoothie made with ripe mangoes, milk, and yogurt. Perfect for a quick breakfast or a healthy snack.', '2025-03-14 11:13:57', '2025-04-12 05:26:59', 'images/FF23.webp', 'Global', 'Vegetarian', 'Easy', '1 ripe mango, peeled and diced\r\n1 cup milk (or almond milk for a dairy-free option)\r\n½ cup Greek yogurt (optional for creaminess)\r\n1 tablespoon honey or sugar (optional)\r\n½ teaspoon vanilla extract (optional)\r\n½ cup ice cubes', '1. Add all ingredients to a blender.\r\n2. Blend until smooth and creamy.\r\n3. Taste and adjust sweetness if needed.\r\n4. Pour into a glass and enjoy!\r\nCooking Tip: Use fresh mangoes for richer flavor.', 'https://www.youtube.com/embed/kv9Qux0IEno?si=-wkK8avrjB3OopRs'),
(3, 2, 'Chicken Fried Rice', 'A flavorful and savory stir-fried rice dish with chicken, vegetables, and eggs, seasoned with soy sauce and sesame oil.', '2025-03-14 11:17:09', '2025-04-06 07:05:36', 'images/FF21.jpg', 'Chinese', 'Non-Vegetarian', 'Medium', '2 cups cooked rice (preferably day-old)\r\n1 cup cooked chicken (shredded or diced)\r\n2 eggs, beaten\r\n½ cup carrots, diced\r\n½ cup peas (frozen or fresh)\r\n2 green onions, chopped\r\n2 cloves garlic, minced\r\n2 tablespoons soy sauce\r\n1 tablespoon oyster sauce (optional)\r\n1 teaspoon sesame oil\r\n2 tablespoons cooking oil', '1. Heat 1 tablespoon of oil in a pan over medium heat. \r\n2. Scramble the eggs, then set aside.\r\n3. Add another tablespoon of oil and sauté garlic, carrots, and peas for 2 minutes.\r\n4. Add the chicken and cook for another 2 minutes.\r\n5. Push ingredients to the side of the pan, add the rice, and stir-fry for a few minutes.\r\n6. Pour in soy sauce, oyster sauce (if using), and sesame oil. Mix well.\r\n7. Stir in scrambled eggs and green onions.\r\n8. Serve hot and enjoy!', 'https://www.youtube.com/embed/mUr-7wjhHuU?si=ViecBPYVNJKhQ1eC'),
(5, 1, 'Matcha Latte', 'A creamy and earthy Japanese green tea latte made with matcha powder, milk, and a touch of sweetness.', '2025-03-14 11:24:38', '2025-04-01 11:11:07', 'images/FF24.jpg', 'Japanese', 'Vegetarian', 'Easy', '1 teaspoon matcha powder\r\n2 tablespoons hot water (not boiling)\r\n1 cup milk (or almond/oat milk for dairy-free)\r\n1 teaspoon honey or sugar (optional)', '1. In a cup, sift the matcha powder to remove lumps.\r\n2. Add hot water and whisk vigorously using a bamboo whisk or a small whisk until frothy.\r\n3. Heat the milk in a saucepan or microwave until warm, then froth it using a frother or whisk.\r\n4. Pour the frothed milk over the matcha mixture.\r\n5. Stir in honey or sugar (if using), and enjoy!', 'https://www.youtube.com/embed/6RpdMJkkmQk?si=buKN1sKyfSnp1lU0'),
(6, 3, 'Pad Thai', 'A popular Thai stir-fried noodle dish with a tangy, sweet, and savory sauce, tossed with tofu, shrimp, or chicken.', '2025-03-14 11:32:43', '2025-04-01 11:01:47', 'images/FF26.jpg', 'Thai', 'Non-Vegetarian', 'Medium', '200g rice noodles\r\n1 cup shrimp or chicken (or tofu for vegetarian)\r\n2 tablespoons vegetable oil\r\n2 cloves garlic, minced\r\n1 egg, beaten\r\n1 cup bean sprouts\r\n2 green onions, chopped\r\n¼ cup crushed peanuts\r\nLime wedges for serving\r\nFor the Sauce:\r\n2 tablespoons fish sauce (or soy sauce for vegetarian)\r\n1 tablespoon tamarind paste\r\n1 tablespoon brown sugar\r\n½ teaspoon chili flakes (optional)', 'Cook rice noodles according to package instructions and set aside.\r\nHeat oil in a pan, add garlic, and sauté until fragrant.\r\nAdd shrimp or chicken and cook until done.\r\nPush ingredients to one side, pour in the beaten egg, and scramble.\r\nAdd the cooked noodles and pour in the sauce. Toss well to coat everything.\r\nStir in bean sprouts and green onions.\r\nServe with crushed peanuts and lime wedges on top.', 'https://www.youtube.com/embed/F5-nfxQjfZU?si=_95JwuPE_P-OGosJ'),
(7, 2, 'Chicken Wings', 'Crispy, flavorful chicken wings perfect for snacking or as a party appetizer.', '2025-03-28 09:25:18', '2025-04-01 11:06:35', 'images/FF20.webp', 'American', 'Non-Vegetarian', 'Medium', '1 lb chicken wings\r\n1 tablespoon baking powder\r\n1 teaspoon salt\r\n1 teaspoon garlic powder\r\n1/2 teaspoon black pepper\r\n1/2 teaspoon paprika\r\n1/2 cup hot sauce (e.g., Buffalo sauce)\r\n2 tablespoons melted butter', 'Preheat oven to 220°C (425°F).\r\nPat the chicken wings dry with paper towels.\r\nToss them with baking powder, salt, garlic powder, pepper, and paprika.\r\nPlace on a wire rack over a baking sheet and bake for 40-45 minutes, flipping halfway.\r\nMix hot sauce with melted butter and toss the wings in the sauce before serving.', 'https://www.youtube.com/embed/myVavHrIMpk?si=e-8_Tq4Mu9PMpZk3'),
(8, 2, 'Chicken Satay', 'Grilled chicken skewers marinated in a flavorful mix of spices, served with peanut sauce.', '2025-03-28 09:30:13', '2025-04-01 11:07:27', 'images/FF22.jpg', 'Thai', 'Non-Vegetarian', 'Medium', '500g chicken breast, cut into strips\r\n2 tablespoons soy sauce\r\n1 tablespoon curry powder\r\n1 tablespoon honey\r\n2 tablespoons coconut milk\r\n1 teaspoon garlic, minced\r\n1 teaspoon turmeric powder\r\n\r\nFor the peanut sauce:\r\n1/2 cup peanut butter\r\n2 tablespoons soy sauce\r\n1 tablespoon lime juice\r\n1 teaspoon honey\r\n1/4 cup coconut milk', '1. Mix soy sauce, curry powder, honey, coconut milk, garlic, and turmeric in a bowl.\r\n2. Marinate the chicken for at least 1 hour.\r\n3. Thread the chicken onto skewers.\r\n4. Grill on medium heat for about 10 minutes, turning occasionally.\r\n5. For the peanut sauce, mix all ingredients in a bowl until smooth.\r\n6. Serve the satay with the peanut sauce.\r\n\r\nCooking Tip: Soak skewers in water before grilling to prevent burning.', 'https://www.youtube.com/embed/OP2NXqTTMr0?si=lK_QQf8FpNjIaQnz'),
(9, 3, 'Beef Stir-Fry', 'A quick and flavorful stir-fried beef dish with vegetables and savory sauce.', '2025-03-28 09:37:30', '2025-04-01 11:02:46', 'images/FF28.jpg', 'Chinese', 'Non-Vegetarian', 'Medium', '250g beef, thinly sliced\r\n2 tablespoons soy sauce\r\n1 tablespoon oyster sauce\r\n1 teaspoon cornstarch\r\n2 tablespoons oil\r\n1 bell pepper, sliced\r\n1 onion, sliced\r\n2 cloves garlic, minced\r\n1 teaspoon ginger, minced', 'Toss beef with soy sauce, oyster sauce, and cornstarch.\r\nHeat oil in a wok and stir-fry beef for 2 minutes.\r\nRemove beef and stir-fry vegetables for 3 minutes.\r\nReturn beef to the wok and cook for another minute.\r\nServe hot with rice or noodles.\r\nCooking Tip: Marinating beef with cornstarch helps keep it tender.', 'https://www.youtube.com/embed/cyS8ycmGs1U?si=HsW9Jba8ba-9SYmF'),
(10, 3, 'Vietnamese Spring Rolls', 'Light and refreshing rice paper rolls filled with shrimp, vermicelli, fresh herbs, and vegetables, served with a savory peanut dipping sauce.', '2025-03-28 09:44:37', '2025-04-01 10:46:59', 'images/FF29.jpg', 'Vietnamese', 'Non-Vegetarian', 'Medium', '8 rice paper wrappers\r\n16 cooked shrimp, halved lengthwise\r\n50g rice vermicelli noodles\r\n8 lettuce leaves\r\n1/2 cup fresh mint leaves\r\n1/2 cup fresh cilantro\r\n1/2 cup fresh Thai basil\r\n1/2 cup shredded carrots\r\n1/2 cup sliced cucumber\r\nFor the Peanut Dipping Sauce:\r\n1/4 cup peanut butter\r\n2 tablespoons hoisin sauce\r\n1 tablespoon soy sauce\r\n1 tablespoon lime juice\r\n1 clove garlic, minced\r\n2-3 tablespoons warm water (to thin)\r\nCrushed peanuts for garnish (optional)', '1. Cook the rice vermicelli noodles according to package instructions, then drain and rinse with cold water.\r\n2. Dip a rice paper wrapper into warm water for 5-10 seconds until soft but not too sticky.\r\n3. Lay the wrapper on a flat surface and place lettuce, vermicelli noodles, herbs, cucumber, and carrots in the center.\r\n4. Add 3-4 shrimp halves near the top of the wrapper (so they show through when rolled).\r\n5. Fold the bottom of the wrapper over the filling, fold in the sides, and then roll tightly.\r\n6. For the sauce, mix peanut butter, hoisin sauce, soy sauce, lime juice, garlic, and warm water until smooth. Sprinkle with crushed peanuts if desired.\r\n7. Serve the spring rolls fresh with the dipping sauce.\r\nCooking Tip: Work with one wrapper at a time and keep the others covered with a damp cloth to prevent drying.', 'https://www.youtube.com/embed/YG0jfpXUU4s?si=3EyFdaGefclGaN8C'),
(11, 3, 'Mango Sticky Rice', 'A popular Thai dessert made with sweet glutinous rice, fresh mango slices, and coconut sauce.', '2025-03-28 09:48:18', '2025-04-01 11:03:50', 'images/FF18.webp', 'Thai', 'Gluten-Free', 'Medium', '1 cup glutinous rice\r\n1 1/2 cups water\r\n1 1/4 cups coconut milk\r\n1/3 cup sugar\r\n1/4 teaspoon salt\r\n1 ripe mango, peeled and sliced\r\n1 tablespoon toasted sesame seeds (optional)', 'Rinse the glutinous rice several times until the water runs clear.\r\nSoak the rice in water for at least 3 hours or overnight.\r\nDrain and steam the rice for about 25 minutes until tender.\r\nIn a saucepan, heat coconut milk, sugar, and salt over low heat until dissolved (do not boil).\r\nPour most of the coconut mixture over the cooked rice and let it absorb for 20 minutes.\r\nServe with sliced mango and drizzle with the remaining coconut sauce. Sprinkle sesame seeds on top if desired.\r\nCooking Tip: Use high-quality coconut milk for a richer taste.', 'https://www.youtube.com/embed/M7_WdFhI7Hk?si=kkdrmg-XvN1S8oA7'),
(12, 3, 'Iced Latte', 'A refreshing coffee drink made with espresso and cold milk over ice.', '2025-03-28 09:52:24', '2025-04-03 08:59:43', 'images/FF19.jpg', 'Global', 'Vegetarian', 'Easy', '1 shot of espresso (or 1/2 cup strong brewed coffee)\r\n3/4 cup milk (dairy or non-dairy)\r\nIce cubes\r\nSweetener (optional)', 'Brew a shot of espresso or strong coffee.\r\nFill a glass with ice cubes.\r\nPour the espresso over the ice.\r\nAdd milk and stir.\r\nSweeten if desired.\r\nCooking Tip: For a frothy texture, shake the milk in a sealed jar before adding it to the coffee.', 'https://www.youtube.com/embed/DCG6SngV9yI?si=kz-TmKTJhml4MERM'),
(13, 1, 'Chocolate Brownies', 'Rich and fudgy chocolate brownies with a crackly top.', '2025-03-28 09:55:40', '2025-04-03 08:59:11', 'images/FF27.jpg', 'American', 'Vegetarian', 'Easy', '1/2 cup butter, melted\r\n1 cup sugar\r\n2 eggs\r\n1 teaspoon vanilla extract\r\n1/3 cup cocoa powder\r\n1/2 cup flour\r\n1/4 teaspoon salt\r\n1/4 teaspoon baking powder', '1. Preheat oven to 175°C (350°F).\r\n2. In a bowl, mix melted butter, sugar, eggs, and vanilla.\r\n3. Stir in cocoa powder, flour, salt, and baking powder.\r\n4. Pour the batter into a greased baking pan.\r\n5. Bake for 20-25 minutes.\r\n6. Let cool before cutting.\r\nCooking Tip: For extra fudgy brownies, slightly underbake them and let them set as they cool.', 'https://www.youtube.com/embed/Z1OLG7F3HD4?si=JKJn6pA0xFMrHkiz'),
(15, 10, 'Bibimbap', 'A delicious and colorful Korean rice bowl topped with vegetables, beef, and a fried egg.', '2025-04-03 14:06:37', '2025-04-03 14:28:32', 'images/recipe_67ee9b10566220.24797897.jpg', 'Korean', 'Non-Vegetarian', 'Medium', '1 cup cooked rice\r\n100g beef, thinly sliced\r\n½ carrot, julienned\r\n½ zucchini, julienned\r\n1 handful spinach\r\n4-5 shiitake mushrooms, sliced\r\n1 egg\r\n1 tbsp soy sauce\r\n½ tbsp sesame oil\r\n½ tbsp gochujang (Korean chili paste)\r\n½ tsp sesame seeds (optional)', '1. Sauté carrot, zucchini, spinach, and mushrooms separately with a little oil and salt.\r\n2. Cook beef with soy sauce and sesame oil until browned.\r\n3. Fry an egg sunny-side-up.\r\n4. Place rice in a bowl and arrange the cooked vegetables and beef on top.\r\n5. Add gochujang and sesame seeds. Top with the fried egg.\r\n6. Mix everything before eating and enjoy!', 'https://www.youtube.com/embed/yGfRTFnku9w?si=ouK3YUtCc6y8AuCM'),
(17, 10, 'Korean Rolled Omelette', 'A popular Korean side dish made by rolling layers of beaten eggs with vegetables.', '2025-04-12 03:55:46', '2025-04-12 03:57:02', 'images/recipe_67f9e48eca82e8.57490778.jpg', 'Korean', 'Non-Vegetarian', 'Easy', '4 large eggs\r\n2 tbsp finely chopped carrots\r\n2 tbsp chopped spring onions\r\nSalt, to taste\r\nOil for frying', '1. Crack eggs into a bowl, add chopped veggies and salt. Beat well.\r\n2. Heat a nonstick pan over medium-low heat, add a little oil.\r\n3. Pour a thin layer of egg mixture. Once it sets slightly, roll it to one side using a spatula or chopsticks.\r\n4. Move the roll back to the starting side. Add more egg mixture, let it cook, then continue rolling.\r\n5. Repeat until all the mixture is used.\r\n6. Let the roll cool slightly, then slice into bite-sized pieces.\r\nCooking Tips:\r\nUse low heat to avoid browning the eggs too much.\r\nYou can add cheese, ham, or seaweed strips for variation.', 'https://www.youtube.com/embed/kN89ewZjOR8?si=XOj2AaZMBkA96NgP'),
(18, 6, 'Beef Wellington', 'A luxurious dish featuring a juicy beef tenderloin coated in mushroom duxelles and prosciutto, wrapped in golden puff pastry.', '2025-04-12 04:11:52', '2025-04-12 04:11:52', 'images/recipe_67f9e80874fe57.22973773.jpg', 'British', 'Non-Vegetarian', 'Hard', '1 kg beef tenderloin (center-cut)\r\nSalt & black pepper\r\n2 tbsp vegetable oil\r\n500g mushrooms (button or mixed), finely chopped\r\n2 tbsp butter\r\n2 cloves garlic, minced\r\n8 slices prosciutto\r\n500g puff pastry\r\n1 egg yolk (for brushing)\r\n2 tsp Dijon mustard', 'Sear beef on high heat for 2 minutes per side. Remove, cool slightly, and brush with mustard.\r\nSauté mushrooms with garlic and butter until all moisture is gone. Cool.\r\nOn cling film, layer prosciutto, spread the mushroom mix, then place beef and roll tightly. Chill for 30 minutes.\r\nRoll out puff pastry, wrap the beef roll, seal edges, and brush with egg yolk.\r\nChill 20–30 minutes.\r\nBake at 200°C (390°F) for 35–40 minutes or until golden and internal temp reaches 52–55°C (medium-rare).\r\nLet it rest before slicing to retain juices.\r\nCooking Tips:\r\nEnsure mushroom mixture is dry or the pastry will get soggy.\r\nUse a meat thermometer for perfect doneness.', 'https://www.youtube.com/embed/Cyskqnp1j64?si=TjnrefPzqKQqOj17'),
(19, 9, 'Guacamole', 'A creamy Mexican dip made from ripe avocados, lime, and fresh herbs. It’s perfect with tortilla chips, tacos, or as a topping for grilled meats.', '2025-04-12 04:17:34', '2025-04-12 04:17:34', 'images/recipe_67f9e95eabf007.76427802.jpg', 'Mexican', 'Vegan', 'Easy', '2 ripe avocados\r\n1 small tomato, finely diced\r\n1 small red onion, finely chopped\r\n1 small chili (jalapeño or serrano), deseeded and chopped (optional)\r\nJuice of 1 lime\r\n2 tbsp chopped coriander (cilantro)\r\nSalt to taste', 'Cut avocados in half, remove seeds, and scoop flesh into a bowl.\r\nMash roughly with a fork (leave some chunks for texture).\r\nAdd tomato, onion, chili, lime juice, coriander, and salt. Mix gently.\r\nTaste and adjust seasoning. Serve immediately.\r\nCooking Tips:\r\nPress cling film directly onto the guacamole surface to prevent browning if storing.\r\nAdd a pinch of cumin or garlic powder for extra depth.', 'https://www.youtube.com/embed/tHVzFLtvbGQ?si=5CPploZZbDzx-0xz'),
(20, 9, 'Caprese Salad', 'A classic, refreshing salad made from ripe tomatoes, mozzarella, basil, and olive oil. Often enjoyed as an appetizer or light lunch.', '2025-04-12 04:21:26', '2025-04-12 04:21:26', 'images/recipe_67f9ea469c4ff9.37502709.jpg', 'Italian', 'Vegetarian', 'Easy', '2 ripe tomatoes\r\n1 ball fresh mozzarella\r\nFresh basil leaves\r\n2 tbsp olive oil\r\nSalt & pepper\r\nOptional: balsamic glaze', 'Slice tomatoes and mozzarella.\r\nLayer with basil leaves on a plate.\r\nDrizzle with oil (and balsamic glaze if using).\r\nSprinkle with salt and pepper. Serve chilled or at room temp.\r\nCooking Tips:\r\nUse buffalo mozzarella for creamier texture.\r\nChill all ingredients for a cool summer salad effect.', 'https://www.youtube.com/embed/gOcfUgd4ekA?si=GuBPHUSB0lIDtYCR'),
(21, 5, 'Chicken Biryani', 'A rich and aromatic layered rice dish with halal chicken, fragrant spices, and saffron. A celebration of flavors loved across South Asia and the Middle East.', '2025-04-12 04:29:22', '2025-04-12 05:09:41', 'images/recipe_67f9ec22918438.75344936.jpg', 'Indian', 'Non-Vegetarian', 'Hard', 'For the meat marinade:\r\n1 kg chicken, bone-in\r\n1 cup yogurt\r\n2 tbsp ginger-garlic paste\r\n1 tsp turmeric\r\n\r\n2 tsp red chili powder\r\n1 tsp garam masala\r\nSalt to taste\r\nJuice of 1 lemon\r\nFor the rice:\r\n3 cups basmati rice\r\n4 cloves\r\n2 cardamom pods\r\n1 bay leaf\r\nSalt\r\nWater\r\nOther:\r\n2 large onions, thinly sliced\r\n½ cup oil or ghee\r\nA few strands of saffron soaked in warm milk\r\nFresh coriander and mint leaves', 'Marinate meat with all marinade ingredients. Cover and refrigerate for at least 4 hours or overnight.\r\nWash and soak rice for 30 minutes.\r\nBoil rice with whole spices until 70% cooked. Drain and set aside.\r\nIn a large pan, fry onions until golden brown. Set half aside for layering.\r\nAdd marinated meat to the pot and cook until tender. (Add water if needed.)\r\nIn a large pot, layer: meat, rice, fried onions, saffron milk, coriander, mint.\r\nCover tightly and cook on low heat (dum) for 30-40 minutes.\r\nCooking Tips:\r\nPlace a heavy lid or dough around the pot edge for airtight dum cooking.\r\nDon\'t overcook rice; 70% is ideal so it finishes cooking with steam.', 'https://www.youtube.com/embed/95BCU1n268w?si=laKAYmPatpSSmDaQ'),
(22, 7, 'Tonkotsu Ramen', 'A soul-warming Japanese noodle soup known for its creamy, opaque broth made from boiling pork bones for hours.', '2025-04-12 04:40:54', '2025-04-12 04:40:54', 'images/recipe_67f9eed62abcd9.47079967.jpg', 'Japanese', 'Non-Vegetarian', 'Hard', 'Broth:\r\n2 kg pork bones (neck/femur best)\r\n1 onion, halved\r\n1 thumb-sized ginger\r\n4 garlic cloves\r\nWater (enough to cover)\r\nToppings:\r\nRamen noodles (fresh if possible)\r\nSoft-boiled eggs (marinated in soy sauce overnight)\r\nChashu pork slices (optional)\r\nSpring onions, nori, bamboo shoots\r\nTare (seasoning sauce):\r\n¼ cup soy sauce\r\n1 tbsp mirin\r\n1 tbsp sake\r\n1 tsp sugar', 'Boil pork bones for 10 mins, drain, rinse thoroughly.\r\nAdd clean bones to a large pot with onion, garlic, and ginger. Cover with water and boil vigorously for 12–18 hours.\r\nSkim scum, add water as needed. Broth should become creamy-white.\r\nPrepare tare: simmer all tare ingredients together.\r\nTo serve: cook noodles, add tare to bowl, pour hot broth, then top with noodles, pork slices, egg, and garnishes.\r\nCooking Tips:\r\nRapid boiling is essential for extracting collagen and making the broth milky.\r\nIf making ahead, cool and chill broth overnight—the fat can be skimmed off if desired.', 'https://www.youtube.com/embed/uPqzY8rZLZM?si=5GNXAD7aMbBFwNMJ'),
(23, 7, 'Thai Green Curry with Chicken', 'A fragrant and spicy Thai green curry made with tender chicken and creamy coconut milk. Perfect for those avoiding dairy but craving bold Southeast Asian flavors.', '2025-04-12 04:50:40', '2025-04-12 04:50:40', 'images/recipe_67f9f12084bab4.64731811.jpg', 'Thai', 'Dairy-Free', 'Medium', '2 chicken breasts, sliced\r\n2 tbsp green curry paste\r\n1 can (400ml) coconut milk\r\n1 cup bamboo shoots\r\n1 red bell pepper, sliced\r\nA handful of Thai basil leaves\r\n1 tbsp fish sauce\r\n1 tsp brown sugar\r\n1 kaffir lime leaf (optional)\r\n1 tbsp vegetable oil', 'Heat oil in a pan, sauté curry paste until fragrant (1–2 minutes).\r\nAdd chicken and cook until no longer pink.\r\nPour in coconut milk, bring to a simmer.\r\nAdd bamboo shoots, bell pepper, fish sauce, sugar, and lime leaf.\r\nSimmer for 10–12 minutes until chicken is fully cooked.\r\nStir in basil leaves before serving.\r\nCooking Tip: Use full-fat coconut milk for a richer, creamier texture. Adjust spice level by adding more or less curry paste.', 'https://www.youtube.com/embed/LIbKVpBQKJI?si=aisZ38uwpG7LwDUM'),
(24, 8, 'Garlic Butter Steak', 'A juicy steak seared in garlic butter and paired with steamed vegetables. This keto-friendly dish is low in carbs and packed with healthy fats and protein.', '2025-04-12 04:59:12', '2025-04-12 04:59:12', 'images/recipe_67f9f31ff41023.87944061.jpg', 'American', 'Keto', 'Easy', '1 ribeye steak\r\n1 tbsp butter (or ghee for dairy-sensitive keto)\r\n2 garlic cloves, minced\r\nSalt and pepper to taste\r\n1 cup broccoli florets (or other vegetables)\r\n1 tbsp olive oil', 'Season steak with salt and pepper.\r\nHeat skillet, add olive oil, and sear steak 3–4 minutes per side (or to desired doneness).\r\nAdd butter and garlic in the last 2 minutes, basting the steak.\r\nSteam broccoli separately until tender (about 5 minutes).\r\nServe steak with garlic butter drizzled on top and broccoli on the side.\r\nCooking Tip: Let the steak rest for 5 minutes before slicing to keep it juicy.', 'https://www.youtube.com/embed/GJhU_6J_F9I?si=5nhI-u0lCp1UjnJy'),
(25, 5, 'Chicken Seekh Kebabs', 'Juicy and flavorful ground chicken skewers seasoned with aromatic spices and grilled to perfection. A popular street food and appetizer often served with chutney or salad.', '2025-04-12 05:15:17', '2025-04-12 05:15:17', 'images/recipe_67f9f6e55a7564.05108489.jpg', 'Indian', 'Halal', 'Medium', '500g halal ground chicken\r\n1 small onion, finely grated\r\n2 green chilies, finely chopped\r\n2 tbsp fresh coriander, chopped\r\n1 tbsp ginger-garlic paste\r\n1 tsp garam masala\r\n1 tsp ground cumin\r\n1 tsp chili powder\r\n½ tsp turmeric\r\nSalt to taste\r\n1 tbsp oil (plus more for grilling)\r\nSkewers (metal or soaked bamboo)', 'In a bowl, mix all ingredients until well combined.\r\nLet the mixture rest in the fridge for 20–30 minutes to firm up.\r\nTake a portion of the mixture and shape it around a skewer into a sausage shape.\r\nGrill or pan-cook on medium heat, turning occasionally, until golden and fully cooked (about 10–12 minutes).\r\nServe hot with mint yogurt sauce or tamarind chutney.\r\nCooking Tip: Wet your hands with water or oil when shaping the kebabs—it prevents sticking and helps with smoother shaping.', 'https://www.youtube.com/embed/_1YMAoL5x7I?si=3Z7-uiealOqTfukR'),
(26, 8, 'Sparkling Mint Lemonade', 'A zesty, bubbly, and ultra-refreshing lemonade infused with fresh mint and a touch of sweetness. Perfect for summer or as a non-alcoholic party drink.', '2025-04-12 05:23:22', '2025-04-12 05:23:22', 'images/recipe_67f9f8ca702e40.79910668.jpg', 'Global', 'Vegan', 'Easy', '1 cup fresh lemon juice (about 4–5 lemons)\r\n½ cup fresh mint leaves\r\n⅓–½ cup sugar (adjust to taste)\r\n3 cups cold sparkling water\r\nIce cubes\r\nLemon slices and extra mint (for garnish)', 'In a pitcher, muddle the mint leaves and sugar together to release the mint oils.\r\nAdd the lemon juice and stir until the sugar is mostly dissolved.\r\nAdd ice cubes and top with sparkling water.\r\nStir gently, garnish with lemon slices and mint, and serve chilled.\r\nCooking Tip:\r\nFor an extra kick, add a splash of orange juice or a pinch of black salt. You can also blend the mint with a bit of water and strain it for a vibrant green tint.', 'https://www.youtube.com/embed/yJMygaOSpNU?si=h8bgymNkzktaoEkd'),
(27, 6, 'Classic Chocolate Mousse', 'A rich and airy dessert with an intense chocolate flavor, perfect for chocolate lovers.', '2025-04-12 05:26:10', '2025-04-12 05:26:10', 'images/recipe_67f9f972e01290.39680200.jpg', 'French', 'Vegetarian', 'Medium', '200g dark chocolate (70% cocoa or more), chopped\r\n3 eggs, separated\r\n3 tbsp sugar\r\n1 cup (240ml) heavy cream\r\n1 tsp vanilla extract\r\nPinch of salt', 'Melt chocolate in a heatproof bowl over simmering water. Let cool slightly.\r\nBeat egg yolks and sugar until pale. Stir in melted chocolate and vanilla.\r\nIn a separate bowl, beat egg whites with a pinch of salt until stiff peaks form.\r\nIn another bowl, whip cream until soft peaks form.\r\nFold cream into the chocolate mixture, then gently fold in egg whites.\r\nSpoon into glasses or ramekins and chill for at least 2 hours.\r\nCooking Tip: For extra flair, top with whipped cream, chocolate shavings, or berries before serving.', 'https://www.youtube.com/embed/ncwLS7uLcSw?si=P3KWzMCYT8DKPRqK');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_picture` varchar(255) DEFAULT 'default.jpg',
  `role` enum('user','admin') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `profile_picture`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Thet Htar', 'thethtar1@gmail.com', '$2y$10$bv7vE4exTmE8IcvpKrtzu.H1eoUooLswF3FK2Yh8FBddxhzPdgahG', 'images/user_6a33c0e40b4a6141af586a2204ddf768_1743436337.jpg', 'user', '2025-03-14 08:08:53', '2025-04-24 07:47:20'),
(2, 'Aye Aye', 'ayeaye1@gmail.com', '$2y$10$/imnyhiPbZ10TiSv6wSLN.1nrLyTXqe/JlRsTNfYVaLhIvol3v8cO', 'images/user_3a68a40f6a0f79d23976056703f00c80_1743435652.jpg', 'user', '2025-03-14 08:09:28', '2025-03-31 15:40:52'),
(3, 'Su Su', 'susu1@gmail.com', '$2y$10$TAq/wfVF0UX4kuYGGPRsmuzWJ1Q8wnADhEVM/6P9qFArl9pm8lZ42', NULL, 'user', '2025-03-14 08:09:56', '2025-03-14 08:09:56'),
(5, 'James Green', 'jamesgreen1@gmail.com', '$2y$10$YMh3V4DQTfs4Oyy9q1IVXegV2SbovPSw/WVUuKU2Vb.ko9d1sbpIO', '', 'user', '2025-04-01 13:42:49', '2025-04-01 13:42:49'),
(6, 'Mary Jane', 'maryjane1@gmail.com', '$2y$10$qgrweoycnL51RxP7bhNKxO.o6se7c35VUhwLowtttHHnaxfAmizOC', 'images/user_067ce1da58f8d24ddc24b64cab954bb5_1743775035.jpg', 'user', '2025-04-03 13:34:58', '2025-04-04 16:21:30'),
(7, 'Amy James', 'amyjames1@gmail.com', '$2y$10$mD6/qPSrd7/ohKF1Y5P86uB7brre5HbL8Jgf40FE5spy0xb4gjbfi', '', 'user', '2025-04-03 13:38:38', '2025-04-03 13:38:38'),
(8, 'Betty Boop', 'bettyboop1@gmail.com', '$2y$10$utEHVyFYc5ZAT00EAebJQ.ILfnHGZRn8lc//irYw4ArDIcfVg7XB6', 'images/user_bb9ea93853889c80b83088cc07cc17cc_1743688060.jpg', 'user', '2025-04-03 13:42:15', '2025-04-03 13:47:40'),
(9, 'Ryan Reynolds', 'ryan1@gmail.com', '$2y$10$PiVnYAQ886a0r9gNEtrSY.ORsYyhkgNq7jQMctNot3N7.de.xk0Da', 'images/profile_67ee92de0bea01.11671054.jpg', 'user', '2025-04-03 13:53:34', '2025-04-03 13:53:34'),
(10, 'Peter Han', 'han1@gmail.com', '$2y$10$PsTXL966hytS3ebuaaeBIOttFNTpF8V8FcxAAHwmeZMIgtvYD9Qti', 'images/profile_67ee93862ef6e4.44214782.jpg', 'user', '2025-04-03 13:56:22', '2025-04-03 13:56:22'),
(11, 'John Doe', 'admin1@gmail.com', '$2y$10$/ZZJeAogqCRD6KT.KG8sxupDm8XfQDuU72Q0VHgOZnwvzs6H5sIdu', NULL, 'admin', '2025-04-06 08:13:42', '2025-04-06 08:14:21'),
(12, 'Rachel Green', 'rachelg@gmail.com', '$2y$10$1ZNrlDPn2RkagoctsNyWxO6yZgKEoMFJPRhbZzeASWIngzx/P/GWi', 'images/profile_67fa5fa88070d2.08919165.jpg', 'user', '2025-04-12 12:42:16', '2025-04-12 12:42:16'),
(13, 'Grace Lynn', 'gracelynn1@gmail.com', '$2y$10$Mp1ApUzxfJRJE3uWP949DufaHY2GhAdruaB4.4ZECAkEmFlXP24xO', 'images/user_b0735119dd8da6c275aa984b2f51ea34_1744639041.jpg', 'user', '2025-04-14 10:53:20', '2025-04-14 14:01:52'),
(14, 'David Jones', 'davidjones1@gmail.com', '$2y$10$J7vop2VX1yfeeTOChFyeEOl9fwMX/LLB9bMP5HTLo/iCtIekQmHEC', 'images/profile_67fcef5c1d9745.85446111.jpg', 'user', '2025-04-14 11:19:56', '2025-04-14 11:19:56'),
(15, 'Ma Ma', 'mama1@gmail.com', '$2y$10$1bpR8gL1a6SOixphqBXoTO4sy7/Q6ujxydwhnpBY05EV/lRH.CCP.', 'images/user_7409645fbd671fd868773983076859fc_1745038106.jpg', 'user', '2025-04-19 04:47:15', '2025-04-19 05:13:02'),
(16, 'Tom Holland', 'tomh1@gmail.com', '$2y$10$FaLR85JkFQAeQh44c7NDy.QO5lRM2jlpYs6hDNtiwN8c5QKBJNXcK', 'images/user_b8e24cd6de4465c623dc3f38669e82f6_1745063617.jpg', 'user', '2025-04-19 11:52:54', '2025-04-19 11:59:52'),
(17, 'Chandler Bing', 'chandlerb@gmail.com', '$2y$10$xSZD1yMKKLgxoRW7hI/DreTc34Gx/2ZXLqvMub/AbUujz23DILQSu', 'images/profile_68079d2f28e0a1.63269476.jpg', 'user', '2025-04-22 13:44:15', '2025-04-22 13:44:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cooking_events`
--
ALTER TABLE `cooking_events`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `culinary_resources`
--
ALTER TABLE `culinary_resources`
  ADD PRIMARY KEY (`culinary_id`);

--
-- Indexes for table `culinary_trends`
--
ALTER TABLE `culinary_trends`
  ADD PRIMARY KEY (`trend_id`);

--
-- Indexes for table `educational_resources`
--
ALTER TABLE `educational_resources`
  ADD PRIMARY KEY (`education_id`);

--
-- Indexes for table `event_user`
--
ALTER TABLE `event_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_participation` (`user_id`,`event_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userid` (`user_id`);

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
  ADD PRIMARY KEY (`recipe_id`),
  ADD KEY `userid` (`user_id`) USING BTREE;

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cooking_events`
--
ALTER TABLE `cooking_events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `culinary_resources`
--
ALTER TABLE `culinary_resources`
  MODIFY `culinary_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `culinary_trends`
--
ALTER TABLE `culinary_trends`
  MODIFY `trend_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `educational_resources`
--
ALTER TABLE `educational_resources`
  MODIFY `education_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `event_user`
--
ALTER TABLE `event_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `recipes`
--
ALTER TABLE `recipes`
  MODIFY `recipe_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `event_user`
--
ALTER TABLE `event_user`
  ADD CONSTRAINT `event_user_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `event_user_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `cooking_events` (`event_id`);

--
-- Constraints for table `recipes`
--
ALTER TABLE `recipes`
  ADD CONSTRAINT `recipes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
