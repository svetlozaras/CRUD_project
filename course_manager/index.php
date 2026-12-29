<?php include "header.php"; ?>

<!-- HERO SECTION -->

<section class="hero">

    <div class="container hero-layout">

        <div class="hero-content">

            <span class="hero-label">
                ✦ HELLO, WELCOME!
            </span>

            <h1>
                Your courses,<br>
                <span>fully organized.</span>
            </h1>

            <p>
                Welcome to Course Manager!
                Your friendly space for organizing,
                exploring, and managing educational
                courses with ease.
            </p>

            <div class="hero-buttons">

                <?php if (isLoggedIn()): ?>

                    <a href="courses.php"
                       class="btn btn-primary">
                        Explore Courses →
                    </a>

                <?php else: ?>

                    <a href="register.php"
                       class="btn btn-primary">
                        Get Started →
                    </a>

                    <a href="login.php"
                       class="btn btn-outline">
                        Login
                    </a>

                <?php endif; ?>

            </div>

        </div>

        <div class="hero-visual">

            <img
                src="images/hero.jpg"
                alt="CourseManager educational workspace"
                class="hero-photo"
            >

        </div>

    </div>

</section>


<!-- FEATURES SECTION -->

<section class="features">

    <div class="container">

        <div class="section-heading">

            <span class="section-label">
                ✦ WHAT WE OFFER
            </span>

            <h2 class="section-title">
                Everything you need,<br>
                all in one place.
            </h2>

        </div>

        <div class="card-grid">

            <div class="card">

                <div class="card-icon">📚</div>

                <h3>Explore Courses</h3>

                <p>
                    Keep your educational courses
                    organized and easily accessible
                    in one convenient place.
                </p>

            </div>

            <div class="card">

                <div class="card-icon">✏️</div>

                <h3>Manage with Ease</h3>

                <p>
                    Add new courses, update existing
                    information, and remove records
                    whenever necessary.
                </p>

            </div>

            <div class="card">

                <div class="card-icon">🔒</div>

                <h3>Your Account</h3>

                <p>
                    Create an account and access
                    the course management area
                    through secure authentication.
                </p>

            </div>

            <div class="card">

                <div class="card-icon">💌</div>

                <h3>Stay Connected</h3>

                <p>
                    Have a question or suggestion?
                    Visit our contact page and
                    leave us a message.
                </p>

            </div>

        </div>

    </div>

</section>

<?php include "footer.php"; ?>