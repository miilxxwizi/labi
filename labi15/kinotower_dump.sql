-- MySQL dump 10.13  Distrib 8.4.8, for Win64 (x86_64)
--
-- Host: 127.0.1.15    Database: kinotower
-- ------------------------------------------------------
-- Server version	8.4.8

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `kinotower`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `kinotower` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `kinotower`;

--
-- Table structure for table `nurmagambetov_categories`
--

DROP TABLE IF EXISTS `nurmagambetov_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nurmagambetov_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_id` int DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `nurmagambetov_categories_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `nurmagambetov_categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nurmagambetov_categories`
--

LOCK TABLES `nurmagambetov_categories` WRITE;
/*!40000 ALTER TABLE `nurmagambetov_categories` DISABLE KEYS */;
INSERT INTO `nurmagambetov_categories` VALUES (1,'Фильмы',NULL,NULL),(2,'Мультфильмы',NULL,NULL),(3,'Комедия',1,NULL),(4,'Фантастика',1,NULL),(5,'Аниме',2,NULL);
/*!40000 ALTER TABLE `nurmagambetov_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nurmagambetov_categories_films`
--

DROP TABLE IF EXISTS `nurmagambetov_categories_films`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nurmagambetov_categories_films` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_id` int NOT NULL,
  `film_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `film_id` (`film_id`),
  CONSTRAINT `nurmagambetov_categories_films_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `nurmagambetov_categories` (`id`),
  CONSTRAINT `nurmagambetov_categories_films_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `nurmagambetov_films` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nurmagambetov_categories_films`
--

LOCK TABLES `nurmagambetov_categories_films` WRITE;
/*!40000 ALTER TABLE `nurmagambetov_categories_films` DISABLE KEYS */;
INSERT INTO `nurmagambetov_categories_films` VALUES (1,1,1),(2,4,2),(3,1,3),(4,3,4),(5,5,5),(6,2,5);
/*!40000 ALTER TABLE `nurmagambetov_categories_films` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nurmagambetov_countries`
--

