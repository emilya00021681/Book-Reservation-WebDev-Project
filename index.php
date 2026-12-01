<?php
//not AI enhanced yet
?>

<!DOCTYPE html> <!--tell browser we're using HTML-->

<head> <!--info. about webpage-->

    <title>TUD Bookshelf | Home</title> <!--tabname-->
    <link rel="stylesheet" href="style.css"> <!--CSS style sheet for all my php files-->

</head>

<body>
    <header> <!--define top section of webpage-->

        <div class="logo">
            <h1>TUD BOOKSHELF</h1>
        </div>

        <nav> <!--contains navigation links-->
            <a href = "index.php">Home</a>
            <a href = "login.php">Login</a>
            <a href = "registration.php">Register</a>
        </nav>

    </header>

<main>
    <section class="hero"> <!--main introductory section of homepage-->

        <div class="hero-content">

            <p class="subtitle">WELCOME TO TUD BOOKSHELF</p>
            <h2>Discover your next read.</h2>

            <p>Discover new books, reserve your favourites, explore study material.</p>

        </div>
    </section>

    <section class="account-options">

         <h2>Get started</h2>

         <div class="account-container">

             <a href="login.php" class="account-card login-card">
                <h3>Login</h3>
                <p>Welcome back !</p>
             </a>

            <a href="registration.php" class="account-card register-card">
                <h3>Register</h3>
                <p>Create an account.</p>
            </a>

        </div>

    </section>


    <section class="about">

        <h2>A library at your side</h2>
        <p>
            TUD Bookshelf makes discovering and exploring fact and fiction simple.
            Simply login or register to browse our collection and keep track of your
            reservations.
        </p>
    
    </section>

</main>

<footer>

    <h3>TUD BOOKSHELF.</h3>

    <p>Enhance your mind in your university library.</p>

</footer>

</body
</html