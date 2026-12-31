<!DOCTYPE html>
<html>
<head>
    <title>AI & Web Development Seminar</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>BANGALORE INSTITUTE OF TECHNOLOGY</h1>

    <p>Department of Computer Science and Engineering</p>

    <h2>AI & Web Development Seminar</h2>

    <p>Registration Form</p>

    <form id="registrationForm" method="post" action="submit.php">

        <label for="name">Full Name:</label>
        <input type="text" id="name" name="name"
        placeholder="Enter your name" required>

        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email"
        placeholder="Enter your email" required>

        <label for="usn">USN / College ID:</label>
        <input type="text" id="usn" name="usn"
        placeholder="Enter your USN" required>

        <label for="department">Department:</label>
        <select id="department" name="department" required>
            <option value="">Select Department</option>
            <option>CSE</option>
            <option>ISE</option>
            <option>ECE</option>
            <option>EEE</option>
            <option>Mechanical</option>
            <option>Civil</option>
            <option>Other</option>
        </select>

        <label for="year">Year of Study:</label>
        <select id="year" name="year" required>
            <option value="">Select Year</option>
            <option>1st Year</option>
            <option>2nd Year</option>
            <option>3rd Year</option>
            <option>4th Year</option>
        </select>

        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Prefer not to say</option>
        </select>

        <label>Area of Interest:</label>

        <div class="interest">
            <input type="checkbox" name="interest[]"
            value="Artificial Intelligence">
            Artificial Intelligence
            <br>

            <input type="checkbox" name="interest[]"
            value="Web Development">
            Web Development
            <br>

            <input type="checkbox" name="interest[]"
            value="Both">
            Both
        </div>

        <br>

        <button type="submit">Register Now</button>

        <p id="message"></p>
        <div id="resultCard" class="receipt hidden"></div>

    </form>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>
