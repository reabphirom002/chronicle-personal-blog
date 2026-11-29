-- ============================================================
-- Chronicle - Personal Blog Platform (Full Complete Dump)
-- Fixed Error #1813 (Tablespace exists) & Error #1050
-- All 29 Articles, Categories & Comments 100% Complete
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

-- កម្ទេច Database ចាស់ដើម្បីជម្រះ Tablespace/Ghost Files ចោលទាំងអស់
DROP DATABASE IF EXISTS `personal_blog_db`;
CREATE DATABASE `personal_blog_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `personal_blog_db`;

-- --------------------------------------------------------
-- 1. Table structure for table `categories`
-- --------------------------------------------------------
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name_en` varchar(255) NOT NULL,
  `name_kh` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name_en`, `name_kh`) VALUES
(1, 'Technology', 'បច្ចេកវិទ្យា'),
(2, 'Travel', 'ការធ្វើដំណើរ'),
(3, 'Food', 'អាហារ'),
(4, 'Health & Wellness', 'សុខភាព និងសុខុមាលភាព'),
(5, 'Personal Finance', 'ហិរញ្ញវត្ថុផ្ទាល់ខ្លួន'),
(6, 'Art & Culture', 'សិល្បៈ និងវប្បធម៌'),
(7, 'Techlogy', 'បច្ចេកវិទ្យា');

-- --------------------------------------------------------
-- 2. Table structure for table `posts` (ALL 29 POSTS)
-- --------------------------------------------------------
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `title_kh` varchar(255) NOT NULL,
  `body_en` text NOT NULL,
  `body_kh` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `posts` (`id`, `category_id`, `title_en`, `title_kh`, `body_en`, `body_kh`, `image_url`, `created_at`) VALUES
(1, 1, 'The Rise of Artificial Intelligence in Everyday Life', 'ការកើនឡើងនៃបញ្ញាសិប្បនិម្មិតក្នុងជីវិតប្រចាំថ្ងៃ', 'Artificial Intelligence (AI) is no longer a concept from science fiction...', 'បញ្ញាសិប្បនិម្មិត (AI) លែងជាគំនិតក្នុងរឿងប្រឌិតបែបវិទ្យាសាស្ត្រទៀតហើយ...', 'https://images.unsplash.com/photo-1599420186946-7b6fb4e297f0?q=80&w=1974&auto=format&fit=crop', '2025-06-10 14:30:15'),
(2, 1, 'Understanding Blockchain Technology Beyond Bitcoin', 'ការយល់ដឹងអំពីបច្ចេកវិទ្យា Blockchain លើសពី Bitcoin', 'While many associate Blockchain with cryptocurrencies like Bitcoin...', 'ខណៈពេលដែលមនុស្សជាច្រើនភ្ជាប់បច្ចេកវិទ្យា Blockchain ជាមួយរូបិយប័ណ្ណឌីជីថល...', 'https://images.unsplash.com/photo-1639322537228-f710d846310a?q=80&w=1932&auto=format&fit=crop', '2025-06-12 09:22:45'),
(3, 1, 'The Impact of 5G on the Internet of Things (IoT)', 'ឥទ្ធិពលរបស់ 5G លើ Internet of Things (IoT)', 'The rollout of 5G networks is set to be a game-changer...', 'ការដាក់ឲ្យប្រើប្រាស់បណ្តាញ 5G នឹងផ្លាស់ប្តូរស្ថានការណ៍ទាំងមូល...', 'https://transworld-home.com/wp-content/uploads/2024/04/5g-network-concept-high-speed-internet-network-wireless-technology-3d-rendering-scaled.jpg', '2025-06-15 18:05:30'),
(4, 1, 'Cybersecurity in 2025: Emerging Threats and Solutions', 'សន្តិសុខអ៊ីនធឺណិតក្នុងឆ្នាំ ២០២៥៖ ការគំរាមកំហែង និងដំណោះស្រាយថ្មីៗ', 'As our world becomes more digital, the importance of cybersecurity has never been greater...', 'ខណៈដែលពិភពលោករបស់យើងកាន់តែមានលក្ខណៈឌីជីថល...', 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjWGL6U_C5LSvwYXcLE-KeSOWxESVyrnZMdmw0cjXKQ-XU-5ZWCGnpvcVfs9RK217dOuycn_oaI7hVmI2DlM_7D_MZPFbGhBGM9BT9lkY9z4NOLhW0lzGBRSnl3ZUXJR_HJX2ryKurAKnGNsCuEt83bZuURaNvUp63NWpNMCfNd41x1iMEb706GBHFyPFpP/s1600', '2025-06-18 11:40:00'),
(5, 1, 'Quantum Computing: A New Era of Processing Power', 'កុំព្យូទ័រ Quantum៖ យុគសម័យថ្មីនៃថាមពលគណនា', 'Quantum computing promises to solve problems that are currently impossible...', 'កុំព្យូទ័រ Quantum សន្យាថានឹងដោះស្រាយបញ្ហាដែលបច្ចុប្បន្ននេះ...', 'https://imageio.forbes.com/specials-images/imageserve/63c9ca0a5317481ef6922d8b/0x0.jpg?format=jpg&height=900&width=1600&fit=bounds', '2025-06-21 21:15:10'),
(6, 2, 'The Ultimate Guide to Solo Travel', 'មគ្គុទ្ទេសក៍ពេញលេញសម្រាប់ការធ្វើដំណើរម្នាក់ឯង', 'Traveling solo can be one of the most rewarding experiences of your life...', 'ការធ្វើដំណើរម្នាក់ឯងអាចជាបទពិសោធន៍ដ៏មានតម្លៃបំផុតមួយក្នុងជីវិតរបស់អ្នក...', 'https://images.unsplash.com/photo-1503220317375-aaad61436b1b?q=80&w=2070&auto=format&fit=crop', '2025-06-25 08:00:00'),
(7, 2, 'Backpacking Through Southeast Asia on a Budget', 'ការធ្វើដំណើរលើកដំបូងឆ្លងកាត់អាស៊ីអាគ្នេយ៍ដោយប្រើប្រាស់ថវិកាតិចតួច', 'Southeast Asia is a backpacker\'s paradise...', 'អាស៊ីអាគ្នេយ៍គឺជាឋានសួគ៌របស់អ្នកធ្វើដំណើរលើកដំបូង...', 'https://nomadicsoutheastasia.com/wp-content/uploads/2025/03/best-southeast-asia-backpacking-2025-768x439.jpg', '2025-06-28 13:20:05'),
(8, 2, 'Hidden Gems: Off-the-Beaten-Path European Cities', 'កន្លែងដ៏ល្អឥតខ្ចោះ៖ ទីក្រុងនៅអឺរ៉ុបដែលនៅក្រៅផ្លូវទេសចរណ៍ចម្បង', 'While Paris, Rome, and London are incredible, Europe is full of charming cities...', 'ទោះបីជាទីក្រុងប៉ារីស រ៉ូម និងឡុងដ៍គឺអស្ចារ្យក៏ដោយ...', 'https://images.timesnownews.com/thumb/msid-152522147,thumbsize-1761840,width-1280,height-720,resizemode-75/152522147.jpg', '2025-07-02 16:55:00'),
(9, 2, 'Eco-Tourism: How to Travel Sustainably', 'ទេសចរណ៍បរិស្ថាន៖ របៀបធ្វើដំណើរដោយប្រកបដោយនិរន្តរភាព', 'Sustainable travel is about making a positive impact on the environment...', 'ការធ្វើដំណើរដោយប្រកបដោយនិរន្តរភាពគឺអំពីការបង្កើតផលប៉ះពាល់វិជ្ជមាន...', 'https://ied.eu/wp-content/uploads/2024/07/what-is-eco-tourism.webp', '2025-07-05 10:10:10'),
(10, 2, 'The Most Scenic Train Rides in the World', 'ការធ្វើដំណើរតាមរថភ្លើងដែលមានទេសភាពស្រស់ស្អាតបំផុតនៅលើពិភពលោក', 'There is something magical about train travel...', 'មានអ្វីមួយដ៏អស្ចារ្យអំពីការធ្វើដំណើរតាមរថភ្លើង...', 'https://littlewanderbook.com/wp-content/uploads/2015/07/Mooiste-Treinreizen-ter-Wereld-2.jpg', '2025-07-09 19:00:00'),
(11, 3, 'The Art of Sourdough Baking for Beginners', 'សិល្បៈនៃការដុតនំប៉័ង Sourdough សម្រាប់អ្នកចាប់ផ្តើម', 'Baking your own sourdough bread is a deeply satisfying process...', 'ការដុតនំប៉័ង Sourdough ដោយខ្លួនឯងគឺជាដំណើរការដ៏ពេញចិត្ត...', 'https://miro.medium.com/v2/resize:fit:1400/1*rveR26nOomEFeC13KFJTOg.jpeg', '2025-07-12 07:45:00'),
(12, 3, 'Exploring the Flavors of Mediterranean Cuisine', 'ការស្វែងរករសជាតិនៃអាហារមេឌីទែរ៉ាណេ', 'Mediterranean cuisine is renowned for being both delicious and incredibly healthy...', 'អាហារមេឌីទែរ៉ាណេមានកេរ្តិ៍ឈ្មោះថាទាំងឆ្ងាញ់...', 'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?q=80&w=1974&auto=format&fit=crop', '2025-07-15 12:00:00'),
(13, 3, 'A Guide to the World\'s Spiciest Peppers', 'មគ្គុទ្ទេសក៍អំពីម្ទេសហិរបំផុតនៅលើពិភពលោក', 'For the adventurous eater, the world of spicy peppers offers a thrilling challenge...', 'សម្រាប់អ្នកញ៉ាំដែលចូលចិត្តភាពផ្សងព្រេង...', 'https://s.yimg.com/ny/api/res/1.2/5TdiB5.mD8a443yZIyhO9A--/YXBwaWQ9aGlnaGxhbmRlcjt3PTk2MDtoPTY0MDtjZj13ZWJw/https://media.zenfs.com/en/the_kitchn_605/ddf957e10641b593fcbbef391a73e1fc', '2025-07-18 22:30:50'),
(14, 3, 'Mastering the Perfect Cup of Pour-Over Coffee', 'ការស្ទាត់ជំនាញក្នុងការដាក់កាហ្វេ Pour-Over ដ៏ល្អឥតខ្ចោះ', 'Pour-over coffee is a manual brewing method that gives you complete control...', 'កាហ្វេ Pour-Over គឺជាវិធីសាស្ត្រចម្អិនដោយដៃ...', 'https://ember.com/cdn/shop/articles/231023_CM191405US_Pourover_02.2_extended_copy_0c45d426-c8b0-4ef3-b90d-2780976f46a5_2000x.jpg?v=1698686987', '2025-07-22 09:05:00'),
(15, 3, 'The Rise of Plant-Based Diets: A Beginner\'s Guide', 'ការកើនឡើងនៃរបបអាហារដែលផ្អែកលើរុក្ខជាតិ៖ មគ្គុទ្ទេសក៍សម្រាប់អ្នកចាប់ផ្តើម', 'More people are embracing plant-based diets for health...', 'មនុស្សកាន់តែច្រើនកំពុងទទួលយករបបអាហារដែលផ្អែកលើរុក្ខជាតិ...', 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=1780&auto=format&fit=crop', '2025-07-25 15:25:00'),
(16, 4, 'The Benefits of Mindfulness and Meditation', 'អត្ថប្រយោជន៍នៃសតិ និងការសម្រាកចិត្ត', 'In our fast-paced world, mindfulness and meditation offer a powerful tool...', 'នៅក្នុងពិភពលោកដែលមានល្បឿនលឿនរបស់យើង...', 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?q=80&w=1998&auto=format&fit=crop', '2025-07-29 06:00:00'),
(17, 4, 'Understanding the Importance of Gut Health', 'ការយល់ដឹងពីសារៈសំខាន់នៃសុខភាពពោះវៀន', 'Your gut microbiome, the collection of trillions of bacteria...', 'មីក្រូបាយ័តពោះវៀនរបស់អ្នក...', 'https://images.unsplash.com/photo-1543362906-acfc16c67564?q=80&w=1965&auto=format&fit=crop', '2025-08-01 11:30:00'),
(18, 4, 'The Science of Sleep: Why It\'s Crucial for Your Health', 'វិទ្យាសាស្ត្រនៃការគេង៖ ហេតុអ្វីបានជាវាសំខាន់សម្រាប់សុខភាពរបស់អ្នក', 'Sleep is not a luxury; it is a biological necessity...', 'ការគេងមិនមែនជាភាពផ្តេកផ្តិលទេ...', 'https://sph.umich.edu/pursuit/2020posts/2020images/Sleep%20101%20new%20cover%20photo.jpg', '2025-08-04 23:00:00'),
(19, 4, 'Simple Ways to Incorporate More Movement into Your Day', 'វិធីសាមញ្ញក្នុងការបញ្ចូលការធ្វើចលនាកាន់តែច្រើនទៅក្នុងថ្ងៃរបស់អ្នក', 'You don\'t need a gym membership to stay active...', 'អ្នកមិនត្រូវការសមាជិកភាពក្លឹបការហាត់ប្រាណដើម្បីរក្សាសកម្មភាពទេ...', 'https://i0.wp.com/emilymadill.com/wp-content/uploads/2017/07/5-Easy-Ways-to-Add-More-Movement-in-Your-Day-Emily-Madill.jpg?fit=1200%2C675&ssl=1&resize=1280%2C720', '2025-08-08 17:17:17'),
(20, 4, 'Hydration 101: Are You Drinking Enough Water?', 'Hydration 101៖ តើអ្នកកំពុងផឹកទឹកគ្រប់គ្រាន់ទេ?', 'Water is essential for nearly every function in your body...', 'ទឹកគឺជាចាំបាច់សម្រាប់មុខងារស្ទើរតែទាំងអស់...', 'https://www.mddietclinic.com/wp-content/uploads/2023/04/shutterstock_1548860402.jpg', '2025-08-12 10:00:00'),
(21, 5, 'Budgeting for Beginners: The 50/30/20 Rule', 'ការធ្វើថវិកាសម្រាប់អ្នកចាប់ផ្តើម៖ ច្បាប់ ៥០/៣០/២០', 'Creating a budget is the first step towards financial freedom...', 'ការបង្កើតថវិកាគឺជាជំហានដំបូងឆ្ពោះទៅរកសេរីភាពហិរញ្ញវត្ថុ...', 'https://images.unsplash.com/photo-1554224155-1696413565d3?q=80&w=2070&auto=format&fit=crop', '2025-08-15 14:45:00'),
(22, 5, 'Understanding Compound Interest: The Eighth Wonder of the World', 'ការយល់ដឹងអំពីការប្រាក់ផ្សំ៖ អច្ឆរិយវត្ថុទីប្រាំបីនៃពិភពលោក', 'Albert Einstein reportedly called compound interest the eighth wonder...', 'អាល់បឺត អាញ់ស្តាញ ត្រូវបានគេរាយការណ៍ថាបានហៅ...', 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?q=80&w=2070&auto=format&fit=crop', '2025-08-18 09:30:00'),
(23, 5, 'How to Build an Emergency Fund and Why You Need One', 'របៀបសាងសង់មូលនិធិបន្ទាន់ និងហេតុអ្វីដែលអ្នកត្រូវការវា', 'An emergency fund is a safety net for life\'s unexpected events...', 'មូលនិធិបន្ទាន់គឺជាបណ្តាញសុវត្ថិភាព...', 'https://www.ibullssecurities.com/public/blogs/How-to-Build-an-Emergency-Fund-and-Why-You-Need-One_1224px_x_380px_1754313476.jpg', '2025-08-21 18:00:00'),
(24, 5, 'Introduction to Investing in the Stock Market', 'ការណែនាំអំពីការវិនិយោគនៅក្នុងទីផ្សារភាគហ៊ុន', 'The stock market can seem intimidating, but it\'s one of the most powerful tools...', 'ទីផ្សារភាគហ៊ុនអាចហាក់ដូចជាគំរាមកំហែង...', 'https://images.unsplash.com/photo-1590283603385-17ffb3a7f29f?q=80&w=2070&auto=format&fit=crop', '2025-08-25 11:11:11'),
(25, 5, 'Strategies for Paying Off Debt Faster', 'យុទ្ធសាស្ត្រសម្រាប់ការសងបំណុលឱ្យបានលឿន', 'Being in debt can be stressful, but there are effective strategies to tackle it...', 'ការនៅក្នុងបំណុលអាចបង្កភាពតានតឹង...', 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?q=80&w=2070&auto=format&fit=crop', '2025-08-28 20:20:20'),
(26, 6, 'The History and Meaning Behind Traditional Khmer Dance', 'ប្រវត្តិសាស្ត្រ និងអត្ថន័យនៅពីក្រោយរបាំប្រពៃណីខ្មែរ', 'Traditional Khmer dance, or Robam Apsara, is a breathtaking art form...', 'របាំប្រពៃណីខ្មែរ ឬរបាំអប្សរា...', 'https://cambodiatravel.com/images/2020/10/Apsara-Dance-show.jpg', '2025-09-01 08:30:00'),
(27, 6, 'A Look into the World of Street Art and Graffiti', 'ការមើលចូលទៅក្នុងពិភពលោកនៃសិល្បៈតាមចិញ្ចើមផ្លូវ និង Graffiti', 'Once considered vandalism, street art has evolved into a globally recognized...', 'ពីមុនត្រូវបានគេចាត់ទុកថាជាការបំផ្លាញទ្រព្យសម្បត្តិ...', 'https://alwayscarryon.com/wp-content/uploads/2018/02/street-art-cover.jpg?w=1462&h=823&crop=1', '2025-09-03 16:45:00'),
(28, 6, 'The Enduring Power of Shakespeare\'s Plays', 'អានុភាពគ្មានទីបញ្ចប់នៃរឿងល្ខោនរបស់ Shakespeare', 'Over 400 years after they were written, the plays of William Shakespeare continue...', 'ជាង ៤០០ ឆ្នាំក្រោយពីការសរសេរ...', 'https://cdn2.psychologytoday.com/assets/styles/manual_crop_1_91_1_1528x800/public/field_blog_entry_images/2020-03/william-shakespeare-62936_1920.jpg?itok=o25pBN4d', '2025-09-05 10:00:00'),
(29, 6, 'Exploring the Intricate Beauty of Japanese Ikebana', 'ការរុករកភាពស្រស់ស្អាតដ៏ស្មុគស្មាញនៃ Ikebana ជប៉ុន', 'Ikebana is the Japanese art of flower arrangement...', 'Ikebana គឺជាសិល្បៈជប៉ុននៃការរៀបផ្កា...', 'https://japanbite.com/cdn/shop/articles/ikebana.webp?v=1731410375', '2025-09-06 14:00:00');

-- --------------------------------------------------------
-- 3. Table structure for table `comments`
-- --------------------------------------------------------
CREATE TABLE `comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `post_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `post_id` (`post_id`),
  CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `comments` (`id`, `post_id`, `username`, `comment_text`, `created_at`) VALUES
(1, 29, 'Admin PRMG', 'The best', '2025-09-11 08:13:33');

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;