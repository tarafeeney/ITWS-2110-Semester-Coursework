
CREATE TABLE `web_sys` (
  `crn` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT,
  `event_type` varchar(10) NOT NULL,
  `title` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL,
  `link` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



CREATE TABLE `web_sys_archive` (
  `crn` int(6) UNSIGNED NOT NULL,
  `event_type` varchar(10) NOT NULL,
  `title` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL,
  `link` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
