<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>PLMUN Alumni Portal: Signup</title>
	<!-- ICONS -->
	<link rel="shortcut icon" href="./img/logo.jpg" type="image/x-icon">
	<link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet"/>

	<!-- CSS -->
	<link rel="stylesheet" href="./css/signup.css">

	<!-- JS -->
	<script src="./js/script.js" defer></script>
</head>
<body>
	<header class="header">
		<a href="./index.php"><img src="./img/plmun-logo-1.png" alt="plmun logo"></a>
	</header>

	<main class="signup-container">
		<form action="./config/register.php" method="POST" enctype="multipart/form-data">
			<h2>Alumni Registration</h2><hr><br><br>

			<?php if (!empty($success)): ?>
				<p class="success"><?= $success ?></p>
			<?php endif; ?>

			<label for="username">Username<span>*</span></label><br>
			<input type="text" name="username" id="username" required><br>

			<label for="email">Email<span>*</span></label><br>
			<input type="email" name="email" id="email" required><br>

			<label for="pass">Password<span>*</span></label><br>
			<input type="password" name="password" id="pass" required><br>

			<label for="c_pass">Confirm Password<span>*</span></label><br>
			<input type="password" name="confirm_password" id="c_pass" required><br><br><br>

			<label for="f_name">First Name<span>*</span></label><br>
			<input type="text" name="first_name" id="f_name" required><br>

			<label for="l_name">Last Name<span>*</span></label><br>
			<input type="text" name="last_name" id="l_name" required><br>

			<label for="suffix">Suffix</label><br>
			<input type="text" name="suffix" id="suffix" placeholder="e.g. Jr., II, III"><br>

			<label for="gender">Gender<span>*</span></label><br>
			<select name="gender" id="gender" required>
				<option value="">-- Select --</option>
				<option>Male</option>
				<option>Female</option>
			</select><br>

			<label for="bday">Date of Birth<span>*</span></label><br>
			<input type="date" name="bday" id="bday" required><br>

			<label for="civil_status">Civil Status<span>*</span></label><br>
			<select name="civil_status" id="civil_status" required>
			<option value="">-- Select Status --</option>
			<option value="Single">Single</option>
			<option value="Married">Married</option>
			<option value="Widowed">Widowed</option>
			<option value="Separated">Separated</option>
			</select><br>

			<label for="citizenship">Citizenship<span>*</span></label><br>
			<input type="text" name="citizenship" id="citizenship" required><br>

			<label for="city">State/City<span>*</span></label><br>
			<input type="text" name="city" id="city" required><br>

			<label for="c_num">Contact Number<span>*</span></label><br>
			<input type="text" name="contact" id="c_num" maxlength="11" required><br><br><br>

			<label for="stud_id">Student ID<span>*</span></label><br>
			<input type="text" name="student_id" id="stud_id" required><br>

			<!-- <label>Department</label>
			<input type="text" name="department" required> -->
			<label for="dept">Department<span>*</span></label><br>
			<select id="departments" name="departments" required>
				<option value="">-- Select Department --</option>
				<option value="CITCS">CITCS</option>
				<option value="CAS">CAS</option>
				<option value="CBA">CBA</option>
				<option value="CCJ">CCJ</option>
				<!-- Add more departments as needed -->
			</select><br>

			<!-- <label>Course</label>
			<input type="text" name="course" required> -->
			<label for="courses">Course<span>*</span></label><br>
			<select id="courses" name="courses" id="courses" required>
				<option value="">-- Select Course --</option>
				<!-- Courses will be populated based on the selected department -->
			</select><br>

			<label for="year_grad">Year Graduated<span>*</span></label><br>
			<input type="text" name="year_grad" id="year_grad" required><br>

			<label for="job_title">Job Title</label><br>
			<input type="text" name="job_title" id="job_title"><br>

			<label for="comp">Company</label><br>
			<input type="text" name="company" id="comp"><br>

			<label for="emp_status">Employment Status</label><br>
			<select name="employment_status" id="emp_status" required>
				<option value="Unemployed">Unemployed</option>
				<option value="Employed">Employed</option>
			</select><br>

			<label for="p_img">Profile Image</label><br>
			<input type="file" name="profile_image" id="p_img" accept="image/*"><br>

			<input type="submit" class="request-btn" value="Request"><br>
		</form>
		
		<hr><br>
		<div class="ps">
			<p>Already have an account? <a href="./index.php">Login now</a></p>
		</div>
	</main>
</body>
</html>