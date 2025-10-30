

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
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO candidate VALUES("21","52","12","Professional-CV-Resume-Template-1 (1).docx","3","4","am skilled person","3.9","Machine Learning.ppt","selected","2024-05-30","no");
INSERT INTO candidate VALUES("22","53","12","Qaacessa qorannoo mammaaksaa (2).docx","2","4","i am software developer ","3.91","Bule Hora University Employee Hiring System.pdf","selected","2024-05-30","no");
INSERT INTO candidate VALUES("23","54","12","computer-programming-2.pdf","2","4","software developer","3.5","College_management_system_project_report.doc","not_selected","2024-05-30","no");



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
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO chat VALUES("52","48","we haven't budget.","51","yes","48","yes","no");
INSERT INTO chat VALUES("53","51","ok, no problem","48","no","51","yes","no");



CREATE TABLE `department` (
  `department_id` int(11) NOT NULL AUTO_INCREMENT,
  `department_name` varchar(255) NOT NULL,
  `department_head` varchar(255) NOT NULL,
  PRIMARY KEY (`department_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO employee VALUES("8","53","12","22","software_engineering","","lecturer","0000-00-00","0000-00-00");



CREATE TABLE `feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(1000) NOT NULL,
  `message` varchar(2000) NOT NULL,
  `date` date NOT NULL,
  `see` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO feedback VALUES("7","mamaru alegehne","cpalelisa@gmail.com","to request how to use the system","to request how to use the system to request how to use the system to request how to use the system","2024-05-31","no");



CREATE TABLE `files` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `mime_type` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO interview VALUES("8","21","52","12","78","46","2024-05-30","watchlist");
INSERT INTO interview VALUES("9","22","53","12","85","47","2024-05-31","passed");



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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO job VALUES("12","To hire a new lecturer","The process of hiring a new lecturer is a comprehensive and strategic endeavor aimed at enriching the academic faculty with qualified and dedicated professionals. It begins with identifying the need for a new lecturer, which can arise due to various factors such as the retirement of current faculty, increased student enrollment, or the expansion of academic programs.","","software_engineering","1","","lecturer","full time","permanent","bhu","4","2","as university standard","2024-05-30 00:00:00","2024-05-30 23:29:00","2024-06-09 23:29:00","BHU-12/2024","posted","no","approved","approved","approved","51");
INSERT INTO job VALUES("13","Junior Frontend Developer","	We are looking for a passionate Junior Frontend Developer to join our growing development team. The successful candidate will be responsible for building and maintaining user interfaces using HTML, CSS, and JavaScript frameworks such as React.","","","2","","Entry-Level Developer","full-time","Permanent","	Addis Ababa, Ethiopia","3","0","12,000–15,000 ETB per month based on skill and performance","2025-07-24 00:00:00","0000-00-00 00:00:00","0000-00-00 00:00:00","","posted","no","approved","approved","approved","50");
INSERT INTO job VALUES("14","Junior Frontend Developer","	We are looking for a passionate Junior Frontend Developer to join our growing development team. The successful candidate will be responsible for building and maintaining user interfaces using HTML, CSS, and JavaScript frameworks such as React.","","","2","","Entry-Level Developer","full-time","Permanent","	Addis Ababa, Ethiopia","3","0","12,000–15,000 ETB per month based on skill and performance","2025-07-24 00:00:00","0000-00-00 00:00:00","0000-00-00 00:00:00","","","no","","","","50");



CREATE TABLE `news` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(1000) NOT NULL,
  `detail` varchar(2000) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO news VALUES("1","welcome to BHU Online Employee Hiring System","Welcome to BHU's Online Hiring System! Find your dream job and streamline your application process. - Highlights the system's benefits for both employers and job seekers.","","2024-05-30");
INSERT INTO news VALUES("4","what about limit","Great question! Understanding how a Limit Order works is important for smart trading on Binance (especially with a small budget like $5).

? What is a Limit Order?
A Limit Order lets you choose the price you want to buy or sell a cryptocurrency.

? Example – You Want to Buy Bitcoin (BTC)
Let’s say:

The current price of BTC is $60,000

You want to buy only if it drops to $59,500

✅ You can set a Limit Buy Order at $59,500
❌ Binance won’t buy immediately. It will wait until BTC hits $59,500
If it never reaches $59,500, the order will not be filled.

? Example – You Want to Sell
Let’s say you have SHIBA and want to sell at a higher price:

SHIB is now $0.000018

You set a Limit Sell Order at $0.000020

✅ If SHIB reaches that price, Binance will sell automatically
❌ If not, the order stays "open" until you cancel or it hits the target

✅ When to Use a Limit Order
You want to buy cheaper than the current price

You want to sell higher than the current price

You don’t want to sit and watch the price — Binance does it for you

⚙️ How to Place a Limit Order on Binance
Go to Trade > Spot

Select a pair like BTC/USDT

Choose “Limit” tab

Set:

Price: the price you want to buy/sell at

Amount: how much to buy/sell

Click Buy or Sell

Your order goes to the “Open Orders” tab until it's filled","","2025-07-24");



CREATE TABLE `selected_candidate_for_exam` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `candidate_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `status` varchar(255) NOT NULL,
  `exam` varchar(255) NOT NULL,
  `exam_date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO selected_candidate_for_exam VALUES("30","21","52","12","passed","70","");
INSERT INTO selected_candidate_for_exam VALUES("31","22","53","12","passed","80","");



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
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO user VALUES("46","Tumsa","Gemechu","Tumsa","117475081591724d35773f32888469a1","tumsagemechubb@gmail.com","academic_staff","","","Male","0988643102","naqamte","ethiopia","2001-09-18","2024-05-30","0000-00-00","active","Snapchat-1453799890.jpg","yes","0");
INSERT INTO user VALUES("47","Gemechu","Dube","gdube","1ef0a013ccfdf256e849b338b017dd33","gammedb@gmail.com","college_dean","","","male","+251923900047","bh","Ethiopia","2004-05-30","2024-05-30","2025-10-30","active","ADD.jpg","yes","0");
INSERT INTO user VALUES("48","alemu","Beyene","alemu","3e6c7d141e32189c917761138b026b74","alemubeyene99@gmail.com","college_dean","informatics_college","","male","0968764321","Hawassa","ethiopia","2004-04-25","2024-05-30","0000-00-00","active","20240417_101712.jpg","yes","0");
INSERT INTO user VALUES("50","lelisa","shashura","lelisa","a32cb4ae3ea444753831a06908d8a6da","lelisa.shashura@bhu.edu.et","hrm_manager","","","male","0969642103","bhu","oromia","0000-00-00","2024-05-30","2025-10-30","active","","yes","0");
INSERT INTO user VALUES("51","muleta","nagessa","muleta","c57e32160308c9e30e87426ca187ad4a","cpalelisa@gmail.com","department_head","informatics_college","software_engineering","male","0945454545","bhu","oromia","2004-05-30","2024-05-30","0000-00-00","active","","yes","0");
INSERT INTO user VALUES("52","Efrem","hirko","efrem","7327ecc588e5de1803027c0ae0e9969d","hirkoefrem@gmail.com","user","","","male","0945454545","bhu","oromia","0000-00-00","2024-05-30","0000-00-00","active","","yes","0");
INSERT INTO user VALUES("53","Amanuel","Adunya","amoo","abad9499443f818b1bf3e6141a5b70d1","amoadugna@gmail.com","user","","","male","0945454545","bhu","oromia","0000-00-00","2024-05-30","0000-00-00","active","","no","0");
INSERT INTO user VALUES("54","barie","wakjira","barie","0ac9b0c1fb52de261e09861f9448cffa","wakjirabarie@gmail.com","user","","","male","0945454545","bhu","oromia","0000-00-00","2024-05-30","0000-00-00","active","","no","0");

