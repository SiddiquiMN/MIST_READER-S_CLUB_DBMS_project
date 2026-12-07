-- MIST Reader's Club SQLite Schema & Seed Data
-- Migrated from Oracle 11g scripts in Backend Docs/Final SQL Files/

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS Student (
    Std_Name TEXT NOT NULL,
    Std_ID TEXT PRIMARY KEY,
    Std_Department TEXT,
    Std_Level INTEGER,
    Std_Phone TEXT
);

CREATE TABLE IF NOT EXISTS Member (
    Std_ID TEXT PRIMARY KEY,
    Mem_DOB TEXT,
    Mem_Gender TEXT,
    Mem_Email TEXT,
    Mem_Username TEXT UNIQUE NOT NULL,
    Mem_Password TEXT NOT NULL,
    FOREIGN KEY (Std_ID) REFERENCES Student(Std_ID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Panel_Member (
    Std_ID TEXT,
    PMem_Password TEXT,
    PMem_Username TEXT,
    PMem_Year INTEGER,
    PMem_Designation TEXT,
    FOREIGN KEY (Std_ID) REFERENCES Student(Std_ID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Volunteer (
    Std_ID TEXT,
    V_Event_Duty TEXT,
    FOREIGN KEY (Std_ID) REFERENCES Student(Std_ID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Event (
    Event_ID INTEGER PRIMARY KEY,
    Event_Name TEXT NOT NULL,
    Event_Date TEXT
);

CREATE TABLE IF NOT EXISTS Fest_Volunteer (
    Event_ID INTEGER,
    Std_ID TEXT,
    FOREIGN KEY (Event_ID) REFERENCES Event(Event_ID) ON DELETE CASCADE,
    FOREIGN KEY (Std_ID) REFERENCES Student(Std_ID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Event_Manage (
    Event_ID INTEGER,
    Std_ID TEXT,
    FOREIGN KEY (Event_ID) REFERENCES Event(Event_ID) ON DELETE CASCADE,
    FOREIGN KEY (Std_ID) REFERENCES Student(Std_ID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Participant (
    P_Name TEXT NOT NULL,
    P_ID TEXT PRIMARY KEY,
    P_Department TEXT,
    P_Univeristy TEXT,
    P_Level INTEGER,
    P_Phone TEXT,
    P_Image BLOB,
    P_University_Image BLOB
);

CREATE TABLE IF NOT EXISTS Event_Participant (
    Event_ID INTEGER,
    Std_ID TEXT,
    Participated_Segment TEXT,
    Position INTEGER,
    FOREIGN KEY (Event_ID) REFERENCES Event(Event_ID) ON DELETE CASCADE,
    FOREIGN KEY (Std_ID) REFERENCES Participant(P_ID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Segment_Name (
    Event_ID INTEGER,
    Segment TEXT,
    FOREIGN KEY (Event_ID) REFERENCES Event(Event_ID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Books (
    Isbn_no TEXT PRIMARY KEY,
    Std_ID TEXT,
    Title TEXT NOT NULL,
    Publisher TEXT,
    Genre TEXT,
    Book_Edition TEXT,
    Donated_by TEXT,
    Issue_date TEXT,
    Return_date TEXT,
    FOREIGN KEY (Std_ID) REFERENCES Student(Std_ID) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS Author_Name (
    Isbn_no TEXT,
    Author_name TEXT,
    FOREIGN KEY (Isbn_no) REFERENCES Books(Isbn_no) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Expenditure (
    Entry_Number INTEGER PRIMARY KEY AUTOINCREMENT,
    Entry_Amount REAL NOT NULL,
    Entry_Date INTEGER,
    Entry_Month TEXT,
    Entry_Year INTEGER
);

CREATE TABLE IF NOT EXISTS Event_Expense (
    Entry_Number INTEGER PRIMARY KEY,
    Event_ID INTEGER,
    Type TEXT,
    Sponsor_Name TEXT,
    FOREIGN KEY (Event_ID) REFERENCES Event(Event_ID) ON DELETE CASCADE,
    FOREIGN KEY (Entry_Number) REFERENCES Expenditure(Entry_Number) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Books_Purchased (
    Entry_Number INTEGER,
    Books_Quantity INTEGER,
    FOREIGN KEY (Entry_Number) REFERENCES Expenditure(Entry_Number) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Others (
    Entry_Number INTEGER,
    Category TEXT,
    FOREIGN KEY (Entry_Number) REFERENCES Expenditure(Entry_Number) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS Budget (
    Month TEXT,
    Year INTEGER,
    Total_spent REAL,
    Present_amount REAL,
    PRIMARY KEY (Month, Year)
);

CREATE TABLE IF NOT EXISTS Fund (
    Fund_ID INTEGER PRIMARY KEY AUTOINCREMENT,
    Amount REAL NOT NULL,
    Source TEXT NOT NULL,
    Transaction_Date TEXT
);

CREATE TABLE IF NOT EXISTS ISSUE_DEMAND (
    Std_ID TEXT,
    Std_Name TEXT,
    Std_Department TEXT,
    Std_Level INTEGER,
    Isbn_no TEXT,
    Book_Title TEXT,
    PRIMARY KEY (Std_ID, Isbn_no),
    FOREIGN KEY (Isbn_no) REFERENCES Books(Isbn_no) ON DELETE CASCADE,
    FOREIGN KEY (Std_ID) REFERENCES Student(Std_ID) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS AdminInfo (
    a_username TEXT PRIMARY KEY,
    a_password TEXT NOT NULL
);

CREATE VIEW IF NOT EXISTS Available_Books AS
SELECT Isbn_no AS ISBN_NO, Title, Publisher AS PUBLISHER, Book_Edition AS BOOK_EDITION, Genre AS GENRE
FROM Books
WHERE Std_ID IS NULL;

CREATE VIEW IF NOT EXISTS Sum_Expense AS
SELECT COALESCE(SUM(Entry_Amount), 0) AS "Sum Expense"
FROM Expenditure;

CREATE VIEW IF NOT EXISTS Sum_Fund AS
SELECT COALESCE(SUM(Amount), 0) AS "Sum Fund"
FROM Fund;

-- Seed Admin Accounts
INSERT OR IGNORE INTO AdminInfo (a_username, a_password) VALUES
('Sowmik21', '1234'),
('Maliha25', 'Maliha25'),
('Bijoya09', 'Bijoya09'),
('Sajid31', 'Sajid31');

-- Seed Students
INSERT OR IGNORE INTO Student (Std_Name, Std_ID, Std_Department, Std_Level, Std_Phone) VALUES
('Maliha Zerin', '202014025', 'CSE', 3, '01677309435'),
('Tahsin Tahiyat', '202132033', 'Civil', 2, '01334456789'),
('Maria Tabassum', '202115015', 'Aero', 2, '01687308435'),
('Samiul Hasan', '202015060', 'Aero', 3, '01681118435'),
('Nashita Noor', '202032013', 'Civil', 3, '01798308435'),
('Tatheera Sultana', '201916044', 'NSE', 4, '01787308111'),
('Ilma Binte Maksud', '202116008', 'NSE', 1, '01886668435'),
('Alif Khan', '201918021', 'IPE', 4, '01734308435'),
('Safwan Sadi', '202019012', 'EECE', 3, '01789084351'),
('Sheraf Saheel', '202119030', 'EECE', 2, '01687409435'),
('Mollika', '202014001', 'CSE', 3, '01711398252'),
('Afsana', '202014002', 'ME', 3, '01711148245'),
('Ifadul', '201914008', 'Archi', 4, '01711398289'),
('Tarikul', '201914005', 'NAME', 4, '01711398843'),
('Muskan', '202114010', 'EWCE', 2, '01313398843'),
('Fahad', '202114003', 'NAME', 2, '01711398440'),
('Tasfia', '202014006', 'EECE', 3, '01711398564'),
('Farzana', '202214007', 'BME', 1, '01711398985'),
('Arish', '202214009', 'IPE', 1, '01811390987'),
('Nawsheen', '201914004', 'CSE', 4, '01717658843'),
('Binti', '201914011', 'NAME', 4, '01711398253'),
('Mabia', '202214044', 'CE', 1, '01714498843'),
('Nurzahan', '202014034', 'NAME', 3, '01711248809');

-- Seed Members
INSERT OR IGNORE INTO Member (Std_ID, Mem_DOB, Mem_Gender, Mem_Email, Mem_Username, Mem_Password) VALUES
('202132033', '2000-06-13', 'Female', 'Tahsin-Tahiyat@gmail.com', 'Tahsin1', 'TahsinCivil'),
('202115015', '2000-07-14', 'Female', 'Maria-Tabassum@gmail.com', 'Maria1', 'MariaAero'),
('202015060', '2000-08-15', 'Male', 'Samiul-Hasan@gmail.com', 'Samiul1', 'SamiulAero'),
('202032013', '2000-09-16', 'Female', 'Nashita-Noor@gmail.com', 'Nashita1', 'NashitaCivil'),
('201916044', '2000-10-17', 'Female', 'Tatheera-Sultana@gmail.com', 'Tatheera1', 'TathheraNSE'),
('202116008', '2000-11-18', 'Female', 'Ilma-Binte@gmail.com', 'Ilma1', 'IlmaNSE'),
('201918021', '2000-12-19', 'Male', 'Alif-Khan@gmail.com', 'Alif1', 'AlifIPE'),
('202019012', '2000-01-20', 'Male', 'Safwan-Sadi@gmail.com', 'Safwan1', 'SafwanEECE'),
('202119030', '2000-02-21', 'Male', 'Sheraf-Saheel@gmail.com', 'Sheraf1', 'SherafEECE'),
('202014001', '2000-12-23', 'Female', 'mollika@gmail.com', 'Molli', 'molli_01'),
('202014002', '2001-02-28', 'Female', 'afsana@gmail.com', 'Afsa', 'afsa_02'),
('201914008', '1999-01-13', 'Male', 'ifadul@gmail.com', 'Ifad', 'ifad_08'),
('201914005', '1999-03-30', 'Male', 'tarikul@gmail.com', 'Trik', 'tarik_05'),
('202114010', '1999-11-19', 'Female', 'muskan@gmail.com', 'Muskan', 'muskan_10'),
('202114003', '1999-04-06', 'Male', 'fahad@gmail.com', 'Fahad', 'fahad_03'),
('202014006', '1999-06-08', 'Female', 'tasfia@gmail.com', 'Tasfia', 'tasfia_06'),
('202214007', '1999-12-22', 'Female', 'farzana@gmail.com', 'Farzana', 'farzana_07'),
('202214009', '1999-05-05', 'Male', 'arish@gmail.com', 'Arish', 'arish_09'),
('201914004', '1999-08-27', 'Female', 'nawsheen@gmail.com', 'Nawsheen', 'nawsheen_04'),
('201914011', '1999-10-15', 'Female', 'binti@gmail.com', 'Binti', 'binti_11'),
('202214044', '1999-09-04', 'Female', 'mabia@gmail.com', 'Mabia', 'mabia_44'),
('202014034', '1999-03-28', 'Female', 'nurzahan@gmail.com', 'Nurzahan', 'nurzahan_34');

-- Seed Panel Members
INSERT OR IGNORE INTO Panel_Member (Std_ID, PMem_Password, PMem_Username, PMem_Year, PMem_Designation) VALUES
('202014001', '01molli', 'Molli_Mollika', 2020, 'Vice president'),
('202014002', '01afsana', 'Afsa_Afsana', 2021, 'President'),
('201914008', '01ifad', 'Ifad_Ifadul', 2019, 'Secretary');

-- Seed Events
INSERT OR IGNORE INTO Event (Event_ID, Event_Name, Event_Date) VALUES
(202201, 'Inaugration Ceremony', '2022-04-02'),
(202202, 'Book Reading Competition', '2022-06-02'),
(202203, 'Intra Department Quiz Competition-2022', '2022-07-03');

INSERT OR IGNORE INTO Segment_Name (Event_ID, Segment) VALUES
(202201, 'Quiz'),
(202202, 'Bangla Book Quiz'),
(202202, 'English Book Quiz'),
(202203, 'General Literature Quiz');

-- Seed Books
INSERT OR IGNORE INTO Books (Isbn_no, Std_ID, Title, Publisher, Genre, Book_Edition, Donated_by, Issue_date, Return_date) VALUES
('5', NULL, 'Step Away From The Screen', 'Sajid Hossain', 'Life Lesson', '2nd', 'Readers Club', NULL, NULL),
('3', NULL, 'Kayanath', 'Easin Arafat', 'HUM', '3rd', 'Rayhan Ferdous Faisal', NULL, NULL),
('4', NULL, 'Mazdoor', 'Khaled Hasan', 'HUM', '3rd', 'Rayhan Ferdous Faisal', NULL, NULL),
('6', NULL, 'Captain Nash', 'Captain Nash', 'HUM', '3rd', 'Rayhan Ferdous Faisal', NULL, NULL),
('13435', '202014025', 'Captain', 'Captain Nash', 'HUM', '3rd', 'Rayhan Ferdous Faisal', '2022-06-01', '2022-07-01'),
('12345678', '202132033', 'Thousand Splendid Suns', 'Riverhead Books', 'Fiction', '1st', 'Club Purchase', '2022-05-18', '2022-06-18'),
('13345678', '202115015', 'The Sun Down Motel', 'Berkley', 'Mystery Thriller', '1st', 'Club Purchase', '2022-05-15', '2022-06-15'),
('13245678', '201918021', 'The Night Swim', 'St. Martins Press', 'Mystery Thriller', '1st', 'Club Purchase', '2022-05-05', '2022-06-05'),
('13246578', '202119030', 'The Notebook', 'Warner Books', 'Romantic', '2nd', 'Club Purchase', '2022-05-03', '2022-06-03'),
('13246587', '202116008', 'Lolita', 'Olympia Press', 'Classic', '1st', 'Club Purchase', '2022-05-03', '2022-06-03');

INSERT OR IGNORE INTO Author_Name (Isbn_no, Author_name) VALUES
('3', 'Easin Arafat'),
('3', 'Khaled Hasan Irfan'),
('3', 'Captain Nash'),
('5', 'Sajid Hossain'),
('4', 'Khaled Hasan'),
('6', 'Captain Nash'),
('12345678', 'Khaled Hosseini'),
('13345678', 'Simone St. James'),
('13245678', 'Megan Goldin'),
('13246578', 'Nicholas Sparks'),
('13246587', 'Vladimir Nabokov');

-- Seed one initial issue demand so admin queue has live sample data
INSERT OR IGNORE INTO ISSUE_DEMAND (Std_ID, Std_Name, Std_Department, Std_Level, Isbn_no, Book_Title) VALUES
('202015060', 'Samiul Hasan', 'Aero', 3, '5', 'Step Away From The Screen');

-- Seed Participants & Event Participants
INSERT OR IGNORE INTO Participant (P_Name, P_ID, P_Department, P_Univeristy, P_Level, P_Phone) VALUES
('Tarikul', '201914005', 'NAME', 'MIST', 4, '01711398843'),
('Tasfia', '202014006', 'EECE', 'MIST', 3, '01711398564'),
('Samiul Hasan', '202015060', 'Aero', 'MIST', 3, '01681118435');

INSERT OR IGNORE INTO Event_Participant (Event_ID, Std_ID, Participated_Segment, Position) VALUES
(202201, '201914005', 'Quiz', 1),
(202202, '202014006', 'Bangla Book Quiz', 1),
(202202, '202015060', 'English Book Quiz', 1);

-- Seed Volunteers
INSERT OR IGNORE INTO Volunteer (Std_ID, V_Event_Duty) VALUES
('202014001', 'Decoration'),
('202014002', 'Decoration'),
('201916044', 'Logistics'),
('202132033', 'Event Management'),
('202114003', 'Logistics');

INSERT OR IGNORE INTO Fest_Volunteer (Std_ID, Event_ID) VALUES
('202014001', 202201),
('202014002', 202201),
('201916044', 202202),
('202132033', 202202),
('202132033', 202203);

INSERT OR IGNORE INTO Event_Manage (Std_ID, Event_ID) VALUES
('202014001', 202201),
('202014002', 202202),
('201914008', 202203);

-- Seed Expenditure & Subtables
INSERT OR IGNORE INTO Expenditure (Entry_Number, Entry_Amount, Entry_Date, Entry_Month, Entry_Year) VALUES
(202203001, 6000, 1, 'January', 2022),
(202203002, 5000, 1, 'January', 2022),
(202203003, 8000, 1, 'June', 2022),
(202203004, 10000, 1, 'June', 2022),
(202203006, 2500, 1, 'January', 2022),
(202203008, 1200, 2, 'July', 2022);

INSERT OR IGNORE INTO Event_Expense (Entry_Number, Event_ID, Type, Sponsor_Name) VALUES
(202203001, 202202, 'Decoration', 'MIST'),
(202203002, 202202, 'Logistics', 'MIST Fund'),
(202203003, 202201, 'Books', 'Readers Club'),
(202203004, 202203, 'Prizes', 'Dhaka Bookstore');

INSERT OR IGNORE INTO Books_Purchased (Entry_Number, Books_Quantity) VALUES
(202203006, 200);

INSERT OR IGNORE INTO Others (Entry_Number, Category) VALUES
(202203008, 'Shelf Maintenance');

-- Seed Budget
INSERT OR IGNORE INTO Budget (Month, Year, Total_spent, Present_amount) VALUES
('JAN', 2022, 1300, 1000),
('Feb', 2022, 600, 400),
('Mar', 2022, 300, 100);

-- Seed Fund
INSERT OR IGNORE INTO Fund (Fund_ID, Amount, Source, Transaction_Date) VALUES
(1000, 25000, 'MIST Annual Grant', '2022-01-10'),
(1001, 12000, 'Book Fair Sponsorship', '2022-05-15'),
(1002, 8500, 'Member Registration Fees', '2022-06-08'),
(1003, 5000, 'Alumni Donation', '2022-07-01');
