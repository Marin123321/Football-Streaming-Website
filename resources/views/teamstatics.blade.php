<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Team Statistics - FootBall</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/global.css" rel="stylesheet">
    <link href="css/index.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/font-awesome.min.css" />
    <link href="https://fonts.googleapis.com/css?family=Philosopher" rel="stylesheet">
    <link href="css/animate.css" rel="stylesheet" type="text/css" media="all">
    <script src="js/jquery-2.1.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>

    <style>
        /* Add this style to set a fixed width for images */
        #real-madrid-stats img,
        #barcelona-stats img,
        #man-united-stats img,
        #juventus-stats img,
        #liverpool-stats img {
            max-width: 200%; /* Ensures the image won't exceed its original size */
            height: auto; /* Maintains the aspect ratio of the image */
            width: 400px; /* Set the desired fixed width */
            display: block; /* Removes any extra spacing around the image */
            margin: 0 auto; /* Centers the image within its container */
        }
    </style>
</head>

<body>
    <section id="header_main" class="clearfix">
        <!-- Header content goes here (similar to the provided UI) -->
    </section>

    <section id="header" class="cd-secondary-nav">
        <div class="container">
            <div class="row">
                <nav class="navbar navbar-default">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle" data-toggle="collapse"
                            data-target="#dropdown-thumbnail-preview">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a class="navbar-brand" href="index.html"><span class="well_2">FOOT</span>BALL <span
                                class="well_1"><i class="fa fa-dribbble"></i></span></a>
                    </div>
                    <div class="collapse navbar-collapse" id="dropdown-thumbnail-preview">
                        <ul class="nav navbar-nav">
                            <li><a href="/home" class="hvr-underline-from-center">HOME</a></li>
                            <li><a href="/live" class="hvr-underline-from-center">LIVE</a></li>
                            <li><a href="/livescore" class="hvr-underline-from-center">LIVE SCORE</a></li>
                            <li><a href="/matches" class="hvr-underline-from-center">MATCHES</a></li>
                            <li><a href="/highlight" class="hvr-underline-from-center">HIGHLIGHT</a></li>
                            <li><a href="/subscription" class="hvr-underline-from-center">SUBSCRIPTION</a></li>
                            <li><a href="/profile" class="hvr-underline-from-center">PROFILE</a></li>
                            <li><a href="/transfer" class="hvr-underline-from-center">TRANSFER HISTORY</a></li>
                            <li><a href="/teamprofile" class="hvr-underline-from-center">TEAM PROFILE</a></li>
                            <li><a href="/teamstatistics" class="hvr-underline-from-center">TEAM STATISTICS</a></li>
                            <li><a href="/logout" class="hvr-underline-from-center">LOGOUT</a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </section>

    <section id="team-statistics">
        <div class="container">
            <div class="row">
                <div class="team_statistics text-center">
                    <h2>Team Statistics(Current Season) </h2>

                    <!-- Team Buttons -->
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary btn-lg" onclick="showTeamStats('real-madrid')">Real Madrid</button>
                        <button type="button" class="btn btn-primary btn-lg" onclick="showTeamStats('barcelona')">FC Barcelona</button>
                        <button type="button" class="btn btn-primary btn-lg" onclick="showTeamStats('man-united')">Manchester United</button>
                        <button type="button" class="btn btn-primary btn-lg" onclick="showTeamStats('juventus')">Juventus</button>
                        <button type="button" class="btn btn-primary btn-lg" onclick="showTeamStats('liverpool')">Liverpool</button>
                        <!-- Add more team buttons as needed -->
                    </div>

                    <!-- Team Statistics Sections -->
                    <div id="real-madrid-stats" style="display: none;">
                        <h3>Real Madrid Team Statistics</h3>
                        <p>Wins: 25</p>
                        <p>Draws: 10</p>
                        <p>Losses: 5</p>
                        <p>Goals For: 80</p>
                        <p>Goals Against: 30</p>
                        <img src="img/rm.jpg" alt="Real Madrid Formation">
                    </div>

                    <div id="barcelona-stats" style="display: none;">
                        <h3>FC Barcelona Team Statistics</h3>
                        <p>Wins: 23</p>
                        <p>Draws: 12</p>
                        <p>Losses: 5</p>
                        <p>Goals For: 75</p>
                        <p>Goals Against: 35</p>
                        <img src="img/fcb.jpg" alt="FC Barcelona Formation">
                    </div>

                    <div id="man-united-stats" style="display: none;">
                        <h3>Manchester United Team Statistics</h3>
                        <p>Wins: 20</p>
                        <p>Draws: 15</p>
                        <p>Losses: 7</p>
                        <p>Goals For: 60</p>
                        <p>Goals Against: 40</p>
                        <img src="img/mu.jpg" alt="Manchester United Formation">
                    </div>

                    <div id="juventus-stats" style="display: none;">
                        <h3>Juventus Team Statistics</h3>
                        <p>Wins: 22</p>
                        <p>Draws: 10</p>
                        <p>Losses: 8</p>
                        <p>Goals For: 70</p>
                        <p>Goals Against: 30</p>
                        <img src="img/ju.jpg" alt="Juventus Formation">
                    </div>

                    <div id="liverpool-stats" style="display: none;">
                        <h3>Liverpool Team Statistics</h3>
                        <p>Wins: 24</p>
                        <p>Draws: 8</p>
                        <p>Losses: 6</p>
                        <p>Goals For: 85</p>
                        <p>Goals Against: 25</p>
                        <img src="img/li.jpg" alt="Liverpool Formation">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="footer" class="clearfix">
        <!-- Footer content goes here (similar to the provided UI) -->
    </section>

    <section id="footer_main" class="clearfix">
        <!-- Footer content goes here (similar to the provided UI) -->
    </section>

    <script>
        function showTeamStats(team) {
            // Hide all team statistics
            document.getElementById('real-madrid-stats').style.display = 'none';
            document.getElementById('barcelona-stats').style.display = 'none';
            document.getElementById('man-united-stats').style.display = 'none';
            document.getElementById('juventus-stats').style.display = 'none';
            document.getElementById('liverpool-stats').style.display = 'none';

            // Show the selected team statistics
            document.getElementById(team + '-stats').style.display = 'block';
        }
    </script>
</body>

</html>
