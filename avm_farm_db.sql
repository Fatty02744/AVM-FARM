/*
SQLyog Ultimate - MySQL GUI v8.2 
MySQL - 5.1.49-community : Database - avm_farm_db
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`avm_farm_db` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `avm_farm_db`;

/*Table structure for table `admin` */

DROP TABLE IF EXISTS `admin`;

CREATE TABLE `admin` (
  `adminID` int(11) NOT NULL AUTO_INCREMENT,
  `staffID` int(11) DEFAULT NULL,
  `firstName` varchar(100) DEFAULT NULL,
  `middleName` varchar(100) DEFAULT NULL,
  `lastName` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`adminID`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

/*Data for the table `admin` */

insert  into `admin`(`adminID`,`staffID`,`firstName`,`middleName`,`lastName`,`username`,`password`) values (2,NULL,NULL,NULL,NULL,'admin','admin');

/*Table structure for table `announcement` */

DROP TABLE IF EXISTS `announcement`;

CREATE TABLE `announcement` (
  `announcementID` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `message` text,
  `targetGroup` varchar(100) DEFAULT NULL,
  `postedDate` date DEFAULT NULL,
  PRIMARY KEY (`announcementID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `announcement` */

/*Table structure for table `assignments` */

DROP TABLE IF EXISTS `assignments`;

CREATE TABLE `assignments` (
  `assignmentID` int(11) NOT NULL AUTO_INCREMENT,
  `studentID` int(11) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `description` text,
  `assignedDate` date DEFAULT NULL,
  `dueDate` date DEFAULT NULL,
  `batch` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`assignmentID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `assignments` */

/*Table structure for table `borrow` */

DROP TABLE IF EXISTS `borrow`;

CREATE TABLE `borrow` (
  `borrowid` int(11) NOT NULL AUTO_INCREMENT,
  `borrower_id` text,
  `tools_id` text,
  `qty` text,
  `date_borrow` text,
  `bstatus` text,
  `date_return` text,
  PRIMARY KEY (`borrowid`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*Data for the table `borrow` */

insert  into `borrow`(`borrowid`,`borrower_id`,`tools_id`,`qty`,`date_borrow`,`bstatus`,`date_return`) values (2,'?','?','?','0000-00-00','Pending','0000-00-00'),(3,'$sid','$sid','$qty','$bdate','Pending','$dreturn'),(4,'9','9','1','2026-02-14','Pending',''),(5,'9','9','1','2026-02-14','Pending',''),(6,'4','4','1','2026-02-13','Pending','');

/*Table structure for table `calendar_activities` */

DROP TABLE IF EXISTS `calendar_activities`;

CREATE TABLE `calendar_activities` (
  `calendarID` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `details` text,
  `date` date DEFAULT NULL,
  `createdAt` date DEFAULT NULL,
  PRIMARY KEY (`calendarID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `calendar_activities` */

/*Table structure for table `category` */

DROP TABLE IF EXISTS `category`;

CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `category` */

/*Table structure for table `competencies` */

DROP TABLE IF EXISTS `competencies`;

CREATE TABLE `competencies` (
  `competencyID` int(11) NOT NULL AUTO_INCREMENT,
  `competencyName` varchar(100) DEFAULT NULL,
  `seq_order` int(11) NOT NULL,
  PRIMARY KEY (`competencyID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*Data for the table `competencies` */

insert  into `competencies`(`competencyID`,`competencyName`,`seq_order`) values (1,'Raise Organic Chicken',1),(2,'Produce Organic Vegetables',2),(3,'Manufacture Organic Fertilizer',3),(4,'Produce Organic Concoctions & Extracts',4),(5,'Raise Organic Hogs',5),(6,'Raise Organic Ruminants',6);

/*Table structure for table `course` */

DROP TABLE IF EXISTS `course`;

CREATE TABLE `course` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` text NOT NULL,
  `code` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `course` */

/*Table structure for table `events_outreach` */

DROP TABLE IF EXISTS `events_outreach`;

CREATE TABLE `events_outreach` (
  `id` int(11) NOT NULL,
  `event_name` varchar(100) DEFAULT NULL,
  `details` varchar(100) DEFAULT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `events_outreach` */

/*Table structure for table `farmeractivities` */

DROP TABLE IF EXISTS `farmeractivities`;

CREATE TABLE `farmeractivities` (
  `activityID` int(11) NOT NULL AUTO_INCREMENT,
  `farmerID` int(11) DEFAULT NULL,
  `competencyID` int(11) NOT NULL,
  `activityType` varchar(100) DEFAULT NULL,
  `subtype` varchar(100) DEFAULT NULL,
  `activityDate` date DEFAULT NULL,
  `remarks` text,
  `status` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`activityID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*Data for the table `farmeractivities` */

insert  into `farmeractivities`(`activityID`,`farmerID`,`competencyID`,`activityType`,`subtype`,`activityDate`,`remarks`,`status`) values (1,1,0,'Raise Organic Chicken','Feeding and Brooding Chicks','2026-01-02','Completed',NULL),(2,1,0,'Organic Vegetables','Cabbage','2026-01-01','Completed',NULL),(3,1,0,'Organic Vegetables','Cabbage','2026-01-01','Completed',NULL),(4,1,0,'Organic Vegetables','Cabbage','2026-01-01','Completed',NULL),(5,1,0,'Produce Organic Vegetables','Eggplant','2025-12-31','Completed',NULL),(6,1,0,'Produce Organic Vegetables','Eggplant','2025-12-31','Completed',NULL);

/*Table structure for table `farmingtips` */

DROP TABLE IF EXISTS `farmingtips`;

CREATE TABLE `farmingtips` (
  `tipid` int(11) NOT NULL AUTO_INCREMENT,
  `tip` text,
  `season` varchar(100) DEFAULT NULL,
  `crop` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`tipid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `farmingtips` */

/*Table structure for table `inventory` */

DROP TABLE IF EXISTS `inventory`;

CREATE TABLE `inventory` (
  `inventoryID` int(11) NOT NULL AUTO_INCREMENT,
  `itemName` varchar(150) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `lastUpdated` date DEFAULT NULL,
  PRIMARY KEY (`inventoryID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `inventory` */

/*Table structure for table `learningmodules` */

DROP TABLE IF EXISTS `learningmodules`;

CREATE TABLE `learningmodules` (
  `learningModuleID` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `description` text,
  `uploadDate` date DEFAULT NULL,
  `batch` varchar(50) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`learningModuleID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `learningmodules` */

/*Table structure for table `modules` */

DROP TABLE IF EXISTS `modules`;

CREATE TABLE `modules` (
  `moduleID` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `description` text,
  `filePath` varchar(255) DEFAULT NULL,
  `uploadedDate` date DEFAULT NULL,
  PRIMARY KEY (`moduleID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `modules` */

/*Table structure for table `notifications` */

DROP TABLE IF EXISTS `notifications`;

CREATE TABLE `notifications` (
  `notificationID` int(11) NOT NULL AUTO_INCREMENT,
  `userID` int(11) DEFAULT NULL,
  `userType` varchar(50) DEFAULT NULL,
  `message` text,
  `status` varchar(50) DEFAULT NULL,
  `dateSent` date DEFAULT NULL,
  PRIMARY KEY (`notificationID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `notifications` */

/*Table structure for table `production` */

DROP TABLE IF EXISTS `production`;

CREATE TABLE `production` (
  `productionID` int(11) NOT NULL AUTO_INCREMENT,
  `farmerID` int(11) DEFAULT NULL,
  `studentID` int(11) DEFAULT NULL,
  `cropName` varchar(150) DEFAULT NULL,
  `plantingDate` date DEFAULT NULL,
  `harvestDate` date DEFAULT NULL,
  PRIMARY KEY (`productionID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `production` */

/*Table structure for table `productionschedule` */

DROP TABLE IF EXISTS `productionschedule`;

CREATE TABLE `productionschedule` (
  `scheduleID` int(11) NOT NULL AUTO_INCREMENT,
  `task` varchar(200) DEFAULT NULL,
  `details` text,
  `date` date DEFAULT NULL,
  `createdAt` date DEFAULT NULL,
  PRIMARY KEY (`scheduleID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `productionschedule` */

/*Table structure for table `returns` */

DROP TABLE IF EXISTS `returns`;

CREATE TABLE `returns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `borrower_id` int(11) NOT NULL,
  `tools_id` int(11) NOT NULL,
  `date_return` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `returns` */

/*Table structure for table `sale` */

DROP TABLE IF EXISTS `sale`;

CREATE TABLE `sale` (
  `saleID` int(11) NOT NULL AUTO_INCREMENT,
  `product_name` varchar(255) NOT NULL,
  `quantity_sold` decimal(10,2) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `date_sold` date NOT NULL,
  `buyer` varchar(255) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`saleID`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

/*Data for the table `sale` */

insert  into `sale`(`saleID`,`product_name`,`quantity_sold`,`unit`,`selling_price`,`total_amount`,`date_sold`,`buyer`,`remarks`,`created_at`) values (1,'pechay','1.00','kg','1000.00','1000.00','2025-12-31','local market','sold','2026-01-02 06:56:20'),(2,'lettuce','1.00','kg','100.00','100.00','2025-12-31','local market','sold','2026-01-02 07:02:23'),(3,'chili','10.00','kg','1200.00','12000.00','2025-12-29','local market','sold','2026-01-02 07:06:31'),(4,'chili','10.00','kg','1200.00','12000.00','2025-12-29','local market','sold','2026-01-02 07:11:42'),(5,'lettuce','1.00','kg','100.00','100.00','2025-12-31','local market','sold','2026-01-02 07:11:43'),(6,'pechay','1.00','kg','1000.00','1000.00','2025-12-31','local market','sold','2026-01-02 07:11:45'),(7,'pechay','100.00','kg','120.00','12000.00','2025-12-30','local market','sold','2026-01-02 07:11:47'),(8,'','1.00','kg','100.00','100.00','2025-12-30','local market','sold','2026-01-02 07:11:48');

/*Table structure for table `sales` */

DROP TABLE IF EXISTS `sales`;

CREATE TABLE `sales` (
  `salesID` int(11) NOT NULL AUTO_INCREMENT,
  `productName` varchar(150) DEFAULT NULL,
  `quantitySold` int(11) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `sellingPrice` decimal(10,2) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `date_sold` date DEFAULT NULL,
  `buyer` varchar(150) DEFAULT NULL,
  `remarks` text,
  PRIMARY KEY (`salesID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `sales` */

/*Table structure for table `schedules_activities` */

DROP TABLE IF EXISTS `schedules_activities`;

CREATE TABLE `schedules_activities` (
  `scheduleID` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) DEFAULT NULL,
  `details` text,
  `date` date DEFAULT NULL,
  `createdAt` date DEFAULT NULL,
  PRIMARY KEY (`scheduleID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `schedules_activities` */

/*Table structure for table `students` */

DROP TABLE IF EXISTS `students`;

CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` varchar(15) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `middlename` varchar(10) DEFAULT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `gender` varchar(50) DEFAULT NULL,
  `birthdate` varchar(50) DEFAULT NULL,
  `cp` varchar(50) DEFAULT NULL,
  `cocstatus` varchar(50) DEFAULT NULL,
  `coursename` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=latin1;

/*Data for the table `students` */

insert  into `students`(`id`,`student_id`,`firstname`,`lastname`,`middlename`,`suffix`,`gender`,`birthdate`,`cp`,`cocstatus`,`coursename`) values (20,'123','James','yap','i',NULL,NULL,NULL,'094948484848',NULL,NULL),(21,'$sid','$fname','$lname','$mname','$suffix','$gender','$bdate','$cp','$cocstatus','$coursename'),(23,'123123123','marja','kairos','','qwe','MALE','0222-12-22','09950844586','PENDING','');

/*Table structure for table `supplies` */

DROP TABLE IF EXISTS `supplies`;

CREATE TABLE `supplies` (
  `supplyID` int(11) NOT NULL AUTO_INCREMENT,
  `itemName` varchar(150) DEFAULT NULL,
  `source` varchar(150) DEFAULT NULL,
  `quantity_received` int(11) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `date_received` date DEFAULT NULL,
  `remarks` text,
  PRIMARY KEY (`supplyID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

/*Data for the table `supplies` */

/*Table structure for table `tool_borrows` */

DROP TABLE IF EXISTS `tool_borrows`;

CREATE TABLE `tool_borrows` (
  `borrowID` int(11) NOT NULL AUTO_INCREMENT,
  `requestID` int(11) DEFAULT NULL,
  `toolID` int(11) DEFAULT NULL,
  `borrowerType` varchar(50) DEFAULT NULL,
  `borrow_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `status` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`borrowID`),
  UNIQUE KEY `unique_borrow` (`requestID`,`toolID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `tool_borrows` */

insert  into `tool_borrows`(`borrowID`,`requestID`,`toolID`,`borrowerType`,`borrow_date`,`return_date`,`quantity`,`status`) values (1,1,10,'Student','2026-01-03',NULL,1,'Borrowed');

/*Table structure for table `tools` */

DROP TABLE IF EXISTS `tools`;

CREATE TABLE `tools` (
  `toolID` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(100) DEFAULT NULL,
  `toolName` varchar(150) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `conditions` varchar(100) DEFAULT NULL,
  `availability` varchar(50) DEFAULT NULL,
  `competencyID` int(11) DEFAULT NULL,
  `competency` varchar(100) NOT NULL,
  PRIMARY KEY (`toolID`),
  KEY `fk_tools_competency` (`competencyID`),
  CONSTRAINT `fk_tools_competency` FOREIGN KEY (`competencyID`) REFERENCES `competencies` (`competencyID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=142 DEFAULT CHARSET=latin1;

/*Data for the table `tools` */

insert  into `tools`(`toolID`,`category`,`toolName`,`quantity`,`conditions`,`availability`,`competencyID`,`competency`) values (1,'Equipment for All Units','Desktop Computer',5,'Good','Available',NULL,''),(2,'Equipment for All Units','Printer',1,'Good','Available',NULL,''),(3,'Equipment for All Units','LCD projector with Screen',1,'Good','Available',NULL,''),(4,'Equipment for All Units','Photocopy Copier',1,'Good','Available',NULL,''),(5,'Raise Organic Chicken','Booth/temporary shed',1,'Good','Available',1,''),(6,'Raise Organic Chicken','Shredder',1,'Good','Available',1,''),(7,'Raise Organic Chicken','Fire extinguisher',5,'Good','Available',1,''),(8,'Raise Organic Chicken','Cart',2,'Good','Available',1,''),(9,'Raise Organic Chicken','Wheel barrow',2,'Good','Available',1,''),(10,'Raise Organic Chicken','Bolo',3,'Good','Available',1,''),(11,'Raise Organic Chicken','Broom stick',1,'Good','Available',1,''),(12,'Raise Organic Chicken','Plastic pail(10 Liters Capacity)',8,'Good','Available',1,''),(13,'Raise Organic Chicken','Carpentry tools',1,'Good','Available',1,''),(14,'Raise Organic Chicken','Knapsack sprayer',2,'Good','Available',1,''),(15,'Raise Organic Chicken','Storage container with cap 15 L capacity',5,'Good','Available',1,''),(16,'Raise Organic Chicken','Weighing scale 2kl capacity(2);25 kl Capacity',5,'Good','Available',1,''),(17,'Raise Organic Chicken','Shovel',5,'Good','Available',1,''),(18,'Raise Organic Chicken','Knifes',5,'Good','Available',1,''),(19,'Raise Organic Chicken','Sprinklers 5 liters',26,'Good','Available',1,''),(20,'Raise Organic Chicken','Step ladder 6ft',1,'Good','Available',1,''),(21,'Raise Organic Chicken','Storage tools/cabin',1,'Good','Available',1,''),(22,'Raise Organic Chicken','Feeding trough',5,'Good','Available',1,''),(23,'Raise Organic Chicken','Waterer/drinker, 1L capacity',5,'Good','Available',1,''),(24,'Raise Organic Chicken','Raincoat',25,'Good','Available',1,''),(25,'Raise Organic Chicken','Plastic cup 1L capacity',5,'Good','Available',1,''),(26,'Raise Organic Chicken','Wastes can/bag',3,'Good','Available',1,''),(27,'Produce Organic Vegetables','Booth/temporary shed',1,'Good','Available',2,''),(28,'Produce Organic Vegetables','Wheel barrow',1,'Good','Available',2,''),(29,'Produce Organic Vegetables','Carbonizer',1,'Good','Available',2,''),(30,'Produce Organic Vegetables','Soil thermometer',1,'Good','Available',2,''),(31,'Produce Organic Vegetables','Fire extinguisher',1,'Good','Available',2,''),(32,'Produce Organic Vegetables','Shredder',1,'Good','Available',2,''),(33,'Produce Organic Vegetables','Cart',1,'Good','Available',2,''),(34,'Produce Organic Vegetables','Portable soil analyzer',1,'Good','Available',2,''),(35,'Produce Organic Vegetables','PH meter',1,'Good','Available',2,''),(36,'Produce Organic Vegetables','Bolo',0,'Good','Available',2,''),(37,'Produce Organic Vegetables','Digging blade/bar',5,'Good','Available',2,''),(38,'Produce Organic Vegetables','Spading fork',5,'Good','Available',2,''),(39,'Produce Organic Vegetables','Hoe',2,'Good','Available',2,''),(40,'Produce Organic Vegetables','Rake',5,'Good','Available',2,''),(41,'Produce Organic Vegetables','Shovel',5,'Good','Available',2,''),(42,'Produce Organic Vegetables','Weighing scale 2kl capacity(2);25 kl Capacity',2,'Good','Available',2,''),(43,'Produce Organic Vegetables','Measuring cup 1L capacity',3,'Good','Available',2,''),(44,'Produce Organic Vegetables','Pruning shear',5,'Good','Available',2,''),(45,'Produce Organic Vegetables','Petri dish',5,'Good','Available',2,''),(46,'Produce Organic Vegetables','Spike tooth harrow',2,'Good','Available',2,''),(47,'Produce Organic Vegetables','Sprinklers 5 liters',5,'Good','Available',2,''),(48,'Produce Organic Vegetables','Step ladder 6ft',1,'Good','Available',2,''),(49,'Produce Organic Vegetables','Hoeler, 4\" diam',10,'Good','Available',2,''),(50,'Produce Organic Vegetables','Trimming knife',5,'Good','Available',2,''),(51,'Produce Organic Vegetables','Carpentry tools',1,'Good','Available',2,''),(52,'Produce Organic Vegetables','Knapsack sprayer',2,'Good','Available',2,''),(53,'Produce Organic Vegetables','Plastic cup 1L capacity',5,'Good','Available',2,''),(54,'Produce Organic Vegetables','Wastes can/bag',3,'Good','Available',2,''),(55,'Produce Organic Vegetables','Plow',2,'Good','Available',2,''),(56,'Produce Organic Vegetables','Calculator',1,'Good','Available',2,''),(57,'Manufacture Organic Fertilizer','Booth/temporary shed',1,'Good','Available',3,''),(58,'Manufacture Organic Fertilizer','Shredder',1,'Good','Available',3,''),(59,'Manufacture Organic Fertilizer','Carbonizer',1,'Good','Available',3,''),(60,'Manufacture Organic Fertilizer','Moisture meter',1,'Good','Available',3,''),(61,'Manufacture Organic Fertilizer','Soil thermometer',1,'Good','Available',3,''),(62,'Manufacture Organic Fertilizer','Fire extinguisher',1,'Good','Available',3,''),(63,'Manufacture Organic Fertilizer','Wheel barrow',1,'Good','Available',3,''),(64,'Manufacture Organic Fertilizer','Cart',1,'Good','Available',3,''),(65,'Manufacture Organic Fertilizer','Portable soil analyzer',1,'Good','Available',3,''),(66,'Manufacture Organic Fertilizer','PH meter',1,'Good','Available',3,''),(67,'Manufacture Organic Fertilizer','Vermitea aerator, 60 liters capacity',3,'Good','Available',3,''),(68,'Produce Organic Concoctions & Extracts','Booth/temporary shed',1,'Good','Available',NULL,''),(69,'Produce Organic Concoctions & Extracts','Shredder',1,'Good','Available',NULL,''),(70,'Produce Organic Concoctions & Extracts','Wheel barrow',1,'Good','Available',NULL,''),(71,'Produce Organic Concoctions & Extracts','Cart',1,'Good','Available',NULL,''),(72,'Produce Organic Concoctions & Extracts','Carbonizer',1,'Good','Available',NULL,''),(73,'Produce Organic Concoctions & Extracts','Fire extinguisher',1,'Good','Available',NULL,''),(74,'Produce Organic Concoctions & Extracts','Meat grinder, small',1,'Good','Available',NULL,''),(75,'Produce Organic Concoctions & Extracts','Portable soil analyzer',1,'Good','Available',NULL,''),(76,'Produce Organic Concoctions & Extracts','PH meter',1,'Good','Available',NULL,''),(77,'Produce Organic Concoctions & Extracts','Vermitea aerator, 60 liters capacity',3,'Good','Available',NULL,''),(78,'Produce Organic Concoctions & Extracts','Thermometer',5,'Good','Available',NULL,''),(79,'Produce Organic Concoctions & Extracts','Moisture meter',1,'Good','Available',NULL,''),(80,'Raise Organic Hogs','Booth/temporary shed',1,'Good','Available',5,''),(81,'Raise Organic Hogs','Shredder',1,'Good','Available',5,''),(82,'Raise Organic Hogs','Fire extinguisher',1,'Good','Available',5,''),(83,'Raise Organic Hogs','Cart',1,'Good','Available',5,''),(84,'Raise Organic Hogs','Wheel barrow',1,'Good','Available',5,''),(85,'Raise Organic Hogs','Bolo',5,'Good','Available',5,''),(86,'Raise Organic Hogs','Broom stick',5,'Good','Available',5,''),(87,'Raise Organic Hogs','Plastic pail(10 Liters Capacity)',5,'Good','Available',5,''),(88,'Raise Organic Hogs','Carpentry tools',1,'Good','Available',5,''),(89,'Raise Organic Hogs','Knapsack sprayer',2,'Good','Available',5,''),(90,'Raise Organic Hogs','Storage container with cap 15 L capacity',5,'Good','Available',5,''),(91,'Raise Organic Hogs','Weighing scale 2kl capacity(2);25 kl Capacity',2,'Good','Available',5,''),(92,'Raise Organic Hogs','Shovel',5,'Good','Available',5,''),(93,'Raise Organic Hogs','Sprinklers 5 liters',2,'Good','Available',5,''),(94,'Raise Organic Hogs','Step ladder 6ft',1,'Good','Available',5,''),(95,'Raise Organic Hogs','Storage tools/cabin',1,'Good','Available',5,''),(96,'Raise Organic Hogs','Plastic cup 1L capacity',5,'Good','Available',5,''),(97,'Raise Organic Hogs','Wastes can/bag',3,'Good','Available',5,''),(98,'Raise Organic Ruminants','Booth/temporary shed',1,'Good','Available',6,''),(99,'Raise Organic Ruminants','Shredder',1,'Good','Available',6,''),(100,'Raise Organic Ruminants','Fire extinguisher',1,'Good','Available',6,''),(101,'Raise Organic Ruminants','Cart',1,'Good','Available',6,''),(102,'Raise Organic Ruminants','Wheel barrow',1,'Good','Available',6,''),(103,'Raise Organic Ruminants','Bolo',5,'Good','Available',6,''),(104,'Raise Organic Ruminants','Broom stick',5,'Good','Available',6,''),(105,'Raise Organic Ruminants','Plastic pail(10 Liters Capacity)',5,'Good','Available',6,''),(106,'Raise Organic Ruminants','Carpentry tools',1,'Good','Available',6,''),(107,'Raise Organic Ruminants','Knapsack sprayer',2,'Good','Available',6,''),(108,'Raise Organic Ruminants','Storage container with cap 15 L capacity',5,'Good','Available',6,''),(109,'Raise Organic Ruminants','Weighing scale 2kl capacity(2);25 kl Capacity',2,'Good','Available',6,''),(110,'Raise Organic Ruminants','Shovel',5,'Good','Available',6,''),(111,'Raise Organic Ruminants','Sprinklers 5 liters',2,'Good','Available',6,''),(112,'Raise Organic Ruminants','Step ladder 6ft',1,'Good','Available',6,''),(113,'Raise Organic Ruminants','Storage tools/cabin',1,'Good','Available',6,''),(114,'Raise Organic Ruminants','Plastic cup 1L capacity',5,'Good','Available',6,''),(115,'Raise Organic Ruminants','Wastes can/bag',3,'Good','Available',6,''),(116,'Additional Tools','Wooden mortar',3,'Good','Available',NULL,''),(117,'Additional Tools','Sherile petri',5,'Good','Available',NULL,''),(118,'Additional Tools','Paper tape',2,'Good','Available',NULL,''),(119,'Additional Tools','Duck tape',1,'Good','Available',NULL,''),(120,'Additional Tools','Twizer set',1,'Good','Available',NULL,''),(121,'Additional Tools','Screen hook',9,'Good','Available',NULL,''),(122,'Additional Tools','Small plastic pot',24,'Good','Available',NULL,''),(123,'Additional Tools','Medium plastic pot',37,'Good','Available',NULL,''),(124,'Additional Tools','Safety goggles',14,'Good','Available',NULL,''),(125,'Additional Tools','Hairnet',17,'Good','Available',NULL,''),(126,'Additional Tools','Gloves',11,'Good','Available',NULL,''),(127,'Additional Tools','Hand sprayer',3,'Good','Available',NULL,''),(128,'Additional Tools','Pressure sprayer',1,'Good','Available',NULL,''),(129,'Additional Tools','Long handle tamper',1,'Good','Available',NULL,''),(130,'Additional Tools','Hand operator corn shelter',1,'Good','Available',NULL,''),(131,'Additional Tools','Soldering irons',1,'Good','Available',NULL,''),(132,'Additional Tools','Screw driver with bits',1,'Good','Available',NULL,''),(133,'Additional Tools','Plant binding clip set',31,'Good','Available',NULL,''),(134,'Additional Tools','Screw set',1,'Good','Available',NULL,''),(135,'Additional Tools','Battery charger STIHL AL500',1,'Good','Available',NULL,''),(136,'Additional Tools','Pflanzen-klammer',20,'Good','Available',NULL,''),(137,'Additional Tools','Large hand forged iron nail',4,'Good','Available',NULL,''),(138,'Additional Tools','Tray eggs',6,'Good','Available',NULL,''),(139,'Additional Tools','Metal box/enclosure',1,'Good','Available',NULL,''),(140,'Additional Tools','Apron',11,'Good','Available',NULL,''),(141,'Additional Tools','Longsleeve',10,'Good','Available',NULL,'');

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `userid` int(11) NOT NULL AUTO_INCREMENT,
  `firstname` varchar(100) DEFAULT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `bdate` varchar(100) DEFAULT NULL,
  `cp` varchar(30) DEFAULT NULL,
  `address` varchar(50) DEFAULT NULL,
  `actype` varchar(50) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`userid`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

/*Data for the table `users` */

insert  into `users`(`userid`,`firstname`,`middlename`,`lastname`,`gender`,`bdate`,`cp`,`address`,`actype`,`username`,`password`) values (3,'GEMAR','LORENA','NOCOS','MALE','2018-12-13','0909599686','DARAGA','FARMER','NOCOS','NOCOS'),(4,'marja','kairos',NULL,'FEMALE','2018-12-12','09950844586','DARAGA','STUDENT','marja','marja'),(5,'fatima','buen','cruz','MALE','2018-12-12','09950844586','DARAGA','ADMIN','admin','admin'),(6,'raven','lopez','montalvo','FEMALE','2018-12-12','09950844586','daraga','STAFF','raven','raven'),(7,'fernando','lopez','perez','MALE','2026-02-19','09095873905','daraga',NULL,'fernando','fernando');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
