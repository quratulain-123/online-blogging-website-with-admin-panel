/*
SQLyog Ultimate v12.5.0 (64 bit)
MySQL - 10.4.27-MariaDB : Database - 23517_quratulain_siyal
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`23517_quratulain_siyal` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `23517_quratulain_siyal`;

/*Table structure for table `blog` */

DROP TABLE IF EXISTS `blog`;

CREATE TABLE `blog` (
  `blog_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `blog_title` varchar(200) DEFAULT NULL,
  `post_per_page` int(11) DEFAULT NULL,
  `blog_background_image` text DEFAULT NULL,
  `blog_status` enum('Active','InActive') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`blog_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `blog_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `blog` */

insert  into `blog`(`blog_id`,`user_id`,`blog_title`,`post_per_page`,`blog_background_image`,`blog_status`,`created_at`,`updated_at`) values 
(1,1,'Travel',3,'1748063145_travel.jpg','Active','2025-05-25 04:45:02','2025-05-24 02:05:45'),
(2,2,'Style',3,'1748063022_style.jpg','Active','2025-05-25 04:45:04','2025-05-24 02:03:42'),
(3,2,'Design',3,'1748063051_design.png','Active','2025-05-25 04:45:06','2025-05-24 02:04:11');

/*Table structure for table `category` */

DROP TABLE IF EXISTS `category`;

CREATE TABLE `category` (
  `category_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_title` varchar(100) DEFAULT NULL,
  `category_description` text DEFAULT NULL,
  `category_status` enum('Active','InActive') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `category` */

insert  into `category`(`category_id`,`category_title`,`category_description`,`category_status`,`created_at`,`updated_at`) values 
(5,'Adventure Travel','Focuses on thrilling activities like hiking, trekking, mountaineering, skiing, and snowboarding. Ideal for readers seeking adrenaline-pumping experiences and outdoor challenges.','Active','2025-05-24 02:38:49','2025-05-24 02:38:49'),
(6,'Cultural Tourism','Delves into the exploration of different cultures through local traditions, festivals, historical sites, and art. Perfect for readers eager to immerse themselves in the cultural aspects of destinations.','Active','2025-05-23 01:30:16',NULL),
(7,'Trash to Treasure','Upcycle old junk into cool, useful, or downright weird inventions.','Active','2025-05-25 02:22:47',NULL),
(8,'Gift Guids','Quick, clever gift ideas when you\'re short on time (and maybe money).','Active','2025-05-24 02:13:18',NULL),
(9,'Sustainable Fashion','Eco-friendly brands, ethical fashion, and slow style that lasts.','Active','2025-05-23 05:34:02',NULL),
(10,'Grooming & Self-Care','Skincare, hair, fragrance, and everything that complements your personal style.','Active','2025-05-23 05:34:43',NULL);

/*Table structure for table `following_blog` */

DROP TABLE IF EXISTS `following_blog`;

CREATE TABLE `following_blog` (
  `follow_id` int(11) NOT NULL AUTO_INCREMENT,
  `follower_id` int(11) DEFAULT NULL,
  `blog_following_id` int(11) DEFAULT NULL,
  `status` enum('Followed','Unfollowed') DEFAULT 'Followed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`follow_id`),
  KEY `blog_following_id` (`blog_following_id`),
  KEY `follower_id` (`follower_id`),
  CONSTRAINT `following_blog_ibfk_1` FOREIGN KEY (`blog_following_id`) REFERENCES `blog` (`blog_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `following_blog_ibfk_2` FOREIGN KEY (`follower_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `following_blog` */

/*Table structure for table `post` */

DROP TABLE IF EXISTS `post`;

CREATE TABLE `post` (
  `post_id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` int(11) DEFAULT NULL,
  `post_title` varchar(200) NOT NULL,
  `post_summary` text NOT NULL,
  `post_description` longtext NOT NULL,
  `featured_image` text DEFAULT NULL,
  `post_status` enum('Active','InActive') DEFAULT NULL,
  `is_comment_allowed` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`post_id`),
  KEY `blog_id` (`blog_id`),
  CONSTRAINT `post_ibfk_1` FOREIGN KEY (`blog_id`) REFERENCES `blog` (`blog_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `post` */

insert  into `post`(`post_id`,`blog_id`,`post_title`,`post_summary`,`post_description`,`featured_image`,`post_status`,`is_comment_allowed`,`created_at`,`updated_at`) values 
(1,2,'5 Morning Grooming Habits That Will Level Up Your Day','Simple daily rituals that boost confidence and productivity right from the moment you wake up.',' This post walks readers through a solid morning grooming routine — from cold showers to the right face wash — with tips on how to build habits that stick. It focuses on confidence, discipline, and mental clarity tied to grooming','1748199809_skin-care.jpg','Active',1,'2025-05-25 11:03:29','2025-05-25 11:03:29'),
(2,2,'Three CoJ Readers Get Hair Makeovers!','The haircut makes me feel good, which is not a word I use to describe myself, like, ever.”','With bangs, just an inch or two can change everything,” Reagan Baker, our friend and favorite hairstylist. “There’s no uncool bang right now, every style works.” Reagan proved her point this fall, when three brave Cup of Jo readers showed up to put their hair in her hands, and the delightful Christine Han took photos. Meet Vira, Suzy and Gracie','1748219969_hair.jpg','Active',1,'2025-05-26 09:14:26',NULL),
(3,3,'My Go To Place for Holiday Gifts','A cool gift for everyone on your list.','Where do you look for cool, unusual, design-y gifts for family and friends? Every year, I turn to MoMA Design Store for loved ones on my list. Here’s what the boys and I are excited to give this holiday. Where do you look for cool, unusual, design-y gifts for family and friends? Every year, I turn to MoMA Design Store for loved ones on my list. Here’s what the boys and I are excited to give this holiday','1748220260_gift.jpg','Active',0,'2025-05-25 16:58:11',NULL),
(4,3,'Turning Waste Into Wonder: The Art of Upcycling','Discover how discarded items can be transformed into beautiful, functional pieces through upcycling.','In a world overwhelmed by waste, upcycling is emerging as a powerful and creative solution. The concept is simple yet revolutionary: instead of throwing things away, we reimagine their purpose.','1748221072_fish.jpg','Active',1,'2025-05-25 16:58:15',NULL);

/*Table structure for table `post_atachment` */

DROP TABLE IF EXISTS `post_atachment`;

CREATE TABLE `post_atachment` (
  `post_atachment_id` int(11) NOT NULL AUTO_INCREMENT,
  `post_id` int(11) DEFAULT NULL,
  `post_attachment_title` varchar(200) DEFAULT NULL,
  `post_attachment_path` text DEFAULT NULL,
  `is_active` enum('Active','InActive') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`post_atachment_id`),
  KEY `fk1` (`post_id`),
  CONSTRAINT `fk1` FOREIGN KEY (`post_id`) REFERENCES `post` (`post_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `post_atachment` */

insert  into `post_atachment`(`post_atachment_id`,`post_id`,`post_attachment_title`,`post_attachment_path`,`is_active`,`created_at`,`updated_at`) values 
(7,1,'Download Brochure','Uploads/1748199810_23517_Quratulain_Bootstrap_Website.txt','Active','2025-05-25 11:14:39','2025-05-25 11:03:30'),
(8,1,'Download Brochure','Uploads/1748199810_23517_Quratulain_PDF_Book.txt','InActive','2025-05-25 11:16:35','2025-05-25 11:03:30'),
(9,2,'Download Brochure','Uploads/1748219969_1748199810_23517_Quratulain_Bootstrap_Website.txt','Active','2025-05-25 16:39:29',NULL),
(10,2,'Download Brochure','Uploads/1748219969_1748199810_23517_Quratulain_PDF_Book.txt','Active','2025-05-25 16:39:29',NULL),
(11,3,'Download Brochure','Uploads/1748220260_23517_Quratulain_Website.docx','Active','2025-05-25 16:44:20',NULL),
(12,3,'Download Brochure','Uploads/1748220260_Book1.xlsx','Active','2025-05-25 16:44:20',NULL),
(13,3,'Download Brochure','Uploads/1748220260_Doc1.docx','Active','2025-05-25 16:44:20',NULL),
(14,4,'Download Brochure','Uploads/1748221073_fish.jpg','Active','2025-05-25 16:57:53',NULL);

/*Table structure for table `post_category` */

DROP TABLE IF EXISTS `post_category`;

CREATE TABLE `post_category` (
  `post_category_id` int(11) NOT NULL AUTO_INCREMENT,
  `post_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`post_category_id`),
  KEY `post_id` (`post_id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `post_category_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `post` (`post_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `post_category_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `post_category` */

insert  into `post_category`(`post_category_id`,`post_id`,`category_id`,`created_at`,`updated_at`) values 
(13,1,9,'2025-05-25 11:03:29','2025-05-25 11:03:29'),
(14,1,10,'2025-05-25 11:03:29','2025-05-25 11:03:29'),
(15,2,9,'2025-05-25 16:39:29',NULL),
(16,2,10,'2025-05-25 16:39:29',NULL),
(17,3,7,'2025-05-25 16:44:20',NULL),
(18,3,8,'2025-05-25 16:44:20',NULL),
(19,4,7,'2025-05-25 16:57:53',NULL);

/*Table structure for table `post_comment` */

DROP TABLE IF EXISTS `post_comment`;

CREATE TABLE `post_comment` (
  `post_comment_id` int(11) NOT NULL AUTO_INCREMENT,
  `post_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `is_active` enum('Active','InActive') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`post_comment_id`),
  KEY `user_id` (`user_id`),
  KEY `post_id` (`post_id`),
  CONSTRAINT `post_comment_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `post_comment_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `post` (`post_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `post_comment` */

insert  into `post_comment`(`post_comment_id`,`post_id`,`user_id`,`comment`,`is_active`,`created_at`) values 
(1,4,2,'Nice','Active','2025-05-26 11:33:06'),
(2,4,2,'Good','Active','2025-05-26 11:36:36'),
(3,1,3,'Very Nice','Active','2025-05-26 11:38:46'),
(4,1,3,'Osm','Active','2025-05-26 11:57:15');

/*Table structure for table `role` */

DROP TABLE IF EXISTS `role`;

CREATE TABLE `role` (
  `role_id` int(11) NOT NULL AUTO_INCREMENT,
  `role_type` varchar(50) NOT NULL,
  `is_active` enum('Active','InActive') DEFAULT 'Active',
  PRIMARY KEY (`role_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `role` */

insert  into `role`(`role_id`,`role_type`,`is_active`) values 
(1,'Admin','Active'),
(2,'User','Active');

/*Table structure for table `setting` */

DROP TABLE IF EXISTS `setting`;

CREATE TABLE `setting` (
  `setting_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `setting_key` varchar(100) DEFAULT NULL,
  `setting_value` varchar(100) DEFAULT NULL,
  `setting_status` enum('Active','InActive') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`setting_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `setting_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `setting` */

/*Table structure for table `user` */

DROP TABLE IF EXISTS `user`;

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) DEFAULT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` text NOT NULL,
  `gender` enum('Male','Female') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `user_image` text DEFAULT NULL,
  `address` text DEFAULT NULL,
  `is_approved` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `is_active` enum('Active','InActive') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `user_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `role` (`role_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `user` */

insert  into `user`(`user_id`,`role_id`,`first_name`,`last_name`,`email`,`password`,`gender`,`date_of_birth`,`user_image`,`address`,`is_approved`,`is_active`,`created_at`,`updated_at`) values 
(1,1,'Aina','Siyal','aina@gmail.com','aina@123','Female','2025-05-01','1747803704_7.png ','XYZ','Approved','Active','2025-05-25 06:33:16',NULL),
(2,1,'Mahi','Ali','mahi@gmail.com','mahi@123','Female','2025-05-01','1748157471_6.png','Moro','Approved','Active','2025-05-25 06:33:30',NULL),
(3,2,'Awais','Ahmed','awais@gmail.com','awais123','Male','2004-05-06','1748208259_5.png','Jamshoro','Approved','Active','2025-05-25 13:24:19','2025-05-25 13:24:19'),
(4,2,'Haya','Memon','haya@gmail.com','haya@123','Female','2024-12-17','1747803704_7.png','Moro','Approved','Active','2025-05-25 02:15:46',NULL),
(14,2,'Hina','Khan','hina@gmail.com','hina@123','Female','2025-05-07','1748157269_7.png','karachi','Approved','Active','2025-05-25 10:52:57',NULL),
(15,2,'Sara','Ali','sara@gmail.com','sara1234','Female','1999-02-08','1748157471_6.png','Hyderabad','Pending','InActive','2025-05-24 23:17:51',NULL),
(18,2,'Ahmed','Khan','ahmed@gmail.com','ahmed123','Male','2000-02-04','1748158596_5.png','ABC','Approved','InActive','2025-05-25 02:16:27',NULL),
(19,2,'Sara','Ansari','saraansari@gmail.com','Sara1234','Female','2025-05-01','1748159830_7.png','Moro','Rejected','InActive','2025-05-25 00:31:03',NULL),
(21,2,'Aina','Ali','aina12@gmail.com','aina1234','Female','2025-05-01','1748160488_6.png','ABC','Pending','InActive','2025-05-25 00:08:08',NULL);

/*Table structure for table `user_feedback` */

DROP TABLE IF EXISTS `user_feedback`;

CREATE TABLE `user_feedback` (
  `feedback_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`feedback_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `user_feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `user_feedback` */

insert  into `user_feedback`(`feedback_id`,`user_id`,`user_name`,`user_email`,`feedback`,`created_at`) values 
(1,NULL,'Ali Khan','ali@gmail.com','Thank you for regularly updating the content. Keep it up!','2025-05-25 15:05:26'),
(2,3,'Awais','awais@gmail.com','I found everything I needed. The user experience is top-notch.','2025-05-25 15:05:31');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
