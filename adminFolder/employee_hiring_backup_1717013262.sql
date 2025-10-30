

CREATE TABLE `candidate` (
  `candidate_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `job_id` int(255) NOT NULL,
  `resume` varchar(2000) NOT NULL,
  `experience` varchar(255) NOT NULL,
  `education_level` varchar(255) NOT NULL,
  `skill_and_qualification` varchar(2000) NOT NULL,
  `cgpa` varchar(255) NOT NULL,
  `cover_letter` varchar(2000) NOT NULL,
  `status` varchar(255) NOT NULL,
  `applied_date` date NOT NULL,
  `see` varchar(255) NOT NULL,
  PRIMARY KEY (`candidate_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4;

INSERT INTO candidate VALUES("5","1","1","Bule Hora University Employee Hiring System.pdf","3","2","hjhjhjhj","3","xiinxala.pdf","selected","2024-04-30","yes");
INSERT INTO candidate VALUES("6","1","1","Bule Hora University Employee Hiring System.pdf","4","2","cvcvcvcvcvcv","3.23","Bule Hora University Employee Hiring System.pdf","selected","2024-05-01","yes");
INSERT INTO candidate VALUES("8","28","1","photo_2022-04-24_19-40-54.jpg","3","2","designer","4.00","photo_2022-04-24_19-36-49.jpg","selected","2024-05-06","yes");
INSERT INTO candidate VALUES("9","0","1","Machine Learning (1).ppt","0","3","cxvvvvvvvvvvvvvvvvv","3.89","Machine Learning (2).ppt","applied","2024-05-18","yes");
INSERT INTO candidate VALUES("10","0","1","Professional-CV-Resume-Template-1.docx","0","2","dssssssssf","4.0","Professional-CV-Resume-Template-1.docx","applied","2024-05-18","yes");
INSERT INTO candidate VALUES("11","28","0","Professional-CV-Resume-Template-1.docx","0","2","              ","4.0","Machine Learning (2).ppt","applied","2024-05-18","yes");
INSERT INTO candidate VALUES("12","32","1","Professional-CV-Resume-Template-1.docx","0","3","web developer and app developer","3.87","Professional-CV-Resume-Template-1.docx","applied","2024-05-25","yes");
INSERT INTO candidate VALUES("13","0","1","firomsa.pdf","3","3","hgggggggggggggggggggggggg","3.5","firomsa.pdf","applied","2024-05-28","yes");
INSERT INTO candidate VALUES("14","0","1","firomsa.pdf","3","3","i have a qualification and skill in web development and app development.","3.5","firomsa.pdf","applied","2024-05-28","yes");
INSERT INTO candidate VALUES("15","32","1","ASTU.Software Eng.pdf","3","3","tyyyyyyyyyyyyyyyyyyyr","3.87","ASTU.Software Eng.pdf","applied","2024-05-28","yes");
INSERT INTO candidate VALUES("16","32","1","Gadaa  G3 Ass.docx","5","3","uyyyyyyyyyyyyyyyyyyyyyyi","3.67","Gadaa Chapter 1, 2 and 4 docx.docx","applied","2024-05-28","yes");
INSERT INTO candidate VALUES("17","25","1","banner3.jpg","0","4","software developer","4","banner3.jpg","applied","2024-05-28","yes");
INSERT INTO candidate VALUES("18","32","8","66563fb1252d7.docx","8","2","dfsgdgdfffffffffffff","3.9","66563fb1252dc.docx","applied","2024-05-28","yes");
INSERT INTO candidate VALUES("20","39","1","exit course.docx","4","4","software developer","3.98","exit course.docx","applied","2024-05-29","yes");



CREATE TABLE `chat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sender` varchar(255) NOT NULL,
  `message` varchar(2000) NOT NULL,
  `reciever` varchar(255) NOT NULL,
  `see` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  `sent` varchar(255) NOT NULL,
  `recieved` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4;

INSERT INTO chat VALUES("29","29","no space","39","yes","29","yes","no");
INSERT INTO chat VALUES("39","29","dfffffffffffffffffffffff","39","yes","29","yes","no");
INSERT INTO chat VALUES("40","39","sfsdff","29","yes","39","yes","no");
INSERT INTO chat VALUES("41","29","how
","39","yes","29","yes","no");
INSERT INTO chat VALUES("42","39","hello lellisa","29","no","39","yes","no");
INSERT INTO chat VALUES("43","29","hi alemu","39","yes","29","yes","no");
INSERT INTO chat VALUES("44","39","hello lellisa","29","no","39","yes","no");
INSERT INTO chat VALUES("45","29","ghy","39","yes","29","yes","no");
INSERT INTO chat VALUES("46","39","hello lellisa","29","no","39","yes","no");
INSERT INTO chat VALUES("47","39","hhhhh","29","no","39","yes","no");
INSERT INTO chat VALUES("48","29","ghhhhhhhhhhhhhhhhhhhhhhhhhhh","0","no","29","yes","no");
INSERT INTO chat VALUES("49","25","fgggggggggggggggg","29","no","25","yes","no");
INSERT INTO chat VALUES("50","1","gdddddddddddddddddddddddddddddddddddddddddddddddddddddd","0","no","1","yes","no");
INSERT INTO chat VALUES("51","1","sffffffffffffffffffffffffffffffffffffffffffffffffffffffff","0","no","1","yes","no");



CREATE TABLE `department` (
  `department_id` int(11) NOT NULL AUTO_INCREMENT,
  `department_name` varchar(255) NOT NULL,
  `department_head` varchar(255) NOT NULL,
  PRIMARY KEY (`department_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;




CREATE TABLE `employee` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `candidate_id` int(11) NOT NULL,
  `work_in` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

INSERT INTO employee VALUES("1","1","1","5","software_engineering","laloo.jpg","Software Developer","2024-05-25","2025-05-25");
INSERT INTO employee VALUES("2","28","1","8","software_engineering","MULETA.jpg","Software Developer","0000-00-00","0000-00-00");
INSERT INTO employee VALUES("3","1","1","5","software_engineering","laloo.jpg","Software Developer","0000-00-00","0000-00-00");



CREATE TABLE `feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(1000) NOT NULL,
  `message` varchar(2000) NOT NULL,
  `date` date NOT NULL,
  `see` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4;

INSERT INTO feedback VALUES("1","leellisaa shaashuraa","cpalelisa@gmail.com","about the system","how to use the system, is it easy to use  it for beginners of the system??","2024-04-19","yes");
INSERT INTO feedback VALUES("4","         ","ghgh@nm","                 ","                      ","0000-00-00","yes");
INSERT INTO feedback VALUES("5","          fgfgf ghghgh","dfdf@gdgfg",""," lioioioioi hjhj","0000-00-00","yes");
INSERT INTO feedback VALUES("6","barie wakjira","bvbvbv@dfdfd","hjhjhjhj","jhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhhh","2024-05-27","yes");



CREATE TABLE `files` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `mime_type` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

INSERT INTO files VALUES("1","Computer.S(@JohnASTU).pdf","application/pdf","9gYIGClqCprLQj+trpthjE9LR1NjMVNiTCtlY1p0Ri91VnZnZ2xGUi9mUXdCRzdOQ0xCTVVrTWdWL1dEV0JSSU93bzcvQml4Ym9KSGUyRElLZERpT0dFeGRnOXVIQ2tKdUU5bzdZYktyREV6UWJsUi9TOTNRb24wcDkyQ2g4b1VFRUZHQVRBV1M2U2Q4Z0NibVI5NGpOMmZXOXU2bnRwbjUralNadGRia0FybU9qSCtrajVUaFRiY2FLMEtGdFB");
INSERT INTO files VALUES("2","firomsa.pdf","application/pdf","../adminFolder/userResumes/665630b0a48f5.pdf");
INSERT INTO files VALUES("3","InclusivinessIndividualAssignment.pdf","application/pdf","../adminFolder/userResumes/665631c90a138.pdf");



CREATE TABLE `interview` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `candidate_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `interview_mark` varchar(255) NOT NULL,
  `interviewer_id` int(11) NOT NULL,
  `interview_date` date NOT NULL,
  `status` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;

INSERT INTO interview VALUES("5","5","1","1","67","29","2024-05-25","passed");
INSERT INTO interview VALUES("6","6","1","1","34","0","0000-00-00","failed");
INSERT INTO interview VALUES("7","8","28","1","67","29","0000-00-00","passed");



CREATE TABLE `job` (
  `job_id` int(11) NOT NULL AUTO_INCREMENT,
  `job_title` varchar(1000) NOT NULL,
  `job_description` varchar(2000) NOT NULL,
  `job_requirement` varchar(2000) NOT NULL,
  `requested_from` varchar(255) NOT NULL,
  `personRequired` int(11) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `job_time` varchar(255) NOT NULL,
  `job_type` varchar(255) NOT NULL,
  `place_of_work` varchar(255) NOT NULL,
  `education_level` varchar(255) NOT NULL,
  `experience` varchar(255) NOT NULL,
  `salary_details` varchar(255) NOT NULL,
  `requested_date` datetime DEFAULT NULL,
  `posted_date` datetime NOT NULL,
  `expired_date` datetime NOT NULL,
  `refNumber` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `see` varchar(255) NOT NULL,
  `college` varchar(255) NOT NULL,
  `academic` varchar(255) NOT NULL,
  `hrm_manager` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`job_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4;

INSERT INTO job VALUES("1","software developer","The Employee Hiring System for BHU streamlines the recruitment process by providing a platform for posting job vacancies and accepting applications, ensuring efficient talent acquisition to meet the university's staffing needs. Through comprehensive job listings and an intuitive application process, it fosters a seamless hiring experience for both applicants and recruiters, facilitating the identification and selection of qualified candidates to contribute to BHU's mission and growth.





","different programming language with 3 years of experience","software_engineering","2","","Software Developer","full time","contract","bhu","2","0","10000-12000","0000-00-00 00:00:00","2024-05-29 12:34:00","2024-06-08 12:34:00","BHU-12/2024","posted","yes","approved","approved","approved","0");
INSERT INTO job VALUES("8","application developer","An application developer is someone who creates software programs for computers and devices. These applications can be used for a variety of purposes, such as gaming, productivity, communication, and more.","","software_engineering","0","","application developer","full time","full job","bhu","2","0","10000-12000","0000-00-00 00:00:00","2024-05-28 13:10:00","2024-06-02 13:10:00","","posted","yes","approved","approved","approved","0");
INSERT INTO job VALUES("9","AI engineer","gggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggggg","","hrm_manager","0","","gggggggggggggg","ggggggggggggg","ggggggggggggggggggg","gffffffffffff","1","3","10000-12000","2024-05-11 00:00:00","0000-00-00 00:00:00","0000-00-00 00:00:00","","","yes","","rejected","rejected","29");
INSERT INTO job VALUES("10","employee hiring","teacher who have best performance","","natural_and_computational_science","2","","egfawrg","full time","permanent","university","3","2","11000","2024-05-15 00:00:00","0000-00-00 00:00:00","0000-00-00 00:00:00","","","yes","","","rejected","39");
INSERT INTO job VALUES("11","lecturer","the person ewho can give lecture","","software_engineering","2","","lecturee","full time","permanent","bhu","4","3","as university","2024-05-28 00:00:00","0000-00-00 00:00:00","0000-00-00 00:00:00","","","yes","","","","30");



CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(1000) NOT NULL,
  `detail` varchar(2000) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

INSERT INTO news VALUES("1","About Employee Hiring System","
The Employee Hiring System for BHU streamlines the recruitment process by providing a platform for posting job vacancies and accepting applications, ensuring efficient talent acquisition to meet the university's staffing needs. Through comprehensive job listings and an intuitive application process, it fosters a seamless hiring experience for both applicants and recruiters, facilitating the identification and selection of qualified candidates to contribute to BHU's mission and growth.





","bhuEmployee.png","2024-04-19");
INSERT INTO news VALUES("3","employee hiring template dashboard","Recruitment dashboards help recruiters, hiring managers and HR teams understand every aspect of the hiring process, from employer brand metrics to employee","employee.png","2024-05-03");



CREATE TABLE `selected_candidate_for_exam` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `candidate_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `status` varchar(255) NOT NULL,
  `exam` varchar(255) NOT NULL,
  `exam_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4;

INSERT INTO selected_candidate_for_exam VALUES("27","5","1","1","failed","60","");
INSERT INTO selected_candidate_for_exam VALUES("28","6","1","1","passed","70","");
INSERT INTO selected_candidate_for_exam VALUES("29","8","28","1","passed","45","");



CREATE TABLE `user` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `college` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `birthdate` date NOT NULL,
  `created_at` date NOT NULL,
  `updated_at` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `see` varchar(255) NOT NULL,
  `code` int(11) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4;

INSERT INTO user VALUES("1","lelisa","shashura","lelisa","Lelisa123","cpalelisa@gmail.com","hrm_manager","","","male","+251970463204","bhu","oromia","1999-11-15","2024-04-24","2024-05-04","active","laloo.jpg","yes","219537");
INSERT INTO user VALUES("24","Lalisaa","shaashuraa","Lalisaa","Lalisaa123","cpalelisa@gmail.com","user","","","male","+251985858585","bhu","oromia","2024-05-04","2024-05-04","0000-00-00","active","laloo.jpg","yes","219537");
INSERT INTO user VALUES("25","tumsa","gemechu","tumsajuzy","Tumsa123","tumsagemechubb@gmail.com","hrm_manager","","","male","+251954545454","washington","america","2001-05-04","2024-05-04","2024-05-29","active","1714722103868.jpg","yes","0");
INSERT INTO user VALUES("27","muleta","negessa","mlt negessa","1251softwreA","muratanegessa6@gmail.com","college_dean","informatics_college","","male","+251912677351","bh","Ethiopia","2000-04-05","2024-05-06","2024-05-11","active","MULETA.jpg","yes","0");
INSERT INTO user VALUES("28","Barie","Wakjira","barie","*Baarie123","wakjirabarie@gmail.com","user","","","Male","+251921361845","BHU","Ethiopia","2000-05-20","2024-05-06","0000-00-00","active","photo_2022-04-24_19-36-34.jpg","yes","0");
INSERT INTO user VALUES("29","Adoolaa","Guyyoo","adoolaa","Adoolaa123","lelisa.shashura@bhu.edu.et","hrm_manager","","","male","+251978787878","bhu","oromia","1990-01-08","2024-05-08","0000-00-00","active","logo.JPG","yes","0");
INSERT INTO user VALUES("30","Abebe","Bekele","abebe","Abebe123","abebe.bekele@bhu.edu.et","college_dean","informatics_college","software_engineering","male","+251945454545","bhu","oromia","1991-01-08","2024-05-08","0000-00-00","active","logo.JPG","yes","0");
INSERT INTO user VALUES("32","Efrem hirko","fdfdfdfdf","efrem","efrem123E","hirkoefrem@gmail.com","user","","","Male","0987878787","dfdfdf","dfdfdfd","2024-05-25","2024-05-25","0000-00-00","active","","yes","0");
INSERT INTO user VALUES("33","Tolaa","Caalaa","tolaa","Tolaa123","tolaa.caalaa@bhu.edu.et","college_dean","engineering_and_technology","electrical_computer_engineering","male","0967676767","bhu","ethiopia","2004-05-25","2024-05-25","0000-00-00","active","photo_2023-05-07_02-02-26.jpg","yes","0");
INSERT INTO user VALUES("39","Alemu","Lume","alemu","123456Aa","alebeyene9@gmail.com","user","natural_and_computational_science","","male","0978787878","bhu","ethiopia","2004-05-26","2024-05-26","2024-05-29","active","ale.jpg","yes","859637");
INSERT INTO user VALUES("41","Gemechu","Dube","gamme","Gem@1234","gammedb@gmail.com","ITadmin","","","male","0956565656","BHU","BHU","2004-05-29","2024-05-29","0000-00-00","active","Ephrem_2.jpg","yes","0");

