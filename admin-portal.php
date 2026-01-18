<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>PLMUN Admin Portal: Login</title>
	<!-- ICONS -->
	<link rel="shortcut icon" href="./img/logo.jpg" type="image/x-icon">
	<link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />

	<!-- CSS -->
	<link rel="stylesheet" href="./css/style.css">
	<link rel="stylesheet" href="./css/login.css">
</head>
<body class="body">
	<header class="header">
		<a href="#"><img src="./img/plmun-logo-1.png" alt="plmun logo"></a>
		<a href="./index.php" class="admin-btn">Alumni Portal</a>
	</header>
	
	<main class="login-container">
		<div class="title">
			<i class="ri-admin-line"></i>
			<div class="title-text">
				<h2>PLMun Admin Portal</h2>
				<h6>Fill out the Form to Login</h6>
			</div>
		</div>

        <form action="./admin-config/admin-login.php" method="POST">
			<div class="admin-access">
				<label for="role">Role Access</label><br>
				<select id="role" name="role" id="role" required>
					<option value="">-- Select Role --</option>
					<option value="Dean">Dean</option>
					<option value="Program Head">Program Head</option>
					<option value="Registrar">Registrar</option>
				</select>
			</div>

            <div class="input-group">
                <label for="username">Username</label>
				<div class="div"><i class="ri-user-fill"></i><input type="text" id="username" name="username" required></div>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
				<div class="div"><i class="ri-key-2-fill"></i><input type="password" id="password" name="password" required></div>
            </div>

			<div class="btn-div">
            	<button type="submit" class="login-btn">Signin</button>
			</div>
        </form>
	</main>
</body>
</html>