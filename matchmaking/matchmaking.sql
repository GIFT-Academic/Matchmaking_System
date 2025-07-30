-- SQL Dump for Matchmaking Database Schema

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Database: matchmaking
-- --------------------------------------------------------

-- Drop dependent tables first
DROP TABLE IF EXISTS JobDetails;
DROP TABLE IF EXISTS PropertyDetails;
DROP TABLE IF EXISTS FamilyDetails;
DROP TABLE IF EXISTS EducationalInformation;
DROP TABLE IF EXISTS Payment;
DROP TABLE IF EXISTS User;
DROP TABLE IF EXISTS Admin;

-- --------------------------------------------------------
-- Table structure for table Admin
CREATE TABLE Admin (
    adminId INT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table Admin
INSERT INTO Admin (adminId, username, email, password) VALUES
(1, 'MaidaButt', 'maidabutt2004@gmail.com', '1234'),
(2, 'NomanCheema', 'nomancheema22@gmail.com', '1122');

-- --------------------------------------------------------
-- Table structure for table User
CREATE TABLE User (
    userId INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    religion VARCHAR(255),
    caste VARCHAR(255),
    height DECIMAL(5,2),
    address VARCHAR(255),
    age INT,
    name VARCHAR(255),
    image BLOB,
    gender VARCHAR(255),
    phoneNumber VARCHAR(20),
    email VARCHAR(255),
    maritalStatus VARCHAR(255),
    profileStatus VARCHAR(255),
    sect VARCHAR(255),
    mothername VARCHAR(255),
    fathername VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table User
INSERT INTO User (email, password, userId, username, religion, caste, height, address, age, name, image, gender, phoneNumber, maritalStatus, profileStatus, sect, mothername, fathername) VALUES
('maida@gmail.com', '12345', 1, 'maida', 'Islam', 'Syed', 5.8, 'Kpk, Pakistan', 30, 'maida butt', 'g1.jpg', 'female', '1234567890', 'Single', 'active', 'Shia', 'Fatima', 'Hussain'),
('laiba@gmail.com', '09876', 2, 'laiba', 'Hindu', 'butt', 5.2, 'Karachi, Pakistan', 28, 'laiba rana', 'g2.jpg', 'female', '0987654321', 'Married', 'inactive', 'Dayobandi', 'Maria awan', 'jahangir'),
('saira@gmail.com', '1568', 3, 'saira', 'Islam', 'jutt', 5.8, 'Lahore, Pakistan', 30, 'saira yousaf', 'g1.jpg', 'female', '1234567890', 'Single', 'active', 'ahal e hadees', 'Fatima', 'Hussain'),
('talal@gmail.com', '4444', 4, 'talal', 'Muslim', 'Gujjar', 5.7, 'Sailkot, Pakistan', 28, 'talal younus', 'g2.jpg', 'male', '0987654321', 'Married', 'inactive', 'wahabi', 'dania', 'akhtar'),
('talat@gmail.com', '2222', 5, 'talat', 'Islam', 'butt', 5.8, 'Multan, Pakistan', 30, 'talat butt', 'g1.jpg', 'female', '1234567890', 'Single', 'active', 'Shia', 'parween', 'Hussain'),
('azlan@gmail.com', '1122', 6, 'azlan', 'Christianity', 'Rathor', 5.4, 'Islamabad, Pakistan', 28, 'azlan khurram', 'g2.jpg', 'male', '0987654321', 'Married', 'inactive', 'sunni', 'ayesha', 'faisal');

-- --------------------------------------------------------
-- Table structure for table Payment
CREATE TABLE Payment (
    paymentId INT PRIMARY KEY,
    amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(255) NOT NULL,
    date DATE NOT NULL,
    userId INT NOT NULL,
    CONSTRAINT userId_fk_payment FOREIGN KEY (userId) REFERENCES User(userId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table Payment
INSERT INTO Payment (paymentId, amount, status, date, userId) VALUES
(1, 50.00, 'Free', '2024-08-01', 1),
(2, 30.00, 'Premium', '2024-08-10', 2),
(3, 20.00, 'Free', '2024-08-05', 3),
(4, 40.00, 'Premium', '2024-08-15', 4),
(5, 25.00, 'Free', '2024-08-12', 5),
(6, 35.00, 'Premium', '2024-08-20', 6);

-- --------------------------------------------------------
-- Table structure for table PropertyDetails
CREATE TABLE PropertyDetails (
    propertyName VARCHAR(255) NOT NULL,
    propertySize DECIMAL(10,2) NOT NULL,
    prize DECIMAL(10,2) NOT NULL,
    location VARCHAR(255) NOT NULL,
    userId INT NOT NULL,
    CONSTRAINT userId_fk_property FOREIGN KEY (userId) REFERENCES User(userId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table PropertyDetails
INSERT INTO PropertyDetails (propertyName, propertySize, prize, location, userId) VALUES
('House', 120.00, 500000.00, 'Lahore, Pakistan', 1),
('Apartment', 80.00, 300000.00, 'Karachi, Pakistan', 2),
('Villa', 200.00, 800000.00, 'Lahore, Pakistan', 3),
('Condo', 60.00, 200000.00, 'Sailkot, Pakistan', 4),
('Farmhouse', 150.00, 600000.00, 'Multan, Pakistan', 5),
('Studio', 40.00, 150000.00, 'Islamabad, Pakistan', 6);

-- --------------------------------------------------------
-- Table structure for table EducationalInformation
CREATE TABLE EducationalInformation (
    studyAchievements VARCHAR(255),
    qualification VARCHAR(300),
    userId INT NOT NULL,
    CONSTRAINT userId_fk_education FOREIGN KEY (userId) REFERENCES User(userId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table EducationalInformation
INSERT INTO EducationalInformation (studyAchievements, qualification, userId) VALUES
('Topper in College', 'Masters in Computer Science', 1),
('Gold Medalist', 'Bachelors in Engineering', 2),
('Best Student Award', 'Masters in Physics', 3),
('Excellent Performance Award', 'Bachelors in Business Administration', 4),
('Scholarship Winner', 'Masters in Economics', 5),
('Distinction Holder', 'Bachelors in Arts', 6);

-- --------------------------------------------------------
-- Table structure for table FamilyDetails
CREATE TABLE FamilyDetails (
    noOfSiblings INT,
    noOfMarriedPerson INT,
    fatherOccupation VARCHAR(255),
    motherOccupation VARCHAR(255),
    userId INT NOT NULL,
    CONSTRAINT userId_fk_family FOREIGN KEY (userId) REFERENCES User(userId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table FamilyDetails
INSERT INTO FamilyDetails (noOfSiblings, noOfMarriedPerson, fatherOccupation, motherOccupation, userId) VALUES
(3, 2, 'Businessman', 'Housewife', 1),
(2, 1, 'Engineer', 'Teacher', 2),
(1, 0, 'Doctor', 'Nurse', 3),
(4, 2, 'Teacher', 'Housewife', 4),
(2, 1, 'Farmer', 'Homemaker', 5),
(3, 1, 'Accountant', 'Teacher', 6);

-- --------------------------------------------------------
-- Table structure for table JobDetails
CREATE TABLE JobDetails (
    jobTitle VARCHAR(255),
    income DECIMAL(10,2),
    designation VARCHAR(255),
    userId INT NOT NULL,
    CONSTRAINT userId_fk_job FOREIGN KEY (userId) REFERENCES User(userId)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table JobDetails
INSERT INTO JobDetails (jobTitle, income, designation, userId) VALUES
('Software Engineer', 80000.00, 'Senior Developer', 1),
('Civil Engineer', 70000.00, 'Project Manager', 2),
('Physicist', 90000.00, 'Research Scientist', 3),
('Business Analyst', 75000.00, 'Senior Analyst', 4),
('Economist', 85000.00, 'Senior Consultant', 5),
('Artist', 50000.00, 'Freelance Artist', 6);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
