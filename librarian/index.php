<?php
session_start();

include('header.php');
include('navbar.php');
?>

<div class="container">

    <div class="margin-top">

        <div class="row">

            <div class="span12">

                <center>
                    <img src="../LMS/uiu_logo.png"
                         style="width:700px;max-width:100%;margin-bottom:25px;">
                </center>

                <div class="login">

                    <div class="log_txt">
                        <h3 style="color:#F58220;">Librarian Login</h3>
                        <p>Please enter your username and password.</p>
                    </div>

                    <?php
                    if(isset($_POST['submit'])){

                        $username = mysqli_real_escape_string($conn,$_POST['username']);
                        $password = mysqli_real_escape_string($conn,$_POST['password']);

                        $query = "SELECT * FROM users
                                  WHERE username='$username'
                                  AND password='$password'";

                        $result = mysqli_query($conn,$query);

                        if(mysqli_num_rows($result)>0){

                            $row = mysqli_fetch_assoc($result);

                            $_SESSION['id'] = $row['user_id'];

                            echo "<script>
                                    window.location='dashboard.php';
                                  </script>";
                            exit();

                        }else{

                            echo "<div class='alert alert-danger'>
                                    Invalid Username or Password.
                                  </div>";
                        }
                    }
                    ?>

                    <form class="form-horizontal" method="POST">

                        <div class="control-group">
                            <label class="control-label">
                                Username
                            </label>

                            <div class="controls">
                                <input type="text"
                                       name="username"
                                       placeholder="Username"
                                       required>
                            </div>
                        </div>

                        <div class="control-group">
                            <label class="control-label">
                                Password
                            </label>

                            <div class="controls">
                                <input type="password"
                                       name="password"
                                       placeholder="Password"
                                       required>
                            </div>
                        </div>

                        <div class="control-group">
                            <div class="controls">
                                <button type="submit"
                                        name="submit"
                                        class="btn btn-warning btn-large">
                                    Login
                                </button>
                            </div>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include('footer.php'); ?>