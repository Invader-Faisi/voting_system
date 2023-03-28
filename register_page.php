<?php
session_start();
if (isset($_SESSION['admin'])) {
    header('location: admin/home.php');
}

if (isset($_SESSION['voter'])) {
    header('location: home.php');
}
?>
<?php include 'includes/header.php'; ?>

<body class="hold-transition">
    <style>
        * {
            margin: 0px;
            padding: 0px;
        }

        html {
            height: 100%;
        }

        body {
            background-image: url("includes/voting.jpg") !important;
            position: relative;
            height: 100%;
            width: 100%;
            /* background-size: 100vw 100vh; */
            /* Center and scale the image nicely */
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        img {
            height: 100vh;
        }

        .main {
            color: black;
            position: absolute;
            right: 0px;
            display: flex;
            height: 100vh;
            width: 50vw;
            justify-content: center;
            align-items: center;
        }
    </style>
    <main class="main">
        <div>
            <h3>
            <!-- WBOVS stands for Web Based Online Voting System -->
                <h3>Web Based Online Voting System</h3>
            </h3>
            <hr>

            <h2 class="text-center">Registration</h2>
            <form method="POST" action="register.php" enctype="multipart/form-data" class="d-flex justify-content-center flex-column">
                <div>
                    <label for="firstname" class="form-label h5">Firstname</label>
                    <input type="text" class="form-control" name="firstname" placeholder="Firstname" required>
                </div>
                <div>
                    <label for="lastname" class="form-label h5">Lastname</label>
                    <input type="text" class="form-control" name="lastname" placeholder="Lastname" required>
                </div>
                <div>
                    <label for="password" class="form-label h5">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                </div>
                <div>
                    <label for="cpass" class="form-label h5">Confirm Password</label>
                    <input type="password" class="form-control" name="cpass" placeholder="Confirm Password" required>
                </div>
                <div id="upload" style="width: 30%">
                    <label for="photo" class="form-label h-5">Upload image: </label>
                    <input type="file" class="form-control-file" id="photo" name="photo">
                </div><br>
                <button class="btn btn-primary mt-2" type="submit" name="register">Register</button><br />
                <h5>Already user? <a href="index.php">Login here</a></h5>
            </form>
        </div>
    </main>
    <?php
    if (isset($_SESSION['error'])) {
        echo "
  				<div class='callout callout-danger text-center mt20'>
			  		<p>" . $_SESSION['error'] . "</p> 
			  	</div>
  			";
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
        echo "
  				<div class='callout callout-info text-center mt20'>
			  		<p>" . $_SESSION['success'] . "</p> 
			  	</div>
  			";
        unset($_SESSION['success']);
    }
    ?>
    <!-- </div> -->

    <?php include 'includes/voters_modal.php'; ?>

    <?php include 'includes/scripts.php' ?>
</body>