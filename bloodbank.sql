-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2024 at 08:23 AM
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
-- Database: `bloodbank`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `A_id` int(11) NOT NULL,
  `A_date` date NOT NULL,
  `time_slot` time NOT NULL,
  `blood_group` varchar(10) NOT NULL,
  `U_Id` int(11) NOT NULL,
  `status` enum('success','pending','rejected') NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`A_id`, `A_date`, `time_slot`, `blood_group`, `U_Id`, `status`) VALUES
(8, '2024-10-11', '02:10:00', '0', 1, 'pending'),
(9, '2024-10-19', '02:15:00', 'O+', 1, 'pending'),
(10, '2024-10-19', '02:17:00', 'B-', 1, 'pending'),
(11, '2024-10-11', '00:19:00', 'B+', 1, 'pending'),
(12, '2024-10-19', '03:23:00', 'B+', 1, 'pending'),
(13, '2024-10-04', '02:27:00', 'B-', 1, 'pending'),
(14, '2024-10-26', '02:27:00', 'O+', 1, 'pending'),
(15, '2024-10-06', '00:33:00', '5', 1, 'rejected'),
(16, '2024-10-13', '03:35:00', '4', 1, 'success'),
(17, '2024-10-18', '15:26:00', '3', 41, 'success'),
(18, '2024-10-20', '18:35:00', '4', 41, 'success'),
(19, '2024-10-19', '17:45:00', '3', 41, 'rejected'),
(20, '2024-11-15', '12:30:00', '4', 41, 'rejected'),
(21, '2024-11-14', '12:23:00', '1', 40, 'success'),
(22, '2024-12-21', '12:50:00', '2', 40, 'success'),
(23, '2024-11-22', '10:46:00', '2', 40, 'success'),
(24, '2024-11-21', '22:57:00', '2', 40, 'rejected'),
(25, '2024-11-21', '22:57:00', '2', 40, 'rejected'),
(26, '2024-11-16', '11:50:00', '6', 40, 'rejected');

-- --------------------------------------------------------

--
-- Table structure for table `area`
--

