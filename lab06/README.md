# Lab 6

## Part 2 Log
### Tool used: phpmyadmin
1. Adding address fields to students
```sql
ALTER TABLE students
ADD COLUMN street VARCHAR(255),
ADD COLUMN city VARCHAR(255),
ADD COLUMN state VARCHAR(2),
ADD COLUMN zip INT(5);
```
2. Adding section and year fields to courses
```sql
ALTER TABLE courses
ADD COLUMN section INT(2) NOT NULL,
ADD COLUMN year INT(4) NOT NULL;
```
3. Creating grades table
```sql
CREATE TABLE grades(
    id INT PRIMARY KEY AUTO_INCREMENT,
    crn INT,
    rin INT,
    FOREIGN KEY (crn) REFERENCES courses(crn),
    FOREIGN KEY (rin) REFERENCES students(rin),
    grade INT(3) NOT NULL
);
```
4. Inserting courses into table
```sql
INSERT INTO `courses`(`crn`, `prefix`, `number`, `title`, `section`, `year`) VALUES ('64737','ITWS','2110','Web Systems Development','3','2023');
INSERT INTO `courses`(`crn`, `prefix`, `number`, `title`, `section`, `year`) VALUES ('60008','BIOL','1010','Introduction to Biology','1','2023');
INSERT INTO `courses`(`crn`, `prefix`, `number`, `title`, `section`, `year`) VALUES ('62961','COMM','2660','Introduction to Graphic Design','1','2023');
INSERT INTO `courses`(`crn`, `prefix`, `number`, `title`, `section`, `year`) VALUES ('62129','CSCI','2200','Foundations of Computer Science','1','2023');
```
5. Inserting students into table
```sql
INSERT INTO `students`(`rin`, `rcsid`, `first_name`, `last_name`, `alias`, `phone`, `street`, `city`, `state`, `zip`) VALUES ('663456789','goldme5','Emily','Goldman','Emily','5555555','1999 Burdett Ave','Troy','NY', '12180');
INSERT INTO `students`(`rin`, `rcsid`, `first_name`, `last_name`, `alias`, `phone`, `street`, `city`, `state`, `zip`) VALUES ('667654321','myersm6','Morgan','Myers','Morgan','3333333','1999 Burdett Ave','Troy','NY', '12180');
INSERT INTO `students`(`rin`, `rcsid`, `first_name`, `last_name`, `alias`, `phone`, `street`, `city`, `state`, `zip`) VALUES ('661234567','faring','Giulianna','Farina','Giulianna','4444444','1999 Burdett Ave','Troy','NY', '12180');
INSERT INTO `students`(`rin`, `rcsid`, `first_name`, `last_name`, `alias`, `phone`, `street`, `city`, `state`, `zip`) VALUES ('669876543','ricee3','Elizabeth','Rice','Elizabeth','5555555','1999 Burdett Ave','Troy','NY', '12180');
INSERT INTO `students`(`rin`, `rcsid`, `first_name`, `last_name`, `alias`, `phone`, `street`, `city`, `state`, `zip`) VALUES ('661236789','feenet','Tara','Feeney','feenet','7777777','1999 Burdett Ave','Troy','NY', '12180');
```
6. Adding grades into table
```sql
INSERT INTO `grades`(`id`, `crn`, `rin`, `grade`) VALUES ('1','60008','667654321','90');
INSERT INTO `grades`(`id`, `crn`, `rin`, `grade`) VALUES ('2','60008','661234567','86');
INSERT INTO `grades`(`id`, `crn`, `rin`, `grade`) VALUES ('3','60008','663456789','97');
INSERT INTO `grades`(`id`, `crn`, `rin`, `grade`) VALUES ('4','64737','669876543','90');
INSERT INTO `grades`(`id`, `crn`, `rin`, `grade`) VALUES ('5','64737','661234567','95');
INSERT INTO `grades`(`id`, `crn`, `rin`, `grade`) VALUES ('6','64737','661234567','100');
INSERT INTO `grades`(`id`, `crn`, `rin`, `grade`) VALUES ('7','64737','663456789','99');
INSERT INTO `grades`(`id`, `crn`, `rin`, `grade`) VALUES ('8','64737','667654321','98');
INSERT INTO `grades`(`id`, `crn`, `rin`, `grade`) VALUES ('9','64737','669876543','96');
INSERT INTO `grades`(`id`, `crn`, `rin`, `grade`) VALUES ('10','64737','661234567','91');
INSERT INTO `grades`(`id`, `crn`, `rin`, `grade`) VALUES ('11','64737','661236789','89');
```
7. List students in lexographic order
```sql
SELECT * FROM `students`
ORDER BY rin, last_name, rcsid, first_name;
```
![Student ordering lexographically](readme_images/lexographic-order.png)
8. List students RIN, name and address if their grade in any course >90
```sql
SELECT DISTINCT s.rin, s.first_name, s.last_name, s.street, s.city, s.state, s.zip
FROM students s
JOIN grades g ON s.rin = g.rin
WHERE g.grade > 90;
```
![Students with good grades](readme_images/good_grades.png)
9. List out the average grade in each course.
```sql
SELECT c.title, AVG(g.grade) AS average_grade
FROM courses c
JOIN grades g ON c.crn = g.crn
GROUP BY c.title;
```
![Classes with good grades](readme_images/good_grades-classes.png)
10. List out the number of students in each course.
```sql
SELECT c.title, COUNT(DISTINCT g.rin) AS num_students
FROM courses c
JOIN grades g ON c.crn = g.crn
GROUP BY c.title;
```
![Number of students in classes](readme_images/students-in-class.png)

## Sources
SQL Tutorials: https://www.sqltutorial.org/
Foreign Key: https://www.w3schools.com/SQL/sql_ref_foreign_key.asp
=======
link - https://forum.freecodecamp.org/t/button-wont-center/29301/4
_helped with buttons not centering on page_
link - https://www.w3schools.com/cssref/css3_pr_box-shadow.php
_helped with some frontend creativity_

**_CREATIVITY_**

- cursor change (happy almost thanksgiving!)
- rpi logo
- site coloring
- scrollable navbar
- cool text decorations!
