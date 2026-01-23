### **🏥 Hospital Management System (PHP + MySQL | XAMPP)**



A Hospital Management System built using PHP, HTML, CSS, JavaScript, and MySQL, designed to run locally on a XAMPP server.

This project allows administrators and staff to manage patients, doctors, appointments, billing, rooms, staff, and prescriptions through a web-based interface.

This project is suitable for college mini-projects, PHP learning, and database-backed web applications.



### **📂 Project Preview**

<img width="556" height="297" alt="image" src="https://github.com/user-attachments/assets/02b3fd73-c9d4-4ef6-bc75-ae0114fd22c7" />

 
<img width="623" height="331" alt="image" src="https://github.com/user-attachments/assets/53f46831-0665-4828-8fee-ee6f306bf6d6" />


<img width="623" height="331" alt="image" src="https://github.com/user-attachments/assets/06e1e074-d1a1-4a5f-b97c-d89f996d67b2" />


### **✨ Features**



•	Admin login system

•	Patient registration and management

•	Doctor management

•	Appointment booking and viewing

•	Patient portal

•	Billing and prescription management

•	Room and staff management

•	MySQL database integration

•	Runs locally using XAMPP



### **🧰 Tech Stack**



Frontend: HTML5

Backend: PHP

Database: MySQL

Server: Apache (XAMPP)



### **💻 Environment**



Developed and tested on:

XAMPP (Apache + PHP + MySQL)

Works on Windows / Linux / macOS



### **✅ Prerequisites**



XAMPP installed:

https://www.apachefriends.org/



Apache and MySQL running

Web browser (Chrome / Firefox)



#### **🚀 Installation (XAMPP)**



1️⃣ Download or Clone Repository

git clone https://github.com/your-username/Hospital-Management-System.git

Or download ZIP and extract.



2️⃣ Move Project to XAMPP

Place the project folder inside:

C:\\xampp\\htdocs\\hms\\

Example:

C:\\xampp\\htdocs\\hms\\file\_name.php



3️⃣ Start XAMPP



Open XAMPP Control Panel and start:

✅ Apache

✅ MySQL

For refrence:

 <img width="625" height="383" alt="image" src="https://github.com/user-attachments/assets/3a21b7c4-fd85-4769-b92a-c8ccc557c3c8" />



### **🗄️ Database Setup**



1️⃣ Open phpMyAdmin

http://localhost/phpmyadmin

<img width="623" height="334" alt="image" src="https://github.com/user-attachments/assets/ea041e7c-0b6c-4526-900f-7f1b149d8669" />


2️⃣ Create Database

Create a database named:

hospital\_db



#### **⚙️ Configuration**



Edit config.php:

<?php

$host = "localhost";

$user = "root";

$password = "";

$database = "hospital\_db";



$conn = mysqli\_connect($host, $user, $password, $database);

if (!$conn) {

&nbsp;   die("Database connection failed: " . mysqli\_connect\_error());

}

?>



#### **🔹 Default XAMPP credentials:**



Username: root

Password: (empty)



#### **▶️ Usage**



1\. Open browser

2\. Go to:

http://localhost/Hospital-Management-System/

3\. Login from login.html

4\. Access dashboard and manage hospital data



### **📁 Folder \& File Structure**





Hospital-Management-System/

│

├── index.html               → Landing page

├── login.html               → Login page

├── dashboard.html           → Admin dashboard

│

├── config.php               → Database connection

│

├── appointments.php         → View appointments

├── book\_appointment.php     → Book appointments

├── patients.php             → Patient list

├── register\_patient.php     → Register new patient

├── view\_patient.php         → View patient details

├── view\_patient\_tab.php     → Patient tab view

│

├── doctors.php              → Doctor management

├── staff.php                → Staff management

├── rooms.php                → Room management

│

├── billing.php              → Billing system

├── prescription.php         → Prescriptions

├── patient\_portal.php       → Patient portal

│

├── favicon.png              → Site icon

├── mini\_project\_sql\_\*.sql   → Database file

└── README.md



### **🔐 Security Notes**



Change default credentials after setup

Use input validation to prevent SQL Injection

Do not expose config.php publicly

This project is not production-ready



#### **🛠️ Troubleshooting**



❌ Apache / MySQL not starting

Check port conflicts (80 / 3306)

Run XAMPP as Administrator



❌ Database connection error

Verify DB name and credentials

Ensure MySQL service is running (use XAMPP login credentials for sql)

For refrence:


<img width="625" height="318" alt="image" src="https://github.com/user-attachments/assets/4a776999-dea8-4a20-92c1-8316e12fd162" />



❌ Blank page

Enable error reporting:

ini\_set('display\_errors', 1);

error\_reporting(E\_ALL);



### **🔮 Future Enhancements**



•	Role-based login (Admin / Doctor / Patient)

•	Password hashing

•	Responsive UI (Bootstrap)

•	Email notifications

•	REST API support





