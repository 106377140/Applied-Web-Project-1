--
-- Jobs table for Techsync (database: project2)
-- Import this file in phpMyAdmin (Import tab) before opening jobs.php.
--
-- Each part of a job description is stored in its own field.
-- List fields (responsibilities, essential_reqs, preferable_reqs) hold
-- one item per line ('\n' = new line); jobs.php splits them into <li> items.

SET NAMES utf8mb4;

-- Drop first so the file can be imported again without duplicate-key errors
DROP TABLE IF EXISTS `jobs`;

CREATE TABLE `jobs` (
  `job_ref` char(5) NOT NULL,
  `title` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `tagline` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `salary_min` int(11) NOT NULL,
  `salary_max` int(11) NOT NULL,
  `reports_to` varchar(100) NOT NULL,
  `responsibilities` text NOT NULL,
  `essential_reqs` text NOT NULL,
  `preferable_reqs` text DEFAULT NULL,
  PRIMARY KEY (`job_ref`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `jobs` (`job_ref`, `title`, `category`, `tagline`, `description`,
  `salary_min`, `salary_max`, `reports_to`,
  `responsibilities`, `essential_reqs`, `preferable_reqs`) VALUES
(
  'FED01',
  'Front-End Web Developer',
  'DEVELOPMENT',
  'Build accessible and responsive web experiences.',
  'As a Front-End Web Developer, you will build and update websites for our clients using HTML and CSS. The websites must be easy to use and work well on both computers and mobile phones.',
  75000, 90000,
  'Lead Front-End Developer',
  'Create web pages using HTML5 and CSS3\nMake sure all pages follow accessibility guidelines\nTest websites on different browsers and devices\nWork with the team and update tasks in Jira',
  'Good knowledge of HTML and CSS\nExperience using Git and GitHub\nBasic understanding of web accessibility',
  'A degree in Information Technology\nSome experience with JavaScript'
),
(
  'UXD02',
  'UX/UI Designer',
  'DESIGN & USER EXPERIENCE',
  'Design intuitive, inclusive and engaging digital experiences.',
  'As a UX/UI Designer, you will design the layout and look of our websites. You will make sure our designs are clear, simple and accessible for all users.',
  80000, 95000,
  'Design Manager',
  'Create wireframes and designs using Figma\nTalk to users to understand what they need\nWork with developers to build the designs',
  'A portfolio of design projects\nExperience using Figma or a similar tool',
  'Basic knowledge of HTML and CSS\nExperience designing for mobile devices'
);