CREATE TABLE `area` (
  `Area_Id` int(4) NOT NULL,
  `Area_Name` varchar(10) NOT NULL,
  `City_Id` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `area`
--

INSERT INTO `area` (`Area_Id`, `Area_Name`, `City_Id`) VALUES
(1, 'Vadaj', 1),
(2, 'Vastrapur', 1),
(3, 'Alkapuri', 2),
(4, 'Kalupur', 1),
(5, 'Bapol', 1);

-- --------------------------------------------------------

--
-- Table structure for table `blood_bank`
--

CREATE TABLE `blood_bank` (
  `B_Id` int(11) NOT NULL,
  `B_Name` varchar(30) NOT NULL,
  `B_Contact` varchar(20) NOT NULL,
  `B_Email_Id` varchar(30) NOT NULL,
  `B_Address` varchar(300) NOT NULL,
  `B_Dis` varchar(300) NOT NULL,
  `Area_Id` int(4) NOT NULL,
  `U_Id` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `blood_bank`
--

INSERT INTO `blood_bank` (`B_Id`, `B_Name`, `B_Contact`, `B_Email_Id`, `B_Address`, `B_Dis`, `Area_Id`, `U_Id`) VALUES
(1, 'J K Bloodbank', '7096317990', 'om@gmail.com', 'opp. of yamuna nagar', 'good', 1, 40),
(31, 'RedCross', '6767546778', 'Redcross@gmail.com', 'Saman Complex,near Town Hall', 'Red cross is place where blood is collected from donors,typed,seperated into cpmponents,stored and prepared for transfusion to recipients.', 4, 22),
(32, 'GreenPlus', '4545575751', 'Green@gmail.com', 'Krishna Complex,Mira garden', ' Green plus is a place where blood which has been taken from blood donors is stored until it is needed for people in hospital', 1, 22),
(33, 'Sarthi Blood Bank', '9090787890', 'Sarthi@gmail.com', 'Sarjan Hospital,Gulbai tekra', 'Sarthi blood bank is center where blood gathered as a result of blood donation is stored and preserved for later use in blood transfusion.', 3, 22),
(34, 'Vastrapur', '7458741023', 'vs@gmail.com', 'Near Blind Association ', 'This Is Our First Branch In Vastrapur', 2, 41),
(35, 'swarthi ee', '7096317990', 'yuvraj@gmail.com', 'opp. of yamuna nagar', 'ddd', 2, 40),
(36, 'S V blood banks', '7096317990', 'jinu1@gmail.com', 'ahm', 'good', 2, 22);

-- --------------------------------------------------------

--
-- Table structure for table `blood_group`
--

CREATE TABLE `blood_group` (
  `Group_Id` int(4) NOT NULL,
  `Group_Name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `blood_group`
--

INSERT INTO `blood_group` (`Group_Id`, `Group_Name`) VALUES
(1, 'A+'),
(2, 'A-'),
(3, 'B+'),
(4, 'B-'),
(5, 'O+'),
(6, 'O-'),
(7, 'AB+'),
(8, 'AB-');

-- --------------------------------------------------------

--
-- Table structure for table `blood_request`
--

CREATE TABLE `blood_request` (
  `R_Id` int(4) NOT NULL,
  `R_Description` varchar(200) NOT NULL,
  `R_Status` varchar(10) NOT NULL,
  `bottle` int(20) NOT NULL,
  `R_Type` varchar(10) NOT NULL,
  `R_Date` date NOT NULL,
  `U_Id` int(4) NOT NULL,
  `B_Id` int(4) NOT NULL,
  `Group_Id` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `blood_request`
--

INSERT INTO `blood_request` (`R_Id`, `R_Description`, `R_Status`, `bottle`, `R_Type`, `R_Date`, `U_Id`, `B_Id`, `Group_Id`) VALUES
(1, 'a very serious matter', '1', 3, '1', '2024-10-14', 1, 31, 1),
(48, 'very urgent', '1', 2, '1', '2024-10-04', 45, 31, 1),
(49, 'very urgent', '1', 2, '1', '2024-10-04', 40, 31, 1),
(51, 'very urgent', '1', 2, '1', '2024-10-07', 38, 31, 1),
(62, 'screen diases', '1', 1, '1', '2024-10-14', 1, 32, 3),
(67, 'cfe', '', 6, '0', '2024-10-14', 1, 33, 1),
(71, 'req', '2', 3, '1', '2024-11-20', 40, 31, 1),
(72, 'emergency', '2', 1, '1', '2024-11-20', 40, 32, 1),
(73, 'ffdsv', '2', 3, '1', '2024-11-20', 40, 31, 1);

-- --------------------------------------------------------

--
-- Table structure for table `camp_details`
--

CREATE TABLE `camp_details` (
  `Ca_Id` int(4) NOT NULL,
  `Ca_Location` varchar(30) NOT NULL,
  `Ca_Startime` varchar(30) NOT NULL,
  `Ca_Endtime` varchar(30) NOT NULL,
  `Ca_Date` date NOT NULL,
  `Ca_Des` varchar(300) NOT NULL,
  `Ca_Address` varchar(300) NOT NULL,
  `B_Id` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `camp_details`
--

INSERT INTO `camp_details` (`Ca_Id`, `Ca_Location`, `Ca_Startime`, `Ca_Endtime`, `Ca_Date`, `Ca_Des`, `Ca_Address`, `B_Id`) VALUES
(51, 'L.m collage', '12:30', '5:30', '2024-04-03', 'To inspire people to donate blood voluntarily.create awareness amon the people about the noble cause of blood donation.', 'Vastrapur road,Sai Ram Comlex', 32),
(52, 'Ankur Society', '08:00', '13:00', '2024-01-24', 'Organizing blood donation camps is the perfect way to cater to the demand of blood.', '132\' Ring Road,Jay mangal BRTS Stand', 31),
(53, 'SURAT', '09:00', '15:30', '2024-12-13', 'Tips to stay safe and healthy', 'NEAR AXARDHAM TEMPLE', 31);

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `City_Id` int(4) NOT NULL,
  `City_Name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`City_Id`, `City_Name`) VALUES
(1, 'Ahmedabad'),
(2, 'Baroda'),
(4, 'Jamnagar'),
(6, 'Porbandar');

-- --------------------------------------------------------

--
-- Table structure for table `emergency`
--

CREATE TABLE `emergency` (
  `E_Id` int(11) NOT NULL,
  `E_Description` varchar(150) NOT NULL,
  `E_Status` varchar(10) NOT NULL,
  `bottle` int(20) NOT NULL,
  `U_Id` int(4) NOT NULL,
  `Group_Id` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `emergency`
--

INSERT INTO `emergency` (`E_Id`, `E_Description`, `E_Status`, `bottle`, `U_Id`, `Group_Id`) VALUES
(61, 'It is very serious case of blood disease', '1', 3, 22, 5),
(67, 'urgent', '1', 3, 45, 1),
(83, 'very urgent', '1', 10, 38, 7),
(85, 'required', '1', 3, 40, 2),
(88, 'required', '0', 3, 0, 2),
(92, 'urgent', '1', 3, 1, 3),
(94, 'required', '1', 1, 1, 5),
(95, 'required', '0', 1, 0, 5),
(100, 'need', '2', 10, 1, 3);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `F_ID` int(4) NOT NULL,
  `F_Detail` varchar(250) NOT NULL,
  `F_Date` date NOT NULL,
  `U_Id` int(4) NOT NULL,
  `B_Id` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`F_ID`, `F_Detail`, `F_Date`, `U_Id`, `B_Id`) VALUES
(1, 'very better services than others', '2024-10-14', 1, 31),
(71, 'Service is Good ', '2024-03-24', 22, 32),
(72, 'No Response from blood bank ,its not good', '2024-06-15', 21, 31),
(73, 'your online services is not extramly good     ', '2024-05-18', 22, 31),
(76, 'good', '2024-11-20', 0, 31),
(77, 'good', '2024-11-20', 0, 32),
(78, 'better', '2024-11-20', 1, 31),
(79, 'cdszx', '2024-11-20', 40, 31);

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `G_Id` int(4) NOT NULL,
  `G_Name` varchar(25) NOT NULL,
  `G_Uploadate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`G_Id`, `G_Name`, `G_Uploadate`) VALUES
(30, 'blog_1.jpg', '2024-02-19'),
(31, 'event_1.jpg', '2024-02-19'),
(32, 'gallery_3.jpg', '2024-02-19'),
(33, 'blog_3.jpg', '2024-02-19'),
(34, 'event_4.jpg', '2024-02-19'),
(35, 'event_2.jpg', '2024-02-20'),
(36, 'event_3.jpg', '2024-02-20'),
(37, 'gallery_2.jpg', '2024-02-20');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `Role_Id` int(4) NOT NULL,
  `Role_Name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`Role_Id`, `Role_Name`) VALUES
(1, 'User'),
(2, 'Admin'),
(3, 'Blood Bank');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `U_Id` int(4) NOT NULL,
  `U_Name` varchar(30) NOT NULL,
  `U_Contactno` varchar(20) NOT NULL,
  `U_Email_id` varchar(30) NOT NULL,
  `U_Address` varchar(50) NOT NULL,
  `U_Age` int(3) NOT NULL,
  `Area_Id` int(4) NOT NULL,
  `Group_Id` int(4) NOT NULL,
  `Role_Id` int(4) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`U_Id`, `U_Name`, `U_Contactno`, `U_Email_id`, `U_Address`, `U_Age`, `Area_Id`, `Group_Id`, `Role_Id`, `password`) VALUES