DROP TABLE IF EXISTS `nurmagambetov_countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nurmagambetov_countries` (
  `id` smallint NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nurmagambetov_countries`
--

LOCK TABLES `nurmagambetov_countries` WRITE;
/*!40000 ALTER TABLE `nurmagambetov_countries` DISABLE KEYS */;
INSERT INTO `nurmagambetov_countries` VALUES (1,'Россия'),(2,'США'),(3,'Казахстан'),(4,'Франция'),(5,'Япония');
/*!40000 ALTER TABLE `nurmagambetov_countries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nurmagambetov_films`
--

DROP TABLE IF EXISTS `nurmagambetov_films`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nurmagambetov_films` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `country_id` smallint NOT NULL,
  `duration` smallint unsigned NOT NULL,
  `year_of_issue` year NOT NULL,
  `age` tinyint unsigned NOT NULL,
  `link_img` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_kinopoisk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link_video` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `country_id` (`country_id`),
  CONSTRAINT `nurmagambetov_films_ibfk_1` FOREIGN KEY (`country_id`) REFERENCES `nurmagambetov_countries` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nurmagambetov_films`
--

LOCK TABLES `nurmagambetov_films` WRITE;
/*!40000 ALTER TABLE `nurmagambetov_films` DISABLE KEYS */;
INSERT INTO `nurmagambetov_films` VALUES (1,'Брат',1,96,1997,16,'img/brat.jpg','https://www.kinopoisk.ru/film/41519/','video/brat.mp4','2026-11-10 10:00:00',NULL),(2,'Интерстеллар',2,169,2014,12,'img/interstellar.jpg','https://www.kinopoisk.ru/film/258687/','video/interstellar.mp4','2026-11-10 10:05:00',NULL),(3,'Кочевник',3,112,2005,12,'img/nomad.jpg',NULL,'video/nomad.mp4','2026-11-10 10:10:00',NULL),(4,'1+1',4,112,2011,16,'img/intouchables.jpg','https://www.kinopoisk.ru/film/535341/','video/intouchables.mp4','2026-11-10 10:15:00',NULL),(5,'Унесённые призраками',5,125,2001,6,NULL,'https://www.kinopoisk.ru/film/370/','video/spirited.mp4','2026-11-10 10:20:00',NULL);
/*!40000 ALTER TABLE `nurmagambetov_films` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nurmagambetov_genders`
--

DROP TABLE IF EXISTS `nurmagambetov_genders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nurmagambetov_genders` (
  `id` tinyint NOT NULL AUTO_INCREMENT,
  `name` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nurmagambetov_genders`
--

LOCK TABLES `nurmagambetov_genders` WRITE;
/*!40000 ALTER TABLE `nurmagambetov_genders` DISABLE KEYS */;
INSERT INTO `nurmagambetov_genders` VALUES (1,'Мужской'),(2,'Женский'),(3,'Другой'),(4,'Не указан'),(5,'Скрыт');
/*!40000 ALTER TABLE `nurmagambetov_genders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nurmagambetov_ratings`
--

DROP TABLE IF EXISTS `nurmagambetov_ratings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nurmagambetov_ratings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `film_id` int NOT NULL,
  `user_id` int NOT NULL,
  `ball` tinyint unsigned NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `film_id` (`film_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `nurmagambetov_ratings_ibfk_1` FOREIGN KEY (`film_id`) REFERENCES `nurmagambetov_films` (`id`),
  CONSTRAINT `nurmagambetov_ratings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `nurmagambetov_users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nurmagambetov_ratings`
--

LOCK TABLES `nurmagambetov_ratings` WRITE;
/*!40000 ALTER TABLE `nurmagambetov_ratings` DISABLE KEYS */;
INSERT INTO `nurmagambetov_ratings` VALUES (1,1,1,9,'2026-11-12 14:01:00'),(2,2,2,10,'2026-11-12 15:31:00'),(3,3,4,7,'2026-11-13 11:01:00'),(4,4,3,9,'2026-11-14 19:21:00'),(5,5,2,10,'2026-11-15 21:11:00');
/*!40000 ALTER TABLE `nurmagambetov_ratings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nurmagambetov_reviews`
--

DROP TABLE IF EXISTS `nurmagambetov_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nurmagambetov_reviews` (
  `id` int NOT NULL AUTO_INCREMENT,
  `film_id` int NOT NULL,
  `user_id` int NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `is_approved` tinyint NOT NULL DEFAULT '0',
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `film_id` (`film_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `nurmagambetov_reviews_ibfk_1` FOREIGN KEY (`film_id`) REFERENCES `nurmagambetov_films` (`id`),
  CONSTRAINT `nurmagambetov_reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `nurmagambetov_users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nurmagambetov_reviews`
--

LOCK TABLES `nurmagambetov_reviews` WRITE;
/*!40000 ALTER TABLE `nurmagambetov_reviews` DISABLE KEYS */;
INSERT INTO `nurmagambetov_reviews` VALUES (1,1,1,'Классика, смотрел много раз.','2026-11-12 14:00:00',1,NULL),(2,2,2,'Очень красивый фильм, музыка супер.','2026-11-12 15:30:00',1,NULL),(3,3,4,'Интересно посмотреть про историю.','2026-11-13 11:00:00',0,NULL),(4,4,3,'Добрая и смешная история.','2026-11-14 19:20:00',1,NULL),(5,5,2,'Любимый мультфильм.','2026-11-15 21:10:00',0,NULL);
/*!40000 ALTER TABLE `nurmagambetov_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `nurmagambetov_users`
--

DROP TABLE IF EXISTS `nurmagambetov_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `nurmagambetov_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fio` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `birthday` date DEFAULT NULL,
  `gender_id` tinyint NOT NULL,
  `email` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gender_id` (`gender_id`),
  CONSTRAINT `nurmagambetov_users_ibfk_1` FOREIGN KEY (`gender_id`) REFERENCES `nurmagambetov_genders` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nurmagambetov_users`
--

LOCK TABLES `nurmagambetov_users` WRITE;
/*!40000 ALTER TABLE `nurmagambetov_users` DISABLE KEYS */;
INSERT INTO `nurmagambetov_users` VALUES (1,'Иванов Иван Иванович','2001-04-12',1,'ivanov@mail.ru','$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdEMLT83E1KDmUhCy','2026-11-01 10:00:00',NULL),(2,'Смирнова Анна Олеговна','1999-09-30',2,'anna@gmail.com','$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdEMLT83E1KDmUhCy','2026-11-02 12:30:00',NULL),(3,'Ким Олег Сергеевич',NULL,1,'kim@yandex.ru','$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdEMLT83E1KDmUhCy','2026-11-03 09:15:00',NULL),(4,'Ахметова Дана Маратовна','2003-01-05',2,'dana@mail.kz','$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdEMLT83E1KDmUhCy','2026-11-04 18:45:00',NULL),(5,'Петров Павел Андреевич','1995-07-21',1,'petrov@mail.ru','$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JuywdEMLT83E1KDmUhCy','2026-11-05 20:00:00','2026-12-01 08:00:00');
/*!40000 ALTER TABLE `nurmagambetov_users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-21  0:22:17