(1, 'bhargav', '7096317880', 'bhargav5@gmail.com', 'Jasdan', 21, 2, 3, 1, '123216'),
(21, 'Kanal Rajput', '9797281710', 'Kanal@gmail.com', 'Sandip scociety,Ambapur chowk', 24, 2, 5, 1, 'Rkanal'),
(22, 'Jinal Trivedi', '6565736578', 'Jinu@gmail.com', 'Neelkanth heights,Hanspura road', 19, 1, 3, 3, '787890'),
(23, 'Manoj Soni', '9090906767', 'Maanu@gmail.com', 'Geetanjali Tower,Meera Road', 35, 4, 6, 2, 'mjsoni'),
(24, 'Parth Soni', '7676734568', 'Parthu@gmail.com', '301,Shanti Society,Naranpura', 24, 1, 1, 3, 'Khushboo'),
(25, 'Kruti Trivedi', '8787123123', 'Kruti@gmail.com', 'janki devi park,gulab tower', 30, 4, 4, 3, '525252'),
(28, 'RUTVA', '9428173054', 'rutva@gmail.com', 'Ahmedabad', 20, 1, 3, 1, 'rutva123'),
(29, 'Ankita', '9988776655', 'anki@gmail.com', 'raipur', 20, 2, 1, 1, '787890'),
(30, 'Sayed', '6767897890', 'faqir@gmail.com', 'raipur', 20, 3, 5, 1, 'ankita'),
(31, 'Ankita', '9988776655', 'anki@gmail.com', 'Ahmedabad', 42, 3, 3, 1, '45678'),
(32, 'Om', '9664617806', 'gosaiom@gmail.com', 'samras hostel', 23, 1, 1, 1, '123'),
(38, 'Sakshi', '44846845', 'sakshi@gmail.com', 'samras girl hostel', 22, 1, 1, 1, '123'),
(40, 'om', '9664617806', 'omgosai@gmail.com', 'Ahmedabad', 23, 1, 1, 2, '456'),
(41, 'Keval', '9647850236', 'keval@gmail.com', 'Rajkot', 23, 1, 1, 2, '789'),
(45, 'jayraj', '7096317880', 'jayraj2@gmail.com', 'bhavnagar', 22, 1, 1, 1, '123');

-- --------------------------------------------------------

--
-- Table structure for table `van_details`
--

CREATE TABLE `van_details` (
  `V_Id` int(4) NOT NULL,
  `V_Location` varchar(30) NOT NULL,
  `V_Startime` varchar(30) NOT NULL,
  `V_Endtime` varchar(30) NOT NULL,
  `V_Date` date NOT NULL,
  `B_Id` int(4) NOT NULL,
  `Area_Id` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `van_details`
--

INSERT INTO `van_details` (`V_Id`, `V_Location`, `V_Startime`, `V_Endtime`, `V_Date`, `B_Id`, `Area_Id`) VALUES
(81, 'Raipur', '4:00pm', '6:00pm', '2024-05-24', 33, 2),
(82, 'Rahim Road', '3:00pm', '7:00pm', '2024-10-20', 31, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`A_id`),
  ADD KEY `U_Id` (`U_Id`);

--
-- Indexes for table `area`
--
ALTER TABLE `area`
  ADD PRIMARY KEY (`Area_Id`),
  ADD KEY `City_Id` (`City_Id`);

--
-- Indexes for table `blood_bank`
--
ALTER TABLE `blood_bank`
  ADD PRIMARY KEY (`B_Id`),
  ADD KEY `Area_Id` (`Area_Id`),
  ADD KEY `U_Id` (`U_Id`);

--
-- Indexes for table `blood_group`
--
ALTER TABLE `blood_group`
  ADD PRIMARY KEY (`Group_Id`);

--
-- Indexes for table `blood_request`
--
ALTER TABLE `blood_request`
  ADD PRIMARY KEY (`R_Id`),
  ADD KEY `U_Id` (`U_Id`),
  ADD KEY `B_Id` (`B_Id`),
  ADD KEY `Group_Id` (`Group_Id`);

--
-- Indexes for table `camp_details`
--
ALTER TABLE `camp_details`
  ADD PRIMARY KEY (`Ca_Id`),
  ADD KEY `B_Id` (`B_Id`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`City_Id`);

--
-- Indexes for table `emergency`
--
ALTER TABLE `emergency`
  ADD PRIMARY KEY (`E_Id`),
  ADD KEY `U_Id` (`U_Id`),
  ADD KEY `Group_Id` (`Group_Id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`F_ID`),
  ADD KEY `U_Id` (`U_Id`),
  ADD KEY `B_Id` (`B_Id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`G_Id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`Role_Id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`U_Id`),
  ADD KEY `Area_Id` (`Area_Id`),
  ADD KEY `Group_Id` (`Group_Id`),
  ADD KEY `Role_Id` (`Role_Id`);

--
-- Indexes for table `van_details`
--
ALTER TABLE `van_details`
  ADD PRIMARY KEY (`V_Id`),
  ADD KEY `B_Id` (`B_Id`),
  ADD KEY `van_details_ibfk_2` (`Area_Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `A_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `area`
--
ALTER TABLE `area`
  MODIFY `Area_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `blood_bank`
--
ALTER TABLE `blood_bank`
  MODIFY `B_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `blood_group`
--
ALTER TABLE `blood_group`
  MODIFY `Group_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `blood_request`
--
ALTER TABLE `blood_request`
  MODIFY `R_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;

--
-- AUTO_INCREMENT for table `camp_details`
--
ALTER TABLE `camp_details`
  MODIFY `Ca_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `City_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `emergency`
--
ALTER TABLE `emergency`
  MODIFY `E_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `F_ID` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `G_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `van_details`
--
ALTER TABLE `van_details`
  MODIFY `V_Id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1208;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`U_Id`) REFERENCES `user` (`U_Id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
